<?php

use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Module;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createDepartmentFixture(string $deptName = 'Informatika'): Department
{
    $faculty = Faculty::firstOrCreate(['name' => 'Fakultas Ilmu Tarbiyah dan Keguruan']);

    return Department::firstOrCreate([
        'name' => $deptName,
        'faculty_id' => $faculty->id,
    ]);
}

test('unauthenticated users cannot access student routes', function () {
    $dept = createDepartmentFixture('Informatika');
    $class = CourseClass::create([
        'dosen_id' => User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id])->id,
        'name' => 'Pemrograman Web',
        'referral_code' => 'WEB001',
    ]);

    $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    $this->post(route('student.join'), ['referral_code' => 'WEB001'])->assertRedirect(route('login'));
    $this->get(route('student.class.show', $class))->assertRedirect(route('login'));
});

test('user and course class pivot relationships work correctly', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id]);

    $class = CourseClass::create([
        'dosen_id' => $dosen->id,
        'name' => 'Jaringan Komputer',
        'referral_code' => 'NET101',
    ]);

    $student->joinedClasses()->attach($class->id);

    expect($student->joinedClasses)->toHaveCount(1);
    expect($student->joinedClasses->first()->id)->toBe($class->id);
    expect($class->students)->toHaveCount(1);
    expect($class->students->first()->id)->toBe($student->id);
});

test('student can view dashboard with empty state when no classes joined', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);

    $response = $this->actingAs($student)->get(route('student.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Dasbor Mahasiswa');
    $response->assertSee('Gabung Kelas Baru');
    $response->assertSee('Belum Ada Kelas yang Diikuti');
});

test('student can join same-department class using valid referral code', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id]);
    $course = Course::forceCreate([
        'department_id' => $dept->id,
        'code' => 'IF301',
        'name' => 'Kecerdasan Buatan',
        'credit_hours' => 3,
    ]);

    $class = CourseClass::create([
        'course_id' => $course->id,
        'dosen_id' => $dosen->id,
        'name' => 'Kecerdasan Buatan - Kelas A',
        'referral_code' => 'AI2026',
    ]);

    $response = $this->actingAs($student)->post(route('student.join'), [
        'referral_code' => 'ai2026',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('course_class_user', [
        'course_class_id' => $class->id,
        'user_id' => $student->id,
    ]);

    $dashResponse = $this->actingAs($student)->get(route('student.dashboard'));
    $dashResponse->assertStatus(200);
    $dashResponse->assertSee('Kecerdasan Buatan');
    $dashResponse->assertSee('AI2026');
    $dashResponse->assertSee(route('student.class.show', $class));
});

test('student from another department cannot join class even with valid referral code', function () {
    $deptIF = createDepartmentFixture('Informatika');
    $deptPAI = createDepartmentFixture('Pendidikan Agama Islam');

    $studentPAI = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $deptPAI->id]);
    $dosenIF = User::factory()->create(['role' => 'dosen', 'department_id' => $deptIF->id]);
    $courseIF = Course::forceCreate([
        'department_id' => $deptIF->id,
        'code' => 'IF401',
        'name' => 'Pemrograman Web Lanjut',
        'credit_hours' => 3,
    ]);

    $classIF = CourseClass::create([
        'course_id' => $courseIF->id,
        'dosen_id' => $dosenIF->id,
        'name' => 'Pemrograman Web Lanjut - A',
        'referral_code' => 'IFW999',
    ]);

    $response = $this->actingAs($studentPAI)->post(route('student.join'), [
        'referral_code' => 'IFW999',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
    $this->assertDatabaseMissing('course_class_user', [
        'course_class_id' => $classIF->id,
        'user_id' => $studentPAI->id,
    ]);
});

test('student from another department is blocked from viewing class or reading module even if legacy pivot exists', function () {
    $deptIF = createDepartmentFixture('Informatika');
    $deptPAI = createDepartmentFixture('Pendidikan Agama Islam');

    $studentPAI = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $deptPAI->id]);
    $dosenIF = User::factory()->create(['role' => 'dosen', 'department_id' => $deptIF->id]);
    $courseIF = Course::forceCreate([
        'department_id' => $deptIF->id,
        'code' => 'IF402',
        'name' => 'Basis Data',
        'credit_hours' => 3,
    ]);

    $classIF = CourseClass::create([
        'course_id' => $courseIF->id,
        'dosen_id' => $dosenIF->id,
        'name' => 'Basis Data - A',
        'referral_code' => 'IFDB01',
    ]);

    $moduleIF = Module::forceCreate([
        'course_id' => $courseIF->id,
        'course_class_id' => $classIF->id,
        'author_id' => $dosenIF->id,
        'title' => 'Master Modul Basis Data',
        'storage_type' => 'lms',
        'is_locked' => true,
        'is_master' => true,
        'status' => 'approved',
    ]);

    // Simulate legacy pivot row before cross-department enforcement
    $studentPAI->joinedClasses()->attach($classIF->id);

    $this->actingAs($studentPAI)->get(route('student.class.show', $classIF))->assertStatus(403);
    $this->actingAs($studentPAI)->get(route('modules.lms', $moduleIF))->assertStatus(403);
    $this->actingAs($studentPAI)->get(route('modules.show', $moduleIF))->assertStatus(403);
});

