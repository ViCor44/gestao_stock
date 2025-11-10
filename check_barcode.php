<?php
// check_barcode.php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/config.php';


$code = isset($_GET['codigo_barras']) ? trim($_GET['codigo_barras']) : '';


if ($code === '') {
echo json_encode(['ok' => false, 'exists' => false, 'error' => 'Código vazio']);
exit;
}


try {
$stmt = $pdo->prepare('SELECT 1 FROM itens WHERE codigo_barras = ? LIMIT 1');
$stmt->execute([$code]);
$exists = (bool) $stmt->fetchColumn();


echo json_encode(['ok' => true, 'exists' => $exists]);
} catch (Throwable $e) {
http_response_code(500);
echo json_encode(['ok' => false, 'exists' => false, 'error' => 'Erro no servidor']);
}