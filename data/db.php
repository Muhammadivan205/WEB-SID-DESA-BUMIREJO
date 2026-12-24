<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : data/db.php
 * Deskripsi   : Central Data Engine & CRUD Handler (JSON Flat Database)
 * ==============================================================================
 */

defined('BASEPATH') or define('BASEPATH', true);
date_default_timezone_set('Asia/Jakarta');

if (!function_exists('format_tanggal_indo')) {
    /**
     * Format tanggal/jam WIB dengan nama bulan Bahasa Indonesia.
     */
    function format_tanggal_indo($with_time = false) {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $tgl = date('d') . ' ' . ($bulan[(int)date('n')] ?? date('F')) . ' ' . date('Y');
        if ($with_time) {
            return $tgl . ', ' . date('H:i') . ' WIB';
        }
        return $tgl;
    }
}

$data_file = __DIR__ . '/desa_data.json';

// Inisialisasi data kontekstual lengkap
function get_default_dataset() {
    return [
        'aparatur' => [
            [
                'id' => 1,
                'nama' => 'MUHAMMAD NUR',
                'jabatan' => 'Kepala Desa',
                'nip_niap' => '3308091008740003',
                'pangkat' => 'Penata Tk. I / IV b',
                'status' => 'Aktif',
                'periode' => '2019 – 2026',
                'foto' => 'https://desabumirejo.magelangkab.go.id/desa-lokasi/upload/user_pict/kecil_WSCbM3_WhatsApp+Image+2022-11-03+at+11.27.32.jpeg',
                'tupoksi' => 'Memimpin penyelenggaraan pemerintahan desa, membina ketentraman dan ketertiban, serta mewakili desa di dalam dan di luar pengadilan.'
            ],
            [
                'id' => 2,
                'nama' => 'AGUS PRIYONO, S.A.P.',
                'jabatan' => 'Sekretaris Desa',
                'nip_niap' => '19820315 200901 1 008',
                'pangkat' => 'Penata Muda / III a',
                'status' => 'Aktif',
                'periode' => '2019 – Sekarang',
                'foto' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80',
                'tupoksi' => 'Mengkoordinasikan tugas teknis kewilayahan dan administrasi umum perumusan kebijakan desa serta penyusunan APBDes.'
            ],
            [
                'id' => 3,
                'nama' => 'BAMBANG HERMANTO',
                'jabatan' => 'Kasi Pemerintahan',
                'nip_niap' => '19850620 201402 1 005',
                'pangkat' => 'Pengatur Tk. I / II d',
                'status' => 'Aktif',
                'periode' => '2018 – Sekarang',
                'foto' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=400&q=80',
                'tupoksi' => 'Mengelola administrasi kependudukan, pertanahan desa, ketentraman ketertiban, dan fasilitasi pemilu/pilkades.'
            ],
            [
                'id' => 4,
                'nama' => 'SITI NURJANAH, S.Pd.',
                'jabatan' => 'Kasi Kesejahteraan',
                'nip_niap' => '19891104 201603 2 004',
                'pangkat' => 'Pengatur / II c',
                'status' => 'Aktif',
                'periode' => '2020 – Sekarang',
                'foto' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80',
                'tupoksi' => 'Melaksanakan pembangunan sarana prasarana perdesaan, kesehatan, pemberdayaan kelompok tani, dan penyaluran bansos.'
            ],
            [
                'id' => 5,
                'nama' => 'TRI WAHYUDI',
                'jabatan' => 'Kasi Pelayanan',
                'nip_niap' => '19910408 201704 1 002',
                'pangkat' => 'Pengatur Muda Tk. I / II b',
                'status' => 'Aktif',
                'periode' => '2021 – Sekarang',
                'foto' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=400&q=80',
                'tupoksi' => 'Melayani registrasi surat-menyurat warga, pencatatan nikah, SKU, SKCK, dan penyuluhan sosial kemasyarakatan.'
            ],
            [
                'id' => 6,
                'nama' => 'ENDANG RAHAYU, S.E.',
                'jabatan' => 'Kaur Keuangan (Bendahara)',
                'nip_niap' => '19920817 201805 2 001',
                'pangkat' => 'Pengatur / II c',
                'status' => 'Aktif',
                'periode' => '2020 – Sekarang',
                'foto' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=400&q=80',
                'tupoksi' => 'Mengelola penatausahaan keuangan desa, sistem perbankan kas desa, SPJ, dan pencairan alokasi dana desa.'
            ],
            [
                'id' => 7,
                'nama' => 'JOKO SUSILO',
                'jabatan' => 'Kaur Perencanaan & Umum',
                'nip_niap' => '19880210 201503 1 007',
                'pangkat' => 'Pengatur / II c',
                'status' => 'Aktif',
                'periode' => '2019 – Sekarang',
                'foto' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80',
                'tupoksi' => 'Menyusun dokumen perencanaan desa (RPJMDes, RKPDes), inventarisasi aset desa, dan sarana perlengkapan balai.'
            ]
        ],
        'tentang' => [
            'visi' => 'Terwujudnya Desa Bumirejo yang Religius, Mandiri, Berdaya Agraris, Transparan, dan Sejahtera Berkelanjutan Menuju Era Digital.',
            'misi' => [
                'Mewujudkan tata kelola kepemerintahan desa yang bersih, transparan, akuntabel, dan bebas dari pungutan liar.',
                'Meningkatkan kualitas pelayanan administrasi kependudukan yang cepat, mudah, dan ramah berbasis digital.',
                'Mengoptimalkan sektor pertanian organik, peternakan, dan irigasi desa sebagai pilar kedaulatan pangan lokal.',
                'Mendorong pertumbuhan UMKM olahan pangan dan kerajinan warga melalui fasilitasi permodalan dan kemitraan BUMDes.',
                'Meningkatkan derajat kesehatan masyarakat melalui pemenuhan gizi balita, posyandu terpadu, dan sanitasi ramah lingkungan.',
                'Memelihara kelestarian nilai-nilai luhur kearifan lokal, gotong royong, dan kerukunan antarumat beragama.'
            ],
            'sejarah' => 'Desa Bumirejo secara historis berakar dari kata "Bumi" yang berarti tanah tumpah darah dan "Rejo" yang dalam bahasa Jawa bermakna kemakmuran, ketentraman, dan keramaian yang berkah. Terletak strategis di jalur persimpangan antara Kota Mungkid dan Purworejo, kawasan ini sejak era kolonial dan awal kemerdekaan dikenal sebagai lumbung pangan dan sentra pertanian padi serta perkebunan rakyat di lembah Panca Arga Kabupaten Magelang.',
            'geografis' => 'Desa Bumirejo merupakan salah satu dari 16 desa/kelurahan di Kecamatan Mungkid, Kabupaten Magelang, Jawa Tengah. Memiliki luas wilayah sekitar 248,50 hektar dengan topografi dataran bergelombang ringan di ketinggian 280-350 meter di atas permukaan laut (mdpl), beriklim tropis dengan curah hujan rata-rata 2.400 mm/tahun.',
            'luas_wilayah' => '248,50 Hektar',
            'batas_utara' => 'Desa Progowati dan Sungai Progo',
            'batas_selatan' => 'Desa Pabelan, Kec. Mungkid',
            'batas_timur' => 'Kelurahan Mendut, Kec. Mungkid',
            'batas_barat' => 'Kecamatan Borobudur (Kabupaten Magelang)'
        ],
        'lembaga' => [
            [
                'id' => 1,
                'nama' => 'Badan Permusyawaratan Desa (BPD)',
                'singkatan' => 'BPD',
                'ketua' => 'Drs. H. Mulyadi',
                'anggota_count' => 7,
                'deskripsi' => 'Lembaga permusyawaratan perwakilan warga desa yang berfungsi mengawasi kinerja Kepala Desa, menampung aspirasi masyarakat, dan menyusun Peraturan Desa bersama Pemdes.',
                'tupoksi' => 'Membahas dan menyepakati Rancangan Peraturan Desa, menampung dan menyalurkan aspirasi masyarakat Bumirejo, melakukan pengawasan kinerja Kepala Desa.'
            ],
            [
                'id' => 2,
                'nama' => 'Lembaga Pemberdayaan Masyarakat Desa',
                'singkatan' => 'LPMD',
                'ketua' => 'Ir. Sukirman',
                'anggota_count' => 9,
                'deskripsi' => 'Mitra strategis pemerintah desa dalam menggerakkan prakarsa, partisipasi, dan swadaya gotong royong warga dalam setiap derap pembangunan fisik dan pemberdayaan.',
                'tupoksi' => 'Penyusunan rencana pembangunan yang partisipatif, penggerak swadaya gotong royong masyarakat, dan pemantau pelaksanaan pembangunan di tiap dusun.'
            ],
            [
                'id' => 3,
                'nama' => 'Tim Penggerak Pemberdayaan Kesejahteraan Keluarga',
                'singkatan' => 'TP-PKK',
                'ketua' => 'Ny. Hj. Sri Wahyuni Suranto',
                'anggota_count' => 24,
                'deskripsi' => 'Gerakan nasional yang tumbuh dari bawah, dikelola oleh perempuan untuk membangun keluarga mandiri, sehat, sejahtera lahir dan batin di seluruh dasawisma dusun.',
                'tupoksi' => 'Menjalankan 10 Program Pokok PKK, pembinaan posyandu balita dan lansia, pencegahan stunting, pelatihan keterampilan boga dan ekonomi kreatif ibu-ibu.'
            ],
            [
                'id' => 4,
                'nama' => 'Karang Taruna Tunas Harapan',
                'singkatan' => 'Karang Taruna',
                'ketua' => 'Rizky Kurniawan, S.Pd.',
                'anggota_count' => 32,
                'deskripsi' => 'Wadah pembinaan dan pengembangan generasi muda desa Bumirejo di bidang kepemudaan, olahraga, seni budaya tradisional, dan wirausaha digital.',
                'tupoksi' => 'Penyelenggaraan event turnamen olahraga desa, pelatihan kewirausahaan pemuda, pengelolaan peringatan HUT RI, dan relawan siaga bencana desa.'
            ],
            [
                'id' => 5,
                'nama' => 'Satuan Perlindungan Masyarakat (Satlinmas)',
                'singkatan' => 'Satlinmas',
                'ketua' => 'Kuswanto (Danton)',
                'anggota_count' => 18,
                'deskripsi' => 'Unsur warga terlatih yang disiapkan untuk membantu penanggulangan ketentraman dan ketertiban umum, pengamanan pos ronda, serta tanggap darurat bencana.',
                'tupoksi' => 'Pengamanan giat kemasyarakatan, ronda malam pos kamling lingkungan, pengamanan TPS pemilu/pilkades, dan respon cepat tanggap darurat bencana Merapi.'
            ]
        ],
        'dusun' => [
            [
                'id' => 1,
                'nama' => 'Dusun Bumirejo I',
                'kadus' => 'Wardoyo',
                'rw' => 2,
                'rt' => 6,
                'kk' => 312,
                'jiwa' => 1084,
                'potensi' => 'Sentra perniagaan desa, warung makan lokal, kerajinan sangkar burung, dan dekat dengan akses Balai Desa.'
            ],
            [
                'id' => 2,
                'nama' => 'Dusun Bumirejo II',
                'kadus' => 'Supriyanto',
                'rw' => 2,
                'rt' => 5,
                'kk' => 285,
                'jiwa' => 978,
                'potensi' => 'Pertanian padi semi-organik, budidaya ikan lele kolam terpal, dan kelompok dasawisma aktif.'
            ],
            [
                'id' => 3,
                'nama' => 'Dusun Paremono Asri',
                'kadus' => 'Haryanto',
                'rw' => 2,
                'rt' => 4,
                'kk' => 240,
                'jiwa' => 845,
                'potensi' => 'Kawasan persawahan irigasi teknis terluas (45 ha), Gapoktan Sumber Makmur, dan lumbung beras mentik wangi.'
            ],
            [
                'id' => 4,
                'nama' => 'Dusun Karangrejo',
                'kadus' => 'Sutrisno',
                'rw' => 2,
                'rt' => 5,
                'kk' => 265,
                'jiwa' => 912,
                'potensi' => 'Produksi emping melinjo rumahan, peternakan kambing peranakan etawa, dan sanggar kesenian tari jathilan.'
            ],
            [
                'id' => 5,
                'nama' => 'Dusun Gondang Mandiri',
                'kadus' => 'Ahmad Fauzi',
                'rw' => 1,
                'rt' => 3,
                'kk' => 175,
                'jiwa' => 620,
                'potensi' => 'Kebun bibit tanaman buah (alpukat miki & kelengkeng), perkebunan vanili mikro, dan suasana pedesaan asri.'
            ]
        ],
        'apbdes' => [
            'tahun' => 2026,
            'pendapatan_total' => 2148500000,
            'pendapatan_rincian' => [
                ['sumber' => 'Dana Desa (DDS APBN)', 'jumlah' => 928400000, 'persen' => 43.2],
                ['sumber' => 'Alokasi Dana Desa (ADD Kab. Magelang)', 'jumlah' => 742100000, 'persen' => 34.5],
                ['sumber' => 'Bagi Hasil Pajak & Retribusi Daerah (PBH)', 'jumlah' => 185000000, 'persen' => 8.6],
                ['sumber' => 'Pendapatan Asli Desa (PADes / Tanah Kas Desa)', 'jumlah' => 145000000, 'persen' => 6.7],
                ['sumber' => 'Bantuan Keuangan Provinsi Jawa Tengah', 'jumlah' => 148000000, 'persen' => 6.9]
            ],
            'belanja_total' => 2125300000,
            'belanja_rincian' => [
                ['bidang' => 'Bidang Penyelenggaraan Pemerintahan Desa', 'anggaran' => 645200000, 'realisasi' => 610000000, 'persen' => 94.5],
                ['bidang' => 'Bidang Pelaksanaan Pembangunan Desa', 'anggaran' => 885600000, 'realisasi' => 780000000, 'persen' => 88.1],
                ['bidang' => 'Bidang Pembinaan Kemasyarakatan Desa', 'anggaran' => 198500000, 'realisasi' => 180300000, 'persen' => 90.8],
                ['bidang' => 'Bidang Pemberdayaan Masyarakat Desa', 'anggaran' => 246000000, 'realisasi' => 210000000, 'persen' => 85.4],
                ['bidang' => 'Bidang Penanggulangan Bencana & Keadaan Darurat', 'anggaran' => 150000000, 'realisasi' => 40000000, 'persen' => 26.7]
            ],
            'pembiayaan_silpa' => 23200000,
            'pembiayaan_bumdes' => 25000000
        ],
        'umkm' => [
            [
                'id' => 1,
                'nama' => 'Beras Mentik Wangi Organik Paremono',
                'dusun' => 'Dusun Paremono Asri',
                'pengusaha' => 'Gapoktan Sumber Makmur',
                'harga' => 'Rp 16.500 / kg',
                'wa' => '628116012012',
                'foto' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Beras lokal premium varietas mentik wangi ditanam dengan pupuk kompos organik tanpa pestisida kimia sintetis. Pulen, harum alami, dan higienis.'
            ],
            [
                'id' => 2,
                'nama' => 'Emping Melinjo Super Karangrejo',
                'dusun' => 'Dusun Karangrejo',
                'pengusaha' => 'Ibu Martiah',
                'harga' => 'Rp 85.000 / kg',
                'wa' => '6285743112233',
                'foto' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Emping melinjo asli pipihan tangan murni tanpa campuran terigu. Rasa gurih alami dan renyah cocok untuk camilan atau oleh-oleh khas Magelang.'
            ],
            [
                'id' => 3,
                'nama' => 'Sangkar Burung Ukir Bambu Petung',
                'dusun' => 'Dusun Bumirejo I',
                'pengusaha' => 'Pak Slamet Riyadi',
                'harga' => 'Rp 250.000 - Rp 750.000',
                'wa' => '6281392887766',
                'foto' => 'https://images.unsplash.com/photo-1548767797-d8c844163c4c?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Kerajinan sangkar burung kicau berbahan bambu petung tua pilihan dengan sentuhan vernis halus tahan cuaca dan rayap.'
            ],
            [
                'id' => 4,
                'nama' => 'Keripik Salak Nglumut Renyah',
                'dusun' => 'Dusun Bumirejo II',
                'pengusaha' => 'KWT Melati Indah',
                'harga' => 'Rp 18.000 / bungkus (150g)',
                'wa' => '6282133445566',
                'foto' => 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Olahan buah salak pondoh / salak nglumut khas Magelang digoreng dengan metode vacuum frying sehingga rasa manis alami dan kerenyahan terjaga utuh.'
            ],
            [
                'id' => 5,
                'nama' => 'Bibit Buah Alpukat Miki & Kelengkeng',
                'dusun' => 'Dusun Gondang Mandiri',
                'pengusaha' => 'Mas Danang Nursery',
                'harga' => 'Rp 35.000 - Rp 120.000 / pohon',
                'wa' => '6281229988112',
                'foto' => 'https://images.unsplash.com/photo-1592150621744-aca64f48394a?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Bibit hasil okulasi sambung pucuk indukan unggul bersertifikat siap tanam di pekarangan rumah maupun kebun produktif.'
            ]
        ],
        'berita' => [
            [
                'id' => 1,
                'judul' => 'Musrenbangdes Bumirejo 2026 Sepakati Prioritas Pembangunan Irigasi Pertanian Dusun Paremono dan Penguatan BUMDes',
                'kategori' => 'Pemerintahan',
                'tanggal' => '08 November 2026',
                'penulis' => 'Sekdes Bumirejo',
                'foto' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=1200&q=80',
                'ringkasan' => 'Pemerintah Desa Bumirejo bersama BPD, perwakilan Ketua RT/RW se-Bumirejo, tokoh masyarakat, dan tim pendamping desa sukses menyelenggarakan Musrenbangdes RKPDes TA 2027.',
                'isi' => "<p>Pemerintah Desa Bumirejo bersama Badan Permusyawaratan Desa (BPD), perwakilan Ketua RT/RW se-Bumirejo, tokoh masyarakat, dan tim pendamping desa sukses menyelenggarakan Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) dalam rangka penyusunan RKPDes Tahun Anggaran 2027.</p><p>Kepala Desa Bumirejo, Muhammad Nur, menegaskan bahwa fokus pembangunan fisik tahun depan diprioritaskan pada kelanjutan revitalisasi jaringan irigasi tersier di Dusun Paremono seluas 45 hektar guna menjaga stabilitas pasokan air petani padi sawah.</p><p>Selain itu, Musrenbangdes juga menyepakati alokasi penyertaan modal untuk BUMDes 'Maju Lestari Bumirejo' di sektor hilirisasi beras organik mentik wangi dan unit pengering gabah (bed dryer) kelompok tani.</p>"
            ],
            [
                'id' => 2,
                'judul' => 'Dinas Pertanian Kab. Magelang Serahkan Bantuan Hand Traktor untuk Gapoktan Sumber Makmur Bumirejo',
                'kategori' => 'Pertanian',
                'tanggal' => '05 November 2026',
                'penulis' => 'Kasi Kesejahteraan',
                'foto' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=800&q=80',
                'ringkasan' => 'Bantuan alat mesin pertanian (Alsintan) diserahkan secara simbolis di Balai Desa Bumirejo untuk mendukung musim tanam rendeng tahun ini.',
                'isi' => "<p>Dinas Pertanian, Pangan, dan Perikanan Kabupaten Magelang melalui Koordinator Balai Penyuluhan Pertanian (BPP) Kecamatan Mungkid menyerahkan secara simbolis 2 unit traktor roda dua (hand tractor) kepada Gabungan Kelompok Tani (Gapoktan) Sumber Makmur Desa Bumirejo.</p><p>Bantuan ini bersumber dari Dana Alokasi Khusus (DAK) Pertanian guna mempercepat pengolahan lahan menjelang musim tanam rendeng 2026/2027.</p>"
            ],
            [
                'id' => 3,
                'judul' => 'Kader PKK Desa Bumirejo Gencarkan Gerakan Serentak Penimbangan Balita Cegah Stunting',
                'kategori' => 'Kesehatan',
                'tanggal' => '02 November 2026',
                'penulis' => 'TP-PKK Desa',
                'foto' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=800&q=80',
                'ringkasan' => 'Program pemberian makanan tambahan (PMT) berbahan pangan lokal terus didistribusikan kepada 120 balita di 5 pos posyandu dusun.',
                'isi' => "<p>Pemerintah Desa Bumirejo melalui Tim Penggerak PKK dan Bidan Desa Puskesmas Mungkid menggelar Gerakan Serentak Penimbangan dan Pengukuran Balita di 5 Posyandu Dusun se-Bumirejo.</p><p>Ketua TP-PKK Desa Bumirejo, Ny. Hj. Sri Wahyuni Suranto, menyampaikan bahwa desa mengalokasikan stimulus Dana Desa untuk program PMT pemulihan berbasis telur, sayur organik lokal, dan ikan nila selama 90 hari.</p>"
            ],
            [
                'id' => 4,
                'judul' => 'Pelatihan Pemasaran Digital bagi Pelaku UMKM Olahan Pangan dan Pengrajin Bambu Bumirejo',
                'kategori' => 'Pemberdayaan',
                'tanggal' => '28 Oktober 2026',
                'penulis' => 'Kaur Perencanaan',
                'foto' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80',
                'ringkasan' => 'Sebanyak 25 pegiat UMKM Desa Bumirejo mengikuti pelatihan branding produk lokal dan fotografi katalog produk kemasan makanan.',
                'isi' => "<p>Guna meningkatkan daya saing produk lokal di era digital, Pemerintah Desa Bumirejo memfasilitasi workshop digital marketing bagi para pelaku UMKM olahan pangan (emping melinjo, keripik salak) serta perajin sangkar burung dusun Bumirejo I.</p>"
            ]
        ],
        'rkpdes' => [
            [
                'id' => 1,
                'nama' => 'Rencana Kerja Pemerintah Desa (RKPDes) Tahun Anggaran 2026',
                'kategori' => 'Dokumen Perencanaan',
                'tahun' => '2026',
                'status' => 'Ditetapkan (Perdes No. 4/2025)',
                'file_size' => '2.4 MB'
            ],
            [
                'id' => 2,
                'nama' => 'Rancangan Awal RKPDes Bumirejo Tahun Anggaran 2027',
                'kategori' => 'Rancangan Kerja',
                'tahun' => '2027',
                'status' => 'Hasil Musrenbangdes 2026',
                'file_size' => '1.8 MB'
            ],
            [
                'id' => 3,
                'nama' => 'Rencana Pembangunan Jangka Menengah Desa (RPJMDes) 2020 – 2028',
                'kategori' => 'Dokumen Induk',
                'tahun' => '2020-2028',
                'status' => 'Berlaku',
                'file_size' => '5.1 MB'
            ]
        ],
        'lppd' => [
            [
                'id' => 1,
                'nama' => 'Laporan Penyelenggaraan Pemerintahan Desa (LPPD) Akhir Tahun Anggaran 2025',
                'tanggal' => '25 Januari 2026',
                'penerima' => 'Bupati Magelang cq. Camat Mungkid',
                'keterangan' => 'Laporan pertanggungjawaban realisasi kegiatan fisik dan akuntabilitas keuangan desa selama 1 tahun anggaran.'
            ],
            [
                'id' => 2,
                'nama' => 'Informasi Penyelenggaraan Pemerintahan Desa (IPPD) Kepada Masyarakat 2025',
                'tanggal' => '30 Januari 2026',
                'penerima' => 'Masyarakat Desa Bumirejo (Papan Pengumuman & Website)',
                'keterangan' => 'Publikasi terbuka ringkasan capaian kinerja pemerintahan desa kepada seluruh warga.'
            ]
        ],
        'pengaduan' => [
            [
                'id' => 1,
                'nama' => 'Budi Santoso',
                'telepon' => '081234567890',
                'dusun' => 'Dusun Bumirejo',
                'kategori' => 'Infrastruktur',
                'isi' => 'Mohon bantuan perbaikan lampu penerangan jalan di pertigaan RT 02 Dusun Bumirejo yang padam sejak seminggu lalu.',
                'tanggal' => '10 November 2026, 14:30 WIB',
                'status' => 'Diproses',
                'tanggapan' => 'Laporan telah diteruskan ke Kaur Umum. Tim teknis diagendakan melakukan penggantian bohlam LED pada hari Rabu.'
            ],
            [
                'id' => 2,
                'nama' => 'Siti Aminah',
                'telepon' => '085712345678',
                'dusun' => 'Dusun Drojogan',
                'kategori' => 'Pelayanan',
                'isi' => 'Apakah permohonan surat pengantar nikah bisa diajukan secara daring dan diambil berkas fisiknya sore hari?',
                'tanggal' => '11 November 2026, 09:15 WIB',
                'status' => 'Selesai',
                'tanggapan' => 'Bisa Bu Siti, silakan mengajukan melalui menu Layanan Surat atau hubungi WhatsApp Pelayanan Balai Desa.'
            ]
        ],
        'permohonan_surat' => [
            [
                'id' => 1,
                'tiket' => 'SRT-2026-0001',
                'nomor_surat' => 'B/140/01/12/2026',
                'nik' => '3308091205900001',
                'nama' => 'Agus Prihatin',
                'jenis_kelamin' => 'LAKI-LAKI',
                'ttl' => 'MAGELANG, 12 MEI 1990',
                'no_wa' => '081234567891',
                'dusun' => 'Dusun Bumirejo',
                'alamat' => 'DSN BUMIREJO, RT 002, RW 003 BUMIREJO, KEC. MUNGKID, KAB. MAGELANG',
                'jenis_surat' => 'SKU',
                'nama_surat' => 'Surat Keterangan Usaha (SKU)',
                'keperluan' => 'Pengajuan tambahan modal bibit cabai dan pupuk ke Bank Jateng',
                'tanggal' => '10 November 2026, 10:20 WIB',
                'status' => 'Diproses',
                'catatan' => 'Berkas sedang diverifikasi oleh Kasi Pelayanan.'
            ],
            [
                'id' => 2,
                'tiket' => 'SRT-2026-0002',
                'nomor_surat' => 'B/140/02/12/2026',
                'nik' => '3308091509770004',
                'nama' => 'AGUS HARIYADI',
                'jenis_kelamin' => 'LAKI-LAKI',
                'ttl' => 'MAGELANG, 15 SEPTEMBER 1977',
                'no_wa' => '081392811510',
                'dusun' => 'Dusun Pedak',
                'alamat' => 'DSN PEDAK, RT 003, RW 008 BUMIREJO, KEC. MUNGKID, KAB. MAGELANG',
                'jenis_surat' => 'SKTK',
                'nama_surat' => 'Surat Keterangan Tanggungan Keluarga',
                'keperluan' => 'Persyaratan kelengkapan administrasi beasiswa pendidikan dan pendataan tanggungan keluarga',
                'tanggal' => '21 Oktober 2026, 09:30 WIB',
                'status' => 'Siap Diambil',
                'catatan' => 'Surat keterangan resmi telah dicetak dan ditandatangani Kepala Desa Bumirejo.',
                'anggota_keluarga' => [
                    [
                        'no' => 1,
                        'nama' => 'AGUS HARIYADI',
                        'hubungan' => 'AYAH',
                        'ttl' => 'MAGELANG 15-09-1977',
                        'pekerjaan' => 'WIRASWASTA',
                        'pendidikan' => 'SLTA/SEDERAJAT'
                    ],
                    [
                        'no' => 2,
                        'nama' => 'INDARWATI',
                        'hubungan' => 'IBU',
                        'ttl' => 'MAGELANG 19-11-1984',
                        'pekerjaan' => 'MENGURUS RUMAH TANGGA',
                        'pendidikan' => 'SLTA/SEDERAJAT'
                    ],
                    [
                        'no' => 3,
                        'nama' => 'KHALISA RIZQI KHAIRUNISSA',
                        'hubungan' => 'ANAK',
                        'ttl' => 'MAGELANG 02-11-2006',
                        'pekerjaan' => 'PELAJAR/MAHASISWA',
                        'pendidikan' => 'SLTA/SEDERAJAT'
                    ],
                    [
                        'no' => 4,
                        'nama' => 'KHAIRINA LAYLA MAGHFIRATUNNISSA',
                        'hubungan' => 'ANAK',
                        'ttl' => 'MAGELANG 15-12-2008',
                        'pekerjaan' => 'PELAJAR/MAHASISWA',
                        'pendidikan' => 'SLTA/SEDERAJAT'
                    ],
                    [
                        'no' => 5,
                        'nama' => 'MUHAMMAD FADHGHAM PUTRA AL BANNA',
                        'hubungan' => 'ANAK',
                        'ttl' => 'MAGELANG 19-12-2012',
                        'pekerjaan' => 'PELAJAR/MAHASISWA',
                        'pendidikan' => 'BELUM TAMAT SD/SEDERAJAT'
                    ],
                    [
                        'no' => 6,
                        'nama' => 'UWAIS AL QORNI',
                        'hubungan' => 'ANAK',
                        'ttl' => 'BANTUL 15-09-2020',
                        'pekerjaan' => 'BELUM SEKOLAH',
                        'pendidikan' => 'BELUM BEKERJA'
                    ]
                ]
            ]
        ],
        'pengaturan' => [
            'nama_desa'        => 'Bumirejo',
            'nama_kecamatan'   => 'Mungkid',
            'nama_kabupaten'   => 'Magelang',
            'nama_propinsi'    => 'Jawa Tengah',
            'kode_pos'         => '56512',
            'email_desa'       => 'bumirejo30082012@gmail.com',
            'telepon'          => '+62 811-6012-012',
            'whatsapp'         => '628116012012',
            'alamat_kantor'    => 'Jl. Soekarno Hatta KM 03 Drojogan',
            'kades_nama'       => 'MUHAMMAD NUR',
            'kades_nip'        => '3308091008740003',
            'sekdes_nama'      => 'MUHAMMAD CHOIRUL FADNI',
            'jam_senin_kamis'  => '08.00 - 15.30 WIB',
            'jam_jumat'        => '08.00 - 11.30 WIB',
            'jam_istirahat'    => '11.30 - 13.00 WIB',
            'jam_sabtu_minggu' => 'Tutup / Libur'
        ]
    ];
}

// Inisialisasi data file
if (!file_exists($data_file)) {
    file_put_contents($data_file, json_encode(get_default_dataset(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
} else {
    // Pastikan key-key baru juga ada
    $curr = json_decode(file_get_contents($data_file), true) ?: [];
    $defaults = get_default_dataset();
    $updated = false;
    foreach ($defaults as $k => $v) {
        if (!isset($curr[$k])) {
            $curr[$k] = $v;
            $updated = true;
        }
    }
    if ($updated) {
        file_put_contents($data_file, json_encode($curr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

// Fungsi Helper CRUD
function get_db_data() {
    global $data_file;
    if (!file_exists($data_file)) return get_default_dataset();
    return json_decode(file_get_contents($data_file), true) ?: get_default_dataset();
}

function save_db_data($data) {
    global $data_file;
    return file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Helper umum
$desa_db = get_db_data();

/**
 * Mengambil konfigurasi identitas desa terpusat dari database.
 */
function get_desa_config() {
    global $desa_db;
    $defaults = get_default_dataset()['pengaturan'];
    $saved = $desa_db['pengaturan'] ?? [];
    return array_merge($defaults, $saved);
}

$desa_config = get_desa_config();
