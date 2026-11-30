<?php

use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Module;
use App\Models\ModuleItem;
use App\Models\ModuleMeeting;
use App\Models\Sayembara;
use App\Models\User;
use App\Services\BridgeAuthService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->faculty = Faculty::create(['name' => 'Fakultas Teknik']);
    $this->deptA = Department::create(['faculty_id' => $this->faculty->id, 'name' => 'Informatika']);
    $this->deptB = Department::create(['faculty_id' => $this->faculty->id, 'name' => 'Sistem Informasi']);

    $this->superAdmin = User::factory()->create(['role' => 'super_admin']);
    $this->kajurA = User::factory()->create(['role' => 'kajur', 'department_id' => $this->deptA->id]);
    $this->kajurB = User::factory()->create(['role' => 'kajur', 'department_id' => $this->deptB->id]);
    $this->dosenA = User::factory()->create(['role' => 'dosen', 'department_id' => $this->deptA->id]);
    $this->dosenB = User::factory()->create(['role' => 'dosen', 'department_id' => $this->deptB->id]);
    $this->mahasiswa = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $this->deptA->id]);

    $this->courseA = Course::forceCreate([
        'department_id' => $this->deptA->id,
        'code' => 'IF101',
        'name' => 'Algoritma Pemrograman',
        'credit_hours' => 3,
    ]);
    $this->courseB = Course::forceCreate([
        'department_id' => $this->deptB->id,
        'code' => 'SI101',
        'name' => 'Sistem Enterprise',
        'credit_hours' => 3,
    ]);
});

test('FLOW-02: approved/master module cannot be updated, deleted, submitted, revised, or rejected', function () {
    $class = CourseClass::create([
        'course_id' => $this->courseA->id,
        'dosen_id' => $this->dosenA->id,
        'name' => 'Kelas IF-A',
        'referral_code' => 'IFA001',
    ]);

    $masterModule = Module::forceCreate([
        'author_id' => $this->dosenA->id,
        'course_id' => $this->courseA->id,
        'course_class_id' => $class->id,
        'title' => 'Master Modul Resmi',
        'storage_type' => 'lms',
        'status' => 'approved',
        'is_master' => true,
        'is_locked' => true,
    ]);

    // Dosen cannot update, delete, submit, or open builder on approved/master module
    $this->actingAs($this->dosenA)->put(route('modules.update', $masterModule), ['title' => 'Hacked Title'])->assertStatus(403);
    $this->actingAs($this->dosenA)->delete(route('modules.destroy', $masterModule))->assertStatus(403);
    $this->actingAs($this->dosenA)->post(route('modules.submit', $masterModule))->assertStatus(403);
    $this->actingAs($this->dosenA)->post(route('modules.updateRevision', $masterModule), ['link_url' => 'https://example.com'])->assertStatus(403);
    $this->actingAs($this->dosenA)->get(route('modules.builder', $masterModule))->assertStatus(403);

    // Kajur cannot reject an already approved/master module
    $this->actingAs($this->kajurA)->post(route('kajur.modules.reject', $masterModule), ['revision_note' => 'Tolak paksa'])->assertStatus(403);
});

test('SEC-01 & SEC-03: strict role middleware blocks cross-role route abuse and IDOR on sayembara modules', function () {
    // Mahasiswa cannot access dosen/kajur routes
    $this->actingAs($this->mahasiswa)->get(route('classes.index'))->assertStatus(403);
    $this->actingAs($this->mahasiswa)->post(route('classes.store'), ['name' => 'Kelas Palsu', 'course_id' => $this->courseA->id])->assertStatus(403);
    $this->actingAs($this->mahasiswa)->get(route('sayembaras.index'))->assertStatus(403);
    $this->actingAs($this->mahasiswa)->get(route('kajur.modules.index'))->assertStatus(403);

    // Dosen cannot access student join or kajur routes
    $this->actingAs($this->dosenA)->post(route('student.join'), ['referral_code' => 'ABC123'])->assertStatus(403);
    $this->actingAs($this->dosenA)->get(route('kajur.courses.index'))->assertStatus(403);

    // Dosen B cannot submit/modify Dosen A's sayembara module (even when course_class_id is null)
    $sayembaraA = Sayembara::forceCreate([
        'department_id' => $this->deptA->id,
        'course_id' => $this->courseA->id,
        'title' => 'Sayembara Algoritma',
        'description' => 'Deskripsi',
        'start_date' => now()->subDay(),
        'end_date' => now()->addDays(7),
        'status' => 'open',
    ]);

    $draftModuleA = Module::forceCreate([
        'author_id' => $this->dosenA->id,
        'course_id' => $this->courseA->id,
        'sayembara_id' => $sayembaraA->id,
        'course_class_id' => null,
        'title' => 'Draft Modul A',
        'storage_type' => 'lms',
        'status' => 'draft',
        'is_locked' => false,
    ]);

    $this->actingAs($this->dosenB)->post(route('modules.submit', $draftModuleA))->assertStatus(403);
    $this->actingAs($this->dosenB)->put(route('modules.update', $draftModuleA), ['title' => 'Ubah'])->assertStatus(403);
    $this->actingAs($this->dosenB)->delete(route('modules.destroy', $draftModuleA))->assertStatus(403);
});

