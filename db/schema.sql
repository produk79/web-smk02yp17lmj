-- ============================================================
-- Skema Database Website SMK Cendekia Nusantara (Turso / SQLite)
-- Seluruh nama tabel & kolom DISESUAIKAN dengan script website:
--   includes/konten.php, includes/data.php, includes/users.php,
--   pages/daftar-ppdb.php, admin/*
-- ============================================================

-- ---------- BERITA & PENGUMUMAN ----------
CREATE TABLE IF NOT EXISTS posts (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    title        TEXT NOT NULL,
    slug         TEXT UNIQUE,
    category     TEXT NOT NULL DEFAULT 'berita',          -- 'berita' | 'pengumuman'
    excerpt      TEXT,                                     -- ringkasan
    content      TEXT,                                     -- isi (HTML)
    image        TEXT,                                     -- nama file di assets/img/ atau uploads/
    author       TEXT,
    is_featured  INTEGER NOT NULL DEFAULT 0,
    published_at TEXT DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_posts_category ON posts(category);

-- ---------- KOMPETENSI KEAHLIAN ----------
CREATE TABLE IF NOT EXISTS jurusan (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT NOT NULL,
    short_name  TEXT,                                      -- RPL, TKJ, DKV, ...
    slug        TEXT UNIQUE,
    icon        TEXT,                                      -- kunci ikon di jurusan_icon()
    akreditasi  TEXT,
    deskripsi   TEXT,                                      -- ringkasan singkat
    detail      TEXT,                                      -- penjelasan lengkap (HTML)
    prospek     TEXT,                                      -- prospek kerja
    image       TEXT
);

-- ---------- GALERI ----------
CREATE TABLE IF NOT EXISTS galeri (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    title       TEXT NOT NULL,
    image       TEXT,
    category    TEXT DEFAULT 'kegiatan',                   -- kegiatan | fasilitas | lomba
    created_at  TEXT DEFAULT (datetime('now'))
);

-- ---------- PRESTASI ----------
CREATE TABLE IF NOT EXISTS prestasi (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    title       TEXT NOT NULL,
    student     TEXT,
    event       TEXT,
    level       TEXT,                                      -- Kota | Provinsi | Nasional
    year        INTEGER
);

-- ---------- SARANA & PRASARANA ----------
CREATE TABLE IF NOT EXISTS sarana (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nama        TEXT NOT NULL,
    ikon        TEXT,                                      -- emoji, mis. 💻
    deskripsi   TEXT,
    urutan      INTEGER DEFAULT 0
);

-- ---------- AGENDA SEKOLAH ----------
CREATE TABLE IF NOT EXISTS agenda (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    title       TEXT NOT NULL,
    date        TEXT,                                      -- YYYY-MM-DD
    time        TEXT,                                      -- mis. 08.00 WIB
    location    TEXT,
    description TEXT
);

-- ---------- KEGIATAN SEKOLAH (dikelola panel admin) ----------
CREATE TABLE IF NOT EXISTS kegiatan (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    judul       TEXT NOT NULL,
    tanggal     TEXT,                                      -- YYYY-MM-DD
    lokasi      TEXT,
    deskripsi   TEXT,
    gambar      TEXT,
    created_at  TEXT DEFAULT (datetime('now'))
);

-- ---------- PENGATURAN (key-value JSON) ----------
-- Kunci yang dipakai: visi_misi, profil, sambutan, api_eksternal, mitra, ppdb
CREATE TABLE IF NOT EXISTS pengaturan (
    kunci  TEXT PRIMARY KEY,
    nilai  TEXT
);

-- ---------- MITRA INDUSTRI (logo perusahaan) ----------
CREATE TABLE IF NOT EXISTS partners (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nama        TEXT NOT NULL,
    logo        TEXT,                                      -- path logo (uploads/... atau img/mitra/...)
    website     TEXT,                                      -- alamat website perusahaan
    urutan      INTEGER DEFAULT 0,
    created_at  TEXT DEFAULT (datetime('now'))
);

-- ---------- STATISTIK SEKOLAH (beranda) ----------
CREATE TABLE IF NOT EXISTS stats (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    angka   INTEGER,
    label   TEXT,
    suffix  TEXT
);

-- ---------- HERO / SLIDER BERANDA ----------
CREATE TABLE IF NOT EXISTS hero_slides (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    title       TEXT NOT NULL,
    image       TEXT NOT NULL,
    caption     TEXT,
    urutan      INTEGER DEFAULT 0,
    aktif       INTEGER DEFAULT 1,
    created_at  TEXT DEFAULT (datetime('now'))
);

-- ---------- PESAN KONTAK ----------
CREATE TABLE IF NOT EXISTS pesan (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nama        TEXT,
    email       TEXT,
    subjek      TEXT,
    isi         TEXT,
    created_at  TEXT DEFAULT (datetime('now'))
);

-- ---------- PENDAFTAR PPDB ----------
CREATE TABLE IF NOT EXISTS pendaftar (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    no_pendaftaran  TEXT UNIQUE,
    nama_lengkap    TEXT NOT NULL,
    nisn            TEXT,
    jenis_kelamin   TEXT,                                  -- 'L' | 'P'
    tempat_lahir    TEXT,
    tanggal_lahir   TEXT,                                  -- YYYY-MM-DD
    asal_sekolah    TEXT,
    provinsi        TEXT,
    kab_kota        TEXT,
    kecamatan       TEXT,
    kelurahan       TEXT,
    rt_rw           TEXT,
    kode_pos        TEXT,
    alamat_lengkap  TEXT,
    no_hp           TEXT,
    email           TEXT,
    username        TEXT,                                  -- untuk login portal siswa
    jalur           TEXT,                                  -- Reguler | Prestasi | Afirmasi
    jurusan_1       TEXT,                                  -- slug jurusan
    jurusan_2       TEXT,
    nama_ayah       TEXT,
    pekerjaan_ayah  TEXT,
    hp_ayah         TEXT,
    nama_ibu        TEXT,
    pekerjaan_ibu   TEXT,
    hp_ibu          TEXT,
    hobi            TEXT,
    minat_bakat     TEXT,
    foto            TEXT,                                  -- uploads/...
    kk              TEXT,                                  -- uploads/... (opsional)
    status          TEXT DEFAULT 'pending',                -- seleksi: pending | lolos | belum_lolos
    status_bayar    TEXT DEFAULT 'belum',                  -- verifikasi administrasi: lunas | belum
    payment_nominal INTEGER DEFAULT 0,
    payment_date    TEXT,
    payment_note    TEXT,
    created_at      TEXT DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_pendaftar_nisn ON pendaftar(nisn);
CREATE INDEX IF NOT EXISTS idx_pendaftar_email ON pendaftar(email);

-- ---------- JALUR / JENIS PPDB (dikelola panel admin) ----------
CREATE TABLE IF NOT EXISTS jenis_ppdb (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nama          TEXT NOT NULL,                            -- Prestasi | Reguler | Afirmasi | ...
    ikon          TEXT,                                     -- emoji, mis. 🏆
    deskripsi     TEXT,
    syarat        TEXT,                                     -- satu syarat per baris
    biaya_mode    TEXT DEFAULT 'gratis',                    -- gratis | nominal
    biaya_nominal INTEGER DEFAULT 0,
    urutan        INTEGER DEFAULT 0
);

-- ---------- JADWAL / TAHAPAN PPDB ----------
CREATE TABLE IF NOT EXISTS jadwal_ppdb (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    tahapan  TEXT NOT NULL,
    mulai    TEXT,                                          -- YYYY-MM-DD
    selesai  TEXT,                                          -- YYYY-MM-DD
    urutan   INTEGER DEFAULT 0
);

-- ---------- DATA SEKOLAH (satu baris, id = 1) ----------
CREATE TABLE IF NOT EXISTS sekolah (
    id          INTEGER PRIMARY KEY,
    nama        TEXT,
    alamat      TEXT,
    provinsi    TEXT,
    kota_kab    TEXT,
    kecamatan   TEXT,
    kelurahan   TEXT,
    telepon     TEXT,
    email       TEXT,
    latitude    TEXT,
    longitude   TEXT,
    maps_url    TEXT,
    maps_embed  TEXT,
    logo        TEXT,
    favicon     TEXT,
    sosmed      TEXT DEFAULT '[]',                          -- JSON: [{nama,url,ikon}]
    updated_at  TEXT
);

-- ---------- PENGHITUNG PENGUNJUNG ----------
CREATE TABLE IF NOT EXISTS pengunjung (
    tanggal  TEXT PRIMARY KEY,
    jumlah   INTEGER DEFAULT 0
);

-- ---------- ANALITIK PENGUNJUNG (khusus panel admin) ----------
CREATE TABLE IF NOT EXISTS kunjungan (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    vid         TEXT,                                  -- id perangkat (cookie)
    ip          TEXT,
    kota        TEXT,
    negara      TEXT,
    perangkat   TEXT,                                  -- Desktop | Tablet | HP
    halaman     TEXT,                                  -- halaman pertama dibuka
    mulai       TEXT DEFAULT (datetime('now')),
    durasi      INTEGER DEFAULT 0,                     -- lama di dalam website (detik)
    tanggal     TEXT
);
CREATE INDEX IF NOT EXISTS idx_kunjungan_vid ON kunjungan(vid);
CREATE INDEX IF NOT EXISTS idx_kunjungan_tanggal ON kunjungan(tanggal);

-- Cache geolokasi IP agar tidak memanggil API berulang
CREATE TABLE IF NOT EXISTS ip_cache (
    ip      TEXT PRIMARY KEY,
    kota    TEXT,
    negara  TEXT,
    dibuat  TEXT DEFAULT (datetime('now'))
);

-- ---------- AKUN PENGGUNA ----------
-- Peran: administrator | tu | guru | siswa | calon (calon = dari PPDB)
CREATE TABLE IF NOT EXISTS users (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    email       TEXT UNIQUE NOT NULL,
    username    TEXT UNIQUE,                               -- untuk login siswa/calon siswa
    password    TEXT NOT NULL,
    nama        TEXT,
    role        TEXT DEFAULT 'calon',
    created_at  TEXT DEFAULT (datetime('now'))
);

-- ---------- HAK AKSES FITUR PANEL ----------
-- Administrator selalu memiliki akses penuh; baris di bawah ini mengatur TU/GURU.
-- Tabel yang sama juga menyimpan izin portal untuk role siswa/calon
-- (fitur: portal, portal-lengkapi, portal-status, portal-password).
CREATE TABLE IF NOT EXISTS role_permissions (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    role     TEXT NOT NULL,
    feature  TEXT NOT NULL,
    allowed  INTEGER NOT NULL DEFAULT 0,
    UNIQUE(role, feature)
);

-- ---------- DATA KARYAWAN / PEGAWAI ----------
CREATE TABLE IF NOT EXISTS karyawan (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    no_induk     TEXT UNIQUE NOT NULL,                     -- nomor induk karyawan
    nama         TEXT NOT NULL,
    jabatan      TEXT,                                     -- jabatan / posisi
    tgl_masuk    TEXT,                                     -- YYYY-MM-DD
    tgl_berhenti TEXT,                                     -- YYYY-MM-DD, kosong = masih aktif
    no_hp        TEXT,
    email        TEXT,
    alamat       TEXT,
    status       TEXT NOT NULL DEFAULT 'aktif',            -- aktif | nonaktif
    catatan      TEXT,
    created_at   TEXT DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_karyawan_status ON karyawan(status);
CREATE INDEX IF NOT EXISTS idx_karyawan_no_induk ON karyawan(no_induk);

-- ---------- DATA AWAL JALUR PPDB ----------
-- INSERT OR IGNORE aman dijalankan berulang: tidak menimpa data yang sudah ada.
INSERT OR IGNORE INTO jenis_ppdb (id, nama, ikon, deskripsi, syarat, biaya_mode, biaya_nominal, urutan) VALUES
(1, 'Prestasi', '🏆', 'Bagi calon siswa berprestasi akademik maupun non-akademik (olahraga, seni, keagamaan) minimal tingkat kota/kabupaten.',
 'Piagam/sertifikat prestasi minimal tingkat kota/kabupaten
Fotokopi rapor semester 1-5 dengan rata-rata minimal 85
Surat keterangan peringkat 10 besar dari sekolah asal
Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL)
Fotokopi Kartu Keluarga (KK)
Pas foto berwarna 3x4 sebanyak 4 lembar', 'gratis', 0, 1),
(2, 'Reguler', '📋', 'Jalur utama dengan seleksi tes potensi akademik dan wawancara. Terbuka untuk seluruh lulusan SMP/MTs.',
 'Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL) asli
Fotokopi Kartu Keluarga (KK)
Fotokopi akta kelahiran
Pas foto berwarna 3x4 sebanyak 4 lembar
Mengikuti tes potensi akademik
Mengikuti wawancara', 'gratis', 0, 2),
(3, 'Afirmasi', '🤝', 'Bagi calon siswa dari keluarga kurang mampu (pemegang KIP/PKH) dan penyandang disabilitas.',
 'Fotokopi KIP/PKH atau surat keterangan tidak mampu
Fotokopi Kartu Keluarga (KK)
Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL)
Pas foto berwarna 3x4 sebanyak 4 lembar
Verifikasi berkas oleh panitia PPDB
Wawancara orang tua/wali', 'gratis', 0, 3);

-- ---------- DATA AWAL JADWAL PPDB ----------
INSERT OR IGNORE INTO jadwal_ppdb (id, tahapan, mulai, selesai, urutan) VALUES
(1, 'Pendaftaran Gelombang 1 (online)', '2027-01-12', '2027-02-28', 1),
(2, 'Verifikasi berkas', '2027-01-13', '2027-03-01', 2),
(3, 'Tes potensi akademik', '2027-03-07', '2027-03-07', 3),
(4, 'Wawancara', '2027-03-08', '2027-03-09', 4),
(5, 'Pengumuman hasil', '2027-03-14', '2027-03-14', 5),
(6, 'Daftar ulang', '2027-03-15', '2027-03-20', 6);
