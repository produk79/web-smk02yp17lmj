<?php
/**
 * DATA DEMO — dipakai otomatis saat Turso belum dikonfigurasi.
 * Struktur array di sini sama persis dengan tabel di database (db/schema.sql),
 * sehingga begitu Turso aktif, konten diambil dari database tanpa mengubah kode halaman.
 */

function demo_posts() {
    return [
        [
            'id' => 1, 'category' => 'berita', 'title' => 'Siswa RPL Raih Juara 1 LKS Web Technologies Tingkat Provinsi Jawa Timur 2026',
            'slug' => 'siswa-rpl-juara-1-lks-web-technologies-jatim-2026',
            'excerpt' => 'Muhammad Rizky Alfarizi, siswa kelas XII RPL, berhasil meraih juara 1 bidang Web Technologies pada Lomba Kompetensi Siswa (LKS) tingkat Provinsi Jawa Timur.',
            'content' => '<p>Kabupaten Malang — Prestasi membanggakan kembali ditorehkan siswa SMK Cendekia Nusantara. Muhammad Rizky Alfarizi, siswa kelas XII jurusan Rekayasa Perangkat Lunak, berhasil meraih <strong>Juara 1 bidang Web Technologies</strong> pada Lomba Kompetensi Siswa (LKS) tingkat Provinsi Jawa Timur 2026 yang diselenggarakan di Surabaya.</p><p>Dalam kompetisi yang berlangsung selama tiga hari tersebut, Rizky harus membangun aplikasi web lengkap mulai dari perancangan basis data, pengembangan antarmuka, hingga implementasi keamanan aplikasi dalam waktu terbatas.</p><p>"Kunci keberhasilan kami adalah latihan rutin bersama guru pembimbing dan dukungan penuh dari sekolah, termasuk fasilitas laboratorium yang memadai," ujar Rizky seusai pengumuman pemenang.</p><p>Kepala SMK Cendekia Nusantara, Drs. Bambang Suryadi, M.Pd., menyampaikan apresiasi atas capaian ini. "Ini bukti bahwa lulusan kami mampu bersaing di level provinsi. Kami akan terus mendukung Rizky untuk mempersiapkan diri menuju LKS tingkat nasional," tuturnya.</p><p>Atas prestasi ini, Rizky berhak mewakili Jawa Timur pada LKS tingkat nasional yang akan digelar pertengahan tahun 2027. Selamat dan sukses!</p>',
            'image' => 'robotik.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 1,
            'published_at' => '2026-11-28 09:30:00',
        ],
        [
            'id' => 2, 'category' => 'berita', 'title' => 'Kunjungan Industri Jurusan TKRO ke PT Astra Daihatsu Motor',
            'slug' => 'kunjungan-industri-tkro-astra-daihatsu-motor',
            'excerpt' => 'Sebanyak 120 siswa jurusan Teknik Kendaraan Ringan Otomotif mengikuti kunjungan industri ke pabrik PT Astra Daihatsu Motor untuk belajar langsung proses produksi.',
            'content' => '<p>Jakarta — Siswa kelas XI jurusan Teknik Kendaraan Ringan Otomotif (TKRO) SMK Cendekia Nusantara melaksanakan kunjungan industri ke pabrik PT Astra Daihatsu Motor, Sunter, Jakarta Utara. Kegiatan ini merupakan bagian dari program penguatan kompetensi siswa sebelum melaksanakan Praktik Kerja Lapangan (PKL).</p><p>Dalam kunjungan tersebut, para siswa diajak melihat langsung proses produksi kendaraan, mulai dari lini <em>welding</em>, <em>painting</em>, hingga <em>assembly</em>. Mereka juga mendapat penjelasan tentang standar keselamatan kerja (K3) dan budaya kerja 5R yang diterapkan di industri.</p><p>"Pengalaman melihat langsung proses produksi sangat berharga. Kami jadi paham standar kerja yang dibutuhkan industri otomotif," kata Andika Pratama, salah satu peserta.</p><p>Kerja sama antara sekolah dan PT Astra Daihatsu Motor telah berjalan sejak 2021 dan mencakup penyerapan lulusan, pelatihan guru, serta penyelarasan kurikulum.</p>',
            'image' => 'kunjungan.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-11-20 14:00:00',
        ],
        [
            'id' => 3, 'category' => 'berita', 'title' => 'Workshop Desain Grafis Bersama Praktisi Industri Kreatif',
            'slug' => 'workshop-desain-grafis-praktisi-industri-kreatif',
            'excerpt' => 'Jurusan Desain Komunikasi Visual menghadirkan praktisi industri kreatif dalam workshop desain grafis bertema branding produk UMKM lokal.',
            'content' => '<p>Malang — Jurusan Desain Komunikasi Visual (DKV) SMK Cendekia Nusantara menggelar workshop desain grafis bertema <em>"Branding Produk UMKM Lokal"</em>. Kegiatan ini menghadirkan praktisi dari studio desain ternama di Malang, Kak Dinda Ayu Lestari.</p><p>Selama dua hari, siswa belajar proses riset brand, pembuatan moodboard, hingga mendesain logo dan kemasan produk menggunakan aplikasi desain profesional. Hasil karya terbaik akan dipamerkan pada Gelar Karya akhir semester.</p><p>"Kami ingin siswa tidak hanya mahir menggunakan software, tetapi juga memahami proses berpikir desainer profesional," jelas Kak Dinda.</p><p>Workshop ini merupakan bagian dari program <em>teaching factory</em> sekolah yang menghubungkan pembelajaran di kelas dengan kebutuhan nyata dunia industri kreatif.</p>',
            'image' => 'multimedia.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-11-12 10:00:00',
        ],
        [
            'id' => 4, 'category' => 'berita', 'title' => 'Tim Robotik SMK Cendekia Nusantara Lolos ke Kompetisi Robotik Nasional',
            'slug' => 'tim-robotik-lolos-kompetisi-nasional',
            'excerpt' => 'Tim robotik sekolah berhasil lolos babak penyisihan regional dan akan berlaga di Kompetisi Robotik Nasional 2027 kategori Line Follower.',
            'content' => '<p>Malang — Tim Robotik SMK Cendekia Nusantara berhasil meraih tiket ke Kompetisi Robotik Nasional 2027 setelah tampil gemilang pada babak penyisihan regional Jawa Timur. Tim yang beranggotakan siswa jurusan TKJ dan RPL ini unggul dalam kategori <em>Line Follower</em>.</p><p>Robot bernama "GENESIS-X" yang dikembangkan tim mampu menyelesaikan lintasan dengan waktu tercepat kedua se-Jawa Timur. Robot ini menggunakan sensor inframerah dan algoritma PID yang disempurnakan selama tiga bulan persiapan.</p><p>"Kami bangga dengan kerja keras tim. Latihan dilakukan setiap hari setelah jam pelajaran, bahkan di akhir pekan," ujar Pak Hendra Wijaya, S.T., guru pembimbing ekstrakurikuler robotik.</p><p>Tim kini bersiap mengikuti pelatihan intensif sebelum bertanding di tingkat nasional pada Maret 2027 mendatang.</p>',
            'image' => 'lab-komputer.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-11-05 08:45:00',
        ],
        [
            'id' => 5, 'category' => 'berita', 'title' => 'UKK Jurusan TKRO Berstandar Industri Bersama LSP P1',
            'slug' => 'ukk-tkro-berstandar-industri-lsp-p1',
            'excerpt' => 'Uji Kompetensi Keahlian (UKK) jurusan TKRO digelar dengan penguji dari LSP P1 dan asesor industri untuk memastikan kompetensi siswa sesuai standar kerja.',
            'content' => '<p>Malang — Sebanyak 108 siswa kelas XII jurusan Teknik Kendaraan Ringan Otomotif mengikuti Uji Kompetensi Keahlian (UKK) yang diselenggarakan bekerja sama dengan Lembaga Sertifikasi Profesi (LSP) P1 dan asesor dari industri otomotif.</p><p>UKK tahun ini menguji tiga klaster kompetensi: perawatan mesin, perbaikan sistem kelistrikan, dan perbaikan sistem pemindah tenaga. Siswa yang lulus akan memperoleh sertifikat kompetensi yang diakui industri.</p><p>"Sertifikat UKK menjadi bekal penting bagi lulusan untuk bersaing di dunia kerja maupun melanjutkan studi," kata Kepala Program Keahlian TKRO, Bapak Sutrisno, S.Pd.</p><p>Hasil UKK menunjukkan tingkat kelulusan mencapai 96 persen, meningkat dari tahun sebelumnya.</p>',
            'image' => 'bengkel.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-10-28 11:20:00',
        ],
        [
            'id' => 6, 'category' => 'berita', 'title' => 'Gelar Karya P5 dan Bazar Kewirausahaan Siswa Meriah',
            'slug' => 'gelar-karya-p5-bazar-kewirausahaan',
            'excerpt' => 'Projek Penguatan Profil Pelajar Pancasila ditutup dengan gelar karya dan bazar kewirausahaan yang menampilkan produk kreatif siswa.',
            'content' => '<p>Malang — SMK Cendekia Nusantara menggelar Gelar Karya Projek Penguatan Profil Pelajar Pancasila (P5) bertema "Kewirausahaan Digital" di lapangan utama sekolah. Acara ini diramaikan bazar produk kreatif hasil karya siswa dari seluruh jurusan.</p><p>Berbagai produk dipamerkan, mulai dari aplikasi kasir buatan siswa RPL, merchandise hasil desain siswa DKV, layanan cuci motor hemat karya siswa TBSM, hingga produk makanan olahan karya siswa AKL.</p><p>"Melalui P5, siswa belajar kolaborasi, kreativitas, dan jiwa kewirausahaan secara langsung. Banyak produk yang ludes terjual," ujar Ibu Ratna Dewi, S.Pd., koordinator P5.</p><p>Kegiatan ini juga dihadiri orang tua siswa dan masyarakat sekitar yang antusias berbelanja di stan-stan bazar.</p>',
            'image' => 'hero-campus.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-10-20 13:00:00',
        ],
        [
            'id' => 7, 'category' => 'berita', 'title' => 'Pramuka SMK Cendekia Nusantara Raih Juara Umum Jambore Daerah',
            'slug' => 'pramuka-juara-umum-jambore-daerah',
            'excerpt' => 'Kontingen pramuka sekolah berhasil meraih gelar juara umum pada Jambore Daerah Gerakan Pramuka yang diikuti 60 sekolah se-Jawa Timur.',
            'content' => '<p>Batu — Kontingen Pramuka SMK Cendekia Nusantara berhasil meraih gelar <strong>Juara Umum</strong> pada Jambore Daerah Gerakan Pramuka Jawa Timur yang berlangsung di Bumi Perkemahan Selecta, Kota Batu.</p><p>Kontingen yang beranggotakan 40 siswa ini unggul dalam berbagai lomba, di antaranya pioneering, pionering digital, PBB tongkat, dan lomba masak rimba.</p><p>"Kemenangan ini hasil latihan rutin dan kekompakan seluruh anggota. Kami sangat bersyukur," ujar Ketua Kontingen, Salsabila Putri, siswi kelas XI AKL.</p><p>Kepala sekolah menyampaikan bahwa prestasi kepramukaan merupakan bagian dari pembentukan karakter siswa yang menjadi prioritas sekolah.</p>',
            'image' => 'pramuka.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-10-12 16:30:00',
        ],
        [
            'id' => 8, 'category' => 'berita', 'title' => 'Pelantikan Pengurus OSIS dan MPK Periode 2026/2027',
            'slug' => 'pelantikan-pengurus-osis-mpk-2026-2027',
            'excerpt' => 'Kepala sekolah resmi melantik pengurus OSIS dan MPK periode 2026/2027 dalam upacara yang khidmat di lapangan sekolah.',
            'content' => '<p>Malang — Kepala SMK Cendekia Nusantara, Drs. Bambang Suryadi, M.Pd., resmi melantik pengurus OSIS dan Majelis Perwakilan Kelas (MPK) periode 2026/2027 dalam upacara bendera yang berlangsung khidmat.</p><p>Dalam sambutannya, kepala sekolah berpesan agar para pengurus menjadi teladan bagi siswa lain serta mampu menjembatani aspirasi siswa dengan pihak sekolah.</p><p>"Jadilah pemimpin yang melayani, kreatif, dan bertanggung jawab. Kalian adalah wajah sekolah," pesannya.</p><p>Ketua OSIS terpilih, Dimas Aditya Nugraha dari kelas XI RPL, berkomitmen menjalankan program kerja yang berfokus pada pengembangan minat bakat siswa dan kegiatan sosial.</p>',
            'image' => 'kepsek.jpg', 'author' => 'Humas SMKCN', 'is_featured' => 0,
            'published_at' => '2026-10-05 07:30:00',
        ],
        [
            'id' => 9, 'category' => 'pengumuman', 'title' => 'Pendaftaran PPDB Gelombang 1 Dibuka 12 Januari 2027',
            'slug' => 'ppdb-gelombang-1-dibuka-12-januari-2027',
            'excerpt' => 'Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2027/2028 Gelombang 1 dibuka mulai 12 Januari 2027 secara online melalui laman ppdb.',
            'content' => '<p>Diberitahukan kepada seluruh calon peserta didik dan orang tua/wali, bahwa Pendaftaran Peserta Didik Baru (PPDB) SMK Cendekia Nusantara Tahun Ajaran 2027/2028 <strong>Gelombang 1</strong> akan dibuka pada:</p><ul><li>Tanggal: 12 Januari — 28 Februari 2027</li><li>Jalur: Prestasi, Reguler, dan Afirmasi</li><li>Biaya pendaftaran: Gratis</li></ul><p>Pendaftaran dilakukan secara online melalui halaman <a href="' . url_pages('ppdb.php') . '">PPDB</a> di website ini. Informasi lebih lanjut dapat menghubungi panitia PPDB di nomor ' . SITE_HP . ' pada jam kerja.</p><p>Jangan lewatkan kesempatan bergabung menjadi keluarga besar SMK Cendekia Nusantara!</p>',
            'image' => '', 'author' => 'Panitia PPDB', 'is_featured' => 0,
            'published_at' => '2026-12-01 08:00:00',
        ],
        [
            'id' => 10, 'category' => 'pengumuman', 'title' => 'Jadwal Ujian Akhir Semester Ganjil Tahun Ajaran 2026/2027',
            'slug' => 'jadwal-uas-ganjil-2026-2027',
            'excerpt' => 'Ujian Akhir Semester (UAS) Ganjil dilaksanakan 15—20 Desember 2026. Siswa wajib hadir 15 menit sebelum ujian dimulai.',
            'content' => '<p>Diberitahukan kepada seluruh siswa SMK Cendekia Nusantara bahwa Ujian Akhir Semester (UAS) Ganjil Tahun Ajaran 2026/2027 akan dilaksanakan pada <strong>15—20 Desember 2026</strong>.</p><ul><li>Ujian teori: 15—18 Desember 2026</li><li>Ujian praktik kejuruan: 19—20 Desember 2026</li><li>Jam ujian: 07.30 — 12.00 WIB</li></ul><p>Seluruh siswa wajib hadir 15 menit sebelum ujian dimulai, mengenakan seragam lengkap, dan membawa kartu ujian. Siswa yang berhalangan hadir karena sakit wajib menyerahkan surat keterangan dokter.</p><p>Jadwal lengkap per mata pelajaran dapat dilihat di papan pengumuman sekolah atau menghubungi wali kelas masing-masing.</p>',
            'image' => '', 'author' => 'Waka Kurikulum', 'is_featured' => 0,
            'published_at' => '2026-11-30 10:00:00',
        ],
        [
            'id' => 11, 'category' => 'pengumuman', 'title' => 'Pengumuman Penerima Beasiswa Prestasi Semester Ganjil',
            'slug' => 'penerima-beasiswa-prestasi-ganjil',
            'excerpt' => 'Sebanyak 45 siswa dinyatakan lolos seleksi Beasiswa Prestasi. Daftar nama dapat dilihat di papan pengumuman dan website sekolah.',
            'content' => '<p>Berdasarkan hasil seleksi berkas dan wawancara, dengan ini diumumkan bahwa <strong>45 siswa</strong> dinyatakan lolos sebagai penerima Beasiswa Prestasi SMK Cendekia Nusantara Semester Ganjil Tahun Ajaran 2026/2027.</p><p>Beasiswa diberikan dalam bentuk pembebasan biaya SPP selama satu semester bagi siswa berprestasi akademik maupun non-akademik dari keluarga kurang mampu.</p><p>Penerima beasiswa wajib melakukan konfirmasi ke bagian kesiswaan paling lambat <strong>10 Desember 2026</strong> dengan membawa kartu pelajar. Penerima yang tidak melakukan konfirmasi dianggap mengundurkan diri.</p><p>Selamat kepada para penerima beasiswa!</p>',
            'image' => '', 'author' => 'Bagian Kesiswaan', 'is_featured' => 0,
            'published_at' => '2026-11-25 09:00:00',
        ],
        [
            'id' => 12, 'category' => 'pengumuman', 'title' => 'Libur Semester Ganjil dan Hari Efektif Semester Genap',
            'slug' => 'libur-semester-ganjil',
            'excerpt' => 'Libur semester ganjil berlangsung 22 Desember 2026 — 4 Januari 2027. Kegiatan belajar mengajar semester genap dimulai 5 Januari 2027.',
            'content' => '<p>Diberitahukan kepada seluruh siswa dan orang tua/wali bahwa libur semester ganjil Tahun Ajaran 2026/2027 berlangsung pada <strong>22 Desember 2026 — 4 Januari 2027</strong>.</p><p>Kegiatan belajar mengajar (KBM) semester genap dimulai kembali pada <strong>Senin, 5 Januari 2027</strong>. Selama liburan, siswa diharapkan tetap memanfaatkan waktu untuk belajar mandiri dan kegiatan positif lainnya.</p><p>Pengambilan rapor semester ganjil dilaksanakan pada <strong>21 Desember 2026</strong> pukul 08.00 — 12.00 WIB. Orang tua/wali diharapkan hadir untuk menerima rapor putra/putrinya.</p>',
            'image' => '', 'author' => 'Waka Kurikulum', 'is_featured' => 0,
            'published_at' => '2026-11-22 13:00:00',
        ],
        [
            'id' => 13, 'category' => 'pengumuman', 'title' => 'Pendataan Praktik Kerja Lapangan (PKL) Kelas XI',
            'slug' => 'pendataan-pkl-kelas-xi',
            'excerpt' => 'Siswa kelas XI wajib mengisi formulir pendataan PKL melalui wali kelas paling lambat 15 Desember 2026.',
            'content' => '<p>Diberitahukan kepada seluruh siswa kelas XI bahwa pendataan Praktik Kerja Lapangan (PKL) semester genap Tahun Ajaran 2026/2027 telah dibuka.</p><ul><li>Periode PKL: Februari — April 2027 (3 bulan)</li><li>Formulir pendataan: diambil di wali kelas masing-masing</li><li>Batas akhir pengumpulan: 15 Desember 2026</li></ul><p>Sekolah telah menjalin kerja sama dengan lebih dari 120 perusahaan mitra di berbagai bidang. Siswa diperbolehkan mengajukan tempat PKL mandiri dengan persetujuan wali kelas dan guru pembimbing.</p><p>Sosialisasi teknis PKL akan dilaksanakan pada 20 Januari 2027 di aula sekolah.</p>',
            'image' => '', 'author' => 'Bursa Kerja Khusus (BKK)', 'is_featured' => 0,
            'published_at' => '2026-11-18 08:30:00',
        ],
    ];
}

