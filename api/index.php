<?php  
// 1. Paksa Vercel untuk selalu menyisipkan Header CORS
header('Access-Control-Allow-Origin: *'); // Anda bisa mengganti '*' dengan 'http://localhost:5173' jika ingin lebih ketat
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
header('Access-Control-Allow-Headers: Origin, Content-Type, Accept, Authorization, X-Requested-With');

// 2. Jika request adalah OPTIONS (Preflight dari Vue), langsung kembalikan 200 OK dan BERHENTI.
// Ini mencegah request diteruskan ke Laravel sehingga menghindari konflik framework di serverless.
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require __DIR__ . "/../public/index.php";