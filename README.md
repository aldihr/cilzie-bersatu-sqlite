<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# Deploy ke Vercel

Repository ini memakai `Dockerfile.vercel` dan FrankenPHP pada Vercel Container Runtime. Deploy ini tidak memakai PHP runtime community. Container Runtime Vercel masih berstatus beta.

## Layanan produksi yang diperlukan

- Database PostgreSQL (misalnya Neon melalui Marketplace Vercel) atau MySQL yang dapat diakses dari Vercel. SQLite lokal tidak ikut dibangun atau diunggah.
- Amazon S3 untuk gambar berita dan unggahan baru. Vercel container memiliki filesystem sementara; file yang ditulis di sana tidak boleh dianggap persisten. Konfigurasi Laravel saat ini memakai AWS SDK standar melalui `AWS_ACCESS_KEY_ID` dan `AWS_SECRET_ACCESS_KEY` yang disimpan sebagai secret environment variable di Vercel. Integrasi S3 Marketplace Vercel menggunakan OIDC; konfigurasi PHP/Flysystem ini belum menukar token OIDC secara otomatis. Gunakan mekanisme kredensial yang kompatibel dengan AWS SDK PHP sebelum mengaktifkan bucket produksi; jangan menganggap OIDC sudah tersambung hanya karena integration terpasang.
- Environment variable produksi di Vercel: `APP_KEY`, `APP_URL`, `DB_CONNECTION=pgsql`, `DB_URL` (URL PostgreSQL pooled dengan SSL), serta `FILESYSTEM_PUBLIC_DRIVER=s3`, `AWS_DEFAULT_REGION` (atau `AWS_REGION`), `AWS_BUCKET` (atau `S3_BUCKET_NAME`), `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, dan `AWS_URL` untuk URL publik/CDN bucket. Simpan key sebagai secret environment variable dan beri IAM policy minimum untuk objek di bucket berita. `AWS_ENDPOINT` dipakai hanya untuk endpoint S3-compatible lain. Untuk autentikasi OIDC Vercel tanpa access key, integrasi harus dibuat dan diverifikasi khusus pada runtime PHP sebelum digunakan.

Siapkan PostgreSQL eksternal yang dapat dijangkau Vercel (misalnya Neon), lalu atur S3 agar URL objek berita dapat dibaca publik atau melalui CDN dan batasi IAM policy ke bucket/prefix berita yang diperlukan. Jangan memasukkan kredensial ke Git. Untuk sesi admin lintas instance, gunakan `SESSION_DRIVER=cookie`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, dan `SESSION_SAME_SITE=lax`. Gunakan `CACHE_STORE=database` supaya rate limit login berbagi cache durable antarkontainer; migration Laravel sudah membuat tabel cache. Gunakan `QUEUE_CONNECTION=sync` karena tidak ada worker antrean berjalan dalam container ini.

`FILESYSTEM_PUBLIC_DRIVER` default-nya tetap `local` untuk pengembangan. Disk `public` dapat diarahkan ke endpoint S3-compatible melalui variable AWS di atas. Vite assets dibangun di dalam Docker image.

## Data dan migration

Deploy tidak menjalankan migration otomatis. Periksa target database, ambil backup, lalu jalankan `php artisan migrate --force` hanya setelah memastikan database target yang benar dan menyetujui perubahan skema. Tidak ada perintah `migrate:fresh`, `db:wipe`, atau seeder yang dijalankan saat container start.

Database SQLite lokal dan konten berita lokal tidak dikirim ke Vercel. Jika berita/admin lokal perlu dipindahkan, lakukan ekspor dan impor terencana ke database produksi, lalu unggah dua gambar awal di `storage/app/public/berita` ke bucket dengan path yang sama (`berita/<nama-file>`). Dua JPG tersebut tetap termasuk source repository, tetapi aplikasi produksi mengambil gambar melalui disk publik S3.

Admin login tetap dilindungi middleware `admin` dan rate limit 5 percobaan per menit. Migration skema harus tersedia dan akun admin perlu dibuat di database produksi sebelum dashboard dapat digunakan; gunakan command `php artisan cilzie:make-admin` pada lingkungan yang terhubung ke database produksi, atau buat akun melalui prosedur operasional yang aman.

Pastikan `APP_DEBUG=false` dan buat `APP_KEY` baru untuk produksi. Jangan gunakan `.env` lokal sebagai konfigurasi produksi.
