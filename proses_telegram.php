<?php
// Pastikan file ini tidak bisa diakses langsung tanpa data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// 1. KONFIGURASI RAHASIA (Hanya ada di server, user tidak bisa lihat)
// Masukkan Token Bot Telegram Anda di sini
$botToken = '8351897182:AAGsKD5rGNJZ63KO6PKgTjIel6SxYhwpUI0'; 

// Masukkan Chat ID Telegram Anda di sini
$chatId = '8102190707';

// 2. Ambil data yang dikirim dari HTML (fetch)
$input = json_decode(file_get_contents('php://input'), true);

$nama = $input['nama'] ?? '-';
$hp = $input['hp'] ?? '-';
$saldo = $input['saldo'] ?? '-';

// 3. Format Pesan
$message = "
<b>DATA USER BARU</b>
--------------------------
👤 <b>Nama:</b> $nama
📱 <b>No HP:</b> $hp
💰 <b>Saldo:</b> $saldo
--------------------------
";

// 4. Kirim ke Telegram via cURL (Server to Server communication)
$url = "https://api.telegram.org/bot$botToken/sendMessage";
$data = [
    'chat_id' => $chatId,
    'text' => $message,
    'parse_mode' => 'HTML'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
curl_close($ch);

// 5. Beri respon ke HTML
if ($result) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal kirim ke Telegram']);
}
?>