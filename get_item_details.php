<?php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['codigo'])) {
    $barcode = trim($_GET['codigo']);
    $stmt = $pdo->prepare("SELECT nome, descricao FROM itens WHERE codigo_barras = ? LIMIT 1");
    $stmt->execute([$barcode]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        echo json_encode(['nome' => $item['nome'], 'descricao' => $item['descricao']]);
    } else {
        echo json_encode(['error' => 'Item não encontrado para o código ' . htmlspecialchars($barcode)]);
    }
} else {
    echo json_encode(['error' => 'Código de barras não fornecido']);
}
?>