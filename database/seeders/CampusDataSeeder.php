<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CampusDataSeeder extends Seeder
{
    /**
     * Seed official UINSSC Undergraduate (S1) Faculties and Departments idempotently,
     * updating legacy names in-place so existing users/courses/modules keep their IDs.
     */
    public function run(): void
    {
        $campuses = [
            [
                'name' => 'FITK (Fakultas Ilmu Tarbiyah dan Keguruan)',
                'legacy_names' => ['Fakultas Ilmu Tarbiyah dan Keguruan'],
                'departments' => [
                    ['name' => '(INF) Informatika', 'legacy' => ['Informatika', '(INF)Informatika']],
                    ['name' => '(MPI) Manajemen Pendidikan Islam', 'legacy' => ['Manajemen Pendidikan Islam']],
                    ['name' => '(MTK) Matematika', 'legacy' => ['Matematika']],
                    ['name' => '(PAI) Pendidikan Agama Islam', 'legacy' => ['Pendidikan Agama Islam']],
                    ['name' => '(PBA) Pendidikan Bahasa Arab', 'legacy' => ['Pendidikan Bahasa Arab']],
                    ['name' => '(PGMI) Pendidikan Guru Madrasah Ibtidaiyah', 'legacy' => ['Pendidikan Guru Madrasah Ibtidaiyah', '(PGMI) Pendidikan guru Madrasah Ibtidaiyah']],
                    ['name' => '(PIAUD) Pendidikan Islam Anak Usia Dini', 'legacy' => ['Pendidikan Islam Anak Usia Dini']],
                    ['name' => '(PJJPAI) Program Pendidikan Jarak Jauh Pendidikan Agama Islam', 'legacy' => []],
                    ['name' => '(PJJPBA) Program Pendidikan Jarak Jauh Pendidikan Bahasa Arab', 'legacy' => []],
                    ['name' => '(PJJPGMI) Program Pendidikan Jarak Jauh Pendidikan Guru Madrasah Ibtidaiyah', 'legacy' => ['(PJJPGMI) Program Pendidikan Jarak Jauh Pendidikan guru Madrasah Ibtidaiyah']],
                    ['name' => '(TBIND) Tadris Bahasa Indonesia', 'legacy' => ['Tadris Bahasa Indonesia']],
                    ['name' => '(TBI) Tadris Bahasa Inggris', 'legacy' => ['Tadris Bahasa Inggris']],
                    ['name' => '(TBIO) Tadris Biologi', 'legacy' => ['Tadris Biologi']],
                    ['name' => '(TIPS) Tadris Ilmu Pengetahuan Sosial', 'legacy' => ['Tadris Ilmu Pengetahuan Sosial']],
                    ['name' => '(TKIM) Tadris Kimia', 'legacy' => ['Tadris Kimia']],
                    ['name' => '(TMTK) Tadris Matematika', 'legacy' => ['Tadris Matematika']],
                ],
            ],
            [
                'name' => 'FEBI (Fakultas Ekonomi dan Bisnis Islam)',
                'legacy_names' => ['Fakultas Ekonomi dan Bisnis Islam'],
                'departments' => [
                    ['name' => '(AKSYAR) Akuntansi Syariah', 'legacy' => ['Akuntansi Syariah']],
                    ['name' => '(BIOTEK) Bioteknologi', 'legacy' => ['Bioteknologi']],
                    ['name' => '(EKOS) Ekonomi Syariah', 'legacy' => ['Ekonomi Syariah']],
                    ['name' => '(PARIS) Pariwisata Syariah', 'legacy' => ['Pariwisata Syariah']],
                    ['name' => "(PS) Perbankan Syari'ah", 'legacy' => ['Perbankan Syariah', "Perbankan Syari'ah"]],
                ],
            ],
            [
                'name' => 'Fasya (Fakultas Syariah)',
                'legacy_names' => ['Fakultas Syariah'],
                'departments' => [
                    ['name' => '(HES) Hukum Ekonomi Syariah (Muamalah)', 'legacy' => ['Hukum Ekonomi Syariah']],
                    ['name' => '(HK) Hukum Keluarga (Akhwal Syaksiyah)', 'legacy' => ['Hukum Keluarga']],
                    ['name' => '(HTNI) Hukum Tatanegara Islam', 'legacy' => ['Hukum Tatanegara', 'Hukum Tata Negara Islam']],
                    ['name' => '(ILFA) Ilmu Falak', 'legacy' => ['Ilmu Falak']],
                    ['name' => '(PJJHK) Program Pendidikan Jarak Jauh Hukum Keluarga (Akhwal Syaksiyah)', 'legacy' => []],
                ],
            ],
            [
                'name' => 'FDKI (Fakultas Dakwah dan Komunikasi Islam)',
                'legacy_names' => ['Fakultas Dakwah dan Komunikasi Islam'],
                'departments' => [
                    ['name' => '(BKI) Bimbingan dan Konseling Islam', 'legacy' => ['(BKI) Bimbingan Dan Konseling Islam', 'Bimbingan dan Konseling Islam']],
                    ['name' => '(KPI) Komunikasi dan Penyiaran Islam', 'legacy' => ['(KPI) Komunikasi Dan Penyiaran Islam', 'Komunikasi dan Penyiaran Islam']],
                    ['name' => '(PMI) Pengembangan Masyarakat Islam', 'legacy' => ['Pengembangan Masyarakat Islam']],
                    ['name' => '(SA) Sosiologi Agama', 'legacy' => ['Sosiologi Agama']],
                ],
            ],
            [
                'name' => 'FUA (Fakultas Ushuluddin dan Adab)',
                'legacy_names' => ['Fakultas Ushuluddin dan Adab'],
                'departments' => [
                    ['name' => '(AFI) Aqidah dan Filsafat Islam', 'legacy' => ['(AFI) Aqidah Dan Filsafat Islam', 'Aqidah dan Filsafat Islam']],
                    ['name' => '(BSA) Bahasa dan Sastra Arab', 'legacy' => ['(BSA) Bahasa Dan Sastra Arab', 'Bahasa dan Sastra Arab']],
                    ['name' => "(IAT) Ilmu Al-Qur'an dan Tafsir", 'legacy' => ["Ilmu Al-Qur'an dan Tafsir"]],
                    ['name' => '(ILHA) Ilmu Hadis', 'legacy' => ['Ilmu Hadis']],
                    ['name' => '(PJJSPI) Program Pendidikan Jarak Jauh Sejarah Peradaban Islam', 'legacy' => []],
                    ['name' => '(SPI) Sejarah Peradaban Islam', 'legacy' => ['Sejarah Peradaban Islam']],
                    ['name' => '(TAPSI) Tasawuf dan Psikoterapi', 'legacy' => ['(TAPSI) Tasawuf Dan Psikoterapi', 'Tasawuf dan Psikoterapi']],
                ],
            ],
        ];

        $departments = [];

        foreach ($campuses as $facultySpec) {
            $searchNames = array_merge([$facultySpec['name']], $facultySpec['legacy_names']);

            $faculty = Faculty::withTrashed()
                ->whereIn('name', $searchNames)
                ->first();

            if ($faculty) {
                if ($faculty->trashed()) {
                    $faculty->restore();
                }
                if ($faculty->name !== $facultySpec['name']) {
                    $faculty->name = $facultySpec['name'];
                    $faculty->save();
                }
            } else {
                $faculty = Faculty::create([
                    'name' => $facultySpec['name'],
                ]);
            }

            foreach ($facultySpec['departments'] as $deptSpec) {
                $deptSearchNames = array_merge([$deptSpec['name']], $deptSpec['legacy']);

                $department = Department::withTrashed()
                    ->where('faculty_id', $faculty->id)
                    ->whereIn('name', $deptSearchNames)
                    ->first();

                if ($department) {
                    if ($department->trashed()) {
                        $department->restore();
                    }
                    if ($department->name !== $deptSpec['name']) {
                        $department->name = $deptSpec['name'];
                        $department->save();
                    }
                } else {
                    $department = Department::create([
                        'faculty_id' => $faculty->id,
                        'name' => $deptSpec['name'],
                    ]);
                }

                $departments[$deptSpec['name']] = $department;
            }
        }

        $dummyUsers = [
            [
                'email' => 'kajur.info@kampus.ac.id',
                'name' => 'Kajur Informatika',
                'nidn' => '197801012005011001',
                'role' => 'kajur',
                'department_name' => '(INF) Informatika',
            ],
            [
                'email' => 'dosen.info@kampus.ac.id',
                'name' => 'Dosen Informatika',
                'nidn' => '198502022010121002',
                'role' => 'dosen',
                'department_name' => '(INF) Informatika',
            ],
            [
                'email' => 'kajur.hes@kampus.ac.id',
                'name' => 'Kajur Hukum Ekonomi Syariah',
                'nidn' => '197503032003011003',
                'role' => 'kajur',
                'department_name' => '(HES) Hukum Ekonomi Syariah (Muamalah)',
            ],
            [
                'email' => 'dosen.hes@kampus.ac.id',
                'name' => 'Dosen Hukum Ekonomi Syariah',
                'nidn' => '198804042012121004',
                'role' => 'dosen',
                'department_name' => '(HES) Hukum Ekonomi Syariah (Muamalah)',
            ],
        ];

        foreach ($dummyUsers as $user) {
            $department = $departments[$user['department_name']]
                ?? Department::where('name', $user['department_name'])->first();

            $account = User::firstOrNew(['email' => $user['email']]);
            if (! $account->exists) {
                $account->forceFill([
                    'name' => $user['name'],
                    'nidn' => $user['nidn'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                    'department_id' => $department?->id,
                ])->save();
            } elseif (! $account->department_id && $department) {
                $account->department_id = $department->id;
                $account->save();
            }
        }
    }
}
