<?php

use App\Http\Controllers\CourseClassController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\Kajur\CourseController as KajurCourseController;
use App\Http\Controllers\KajurModuleController;
use App\Http\Controllers\LmsBuilderController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SayembaraController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Module;
use App\Models\Sayembara;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $search = trim((string) $request->query('search', ''));
    $departmentId = $request->query('department_id');

    $faculties = Faculty::with([
        'departments' => function ($dq) {
            $dq->orderBy('name')->with([
                'courses' => function ($cq) {
                    $cq->orderBy('name')->with([
                        'modules' => function ($mq) {
                            $mq->where('status', 'approved')
                                ->orderByDesc('is_master')
                                ->latest('updated_at')
                                ->with([
                                    'author:id,name',
                                    'courseClass.dosen:id,name',
                                    'meetings' => function ($meq) {
                                        $meq->orderBy('meeting_number')->with([
                                            'items' => function ($iq) {
                                                $iq->orderBy('order_index')
                                                    ->orderBy('id')
                                                    ->select(['id', 'module_meeting_id', 'title', 'type', 'order_index']);
                                            },
                                        ]);
                                    },
                                ]);
                        },
                    ]);
                },
            ]);
        },
    ])->orderBy('name')->get();

    $catalogTree = $faculties->map(function (Faculty $faculty) {
        $departmentsData = $faculty->departments->map(function (Department $dept) use ($faculty) {
            $coursesData = $dept->courses->map(function (Course $course) use ($dept, $faculty) {
                $officialModule = $course->modules->first();

                $moduleData = null;
                if ($officialModule) {
                    $meetingsData = $officialModule->meetings->map(function ($meeting) {
                        return [
                            'id' => $meeting->id,
                            'meeting_number' => $meeting->meeting_number,
                            'title' => $meeting->title ?: ('Pertemuan ' . $meeting->meeting_number),
                            'description' => $meeting->description,
                            'items' => $meeting->items->map(function ($item) {
                                return [
                                    'id' => $item->id,
                                    'title' => $item->title,
                                    'type' => $item->type,
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all();

                    $moduleData = [
                        'id' => $officialModule->id,
                        'title' => $officialModule->title,
                        'is_master' => (bool) $officialModule->is_master,
                        'author_name' => $officialModule->author?->name
                            ?? ($officialModule->courseClass?->dosen?->name ?? 'Tim Dosen Pengampu'),
                        'lms_url' => route('modules.lms', $officialModule),
                        'katalog_url' => route('katalog.module', $officialModule),
                        'meetings_count' => count($meetingsData),
                        'items_count' => collect($meetingsData)->sum(fn ($m) => count($m['items'])),
                        'meetings' => $meetingsData,
                    ];
                }

                return [
                    'id' => $course->id,
                    'code' => $course->code,
                    'name' => $course->name,
                    'credit_hours' => $course->credit_hours,
                    'description' => $course->description,
                    'department_id' => $dept->id,
                    'department_name' => $dept->name,
                    'faculty_id' => $faculty->id,
                    'faculty_name' => $faculty->name,
                    'has_module' => $moduleData !== null,
                    'module' => $moduleData,
                ];
            })->values()->all();

            return [
                'id' => $dept->id,
                'name' => $dept->name,
                'faculty_id' => $faculty->id,
                'faculty_name' => $faculty->name,
                'courses_count' => count($coursesData),
                'approved_modules_count' => collect($coursesData)->where('has_module', true)->count(),
                'courses' => $coursesData,
            ];
        })->values()->all();

        return [
            'id' => $faculty->id,
            'name' => $faculty->name,
            'departments_count' => count($departmentsData),
            'courses_count' => collect($departmentsData)->sum('courses_count'),
            'approved_modules_count' => collect($departmentsData)->sum('approved_modules_count'),
            'departments' => $departmentsData,
        ];
    })->values()->all();

    $heroStats = [
        'approved_modules' => Module::where('status', 'approved')->count(),
        'active_lecturers' => User::where('role', 'dosen')->count(),
        'total_students' => User::where('role', 'mahasiswa')->count(),
    ];

    return view('welcome', compact('catalogTree', 'departmentId', 'search', 'heroStats'));
});

Route::get('/katalog/modul/{module}', function (Module $module) {
    if ($module->status !== 'approved') {
        abort(404, 'Modul belum disahkan atau tidak tersedia di katalog publik.');
    }

    $module->load([
        'course.department.faculty',
        'author.department',
        'courseClass.dosen.department',
        'meetings' => function ($query) {
            $query->orderBy('meeting_number')->with([
                'items' => function ($iq) {
                    $iq->orderBy('order_index')
                        ->orderBy('id')
                        ->select(['id', 'module_meeting_id', 'title', 'type', 'order_index']);
                },
            ])->withCount('items');
        },
    ]);

    return view('katalog.modul', compact('module'));
})->name('katalog.module');

Route::get('/katalog/kelas/{courseClass}', function (CourseClass $courseClass, Request $request) {
    $courseClass->load(['course.department', 'dosen', 'dosen.department']);
    $search = $request->query('search');

    $modules = $courseClass->modules()
        ->where('status', 'approved')
        ->when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('katalog.kelas', compact('courseClass', 'modules', 'search'));
})->name('katalog.class');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'mahasiswa') {
        return redirect()->route('student.dashboard');
    }

    $openSayembaras = collect();
    $stats = [];

    if ($user->role === 'dosen') {
        Sayembara::closeExpired();

        if ($user->department_id) {
            $openSayembaras = Sayembara::with(['course', 'modules.author', 'modules.courseClass.dosen'])
                ->where('department_id', $user->department_id)
                ->where('status', 'open')
                ->whereDate('end_date', '>=', now()->toDateString())
                ->latest()
                ->get();
        } else {
            // FLOW-01: Fail-closed when department_id is null
            $openSayembaras = collect();
        }

        $dosenClasses = CourseClass::with(['course.masterModule'])
            ->withCount('students')
            ->where('dosen_id', $user->id)
            ->latest()
            ->get();

        $totalClasses = $dosenClasses->count();
        $totalStudents = $dosenClasses->sum('students_count');

        $myModules = Module::where('author_id', $user->id)->get();
        $totalModules = $myModules->count();
        $draftModulesCount = $myModules->whereIn('status', ['draft', 'revision'])->count();
        $approvedModulesCount = $myModules->where('status', 'approved')->count();

        $draftModules = Module::with(['course', 'sayembara.course'])
            ->where('author_id', $user->id)
            ->whereIn('status', ['draft', 'revision'])
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_classes' => $totalClasses,
            'total_students' => $totalStudents,
            'total_modules' => $totalModules,
            'draft_modules_count' => $draftModulesCount,
            'approved_modules_count' => $approvedModulesCount,
            'open_sayembaras_count' => $openSayembaras->count(),
            'recent_classes' => $dosenClasses->take(3),
            'draft_modules' => $draftModules,
        ];
    } elseif ($user->role === 'kajur') {
        Sayembara::closeExpired();
        $departmentId = $user->department_id;

        if (! $departmentId) {
            // FLOW-01: Fail-closed when Kajur has no department assigned
            $stats = [
                'total_courses' => 0,
                'waiting_reviews_count' => 0,
                'approved_modules_count' => 0,
                'active_sayembaras_count' => 0,
                'recent_waiting_reviews' => collect(),
            ];
        } else {
            $totalCourses = Course::where('department_id', $departmentId)->count();

            $waitingReviews = Module::with(['author', 'sayembara.course', 'course'])
                ->where('status', 'waiting_review')
                ->where(function ($q) use ($departmentId) {
                    $q->whereHas('course', fn ($cq) => $cq->where('department_id', $departmentId))
                        ->orWhereHas('author', fn ($aq) => $aq->where('department_id', $departmentId));
                })
                ->latest()
                ->get();

            $approvedModulesCount = Module::where('status', 'approved')
                ->where(function ($q) use ($departmentId) {
                    $q->whereHas('course', fn ($cq) => $cq->where('department_id', $departmentId))
                        ->orWhereHas('author', fn ($aq) => $aq->where('department_id', $departmentId));
                })
                ->count();

            $activeSayembarasCount = Sayembara::where('status', 'open')
                ->where('department_id', $departmentId)
                ->count();

            $stats = [
                'total_courses' => $totalCourses,
                'waiting_reviews_count' => $waitingReviews->count(),
                'approved_modules_count' => $approvedModulesCount,
                'active_sayembaras_count' => $activeSayembarasCount,
                'recent_waiting_reviews' => $waitingReviews->take(5),
            ];
        }
    } elseif ($user->role === 'super_admin') {
        $stats = [
            'total_faculties' => Faculty::count(),
            'total_departments' => Department::count(),
            'total_users' => User::count(),
            'approved_modules_count' => Module::where('status', 'approved')->count(),
        ];
    }

    return view('dashboard', compact('openSayembaras', 'stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mahasiswa / Student Routes (SEC-03)
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/student/dashboard', [StudentController::class, 'index'])->name('student.dashboard');
        Route::get('/student/classes', [StudentController::class, 'classes'])->name('student.classes.index');
        Route::post('/student/join', [StudentController::class, 'join'])
            ->middleware('throttle:15,1')
            ->name('student.join');
    });
    Route::get('/student/classes/{courseClass}', [StudentController::class, 'showClass'])
        ->middleware('role:mahasiswa,super_admin')
        ->name('student.class.show');

    // Sayembara Pengusulan Modul Routes (SEC-03)
    Route::middleware('role:kajur')->group(function () {
        Route::get('/sayembaras/create', [SayembaraController::class, 'create'])->name('sayembaras.create');
        Route::post('/sayembaras', [SayembaraController::class, 'store'])->name('sayembaras.store');
        Route::post('/sayembaras/{sayembara}/modules/{module}/approve-master', [SayembaraController::class, 'approveMaster'])->name('sayembaras.approve-master');
        Route::post('/sayembaras/{sayembara}/close', [SayembaraController::class, 'close'])->name('sayembaras.close');
    });

    Route::middleware('role:dosen')->group(function () {
        Route::get('/sayembaras/{sayembara}/ikuti', [SayembaraController::class, 'showParticipateForm'])->name('dosen.sayembara.ikuti');
        Route::post('/sayembaras/{sayembara}/participate', [SayembaraController::class, 'participate'])->name('sayembaras.participate');
    });

    Route::middleware('role:dosen,kajur,super_admin')->group(function () {
        Route::get('/sayembaras', [SayembaraController::class, 'index'])->name('sayembaras.index');
        Route::get('/sayembaras/{sayembara}', [SayembaraController::class, 'show'])->name('sayembaras.show');
        Route::get('/sayembaras/{sayembara}/brochure', [SayembaraController::class, 'downloadBrochure'])->name('sayembaras.brochure');
    });

    // LMS Module Builder Routes (Strictly Dosen Only, SEC-03 & FLOW-02)
    Route::middleware('role:dosen')->group(function () {
        Route::get('/modules/{module}/builder', [LmsBuilderController::class, 'edit'])->name('modules.builder');
        Route::get('/dosen/modules/{module}/builder', [LmsBuilderController::class, 'edit'])->name('dosen.modules.builder');
        Route::post('/modules/{module}/builder/autosave', [LmsBuilderController::class, 'autosave'])->name('modules.builder.autosave');
        Route::post('/modules/{module}/builder/meetings', [LmsBuilderController::class, 'storeMeeting'])->name('modules.builder.meetings.store');
        Route::put('/builder/meetings/{meeting}', [LmsBuilderController::class, 'updateMeeting'])->name('modules.builder.meetings.update');
        Route::delete('/builder/meetings/{meeting}', [LmsBuilderController::class, 'destroyMeeting'])->name('modules.builder.meetings.destroy');
        Route::post('/builder/meetings/{meeting}/items', [LmsBuilderController::class, 'storeItem'])->name('modules.builder.items.store');
        Route::delete('/builder/items/{item}', [LmsBuilderController::class, 'destroyItem'])->name('modules.builder.items.destroy');
        Route::post('/modules/{module}/builder/submit', [LmsBuilderController::class, 'submit'])->name('modules.builder.submit');
    });

    // CourseClass Management Routes (Strictly Dosen Only, SEC-03)
    Route::middleware('role:dosen')->group(function () {
        Route::resource('classes', CourseClassController::class);
        Route::resource('course-classes', CourseClassController::class);
    });

    // Module Routes (Role-segregated, SEC-03)
    Route::get('/modules', [ModuleController::class, 'index'])
        ->middleware('role:dosen,super_admin')
        ->name('modules.index');

    Route::middleware('role:dosen')->group(function () {
        Route::get('/modules/create', [ModuleController::class, 'create'])->name('modules.create');
        Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
        Route::get('/modules/{module}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
        Route::match(['put', 'patch'], '/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
        Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
        Route::post('/modules/{module}/submit', [ModuleController::class, 'submit'])->name('modules.submit');
        Route::post('/modules/{module}/update-revision', [ModuleController::class, 'updateRevision'])->name('modules.updateRevision');
    });

    // Authorized Module Readers & Secure Attachment Download
    Route::get('/modules/{module}/lms', [ModuleController::class, 'showLms'])->name('modules.lms');
    Route::get('/modules/{module}/items/{item}/download', [ModuleController::class, 'downloadItem'])->name('modules.items.download');
    Route::get('/modules/{module}', [ModuleController::class, 'show'])->name('modules.show');

    // Kajur Module Review, Approval & Course Management Routes (Strictly Kajur Only, SEC-03)
    Route::middleware('role:kajur')->group(function () {
        Route::get('/kajur/modules', [KajurModuleController::class, 'index'])->name('kajur.modules.index');
        Route::get('/kajur/modules/{module}/review', [KajurModuleController::class, 'review'])->name('kajur.modules.review');
        Route::post('/kajur/modules/{module}/approve', [KajurModuleController::class, 'approve'])->name('kajur.modules.approve');
        Route::post('/kajur/modules/{module}/reject', [KajurModuleController::class, 'reject'])->name('kajur.modules.reject');
        Route::resource('kajur/courses', KajurCourseController::class)->names('kajur.courses');
    });

    // Super Admin Master Data Routes
    Route::middleware('super_admin')->group(function () {
        Route::resource('faculties', FacultyController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('users', UserController::class);
    });
});

require __DIR__.'/auth.php';