function demo_jurusan() {
    return [
        [
            'id' => 1, 'name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'slug' => 'rekayasa-perangkat-lunak',
            'icon' => 'code', 'akreditasi' => 'A',
            'deskripsi' => 'Mempelajari pengembangan aplikasi dan website, mulai dari analisis kebutuhan, desain, coding, hingga pengujian perangkat lunak.',
            'detail' => '<p>Kompetensi Keahlian Rekayasa Perangkat Lunak (RPL) mempersiapkan siswa menjadi pengembang perangkat lunak yang kompeten. Siswa mempelajari algoritma pemrograman, basis data, pengembangan web dan aplikasi mobile, serta manajemen proyek perangkat lunak.</p><p>Pembelajaran didukung laboratorium komputer modern dengan spesifikasi tinggi dan kurikulum yang diselaraskan dengan kebutuhan industri teknologi.</p>',
            'prospek' => 'Software Developer, Web Developer, Mobile Developer, UI/UX Designer, Database Administrator, Wirausaha Digital',
            'image' => 'lab-komputer.jpg',
        ],
        [
            'id' => 2, 'name' => 'Teknik Komputer dan Jaringan', 'short_name' => 'TKJ', 'slug' => 'teknik-komputer-dan-jaringan',
            'icon' => 'network', 'akreditasi' => 'A',
            'deskripsi' => 'Mempelajari perakitan komputer, instalasi jaringan, administrasi server, dan keamanan jaringan berskala enterprise.',
            'detail' => '<p>Kompetensi Keahlian Teknik Komputer dan Jaringan (TKJ) membekali siswa kemampuan merancang, membangun, dan memelihara infrastruktur jaringan komputer. Materi meliputi perakitan PC, jaringan LAN/WAN, konfigurasi router dan switch, server Linux, hingga dasar-dasar keamanan siber.</p><p>Siswa berkesempatan mengikuti sertifikasi internasional seperti MikroTik (MTCNA) dan Cisco Networking Academy.</p>',
            'prospek' => 'Network Engineer, Network Administrator, Teknisi IT, Cybersecurity Analyst, System Administrator, Wirausaha IT',
            'image' => 'lab-komputer.jpg',
        ],
        [
            'id' => 3, 'name' => 'Desain Komunikasi Visual', 'short_name' => 'DKV', 'slug' => 'desain-komunikasi-visual',
            'icon' => 'design', 'akreditasi' => 'A',
            'deskripsi' => 'Mempelajari desain grafis, fotografi, videografi, dan animasi untuk industri kreatif digital.',
            'detail' => '<p>Kompetensi Keahlian Desain Komunikasi Visual (DKV) mengembangkan kreativitas siswa dalam bidang desain grafis, ilustrasi digital, fotografi, videografi, dan animasi. Siswa belajar menggunakan perangkat lunak standar industri seperti Adobe Photoshop, Illustrator, dan Premiere Pro.</p><p>Hasil karya siswa rutin dipamerkan dan dilombakan di tingkat kota hingga nasional.</p>',
            'prospek' => 'Desainer Grafis, Animator, Video Editor, Content Creator, Fotografer, Art Director',
            'image' => 'multimedia.jpg',
        ],
        [
            'id' => 4, 'name' => 'Teknik Kendaraan Ringan Otomotif', 'short_name' => 'TKRO', 'slug' => 'teknik-kendaraan-ringan-otomotif',
            'icon' => 'car', 'akreditasi' => 'A',
            'deskripsi' => 'Mempelajari perawatan dan perbaikan mesin, kelistrikan, serta sistem pemindah tenaga kendaraan ringan.',
            'detail' => '<p>Kompetensi Keahlian Teknik Kendaraan Ringan Otomotif (TKRO) membekali siswa keterampilan perawatan dan perbaikan kendaraan ringan sesuai standar industri. Bengkel praktik dilengkapi peralatan modern dan bekerja sama dengan jaringan bengkel resmi.</p><p>Siswa lulusan TKRO memiliki tingkat penyerapan kerja yang tinggi di industri otomotif nasional.</p>',
            'prospek' => 'Teknisi Otomotif, Service Advisor, Mekanik Industri, Wirausaha Bengkel, Instruktur',
            'image' => 'bengkel.jpg',
        ],
        [
            'id' => 5, 'name' => 'Teknik dan Bisnis Sepeda Motor', 'short_name' => 'TBSM', 'slug' => 'teknik-dan-bisnis-sepeda-motor',
            'icon' => 'motor', 'akreditasi' => 'A',
            'deskripsi' => 'Mempelajari perawatan, perbaikan, dan kewirausahaan di bidang sepeda motor, bekerja sama dengan pabrikan motor ternama.',
            'detail' => '<p>Kompetensi Keahlian Teknik dan Bisnis Sepeda Motor (TBSM) memadukan keterampilan teknik perawatan sepeda motor dengan jiwa kewirausahaan. Sekolah bekerja sama dengan pabrikan motor ternama sehingga siswa berlatih menggunakan teknologi terkini.</p><p>Siswa juga belajar manajemen bengkel, pemasaran suku cadang, dan layanan pelanggan sebagai bekal membuka usaha sendiri.</p>',
            'prospek' => 'Teknisi Sepeda Motor, Wirausaha Bengkel, Sparepart Specialist, Service Advisor',
            'image' => 'bengkel.jpg',
        ],
        [
            'id' => 6, 'name' => 'Akuntansi dan Keuangan Lembaga', 'short_name' => 'AKL', 'slug' => 'akuntansi-dan-keuangan-lembaga',
            'icon' => 'calc', 'akreditasi' => 'A',
            'deskripsi' => 'Mempelajari pembukuan, perpajakan, dan pengelolaan keuangan menggunakan aplikasi akuntansi komputer.',
            'detail' => '<p>Kompetensi Keahlian Akuntansi dan Keuangan Lembaga (AKL) membekali siswa kemampuan menyusun laporan keuangan, menghitung pajak, dan mengelola keuangan lembaga menggunakan aplikasi akuntansi komputer seperti MYOB dan Accurate.</p><p>Lulusan AKL terserap luas di perbankan, perusahaan, kantor jasa, maupun berwirausaha.</p>',
            'prospek' => 'Staf Akuntansi, Admin Keuangan, Teller Bank, Auditor Junior, Wirausaha',
            'image' => 'gedung.jpg',
        ],
    ];
}

