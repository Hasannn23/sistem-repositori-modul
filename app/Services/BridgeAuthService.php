<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BridgeAuthService
{
    /**
     * Build a configured HTTP client for Pustikom Bridge API v2.
     */
    protected function httpClient(?int $timeout = null): PendingRequest
    {
        $timeout ??= (int) config('services.bridge.timeout', 10);
        $client = Http::timeout($timeout)->acceptJson();

        // SSL verification is ON by default; can only be disabled explicitly via SSO_VERIFY_SSL=false in local dev
        if (! config('services.bridge.verify_ssl', true)) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    /**
     * Authenticate credentials against Pustikom Bridge API v2 and synchronize local User.
     *
     * @return array{user: User, token: ?string}|null
     *
     * @throws ValidationException
     */
    public function authenticate(string $loginInput, string $password): ?array
    {
        $baseUrl = rtrim((string) config('services.bridge.base_url', 'https://bridge.uinssc.ac.id'), '/');

        try {
            $response = $this->httpClient()
                ->asForm()
                ->post("{$baseUrl}/api/v2/portal/login", [
                    'username' => $loginInput,
                    'password' => $password,
                ]);

            if (! $response->successful() && $response->status() !== 401) {
                $jsonResponse = $this->httpClient()
                    ->post("{$baseUrl}/api/v2/portal/login", [
                        'username' => $loginInput,
                        'password' => $password,
                    ]);

                if ($jsonResponse->json() !== null) {
                    $response = $jsonResponse;
                }
            }

            if ($response->status() === 404 && $response->json('status') === null) {
                $legacyResponse = $this->httpClient()
                    ->post("{$baseUrl}/api/login", [
                        'username' => $loginInput,
                        'password' => $password,
                    ]);

                if ($legacyResponse->json() !== null) {
                    $response = $legacyResponse;
                }
            }

            if ($response->successful() && $response->json('status') === true) {
                $loginData = (array) ($response->json('data') ?? []);
                $token = $loginData['token'] ?? $response->json('token');
                $apiRole = strtolower((string) ($loginData['role'] ?? 'mahasiswa'));

                if ($apiRole === 'orangtua') {
                    throw ValidationException::withMessages([
                        'email' => 'Akses PRISMA hanya dikhususkan bagi Mahasiswa dan Dosen.',
                        'nim'   => 'Akses PRISMA hanya dikhususkan bagi Mahasiswa dan Dosen.',
                    ]);
                }

                $profileData = $this->fetchProfile($baseUrl, is_string($token) ? $token : null);
                $userData = array_merge($loginData, $profileData);
                $user = $this->syncBridgeUser($userData, $apiRole, $loginInput, $password);

                return [
                    'user'  => $user,
                    'token' => is_string($token) && $token !== '' ? $token : null,
                ];
            }

            $apiMessage = $response->json('message');
            if (is_string($apiMessage) && trim($apiMessage) !== '') {
                throw ValidationException::withMessages([
                    'email' => trim($apiMessage) . ' (Pastikan NIM/NIP dan Password sesuai akun Portal Akademik).',
                    'nim'   => trim($apiMessage) . ' (Pastikan NIM/NIP dan Password sesuai akun Portal Akademik).',
                ]);
            }

            return null;
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // Log full technical detail internally; never expose raw exception text to end users
            Log::error('Bridge API login error', ['exception' => $e->getMessage()]);

            throw ValidationException::withMessages([
                'email' => 'Server autentikasi Portal Akademik (Bridge) sedang tidak dapat dijangkau. Silakan coba beberapa saat lagi.',
                'nim'   => 'Server autentikasi Portal Akademik (Bridge) sedang tidak dapat dijangkau. Silakan coba beberapa saat lagi.',
            ]);
        }
    }

    /**
     * Fetch user profile details from Bridge API v2 using Bearer token.
     *
     * @return array<string, mixed>
     */
    protected function fetchProfile(string $baseUrl, ?string $token): array
    {
        if (empty($token)) {
            return [];
        }

        try {
            $profileResponse = $this->httpClient()
                ->withToken($token)
                ->get("{$baseUrl}/api/v2/profil");

            if ($profileResponse->successful() && $profileResponse->json('status') === true) {
                return (array) ($profileResponse->json('data') ?? []);
            }
        } catch (\Throwable $e) {
            Log::warning('Bridge API profil fetch warning', ['exception' => $e->getMessage()]);
        }

        return [];
    }

    /**
     * Revoke Bridge API Bearer token on logout.
     */
    public function logout(?string $token): void
    {
        if (empty($token)) {
            return;
        }

        try {
            $baseUrl = rtrim((string) config('services.bridge.base_url', 'https://bridge.uinssc.ac.id'), '/');
            $this->httpClient(5)
                ->withToken($token)
                ->post("{$baseUrl}/api/v2/logout");
        } catch (\Throwable $e) {
            Log::info('Bridge API logout skip', ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Synchronize authenticated Bridge user safely without email-collision account takeover.
     */
    protected function syncBridgeUser(array $userData, string $apiRole, string $loginInput, string $rawPassword): User
    {
        $fallbackDomain = (string) config('services.bridge.email_fallback_domain', 'sso.uinssc.ac.id');

        $identifier = trim((string) ($userData['nim'] ?? $userData['nip'] ?? $userData['username'] ?? $loginInput));
        $nidn = ! empty($userData['nidn']) ? trim((string) $userData['nidn']) : ($apiRole === 'dosen' ? $identifier : null);

        $baseName = trim((string) ($userData['nama'] ?? ('Pengguna ' . $identifier)));
        $gelarDepan = trim((string) ($userData['gelar_depan'] ?? ''));
        $gelarBelakang = trim((string) ($userData['gelar_belakang'] ?? ''));
        $fullName = $this->buildFullName($baseName, $gelarDepan, $gelarBelakang);

        $candidateEmails = [
            $userData['email_kampus'] ?? null,
            $userData['email'] ?? null,
        ];
        $resolvedEmail = null;
        foreach ($candidateEmails as $candidate) {
            if (! empty($candidate) && $candidate !== '-' && filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
                $resolvedEmail = strtolower(trim((string) $candidate));
                break;
            }
        }
        if (! $resolvedEmail) {
            $resolvedEmail = strtolower($identifier) . '@' . $fallbackDomain;
        }

        $fakultasName = $userData['fakultas_nama'] ?? $userData['fakultas'] ?? null;
        $prodiName = $userData['program_studi_nama'] ?? $userData['program_studi'] ?? null;
        $departmentId = $this->resolveDepartmentId($prodiName, $fakultasName);

        // Match primarily by strict institutional identifier (nim/nidn) to prevent email-collision takeover
        $existingUser = User::withTrashed()
            ->where(function ($q) use ($identifier, $nidn) {
                $q->where('nim', $identifier)
                    ->when($nidn, fn ($sub) => $sub->orWhere('nidn', $nidn));
            })
            ->first();

        // Fall back to email only for unbound non-privileged accounts to protect super_admin/kajur
        if (! $existingUser) {
            $existingUser = User::withTrashed()
                ->where('email', $resolvedEmail)
                ->whereNull('nim')
                ->whereNull('nidn')
                ->whereNotIn('role', ['super_admin', 'kajur'])
                ->first();
        }

        if ($existingUser && $existingUser->trashed()) {
            $existingUser->restore();
        }

        $targetRole = in_array($apiRole, ['dosen', 'mahasiswa'], true) ? $apiRole : 'mahasiswa';
        if ($existingUser && in_array($existingUser->role, ['kajur', 'super_admin'], true)) {
            $targetRole = $existingUser->role;
        }

        // Prevent unique constraint collision with another user's email
        $emailOccupiedByOther = User::withTrashed()
            ->where('email', $resolvedEmail)
            ->when($existingUser, fn ($q) => $q->where('id', '!=', $existingUser->id))
            ->exists();
        if ($emailOccupiedByOther) {
            $resolvedEmail = strtolower($identifier) . '@' . $fallbackDomain;
        }

        $user = $existingUser ?? new User();
        $user->fill([
            'name'     => $fullName,
            'nim'      => $identifier,
            'nidn'     => $nidn ?? $existingUser?->nidn,
            'email'    => $resolvedEmail,
            'password' => Hash::make($rawPassword ?: Str::random(32)),
        ]);
        // Assign guarded privilege columns explicitly (SEC-02)
        $user->role = $targetRole;
        $user->department_id = $departmentId ?? $existingUser?->department_id;
        $user->save();

        return $user;
    }

    /**
     * Combine base name with academic titles without duplicating degrees already present in `nama`.
     */
    protected function buildFullName(string $baseName, string $gelarDepan, string $gelarBelakang): string
    {
        $name = trim($baseName);
        $compactName = $this->compactAlphaNum($name);

        if ($gelarDepan !== '') {
            $compactFront = $this->compactAlphaNum($gelarDepan);
            if ($compactFront !== '' && ! str_starts_with($compactName, $compactFront)) {
                $name = $gelarDepan . ' ' . $name;
                $compactName = $this->compactAlphaNum($name);
            }
        }

        if ($gelarBelakang !== '') {
            $compactBack = $this->compactAlphaNum($gelarBelakang);
            if ($compactBack !== '' && ! str_contains($compactName, $compactBack)) {
                $name = $name . ', ' . $gelarBelakang;
            }
        }

        return trim($name);
    }

    /**
     * Resolve Department ID accurately by normalizing punctuation/spacing and matching faculty + exact prodi first.
     */
    protected function resolveDepartmentId(?string $prodiName, ?string $fakultasName = null): ?int
    {
        if (empty($prodiName) || trim($prodiName) === '-') {
            return null;
        }

        $cleanProdi = trim((string) preg_replace('/^(S1|S2|S3|D3|D4|Profesi)\s*[-–:]\s*/i', '', trim($prodiName)));
        if ($cleanProdi === '') {
            return null;
        }

        $matchedFaculty = $this->resolveFaculty($fakultasName);
        $inputInfo = $this->parseDepartmentLabel($cleanProdi);

        $allDepartments = Department::all();

        // Pass 1: Exact normalized match inside the matched faculty (prevents "Ekonomi Syariah" -> "Hukum Ekonomi Syariah")
        if ($matchedFaculty) {
            $facultyDepts = $allDepartments->where('faculty_id', $matchedFaculty->id);
            if ($hit = $this->findExactDepartmentMatch($facultyDepts, $inputInfo)) {
                return $hit->id;
            }
        }

        // Pass 2: Exact normalized match globally across all faculties
        if ($hit = $this->findExactDepartmentMatch($allDepartments, $inputInfo)) {
            return $hit->id;
        }

        // Pass 3: Safe specificity-ranked containment match within matched faculty (never cross PJJ vs regular)
        if ($matchedFaculty) {
            $facultyDepts = $allDepartments->where('faculty_id', $matchedFaculty->id);
            if ($hit = $this->findSafeFuzzyDepartmentMatch($facultyDepts, $inputInfo)) {
                return $hit->id;
            }
        }

        // Pass 4: Safe specificity-ranked containment match globally (never cross PJJ vs regular)
        if ($hit = $this->findSafeFuzzyDepartmentMatch($allDepartments, $inputInfo)) {
            return $hit->id;
        }

        // Pass 5: Only create a new department if truly absent, attaching to the resolved faculty
        if (! empty($fakultasName) && trim($fakultasName) !== '-') {
            $faculty = $matchedFaculty
                ?? Faculty::create(['name' => Str::title(strtolower(trim($fakultasName)))]);

            $newDept = Department::create([
                'faculty_id' => $faculty->id,
                'name'       => Str::title(strtolower($cleanProdi)),
            ]);

            return $newDept->id;
        }

        return null;
    }

    /**
     * Resolve Faculty by normalizing abbreviations and "Fakultas" prefix.
     */
    protected function resolveFaculty(?string $fakultasName): ?Faculty
    {
        if (empty($fakultasName) || trim($fakultasName) === '-') {
            return null;
        }

        $target = $this->normalizeFacultyName($fakultasName);
        if ($target === '') {
            return null;
        }

        $faculties = Faculty::all();

        foreach ($faculties as $faculty) {
            $norm = $this->normalizeFacultyName($faculty->name);
            if ($norm === $target || str_contains($norm, $target) || str_contains($target, $norm)) {
                return $faculty;
            }
        }

        return null;
    }

    /**
     * Find exact normalized department match (code, full name, or base name without trailing parenthetical alias).
     *
     * @param  \Illuminate\Support\Collection<int, Department>  $candidates
     * @param  array{code: string, full: string, base: string, is_pjj: bool}  $input
     */
    protected function findExactDepartmentMatch($candidates, array $input): ?Department
    {
        foreach ($candidates as $dept) {
            $cand = $this->parseDepartmentLabel($dept->name);
            if ($cand['is_pjj'] !== $input['is_pjj']) {
                continue;
            }

            if (
                ($input['code'] !== '' && $cand['code'] !== '' && $input['code'] === $cand['code'])
                || ($input['full'] !== '' && ($input['full'] === $cand['full'] || $input['full'] === $cand['base']))
                || ($input['base'] !== '' && ($input['base'] === $cand['full'] || $input['base'] === $cand['base']))
            ) {
                return $dept;
            }
        }

        return null;
    }

    /**
     * Find shortest safe substring match without crossing PJJ/regular boundary.
     *
     * @param  \Illuminate\Support\Collection<int, Department>  $candidates
     * @param  array{code: string, full: string, base: string, is_pjj: bool}  $input
     */
    protected function findSafeFuzzyDepartmentMatch($candidates, array $input): ?Department
    {
        $matches = [];
        foreach ($candidates as $dept) {
            $cand = $this->parseDepartmentLabel($dept->name);
            if ($cand['is_pjj'] !== $input['is_pjj']) {
                continue;
            }

            $needle = $input['base'] ?: $input['full'];
            $haystack = $cand['base'] ?: $cand['full'];

            if ($needle !== '' && $haystack !== '' && (str_contains($haystack, $needle) || str_contains($needle, $haystack))) {
                $matches[] = [
                    'dept' => $dept,
                    'diff' => abs(strlen($haystack) - strlen($needle)),
                ];
            }
        }

        if (empty($matches)) {
            return null;
        }

        usort($matches, fn ($a, $b) => $a['diff'] <=> $b['diff']);

        return $matches[0]['dept'];
    }

    /**
     * Parse and normalize a department label into comparable code, full, base, and PJJ flag.
     *
     * @return array{code: string, full: string, base: string, is_pjj: bool}
     */
    protected function parseDepartmentLabel(string $label): array
    {
        $raw = trim($label);
        $code = '';

        if (preg_match('/^\(([A-Za-z0-9]+)\)\s*(.+)$/', $raw, $m)) {
            $code = strtolower($m[1]);
            $raw = trim($m[2]);
        }

        $isPjj = (bool) preg_match('/\b(pjj|jarak\s+jauh)\b/i', $raw) || str_starts_with($code, 'pjj');

        // Expand common PJJ shorthand like "PJJ PAI", "PJJ PBA", "PJJ PGMI", "PJJ HK", "PJJ SPI"
        $expanded = preg_replace('/\bprogram\s+pendidikan\s+jarak\s+jauh\b/i', 'pjj', $raw) ?? $raw;
        $expanded = preg_replace('/\bpendidikan\s+jarak\s+jauh\b/i', 'pjj', $expanded) ?? $expanded;

        $shorthandMap = [
            '/\bpjj\s+pai\b/i'  => 'pjj pendidikan agama islam',
            '/\bpjj\s+pba\b/i'  => 'pjj pendidikan bahasa arab',
            '/\bpjj\s+pgmi\b/i' => 'pjj pendidikan guru madrasah ibtidaiyah',
            '/\bpjj\s+hk\b/i'   => 'pjj hukum keluarga',
            '/\bpjj\s+spi\b/i'  => 'pjj sejarah peradaban islam',
        ];
        foreach ($shorthandMap as $pattern => $replacement) {
            $expanded = preg_replace($pattern, $replacement, $expanded) ?? $expanded;
        }

        $withoutTrailingParen = trim((string) preg_replace('/\s*\([^)]*\)\s*$/', '', $expanded));

        return [
            'code'   => $code,
            'full'   => $this->normalizeAcademicText($expanded),
            'base'   => $this->normalizeAcademicText($withoutTrailingParen),
            'is_pjj' => $isPjj,
        ];
    }

    protected function normalizeFacultyName(string $label): string
    {
        $text = trim($label);
        if (preg_match('/\(([^)]+)\)/', $text, $m)) {
            $text = $m[1];
        }
        $text = preg_replace('/^fakultas\s+/i', '', trim($text)) ?? $text;

        return $this->normalizeAcademicText($text);
    }

    protected function normalizeAcademicText(string $text): string
    {
        $s = strtolower(trim($text));
        // Remove apostrophes/backticks (e.g., "Syari'ah" -> "syariah", "Al-Qur'an" -> "alquran")
        $s = str_replace(["'", '’', '`'], '', $s);
        // Normalize common Indonesian spacing variants
        $s = str_replace(['al-quran', 'al quran'], 'alquran', $s);
        $s = str_replace('tata negara', 'tatanegara', $s);
        // Replace remaining punctuation with space and collapse whitespace
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s) ?? $s;

        return trim($s);
    }

    protected function compactAlphaNum(string $text): string
    {
        return strtolower((string) preg_replace('/[^a-z0-9]+/i', '', $text));
    }
}