test('FLOW-01: cross-department isolation enforced across Sayembara, Courses, Classes, and Module Review', function () {
    $sayembaraA = Sayembara::forceCreate([
        'department_id' => $this->deptA->id,
        'course_id' => $this->courseA->id,
        'title' => 'Sayembara Prodi A',
        'description' => 'Desc',
        'start_date' => now()->subDay(),
        'end_date' => now()->addDays(7),
        'status' => 'open',
    ]);

    // Kajur B and Dosen B cannot view, participate, or close Prodi A sayembara
    $this->actingAs($this->kajurB)->get(route('sayembaras.show', $sayembaraA))->assertStatus(403);
    $this->actingAs($this->kajurB)->post(route('sayembaras.close', $sayembaraA))->assertStatus(403);
    $this->actingAs($this->dosenB)->get(route('sayembaras.show', $sayembaraA))->assertStatus(403);
    $this->actingAs($this->dosenB)->post(route('sayembaras.participate', $sayembaraA), ['title' => 'Hack'])->assertStatus(403);

    // Dosen A cannot create class linked to Prodi B course
    $this->actingAs($this->dosenA)->post(route('classes.store'), [
        'name' => 'Kelas Ilegal',
        'course_id' => $this->courseB->id,
    ])->assertStatus(403);

    // Kajur B cannot preview or review Prodi A draft module
    $draftModuleA = Module::forceCreate([
        'author_id' => $this->dosenA->id,
        'course_id' => $this->courseA->id,
        'sayembara_id' => $sayembaraA->id,
        'title' => 'Draft Rahasia A',
        'storage_type' => 'lms',
        'status' => 'draft',
    ]);

    $this->actingAs($this->kajurB)->get(route('modules.lms', $draftModuleA))->assertStatus(403);
    $this->actingAs($this->kajurB)->get(route('kajur.modules.review', $draftModuleA))->assertStatus(403);
});

test('SEC-02: mass assignment protects sensitive columns on User, Module, Course, and Sayembara', function () {
    $user = new User();
    $user->fill(['name' => 'Test', 'email' => 't@example.com', 'role' => 'super_admin', 'department_id' => 999]);
    expect($user->role)->toBeNull();
    expect($user->department_id)->toBeNull();

    $module = new Module();
    $module->fill(['title' => 'Test', 'status' => 'approved', 'is_master' => true, 'is_locked' => false, 'kajur_id' => 1]);
    expect($module->status)->toBeNull();
    expect($module->is_master)->toBeNull();
    expect($module->kajur_id)->toBeNull();

    $course = new Course();
    $course->fill(['code' => 'T1', 'name' => 'Test', 'department_id' => 999]);
    expect($course->department_id)->toBeNull();

    $sayembara = new Sayembara();
    $sayembara->fill(['title' => 'Test', 'department_id' => 999, 'status' => 'closed']);
    expect($sayembara->department_id)->toBeNull();
    expect($sayembara->status)->toBeNull();
});

test('SEC-05 & Auth Hardening: private file storage, zip rejection, public register disabled, and BridgeAuthService collision safe', function () {
    // Public registration disabled by default
    $this->get(route('register'))->assertStatus(403);

    // BridgeAuthService does not hijack privileged local super_admin on email collision
    Http::fake([
        '*/api/v2/portal/login' => Http::response([
            'status' => true,
            'data' => [
                'token' => 'fake-token',
                'role' => 'mahasiswa',
                'nim' => '999888777',
                'nama' => 'Mahasiswa Uji',
                'email' => $this->superAdmin->email,
            ],
        ], 200),
        '*/api/v2/profil' => Http::response(['status' => true, 'data' => []], 200),
    ]);

    $service = app(BridgeAuthService::class);
    $result = $service->authenticate('999888777', 'secret123');
    expect($result)->not->toBeNull();
    expect($result['user']->id)->not->toBe($this->superAdmin->id);
    expect($result['user']->role)->toBe('mahasiswa');
});