function demo_galeri() {
    return [
        ['id' => 1, 'title' => 'Upacara Bendera Hari Senin', 'image' => 'hero-campus.jpg', 'category' => 'kegiatan'],
        ['id' => 2, 'title' => 'Praktik Komputer Jurusan RPL', 'image' => 'lab-komputer.jpg', 'category' => 'fasilitas'],
        ['id' => 3, 'title' => 'Praktik Bengkel Otomotif', 'image' => 'bengkel.jpg', 'category' => 'fasilitas'],
        ['id' => 4, 'title' => 'Studio Desain DKV', 'image' => 'multimedia.jpg', 'category' => 'fasilitas'],
        ['id' => 5, 'title' => 'Gedung Utama Sekolah', 'image' => 'gedung.jpg', 'category' => 'fasilitas'],
        ['id' => 6, 'title' => 'Kunjungan Industri TKRO', 'image' => 'kunjungan.jpg', 'category' => 'kegiatan'],
        ['id' => 7, 'title' => 'Lomba Robotik Regional', 'image' => 'robotik.jpg', 'category' => 'lomba'],
        ['id' => 8, 'title' => 'Kegiatan Pramuka', 'image' => 'pramuka.jpg', 'category' => 'kegiatan'],
    ];
}

function demo_prestasi() {
    return [
        ['id' => 1, 'title' => 'Juara 1 LKS Web Technologies', 'student' => 'M. Rizky Alfarizi', 'event' => 'LKS Provinsi Jawa Timur', 'level' => 'Provinsi', 'year' => 2026],
        ['id' => 2, 'title' => 'Medali Emas Olimpiade Matematika SMK', 'student' => 'Aulia Rahmawati', 'event' => 'Olimpiade Matematika SMK Nasional', 'level' => 'Nasional', 'year' => 2026],
        ['id' => 3, 'title' => 'Juara 2 Robotik Line Follower', 'student' => 'Tim Robotik SMKCN', 'event' => 'Kompetisi Robotik Nasional', 'level' => 'Nasional', 'year' => 2026],
        ['id' => 4, 'title' => 'Juara 1 Futsal Piala Gubernur', 'student' => 'Tim Futsal SMKCN', 'event' => 'Piala Gubernur Jawa Timur', 'level' => 'Provinsi', 'year' => 2026],
        ['id' => 5, 'title' => 'Best Design Film Pendek Pelajar', 'student' => 'Dinda Ayu Lestari', 'event' => 'Festival Film Pelajar Nasional', 'level' => 'Nasional', 'year' => 2025],
        ['id' => 6, 'title' => 'Juara 3 Akuntansi LKS Nasional', 'student' => 'Nadia Safitri', 'event' => 'LKS Nasional Bidang Akuntansi', 'level' => 'Nasional', 'year' => 2025],
    ];
}

