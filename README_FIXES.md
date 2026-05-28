

### 1. Masalah Routing API (Error 404)
- **File:** `bootstrap/app.php`
- **Kenapa diganti:** Kemarin rute API di frontend kena *404 Not Found* semua. Ternyata di file bootstrap ada settingan `apiPrefix: ''`. Ini bikin Laravel gak pake prefix `/api/` seperti standarnya.
- **Solusi:** Baris `apiPrefix: ''` dihapus, jadi sekarang rutenya balik normal ke `localhost:8000/api/...`

### 2. Masalah CORS Error (Preflight Blocked)
- **File:** `config/cors.php`
- **Kenapa diganti:** Waktu frontend (Vue) nyoba narik data, diblokir sama browser gara-gara *CORS policy*. 
- **Solusi:** Bagian `allowed_origins` aku set jadi `['*']` dan allowed paths juga di-wildcard biar frontend lokal bisa ngakses tanpa diblokir.

### 3. Masalah Vercel Upload Gagal (Forbidden)
- **File:** `config/filesystems.php`, `app/Models/ReimbursementRequest.php`, `app/Models/CompanyDeposit.php`
- **Kenapa diganti:** Waktu mau upload struk, error *Vercel Blob Upload Failed (Forbidden)*. Soalnya driver file-nya dipaksa pake Vercel, sedangkan di lokal kita nggak ada token Vercel-nya. Terus di Model juga ada mutator yang maksa nambahin URL `https://...vercel-storage.com/` ke depan nama file.
- **Solusi:** 
  - Di `filesystems.php`, driver `public` dibalikin ke `'local'`.
  - Di model-model tadi, fungsi/mutator yang nyisipin link Vercel aku hapus total.
  - *Note:* Jangan lupa jalanin `php artisan storage:link` ya kalau buka di laptop baru.

### 4. Data "Total Telah Dibayarkan" Ngaco (Dasbor Finance)
- **File:** `app/Http/Controllers/CompanyDepositController.php` (Fungsi `getBalanceStats`)
- **Kenapa diganti:** Di dasbor Finance, waktu status berubah dari `APPROVED` ke `PAID`, total uang "Telah Dibayarkan" malah balik jadi 0. Ternyata query-nya cuma ngitung yang statusnya `APPROVED` doang.
- **Solusi:** Query-nya aku ubah pakai `whereIn('status', ['APPROVED', 'PAID', 'approved', 'paid'])` biar yang udah lunas (Paid) tetep masuk hitungan.

### 5. Data Karyawan (Total Pengajuan) Kosong
- **File:** `app/Models/Employee.php` & `app/Http/Controllers/EmployeeController.php`
- **Kenapa diganti:** Di frontend halaman Karyawan, kolom "Total Pengajuan" dan "Total Nilai" nggak ada datanya.
- **Solusi:** 
  - Di model `Employee`, aku tambahin relasi `reimbursement_requests()`.
  - Di `EmployeeController@index`, query-nya aku tambahin `withCount('reimbursement_requests')` dan `withSum('reimbursement_requests', 'amount')` supaya data rekapnya langsung kekirim ke frontend.

### 6. Role Akun Berantakan (Seeder)
- **File:** `database/seeders/EmployeeSeeder.php`
- **Kenapa diganti:** Akun Jabar (Staff) malah masuk ke dashboard Admin, dst. Ternyata `role_id`-nya ketukar-tukar pas di-seed.
- **Solusi:** Udah dirapihin sesuai ID standar (Admin=3, Finance=2, Staff=1). Kalo error, tinggal jalanin `php artisan migrate:fresh --seed`.

---
coba test lagi mas nanti *Thank you!* ☕