test('joining class fails if referral code is missing', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);

    $response = $this->actingAs($student)->post(route('student.join'), [
        'referral_code' => '',
    ]);

    $response->assertSessionHasErrors(['referral_code']);
});

test('joining class fails if referral code is not found', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);

    $response = $this->actingAs($student)->post(route('student.join'), [
        'referral_code' => 'NOTFOUND99',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('error', 'Kelas tidak ditemukan.');
    $this->assertDatabaseCount('course_class_user', 0);
});

test('joining class fails if student has already joined the class', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id]);

    $class = CourseClass::create([
        'dosen_id' => $dosen->id,
        'name' => 'Algoritma Pemrograman',
        'referral_code' => 'ALGO01',
    ]);

    $student->joinedClasses()->attach($class->id);

    $response = $this->actingAs($student)->post(route('student.join'), [
        'referral_code' => 'ALGO01',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect($student->joinedClasses()->count())->toBe(1);
});

test('student cannot view class detail if not enrolled', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id]);

    $class = CourseClass::create([
        'dosen_id' => $dosen->id,
        'name' => 'Sistem Operasi',
        'referral_code' => 'OS2026',
    ]);

    $response = $this->actingAs($student)->get(route('student.class.show', $class));
    $response->assertStatus(403);
});

test('enrolled student can view class detail and only approved modules', function () {
    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['name' => 'Dr. Budi Santoso', 'role' => 'dosen', 'department_id' => $dept->id]);

    $class = CourseClass::create([
        'dosen_id' => $dosen->id,
        'name' => 'Struktur Data & Algoritma',
        'referral_code' => 'SDA101',
    ]);

    $student->joinedClasses()->attach($class->id);

    Module::forceCreate([
        'course_class_id' => $class->id,
        'title' => 'Modul 1: Pengenalan Pointer',
        'storage_type' => 'pdf',
        'file_path' => 'modules/modul1.pdf',
        'is_locked' => false,
        'status' => 'approved',
    ]);

    Module::forceCreate([
        'course_class_id' => $class->id,
        'title' => 'Modul 2: Linked List (Draft)',
        'storage_type' => 'pdf',
        'file_path' => 'modules/modul2.pdf',
        'is_locked' => true,
        'status' => 'draft',
    ]);

    Module::forceCreate([
        'course_class_id' => $class->id,
        'title' => 'Modul 3: Binary Tree (Waiting Review)',
        'storage_type' => 'pdf',
        'file_path' => 'modules/modul3.pdf',
        'is_locked' => true,
        'status' => 'waiting_review',
    ]);

    $response = $this->actingAs($student)->get(route('student.class.show', $class));

    $response->assertStatus(200);
    $response->assertSee('Struktur Data & Algoritma');
    $response->assertSee('Dr. Budi Santoso');
    $response->assertSee('Modul 1: Pengenalan Pointer');
    $response->assertSee('Lihat Modul');

    $response->assertDontSee('Modul 2: Linked List (Draft)');
    $response->assertDontSee('Modul 3: Binary Tree (Waiting Review)');
});

test('enrolled student can access approved module file via module show route', function () {
    Storage::fake('public');

    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id]);

    $class = CourseClass::create([
        'dosen_id' => $dosen->id,
        'name' => 'Pemrograman Berorientasi Objek',
        'referral_code' => 'PBO001',
    ]);

    $student->joinedClasses()->attach($class->id);

    $dummyFile = 'modules/test_module.pdf';
    Storage::disk('public')->put($dummyFile, '%PDF-1.4 test file content');

    $module = Module::forceCreate([
        'course_class_id' => $class->id,
        'title' => 'Modul PBO 1',
        'storage_type' => 'pdf',
        'file_path' => $dummyFile,
        'is_locked' => false,
        'status' => 'approved',
    ]);

    $response = $this->actingAs($student)->get(route('modules.show', $module));
    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/pdf');
});

test('student cannot access unapproved draft module file via module show route', function () {
    Storage::fake('public');

    $dept = createDepartmentFixture('Informatika');
    $student = User::factory()->create(['role' => 'mahasiswa', 'department_id' => $dept->id]);
    $dosen = User::factory()->create(['role' => 'dosen', 'department_id' => $dept->id]);

    $class = CourseClass::create([
        'dosen_id' => $dosen->id,
        'name' => 'Rekayasa Perangkat Lunak',
        'referral_code' => 'RPL001',
    ]);

    $dummyFile = 'modules/rpl_module.pdf';
    Storage::disk('public')->put($dummyFile, '%PDF-1.4 test file content');

    $module = Module::forceCreate([
        'course_class_id' => $class->id,
        'title' => 'Modul RPL 1 Draft',
        'storage_type' => 'pdf',
        'file_path' => $dummyFile,
        'is_locked' => true,
        'status' => 'draft',
    ]);

    $response = $this->actingAs($student)->get(route('modules.show', $module));
    $response->assertStatus(403);
});
