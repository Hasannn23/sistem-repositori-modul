<?php

use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use Database\Seeders\CampusDataSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

test('campus data seeder creates all 5 UINSSC S1 faculties, 37 departments, and dummy users correctly', function () {
    $this->seed(CampusDataSeeder::class);

    // 1. Verify all 5 Faculties
    $fitk = Faculty::where('name', 'FITK (Fakultas Ilmu Tarbiyah dan Keguruan)')->first();
    $febi = Faculty::where('name', 'FEBI (Fakultas Ekonomi dan Bisnis Islam)')->first();
    $fasya = Faculty::where('name', 'Fasya (Fakultas Syariah)')->first();
    $fdki = Faculty::where('name', 'FDKI (Fakultas Dakwah dan Komunikasi Islam)')->first();
    $fua = Faculty::where('name', 'FUA (Fakultas Ushuluddin dan Adab)')->first();

    expect($fitk)->not->toBeNull()
        ->and($febi)->not->toBeNull()
        ->and($fasya)->not->toBeNull()
        ->and($fdki)->not->toBeNull()
        ->and($fua)->not->toBeNull()
        ->and(Faculty::count())->toBe(5)
        ->and(Department::count())->toBe(37);

    // 2. Verify department counts per faculty
    expect($fitk->departments()->count())->toBe(16)
        ->and($febi->departments()->count())->toBe(5)
        ->and($fasya->departments()->count())->toBe(5)
        ->and($fdki->departments()->count())->toBe(4)
        ->and($fua->departments()->count())->toBe(7);

    // 3. Verify Dummy Users
    $infoDept = Department::where('name', '(INF) Informatika')->first();
    $hesDept = Department::where('name', '(HES) Hukum Ekonomi Syariah (Muamalah)')->first();

    $kajurInfo = User::where('email', 'kajur.info@kampus.ac.id')->first();
    expect($kajurInfo)->not->toBeNull()
        ->and($kajurInfo->role)->toBe('kajur')
        ->and($kajurInfo->department_id)->toBe($infoDept->id)
        ->and(Hash::check('password', $kajurInfo->password))->toBeTrue();

    $dosenHes = User::where('email', 'dosen.hes@kampus.ac.id')->first();
    expect($dosenHes)->not->toBeNull()
        ->and($dosenHes->role)->toBe('dosen')
        ->and($dosenHes->department_id)->toBe($hesDept->id)
        ->and(Hash::check('password', $dosenHes->password))->toBeTrue();
});

test('campus data seeder is idempotent and can be run multiple times safely', function () {
    $this->seed(CampusDataSeeder::class);
    $initialFaculties = Faculty::count();
    $initialDepartments = Department::count();
    $initialUsers = User::count();

    // Run again
    $this->seed(CampusDataSeeder::class);

    expect(Faculty::count())->toBe($initialFaculties)
        ->and(Department::count())->toBe($initialDepartments)
        ->and(User::count())->toBe($initialUsers);
});

test('database seeder includes campus data seeder', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Faculty::where('name', 'FITK (Fakultas Ilmu Tarbiyah dan Keguruan)')->exists())->toBeTrue()
        ->and(User::where('email', 'kajur.info@kampus.ac.id')->exists())->toBeTrue();
});
