<?php

use App\Models\User;

function issueLoginCaptcha($testCase): string
{
    $response = $testCase->get(route('captcha.image'));
    $response->assertStatus(200);

    preg_match_all('/>([A-Z0-9])<\/text>/', $response->getContent(), $matches);

    return implode('', $matches[1] ?? []);
}

test('login screen can be rendered with local SVG captcha', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $response->assertSee('Kode Keamanan (CAPTCHA)');
    $response->assertSee(route('captcha.image'), false);
});

test('captcha image endpoint returns non-cached SVG markup', function () {
    $response = $this->get(route('captcha.image'));

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('image/svg+xml');
    expect($response->headers->get('Cache-Control'))->toContain('no-store');
    expect($response->getContent())->toContain('<svg');
});

test('login fails when captcha is invalid or replayed', function () {
    $user = User::factory()->create();

    $validCode = issueLoginCaptcha($this);

    $wrongResponse = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'captcha' => 'ZZZZZ',
    ]);
    $this->assertGuest();
    $wrongResponse->assertSessionHasErrors(['captcha']);

    // Previous code was consumed on failure so replaying it must also fail
    $replayResponse = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'captcha' => $validCode,
    ]);
    $this->assertGuest();
    $replayResponse->assertSessionHasErrors(['captcha']);
});

test('users can authenticate using the login screen with valid captcha', function () {
    $user = User::factory()->create();
    $code = issueLoginCaptcha($this);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'captcha' => strtolower($code),
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();
    $code = issueLoginCaptcha($this);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
        'captcha' => $code,
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('students can authenticate using SIAKAD bridge API with NIM and captcha', function () {
    $faculty = \App\Models\Faculty::create(['name' => 'Fakultas Ilmu Tarbiyah dan Keguruan']);
    $dept = \App\Models\Department::create([
        'faculty_id' => $faculty->id,
        'name' => 'Informatika',
    ]);

    \Illuminate\Support\Facades\Http::fake([
        '*/api/v2/portal/login' => \Illuminate\Support\Facades\Http::response([
            'status' => true,
            'data' => [
                'username' => '2108101001',
                'nama' => 'Ahmad Fulan',
                'role' => 'mahasiswa',
                'token' => 'tok-mhs-123',
            ],
        ], 200),
        '*/api/v2/profil' => \Illuminate\Support\Facades\Http::response([
            'status' => true,
            'data' => [
                'nim' => '2108101001',
                'nama' => 'Ahmad Fulan',
                'email_kampus' => 'ahmad@uinssc.ac.id',
                'fakultas' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
                'program_studi' => 'S1 - Informatika',
            ],
        ], 200),
    ]);

    $code = issueLoginCaptcha($this);

    $response = $this->post('/login', [
        'nim' => '2108101001',
        'password' => 'rahasia123',
        'captcha' => $code,
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $createdUser = User::where('nim', '2108101001')->first();
    expect($createdUser)->not->toBeNull()
        ->and($createdUser->name)->toBe('Ahmad Fulan')
        ->and($createdUser->role)->toBe('mahasiswa')
        ->and($createdUser->department_id)->toBe($dept->id);
});

test('authentication fails when SIAKAD API returns status false', function () {
    \Illuminate\Support\Facades\Http::fake([
        '*/api/v2/portal/login' => \Illuminate\Support\Facades\Http::response([
            'status' => false,
            'message' => 'NIM atau password salah',
        ], 401),
    ]);

    $code = issueLoginCaptcha($this);

    $response = $this->post('/login', [
        'nim' => '2108109999',
        'password' => 'wrong',
        'captcha' => $code,
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors(['nim']);
});

test('mahasiswa and dosen can authenticate using Bridge API v2 login and profil endpoints', function () {
    $faculty = \App\Models\Faculty::create(['name' => 'ILMU TARBIYAH DAN KEGURUAN']);
    $deptMat = \App\Models\Department::create([
        'faculty_id' => $faculty->id,
        'name' => 'TADRIS MATEMATIKA',
    ]);
    $deptInf = \App\Models\Department::create([
        'faculty_id' => $faculty->id,
        'name' => 'INFORMATIKA',
    ]);

    \Illuminate\Support\Facades\Http::fake([
        '*/api/v2/portal/login' => \Illuminate\Support\Facades\Http::response([
            'status' => true,
            'message' => 'Data Found',
            'count' => 1,
            'data' => [
                'username' => '198810112011012019',
                'nama' => 'BINTANG HADAR',
                'role' => 'dosen',
                'token' => '53|sampletoken123',
            ],
        ], 200),
        '*/api/v2/profil' => \Illuminate\Support\Facades\Http::response([
            'status' => true,
            'message' => 'Data Found',
            'count' => 1,
            'data' => [
                'nip' => '198810112011012019',
                'nidn' => '1234567890',
                'nama' => 'BINTANG HADAR',
                'gelar_depan' => '',
                'gelar_belakang' => 'S.T., M.Kom.',
                'fakultas' => 'ILMU TARBIYAH DAN KEGURUAN',
                'program_studi' => 'S1 - INFORMATIKA',
                'email_kampus' => 'bintanghadar@uinssc.ac.id',
            ],
        ], 200),
    ]);

    $code = issueLoginCaptcha($this);

    $response = $this->post('/login', [
        'email' => '198810112011012019',
        'password' => '123',
        'captcha' => $code,
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $dosenUser = User::where('nim', '198810112011012019')->first();
    expect($dosenUser)->not->toBeNull()
        ->and($dosenUser->name)->toBe('BINTANG HADAR, S.T., M.Kom.')
        ->and($dosenUser->nidn)->toBe('1234567890')
        ->and($dosenUser->email)->toBe('bintanghadar@uinssc.ac.id')
        ->and($dosenUser->role)->toBe('dosen')
        ->and($dosenUser->department_id)->toBe($deptInf->id);
});
