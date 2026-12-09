# Deployment website

Project ini adalah aplikasi PHP server-side. `index.php`, `pages/*.php`, `admin/*.php`,
session login, upload, mode demo JSON, dan koneksi Turso harus dijalankan oleh server
yang memiliki PHP (misalnya Apache/XAMPP, shared hosting PHP, VPS, atau PHP runtime).

Vercel dan Netlify sebagai static hosting tidak mengeksekusi file PHP. Jika URL seperti
`pages/berita.php` dibuka di sana, server statis mengirim isi file sebagai attachment,
sehingga browser terlihat seperti mengunduh script. Ini bukan masalah pada link berita.

## Pilihan deployment yang benar

1. Deploy folder ini ke hosting PHP, arahkan document root ke folder proyek, lalu isi
   `config.local.php` dengan `TURSO_URL` dan `TURSO_TOKEN` (atau environment variable).
2. Jika tetap memakai Vercel/Netlify, aplikasi harus dimigrasikan ke runtime yang
   didukung (misalnya Next.js/Node atau Netlify Functions). Menambahkan rewrite statis
   saja tidak akan membuat PHP dieksekusi.
3. Jangan mengunggah `config.local.php` yang berisi token database ke repository publik.

Pastikan URL publik menunjuk ke host PHP tersebut. Dengan begitu link berita akan
menjalankan `berita-detail.php` dan membuka halaman detail, bukan mengunduh source.
