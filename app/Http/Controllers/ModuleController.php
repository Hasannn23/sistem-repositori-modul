<?php

namespace App\Http\Controllers;

use App\Models\CourseClass;
use App\Models\Department;
use App\Models\Module;
use App\Models\ModuleItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ModuleController extends Controller
{
    /**
     * FLOW-02: Permanently block any mutation on approved / master modules.
     */
    protected function ensureNotLockedMaster(Module $module): void
    {
        if ($module->status === 'approved' || $module->is_master) {
            abort(403, 'Master modul yang sudah disahkan tidak dapat diubah, dihapus, atau diajukan ulang.');
        }
    }

    /**
     * SEC-01: Verify that the user owns the module (either as author or class lecturer).
     */
    protected function isModuleOwner(Module $module, ?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $isAuthor = $module->author_id !== null && $module->author_id === $user->id;
        $isClassDosen = $module->courseClass !== null && $module->courseClass->dosen_id === $user->id;

        return $isAuthor || $isClassDosen;
    }

    /**
     * FLOW-01: Resolve the owning department ID of a module.
     */
    protected function resolveModuleDepartmentId(Module $module): ?int
    {
        return $module->resolvedDepartmentId();
    }

    /**
     * SEC-01 & FLOW-01: Check whether the authenticated user may view/read this module.
     * Students MUST belong to the same department AND be enrolled in a matching class via referral code.
     */
    protected function authorizeReadAccess(Module $module, ?User $user): void
    {
        if (! $user) {
            abort(403, 'Anda harus masuk untuk mengakses modul ini.');
        }

        if ($user->role === 'mahasiswa') {
            if (! $user->belongsToDepartment($this->resolveModuleDepartmentId($module))) {
                abort(403, 'Akses ditolak. Modul ini hanya dapat diakses oleh mahasiswa pada jurusan / program studi terkait.');
            }

            if ($user->isEnrolledForModule($module)) {
                return;
            }

            abort(403, 'Anda harus bergabung ke ruang kelas menggunakan kode kelas dari dosen pengampu sebelum mengakses modul ini.');
        }

        if ($module->status === 'approved') {
            return;
        }

        if ($this->isModuleOwner($module, $user)) {
            return;
        }

        if ($user->role === 'kajur' && $module->status !== 'draft') {
            $moduleDeptId = $this->resolveModuleDepartmentId($module);
            if ($user->department_id && $moduleDeptId && $moduleDeptId === $user->department_id) {
                return;
            }
        }

        abort(403, 'Anda tidak memiliki hak akses ke modul ini.');
    }

    /**
     * Display a listing of modules for a course class or all modules for the lecturer.
     */
    public function index(Request $request): View
    {
        $classId = $request->query('class_id');
        $search = $request->query('search');
        $selectedClass = null;

        $user = Auth::user();

        // Super Admin: read-only catalog of approved modules across campus
        if ($user->role === 'super_admin') {
            $departmentId = $request->query('department_id');
            $departments = Department::with('faculty')->orderBy('name')->get();
            $selectedDepartment = $departmentId ? Department::find($departmentId) : null;

            $query = Module::with([
                'course.department.faculty',
                'author.department',
                'courseClass.dosen',
                'sayembara',
            ])
                ->withCount('meetings')
                ->where('status', 'approved');

            if ($departmentId) {
                $query->where(function ($q) use ($departmentId) {
                    $q->whereHas('course', fn ($cq) => $cq->where('department_id', $departmentId))
                        ->orWhereHas('author', fn ($aq) => $aq->where('department_id', $departmentId));
                });
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('course', fn ($cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                        ->orWhereHas('author', fn ($aq) => $aq->where('name', 'like', "%{$search}%"));
                });
            }

            $modules = $query->latest()->paginate(10)->withQueryString();

            return view('superadmin.modules.index', compact('modules', 'departments', 'selectedDepartment', 'search'));
        }

        if ($user->role !== 'dosen') {
            abort(403, 'Akses terbatas untuk Dosen.');
        }

        // Lecturer's classes for the filter / upload modal dropdown
        $myClasses = CourseClass::where('dosen_id', $user->id)
            ->orderBy('name')
            ->get();

        $query = Module::query();

        if ($classId) {
            $selectedClass = CourseClass::where('id', $classId)
                ->where('dosen_id', $user->id)
                ->firstOrFail();

            $query->where('course_class_id', $classId);
        } else {
            $myClassIds = $myClasses->pluck('id');
            $query->where(function ($q) use ($myClassIds, $user) {
                $q->whereIn('course_class_id', $myClassIds)
                    ->orWhere('author_id', $user->id);
            })->with('courseClass');
        }

        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        $modules = $query->latest()->paginate(10)->withQueryString();

        return view('dosen.modules.index', compact('modules', 'selectedClass', 'myClasses', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): RedirectResponse
    {
        if (Auth::user()?->role === 'dosen') {
            return redirect()->route('sayembaras.index')
                ->with('info', 'Penyusunan modul baru saat ini dilakukan melalui jalur Sayembara Modul prodi.');
        }

        abort(403, 'Akses terbatas untuk Dosen.');
    }

    /**
     * Store a newly created module in storage (Strictly Dosen Only).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'dosen') {
            abort(403, 'Hanya Dosen yang diperkenankan mengunggah modul praktikum.');
        }

        $fileType = strtolower((string) $request->input('file_type', $request->input('upload_type', 'pdf')));

        if ($fileType === 'link' || $request->filled('link_url')) {
            $validated = $request->validate([
                'course_class_id' => ['required', 'exists:course_classes,id'],
                'title' => ['required', 'string', 'max:255'],
                'link_url' => ['required', 'url:http,https', 'max:1000'],
            ], [
                'course_class_id.required' => 'Ruang kelas wajib dipilih.',
                'course_class_id.exists' => 'Ruang kelas yang dipilih tidak valid.',
                'title.required' => 'Judul modul wajib diisi.',
                'title.max' => 'Judul modul maksimal 255 karakter.',
                'link_url.required' => 'Tautan / link modul wajib diisi.',
                'link_url.url' => 'Format tautan tidak valid (harus diawali http:// atau https://).',
                'link_url.max' => 'Tautan modul maksimal 1000 karakter.',
            ]);

            $courseClass = CourseClass::where('id', $validated['course_class_id'])
                ->where('dosen_id', $user->id)
                ->firstOrFail();

            $module = new Module([
                'author_id' => $user->id,
                'course_id' => $courseClass->course_id,
                'course_class_id' => $courseClass->id,
                'title' => $validated['title'],
                'storage_type' => 'link',
                'file_path' => $validated['link_url'],
            ]);
            $module->is_locked = true;
            $module->is_master = false;
            $module->status = 'draft';
            $module->save();

            return redirect()
                ->route('modules.index', ['class_id' => $courseClass->id])
                ->with('success', 'Modul praktikum berhasil ditambahkan berupa tautan/link dalam status Draft (Terkunci)!');
        }

        // Default: File PDF (stored on private local disk, SEC-05)
        $validated = $request->validate([
            'course_class_id' => ['required', 'exists:course_classes,id'],
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'course_class_id.required' => 'Ruang kelas wajib dipilih.',
            'course_class_id.exists' => 'Ruang kelas yang dipilih tidak valid.',
            'title.required' => 'Judul modul wajib diisi.',
            'title.max' => 'Judul modul maksimal 255 karakter.',
            'file.required' => 'File modul PDF wajib diunggah.',
            'file.file' => 'Berkas yang diunggah harus berupa file.',
            'file.mimes' => 'Format file modul harus berupa PDF (.pdf).',
            'file.max' => 'Ukuran file modul maksimal adalah 5MB.',
        ]);

        $courseClass = CourseClass::where('id', $validated['course_class_id'])
            ->where('dosen_id', $user->id)
            ->firstOrFail();

        $filePath = $request->file('file')->store('modules', 'local');

        $module = new Module([
            'author_id' => $user->id,
            'course_id' => $courseClass->course_id,
            'course_class_id' => $courseClass->id,
            'title' => $validated['title'],
            'storage_type' => 'pdf',
            'file_path' => $filePath,
        ]);
        $module->is_locked = true;
        $module->is_master = false;
        $module->status = 'draft';
        $module->save();

        return redirect()
            ->route('modules.index', ['class_id' => $courseClass->id])
            ->with('success', 'Modul praktikum berhasil diunggah dalam status Draft (Terkunci)!');
    }

    /**
     * Display or stream the specified module file securely.
     */
    public function show(Module $module): StreamedResponse|RedirectResponse
    {
        $this->authorizeReadAccess($module, Auth::user());

        if ($module->storage_type === 'pdf' && $module->file_path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($module->file_path)) {
                    return Storage::disk($disk)->response(
                        $module->file_path,
                        basename($module->file_path),
                        ['Content-Type' => 'application/pdf'],
                        'inline'
                    );
                }
            }
        }

        if (
            in_array($module->storage_type, ['link', 'gdrive'], true)
            || ($module->file_path && (str_starts_with($module->file_path, 'http://') || str_starts_with($module->file_path, 'https://')))
        ) {
            return redirect()->away($module->file_path);
        }

        return redirect()->back()->with('error', 'File dokumen PDF tidak ditemukan di server.');
    }

    /**
     * Display the LMS multi-meeting module reader view.
     */
    public function showLms(Module $module): View
    {
        $this->authorizeReadAccess($module, Auth::user());

        $module->load([
            'course.department',
            'courseClass.dosen.department',
            'author.department',
            'sayembara',
            'meetings.items',
        ]);

        return view('modules.show_lms', compact('module'));
    }

    /**
     * Securely stream or download an LMS attachment item (SEC-01 & SEC-05).
     */
    public function downloadItem(Module $module, ModuleItem $item): StreamedResponse
    {
        if (! $item->meeting || $item->meeting->module_id !== $module->id) {
            abort(404, 'Berkas materi tidak ditemukan pada modul ini.');
        }

        $this->authorizeReadAccess($module, Auth::user());

        if ($item->type !== 'file' || empty($item->file_path)) {
            abort(404, 'Berkas lampiran tidak tersedia.');
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($item->file_path)) {
                $ext = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                $disposition = $ext === 'pdf' ? 'inline' : 'attachment';

                return Storage::disk($disk)->response(
                    $item->file_path,
                    basename($item->file_path),
                    [],
                    $disposition
                );
            }
        }

        abort(404, 'Berkas lampiran tidak ditemukan di server.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module): RedirectResponse
    {
        return redirect()->route('modules.index', ['class_id' => $module->course_class_id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module): RedirectResponse
    {
        $this->ensureNotLockedMaster($module);

        if (! $this->isModuleOwner($module, Auth::user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah modul ini.');
        }

        if ($module->status === 'waiting_review') {
            abort(403, 'Modul sedang dalam peninjauan Ketua Jurusan dan terkunci dari perubahan.');
        }

        if ($module->sayembara) {
            $module->sayembara->syncExpirationStatus();
            if ($module->sayembara->status === 'closed') {
                abort(403, 'Sayembara untuk modul ini telah ditutup. Perubahan tidak lagi diizinkan.');
            }
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ], [
            'title.required' => 'Judul modul wajib diisi.',
            'title.max' => 'Judul modul maksimal 255 karakter.',
        ]);

        $module->update(['title' => $validated['title']]);

        return redirect()->back()->with('success', 'Judul modul berhasil diperbarui.');
    }

    /**
     * Remove the specified module from storage.
     */
    public function destroy(Module $module): RedirectResponse
    {
        $this->ensureNotLockedMaster($module);

        if (! $this->isModuleOwner($module, Auth::user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus modul ini.');
        }

        if ($module->status === 'waiting_review') {
            abort(403, 'Modul sedang dalam peninjauan Ketua Jurusan dan tidak dapat dihapus.');
        }

        if ($module->storage_type === 'pdf' && $module->file_path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($module->file_path)) {
                    Storage::disk($disk)->delete($module->file_path);
                }
            }
        }

        $classId = $module->course_class_id;
        $module->delete();

        return redirect()
            ->route('modules.index', ['class_id' => $classId])
            ->with('success', 'Modul praktikum berhasil dihapus.');
    }

    /**
     * Submit the specified module to Kajur for review.
     */
    public function submit(Module $module): RedirectResponse
    {
        $this->ensureNotLockedMaster($module);

        if (! $this->isModuleOwner($module, Auth::user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengajukan modul ini.');
        }

        if ($module->sayembara) {
            $module->sayembara->syncExpirationStatus();

            if ($module->sayembara->status !== 'open') {
                return redirect()->back()->with('error', 'Sayembara ini telah ditutup. Pengajuan modul tidak lagi diizinkan.');
            }
            if ($module->sayembara->isExpired()) {
                return redirect()->back()->with('error', 'Batas waktu pengajuan modul sayembara ini telah berakhir.');
            }
        }

        if (in_array($module->status, ['draft', 'revision'], true)) {
            $module->status = 'waiting_review';
            $module->is_locked = true;
            $module->save();

            return redirect()->back()->with('success', 'Modul praktikum berhasil diajukan ke Ketua Jurusan untuk ditinjau.');
        }

        return redirect()->back()->with('error', 'Modul tidak dapat diajukan pada status saat ini.');
    }

    /**
     * Update module with a revised PDF file and resubmit to Kajur for review.
     */
    public function updateRevision(Request $request, Module $module): RedirectResponse
    {
        $this->ensureNotLockedMaster($module);

        if (! $this->isModuleOwner($module, Auth::user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk merevisi modul ini.');
        }

        if ($module->sayembara) {
            $module->sayembara->syncExpirationStatus();
            if ($module->sayembara->status !== 'open') {
                return redirect()->back()->with('error', 'Sayembara ini telah ditutup. Revisi tidak lagi diizinkan.');
            }
        }

        if ($module->status !== 'revision') {
            return redirect()->back()->with('error', 'Modul tidak dalam status revisi.');
        }

        $fileType = strtolower((string) $request->input('file_type', $request->input('upload_type', in_array($module->storage_type, ['link', 'gdrive'], true) ? 'link' : 'pdf')));

        if ($fileType === 'link' || $request->filled('link_url')) {
            $validated = $request->validate([
                'link_url' => ['required', 'url:http,https', 'max:1000'],
            ], [
                'link_url.required' => 'Tautan / link modul perbaikan wajib diisi.',
                'link_url.url' => 'Format tautan tidak valid (harus diawali http:// atau https://).',
                'link_url.max' => 'Tautan modul maksimal 1000 karakter.',
            ]);

            if ($module->storage_type === 'pdf' && $module->file_path) {
                foreach (['local', 'public'] as $disk) {
                    if (Storage::disk($disk)->exists($module->file_path)) {
                        Storage::disk($disk)->delete($module->file_path);
                    }
                }
            }

            $module->storage_type = 'link';
            $module->file_path = $validated['link_url'];
            $module->status = 'waiting_review';
            $module->is_locked = true;
            $module->save();

            return redirect()->back()->with('success', 'Tautan modul perbaikan berhasil diajukan kembali ke Ketua Jurusan untuk ditinjau.');
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'file.required' => 'File modul PDF perbaikan wajib diunggah.',
            'file.file' => 'Berkas yang diunggah harus berupa file.',
            'file.mimes' => 'Format file modul harus berupa PDF (.pdf).',
            'file.max' => 'Ukuran file modul maksimal adalah 5MB.',
        ]);

        if ($module->storage_type === 'pdf' && $module->file_path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($module->file_path)) {
                    Storage::disk($disk)->delete($module->file_path);
                }
            }
        }

        $filePath = $request->file('file')->store('modules', 'local');

        $module->storage_type = 'pdf';
        $module->file_path = $filePath;
        $module->status = 'waiting_review';
        $module->is_locked = true;
        $module->save();

        return redirect()->back()->with('success', 'Modul revisi berhasil diunggah dan diajukan kembali ke Ketua Jurusan untuk ditinjau.');
    }
}
