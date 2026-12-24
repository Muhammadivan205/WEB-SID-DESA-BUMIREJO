<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : siteman.php
 * Deskripsi   : Panel Administrator Lengkap (Aparatur, Visi Misi, Lembaga, Dusun, APBDes, UMKM, & Warta)
 * ==============================================================================
 */

session_start();
require_once __DIR__ . '/data/db.php';
require_once __DIR__ . '/data/fonnte.php';

$active_tab = $_GET['tab'] ?? 'aparatur';
$flash_msg  = $_SESSION['flash_msg'] ?? null;
$flash_err  = $_SESSION['flash_err'] ?? null;
unset($_SESSION['flash_msg'], $_SESSION['flash_err']);

// === AUTENTIKASI ADMIN SITEMAN (DEFAULT: username "admin", password kosong) ===
if (isset($_GET['logout'])) {
    unset($_SESSION['siteman_admin'], $_SESSION['portal_role']);
    header('Location: login.php');
    exit;
}

$is_admin_logged_in = !empty($_SESSION['siteman_admin']);

// Endpoint ringan untuk polling notifikasi pengajuan baru di Siteman
if (isset($_GET['check_notif'])) {
    header('Content-Type: application/json; charset=utf-8');
    if (!$is_admin_logged_in) {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    $p_surat = array_values(array_filter($desa_db['permohonan_surat'] ?? [], fn($s) => ($s['status'] ?? '') === 'Menunggu Verifikasi'));
    $p_aduan = array_values(array_filter($desa_db['pengaduan'] ?? [], fn($p) => ($p['status'] ?? '') === 'Menunggu'));
    $latest = !empty($p_surat) ? ($p_surat[0]['nama'] . ' (' . ($p_surat[0]['nama_surat'] ?? $p_surat[0]['jenis_surat']) . ')') : '';
    echo json_encode([
        'pending_surat'     => count($p_surat),
        'pending_pengaduan' => count($p_aduan),
        'latest_surat'      => $latest
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$is_admin_logged_in) {
    header('Location: login.php?next=siteman.php');
    exit;
}

/**
 * Helper upload gambar lokal ke assets/uploads/ (maks 3 MB).
 * Jika tidak ada file yang diunggah, gunakan nilai fallback URL/path.
 */
function handle_siteman_image_upload($input_name, $fallback_url) {
    if (!isset($_FILES[$input_name]) || $_FILES[$input_name]['error'] === UPLOAD_ERR_NO_FILE) {
        return $fallback_url;
    }
    if ($_FILES[$input_name]['error'] !== UPLOAD_ERR_OK) {
        return $fallback_url;
    }

    $tmp  = $_FILES[$input_name]['tmp_name'];
    $size = (int)$_FILES[$input_name]['size'];
    $ext  = strtolower(pathinfo($_FILES[$input_name]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (!in_array($ext, $allowed, true) || $size > 3 * 1024 * 1024) {
        return $fallback_url;
    }

    // Validasi bahwa file benar-benar gambar
    if (@getimagesize($tmp) === false) {
        return $fallback_url;
    }

    $upload_dir = __DIR__ . '/assets/uploads';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, true);
    }

    $safe_file = 'img_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (move_uploaded_file($tmp, $upload_dir . '/' . $safe_file)) {
        return 'assets/uploads/' . $safe_file;
    }
    return $fallback_url;
}

/**
 * Helper memetakan baris data (20 kolom OpenSID) ke struktur JSON penduduk.
 */
function map_penduduk_row($cols, $fallback_no) {
    $clean = function($v) {
        return trim(preg_replace('/\s+/', ' ', (string)$v));
    };
    $nama = $clean($cols[2] ?? '');
    $nik  = $clean($cols[3] ?? '');
    if ($nama === '' && $nik === '') {
        return null;
    }
    return [
        'no'            => (int)($cols[0] ?? $fallback_no) ?: $fallback_no,
        'no_kk'         => $clean($cols[1] ?? ''),
        'nama'          => $nama,
        'nik'           => $nik,
        'alamat'        => $clean($cols[4] ?? ''),
        'dusun'         => $clean($cols[5] ?? ''),
        'rw'            => $clean($cols[6] ?? ''),
        'rt'            => $clean($cols[7] ?? ''),
        'jk'            => $clean($cols[8] ?? ''),
        'tempat_lahir'  => $clean($cols[9] ?? ''),
        'tanggal_lahir' => $clean($cols[10] ?? ''),
        'umur'          => $clean($cols[11] ?? ''),
        'agama'         => $clean($cols[12] ?? ''),
        'pendidikan'    => $clean($cols[13] ?? ''),
        'pekerjaan'     => $clean($cols[14] ?? ''),
        'kawin'         => $clean($cols[15] ?? ''),
        'hubungan'      => $clean($cols[16] ?? ''),
        'ayah'          => $clean($cols[17] ?? ''),
        'ibu'           => $clean($cols[18] ?? ''),
        'status'        => $clean($cols[19] ?? 'TETAP'),
    ];
}

/**
 * Parser file penduduk (.xls HTML OpenSID, .csv, .xlsx).
 */
function parse_penduduk_upload($tmp_path, $ext) {
    $records = [];
    if ($ext === 'xls' || $ext === 'html' || $ext === 'htm') {
        $html = @file_get_contents($tmp_path);
        if ($html === false || stripos($html, '<tr') === false) {
            return [];
        }
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        $rows = $dom->getElementsByTagName('tr');
        $idx = 1;
        foreach ($rows as $tr) {
            $tds = $tr->getElementsByTagName('td');
            if ($tds->length >= 10) {
                $cols = [];
                for ($i = 0; $i < $tds->length; $i++) {
                    $cols[] = $tds->item($i)->textContent;
                }
                $row = map_penduduk_row($cols, $idx);
                if ($row !== null && strtoupper($row['nama']) !== 'NAMA') {
                    $records[] = $row;
                    $idx++;
                }
            }
        }
        return $records;
    }

    if ($ext === 'csv') {
        $fh = @fopen($tmp_path, 'r');
        if (!$fh) {
            return [];
        }
        $first = fgets($fh);
        $delim = (substr_count($first, ';') > substr_count($first, ',')) ? ';' : ',';
        rewind($fh);
        $idx = 1;
        $line_num = 0;
        while (($cols = fgetcsv($fh, 0, $delim)) !== false) {
            $line_num++;
            if ($line_num === 1 && isset($cols[2]) && stripos($cols[2], 'nama') !== false) {
                continue;
            }
            if (count($cols) >= 4) {
                $row = map_penduduk_row($cols, $idx);
                if ($row !== null) {
                    $records[] = $row;
                    $idx++;
                }
            }
        }
        fclose($fh);
        return $records;
    }

    if ($ext === 'xlsx' && class_exists('ZipArchive')) {
        $zip = new ZipArchive();
        if ($zip->open($tmp_path) === true) {
            $shared = [];
            if (($ss = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
                $sxml = @simplexml_load_string($ss);
                if ($sxml) {
                    foreach ($sxml->si as $si) {
                        if (isset($si->t)) {
                            $shared[] = (string)$si->t;
                        } else {
                            $txt = '';
                            foreach ($si->r as $r) {
                                $txt .= (string)$r->t;
                            }
                            $shared[] = $txt;
                        }
                    }
                }
            }
            $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();
            if ($sheet !== false) {
                $xml = @simplexml_load_string($sheet);
                if ($xml && isset($xml->sheetData->row)) {
                    $idx = 1;
                    $rnum = 0;
                    foreach ($xml->sheetData->row as $r) {
                        $rnum++;
                        $cols = [];
                        foreach ($r->c as $c) {
                            $ref = (string)$c['r'];
                            $colLetters = preg_replace('/[0-9]/', '', $ref);
                            $colIdx = 0;
                            for ($j = 0; $j < strlen($colLetters); $j++) {
                                $colIdx = $colIdx * 26 + (ord(strtoupper($colLetters[$j])) - 64);
                            }
                            $colIdx = max(0, $colIdx - 1);
                            while (count($cols) < $colIdx) {
                                $cols[] = '';
                            }
                            $val = (string)$c->v;
                            if ((string)$c['t'] === 's' && isset($shared[(int)$val])) {
                                $val = $shared[(int)$val];
                            } elseif ((string)$c['t'] === 'inlineStr' && isset($c->is->t)) {
                                $val = (string)$c->is->t;
                            }
                            $cols[$colIdx] = $val;
                        }
                        if ($rnum <= 2 && isset($cols[2]) && stripos($cols[2], 'nama') !== false) {
                            continue;
                        }
                        if (count($cols) >= 4) {
                            $row = map_penduduk_row($cols, $idx);
                            if ($row !== null) {
                                $records[] = $row;
                                $idx++;
                            }
                        }
                    }
                }
            }
        }
    }

    return $records;
}

// -----------------------------------------------------------------------------
// PROSES AKSI GET (BACKUP JSON & EXPORT CSV BUKU AGENDA SURAT)
// -----------------------------------------------------------------------------
if (isset($_GET['backup_db']) && $_GET['backup_db'] === 'json') {
    $filename = 'backup_desa_bumirejo_' . date('Y-m-d_His') . '.json';
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo json_encode($desa_db, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if (isset($_GET['export_surat']) && $_GET['export_surat'] === 'csv') {
    $filename = 'rekap_surat_bumirejo_' . date('Y-m-d') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    // UTF-8 BOM agar Excel membaca karakter Indonesia dengan rapi
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['No', 'No. Tiket', 'Nomor Surat', 'Tanggal Pengajuan', 'Nama Pemohon', 'NIK', 'Dusun', 'No. WhatsApp', 'Jenis Surat', 'Keperluan', 'Status', 'Catatan']);
    foreach (($desa_db['permohonan_surat'] ?? []) as $idx => $s) {
        $urut = str_pad((string)($s['id'] ?? ($idx + 1)), 2, '0', STR_PAD_LEFT);
        $no_surat = $s['nomor_surat'] ?? ('B / 140 / ' . $urut . ' / 12 / ' . date('Y'));
        fputcsv($out, [
            $idx + 1,
            $s['tiket'] ?? ('#SRT-' . ($s['id'] ?? '')),
            $no_surat,
            $s['tanggal'] ?? '-',
            $s['nama'] ?? '-',
            "'" . ($s['nik'] ?? '-'),
            $s['dusun'] ?? '-',
            "'" . ($s['no_wa'] ?? '-'),
            $s['nama_surat'] ?? ($s['jenis_surat'] ?? '-'),
            $s['keperluan'] ?? '-',
            $s['status'] ?? 'Menunggu Verifikasi',
            $s['catatan'] ?? '-'
        ]);
    }
    fclose($out);
    exit;
}

// -----------------------------------------------------------------------------
// PROSES AKSI POST (CRUD HANDLER)
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // === 1. CRUD APARATUR ===
    if ($action === 'add_aparatur') {
        $new_id = count($desa_db['aparatur']) ? max(array_column($desa_db['aparatur'], 'id')) + 1 : 1;
        $foto_url = handle_siteman_image_upload('foto_file', trim($_POST['foto'] ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80'));
        $desa_db['aparatur'][] = [
            'id'       => $new_id,
            'nama'     => trim($_POST['nama'] ?? ''),
            'jabatan'  => trim($_POST['jabatan'] ?? ''),
            'nip_niap' => trim($_POST['nip_niap'] ?? '-'),
            'pangkat'  => trim($_POST['pangkat'] ?? '-'),
            'status'   => trim($_POST['status'] ?? 'Aktif'),
            'periode'  => trim($_POST['periode'] ?? '-'),
            'foto'     => $foto_url,
            'tupoksi'  => trim($_POST['tupoksi'] ?? '')
        ];
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data Aparatur berhasil ditambahkan!';
        header('Location: siteman.php?tab=aparatur');
        exit;
    }

    if ($action === 'edit_aparatur') {
        $id = (int)$_POST['id'];
        foreach ($desa_db['aparatur'] as &$item) {
            if ($item['id'] === $id) {
                $item['nama']     = trim($_POST['nama'] ?? $item['nama']);
                $item['jabatan']  = trim($_POST['jabatan'] ?? $item['jabatan']);
                $item['nip_niap'] = trim($_POST['nip_niap'] ?? $item['nip_niap']);
                $item['status']   = trim($_POST['status'] ?? $item['status']);
                $item['periode']  = trim($_POST['periode'] ?? $item['periode']);
                $item['foto']     = handle_siteman_image_upload('foto_file', trim($_POST['foto'] ?? $item['foto']));
                $item['tupoksi']  = trim($_POST['tupoksi'] ?? $item['tupoksi']);
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data Aparatur berhasil diperbarui!';
        header('Location: siteman.php?tab=aparatur');
        exit;
    }

    if ($action === 'delete_aparatur') {
        $id = (int)$_POST['id'];
        $desa_db['aparatur'] = array_values(array_filter($desa_db['aparatur'], fn($a) => $a['id'] !== $id));
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data Aparatur berhasil dihapus!';
        header('Location: siteman.php?tab=aparatur');
        exit;
    }

    // === 2. CRUD TENTANG DESA & VISI MISI ===
    if ($action === 'save_tentang') {
        $desa_db['tentang']['visi']         = trim($_POST['visi'] ?? '');
        $misi_raw                           = trim($_POST['misi'] ?? '');
        $desa_db['tentang']['misi']         = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $misi_raw))));
        $desa_db['tentang']['sejarah']      = trim($_POST['sejarah'] ?? '');
        $desa_db['tentang']['luas_wilayah'] = trim($_POST['luas_wilayah'] ?? '');
        $desa_db['tentang']['batas_utara']  = trim($_POST['batas_utara'] ?? '');
        $desa_db['tentang']['batas_selatan']= trim($_POST['batas_selatan'] ?? '');
        $desa_db['tentang']['batas_timur']  = trim($_POST['batas_timur'] ?? '');
        $desa_db['tentang']['batas_barat']  = trim($_POST['batas_barat'] ?? '');

        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Profil Tentang Desa & Visi Misi berhasil disimpan!';
        header('Location: siteman.php?tab=tentang');
        exit;
    }

    // === 3. CRUD LEMBAGA DESA ===
    if ($action === 'add_lembaga') {
        $new_id = count($desa_db['lembaga']) ? max(array_column($desa_db['lembaga'], 'id')) + 1 : 1;
        $desa_db['lembaga'][] = [
            'id'            => $new_id,
            'nama'          => trim($_POST['nama'] ?? ''),
            'singkatan'     => trim($_POST['singkatan'] ?? ''),
            'ketua'         => trim($_POST['ketua'] ?? ''),
            'anggota_count' => (int)($_POST['anggota_count'] ?? 0),
            'deskripsi'     => trim($_POST['deskripsi'] ?? ''),
            'tupoksi'       => trim($_POST['tupoksi'] ?? '')
        ];
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Lembaga Desa berhasil ditambahkan!';
        header('Location: siteman.php?tab=lembaga');
        exit;
    }

    if ($action === 'edit_lembaga') {
        $id = (int)$_POST['id'];
        foreach ($desa_db['lembaga'] as &$item) {
            if ($item['id'] === $id) {
                $item['nama']          = trim($_POST['nama'] ?? $item['nama']);
                $item['singkatan']     = trim($_POST['singkatan'] ?? $item['singkatan']);
                $item['ketua']         = trim($_POST['ketua'] ?? $item['ketua']);
                $item['anggota_count'] = (int)($_POST['anggota_count'] ?? $item['anggota_count']);
                $item['deskripsi']     = trim($_POST['deskripsi'] ?? $item['deskripsi']);
                $item['tupoksi']       = trim($_POST['tupoksi'] ?? $item['tupoksi']);
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data Lembaga berhasil diperbarui!';
        header('Location: siteman.php?tab=lembaga');
        exit;
    }

    if ($action === 'delete_lembaga') {
        $id = (int)$_POST['id'];
        $desa_db['lembaga'] = array_values(array_filter($desa_db['lembaga'], fn($l) => $l['id'] !== $id));
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Lembaga Desa berhasil dihapus!';
        header('Location: siteman.php?tab=lembaga');
        exit;
    }

    // === 4. CRUD WILAYAH DUSUN ===
    if ($action === 'add_dusun') {
        $new_id = count($desa_db['dusun']) ? max(array_column($desa_db['dusun'], 'id')) + 1 : 1;
        $desa_db['dusun'][] = [
            'id'      => $new_id,
            'nama'    => trim($_POST['nama'] ?? ''),
            'kadus'   => trim($_POST['kadus'] ?? ''),
            'rw'      => (int)($_POST['rw'] ?? 0),
            'rt'      => (int)($_POST['rt'] ?? 0),
            'kk'      => (int)($_POST['kk'] ?? 0),
            'jiwa'    => (int)($_POST['jiwa'] ?? 0),
            'potensi' => trim($_POST['potensi'] ?? '')
        ];
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Wilayah Dusun berhasil ditambahkan!';
        header('Location: siteman.php?tab=dusun');
        exit;
    }

    if ($action === 'edit_dusun') {
        $id = (int)$_POST['id'];
        foreach ($desa_db['dusun'] as &$item) {
            if ($item['id'] === $id) {
                $item['nama']    = trim($_POST['nama'] ?? $item['nama']);
                $item['kadus']   = trim($_POST['kadus'] ?? $item['kadus']);
                $item['rw']      = (int)($_POST['rw'] ?? $item['rw']);
                $item['rt']      = (int)($_POST['rt'] ?? $item['rt']);
                $item['kk']      = (int)($_POST['kk'] ?? $item['kk']);
                $item['jiwa']    = (int)($_POST['jiwa'] ?? $item['jiwa']);
                $item['potensi'] = trim($_POST['potensi'] ?? $item['potensi']);
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data Dusun berhasil diperbarui!';
        header('Location: siteman.php?tab=dusun');
        exit;
    }

    if ($action === 'delete_dusun') {
        $id = (int)$_POST['id'];
        $desa_db['dusun'] = array_values(array_filter($desa_db['dusun'], fn($d) => $d['id'] !== $id));
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Wilayah Dusun berhasil dihapus!';
        header('Location: siteman.php?tab=dusun');
        exit;
    }

    // === 5. CRUD APBDES ===
    if ($action === 'save_apbdes') {
        $desa_db['apbdes']['tahun']            = (int)($_POST['tahun'] ?? 2026);
        $desa_db['apbdes']['pendapatan_total'] = (int)str_replace(['.', ','], '', $_POST['pendapatan_total'] ?? '0');
        $desa_db['apbdes']['belanja_total']    = (int)str_replace(['.', ','], '', $_POST['belanja_total'] ?? '0');
        $desa_db['apbdes']['pembiayaan_silpa'] = (int)str_replace(['.', ','], '', $_POST['pembiayaan_silpa'] ?? '0');
        $desa_db['apbdes']['pembiayaan_bumdes']= (int)str_replace(['.', ','], '', $_POST['pembiayaan_bumdes'] ?? '0');
        
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data APBDes Transparan berhasil diperbarui!';
        header('Location: siteman.php?tab=apbdes');
        exit;
    }

    // === 6. CRUD PRODUK UMKM ===
    if ($action === 'add_umkm') {
        $new_id = count($desa_db['umkm']) ? max(array_column($desa_db['umkm'], 'id')) + 1 : 1;
        $foto_url = handle_siteman_image_upload('foto_file', trim($_POST['foto'] ?? 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80'));
        $desa_db['umkm'][] = [
            'id'        => $new_id,
            'nama'      => trim($_POST['nama'] ?? ''),
            'dusun'     => trim($_POST['dusun'] ?? ''),
            'pengusaha' => trim($_POST['pengusaha'] ?? ''),
            'harga'     => trim($_POST['harga'] ?? ''),
            'wa'        => trim($_POST['wa'] ?? ''),
            'foto'      => $foto_url,
            'deskripsi' => trim($_POST['deskripsi'] ?? '')
        ];
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Produk UMKM berhasil ditambahkan ke katalog!';
        header('Location: siteman.php?tab=umkm');
        exit;
    }

    if ($action === 'edit_umkm') {
        $id = (int)$_POST['id'];
        foreach ($desa_db['umkm'] as &$item) {
            if ($item['id'] === $id) {
                $item['nama']      = trim($_POST['nama'] ?? $item['nama']);
                $item['dusun']     = trim($_POST['dusun'] ?? $item['dusun']);
                $item['pengusaha'] = trim($_POST['pengusaha'] ?? $item['pengusaha']);
                $item['harga']     = trim($_POST['harga'] ?? $item['harga']);
                $item['wa']        = trim($_POST['wa'] ?? $item['wa']);
                $item['foto']      = handle_siteman_image_upload('foto_file', trim($_POST['foto'] ?? $item['foto']));
                $item['deskripsi'] = trim($_POST['deskripsi'] ?? $item['deskripsi']);
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data Produk UMKM berhasil diperbarui!';
        header('Location: siteman.php?tab=umkm');
        exit;
    }

    if ($action === 'delete_umkm') {
        $id = (int)$_POST['id'];
        $desa_db['umkm'] = array_values(array_filter($desa_db['umkm'], fn($u) => $u['id'] !== $id));
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Produk UMKM berhasil dihapus!';
        header('Location: siteman.php?tab=umkm');
        exit;
    }

    // === 7. CRUD BERITA / WARTA DESA ===
    if ($action === 'add_berita') {
        $new_id = count($desa_db['berita']) ? max(array_column($desa_db['berita'], 'id')) + 1 : 1;
        $isi_clean = nl2br(trim($_POST['isi'] ?? ''));
        $foto_url = handle_siteman_image_upload('foto_file', trim($_POST['foto'] ?? 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=1200&q=80'));
        $desa_db['berita'][] = [
            'id'        => $new_id,
            'judul'     => trim($_POST['judul'] ?? ''),
            'kategori'  => trim($_POST['kategori'] ?? 'Pemerintahan'),
            'tanggal'   => format_tanggal_indo(false),
            'penulis'   => trim($_POST['penulis'] ?? 'Operator Desa'),
            'foto'      => $foto_url,
            'ringkasan' => trim($_POST['ringkasan'] ?? ''),
            'isi'       => $isi_clean
        ];
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Warta Desa baru berhasil dipublikasikan!';
        header('Location: siteman.php?tab=berita');
        exit;
    }

    if ($action === 'edit_berita') {
        $id = (int)$_POST['id'];
        foreach ($desa_db['berita'] as &$item) {
            if ($item['id'] === $id) {
                $item['judul']     = trim($_POST['judul'] ?? $item['judul']);
                $item['kategori']  = trim($_POST['kategori'] ?? $item['kategori']);
                $item['penulis']   = trim($_POST['penulis'] ?? $item['penulis']);
                $item['foto']      = handle_siteman_image_upload('foto_file', trim($_POST['foto'] ?? $item['foto']));
                $item['ringkasan'] = trim($_POST['ringkasan'] ?? $item['ringkasan']);
                $item['isi']       = nl2br(trim($_POST['isi'] ?? strip_tags($item['isi'])));
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Warta Desa berhasil diperbarui!';
        header('Location: siteman.php?tab=berita');
        exit;
    }

    if ($action === 'delete_berita') {
        $id = (int)$_POST['id'];
        $desa_db['berita'] = array_values(array_filter($desa_db['berita'], fn($b) => $b['id'] !== $id));
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Warta Desa berhasil dihapus!';
        header('Location: siteman.php?tab=berita');
        exit;
    }

    // === 8. CRUD PENGADUAN & ASPIRASI WARGA ===
    if ($action === 'tanggapi_pengaduan') {
        $id = (int)$_POST['id'];
        if (!isset($desa_db['pengaduan'])) {
            $desa_db['pengaduan'] = [];
        }
        foreach ($desa_db['pengaduan'] as &$item) {
            if ($item['id'] === $id) {
                $item['status']    = trim($_POST['status'] ?? $item['status']);
                $item['tanggapan'] = trim($_POST['tanggapan'] ?? ($item['tanggapan'] ?? ''));
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Status dan tanggapan pengaduan warga berhasil diperbarui!';
        header('Location: siteman.php?tab=pengaduan');
        exit;
    }

    if ($action === 'delete_pengaduan') {
        $id = (int)$_POST['id'];
        if (!isset($desa_db['pengaduan'])) {
            $desa_db['pengaduan'] = [];
        }
        $desa_db['pengaduan'] = array_values(array_filter($desa_db['pengaduan'], fn($p) => $p['id'] !== $id));
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Pengaduan warga berhasil dihapus!';
        header('Location: siteman.php?tab=pengaduan');
        exit;
    }

    // === 9. CRUD PERMOHONAN SURAT WARGA ===
    if ($action === 'tanggapi_surat') {
        $id = (int)($_POST['id'] ?? 0);
        if (!isset($desa_db['permohonan_surat']) || !is_array($desa_db['permohonan_surat'])) {
            $desa_db['permohonan_surat'] = [];
        }

        $target_item    = null;
        $status_sebelum = '';
        $status_sesudah = '';

        foreach ($desa_db['permohonan_surat'] as &$item) {
            if ((int)($item['id'] ?? 0) === $id) {
                $status_sebelum  = strtolower(trim((string)($item['status'] ?? '')));
                $status_baru     = trim((string)($_POST['status'] ?? ($item['status'] ?? '')));
                $item['status']  = $status_baru;
                $item['catatan'] = trim((string)($_POST['catatan'] ?? ($item['catatan'] ?? '')));
                if (trim((string)($_POST['nomor_surat'] ?? '')) !== '') {
                    $item['nomor_surat'] = trim((string)$_POST['nomor_surat']);
                }
                $status_sesudah = strtolower($status_baru);
                $target_item    = $item;
                break;
            }
        }
        unset($item);

        if ($target_item === null) {
            $_SESSION['flash_err'] = 'Data permohonan surat tidak ditemukan.';
            header('Location: siteman.php?tab=surat');
            exit;
        }

        // Simpan dulu ke JSON agar status ACC tetap tercatat walau WA gagal terkirim
        save_db_data($desa_db);

        $flash_msg = 'Status dan nomor permohonan surat warga berhasil diperbarui!';
        $flash_err = null;

        $status_acc_list = ['acc', 'di-acc', 'disetujui', 'setuju', 'siap diambil', 'siap cetak', 'siap', 'selesai', 'terbit'];
        $sudah_acc       = in_array($status_sebelum, $status_acc_list, true);
        $baru_di_acc     = in_array($status_sesudah, $status_acc_list, true);
        $paksa_kirim     = !empty($_POST['kirim_wa_ulang']);

        if ($baru_di_acc && (!$sudah_acc || $paksa_kirim)) {
            if (!function_exists('fonnte_send_wa') || !function_exists('fonnte_pesan_acc_surat')) {
                $flash_err = 'File data/fonnte.php belum ditemukan. Pastikan file helper Fonnte sudah dibuat.';
            } else {
                // Fallback beberapa kemungkinan nama field nomor WA di JSON / form
                $no_wa = '';
                foreach (['no_hp', 'no_wa', 'whatsapp', 'telepon', 'telp', 'hp', 'kontak'] as $k) {
                    if (!empty($target_item[$k])) {
                        $no_wa = (string)$target_item[$k];
                        break;
                    }
                }
                if ($no_wa === '' && !empty($_POST['no_hp'])) {
                    $no_wa = (string)$_POST['no_hp'];
                }

                // Pemetaan sesuai struktur data/desa_data.json, cetak-surat.php, dan verifikasi-surat.php
                $param_id   = (int)($target_item['id'] ?? $id);
                $tiket      = trim((string)($target_item['tiket'] ?? ''));
                $kode_jenis = trim((string)($target_item['jenis_surat'] ?? ''));
                $nama_surat = trim((string)($target_item['nama_surat'] ?? ''));
                if ($nama_surat === '') {
                    $nama_surat = $kode_jenis !== '' ? $kode_jenis : 'Surat Keterangan';
                } elseif ($kode_jenis !== '' && stripos($nama_surat, $kode_jenis) === false) {
                    $nama_surat .= ' (' . $kode_jenis . ')';
                }

                $link_cetak = 'cetak-surat.php?id=' . $param_id;
                $link_verif = 'verifikasi-surat.php?tipe=surat&id=' . $param_id
                    . ($tiket !== '' ? '&tiket=' . urlencode($tiket) : '');

                $pesan = fonnte_pesan_acc_surat([
                    'nama'        => (string)($target_item['nama'] ?? 'Warga'),
                    'jenis_surat' => $nama_surat,
                    'no_surat'    => (string)($target_item['nomor_surat'] ?? ''),
                    'link_cetak'  => $link_cetak,
                    'link_verif'  => $link_verif,
                ]);

                if ($tiket !== '') {
                    $pesan = str_replace(
                        "\n\nSurat sudah dapat Anda ambil atau cetak dengan cara:",
                        "\nKode Tiket: *{$tiket}*\n\nSurat sudah dapat Anda ambil atau cetak dengan cara:",
                        $pesan
                    );
                }

                if ($target_item['catatan'] !== '') {
                    $catatan_txt = "\nCatatan Admin:\n" . $target_item['catatan'] . "\n";
                    $footer_mark = "\n_Pesan ini dikirim otomatis oleh sistem Desa Bumirejo._";
                    if (strpos($pesan, $footer_mark) !== false) {
                        $pesan = str_replace($footer_mark, $catatan_txt . $footer_mark, $pesan);
                    } else {
                        $pesan .= "\n" . $catatan_txt;
                    }
                }

                $wa = fonnte_send_wa($no_wa, $pesan);
                if (!empty($wa['ok'])) {
                    $flash_msg = 'Surat berhasil di-ACC & notifikasi WA terkirim ke pemohon.';
                } else {
                    $flash_msg = 'Surat berhasil di-ACC, namun notifikasi WA belum terkirim.';
                    $flash_err = 'Info Fonnte: ' . ($wa['reason'] ?? 'Gagal mengirim pesan.');
                }
            }
        }

        $_SESSION['flash_msg'] = $flash_msg;
        if ($flash_err !== null) {
            $_SESSION['flash_err'] = $flash_err;
        }
        header('Location: siteman.php?tab=surat');
        exit;
    }

    if ($action === 'delete_surat') {
        $id = (int)($_POST['id'] ?? 0);
        if (!isset($desa_db['permohonan_surat'])) {
            $desa_db['permohonan_surat'] = [];
        }
        $desa_db['permohonan_surat'] = array_values(
            array_filter($desa_db['permohonan_surat'], fn($s) => (int)($s['id'] ?? 0) !== $id)
        );
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Data permohonan surat berhasil dihapus!';
        header('Location: siteman.php?tab=surat');
        exit;
    }


    // === 10. PENGATURAN DESA TERPUSAT ===
    if ($action === 'save_pengaturan') {
        $wa_clean = preg_replace('/[^0-9]/', '', $_POST['whatsapp'] ?? '628116012012');
        if (substr($wa_clean, 0, 1) === '0') {
            $wa_clean = '62' . substr($wa_clean, 1);
        }
        $desa_db['pengaturan'] = array_merge($desa_db['pengaturan'] ?? [
            'nama_desa'        => trim($_POST['nama_desa'] ?? 'Bumirejo'),
            'nama_kecamatan'   => trim($_POST['nama_kecamatan'] ?? 'Mungkid'),
            'nama_kabupaten'   => trim($_POST['nama_kabupaten'] ?? 'Magelang'),
            'nama_propinsi'    => trim($_POST['nama_propinsi'] ?? 'Jawa Tengah'),
            'kode_pos'         => trim($_POST['kode_pos'] ?? '56512'),
            'email_desa'       => trim($_POST['email_desa'] ?? 'bumirejo30082012@gmail.com'),
            'telepon'          => trim($_POST['telepon'] ?? '+62 811-6012-012'),
            'whatsapp'         => $wa_clean ?: '628116012012',
            'alamat_kantor'    => trim($_POST['alamat_kantor'] ?? 'Jl. Soekarno Hatta KM 03 Drojogan'),
            'kades_nama'       => trim($_POST['kades_nama'] ?? 'MUHAMMAD NUR'),
            'kades_nip'        => trim($_POST['kades_nip'] ?? '3308091008740003'),
            'sekdes_nama'      => trim($_POST['sekdes_nama'] ?? 'MUHAMMAD CHOIRUL FADNI'),
            'jam_senin_kamis'  => trim($_POST['jam_senin_kamis'] ?? '08.00 - 15.30 WIB'),
            'jam_jumat'        => trim($_POST['jam_jumat'] ?? '08.00 - 11.30 WIB'),
            'jam_istirahat'    => trim($_POST['jam_istirahat'] ?? '11.30 - 13.00 WIB'),
            'jam_sabtu_minggu' => trim($_POST['jam_sabtu_minggu'] ?? 'Tutup / Libur')
        ]);
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Pengaturan Identitas & Kontak Siaga Desa berhasil diperbarui di seluruh halaman!';
        header('Location: siteman.php?tab=pengaturan');
        exit;
    }

    // === 11. RESTORE DATABASE JSON ===
    if ($action === 'restore_db') {
        if (isset($_FILES['backup_file']) && $_FILES['backup_file']['error'] === UPLOAD_ERR_OK) {
            $raw = file_get_contents($_FILES['backup_file']['tmp_name']);
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && isset($decoded['aparatur']) && isset($decoded['dusun'])) {
                save_db_data($decoded);
                $_SESSION['flash_msg'] = 'Database desa berhasil dipulihkan dari file backup!';
            } else {
                $_SESSION['flash_err'] = 'Format file JSON tidak valid atau bukan backup database Desa Bumirejo.';
            }
        } else {
            $_SESSION['flash_err'] = 'Gagal membaca file backup. Pastikan file .json telah dipilih.';
        }
        header('Location: siteman.php?tab=pengaturan');
        exit;
    }

    // === 12. IMPORT DATA PENDUDUK (XLS OPENSID / CSV / XLSX) ===
    if ($action === 'import_penduduk') {
        if (isset($_FILES['penduduk_file']) && $_FILES['penduduk_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['penduduk_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['xls', 'xlsx', 'csv'], true)) {
                $_SESSION['flash_err'] = 'Format file harus .xls (ekspor OpenSID), .xlsx, atau .csv.';
            } else {
                $parsed = parse_penduduk_upload($_FILES['penduduk_file']['tmp_name'], $ext);
                if (count($parsed) > 0) {
                    $penduduk_file = __DIR__ . '/data/penduduk.json';
                    file_put_contents($penduduk_file, json_encode($parsed, JSON_UNESCAPED_UNICODE), LOCK_EX);
                    $_SESSION['flash_msg'] = 'Berhasil mengimpor ' . number_format(count($parsed), 0, ',', '.') . ' data penduduk ke database!';
                } else {
                    $_SESSION['flash_err'] = 'Tidak ada baris penduduk yang terbaca. Pastikan file memiliki minimal kolom NIK/Nama.';
                }
            }
        } else {
            $_SESSION['flash_err'] = 'Gagal membaca file upload. Pastikan file Excel/CSV telah dipilih.';
        }
        header('Location: siteman.php?tab=penduduk');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Siteman Administrator - OpenSID Desa Bumirejo</title>
  <link rel="icon" type="image/png" href="assets/img/logo-magelang.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background-color: #F1F5F9; }
    .admin-header { background-color: #0D281E; color: #FFFFFF; padding: 0.75rem 0; border-bottom: 3px solid var(--color-accent); }
    .admin-header-inner { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; }
    .admin-header-brand h2 { font-size: 1.05rem; color: #FFFFFF; margin: 0; font-weight: 800; line-height: 1.25; }
    .admin-header-brand span { font-size: 0.75rem; color: #CBD5E1; }
    .admin-header-actions { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }
    .admin-header-user { font-size: 0.8rem; color: #E2E8F0; margin-right: 0.2rem; }
    .admin-pub-btn { display: inline-flex; align-items: center; gap: 0.4rem; color: #FFFFFF; border: 1px solid rgba(255,255,255,0.3); font-size: 0.8rem; font-weight: 600; padding: 0.42rem 0.85rem; border-radius: var(--radius-sm); text-decoration: none; transition: background-color 0.2s; }
    .admin-pub-btn:hover { background-color: rgba(255,255,255,0.12); color: #FFFFFF; }
    .admin-logout-btn { display: inline-flex; align-items: center; gap: 0.4rem; background-color: #DC2626; border: 1px solid #DC2626; color: #FFFFFF; font-size: 0.8rem; font-weight: 600; padding: 0.42rem 0.9rem; border-radius: var(--radius-sm); text-decoration: none; transition: background-color 0.2s; }
    .admin-logout-btn:hover { background-color: #B91C1C; border-color: #B91C1C; color: #FFFFFF; }
    .admin-nav { background-color: #FFFFFF; border-bottom: 1px solid var(--color-border); padding: 0.5rem 0; }
    .admin-tab-btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1rem; font-weight: 600; font-size: 0.85rem; border-radius: var(--radius-sm); color: var(--color-text-muted); text-decoration: none; transition: all 0.2s; }
    .admin-tab-btn.active { background-color: var(--color-primary-subtle); color: var(--color-primary); }
    .form-control { width: 100%; padding: 0.6rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem; margin-top: 0.35rem; }
    .form-group { margin-bottom: 1rem; }
    .modal { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; padding: 1rem; }
    .modal.active { display: flex; }
    .modal-content { background: #FFFFFF; border-radius: var(--radius-md); max-width: 650px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 1.5rem; }
  </style>

<style id="sitemanSidebarStyle">
  .admin-header { position: sticky; top: 0; z-index: 1030; }
  .admin-header > .container { max-width: 100% !important; width: 100% !important; padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
  .admin-menu-toggle {
    display: none; align-items: center; justify-content: center;
    width: 36px; height: 36px; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.28); background: rgba(255,255,255,0.1);
    color: #fff; font-size: 1rem; cursor: pointer; flex-shrink: 0;
  }
  .admin-shell { display: flex; align-items: flex-start; min-height: calc(100vh - 64px); width: 100%; }
  .admin-sidebar {
    width: 256px; flex-shrink: 0; background: #FFFFFF;
    border-right: 1px solid var(--color-border, #E2E8F0);
    position: sticky; top: var(--admin-hdr-h, 64px);
    height: calc(100vh - var(--admin-hdr-h, 64px));
    display: flex; flex-direction: column; overflow-y: auto; z-index: 1020;
  }
  .admin-sidebar-head { display: flex; align-items: center; justify-content: space-between; padding: 0.9rem 1rem 0.6rem; border-bottom: 1px solid #F1F5F9; }
  .admin-sidebar-label { font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: #64748B; display: flex; align-items: center; gap: 0.45rem; }
  .admin-sidebar-close { display: none; background: #F1F5F9; border: none; width: 30px; height: 30px; border-radius: 6px; color: #334155; cursor: pointer; font-size: 0.95rem; }
  .admin-sidebar-nav { padding: 0.65rem; flex: 1 1 auto; }
  .admin-sidebar-nav .container,
  .admin-sidebar-nav > div,
  .admin-sidebar-nav .container > div,
  .admin-sidebar-nav ul {
    display: flex !important; flex-direction: column !important; align-items: stretch !important;
    gap: 0.22rem !important; max-width: none !important; width: 100% !important;
    margin: 0 !important; padding: 0 !important; background: transparent !important;
    border: none !important; overflow: visible !important; flex-wrap: nowrap !important;
    list-style: none !important;
  }
  .admin-sidebar-nav .admin-tab-btn,
  .admin-sidebar-nav a {
    display: flex !important; align-items: center !important; gap: 0.65rem !important;
    width: 100% !important; padding: 0.65rem 0.85rem !important;
    font-size: 0.85rem !important; font-weight: 600 !important; color: #334155 !important;
    border-radius: 8px !important; text-decoration: none !important;
    white-space: normal !important; line-height: 1.3 !important; box-sizing: border-box !important;
    transition: background-color 0.15s, color 0.15s;
  }
  .admin-sidebar-nav .admin-tab-btn i,
  .admin-sidebar-nav a i { width: 18px; text-align: center; flex-shrink: 0; color: #64748B; }
  .admin-sidebar-nav .admin-tab-btn:hover,
  .admin-sidebar-nav a:hover { background: #F1F5F9 !important; color: #0D281E !important; }
  .admin-sidebar-nav .admin-tab-btn:hover i,
  .admin-sidebar-nav a:hover i { color: #115E3C; }
  .admin-sidebar-nav .admin-tab-btn.active,
  .admin-sidebar-nav a.active {
    background: var(--color-primary-subtle, #ECFDF5) !important;
    color: var(--color-primary, #115E3C) !important; font-weight: 700 !important;
    box-shadow: inset 3px 0 0 var(--color-primary, #115E3C);
  }
  .admin-sidebar-nav .admin-tab-btn.active i,
  .admin-sidebar-nav a.active i { color: var(--color-primary, #115E3C); }
  .admin-sidebar-foot { padding: 0.7rem 0.65rem; border-top: 1px solid #E2E8F0; display: flex; flex-direction: column; gap: 0.25rem; }
  .admin-sidebar-foot a { display: flex; align-items: center; gap: 0.6rem; padding: 0.55rem 0.85rem; border-radius: 8px; font-size: 0.82rem; font-weight: 600; color: #475569; text-decoration: none; }
  .admin-sidebar-foot a:hover { background: #F1F5F9; color: #0F172A; }
  .admin-sidebar-foot a.is-logout { color: #DC2626; }
  .admin-sidebar-foot a.is-logout:hover { background: #FEF2F2; color: #B91C1C; }
  .admin-main { flex: 1 1 auto; min-width: 0; padding: 1.25rem 1.5rem 2.5rem; }
  .admin-main > .container { max-width: 100% !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
  .admin-sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.45); z-index: 1040; }
  .siteman-pg-hidden { display: none !important; }
  .siteman-pg-bar {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
    gap: 0.6rem; padding: 0.68rem 0.9rem; margin-top: 0.5rem;
    background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 0.8rem; color: #475569;
  }
  .siteman-pg-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.3rem; }
  .siteman-pg-btn { min-width: 30px; height: 30px; padding: 0 0.55rem; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 0.78rem; font-weight: 600; cursor: pointer; }
  .siteman-pg-btn:hover:not(:disabled) { border-color: #115E3C; color: #115E3C; }
  .siteman-pg-btn.active { background: #115E3C; border-color: #115E3C; color: #FFFFFF; }
  .siteman-pg-btn:disabled { opacity: 0.45; cursor: not-allowed; }
  .siteman-pg-dots { padding: 0 0.25rem; color: #94A3B8; }
  @media (max-width: 960px) {
    .admin-menu-toggle { display: inline-flex; }
    .admin-sidebar {
      position: fixed; top: 0; left: 0; height: 100vh; width: 270px; max-width: 82vw;
      transform: translateX(-100%); transition: transform 0.22s ease; z-index: 1050;
      box-shadow: 0 12px 32px rgba(0,0,0,0.22);
    }
    .admin-sidebar.open { transform: translateX(0); }
    .admin-sidebar-close { display: inline-flex; align-items: center; justify-content: center; }
    .admin-sidebar-backdrop.open { display: block; }
    .admin-main { padding: 1rem 0.9rem 2rem; }
  }
</style>
</head>
<body>

  <!-- Header Admin -->
  <header class="admin-header">
    <div class="container admin-header-inner">
      <div class="admin-header-brand">
        <h2>SITEMAN ADMIN OPENSID</h2>
        <span>Pemerintah Desa Bumirejo, Kec. Mungkid, Kab. Magelang</span>
      </div>
      <div class="admin-header-actions">
        <span class="admin-header-user">
          <i class="fa-solid fa-user-shield"></i> Admin Desa
        </span>
        <a href="index.php" class="admin-pub-btn">
          <i class="fa-solid fa-arrow-left"></i> Lihat Web Publik
        </a>
        <a href="siteman.php?logout=1" class="admin-logout-btn">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>
    </div>
  </header>


  <!-- Tab Menu Modul CRUD Lengkap -->
  <div class="admin-shell">
  <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>
  <aside class="admin-sidebar" id="adminSidebar" aria-label="Menu Admin">
    <div class="admin-sidebar-head">
      <span class="admin-sidebar-label"><i class="fa-solid fa-layer-group"></i> Menu Admin</span>
      <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="Tutup Menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <nav class="admin-sidebar-nav" aria-label="Navigasi Panel Siteman">

    <div class="container" style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
      <a href="siteman.php?tab=aparatur" class="admin-tab-btn <?= $active_tab === 'aparatur' ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i> Pamong
      </a>
      <a href="siteman.php?tab=tentang" class="admin-tab-btn <?= $active_tab === 'tentang' ? 'active' : '' ?>">
        <i class="fa-solid fa-landmark"></i> Profil & Visi Misi
      </a>
      <a href="siteman.php?tab=lembaga" class="admin-tab-btn <?= $active_tab === 'lembaga' ? 'active' : '' ?>">
        <i class="fa-solid fa-sitemap"></i> Lembaga (BPD/LKD)
      </a>
      <a href="siteman.php?tab=dusun" class="admin-tab-btn <?= $active_tab === 'dusun' ? 'active' : '' ?>">
        <i class="fa-solid fa-map-location-dot"></i> Dusun
      </a>
      <a href="siteman.php?tab=apbdes" class="admin-tab-btn <?= $active_tab === 'apbdes' ? 'active' : '' ?>">
        <i class="fa-solid fa-chart-pie"></i> APBDes 2026
      </a>
      <a href="siteman.php?tab=umkm" class="admin-tab-btn <?= $active_tab === 'umkm' ? 'active' : '' ?>">
        <i class="fa-solid fa-store"></i> Produk UMKM
      </a>
      <a href="siteman.php?tab=berita" class="admin-tab-btn <?= $active_tab === 'berita' ? 'active' : '' ?>">
        <i class="fa-solid fa-newspaper"></i> Warta Desa
      </a>
      <a href="siteman.php?tab=pengaduan" class="admin-tab-btn <?= $active_tab === 'pengaduan' ? 'active' : '' ?>">
        <i class="fa-solid fa-bullhorn"></i> Pengaduan Warga
        <?php 
        $pending_count = count(array_filter($desa_db['pengaduan'] ?? [], fn($p) => ($p['status'] ?? '') === 'Menunggu'));
        if ($pending_count > 0): 
        ?>
          <span style="background-color: #EF4444; color: #FFF; font-size: 0.7rem; padding: 0.15rem 0.5rem; border-radius: 999px; margin-left: 0.35rem; font-weight: 700;"><?= $pending_count ?></span>
        <?php endif; ?>
      </a>
      <a href="siteman.php?tab=surat" class="admin-tab-btn <?= $active_tab === 'surat' ? 'active' : '' ?>">
        <i class="fa-solid fa-file-signature"></i> Layanan Surat
        <?php 
        $pending_surat = count(array_filter($desa_db['permohonan_surat'] ?? [], fn($s) => ($s['status'] ?? '') === 'Menunggu Verifikasi'));
        if ($pending_surat > 0): 
        ?>
          <span style="background-color: #0284C7; color: #FFF; font-size: 0.7rem; padding: 0.15rem 0.5rem; border-radius: 999px; margin-left: 0.35rem; font-weight: 700;"><?= $pending_surat ?></span>
        <?php endif; ?>
      </a>
      <a href="siteman.php?tab=penduduk" class="admin-tab-btn <?= $active_tab === 'penduduk' ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i> Data Penduduk
      </a>
      <a href="siteman.php?tab=pengaturan" class="admin-tab-btn <?= $active_tab === 'pengaturan' ? 'active' : '' ?>">
        <i class="fa-solid fa-gear"></i> Pengaturan & Backup
      </a>
    </div>
  
    </nav>
  </aside>
  <div class="admin-main" id="adminMain">


  <main style="padding: 2rem 0;">
    <div class="container">

      <!-- Notifikasi Alert Sukses / Error -->
      <?php if ($flash_msg): ?>
        <div style="background-color: #DCFCE7; border: 1px solid #86EFAC; color: #166534; padding: 0.85rem 1.25rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
          <i class="fa-solid fa-circle-check"></i>
          <strong>Sukses:</strong> <?= htmlspecialchars($flash_msg, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
      <?php if ($flash_err): ?>
        <div style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 0.85rem 1.25rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
          <i class="fa-solid fa-circle-exclamation"></i>
          <strong>Gagal:</strong> <?= htmlspecialchars($flash_err, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <!-- Banner Notifikasi Pengajuan Baru (Surat / Pengaduan) -->
      <?php
      $notif_surat_cnt = count(array_filter($desa_db['permohonan_surat'] ?? [], fn($s) => ($s['status'] ?? '') === 'Menunggu Verifikasi'));
      $notif_aduan_cnt = count(array_filter($desa_db['pengaduan'] ?? [], fn($p) => ($p['status'] ?? '') === 'Menunggu'));
      if ($notif_surat_cnt > 0 || $notif_aduan_cnt > 0):
      ?>
        <div style="background: linear-gradient(90deg, #EFF6FF 0%, #F0FDF4 100%); border: 1px solid #93C5FD; border-left: 4px solid #0284C7; color: #0F172A; padding: 0.85rem 1.15rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
          <div style="display: flex; align-items: center; gap: 0.65rem; font-size: 0.875rem;">
            <i class="fa-solid fa-bell fa-shake" style="color: #0284C7; font-size: 1.1rem;"></i>
            <span>
              <strong>Notifikasi Pengajuan Masuk:</strong>
              <?php if ($notif_surat_cnt > 0): ?>
                <strong><?= $notif_surat_cnt ?></strong> permohonan surat menunggu verifikasi<?= $notif_aduan_cnt > 0 ? ' &bull; ' : '.' ?>
              <?php endif; ?>
              <?php if ($notif_aduan_cnt > 0): ?>
                <strong><?= $notif_aduan_cnt ?></strong> pengaduan warga menunggu tindak lanjut.
              <?php endif; ?>
            </span>
          </div>
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
            <?php if ($notif_surat_cnt > 0 && $active_tab !== 'surat'): ?>
              <a href="siteman.php?tab=surat" class="btn btn-primary" style="padding: 0.35rem 0.75rem; font-size: 0.775rem; background: #0284C7; border-color: #0284C7;">
                <i class="fa-solid fa-file-signature"></i> Proses Surat (<?= $notif_surat_cnt ?>)
              </a>
            <?php endif; ?>
            <?php if ($notif_aduan_cnt > 0 && $active_tab !== 'pengaduan'): ?>
              <a href="siteman.php?tab=pengaduan" class="btn btn-outline" style="padding: 0.35rem 0.75rem; font-size: 0.775rem;">
                <i class="fa-solid fa-bullhorn"></i> Lihat Aduan (<?= $notif_aduan_cnt ?>)
              </a>
            <?php endif; ?>
            <button type="button" id="btnEnableBrowserNotif" onclick="enableBrowserNotif()" class="btn btn-outline" style="padding: 0.35rem 0.75rem; font-size: 0.75rem; display: none;">
              <i class="fa-solid fa-desktop"></i> Aktifkan Notifikasi Desktop
            </button>
          </div>
        </div>
      <?php endif; ?>

      <!-- =======================================================================
           TAB 1: APARATUR DESA
           ======================================================================= -->
      <?php if ($active_tab === 'aparatur'): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
          <div>
            <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Pengelolaan Aparatur & Pamong Desa</h3>
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">Kelola nama, jabatan, foto, dan tupoksi pamong.</span>
          </div>
          <button type="button" class="btn btn-primary" onclick="openModal('modalAddAparatur')">
            <i class="fa-solid fa-plus"></i> Tambah Pamong
          </button>
        </div>

        <div class="card-desa" style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
            <thead>
              <tr style="background: var(--color-bg-muted); border-bottom: 2px solid var(--color-border);">
                <th style="padding: 0.75rem 1rem;">Foto</th>
                <th style="padding: 0.75rem 1rem;">Nama Lengkap</th>
                <th style="padding: 0.75rem 1rem;">Jabatan</th>
                <th style="padding: 0.75rem 1rem;">NIAP/NIP</th>
                <th style="padding: 0.75rem 1rem;">Status</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($desa_db['aparatur'] as $row): ?>
                <tr style="border-bottom: 1px solid var(--color-border);">
                  <td style="padding: 0.75rem 1rem;">
                    <?php $foto_ap = !empty($row['foto']) ? $row['foto'] : 'assets/img/avatar-pamong.svg'; ?>
                    <img src="<?= htmlspecialchars($foto_ap) ?>" onerror="this.onerror=null;this.src='assets/img/avatar-pamong.svg';" style="width: 44px; height: 44px; object-fit: cover; border-radius: 50%; background: #E2E8F0;">
                  </td>
                  <td style="padding: 0.75rem 1rem; font-weight: 700; color: var(--color-heading);">
                    <?= htmlspecialchars($row['nama']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; color: var(--color-primary); font-weight: 600;">
                    <?= htmlspecialchars($row['jabatan']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; color: var(--color-text-muted);">
                    <?= htmlspecialchars($row['nip_niap']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem;">
                    <span class="badge badge-primary"><?= htmlspecialchars($row['status']) ?></span>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right;">
                    <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" onclick='editAparatur(<?= json_encode($row) ?>)'>
                      <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <form action="siteman.php?tab=aparatur" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus pamong ini?');">
                      <input type="hidden" name="action" value="delete_aparatur">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #DC2626 !important; border-color: #FCA5A5;">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Modal Tambah Aparatur -->
        <div class="modal" id="modalAddAparatur">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-user-plus"></i> Tambah Pamong Desa Baru</h3>
            <form action="siteman.php?tab=aparatur" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="add_aparatur">
              <div class="form-group">
                <label>Nama Lengkap & Gelar *</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: MUHAMMAD NUR">
              </div>
              <div class="form-group">
                <label>Jabatan Kedinasan *</label>
                <input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Kepala Dusun Drojogan">
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>NIAP / NIP</label>
                  <input type="text" name="nip_niap" class="form-control" placeholder="1985xxxx xxxx">
                </div>
                <div class="form-group">
                  <label>Masa Bakti / Periode</label>
                  <input type="text" name="periode" class="form-control" placeholder="2020 – 2028">
                </div>
              </div>
              <div class="form-group">
                <label>Upload Foto Resmi (Opsional, JPG/PNG maks 3MB)</label>
                <input type="file" name="foto_file" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Atau URL Foto Resmi</label>
                <input type="text" name="foto" class="form-control" value="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80">
              </div>
              <div class="form-group">
                <label>Tupoksi Pokok</label>
                <textarea name="tupoksi" rows="3" class="form-control" placeholder="Tugas pokok aparatur..."></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddAparatur')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pamong</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Edit Aparatur -->
        <div class="modal" id="modalEditAparatur">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-user-pen"></i> Edit Pamong Desa</h3>
            <form action="siteman.php?tab=aparatur" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="edit_aparatur">
              <input type="hidden" name="id" id="edit_aparatur_id">
              <div class="form-group">
                <label>Nama Lengkap & Gelar *</label>
                <input type="text" name="nama" id="edit_aparatur_nama" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Jabatan Kedinasan *</label>
                <input type="text" name="jabatan" id="edit_aparatur_jabatan" class="form-control" required>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>NIAP / NIP</label>
                  <input type="text" name="nip_niap" id="edit_aparatur_nip" class="form-control">
                </div>
                <div class="form-group">
                  <label>Masa Bakti</label>
                  <input type="text" name="periode" id="edit_aparatur_periode" class="form-control">
                </div>
              </div>
              <div class="form-group">
                <label>Upload Foto Baru (Opsional, JPG/PNG maks 3MB)</label>
                <input type="file" name="foto_file" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Atau URL / Path Foto Resmi</label>
                <input type="text" name="foto" id="edit_aparatur_foto" class="form-control">
              </div>
              <div class="form-group">
                <label>Tupoksi Pokok</label>
                <textarea name="tupoksi" id="edit_aparatur_tupoksi" rows="3" class="form-control"></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditAparatur')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

      <!-- =======================================================================
           TAB 2: TENTANG DESA, VISI & MISI
           ======================================================================= -->
      <?php elseif ($active_tab === 'tentang'): ?>
        <?php $t = $desa_db['tentang'] ?? []; ?>
        <div style="margin-bottom: 1.25rem;">
          <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Kelola Profil, Visi, Misi & Geografis</h3>
          <span style="font-size: 0.85rem; color: var(--color-text-muted);">Perbarui narasi sejarah desa, visi misi RPJMDes, dan batas wilayah.</span>
        </div>

        <div class="card-desa" style="padding: 1.5rem;">
          <form action="siteman.php?tab=tentang" method="POST">
            <input type="hidden" name="action" value="save_tentang">

            <div class="form-group">
              <label style="font-weight: 700;">Visi Resmi Desa Bumirejo *</label>
              <textarea name="visi" rows="2" class="form-control" required><?= htmlspecialchars($t['visi'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
              <label style="font-weight: 700;">Misi Pembangunan Desa (Satu baris per poin misi) *</label>
              <textarea name="misi" rows="6" class="form-control" required><?= htmlspecialchars(is_array($t['misi']) ? implode("\n", $t['misi']) : $t['misi']) ?></textarea>
              <small style="color: var(--color-text-muted);">Ketik setiap butir misi dalam baris baru.</small>
            </div>

            <div class="form-group">
              <label style="font-weight: 700;">Sejarah Asal-Usul Desa Bumirejo *</label>
              <textarea name="sejarah" rows="5" class="form-control" required><?= htmlspecialchars($t['sejarah'] ?? '') ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
              <div class="form-group">
                <label style="font-weight: 600;">Luas Wilayah Total</label>
                <input type="text" name="luas_wilayah" class="form-control" value="<?= htmlspecialchars($t['luas_wilayah'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label style="font-weight: 600;">Batas Utara</label>
                <input type="text" name="batas_utara" class="form-control" value="<?= htmlspecialchars($t['batas_utara'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label style="font-weight: 600;">Batas Selatan</label>
                <input type="text" name="batas_selatan" class="form-control" value="<?= htmlspecialchars($t['batas_selatan'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label style="font-weight: 600;">Batas Timur</label>
                <input type="text" name="batas_timur" class="form-control" value="<?= htmlspecialchars($t['batas_timur'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label style="font-weight: 600;">Batas Barat</label>
                <input type="text" name="batas_barat" class="form-control" value="<?= htmlspecialchars($t['batas_barat'] ?? '') ?>">
              </div>
            </div>

            <div style="margin-top: 1.5rem; border-top: 1px solid var(--color-border); padding-top: 1rem;">
              <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.5rem;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Seluruh Profil & Visi Misi
              </button>
            </div>
          </form>
        </div>

      <!-- =======================================================================
           TAB 3: LEMBAGA DESA (BPD / LKD)
           ======================================================================= -->
      <?php elseif ($active_tab === 'lembaga'): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
          <div>
            <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Pengelolaan Lembaga Desa (BPD & LKD)</h3>
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">Kelola data BPD, LPMD, PKK, Karang Taruna, dan Linmas.</span>
          </div>
          <button type="button" class="btn btn-primary" onclick="openModal('modalAddLembaga')">
            <i class="fa-solid fa-plus"></i> Tambah Lembaga
          </button>
        </div>

        <div class="card-desa" style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
            <thead>
              <tr style="background: var(--color-bg-muted); border-bottom: 2px solid var(--color-border);">
                <th style="padding: 0.75rem 1rem;">Singkatan</th>
                <th style="padding: 0.75rem 1rem;">Nama Lembaga</th>
                <th style="padding: 0.75rem 1rem;">Ketua Lembaga</th>
                <th style="padding: 0.75rem 1rem; text-align: center;">Anggota</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($desa_db['lembaga'] as $row): ?>
                <tr style="border-bottom: 1px solid var(--color-border);">
                  <td style="padding: 0.75rem 1rem;">
                    <span class="badge badge-amber"><?= htmlspecialchars($row['singkatan']) ?></span>
                  </td>
                  <td style="padding: 0.75rem 1rem; font-weight: 700; color: var(--color-heading);">
                    <?= htmlspecialchars($row['nama']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; color: var(--color-primary); font-weight: 600;">
                    <?= htmlspecialchars($row['ketua']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: center;">
                    <?= (int)$row['anggota_count'] ?> Orang
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right;">
                    <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" onclick='editLembaga(<?= json_encode($row) ?>)'>
                      <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <form action="siteman.php?tab=lembaga" method="POST" style="display: inline;" onsubmit="return confirm('Hapus lembaga ini?');">
                      <input type="hidden" name="action" value="delete_lembaga">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #DC2626 !important; border-color: #FCA5A5;">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Modal Tambah Lembaga -->
        <div class="modal" id="modalAddLembaga">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-plus"></i> Tambah Lembaga Desa</h3>
            <form action="siteman.php?tab=lembaga" method="POST">
              <input type="hidden" name="action" value="add_lembaga">
              <div class="form-group">
                <label>Nama Lembaga *</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: Posyandu Remaja Sehat">
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Singkatan</label>
                  <input type="text" name="singkatan" class="form-control" placeholder="Contoh: POSREM">
                </div>
                <div class="form-group">
                  <label>Jumlah Anggota</label>
                  <input type="number" name="anggota_count" class="form-control" value="10">
                </div>
              </div>
              <div class="form-group">
                <label>Nama Ketua Lembaga *</label>
                <input type="text" name="ketua" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" class="form-control"></textarea>
              </div>
              <div class="form-group">
                <label>Tupoksi Lembaga</label>
                <textarea name="tupoksi" rows="2" class="form-control"></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddLembaga')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Lembaga</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Edit Lembaga -->
        <div class="modal" id="modalEditLembaga">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-pen"></i> Edit Lembaga Desa</h3>
            <form action="siteman.php?tab=lembaga" method="POST">
              <input type="hidden" name="action" value="edit_lembaga">
              <input type="hidden" name="id" id="edit_lembaga_id">
              <div class="form-group">
                <label>Nama Lembaga *</label>
                <input type="text" name="nama" id="edit_lembaga_nama" class="form-control" required>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Singkatan</label>
                  <input type="text" name="singkatan" id="edit_lembaga_singkatan" class="form-control">
                </div>
                <div class="form-group">
                  <label>Jumlah Anggota</label>
                  <input type="number" name="anggota_count" id="edit_lembaga_anggota" class="form-control">
                </div>
              </div>
              <div class="form-group">
                <label>Nama Ketua Lembaga *</label>
                <input type="text" name="ketua" id="edit_lembaga_ketua" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" id="edit_lembaga_deskripsi" rows="2" class="form-control"></textarea>
              </div>
              <div class="form-group">
                <label>Tupoksi Lembaga</label>
                <textarea name="tupoksi" id="edit_lembaga_tupoksi" rows="2" class="form-control"></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditLembaga')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

      <!-- =======================================================================
           TAB 4: WILAYAH DUSUN
           ======================================================================= -->
      <?php elseif ($active_tab === 'dusun'): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
          <div>
            <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Pengelolaan Wilayah Dusun & RT/RW</h3>
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">Kelola data dusun, Kepala Dusun (Kadus), dan statistik KK.</span>
          </div>
          <button type="button" class="btn btn-primary" onclick="openModal('modalAddDusun')">
            <i class="fa-solid fa-plus"></i> Tambah Dusun
          </button>
        </div>

        <div class="card-desa" style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
            <thead>
              <tr style="background: var(--color-bg-muted); border-bottom: 2px solid var(--color-border);">
                <th style="padding: 0.75rem 1rem;">Nama Dusun</th>
                <th style="padding: 0.75rem 1rem;">Kadus</th>
                <th style="padding: 0.75rem 1rem; text-align: center;">RW / RT</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Jumlah KK</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Jumlah Jiwa</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($desa_db['dusun'] as $row): ?>
                <tr style="border-bottom: 1px solid var(--color-border);">
                  <td style="padding: 0.75rem 1rem; font-weight: 700; color: var(--color-primary);">
                    <?= htmlspecialchars($row['nama']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem;">
                    <?= htmlspecialchars($row['kadus']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: center;">
                    <?= (int)$row['rw'] ?> RW / <?= (int)$row['rt'] ?> RT
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 600;">
                    <?= number_format((int)$row['kk'], 0, ',', '.') ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 700;">
                    <?= number_format((int)$row['jiwa'], 0, ',', '.') ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right;">
                    <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" onclick='editDusun(<?= json_encode($row) ?>)'>
                      <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <form action="siteman.php?tab=dusun" method="POST" style="display: inline;" onsubmit="return confirm('Hapus wilayah dusun ini?');">
                      <input type="hidden" name="action" value="delete_dusun">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #DC2626 !important; border-color: #FCA5A5;">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Modal Tambah Dusun -->
        <div class="modal" id="modalAddDusun">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-plus"></i> Tambah Wilayah Dusun Baru</h3>
            <form action="siteman.php?tab=dusun" method="POST">
              <input type="hidden" name="action" value="add_dusun">
              <div class="form-group">
                <label>Nama Wilayah Dusun *</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: Dusun Pabelan Kidul">
              </div>
              <div class="form-group">
                <label>Kepala Dusun (Kadus) *</label>
                <input type="text" name="kadus" class="form-control" required placeholder="Nama Kadus">
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Jumlah RW</label>
                  <input type="number" name="rw" class="form-control" value="2">
                </div>
                <div class="form-group">
                  <label>Jumlah RT</label>
                  <input type="number" name="rt" class="form-control" value="5">
                </div>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Jumlah Kepala Keluarga (KK)</label>
                  <input type="number" name="kk" class="form-control" value="200">
                </div>
                <div class="form-group">
                  <label>Jumlah Jiwa (Penduduk)</label>
                  <input type="number" name="jiwa" class="form-control" value="750">
                </div>
              </div>
              <div class="form-group">
                <label>Potensi Unggulan Dusun</label>
                <textarea name="potensi" rows="2" class="form-control" placeholder="Contoh: Sentra perkebunan vanili"></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddDusun')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Dusun</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Edit Dusun -->
        <div class="modal" id="modalEditDusun">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-pen"></i> Edit Wilayah Dusun</h3>
            <form action="siteman.php?tab=dusun" method="POST">
              <input type="hidden" name="action" value="edit_dusun">
              <input type="hidden" name="id" id="edit_dusun_id">
              <div class="form-group">
                <label>Nama Wilayah Dusun *</label>
                <input type="text" name="nama" id="edit_dusun_nama" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Kepala Dusun (Kadus) *</label>
                <input type="text" name="kadus" id="edit_dusun_kadus" class="form-control" required>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Jumlah RW</label>
                  <input type="number" name="rw" id="edit_dusun_rw" class="form-control">
                </div>
                <div class="form-group">
                  <label>Jumlah RT</label>
                  <input type="number" name="rt" id="edit_dusun_rt" class="form-control">
                </div>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Jumlah Kepala Keluarga (KK)</label>
                  <input type="number" name="kk" id="edit_dusun_kk" class="form-control">
                </div>
                <div class="form-group">
                  <label>Jumlah Jiwa (Penduduk)</label>
                  <input type="number" name="jiwa" id="edit_dusun_jiwa" class="form-control">
                </div>
              </div>
              <div class="form-group">
                <label>Potensi Unggulan Dusun</label>
                <textarea name="potensi" id="edit_dusun_potensi" rows="2" class="form-control"></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditDusun')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

      <!-- =======================================================================
           TAB 5: CRUD APBDES
           ======================================================================= -->
      <?php elseif ($active_tab === 'apbdes'): ?>
        <?php $a = $desa_db['apbdes'] ?? []; ?>
        <div style="margin-bottom: 1.25rem;">
          <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Pengelolaan Transparansi APBDes</h3>
          <span style="font-size: 0.85rem; color: var(--color-text-muted);">Perbarui pagu total pendapatan, belanja, dan pembiayaan desa.</span>
        </div>

        <div class="card-desa" style="padding: 1.5rem;">
          <form action="siteman.php?tab=apbdes" method="POST">
            <input type="hidden" name="action" value="save_apbdes">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
              <div class="form-group">
                <label style="font-weight: 700;">Tahun Anggaran *</label>
                <input type="number" name="tahun" class="form-control" value="<?= htmlspecialchars($a['tahun'] ?? 2026) ?>" required>
              </div>
              <div class="form-group">
                <label style="font-weight: 700;">Total Pendapatan Desa (Rp) *</label>
                <input type="text" name="pendapatan_total" class="form-control" value="<?= number_format($a['pendapatan_total'] ?? 2148500000, 0, ',', '.') ?>" required>
              </div>
              <div class="form-group">
                <label style="font-weight: 700;">Total Belanja Desa (Rp) *</label>
                <input type="text" name="belanja_total" class="form-control" value="<?= number_format($a['belanja_total'] ?? 2125300000, 0, ',', '.') ?>" required>
              </div>
              <div class="form-group">
                <label style="font-weight: 700;">Penerimaan SiLPA (Rp)</label>
                <input type="text" name="pembiayaan_silpa" class="form-control" value="<?= number_format($a['pembiayaan_silpa'] ?? 23200000, 0, ',', '.') ?>">
              </div>
              <div class="form-group">
                <label style="font-weight: 700;">Penyertaan Modal BUMDes (Rp)</label>
                <input type="text" name="pembiayaan_bumdes" class="form-control" value="<?= number_format($a['pembiayaan_bumdes'] ?? 25000000, 0, ',', '.') ?>">
              </div>
            </div>
            <div style="margin-top: 1.5rem; border-top: 1px solid var(--color-border); padding-top: 1rem;">
              <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.5rem;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Transparansi APBDes
              </button>
            </div>
          </form>
        </div>

      <!-- =======================================================================
           TAB 6: CRUD PRODUK UMKM
           ======================================================================= -->
      <?php elseif ($active_tab === 'umkm'): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
          <div>
            <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Pengelolaan Produk UMKM Warga</h3>
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">Kelola etalase produk lokal, pengusaha, harga, dan nomor WhatsApp.</span>
          </div>
          <button type="button" class="btn btn-primary" onclick="openModal('modalAddUmkm')">
            <i class="fa-solid fa-plus"></i> Tambah Produk UMKM
          </button>
        </div>

        <div class="card-desa" style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
            <thead>
              <tr style="background: var(--color-bg-muted); border-bottom: 2px solid var(--color-border);">
                <th style="padding: 0.75rem 1rem;">Foto</th>
                <th style="padding: 0.75rem 1rem;">Nama Produk</th>
                <th style="padding: 0.75rem 1rem;">Pelaku Usaha</th>
                <th style="padding: 0.75rem 1rem;">Dusun</th>
                <th style="padding: 0.75rem 1rem;">Harga</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($desa_db['umkm'] as $row): ?>
                <tr style="border-bottom: 1px solid var(--color-border);">
                  <td style="padding: 0.75rem 1rem;">
                    <img src="<?= htmlspecialchars($row['foto']) ?>" style="width: 44px; height: 44px; object-fit: cover; border-radius: var(--radius-sm);">
                  </td>
                  <td style="padding: 0.75rem 1rem; font-weight: 700; color: var(--color-heading);">
                    <?= htmlspecialchars($row['nama']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; color: var(--color-primary); font-weight: 600;">
                    <?= htmlspecialchars($row['pengusaha']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; color: var(--color-text-muted);">
                    <?= htmlspecialchars($row['dusun']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; color: var(--color-accent); font-weight: 700;">
                    <?= htmlspecialchars($row['harga']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right;">
                    <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" onclick='editUmkm(<?= json_encode($row) ?>)'>
                      <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <form action="siteman.php?tab=umkm" method="POST" style="display: inline;" onsubmit="return confirm('Hapus produk UMKM ini?');">
                      <input type="hidden" name="action" value="delete_umkm">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #DC2626 !important; border-color: #FCA5A5;">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Modal Tambah UMKM -->
        <div class="modal" id="modalAddUmkm">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-plus"></i> Tambah Produk UMKM Baru</h3>
            <form action="siteman.php?tab=umkm" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="add_umkm">
              <div class="form-group">
                <label>Nama Produk UMKM *</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: Kopi Robusta Menoreh">
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Pelaku Usaha *</label>
                  <input type="text" name="pengusaha" class="form-control" required placeholder="Nama Pemilik">
                </div>
                <div class="form-group">
                  <label>Dusun Asal *</label>
                  <input type="text" name="dusun" class="form-control" required placeholder="Contoh: Dusun Drojogan">
                </div>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Estimasi Harga</label>
                  <input type="text" name="harga" class="form-control" placeholder="Rp 25.000 / bungkus">
                </div>
                <div class="form-group">
                  <label>No. WhatsApp (Format: 628xxx)</label>
                  <input type="text" name="wa" class="form-control" placeholder="628116012012">
                </div>
              </div>
              <div class="form-group">
                <label>Upload Foto Produk (Opsional, JPG/PNG maks 3MB)</label>
                <input type="file" name="foto_file" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Atau URL Foto Produk</label>
                <input type="text" name="foto" class="form-control" value="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80">
              </div>
              <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" rows="3" class="form-control" placeholder="Keunggulan produk lokal..."></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddUmkm')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Edit UMKM -->
        <div class="modal" id="modalEditUmkm">
          <div class="modal-content">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-pen"></i> Edit Produk UMKM</h3>
            <form action="siteman.php?tab=umkm" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="edit_umkm">
              <input type="hidden" name="id" id="edit_umkm_id">
              <div class="form-group">
                <label>Nama Produk UMKM *</label>
                <input type="text" name="nama" id="edit_umkm_nama" class="form-control" required>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Pelaku Usaha *</label>
                  <input type="text" name="pengusaha" id="edit_umkm_pengusaha" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>Dusun Asal *</label>
                  <input type="text" name="dusun" id="edit_umkm_dusun" class="form-control" required>
                </div>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Estimasi Harga</label>
                  <input type="text" name="harga" id="edit_umkm_harga" class="form-control">
                </div>
                <div class="form-group">
                  <label>No. WhatsApp</label>
                  <input type="text" name="wa" id="edit_umkm_wa" class="form-control">
                </div>
              </div>
              <div class="form-group">
                <label>Upload Foto Produk Baru (Opsional)</label>
                <input type="file" name="foto_file" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Atau URL / Path Foto Produk</label>
                <input type="text" name="foto" id="edit_umkm_foto" class="form-control">
              </div>
              <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" id="edit_umkm_deskripsi" rows="3" class="form-control"></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditUmkm')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

      <!-- =======================================================================
           TAB 7: CRUD WARTA / ARTIKEL DESA
           ======================================================================= -->
      <?php elseif ($active_tab === 'berita'): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
          <div>
            <h3 style="font-size: 1.35rem; color: var(--color-heading); margin: 0;">Pengelolaan Warta & Berita Desa</h3>
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">Publikasikan berita kegiatan pemerintahan, posyandu, dan kemasyarakatan.</span>
          </div>
          <button type="button" class="btn btn-primary" onclick="openModal('modalAddBerita')">
            <i class="fa-solid fa-plus"></i> Tulis Berita Baru
          </button>
        </div>

        <div class="card-desa" style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
            <thead>
              <tr style="background: var(--color-bg-muted); border-bottom: 2px solid var(--color-border);">
                <th style="padding: 0.75rem 1rem;">Tanggal</th>
                <th style="padding: 0.75rem 1rem;">Judul Warta</th>
                <th style="padding: 0.75rem 1rem;">Kategori</th>
                <th style="padding: 0.75rem 1rem;">Penulis</th>
                <th style="padding: 0.75rem 1rem; text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($desa_db['berita'] as $row): ?>
                <tr style="border-bottom: 1px solid var(--color-border);">
                  <td style="padding: 0.75rem 1rem; font-size: 0.8rem; color: var(--color-text-muted);">
                    <?= htmlspecialchars($row['tanggal']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; font-weight: 700; color: var(--color-heading); max-width: 320px;">
                    <?= htmlspecialchars($row['judul']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem;">
                    <span class="badge badge-primary"><?= htmlspecialchars($row['kategori']) ?></span>
                  </td>
                  <td style="padding: 0.75rem 1rem; font-size: 0.825rem; color: var(--color-text-muted);">
                    <?= htmlspecialchars($row['penulis']) ?>
                  </td>
                  <td style="padding: 0.75rem 1rem; text-align: right;">
                    <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" onclick='editBerita(<?= json_encode($row) ?>)'>
                      <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <form action="siteman.php?tab=berita" method="POST" style="display: inline;" onsubmit="return confirm('Hapus berita ini?');">
                      <input type="hidden" name="action" value="delete_berita">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #DC2626 !important; border-color: #FCA5A5;">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Modal Tambah Berita -->
        <div class="modal" id="modalAddBerita">
          <div class="modal-content" style="max-width: 750px;">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-plus"></i> Tulis Berita Desa Baru</h3>
            <form action="siteman.php?tab=berita" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="add_berita">
              <div class="form-group">
                <label>Judul Warta Berita *</label>
                <input type="text" name="judul" class="form-control" required placeholder="Contoh: Penyaluran Bantuan Pertanian Desa Bumirejo">
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Kategori Berita *</label>
                  <select name="kategori" class="form-control" required>
                    <option value="Pemerintahan">Pemerintahan</option>
                    <option value="Pertanian">Pertanian</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Pemberdayaan">Pemberdayaan</option>
                    <option value="Sosial">Sosial & Keagamaan</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Penulis / Seksi</label>
                  <input type="text" name="penulis" class="form-control" value="Sekdes Bumirejo">
                </div>
              </div>
              <div class="form-group">
                <label>Upload Foto Berita (Opsional, JPG/PNG maks 3MB)</label>
                <input type="file" name="foto_file" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Atau URL Foto Berita (16:9)</label>
                <input type="text" name="foto" class="form-control" value="https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=1200&q=80">
              </div>
              <div class="form-group">
                <label>Ringkasan Pendek (Muncul di Beranda) *</label>
                <textarea name="ringkasan" rows="2" class="form-control" required placeholder="Ringkasan 2 kalimat tentang isi berita..."></textarea>
              </div>
              <div class="form-group">
                <label>Isi Berita Lengkap *</label>
                <textarea name="isi" rows="6" class="form-control" required placeholder="Tulis rincian narasi berita lengkap di sini..."></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddBerita')">Batal</button>
                <button type="submit" class="btn btn-primary">Publikasikan Berita</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Edit Berita -->
        <div class="modal" id="modalEditBerita">
          <div class="modal-content" style="max-width: 750px;">
            <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-pen"></i> Edit Berita Desa</h3>
            <form action="siteman.php?tab=berita" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="edit_berita">
              <input type="hidden" name="id" id="edit_berita_id">
              <div class="form-group">
                <label>Judul Warta Berita *</label>
                <input type="text" name="judul" id="edit_berita_judul" class="form-control" required>
              </div>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                  <label>Kategori Berita *</label>
                  <select name="kategori" id="edit_berita_kategori" class="form-control" required>
                    <option value="Pemerintahan">Pemerintahan</option>
                    <option value="Pertanian">Pertanian</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Pemberdayaan">Pemberdayaan</option>
                    <option value="Sosial">Sosial & Keagamaan</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Penulis</label>
                  <input type="text" name="penulis" id="edit_berita_penulis" class="form-control">
                </div>
              </div>
              <div class="form-group">
                <label>Upload Foto Berita Baru (Opsional)</label>
                <input type="file" name="foto_file" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Atau URL / Path Foto Berita</label>
                <input type="text" name="foto" id="edit_berita_foto" class="form-control">
              </div>
              <div class="form-group">
                <label>Ringkasan Pendek</label>
                <textarea name="ringkasan" id="edit_berita_ringkasan" rows="2" class="form-control" required></textarea>
              </div>
              <div class="form-group">
                <label>Isi Berita Lengkap</label>
                <textarea name="isi" id="edit_berita_isi" rows="6" class="form-control" required></textarea>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditBerita')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

      <?php endif; ?>

      <!-- ===================================================================
           TAB: DATA PENDUDUK DESA (PAGINATED & EXCEL IMPORT)
           =================================================================== -->
      <?php if ($active_tab === 'penduduk'):
        $penduduk_json_path = __DIR__ . '/data/penduduk.json';
        $all_penduduk = file_exists($penduduk_json_path) ? (json_decode(file_get_contents($penduduk_json_path), true) ?: []) : [];
        $q_penduduk = trim($_GET['q'] ?? '');
        $filter_dusun = trim($_GET['dusun'] ?? '');

        $dusun_list = [];
        $kk_set = [];
        foreach ($all_penduduk as $p) {
            if (!empty($p['dusun'])) {
                $dusun_list[$p['dusun']] = true;
            }
            if (!empty($p['no_kk'])) {
                $kk_set[$p['no_kk']] = true;
            }
        }
        $dusun_options = array_keys($dusun_list);
        sort($dusun_options);

        $filtered_penduduk = array_values(array_filter($all_penduduk, function($p) use ($q_penduduk, $filter_dusun) {
            if ($filter_dusun !== '' && strcasecmp($p['dusun'] ?? '', $filter_dusun) !== 0) {
                return false;
            }
            if ($q_penduduk !== '') {
                $hay = ($p['nama'] ?? '') . ' ' . ($p['nik'] ?? '') . ' ' . ($p['no_kk'] ?? '') . ' ' . ($p['alamat'] ?? '');
                if (stripos($hay, $q_penduduk) === false) {
                    return false;
                }
            }
            return true;
        }));

        $per_page = 15;
        $total_filtered = count($filtered_penduduk);
        $total_pages = max(1, (int)ceil($total_filtered / $per_page));
        $page = max(1, min($total_pages, (int)($_GET['p'] ?? 1)));
        $offset = ($page - 1) * $per_page;
        $page_rows = array_slice($filtered_penduduk, $offset, $per_page);
      ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
          <div>
            <h2 style="font-size: 1.4rem; color: var(--color-heading); margin: 0 0 0.25rem 0;">
              Database Kependudukan Desa Bumirejo
            </h2>
            <p style="font-size: 0.875rem; color: var(--color-text-muted); margin: 0;">
              Total: <strong><?= number_format(count($all_penduduk), 0, ',', '.') ?></strong> Jiwa |
              <strong><?= number_format(count($kk_set), 0, ',', '.') ?></strong> Kepala Keluarga (KK) |
              Menampilkan: <strong><?= number_format($total_filtered, 0, ',', '.') ?></strong> Data
            </p>
          </div>
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="statistik-penduduk.php" target="_blank" class="btn btn-outline" style="font-size: 0.825rem;">
              <i class="fa-solid fa-chart-column"></i> Statistik Publik
            </a>
            <button type="button" class="btn btn-primary" onclick="openModal('modalImportPenduduk')">
              <i class="fa-solid fa-file-excel"></i> Import Excel / CSV OpenSID
            </button>
          </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="card-desa" style="margin-bottom: 1.25rem;">
          <div class="card-body-desa" style="padding: 1rem;">
            <form action="siteman.php" method="GET" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
              <input type="hidden" name="tab" value="penduduk">
              <div style="flex: 1; min-width: 220px;">
                <input type="text" name="q" class="form-control" style="margin-top: 0;" value="<?= htmlspecialchars($q_penduduk) ?>" placeholder="Cari Nama Warga, NIK (16 digit), No. KK, atau Alamat...">
              </div>
              <div style="min-width: 190px;">
                <select name="dusun" class="form-control" style="margin-top: 0;">
                  <option value="">-- Semua Dusun --</option>
                  <?php foreach ($dusun_options as $dopt): ?>
                    <option value="<?= htmlspecialchars($dopt) ?>" <?= $filter_dusun === $dopt ? 'selected' : '' ?>>
                      Dusun <?= htmlspecialchars($dopt) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i> Cari Data
              </button>
              <?php if ($q_penduduk !== '' || $filter_dusun !== ''): ?>
                <a href="siteman.php?tab=penduduk" class="btn btn-outline">Reset</a>
              <?php endif; ?>
            </form>
          </div>
        </div>

        <!-- Tabel Data Penduduk -->
        <div class="card-desa" style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.825rem; text-align: left;">
            <thead>
              <tr style="background: var(--color-bg-muted); border-bottom: 2px solid var(--color-border); color: var(--color-heading);">
                <th style="padding: 0.7rem 0.75rem;">No</th>
                <th style="padding: 0.7rem 0.75rem;">NIK & No. KK</th>
                <th style="padding: 0.7rem 0.75rem;">Nama Lengkap</th>
                <th style="padding: 0.7rem 0.75rem;">L/P & Umur</th>
                <th style="padding: 0.7rem 0.75rem;">Dusun / RT-RW</th>
                <th style="padding: 0.7rem 0.75rem;">Pekerjaan & Status</th>
                <th style="padding: 0.7rem 0.75rem; text-align: right;">Aksi Surat</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($page_rows)): ?>
                <tr>
                  <td colspan="7" style="padding: 2rem; text-align: center; color: var(--color-text-muted);">
                    Tidak ditemukan data penduduk yang sesuai kriteria pencarian.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($page_rows as $idx => $w): ?>
                  <tr style="border-bottom: 1px solid var(--color-border);">
                    <td style="padding: 0.65rem 0.75rem; color: var(--color-text-muted);"><?= $offset + $idx + 1 ?></td>
                    <td style="padding: 0.65rem 0.75rem;">
                      <div style="font-weight: 700; color: var(--color-heading); font-family: monospace;"><?= htmlspecialchars($w['nik']) ?></div>
                      <div style="font-size: 0.75rem; color: var(--color-text-muted); font-family: monospace;">KK: <?= htmlspecialchars($w['no_kk']) ?></div>
                    </td>
                    <td style="padding: 0.65rem 0.75rem;">
                      <div style="font-weight: 700; color: var(--color-heading);"><?= htmlspecialchars($w['nama']) ?></div>
                      <div style="font-size: 0.75rem; color: var(--color-text-muted);">
                        <?= htmlspecialchars($w['tempat_lahir']) ?>, <?= htmlspecialchars($w['tanggal_lahir']) ?>
                      </div>
                    </td>
                    <td style="padding: 0.65rem 0.75rem;">
                      <span class="badge <?= stripos($w['jk'], 'LAKI') !== false ? 'badge-primary' : 'badge-accent' ?>" style="font-size: 0.7rem;">
                        <?= stripos($w['jk'], 'LAKI') !== false ? 'L' : 'P' ?>
                      </span>
                      <span style="margin-left: 0.25rem;"><?= htmlspecialchars($w['umur']) ?> th</span>
                    </td>
                    <td style="padding: 0.65rem 0.75rem;">
                      <div style="font-weight: 600;"><?= htmlspecialchars($w['dusun']) ?></div>
                      <div style="font-size: 0.75rem; color: var(--color-text-muted);">
                        RT <?= htmlspecialchars($w['rt']) ?> / RW <?= htmlspecialchars($w['rw']) ?>
                      </div>
                    </td>
                    <td style="padding: 0.65rem 0.75rem;">
                      <div><?= htmlspecialchars($w['pekerjaan']) ?></div>
                      <div style="font-size: 0.75rem; color: var(--color-text-muted);">
                        <?= htmlspecialchars($w['hubungan']) ?> • <?= htmlspecialchars($w['kawin']) ?>
                      </div>
                    </td>
                    <td style="padding: 0.65rem 0.75rem; text-align: right; white-space: nowrap;">
                      <a href="cetak-surat.php?autofill_nik=<?= urlencode($w['nik']) ?>" target="_blank" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.75rem;">
                        <i class="fa-solid fa-print"></i> Buat Surat
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
          <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; flex-wrap: wrap; gap: 0.75rem;">
            <div style="font-size: 0.825rem; color: var(--color-text-muted);">
              Halaman <strong><?= $page ?></strong> dari <strong><?= $total_pages ?></strong>
            </div>
            <div style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
              <?php
              $base_qs = 'siteman.php?tab=penduduk&q=' . urlencode($q_penduduk) . '&dusun=' . urlencode($filter_dusun);
              if ($page > 1): ?>
                <a href="<?= $base_qs ?>&p=1" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;">&laquo;</a>
                <a href="<?= $base_qs ?>&p=<?= $page - 1 ?>" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;">Prev</a>
              <?php endif; ?>
              <?php
              $start_p = max(1, $page - 2);
              $end_p = min($total_pages, $page + 2);
              for ($i = $start_p; $i <= $end_p; $i++): ?>
                <a href="<?= $base_qs ?>&p=<?= $i ?>" class="btn <?= $i === $page ? 'btn-primary' : 'btn-outline' ?>" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;"><?= $i ?></a>
              <?php endfor; ?>
              <?php if ($page < $total_pages): ?>
                <a href="<?= $base_qs ?>&p=<?= $page + 1 ?>" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;">Next</a>
                <a href="<?= $base_qs ?>&p=<?= $total_pages ?>" class="btn btn-outline" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;">&raquo;</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Modal Import Penduduk -->
        <div id="modalImportPenduduk" class="modal">
          <div class="modal-content">
            <h3 style="margin-top: 0;">Import Data Penduduk (.xls OpenSID / .xlsx / .csv)</h3>
            <p style="font-size: 0.85rem; color: var(--color-text-muted);">
              Unggah file ekspor penduduk dari OpenSID (<code>Penduduk_*.xls</code>), file Excel <code>.xlsx</code>, atau <code>.csv</code> dengan 20 kolom standar OpenSID (No, No. KK, Nama, NIK, Alamat, Dusun, RW, RT, JK, Tempat/Tgl Lahir, Umur, Agama, Pendidikan, Pekerjaan, Kawin, Hubungan, Ayah, Ibu, Status).
            </p>
            <form action="siteman.php?tab=penduduk" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="action" value="import_penduduk">
              <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600;">Pilih File Penduduk</label>
                <input type="file" name="penduduk_file" class="form-control" accept=".xls,.xlsx,.csv" required>
              </div>
              <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.25rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalImportPenduduk')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i> Proses & Simpan</button>
              </div>
            </form>
          </div>
        </div>
      <?php endif; ?>

      <!-- ===================================================================
           TAB: PENGADUAN & ASPIRASI WARGA
           =================================================================== -->
      <?php if ($active_tab === 'pengaduan'): 
        $list_aduan = $desa_db['pengaduan'] ?? [];
      ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
          <div>
            <h2 style="font-size: 1.4rem; color: var(--color-heading); margin: 0 0 0.25rem 0;">
              Pengelolaan Aspirasi & Pengaduan Warga
            </h2>
            <p style="font-size: 0.875rem; color: var(--color-text-muted); margin: 0;">
              Daftar seluruh aduan dan aspirasi warga Desa Bumirejo yang masuk melalui portal kontak publik.
            </p>
          </div>
          <div style="font-size: 0.85rem; color: var(--color-text-muted);">
            Total: <strong><?= count($list_aduan) ?></strong> Laporan | 
            Menunggu: <strong style="color: #D97706;"><?= count(array_filter($list_aduan, fn($x) => ($x['status'] ?? '') === 'Menunggu')) ?></strong> | 
            Diproses: <strong style="color: #0284C7;"><?= count(array_filter($list_aduan, fn($x) => ($x['status'] ?? '') === 'Diproses')) ?></strong> | 
            Selesai: <strong style="color: #16A34A;"><?= count(array_filter($list_aduan, fn($x) => ($x['status'] ?? '') === 'Selesai')) ?></strong>
          </div>
        </div>

        <div class="card-desa">
          <div class="card-body-desa" style="padding: 0; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
              <thead>
                <tr style="background-color: var(--color-bg-muted); border-bottom: 2px solid var(--color-border); color: var(--color-heading);">
                  <th style="padding: 0.85rem 1rem; width: 60px;">Tiket</th>
                  <th style="padding: 0.85rem 1rem;">Pelapor & Kontak</th>
                  <th style="padding: 0.85rem 1rem;">Dusun / Kategori</th>
                  <th style="padding: 0.85rem 1rem; min-width: 250px;">Rincian Pengaduan</th>
                  <th style="padding: 0.85rem 1rem;">Status & Tanggapan</th>
                  <th style="padding: 0.85rem 1rem; text-align: center; width: 140px;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($list_aduan)): ?>
                  <tr>
                    <td colspan="6" style="padding: 2.5rem; text-align: center; color: var(--color-text-muted);">
                      <i class="fa-solid fa-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; opacity: 0.4;"></i>
                      Belum ada aspirasi atau pengaduan warga yang masuk.
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($list_aduan as $ad): 
                    $st = $ad['status'] ?? 'Menunggu';
                    $badge_class = 'badge-amber';
                    if ($st === 'Selesai') $badge_class = 'badge-accent';
                    if ($st === 'Diproses') $badge_class = 'badge-primary';
                    $clean_wa = preg_replace('/[^0-9]/', '', $ad['telepon'] ?? '');
                    if (substr($clean_wa, 0, 1) === '0') {
                      $clean_wa = '62' . substr($clean_wa, 1);
                    }
                  ?>
                    <tr style="border-bottom: 1px solid var(--color-border); vertical-align: top;">
                      <td style="padding: 1rem; font-weight: 700; color: var(--color-primary); font-size: 0.8rem;">
                        #ADU-<?= str_pad((string)$ad['id'], 4, '0', STR_PAD_LEFT) ?>
                      </td>
                      <td style="padding: 1rem;">
                        <strong style="color: var(--color-heading); display: block;"><?= htmlspecialchars($ad['nama'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <div style="font-size: 0.775rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                          <a href="https://wa.me/<?= $clean_wa ?>" target="_blank" style="color: #16A34A; text-decoration: none; font-weight: 600;">
                            <i class="fa-brands fa-whatsapp"></i> <?= htmlspecialchars($ad['telepon'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                          </a>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.15rem;">
                          <?= htmlspecialchars($ad['tanggal'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                      </td>
                      <td style="padding: 1rem;">
                        <span style="font-weight: 600; color: var(--color-heading); display: block;"><?= htmlspecialchars($ad['dusun'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="badge badge-outline" style="font-size: 0.75rem; margin-top: 0.25rem;">
                          <?= htmlspecialchars($ad['kategori'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                        </span>
                      </td>
                      <td style="padding: 1rem; line-height: 1.5; color: var(--color-text-main);">
                        <?= nl2br(htmlspecialchars($ad['isi'], ENT_QUOTES, 'UTF-8')) ?>
                      </td>
                      <td style="padding: 1rem;">
                        <span class="badge <?= $badge_class ?>" style="margin-bottom: 0.4rem;"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if (!empty($ad['tanggapan'])): ?>
                          <div style="font-size: 0.775rem; color: var(--color-text-muted); background: var(--color-bg-body); padding: 0.45rem 0.65rem; border-radius: var(--radius-sm); border-left: 2px solid var(--color-primary); margin-top: 0.25rem; line-height: 1.4;">
                            <strong style="color: var(--color-heading);">Respon:</strong> <?= htmlspecialchars($ad['tanggapan'], ENT_QUOTES, 'UTF-8') ?>
                          </div>
                        <?php else: ?>
                          <div style="font-size: 0.75rem; color: var(--color-text-muted); font-style: italic;">Belum ditanggapi</div>
                        <?php endif; ?>
                      </td>
                      <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.35rem; justify-content: center;">
                          <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" 
                                  onclick='editPengaduan(<?= json_encode($ad, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>)' title="Beri Tanggapan / Update Status">
                            <i class="fa-solid fa-reply"></i> Respon
                          </button>
                          <form action="siteman.php?tab=pengaduan" method="POST" style="display: inline;" onsubmit="return confirm('Hapus data pengaduan ini?');">
                            <input type="hidden" name="action" value="delete_pengaduan">
                            <input type="hidden" name="id" value="<?= $ad['id'] ?>">
                            <button type="submit" class="btn" style="background-color: #FEE2E2; color: #DC2626; padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Hapus Pengaduan">
                              <i class="fa-solid fa-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Modal Respon & Update Pengaduan -->
        <div id="modalEditPengaduan" class="modal">
          <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
              <h3 style="font-size: 1.2rem; color: var(--color-heading); margin: 0;">
                <i class="fa-solid fa-reply"></i> Tindak Lanjut Pengaduan Warga
              </h3>
              <button type="button" onclick="closeModal('modalEditPengaduan')" style="background: none; border: none; font-size: 1.25rem; cursor: pointer; color: var(--color-text-muted);">&times;</button>
            </div>
            <form action="siteman.php?tab=pengaduan" method="POST">
              <input type="hidden" name="action" value="tanggapi_pengaduan">
              <input type="hidden" name="id" id="edit_pengaduan_id">
              
              <div style="background-color: var(--color-bg-body); padding: 0.85rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.85rem; border: 1px solid var(--color-border);">
                <div><strong>Pelapor:</strong> <span id="view_pengaduan_nama">-</span> (<span id="view_pengaduan_dusun">-</span>)</div>
                <div style="margin-top: 0.25rem;"><strong>Isi Laporan:</strong></div>
                <p id="view_pengaduan_isi" style="margin: 0.25rem 0 0 0; color: var(--color-text-main); font-style: italic;"></p>
              </div>

              <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600;">Status Pengaduan *</label>
                <select name="status" id="edit_pengaduan_status" class="form-control" required>
                  <option value="Menunggu">Menunggu</option>
                  <option value="Diproses">Diproses</option>
                  <option value="Selesai">Selesai</option>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600;">Tanggapan / Solusi Resmi Pemerintah Desa</label>
                <textarea name="tanggapan" id="edit_pengaduan_tanggapan" rows="4" class="form-control" placeholder="Tuliskan keterangan tindakan, jawaban, atau tindak lanjut dari Balai Desa..."></textarea>
                <span style="font-size: 0.75rem; color: var(--color-text-muted);">Tanggapan ini akan ditampilkan secara transparan di portal publik Desa Bumirejo.</span>
              </div>

              <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditPengaduan')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Tanggapan</button>
              </div>
            </form>
          </div>
        </div>

      <?php endif; ?>

      <!-- ===================================================================
           TAB: PERMOHONAN LAYANAN SURAT WARGA
           =================================================================== -->
      <?php if ($active_tab === 'surat'): 
        $list_surat = $desa_db['permohonan_surat'] ?? [];
      ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
          <div>
            <h2 style="font-size: 1.4rem; color: var(--color-heading); margin: 0 0 0.25rem 0;">
              Pengelolaan Permohonan Surat Online
            </h2>
            <p style="font-size: 0.875rem; color: var(--color-text-muted); margin: 0;">
              Daftar seluruh permohonan surat administrasi warga Desa Bumirejo yang masuk via website mandiri.
            </p>
          </div>
          <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
            <a href="siteman.php?export_surat=csv" class="btn btn-outline" style="font-size: 0.85rem; padding: 0.5rem 1rem; border-color: #16A34A; color: #166534;">
              <i class="fa-solid fa-file-excel"></i> Export Buku Agenda (CSV)
            </a>
            <a href="cetak-surat.php" target="_blank" class="btn btn-primary" style="font-size: 0.85rem; padding: 0.5rem 1rem;">
              <i class="fa-solid fa-wand-magic-sparkles"></i> Generator Surat Otomatis
            </a>
            <div style="font-size: 0.85rem; color: var(--color-text-muted);">
              Total: <strong><?= count($list_surat) ?></strong> Berkas | 
              Menunggu: <strong style="color: #0284C7;"><?= count(array_filter($list_surat, fn($x) => ($x['status'] ?? '') === 'Menunggu Verifikasi')) ?></strong>
            </div>
          </div>
        </div>

        <!-- Buat Surat Cepat Tanpa Antre CRUD -->
        <div class="card-desa" style="margin-bottom: 1.25rem; border-left: 4px solid var(--color-primary);">
          <div class="card-body-desa" style="padding: 1rem;">
            <form action="cetak-surat.php" method="GET" target="_blank" style="display: flex; gap: 0.65rem; flex-wrap: wrap; align-items: center;">
              <strong style="font-size: 0.875rem; color: var(--color-heading); white-space: nowrap;">
                <i class="fa-solid fa-bolt" style="color: #D97706;"></i> Buat Surat Cepat:
              </strong>
              <select name="jenis" class="form-control" style="margin-top: 0; width: auto; min-width: 240px;">
                <option value="SKTK">Surat Keterangan Tanggungan Keluarga (SKTK)</option>
                <option value="SKU">Surat Keterangan Usaha (SKU)</option>
                <option value="SKD">Surat Keterangan Domisili</option>
                <option value="SKTM">Surat Keterangan Tidak Mampu (SKTM)</option>
                <option value="SKCK">Surat Pengantar SKCK</option>
                <option value="SKPN">Surat Pengantar Nikah (N1-N4)</option>
                <option value="SKL">Surat Keterangan Kelahiran</option>
                <option value="SKM">Surat Keterangan Kematian</option>
                <option value="SKBN">Surat Keterangan Belum Menikah</option>
                <option value="SKP">Surat Keterangan Pindah</option>
                <option value="SKPH">Surat Keterangan Penghasilan</option>
                <option value="SKAW">Surat Keterangan Ahli Waris</option>
                <option value="SKU_UMUM">Surat Keterangan Umum / Lainnya</option>
              </select>
              <input type="text" name="autofill_nik" class="form-control" style="margin-top: 0; flex: 1; min-width: 210px;" placeholder="Ketik NIK / Nama Warga (opsional, otomatis isi)...">
              <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                <i class="fa-solid fa-print"></i> Langsung Buka &amp; Cetak
              </button>
            </form>
          </div>
        </div>

        <div class="card-desa">
          <div class="card-body-desa" style="padding: 0; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
              <thead>
                <tr style="background-color: var(--color-bg-muted); border-bottom: 2px solid var(--color-border); color: var(--color-heading);">
                  <th style="padding: 0.85rem 1rem; width: 130px;">No. Tiket</th>
                  <th style="padding: 0.85rem 1rem;">Pemohon & NIK</th>
                  <th style="padding: 0.85rem 1rem;">Kontak & Dusun</th>
                  <th style="padding: 0.85rem 1rem; min-width: 220px;">Jenis Surat & Keperluan</th>
                  <th style="padding: 0.85rem 1rem;">Status & Catatan</th>
                  <th style="padding: 0.85rem 1rem; text-align: center; width: 140px;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($list_surat)): ?>
                  <tr>
                    <td colspan="6" style="padding: 2.5rem; text-align: center; color: var(--color-text-muted);">
                      <i class="fa-solid fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; opacity: 0.4;"></i>
                      Belum ada permohonan surat warga yang masuk.
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($list_surat as $srt): 
                    $st = $srt['status'] ?? 'Menunggu Verifikasi';
                    $badge_class = 'badge-amber';
                    if ($st === 'Selesai' || $st === 'Siap Diambil') $badge_class = 'badge-accent';
                    if ($st === 'Diproses') $badge_class = 'badge-primary';
                    if ($st === 'Ditolak') $badge_class = 'badge-danger';
                    
                    $clean_wa = preg_replace('/[^0-9]/', '', $srt['no_wa'] ?? '');
                    if (substr($clean_wa, 0, 1) === '0') {
                      $clean_wa = '62' . substr($clean_wa, 1);
                    }
                  ?>
                    <tr style="border-bottom: 1px solid var(--color-border); vertical-align: top;">
                      <td style="padding: 1rem; font-weight: 700; color: var(--color-primary); font-size: 0.825rem;">
                        <?= htmlspecialchars($srt['tiket'] ?? ('#SRT-' . $srt['id']), ENT_QUOTES, 'UTF-8') ?>
                        <div style="font-size: 0.725rem; color: var(--color-text-muted); font-weight: normal; margin-top: 0.2rem;">
                          <?= htmlspecialchars($srt['tanggal'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                      </td>
                      <td style="padding: 1rem;">
                        <strong style="color: var(--color-heading); display: block; font-size: 0.925rem;"><?= htmlspecialchars($srt['nama'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <div style="font-size: 0.775rem; color: var(--color-text-muted); margin-top: 0.15rem;">
                          NIK: <strong><?= htmlspecialchars($srt['nik'] ?? '-', ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                      </td>
                      <td style="padding: 1rem;">
                        <span style="font-weight: 600; color: var(--color-heading); display: block;"><?= htmlspecialchars($srt['dusun'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                        <div style="font-size: 0.775rem; margin-top: 0.25rem;">
                          <a href="https://wa.me/<?= $clean_wa ?>?text=Halo%20<?= urlencode($srt['nama']) ?>,%20kami%20dari%20Pelayanan%20Desa%20Bumirejo%20mengkonfirmasi%20pengajuan%20surat%20<?= urlencode($srt['tiket'] ?? '') ?>..." target="_blank" style="color: #16A34A; text-decoration: none; font-weight: 600;">
                            <i class="fa-brands fa-whatsapp"></i> <?= htmlspecialchars($srt['no_wa'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                          </a>
                        </div>
                      </td>
                      <td style="padding: 1rem;">
                        <span class="badge badge-primary" style="font-size: 0.775rem; margin-bottom: 0.35rem;">
                          <?= htmlspecialchars($srt['nama_surat'] ?? $srt['jenis_surat'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <div style="font-size: 0.8rem; color: var(--color-text-main); line-height: 1.4; margin-top: 0.25rem;">
                          <?= htmlspecialchars($srt['keperluan'] ?: 'Tidak ada keterangan rincian', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                      </td>
                      <td style="padding: 1rem;">
                        <span class="badge <?= $badge_class ?>" style="margin-bottom: 0.4rem;"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if (!empty($srt['catatan'])): ?>
                          <div style="font-size: 0.775rem; color: var(--color-text-muted); background: var(--color-bg-body); padding: 0.45rem 0.65rem; border-radius: var(--radius-sm); border-left: 2px solid var(--color-primary); margin-top: 0.25rem; line-height: 1.4;">
                            <strong style="color: var(--color-heading);">Catatan:</strong> <?= htmlspecialchars($srt['catatan'], ENT_QUOTES, 'UTF-8') ?>
                          </div>
                        <?php else: ?>
                          <div style="font-size: 0.75rem; color: var(--color-text-muted); font-style: italic;">Belum ada catatan</div>
                        <?php endif; ?>
                      </td>
                      <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.35rem; justify-content: center; flex-wrap: wrap;">
                          <a href="cetak-surat.php?id=<?= $srt['id'] ?>" target="_blank" class="btn" style="background-color: #2563EB; color: #FFFFFF; padding: 0.35rem 0.6rem; font-size: 0.75rem; text-decoration: none;" title="Cetak Surat Berdasarkan Template Resmi">
                            <i class="fa-solid fa-print"></i> Cetak
                          </a>
                          <button type="button" class="btn btn-outline" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" 
                                  onclick='editPermohonanSurat(<?= json_encode($srt, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>)' title="Verifikasi / Update Status Berkas">
                            <i class="fa-solid fa-pen"></i> Proses
                          </button>
                          <form action="siteman.php?tab=surat" method="POST" style="display: inline;" onsubmit="return confirm('Hapus permohonan surat ini?');">
                            <input type="hidden" name="action" value="delete_surat">
                            <input type="hidden" name="id" value="<?= $srt['id'] ?>">
                            <button type="submit" class="btn" style="background-color: #FEE2E2; color: #DC2626; padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Hapus Berkas">
                              <i class="fa-solid fa-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Modal Update & Catatan Permohonan Surat -->
        <div id="modalEditSurat" class="modal">
          <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
              <h3 style="font-size: 1.2rem; color: var(--color-heading); margin: 0;">
                <i class="fa-solid fa-file-circle-check"></i> Proses & Verifikasi Surat Warga
              </h3>
              <button type="button" onclick="closeModal('modalEditSurat')" style="background: none; border: none; font-size: 1.25rem; cursor: pointer; color: var(--color-text-muted);">&times;</button>
            </div>
            <form action="siteman.php?tab=surat" method="POST">
              <input type="hidden" name="action" value="tanggapi_surat">
              <input type="hidden" name="id" id="edit_surat_id">
              
              <div style="background-color: var(--color-bg-body); padding: 0.85rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.85rem; border: 1px solid var(--color-border);">
                <div><strong>No. Tiket:</strong> <span id="view_surat_tiket" style="font-weight: 700; color: var(--color-primary);">-</span></div>
                <div style="margin-top: 0.25rem;"><strong>Pemohon:</strong> <span id="view_surat_nama">-</span> (NIK: <span id="view_surat_nik">-</span>)</div>
                <div style="margin-top: 0.25rem;"><strong>Jenis Dokumen:</strong> <span id="view_surat_jenis" style="font-weight: 600;">-</span></div>
                <div style="margin-top: 0.25rem;"><strong>Keperluan:</strong> <span id="view_surat_keperluan" style="font-style: italic;">-</span></div>
              </div>

              <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600;">Nomor Surat Resmi (Format: B / 140 / No. Urut / 12 / 2026)</label>
                <input type="text" name="nomor_surat" id="edit_surat_nomor" class="form-control" placeholder="Contoh: B / 140 / 636 / 12 / 2026">
                <span style="font-size: 0.75rem; color: var(--color-text-muted);">Sesuai format baku penomoran surat dinas Desa Bumirejo.</span>
              </div>

              <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600;">Status Pelayanan *</label>
                <select name="status" id="edit_surat_status" class="form-control" required>
                  <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                  <option value="Diproses">Diproses (Pengetikan / Paraf Sekdes)</option>
                  <option value="Siap Diambil">Siap Diambil di Balai Desa</option>
                  <option value="Selesai">Selesai</option>
                  <option value="Ditolak">Ditolak / Berkas Kurang Lengkap</option>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600;">Catatan / Informasi Pengambilan untuk Warga</label>
                <textarea name="catatan" id="edit_surat_catatan" rows="3" class="form-control" placeholder="Contoh: Berkas sudah dicetak dan ditandatangani Kades. Silakan ambil di loket pelayanan Balai Desa jam 08.00-14.00 WIB membawa fotokopi KK."></textarea>
                <span style="font-size: 0.75rem; color: var(--color-text-muted);">Catatan ini dapat dibaca oleh pemohon surat di website.</span>
              </div>

              <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; flex-wrap: wrap; gap: 0.5rem;">
                <a href="#" id="btn_modal_cetak" target="_blank" class="btn" style="background-color: #2563EB; color: #FFFFFF; font-size: 0.85rem;">
                  <i class="fa-solid fa-print"></i> Buka Template & Cetak Surat
                </a>
                <div style="display: flex; gap: 0.5rem;">
                  <button type="button" class="btn btn-outline" onclick="closeModal('modalEditSurat')">Batal</button>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
              </div>
            </form>
          </div>
        </div>

      <?php endif; ?>

      <!-- ===================================================================
           TAB: PENGATURAN IDENTITAS DESA & BACKUP DATABASE
           =================================================================== -->
      <?php if ($active_tab === 'pengaturan'): 
        $cfg = get_desa_config();
      ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; align-items: start;">
          <!-- Form Pengaturan Terpusat -->
          <div class="card-desa">
            <div class="card-header-desa">
              <h3 class="card-title-desa">
                <i class="fa-solid fa-sliders"></i> Pengaturan Identitas & Kontak Siaga Desa
              </h3>
            </div>
            <div class="card-body-desa">
              <p style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
                Perubahan di sini otomatis berlaku di Header, Footer, Tombol WA Siaga Desa, Halaman Kontak, dan Cetak Surat/Laporan.
              </p>
              <form action="siteman.php?tab=pengaturan" method="POST">
                <input type="hidden" name="action" value="save_pengaturan">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Nama Desa</label>
                    <input type="text" name="nama_desa" class="form-control" value="<?= htmlspecialchars($cfg['nama_desa']) ?>" required>
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Kecamatan</label>
                    <input type="text" name="nama_kecamatan" class="form-control" value="<?= htmlspecialchars($cfg['nama_kecamatan']) ?>" required>
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Kabupaten</label>
                    <input type="text" name="nama_kabupaten" class="form-control" value="<?= htmlspecialchars($cfg['nama_kabupaten']) ?>" required>
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Provinsi</label>
                    <input type="text" name="nama_propinsi" class="form-control" value="<?= htmlspecialchars($cfg['nama_propinsi']) ?>" required>
                  </div>
                </div>

                <div class="form-group">
                  <label style="font-size: 0.825rem; font-weight: 600;">Alamat Kantor Balai Desa</label>
                  <input type="text" name="alamat_kantor" class="form-control" value="<?= htmlspecialchars($cfg['alamat_kantor']) ?>" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">No. WhatsApp Siaga Desa (628xxx)</label>
                    <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($cfg['whatsapp']) ?>" required placeholder="628116012012">
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Telepon Kantor</label>
                    <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($cfg['telepon']) ?>">
                  </div>
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 0.75rem;">
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Email Resmi Desa</label>
                    <input type="email" name="email_desa" class="form-control" value="<?= htmlspecialchars($cfg['email_desa']) ?>">
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Kode Pos</label>
                    <input type="text" name="kode_pos" class="form-control" value="<?= htmlspecialchars($cfg['kode_pos']) ?>">
                  </div>
                </div>

                <hr style="border: none; border-top: 1px solid var(--color-border); margin: 1rem 0;">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Nama Kepala Desa</label>
                    <input type="text" name="kades_nama" class="form-control" value="<?= htmlspecialchars($cfg['kades_nama']) ?>" required>
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">NIP / NIAP Kepala Desa</label>
                    <input type="text" name="kades_nip" class="form-control" value="<?= htmlspecialchars($cfg['kades_nip']) ?>">
                  </div>
                </div>

                <div class="form-group">
                  <label style="font-size: 0.825rem; font-weight: 600;">Nama Sekretaris Desa</label>
                  <input type="text" name="sekdes_nama" class="form-control" value="<?= htmlspecialchars($cfg['sekdes_nama']) ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                  <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Jam Layanan Senin - Kamis</label>
                    <input type="text" name="jam_senin_kamis" class="form-control" value="<?= htmlspecialchars($cfg['jam_senin_kamis']) ?>">
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Jam Layanan Jumat</label>
                    <input type="text" name="jam_jumat" class="form-control" value="<?= htmlspecialchars($cfg['jam_jumat']) ?>">
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Istirahat Jumat</label>
                    <input type="text" name="jam_istirahat" class="form-control" value="<?= htmlspecialchars($cfg['jam_istirahat']) ?>">
                  </div>
                  <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Sabtu - Minggu</label>
                    <input type="text" name="jam_sabtu_minggu" class="form-control" value="<?= htmlspecialchars($cfg['jam_sabtu_minggu']) ?>">
                  </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                  <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan Desa
                </button>
              </form>
            </div>
          </div>

          <!-- Backup & Restore Database JSON -->
          <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card-desa">
              <div class="card-header-desa">
                <h3 class="card-title-desa">
                  <i class="fa-solid fa-download"></i> Backup Database Desa (.JSON)
                </h3>
              </div>
              <div class="card-body-desa">
                <p style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.6; margin-bottom: 1rem;">
                  Unduh seluruh data portal (permohonan surat, pengaduan warga, berita, UMKM, aparatur, dusun, dan pengaturan) dalam satu file cadangan <code>.json</code>. Disarankan dilakukan rutin sebelum update hosting.
                </p>
                <a href="siteman.php?backup_db=json" class="btn btn-primary" style="width: 100%; text-align: center; justify-content: center;">
                  <i class="fa-solid fa-cloud-arrow-down"></i> Download Backup Database Sekarang
                </a>
              </div>
            </div>

            <div class="card-desa">
              <div class="card-header-desa">
                <h3 class="card-title-desa">
                  <i class="fa-solid fa-upload"></i> Pulihkan (Restore) Database
                </h3>
              </div>
              <div class="card-body-desa">
                <p style="font-size: 0.85rem; color: #B45309; background: #FEF3C7; padding: 0.75rem; border-radius: var(--radius-sm); border-left: 3px solid #D97706; margin-bottom: 1rem;">
                  <strong>Perhatian:</strong> Proses restore akan menimpa seluruh data saat ini dengan isi file backup yang Anda unggah.
                </p>
                <form action="siteman.php?tab=pengaturan" method="POST" enctype="multipart/form-data" onsubmit="return confirm('Yakin ingin memulihkan database dari file backup ini? Data saat ini akan ditimpa.');">
                  <input type="hidden" name="action" value="restore_db">
                  <div class="form-group">
                    <label style="font-size: 0.825rem; font-weight: 600;">Pilih File Backup (.json) *</label>
                    <input type="file" name="backup_file" accept=".json,application/json" class="form-control" required>
                  </div>
                  <button type="submit" class="btn btn-outline" style="width: 100%; border-color: #D97706; color: #B45309;">
                    <i class="fa-solid fa-rotate-left"></i> Restore Database dari File
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </main>

  <!-- Script Modal & Data Binder -->
  <script>
    function openModal(id) {
      document.getElementById(id).classList.add('active');
    }
    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    function editAparatur(data) {
      document.getElementById('edit_aparatur_id').value = data.id;
      document.getElementById('edit_aparatur_nama').value = data.nama || '';
      document.getElementById('edit_aparatur_jabatan').value = data.jabatan || '';
      document.getElementById('edit_aparatur_nip').value = data.nip_niap || '';
      document.getElementById('edit_aparatur_periode').value = data.periode || '';
      document.getElementById('edit_aparatur_foto').value = data.foto || '';
      document.getElementById('edit_aparatur_tupoksi').value = data.tupoksi || '';
      openModal('modalEditAparatur');
    }

    function editLembaga(data) {
      document.getElementById('edit_lembaga_id').value = data.id;
      document.getElementById('edit_lembaga_nama').value = data.nama || '';
      document.getElementById('edit_lembaga_singkatan').value = data.singkatan || '';
      document.getElementById('edit_lembaga_ketua').value = data.ketua || '';
      document.getElementById('edit_lembaga_anggota').value = data.anggota_count || 0;
      document.getElementById('edit_lembaga_deskripsi').value = data.deskripsi || '';
      document.getElementById('edit_lembaga_tupoksi').value = data.tupoksi || '';
      openModal('modalEditLembaga');
    }

    function editDusun(data) {
      document.getElementById('edit_dusun_id').value = data.id;
      document.getElementById('edit_dusun_nama').value = data.nama || '';
      document.getElementById('edit_dusun_kadus').value = data.kadus || '';
      document.getElementById('edit_dusun_rw').value = data.rw || 0;
      document.getElementById('edit_dusun_rt').value = data.rt || 0;
      document.getElementById('edit_dusun_kk').value = data.kk || 0;
      document.getElementById('edit_dusun_jiwa').value = data.jiwa || 0;
      document.getElementById('edit_dusun_potensi').value = data.potensi || '';
      openModal('modalEditDusun');
    }

    function editUmkm(data) {
      document.getElementById('edit_umkm_id').value = data.id;
      document.getElementById('edit_umkm_nama').value = data.nama || '';
      document.getElementById('edit_umkm_pengusaha').value = data.pengusaha || '';
      document.getElementById('edit_umkm_dusun').value = data.dusun || '';
      document.getElementById('edit_umkm_harga').value = data.harga || '';
      document.getElementById('edit_umkm_wa').value = data.wa || '';
      document.getElementById('edit_umkm_foto').value = data.foto || '';
      document.getElementById('edit_umkm_deskripsi').value = data.deskripsi || '';
      openModal('modalEditUmkm');
    }

    function editBerita(data) {
      document.getElementById('edit_berita_id').value = data.id;
      document.getElementById('edit_berita_judul').value = data.judul || '';
      document.getElementById('edit_berita_kategori').value = data.kategori || 'Pemerintahan';
      document.getElementById('edit_berita_penulis').value = data.penulis || '';
      document.getElementById('edit_berita_foto').value = data.foto || '';
      document.getElementById('edit_berita_ringkasan').value = data.ringkasan || '';
      // hilangkan tag html p jika ada
      let temp = document.createElement('div');
      temp.innerHTML = data.isi || '';
      document.getElementById('edit_berita_isi').value = temp.textContent || temp.innerText || '';
      openModal('modalEditBerita');
    }

    function editPengaduan(data) {
      document.getElementById('edit_pengaduan_id').value = data.id;
      document.getElementById('view_pengaduan_nama').textContent = data.nama || '-';
      document.getElementById('view_pengaduan_dusun').textContent = data.dusun || '-';
      document.getElementById('view_pengaduan_isi').textContent = data.isi || '-';
      document.getElementById('edit_pengaduan_status').value = data.status || 'Menunggu';
      document.getElementById('edit_pengaduan_tanggapan').value = data.tanggapan || '';
      openModal('modalEditPengaduan');
    }

    function editPermohonanSurat(data) {
      document.getElementById('edit_surat_id').value = data.id;
      document.getElementById('view_surat_tiket').textContent = data.tiket || ('#SRT-' + data.id);
      document.getElementById('view_surat_nama').textContent = data.nama || '-';
      document.getElementById('view_surat_nik').textContent = data.nik || '-';
      document.getElementById('view_surat_jenis').textContent = data.nama_surat || data.jenis_surat || '-';
      document.getElementById('view_surat_keperluan').textContent = data.keperluan || 'Tidak ada keterangan';
      document.getElementById('edit_surat_status').value = data.status || 'Menunggu Verifikasi';
      document.getElementById('edit_surat_catatan').value = data.catatan || '';
      
      let numStr = String(data.id || 1).padStart(2, '0');
      let defaultNomor = data.nomor_surat || ('B / 140 / ' + numStr + ' / 12 / 2026');
      document.getElementById('edit_surat_nomor').value = defaultNomor;
      document.getElementById('btn_modal_cetak').href = 'cetak-surat.php?id=' + data.id;
      openModal('modalEditSurat');
    }

    // === NOTIFIKASI REAL-TIME PENGAJUAN BARU ===
    let lastPendingSurat = <?= (int)$notif_surat_cnt ?>;
    let lastPendingAduan = <?= (int)$notif_aduan_cnt ?>;

    (function initNotifBtn() {
      const btn = document.getElementById('btnEnableBrowserNotif');
      if (btn && 'Notification' in window && Notification.permission === 'default') {
        btn.style.display = 'inline-flex';
      }
    })();

    function enableBrowserNotif() {
      if ('Notification' in window) {
        Notification.requestPermission().then(perm => {
          const btn = document.getElementById('btnEnableBrowserNotif');
          if (btn && perm !== 'default') btn.style.display = 'none';
        });
      }
    }

    function playNotifBeep() {
      try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(880, ctx.currentTime);
        gain.gain.setValueAtTime(0.12, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start();
        osc.stop(ctx.currentTime + 0.35);
      } catch (e) {}
    }

    function showToastNotif(title, msg, url) {
      let box = document.getElementById('toastNotifBox');
      if (!box) {
        box = document.createElement('div');
        box.id = 'toastNotifBox';
        box.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:10000;background:#0D281E;color:#fff;padding:1rem 1.25rem;border-radius:8px;box-shadow:0 10px 25px rgba(0,0,0,0.25);max-width:340px;border-left:4px solid #F59E0B;';
        document.body.appendChild(box);
      }
      box.innerHTML = '<div style="font-weight:700;margin-bottom:4px;"><i class="fa-solid fa-bell" style="color:#F59E0B;"></i> ' + title + '</div>'
        + '<div style="font-size:0.85rem;color:#E2E8F0;margin-bottom:8px;">' + msg + '</div>'
        + '<a href="' + url + '" style="display:inline-block;background:#16A34A;color:#fff;padding:4px 10px;border-radius:4px;font-size:0.8rem;text-decoration:none;font-weight:600;">Buka Sekarang</a>';
      playNotifBeep();
      if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(title, { body: msg });
      }
    }

    setInterval(function() {
      fetch('siteman.php?check_notif=1')
        .then(r => r.json())
        .then(d => {
          if (d.pending_surat > lastPendingSurat) {
            showToastNotif('Pengajuan Surat Baru!', 'Pemohon: ' + (d.latest_surat || 'Warga Desa Bumirejo'), 'siteman.php?tab=surat');
          } else if (d.pending_pengaduan > lastPendingAduan) {
            showToastNotif('Pengaduan Warga Baru!', 'Ada ' + d.pending_pengaduan + ' aduan menunggu ditindaklanjuti.', 'siteman.php?tab=pengaduan');
          }
          lastPendingSurat = d.pending_surat;
          lastPendingAduan = d.pending_pengaduan;
        })
        .catch(() => {});
    }, 20000);
  </script>

  </div>
</div>

<script id="sitemanSidebarScript">
(function () {
  const MAX_ROWS = 15;
  const hdr = document.querySelector('.admin-header');
  const sb = document.getElementById('adminSidebar');
  const bd = document.getElementById('adminSidebarBackdrop');
  const btnClose = document.getElementById('adminSidebarClose');

  const syncHdrHeight = () => {
    if (hdr) document.documentElement.style.setProperty('--admin-hdr-h', hdr.offsetHeight + 'px');
  };
  syncHdrHeight();
  window.addEventListener('resize', syncHdrHeight);

  const toggleDrawer = (open) => {
    if (!sb || !bd) return;
    sb.classList.toggle('open', open);
    bd.classList.toggle('open', open);
  };

  if (hdr && !document.getElementById('adminMenuToggle')) {
    const inner = hdr.querySelector('.container') || hdr.firstElementChild;
    if (inner && inner.firstElementChild) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.id = 'adminMenuToggle';
      btn.className = 'admin-menu-toggle';
      btn.setAttribute('aria-label', 'Buka Menu Sidebar');
      btn.innerHTML = '<i class="fa-solid fa-bars"></i>';
      btn.addEventListener('click', () => toggleDrawer(!sb.classList.contains('open')));
      const leftWrap = document.createElement('div');
      leftWrap.style.cssText = 'display:flex;align-items:center;gap:0.75rem;min-width:0;';
      const first = inner.firstElementChild;
      inner.insertBefore(leftWrap, first);
      leftWrap.appendChild(btn);
      leftWrap.appendChild(first);
    }
  }
  btnClose?.addEventListener('click', () => toggleDrawer(false));
  bd?.addEventListener('click', () => toggleDrawer(false));
  sb?.addEventListener('click', (e) => {
    if (e.target.closest('a') && window.innerWidth <= 960) toggleDrawer(false);
  });

  const getRows = (table) => {
    const rows = [];
    Array.from(table.tBodies || []).forEach((tb) => {
      Array.from(tb.rows).forEach((tr) => rows.push(tr));
    });
    if (!rows.length) {
      Array.from(table.querySelectorAll(':scope > tr')).forEach((tr) => {
        if (!tr.querySelector('th')) rows.push(tr);
      });
    }
    return rows;
  };

  const findAnchor = (table) => {
    const p = table.parentElement;
    if (p && p.tagName === 'DIV') {
      const ox = getComputedStyle(p).overflowX;
      if (p.classList.contains('table-responsive') || ox === 'auto' || ox === 'scroll') return p;
    }
    return table;
  };

  const buildPages = (cur, total) => {
    if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
    const out = [1];
    if (cur > 3) out.push('...');
    for (let i = Math.max(2, cur - 1); i <= Math.min(total - 1, cur + 1); i++) out.push(i);
    if (cur < total - 2) out.push('...');
    out.push(total);
    return out;
  };

  const paginate = (table, pageReq) => {
    if (new URLSearchParams(window.location.search).get('tab') === 'penduduk') return;
    const allRows = getRows(table);
    const anchor = findAnchor(table);
    let bar = anchor.nextElementSibling?.classList.contains('siteman-pg-bar')
      ? anchor.nextElementSibling : null;

    if (!allRows.length || (allRows.length === 1 && allRows[0].cells.length === 1 && allRows[0].cells[0].colSpan > 1)) {
      if (bar) bar.remove();
      return;
    }

    const activeRows = allRows.filter((tr) => tr.style.display !== 'none');
    allRows.forEach((tr) => { if (tr.style.display === 'none') tr.classList.remove('siteman-pg-hidden'); });
    const total = activeRows.length;
    if (total === 0) { if (bar) bar.remove(); return; }

    const totalPages = Math.max(1, Math.ceil(total / MAX_ROWS));
    const cur = Math.min(totalPages, Math.max(1, pageReq || Number(table.dataset.pgPage || 1)));
    table.dataset.pgPage = String(cur);

    const start = (cur - 1) * MAX_ROWS;
    const end = Math.min(start + MAX_ROWS, total);
    activeRows.forEach((tr, idx) => tr.classList.toggle('siteman-pg-hidden', idx < start || idx >= end));

    if (!bar) {
      bar = document.createElement('div');
      bar.className = 'siteman-pg-bar';
      anchor.insertAdjacentElement('afterend', bar);
    }
    bar.innerHTML = '';

    const info = document.createElement('span');
    info.textContent = 'Menampilkan ' + (start + 1) + '–' + end + ' dari ' + total + ' data' + (total <= MAX_ROWS ? '  : '');
    bar.appendChild(info);

    if (totalPages > 1) {
      const btns = document.createElement('div');
      btns.className = 'siteman-pg-btns';
      const mk = (label, target, disabled, active, aria) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'siteman-pg-btn' + (active ? ' active' : '');
        b.textContent = label;
        b.disabled = disabled;
        if (aria) b.setAttribute('aria-label', aria);
        if (!disabled && !active) {
          b.addEventListener('click', () => {
            paginate(table, target);
            anchor.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          });
        }
        return b;
      };
      btns.appendChild(mk('‹', cur - 1, cur === 1, false, 'Sebelumnya'));
      buildPages(cur, totalPages).forEach((p) => {
        if (p === '...') {
          const d = document.createElement('span');
          d.className = 'siteman-pg-dots';
          d.textContent = '…';
          btns.appendChild(d);
        } else {
          btns.appendChild(mk(String(p), p, false, p === cur, 'Halaman ' + p));
        }
      });
      btns.appendChild(mk('›', cur + 1, cur === totalPages, false, 'Berikutnya'));
      bar.appendChild(btns);
    }
  };

  const initTables = () => {
    document.querySelectorAll('.admin-main table').forEach((t) => {
      if ((t.parentElement && t.parentElement.closest('table')) || t.closest('.modal')) return;
      paginate(t, 1);
      if (!t.dataset.pgObs && t.tBodies.length) {
        t.dataset.pgObs = '1';
        new MutationObserver(() => paginate(t, Number(t.dataset.pgPage || 1)))
          .observe(t.tBodies[0], { childList: true });
      }
    });
  };

  let timer = null;
  document.addEventListener('input', (e) => {
    if (e.target.closest('.modal')) return;
    if (!e.target.matches('input[type="search"], input[id*="cari" i], input[id*="search" i], input[name*="cari" i], input[name*="search" i], input[placeholder*="cari" i], input[placeholder*="search" i]')) return;
    clearTimeout(timer);
    timer = setTimeout(() => {
      document.querySelectorAll('.admin-main table').forEach((t) => {
        if (!t.closest('.modal') && !(t.parentElement && t.parentElement.closest('table'))) paginate(t, 1);
      });
    }, 60);
  });

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initTables);
  else initTables();
})();
</script>

</body>
</html>
