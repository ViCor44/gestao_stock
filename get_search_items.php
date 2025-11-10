<?php
include 'config.php';

$term = isset($_GET['term']) ? trim($_GET['term']) : '';
if (empty($term)) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT i.codigo_barras, i.nome, i.descricao, i.local_id, l.nome AS local_nome 
                       FROM itens i 
                       LEFT JOIN locais l ON i.local_id = l.id 
                       WHERE i.codigo_barras LIKE ? OR i.nome LIKE ? 
                       LIMIT 10");
$stmt->execute(['%' . $term . '%', '%' . $term . '%']);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($items);
?>