function demo_agenda() {
    return [
        ['id' => 1, 'title' => 'Ujian Akhir Semester Ganjil', 'date' => '2026-12-15', 'time' => '07.30 WIB', 'location' => 'Ruang Kelas Masing-masing', 'description' => 'Ujian teori seluruh mata pelajaran kelas X, XI, dan XII.'],
        ['id' => 2, 'title' => 'Pembagian Rapor Semester Ganjil', 'date' => '2026-12-21', 'time' => '08.00 WIB', 'location' => 'Ruang Kelas Masing-masing', 'description' => 'Orang tua/wali diharapkan hadir mendampingi siswa.'],
        ['id' => 3, 'title' => 'Pembukaan PPDB Gelombang 1', 'date' => '2027-01-12', 'time' => '08.00 WIB', 'location' => 'Online', 'description' => 'Pendaftaran online melalui halaman PPDB website sekolah.'],
        ['id' => 4, 'title' => 'Sosialisasi PKL Kelas XI', 'date' => '2027-01-20', 'time' => '09.00 WIB', 'location' => 'Aula Sekolah', 'description' => 'Penjelasan teknis Praktik Kerja Lapangan semester genap.'],
        ['id' => 5, 'title' => 'Pentas Seni dan Gelar Karya', 'date' => '2027-02-10', 'time' => '08.00 WIB', 'location' => 'Lapangan Utama', 'description' => 'Pagelaran seni siswa dan pameran karya seluruh jurusan.'],
    ];
}

