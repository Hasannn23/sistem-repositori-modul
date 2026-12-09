<?php

namespace App\Http\Controllers;

use App\Models\CourseClass;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * FLOW-01: Restrict joined class listings strictly to the student's own department.
     */
    protected function applyStudentDepartmentScope($query, User $user)
    {
        if (! $user->department_id) {
            return $query->whereRaw('1 = 0');
        }

        $departmentId = (int) $user->department_id;

        return $query->where(function ($deptQuery) use ($departmentId) {
            $deptQuery->whereHas('course', fn ($cq) => $cq->where('department_id', $departmentId))
                ->orWhere(function ($fallback) use ($departmentId) {
                    $fallback->whereNull('course_classes.course_id')
                        ->whereHas('dosen', fn ($dq) => $dq->where('department_id', $departmentId));
                });
        });
    }

    /**
     * Display the student overview dashboard (summary stats and enrolled classes).
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user || $user->role !== 'mahasiswa') {
            abort(403, 'Akses terbatas untuk Mahasiswa.');
        }

        $joinedClasses = $this->applyStudentDepartmentScope($user->joinedClasses(), $user)
            ->with(['dosen.department', 'course.masterModule' => fn ($q) => $q->withCount('meetings')])
            ->latest('course_class_user.created_at')
            ->get();

        $totalClasses = $joinedClasses->count();
        $totalActiveModules = $joinedClasses->filter(fn ($c) => $c->course?->masterModule !== null)->count();
        $totalMeetings = $joinedClasses->sum(fn ($c) => $c->course?->masterModule?->meetings_count ?? 0);
        $totalCredits = $joinedClasses->sum(fn ($c) => $c->course?->credit_hours ?? 0);
        $recentClasses = $joinedClasses->take(6);

        return view('mahasiswa.dashboard', compact(
            'joinedClasses',
            'recentClasses',
            'totalClasses',
            'totalActiveModules',
            'totalMeetings',
            'totalCredits'
        ));
    }

    /**
     * Display the student's enrolled classes list and join-by-referral form.
     */
    public function classes(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user || $user->role !== 'mahasiswa') {
            abort(403, 'Akses terbatas untuk Mahasiswa.');
        }

        $search = trim((string) $request->query('search', ''));

        $joinedClasses = $this->applyStudentDepartmentScope($user->joinedClasses(), $user)
            ->with(['dosen.department', 'course.masterModule' => fn ($q) => $q->withCount('meetings')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('course_classes.name', 'like', "%{$search}%")
                        ->orWhere('course_classes.referral_code', 'like', "%{$search}%")
                        ->orWhereHas('course', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        })
                        ->orWhereHas('dosen', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('course_class_user.created_at')
            ->get();

        return view('mahasiswa.classes.index', compact('joinedClasses', 'search'));
    }

    /**
     * Join a course class using referral code (strictly restricted to the student's own department).
     */
    public function join(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user || $user->role !== 'mahasiswa') {
            abort(403, 'Hanya Mahasiswa yang dapat bergabung ke ruang kelas.');
        }

        $validated = $request->validate([
            'referral_code' => ['required', 'string'],
        ], [
            'referral_code.required' => 'Kode referral wajib diisi.',
        ]);

        if (! $user->department_id) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun Anda belum terhubung dengan jurusan / program studi. Silakan masuk ulang melalui Portal Akademik atau hubungi admin.');
        }

        $referralCode = strtoupper(trim($validated['referral_code']));

        $courseClass = CourseClass::with(['course.department', 'dosen.department'])
            ->where('referral_code', $referralCode)
            ->first();

        if (! $courseClass) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kelas tidak ditemukan.');
        }

        // FLOW-01: Strictly enforce department boundary even when the student knows the class referral code
        $classDepartmentId = $courseClass->resolvedDepartmentId();
        if (! $user->belongsToDepartment($classDepartmentId)) {
            $classDepartmentName = $courseClass->course?->department?->name
                ?? $courseClass->dosen?->department?->name;

            $message = $classDepartmentName
                ? 'Akses ditolak. Kelas ini khusus untuk mahasiswa jurusan '.$classDepartmentName.'.'
                : 'Akses ditolak. Kelas ini bukan milik jurusan / program studi Anda.';

            return redirect()->back()
                ->withInput()
                ->with('error', $message);
        }

        $alreadyJoined = $user->joinedClasses()
            ->where('course_classes.id', $courseClass->id)
            ->exists();

        if ($alreadyJoined) {
            return redirect()->back()
                ->with('error', 'Anda sudah bergabung di kelas '.$courseClass->name.'.');
        }

        $user->joinedClasses()->attach($courseClass->id);

        return redirect()->route('student.classes.index')
            ->with('success', 'Berhasil bergabung ke kelas '.$courseClass->name.'!');
    }

    /**
     * Display class details and approved modules.
     */
    public function showClass(CourseClass $courseClass, Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $courseClass->load(['dosen.department', 'course.department']);

        if ($user->role === 'mahasiswa') {
            if (! $user->belongsToDepartment($courseClass->resolvedDepartmentId())) {
                abort(403, 'Akses ditolak. Anda tidak dapat mengakses kelas dari jurusan / program studi lain.');
            }
        }

        $isEnrolled = $user->joinedClasses()
            ->where('course_classes.id', $courseClass->id)
            ->exists();

        if (! $isEnrolled && ! in_array($user->role, ['super_admin'])) {
            abort(403, 'Anda belum terdaftar di kelas ini.');
        }

        // Logika pewarisan modul: Cari Master Modul dari mata kuliah kelas ini
        $masterModule = null;
        if ($courseClass->course_id) {
            $masterModule = Module::where('course_id', $courseClass->course_id)
                ->where('is_master', true)
                ->where('status', 'approved')
                ->with(['meetings.items', 'author'])
                ->first();
        }

        // Fallback untuk backward-compatibility dengan modul di kelas
        if (! $masterModule) {
            $masterModule = $courseClass->modules()
                ->where('is_master', true)
                ->where('status', 'approved')
                ->with(['meetings.items', 'author'])
                ->first()
                ?? $courseClass->modules()
                    ->where('status', 'approved')
                    ->with(['meetings.items', 'author'])
                    ->first();
        }

        $modules = $masterModule ? collect([$masterModule]) : collect([]);

        return view('mahasiswa.class.show', compact('courseClass', 'masterModule', 'modules'));
    }
}
