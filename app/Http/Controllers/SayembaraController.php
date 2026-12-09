<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Module;
use App\Models\Sayembara;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SayembaraController extends Controller
{
    /**
     * Display a listing of sayembaras scoped to the user's department and participation history (FLOW-01).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        if (! in_array($user->role, ['kajur', 'dosen', 'super_admin'], true)) {
            abort(403, 'Akses terbatas untuk Dosen, Kepala Jurusan, atau Super Admin.');
        }

        // Automatically close any sayembaras whose end_date has passed before querying
        Sayembara::closeExpired();

        $departmentId = $user->department_id;
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Sayembara::with(['course', 'department', 'modules.author', 'modules.courseClass.dosen'])
            ->withCount(['modules' => fn ($mq) => $mq->where('status', '!=', 'draft')]);

        // FLOW-01: Strict department isolation (fail-closed if department_id is null for kajur/dosen)
        if (in_array($user->role, ['kajur', 'dosen'], true)) {
            if (! $departmentId) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('department_id', $departmentId);
            }
        }

        // Role-specific history visibility:
        // - Open sayembaras: visible to all eligible roles in the department.
        // - Closed sayembaras:
        //   * Dosen only sees closed sayembaras that they actually participated in.
        //   * Kajur & Super Admin see all closed sayembaras in their scope.
        if ($user->role === 'dosen') {
            if ($status === 'open') {
                $query->where('status', 'open');
            } elseif ($status === 'closed') {
                $query->where('status', 'closed')
                    ->whereHas('modules', fn ($mq) => $mq->where('author_id', $user->id));
            } else {
                $query->where(function ($q) use ($user) {
                    $q->where('status', 'open')
                        ->orWhere(function ($closedQ) use ($user) {
                            $closedQ->where('status', 'closed')
                                ->whereHas('modules', fn ($mq) => $mq->where('author_id', $user->id));
                        });
                });
            }
        } elseif ($status && in_array($status, ['open', 'closed'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        $sayembaras = $query->latest()->paginate(10)->withQueryString();

        return view('sayembaras.index', compact('sayembaras', 'status', 'search'));
    }

    /**
     * Show the form for creating a new sayembara (Strictly Kajur Only, FLOW-01).
     */
    public function create(): View
    {
        $user = Auth::user();
        if ($user->role !== 'kajur' || ! $user->department_id) {
            abort(403, 'Akses khusus untuk Kepala Jurusan yang terhubung dengan Program Studi.');
        }

        $courses = Course::with('department')
            ->where('department_id', $user->department_id)
            ->orderBy('name')
            ->get();

        return view('sayembaras.create', compact('courses'));
    }

    /**
     * Store a newly created sayembara in storage (Strictly Kajur Only, FLOW-01 & SEC-02).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->role !== 'kajur' || ! $user->department_id) {
            abort(403, 'Akses khusus untuk Kepala Jurusan yang terhubung dengan Program Studi.');
        }

        $validated = $request->validate([
            'course_id'   => ['required', 'exists:courses,id'],
            'title'       => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'required_without:brochure'],
            'start_date'  => ['required', 'date'],
            'end_date'    => ['required', 'date', 'after_or_equal:start_date', 'after_or_equal:today'],
            'brochure'    => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:5120', 'required_without:description'],
        ], [
            'course_id.required'           => 'Mata kuliah wajib dipilih.',
            'course_id.exists'             => 'Mata kuliah yang dipilih tidak valid.',
            'description.required_without' => 'Tuliskan panduan pembuatan modul atau unggah berkas panduan (minimal salah satu wajib diisi).',
            'brochure.required_without'    => 'Unggah berkas panduan modul atau tuliskan panduan secara langsung (minimal salah satu wajib diisi).',
            'brochure.mimes'               => 'Format berkas panduan harus berupa PDF, DOC, DOCX, JPG, PNG, atau WEBP.',
            'brochure.max'                 => 'Ukuran berkas panduan maksimal 5 MB.',
            'start_date.required'          => 'Tanggal mulai sayembara wajib ditentukan.',
            'end_date.required'            => 'Batas waktu sayembara wajib ditentukan.',
            'end_date.after_or_equal'      => 'Batas waktu tidak boleh lebih awal dari tanggal mulai maupun tanggal hari ini.',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        if ($course->department_id !== $user->department_id) {
            abort(403, 'Anda hanya dapat membuka sayembara untuk mata kuliah di jurusan Anda.');
        }

        $guidePath = null;
        if ($request->hasFile('brochure')) {
            // SEC-05: Store module guide on private local disk and serve via authorized download route
            $guidePath = $request->file('brochure')->store('sayembaras', 'local');
        }

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = 'Sayembara Modul ' . $course->name . ' - ' . now()->year;
        }

        // FLOW-01 & SEC-02: department_id and status forced explicitly on server
        $sayembara = new Sayembara([
            'course_id'     => $course->id,
            'title'         => $title,
            'description'   => trim((string) ($validated['description'] ?? '')),
            'brochure_path' => $guidePath,
            'start_date'    => $validated['start_date'],
            'end_date'      => $validated['end_date'],
        ]);
        $sayembara->department_id = $user->department_id;
        $sayembara->status = 'open';
        $sayembara->save();

        return redirect()
            ->route('sayembaras.show', $sayembara)
            ->with('success', 'Sayembara penyusunan modul berhasil dibuka untuk para Dosen!');
    }

    /**
     * Display the specified sayembara (SEC-01 & FLOW-01 department & participation boundary enforced).
     */
    public function show(Sayembara $sayembara): View
    {
        $user = Auth::user();
        if (! in_array($user->role, ['kajur', 'dosen', 'super_admin'], true)) {
            abort(403, 'Anda tidak memiliki hak akses ke detail sayembara.');
        }

        if (in_array($user->role, ['kajur', 'dosen'], true)) {
            if (! $user->department_id || $sayembara->department_id !== $user->department_id) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat sayembara jurusan lain.');
            }
        }

        // Persist automatic closure immediately if deadline has passed
        $sayembara->syncExpirationStatus();

        // Closed sayembara history for Dosen is restricted to participants only
        if ($user->role === 'dosen' && $sayembara->status === 'closed') {
            $participated = $sayembara->modules()->where('author_id', $user->id)->exists();
            if (! $participated) {
                abort(403, 'Sayembara ini telah ditutup dan Anda tidak tercatat sebagai peserta.');
            }
        }

        $sayembara->load([
            'course.department',
            'department',
            'modules.author',
            'modules.courseClass.dosen',
            'modules.meetings.items',
            'modules.kajur',
        ]);

        // SEC-01 & FLOW-01: Strictly isolate participant modules per role so drafts/revisions never leak across users
        $totalSubmittedModulesCount = $sayembara->modules
            ->filter(fn (Module $m) => $m->status !== 'draft')
            ->count();

        if ($user->role === 'dosen') {
            $visibleModules = $sayembara->modules->filter(function (Module $m) use ($user) {
                $isOwner = ($m->author_id !== null && $m->author_id === $user->id)
                    || ($m->courseClass !== null && $m->courseClass->dosen_id === $user->id);
                $isWinningMaster = (bool) $m->is_master && $m->status === 'approved';

                return $isOwner || $isWinningMaster;
            })->values();
        } elseif ($user->role === 'kajur') {
            $visibleModules = $sayembara->modules
                ->filter(fn (Module $m) => $m->status !== 'draft')
                ->values();
        } else {
            // Super Admin: read-only visibility of officially approved modules only
            $visibleModules = $sayembara->modules
                ->filter(fn (Module $m) => $m->status === 'approved')
                ->values();
        }

        $myClasses = collect();
        if ($user->role === 'dosen') {
            $myClasses = CourseClass::where('dosen_id', $user->id)
                ->where(function ($q) use ($sayembara) {
                    $q->where('course_id', $sayembara->course_id)
                        ->orWhereNull('course_id');
                })
                ->orderBy('name')
                ->get();
        }

        return view('sayembaras.show', compact('sayembara', 'myClasses', 'visibleModules', 'totalSubmittedModulesCount'));
    }

    /**
     * Display the standalone form for Dosen to initiate sayembara participation (SEC-01 & FLOW-01).
     */
    public function showParticipateForm(Sayembara $sayembara): View|RedirectResponse
    {
        $user = Auth::user();
        if ($user->role !== 'dosen') {
            abort(403, 'Hanya Dosen yang dapat mengakses formulir inisiasi modul sayembara ini.');
        }

        if (! $user->department_id || $sayembara->department_id !== $user->department_id) {
            abort(403, 'Anda hanya dapat mengikuti sayembara pada program studi Anda.');
        }

        $sayembara->syncExpirationStatus();

        if ($sayembara->status !== 'open') {
            return redirect()->route('sayembaras.index')->with('error', 'Sayembara ini sudah ditutup untuk pengusulan baru.');
        }

        $sayembara->load(['course.department', 'department']);

        $myClasses = CourseClass::where('dosen_id', $user->id)
            ->where(function ($q) use ($sayembara) {
                $q->where('course_id', $sayembara->course_id)
                    ->orWhereNull('course_id');
            })
            ->orderBy('name')
            ->get();

        return view('dosen.sayembara.ikuti', compact('sayembara', 'myClasses'));
    }

    /**
     * Dosen initiates a module draft proposal for this sayembara (SEC-01 & FLOW-01).
     * Module title is standardized automatically from the sayembara course name.
     */
    public function participate(Request $request, Sayembara $sayembara): RedirectResponse
    {
        $user = Auth::user();
        if ($user->role !== 'dosen') {
            abort(403, 'Hanya Dosen yang dapat mengajukan modul untuk sayembara ini.');
        }

        if (! $user->department_id || $sayembara->department_id !== $user->department_id) {
            abort(403, 'Anda hanya dapat mengikuti sayembara pada program studi Anda.');
        }

        $sayembara->syncExpirationStatus();

        if ($sayembara->status !== 'open') {
            return redirect()->back()->with('error', 'Sayembara ini sudah ditutup untuk pengusulan baru.');
        }

        if ($sayembara->isExpired()) {
            return redirect()->back()->with('error', 'Batas waktu pengusulan modul sayembara ini telah berakhir.');
        }

        $validated = $request->validate([
            'description'     => ['nullable', 'string', 'max:2000'],
            'course_class_id' => ['nullable', 'exists:course_classes,id'],
        ], [
            'description.max' => 'Catatan singkat maksimal 2000 karakter.',
        ]);

        // SEC-01: Verify course_class_id belongs to the authenticated lecturer
        $courseClassId = null;
        if (! empty($validated['course_class_id'])) {
            $ownedClass = CourseClass::where('id', $validated['course_class_id'])
                ->where('dosen_id', $user->id)
                ->first();
            if (! $ownedClass) {
                abort(403, 'Ruang kelas yang dipilih bukan milik Anda.');
            }
            $courseClassId = $ownedClass->id;
        }

        $sayembara->loadMissing('course');
        $autoTitle = 'Modul Praktikum ' . ($sayembara->course?->name ?? $sayembara->title);

        $module = new Module([
            'author_id'       => $user->id,
            'course_id'       => $sayembara->course_id,
            'sayembara_id'    => $sayembara->id,
            'course_class_id' => $courseClassId,
            'title'           => $autoTitle,
            'description'     => ! empty($validated['description']) ? trim($validated['description']) : null,
            'storage_type'    => 'lms',
            'file_path'       => null,
        ]);
        $module->is_locked = false;
        $module->is_master = false;
        $module->status = 'draft';
        $module->save();

        return redirect()
            ->route('dosen.modules.builder', $module->id)
            ->with('success', 'Draf modul berhasil dibuat! Silakan mulai menyusun materi pertemuan pada Editor Modul.');
    }

    /**
     * Kajur approves a proposed module as the MASTER MODULE (FLOW-01, FLOW-02, single source of truth).
     */
    public function approveMaster(Request $request, Sayembara $sayembara, Module $module): RedirectResponse
    {
        $user = Auth::user();
        if ($user->role !== 'kajur' || ! $user->department_id) {
            abort(403, 'Hanya Kepala Jurusan yang dapat menetapkan Master Modul.');
        }

        if ($module->sayembara_id !== $sayembara->id) {
            abort(400, 'Modul tidak terkait dengan sayembara ini.');
        }

        if ($sayembara->department_id !== $user->department_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menyetujui modul jurusan lain.');
        }

        $sayembara->syncExpirationStatus();

        if (! $sayembara->canApproveMaster()) {
            $msg = $sayembara->hasMasterModule()
                ? 'Sayembara ini sudah ditutup dan pemenang Master Modul telah ditetapkan.'
                : 'Sayembara ini telah ditutup sehingga penetapan Master Modul tidak lagi diizinkan.';

            return redirect()->back()->with('error', $msg);
        }

        if ($module->status !== 'waiting_review') {
            return redirect()->back()->with('error', 'Hanya modul yang sudah diajukan (Menunggu Review) yang dapat ditetapkan sebagai Master Modul.');
        }

        // Clear prior master flag so only one official master exists per course (FLOW-02)
        Module::where('course_id', $sayembara->course_id)
            ->where('is_master', true)
            ->update(['is_master' => false]);

        // Promote and permanently lock the chosen submission as the official Master Module (FLOW-02)
        $module->is_master = true;
        $module->status = 'approved';
        $module->is_locked = true;
        $module->kajur_notes = null;
        $module->revision_note = null;
        $module->kajur_id = $user->id;
        $module->save();

        // Close sayembara once the winning master module is published across all course classes
        $sayembara->status = 'closed';
        $sayembara->save();

        return redirect()
            ->route('sayembaras.show', $sayembara)
            ->with('success', "Modul \"{$module->title}\" resmi ditetapkan sebagai MASTER MODUL! Seluruh kelas mata kuliah terkait otomatis memakai modul ini.");
    }

    /**
     * Close a sayembara manually (Strictly Kajur of the same department, SEC-01 & FLOW-01).
     */
    public function close(Sayembara $sayembara): RedirectResponse
    {
        $user = Auth::user();
        if ($user->role !== 'kajur' || ! $user->department_id) {
            abort(403, 'Akses khusus untuk Kepala Jurusan.');
        }

        if ($sayembara->department_id !== $user->department_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menutup sayembara jurusan lain.');
        }

        $sayembara->status = 'closed';
        $sayembara->save();

        return redirect()->back()->with('success', 'Sayembara berhasil ditutup.');
    }

    /**
     * Download sayembara module guide securely with role and department isolation checks (SEC-01, SEC-05, FLOW-01).
     */
    public function downloadBrochure(Sayembara $sayembara): BinaryFileResponse
    {
        $user = Auth::user();
        if (! in_array($user->role, ['kajur', 'dosen', 'super_admin'], true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh panduan pembuatan modul.');
        }

        if (in_array($user->role, ['kajur', 'dosen'], true)) {
            if (! $user->department_id || $sayembara->department_id !== $user->department_id) {
                abort(403, 'Anda tidak memiliki hak akses untuk mengunduh panduan sayembara jurusan lain.');
            }
        }

        $sayembara->syncExpirationStatus();

        if ($user->role === 'dosen' && $sayembara->status === 'closed') {
            $participated = $sayembara->modules()->where('author_id', $user->id)->exists();
            if (! $participated) {
                abort(403, 'Sayembara ini telah ditutup dan Anda tidak tercatat sebagai peserta.');
            }
        }

        $path = $sayembara->brochure_path;
        if (! $path) {
            abort(404, 'Berkas panduan pembuatan modul tidak tersedia.');
        }

        $fullPath = null;
        if (Storage::disk('local')->exists($path)) {
            $fullPath = Storage::disk('local')->path($path);
        } elseif (Storage::disk('public')->exists($path)) {
            $fullPath = Storage::disk('public')->path($path);
        }

        if (! $fullPath) {
            abort(404, 'Berkas panduan pembuatan modul tidak ditemukan.');
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (in_array($ext, ['doc', 'docx'], true)) {
            $slug = Str::slug($sayembara->course?->code ?: $sayembara->title ?: 'panduan-modul');
            return response()->download($fullPath, "Panduan-Modul-{$slug}.{$ext}");
        }

        return response()->file($fullPath);
    }
}