function demo_mitra() {
    return [
        ['id' => 1, 'nama' => 'PT Astra Daihatsu Motor', 'logo' => 'img/mitra/astra.svg', 'website' => 'https://www.astra-daihatsu.com', 'urutan' => 1],
        ['id' => 2, 'nama' => 'Telkom Indonesia', 'logo' => 'img/mitra/telkom.svg', 'website' => 'https://www.telkom.co.id', 'urutan' => 2],
        ['id' => 3, 'nama' => 'PT PLN (Persero)', 'logo' => 'img/mitra/pln.svg', 'website' => 'https://www.pln.co.id', 'urutan' => 3],
        ['id' => 4, 'nama' => 'Bank BRI', 'logo' => 'img/mitra/bri.svg', 'website' => 'https://www.bri.co.id', 'urutan' => 4],
        ['id' => 5, 'nama' => 'Axioo Indonesia', 'logo' => 'img/mitra/axioo.svg', 'website' => 'https://axiooworld.com', 'urutan' => 5],
        ['id' => 6, 'nama' => 'PT Yamaha Indonesia', 'logo' => 'img/mitra/yamaha.svg', 'website' => 'https://www.yamaha-motor.co.id', 'urutan' => 6],
        ['id' => 7, 'nama' => 'Indomaret Group', 'logo' => 'img/mitra/indomaret.svg', 'website' => 'https://www.indomaret.co.id', 'urutan' => 7],
        ['id' => 8, 'nama' => 'GoTo (Gojek-Tokopedia)', 'logo' => 'img/mitra/goto.svg', 'website' => 'https://www.gotocompany.com', 'urutan' => 8],
    ];
}

