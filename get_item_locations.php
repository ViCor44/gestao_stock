<?php
include 'config.php';

if (isset($_GET['codigo'])) {
    $barcode = trim($_GET['codigo']);
    if (isset($_GET['type']) && $_GET['type'] === 'origem') {
        // Retorna opções de origem para o dropdown
        $stmt = $pdo->prepare("SELECT i.local_id, l.nome FROM itens i LEFT JOIN locais l ON i.local_id = l.id WHERE i.codigo_barras = ?");
        $stmt->execute([$barcode]);
        $locais = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($locais as $local) {
            echo '<option value="' . $local['local_id'] . '">' . htmlspecialchars($local['nome']) . '</option>';
        }
    } else {
        // Retorna detalhes por local (para o modal do index.php)
        $stmt = $pdo->prepare("SELECT l.nome AS local_nome, i.stock
                              FROM itens i
                              LEFT JOIN locais l ON i.local_id = l.id
                              WHERE i.codigo_barras = ?
                              ORDER BY l.nome");
        $stmt->execute([$barcode]);
        $locais = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($locais) {
            echo '<h6>Distribuição por Local:</h6>';
            echo '<ul class="list-group">';
            foreach ($locais as $local) {
                echo '<li class="list-group-item"><strong>' . htmlspecialchars($local['local_nome'] ?? 'Sem Local') . ':</strong> ' . $local['stock'] . ' unidades</li>';
            }
            echo '</ul>';
        } else {
            echo '<p class="text-warning">Nenhum local encontrado para este item.</p>';
        }
    }
} else {
    echo '<p class="text-danger">Código de barras não fornecido.</p>';
}
?>