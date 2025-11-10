<?php
include 'config.php';

// Obter todos os movimentos com detalhes dos itens
$stmt = $pdo->query("
    SELECT m.id, m.item_id, i.codigo_barras, i.nome, m.quantidade, m.tipo, m.data, m.descricao
    FROM movimentos m
    LEFT JOIN itens i ON m.item_id = i.id
    ORDER BY m.data DESC
");
$movimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Movimentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Movimentos de Stock</h1>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Voltar ao Stock</a>

        <h2 class="mt-4">Lista de Movimentos</h2>
        <?php if (empty($movimentos)): ?>
            <div class="alert alert-info">Nenhum movimento encontrado.</div>
        <?php else: ?>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID Movimento</th>
                        <th>Código de Barras</th>
                        <th>Nome do Item</th>
                        <th>Quantidade</th>
                        <th>Tipo</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movimentos as $movimento): ?>
                        <tr data-id="<?php echo $movimento['id']; ?>">
                            <td><?php echo htmlspecialchars($movimento['id']); ?></td>
                            <td><?php echo htmlspecialchars($movimento['codigo_barras'] ?? 'Desconhecido'); ?></td>
                            <td><a href="#" class="detalhes-movimento" data-id="<?php echo $movimento['id']; ?>" data-bs-toggle="modal" data-bs-target="#detalhesModal"><?php echo htmlspecialchars($movimento['nome'] ?? 'Sem Nome'); ?></a></td>
                            <td><?php echo htmlspecialchars($movimento['quantidade']); ?></td>
                            <td>
                                <span class="<?php echo $movimento['quantidade'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo ucfirst(htmlspecialchars($movimento['tipo'])); ?>
                                </span>
                            </td>
                            <td><?php echo (new DateTime($movimento['data']))->format('d/m/Y H:i'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Modal para Detalhes do Movimento -->
    <div class="modal fade" id="detalhesModal" tabindex="-1" aria-labelledby="detalhesModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detalhesModalLabel">Detalhes do Movimento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detalhesContent">
                    <!-- Conteúdo carregado dinamicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Carregar detalhes no modal
        document.querySelectorAll('.detalhes-movimento').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                fetch(`get_movement_details.php?id=${encodeURIComponent(id)}`)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('detalhesContent').innerHTML = data;
                    })
                    .catch(error => {
                        document.getElementById('detalhesContent').innerHTML = '<p class="text-danger">Erro ao carregar detalhes: ' + error.message + '</p>';
                    });
            });
        });
    </script>
</body>
</html>