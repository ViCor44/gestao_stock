<?php
include 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo '<p class="text-danger">ID de movimento inválido.</p>';
    exit;
}

// Obter detalhes do movimento atual
$stmt = $pdo->prepare("
    SELECT m.*, i.codigo_barras, i.nome, i.local_id AS local_atual_id, l.nome AS local_atual_nome
    FROM movimentos m
    LEFT JOIN itens i ON m.item_id = i.id
    LEFT JOIN locais l ON i.local_id = l.id
    WHERE m.id = ?
");
$stmt->execute([$id]);
$movimento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movimento) {
    echo '<p class="text-danger">Movimento não encontrado.</p>';
    exit;
}

// Determinar origem (local anterior) a partir do movimento anterior
$origem_nome = 'Desconhecido';
if ($movimento['tipo'] === 'transferência') {
    $stmt_origem = $pdo->prepare("
        SELECT l.nome AS local_origem_nome
        FROM movimentos m
        LEFT JOIN itens i ON m.item_id = i.id
        LEFT JOIN locais l ON i.local_id = l.id
        WHERE m.item_id = ? AND m.data < ? AND m.id != ?
        ORDER BY m.data DESC
        LIMIT 1
    ");
    $stmt_origem->execute([$movimento['item_id'], $movimento['data'], $id]);
    $origem = $stmt_origem->fetch(PDO::FETCH_ASSOC);
    $origem_nome = $origem['local_origem_nome'] ?? 'Desconhecido';
}
?>

<div class="mb-3">
    <p><strong>ID do Movimento:</strong> <?php echo htmlspecialchars($movimento['id']); ?></p>
    <p><strong>Código de Barras:</strong> <?php echo htmlspecialchars($movimento['codigo_barras'] ?? 'Desconhecido'); ?></p>
    <p><strong>Nome do Item:</strong> <?php echo htmlspecialchars($movimento['nome'] ?? 'Sem Nome'); ?></p>
    <p><strong>Quantidade:</strong> <?php echo htmlspecialchars($movimento['quantidade']); ?></p>
    <p><strong>Tipo:</strong> 
        <span class="<?php echo $movimento['quantidade'] >= 0 ? 'text-success' : 'text-danger'; ?>">
            <?php echo ucfirst(htmlspecialchars($movimento['tipo'])); ?>
        </span>
    </p>
    <p><strong>Data:</strong> <?php echo (new DateTime($movimento['data']))->format('d/m/Y H:i'); ?></p>
    <p><strong>Descrição:</strong> <?php echo htmlspecialchars($movimento['descricao'] ?? 'Sem descrição'); ?></p>
    <?php if ($movimento['tipo'] === 'transferência'): ?>
        <p><strong>Origem:</strong> <?php echo htmlspecialchars($origem_nome); ?></p>
        <p><strong>Destino:</strong> <?php echo htmlspecialchars($movimento['local_atual_nome'] ?? 'Desconhecido'); ?></p>
    <?php endif; ?>
</div>