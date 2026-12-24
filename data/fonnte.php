<?php
defined('BASEPATH') or define('BASEPATH', true);

function fonnte_load_config(): array
{
    $cfg_file = __DIR__ . '/fonnte_config.php';
    $cfg = file_exists($cfg_file) ? (require $cfg_file) : [];
    if (!is_array($cfg)) {
        $cfg = [];
    }

    // Izinkan override lewat environment variable bila deploy di server/Docker
    $env_token = getenv('FONNTE_TOKEN');
    if ($env_token !== false && trim($env_token) !== '') {
        $cfg['token'] = trim($env_token);
    }

    return array_merge([
        'enabled'  => true,
        'token'    => '',
        'base_url' => 'http://localhost:8081',
        'timeout'  => 15,
    ], $cfg);
}

function fonnte_normalize_phone(string $raw): string
{
    $num = preg_replace('/\D+/', '', $raw) ?? '';
    if ($num === '') {
        return '';
    }
    if (strpos($num, '0') === 0) {
        $num = '62' . substr($num, 1);
    } elseif (strpos($num, '8') === 0) {
        $num = '62' . $num;
    }
    return strlen($num) >= 10 ? $num : '';
}

function fonnte_mask_phone(string $phone): string
{
    $len = strlen($phone);
    if ($len <= 6) {
        return $phone;
    }
    return substr($phone, 0, 5) . str_repeat('*', max(3, $len - 8)) . substr($phone, -3);
}

function fonnte_write_log(string $phone, bool $ok, string $detail): void
{
    $line = sprintf(
        "[%s] [%s] %s | %s\n",
        date('Y-m-d H:i:s'),
        $ok ? 'OK' : 'FAIL',
        fonnte_mask_phone($phone),
        str_replace(["\r", "\n"], ' ', $detail)
    );
    @file_put_contents(__DIR__ . '/wa_log.txt', $line, FILE_APPEND | LOCK_EX);
}

function fonnte_send_wa(string $target_raw, string $message): array
{
    $cfg = fonnte_load_config();
    if (empty($cfg['enabled'])) {
        return ['ok' => false, 'reason' => 'Notifikasi WA sedang dinonaktifkan.'];
    }

    $token = trim((string)($cfg['token'] ?? ''));
    if ($token === '' || $token === 'ISI_TOKEN_FONNTE_DI_SINI') {
        return ['ok' => false, 'reason' => 'Token Fonnte belum diisi di data/fonnte_config.php.'];
    }

    $phone = fonnte_normalize_phone($target_raw);
    if ($phone === '') {
        return ['ok' => false, 'reason' => 'Nomor WA pemohon kosong atau tidak valid.'];
    }

    if (!function_exists('curl_init')) {
        return ['ok' => false, 'reason' => 'Ekstensi PHP cURL belum aktif (install php-curl).'];
    }

    $ch = curl_init('https://api.fonnte.com/send');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT        => max(5, (int)$cfg['timeout']),
        CURLOPT_HTTPHEADER     => ['Authorization: ' . $token],
        CURLOPT_POSTFIELDS     => [
            'target'      => $phone,
            'message'     => $message,
            'countryCode' => '62',
        ],
    ]);

    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false) {
        $reason = 'Gagal terhubung ke Fonnte: ' . ($err ?: 'unknown error');
        fonnte_write_log($phone, false, $reason);
        return ['ok' => false, 'reason' => $reason];
    }

    $json = json_decode($body, true);
    $ok   = ($code >= 200 && $code < 300) && is_array($json) && !empty($json['status']);
    $msg  = is_array($json)
        ? (string)($json['reason'] ?? $json['detail'] ?? "HTTP {$code}")
        : "HTTP {$code}";

    fonnte_write_log($phone, $ok, $msg);

    return [
        'ok'     => $ok,
        'reason' => $msg,
        'data'   => is_array($json) ? $json : null,
    ];
}

function fonnte_pesan_acc_surat(array $info): string
{
    $cfg      = fonnte_load_config();
    $base_url = rtrim((string)$cfg['base_url'], '/');

    $nama        = trim((string)($info['nama'] ?? 'Warga'));
    $jenis_surat = trim((string)($info['jenis_surat'] ?? 'Surat Keterangan'));
    $no_surat    = trim((string)($info['no_surat'] ?? ''));
    $link_cetak  = trim((string)($info['link_cetak'] ?? ''));
    $link_verif  = trim((string)($info['link_verif'] ?? ''));

    // Jika hanya diberi path relatif seperti "cetak-surat.php?...", tempelkan base_url
    if ($link_cetak !== '' && !preg_match('#^https?://#i', $link_cetak)) {
        $link_cetak = $base_url . '/' . ltrim($link_cetak, '/');
    }
    if ($link_verif !== '' && !preg_match('#^https?://#i', $link_verif)) {
        $link_verif = $base_url . '/' . ltrim($link_verif, '/');
    }

    $lines = [
        '*PEMBERITAHUAN SURAT DISETUJUI*',
        'Pemerintah Desa Bumirejo, Kec. Mungkid',
        '',
        "Yth. *{$nama}*,",
        "Permohonan *{$jenis_surat}* Anda telah *DISETUJUI (ACC)* oleh admin desa.",
    ];

    if ($no_surat !== '') {
        $lines[] = "Nomor Surat: *{$no_surat}*";
    }

    $lines[] = '';
    $lines[] = 'Surat sudah dapat Anda ambil atau cetak dengan cara:';
    $lines[] = '1. *Ambil di Kantor Desa*';
    $lines[] = '   Jl. Soekarno Hatta KM 03 Drojogan';
    $lines[] = '   Senin - Jumat, 08:00 - 15:30 WIB';

    if ($link_cetak !== '') {
        $lines[] = '2. *Cetak / Unduh Mandiri*';
        $lines[] = '   ' . $link_cetak;
    } else {
        $lines[] = '2. *Cetak Mandiri* melalui portal layanan surat desa.';
    }

    if ($link_verif !== '') {
        $lines[] = '';
        $lines[] = 'Cek keaslian surat: ' . $link_verif;
    }

    $lines[] = '';
    $lines[] = '_Pesan ini dikirim otomatis oleh sistem Desa Bumirejo._';

    return implode("\n", $lines);
}