function demo_sarana() {
    return [
        ['id' => 1, 'ikon' => '💻', 'nama' => '6 Laboratorium Komputer', 'deskripsi' => 'Spesifikasi tinggi dengan jaringan internet fiber 500 Mbps', 'urutan' => 1],
        ['id' => 2, 'ikon' => '🔧', 'nama' => 'Bengkel Otomotif Modern', 'deskripsi' => 'Peralatan perbengkelan standar industri dan bengkel resmi', 'urutan' => 2],
        ['id' => 3, 'ikon' => '🎨', 'nama' => 'Studio Desain & Multimedia', 'deskripsi' => 'Studio foto, video, dan desain dengan perangkat standar industri', 'urutan' => 3],
        ['id' => 4, 'ikon' => '📚', 'nama' => 'Perpustakaan Digital', 'deskripsi' => 'Koleksi 12.000+ buku fisik dan akses e-library', 'urutan' => 4],
        ['id' => 5, 'ikon' => '🏟️', 'nama' => 'Lapangan Olahraga & GOR', 'deskripsi' => 'Lapangan futsal, basket, voli, dan gedung olahraga', 'urutan' => 5],
        ['id' => 6, 'ikon' => '🕌', 'nama' => 'Masjid & Tempat Ibadah', 'deskripsi' => 'Masjid sekolah dan ruang ibadah untuk pembinaan karakter', 'urutan' => 6],
        ['id' => 7, 'ikon' => '🏥', 'nama' => 'Unit Kesehatan Sekolah (UKS)', 'deskripsi' => 'Ruang UKS lengkap dengan tenaga kesehatan', 'urutan' => 7],
        ['id' => 8, 'ikon' => '🍽️', 'nama' => 'Kantin Sehat & Koperasi', 'deskripsi' => 'Kantin higienis dan koperasi siswa untuk praktik kewirausahaan', 'urutan' => 8],
    ];
}

function demo_stats() {
    return [
        ['angka' => 1248, 'label' => 'Siswa Aktif', 'suffix' => '+'],
        ['angka' => 92, 'label' => 'Guru & Tenaga Kependidikan', 'suffix' => ''],
        ['angka' => 6, 'label' => 'Kompetensi Keahlian', 'suffix' => ''],
        ['angka' => 350, 'label' => 'Prestasi Siswa', 'suffix' => '+'],
    ];
}
