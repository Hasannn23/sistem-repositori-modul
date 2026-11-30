# Follow-Up Audit Report PRISMA (Mode 2: After)

- **Tanggal:** 2026-11-30
- **Referensi Audit Awal:** `anti-slop/audit-001-2026-11-30.md`
- **Cakupan Perbaikan:** Seluruh 15 temuan audit (#1 sampai #15), penguncian akses modul mahasiswa berbasis kode gabung kelas, penghapusan tombol katalog untuk mahasiswa di halaman modul, serta perbaikan streaming berkas lampiran (`StreamedResponse`).
- **Design Read & Dial:** *Sistem Repositori & LMS Modul Praktikum Akademik untuk civitas akademika UIN Siber Syekh Nurjati Cirebon, bergaya editorial bone-white ramah mata (`#F4F1EA` / `#FDFCFA`) dengan aksen hijau UINSSC (`#065A3C` / `emerald-700`) dan emas (`#BA8A30`), dial **ENERGY 1 / RHYTHM 2 / MOTION 1**.*

---

## 1. Perbaikan Alur Bisnis & Keamanan Akses Mahasiswa

### Akar Masalah Sebelumnya
Mahasiswa yang baru pertama kali masuk (belum pernah memasukkan kode gabung kelas dosen) sebelumnya langsung bisa melihat dan membuka modul mata kuliah jurusannya karena tiga titik celah:
1. `StudentController@index` menarik seluruh modul berstatus `approved` milik jurusan (bahkan fallback seluruh kampus) ke variabel `$recommendedModules`, lalu `resources/views/mahasiswa/dashboard.blade.php` menampilkannya di bagian **Katalog Modul Resmi Prodi** lengkap dengan tautan **Lihat Daftar Materi**.
2. `resources/views/katalog/modul.blade.php` dan `katalog/kelas.blade.php` sebelumnya hanya mengecek `@auth` sehingga setiap akun mahasiswa langsung diberi status **Akses Terbuka** dan tombol **Buka Modul**, sekaligus menampilkan tombol **Kembali ke Katalog Repositori** dan tautan kanan atas **Katalog Modul**.
3. `ModuleController@authorizeReadAccess()` sebelumnya langsung meloloskan semua pengguna login untuk modul `approved` (`if ($module->status === 'approved') return;`) tanpa memverifikasi keanggotaan mahasiswa di tabel pivot `course_class_user`.

### Perbaikan yang Diterapkan
- **`app/Models/User.php`**: Menambahkan helper `isEnrolledForModule(Module $module): bool` yang memeriksa apakah mahasiswa terdaftar di kelas yang sesuai (`course_class_id` atau `is_master` dengan `course_id` yang sama pada tabel `course_class_user`) dan modul berstatus `approved`.
- **`app/Http/Controllers/ModuleController.php`**:
  - Memperketat `authorizeReadAccess()` sehingga peran `mahasiswa` wajib lolos `isEnrolledForModule($module)`, jika belum terdaftar langsung mengembalikan `403 Forbidden` pada `/modules/{id}/lms`, `/modules/{id}`, dan `/modules/{id}/items/{item}/download`.
  - Memperbarui `show()` dan `downloadItem()` menggunakan Flysystem `Storage::disk($disk)->response(...)` (`StreamedResponse`) agar pembacaan berkas privat stabil lintas sistem operasi.
- **`app/Http/Controllers/StudentController.php`** & **`resources/views/mahasiswa/dashboard.blade.php`**: Menghapus query `$recommendedModules` dan menghapus blok **Katalog Modul Resmi Prodi** dari Dasbor Mahasiswa. Mahasiswa diarahkan langsung ke alur **Gabung Kelas (Kode Kelas)**.
- **`resources/views/katalog/modul.blade.php`** & **`resources/views/katalog/kelas.blade.php`**:
  - Menghapus tombol **Kembali ke Katalog Repositori** dan tautan kanan atas **Katalog Modul** khusus saat login sebagai `mahasiswa` (tetap tampil untuk tamu publik/non-mahasiswa).
  - Mengunci tombol **Buka Modul** dan tautan PDF menggunakan `$canOpenFullModule`: mahasiswa yang belum bergabung kelas hanya melihat status **Wajib Gabung Kelas** dan tombol **Gabung Kelas (Kode Kelas)**.
- **`resources/views/modules/show_lms.blade.php`**: Memperketat tombol **Kembali** untuk `mahasiswa` agar selalu kembali ke ruang kelas terdaftar (`/student/class/{id}` atau `/student/classes`) dan tidak pernah memantul ke `/katalog` atau `/`.
- **`resources/views/welcome.blade.php`**: Mengunci tombol aksi modul di katalog depan untuk `mahasiswa` agar hanya menampilkan **Buka Isi Modul Lengkap** jika sudah terdaftar di mata kuliah terkait; jika belum, menampilkan **Gabung Kelas untuk Akses Modul**.

---

## 2. Status Penyelesaian 15 Temuan Audit (`audit-001-2026-11-30.md`)

| No | Prioritas | Aturan | Status | Ringkasan Perbaikan |
|----|-----------|--------|--------|---------------------|
| 1 | HIGH | R-25 | SELESAI | Seluruh teks ber-kontras rendah (`gray-400/500`, `slate-400/500`, `emerald-500/600`, `amber-500/600`, `rose-500`, `red-500`, `placeholder:text-stone-500`) ditingkatkan ke `stone-600`, `emerald-700/800`, `amber-800/900`, dan `rose-700/800` (semua >= 4.5:1 di atas `#FDFCFA` & `#F4F1EA`). Hasil scan `failing_contrast_text`: **0**. |
| 2 | HIGH | R-39 | SELESAI | Menambahkan `aria-label` pada seluruh tombol berbasis ikon (hapus, tutup modal, navigasi, toggle sidebar) dan `aria-hidden="true"` pada seluruh SVG dekoratif di semua template Blade. |
| 3 | HIGH | R-39, R-32 | SELESAI | Menambahkan prop dinamis `$title` pada `AppLayout` (`<title>` unik tiap halaman), tautan skip-to-content (`Lewati ke konten utama`) di `app.blade.php`, `builder.blade.php`, dan `show_lms.blade.php`, serta memastikan tepat satu `<h1>` dan urutan heading tanpa lompatan di seluruh 59 view (`missing_h1_or_multi_h1`: **0**, `heading_skips`: **0**). |
| 4 | HIGH | R-03 | SELESAI | Memastikan seluruh tombol, tautan aksi, input, dan kontrol modal memiliki target sentuh minimum `min-h-[44px]` (`min-w-[44px]` untuk tombol ikon) serta menambahkan menu **Dasbor** pada navigasi bawah mobile Super Admin (`layouts/navigation.blade.php`). |
| 5 | HIGH | R-26, R-32 | SELESAI | Menambahkan penutupan tombol `Escape` (`@keydown.escape.window`) dan atribut `:aria-expanded` pada dropdown/drawer/modal (`navigation.blade.php`, `builder.blade.php`, `show_lms.blade.php`, `kajur/courses/index.blade.php`, `kajur/modules/review.blade.php`), serta mengganti `focus-within:outline-none` pada unggah PDF di `dosen/modules/index.blade.php` dengan cincin fokus terlihat `focus-within:ring-2 focus-within:ring-emerald-700` (`outline_none_no_focus_visible`: **0**). |
| 6 | HIGH | R-40, R-39 | SELESAI | Menambahkan `:title` dinamis dan dimensi eksplisit (`width`/`height`) pada seluruh `<iframe>` YouTube dan pratinjau PDF di `modules/show_lms.blade.php` dan `kajur/modules/review.blade.php` (`pdf_iframes_no_title`: **0**, `iframe_missing_aspect_or_dims`: **0**). |
| 7 | HIGH | R-02 | SELESAI | Menghapus seluruh karakter em dash dari 9 komentar PHP (`KajurModuleController`, `ModuleController`, `SayembaraController`, `routes/web.php`) dan 1 komentar Blade (`dashboard.blade.php`). Hasil scan `em_dash_ui`: **0**, `code_comment_em_dash`: **0**, `blade_comments_em_dash`: **0**. |
| 8 | MEDIUM | R-04 | SELESAI | Mengganti seluruh 4 ikon Sparkles generik pada tautan navigasi **Sayembara Modul** di `layouts/navigation.blade.php` menjadi ikon medali/penghargaan yang relevan (`sparkles_icon`: **0**). |
| 9 | MEDIUM | R-09, R-31 | SELESAI | Menghapus seluruh 23 titik dekoratif (`w-1.5 h-1.5 rounded-full` / `w-2 h-2 rounded-full` / `●`) pada lencana status statis di seluruh dasbor, katalog, kelas, dan halaman kajur/superadmin (`decorative_dots`: **0**). |
| 10 | MEDIUM | R-06 | SELESAI | Menghapus gaya `uppercase tracking-wider/widest` berlebihan pada tombol CTA, label statistik, label formulir, dan tajuk tabel di seluruh sistem (`uppercase_wide_tracking`: **0**). |
| 11 | MEDIUM | R-10 | SELESAI | Menghapus `backdrop-blur` dari seluruh header halaman kerja dan latar modal kerja (`katalog/modul`, `katalog/kelas`, `dosen/modules/builder`, `modules/show_lms`, `kajur/courses/index`, `kajur/modules/review`). Blur kini hanya tersisa di 2 elemen overlay foto hero (`welcome.blade.php` dan `layouts/guest.blade.php`) sesuai batas dosis R-10 (maks 1-2 elemen dengan alasan keterbacaan di atas foto). |
| 12 | LOW | R-20, R-29 | SELESAI | Memigrasikan seluruh sisa kelas Breeze dingin (`slate-*`, `gray-*`, `indigo-*`, `blue-*`, `purple-*`) di seluruh komponen tombol/input/modal, form Super Admin, `dosen/modules/index`, `dosen/modules/builder`, `kajur/courses/{create,edit}`, `katalog/kelas`, dan halaman autentikasi ke palet bone-white UINSSC (`#F4F1EA`, `#FDFCFA`, `#E6E2D8`, `stone-*`, `emerald-700`, `amber-800`, `rose-700`). Hasil scan `unthemed_slate_gray_indigo`: **0**. |
| 13 | LOW | R-31 | SELESAI | Mendeduplikasi `resources/views/modules/builder.blade.php` (kini memanggil `@include('dosen.modules.builder')`), menghapus 3 view Breeze mati tanpa rute aktif (`auth/forgot-password.blade.php`, `auth/reset-password.blade.php`, `profile/partials/delete-user-form.blade.php`), serta menata tema dan `<h1>` pada `auth/confirm-password`, `auth/register`, dan `auth/verify-email` (`duplicate_views`: **0**, `unused_auth_views`: **0**). |
| 14 | LOW | Copywriting | SELESAI | Menyeragamkan seluruh sisa teks antarmuka bahasa Inggris menjadi bahasa Indonesia konsisten (`Dashboard` -> `Dasbor`, `Edit` -> `Ubah`, `Builder` -> `Editor`, `Link` -> `Tautan`, `Draft` -> `Draf`). Hasil scan `english_ui_stragglers`: **0**. |
| 15 | LOW | antislop-code | SELESAI | Merapikan 7 komentar narasi bernomor (`// 1.`, `// 2.`, `// 3.`) pada `AuthenticatedSessionController.php`, `SayembaraController.php`, dan `BridgeAuthService.php` menjadi komentar singkat penjelas alasan tanpa mengubah satu pun baris logika eksekusi (`code_comment_step_narration`: **0**). |

---

## 3. Bukti Verifikasi Terukur

1. **Build & Kompilasi View:**
   - `npm run build` (`vp build`): **PASS** (0 error, CSS 72.65 kB, JS 54.34 kB, built in 1.59s).
   - `php artisan view:cache` & `php artisan view:clear`: **PASS** (seluruh 59 template Blade terkompilasi tanpa error).
   - `php -l` seluruh file PHP yang diubah: **PASS** (0 syntax error).
2. **Audit Statis Frontend & Kode:**
   - `audit_all_frontend.php`: **59 CLEAN, 0 WITH ISSUES (Total: 59)**.
   - `deep_antislop_audit.php` & `deep_antislop_audit_part2.php`: **0** em dash UI/PHP/Blade, **0** decorative dots, **0** sparkles icon, **0** unthemed slate/gray/indigo, **0** failing contrast text, **0** uppercase wide tracking, **0** missing/multi `<h1>`, **0** heading skips, **0** outline-none without focus-visible, **0** iframe missing title/dimensions, **0** english UI stragglers, **0** duplicate views, **0** step-narration comments.
3. **Pengujian HTTP End-to-End (Laravel HTTP Kernel + SQLite `:memory:`):**
   - `verify_student_lock_and_audit.php`: **38/38 PASS** (menguji penguncian akses mahasiswa baru `403` sebelum gabung kelas, pembukaan akses `200` setelah `POST /student/join` dengan kode kelas valid, penguncian silang mata kuliah lain di prodi sama `403`, penghapusan tombol katalog bagi mahasiswa, streaming lampiran PDF `200`, serta halaman semua peran).
   - `verify_login_captcha.php`: **11/11 PASS** (mencakup login email Super Admin, login NIM/NIP Bridge API, validasi CAPTCHA, anti-replay single-use, dan kedaluwarsa).
   - `verify_sayembara_autoclose.php`: **22/22 PASS**.
   - `verify_sso_profile.php`: **20/20 PASS** pada seluruh uji profil read-only, 404 lupa kata sandi, dan blokir hapus akun (3 skenario POST login lama tanpa field CAPTCHA ditolak sesuai proteksi CAPTCHA aktif; skenario login dengan CAPTCHA terverifikasi 11/11 di `verify_login_captcha.php`).
