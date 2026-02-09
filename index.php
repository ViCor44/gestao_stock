<?php
include 'config.php';

// Obter categorias para o dropdown
$stmt_categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome");
$categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

// Filtrar por categoria, se selecionada
$categoria_id = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : 0;
$sql = "SELECT i.codigo_barras, i.nome, i.descricao, SUM(i.stock) AS stock_total, c.nome AS categoria_nome
        FROM itens i
        LEFT JOIN categorias c ON i.categoria_id = c.id
        WHERE 1=1";
if ($categoria_id > 0) {
    $sql .= " AND i.categoria_id = :categoria_id";
}
$sql .= " GROUP BY i.codigo_barras, i.nome, i.descricao, c.nome";
$stmt = $pdo->prepare($sql);
if ($categoria_id > 0) {
    $stmt->bindParam(':categoria_id', $categoria_id, PDO::PARAM_INT);
}
$stmt->execute();
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensagem de sucesso ou erro (passada como variável para JavaScript)
$mensagem = '';
$showMessage = false;
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $mensagem = 'Item removido com sucesso!';
    $showMessage = true;
} elseif (isset($_GET['error'])) {
    $mensagem = 'Erro ao remover item: ' . htmlspecialchars($_GET['error']);
    $showMessage = true;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Stock - Oficina Elétrica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .temp-message {
            display: none;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Stock de Materiais Elétricos</h1>
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <a href="adicionar.php" class="btn btn-primary"><i class="fas fa-plus"></i> Adicionar Item</a>
                <a href="atualizar.php" class="btn btn-secondary"><i class="fas fa-edit"></i> Atualizar Stock</a>
                <a href="transferencias.php" class="btn btn-warning"><i class="fas fa-exchange-alt"></i> Transferir Itens</a>
                <a href="movimentos.php" class="btn btn-info"><i class="fas fa-history"></i> Ver Movimentos</a>
            </div>
            <div class="d-flex align-items-center">
                <form method="GET" class="d-flex me-2">
                    <select name="categoria_id" class="form-select me-2" onchange="this.form.submit()">
                        <option value="0">Todas as Categorias</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_id == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <input type="text" id="searchInput" class="form-control me-2" placeholder="Pesquisar por nome ou escanear código" autofocus>
            </div>
        </div>

        <div id="messageContainer" class="temp-message"></div>

        <h2 class="mt-4">Lista de Itens</h2>
        <div id="itensTable">
            <?php if (empty($itens)): ?>
                <div class="alert alert-info">Nenhum item encontrado.</div>
            <?php else: ?>
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Código de Barras</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Categoria</th>
                            <th>Stock Total</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $row): ?>
                            <tr <?php echo $row['stock_total'] < 5 ? 'class="table-warning"' : ''; ?> data-codigo="<?php echo htmlspecialchars($row['codigo_barras']); ?>" data-nome="<?php echo htmlspecialchars($row['nome']); ?>">
                                <td><?php echo htmlspecialchars($row['codigo_barras']); ?></td>
                                <td><a href="#" class="detalhes-item" data-codigo="<?php echo htmlspecialchars($row['codigo_barras']); ?>" data-bs-toggle="modal" data-bs-target="#detalhesModal"><?php echo htmlspecialchars($row['nome']); ?></a></td>
                                <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                                <td><?php echo htmlspecialchars($row['categoria_nome'] ?? 'Sem Categoria'); ?></td>
                                <td><?php echo $row['stock_total']; ?></td>
                                <td>
                                    <a href="remover.php?id=<?php echo $row['codigo_barras']; ?>&type=barcode" class="btn btn-danger btn-sm remove-item">
                                        <i class="fas fa-trash"></i> Remover
                                    </a>
                                    <a href="editar.php?codigo=<?php echo urlencode($row['codigo_barras']); ?>" class="btn btn-warning btn-sm ms-2">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal para Detalhes por Local -->
    <div class="modal fade" id="detalhesModal" tabindex="-1" aria-labelledby="detalhesModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detalhesModalLabel">Detalhes de Localização</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="detalhesContent"></div>
                </div>
                <div class="modal-footer">
                    <a href="#" id="btnMovimentoStock" class="btn btn-primary">
                        <i class="fas fa-box"></i> Fazer Movimento de Stock
                    </a>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Fechar
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchInput').focus();

        // Filtrar itens em tempo real
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#itensTable tbody tr');
            rows.forEach(row => {
                const codigo = row.getAttribute('data-codigo').toLowerCase();
                const nome = row.getAttribute('data-nome').toLowerCase();
                if (searchTerm === '' || codigo.includes(searchTerm) || nome.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Carregar detalhes no modal
        document.querySelectorAll('.detalhes-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const codigo = this.getAttribute('data-codigo');
                fetch(`get_item_locations.php?codigo=${encodeURIComponent(codigo)}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('detalhesContent').innerHTML = data;

                    const btn = document.getElementById('btnMovimentoStock');
                    btn.href = `atualizar.php?codigo=${encodeURIComponent(codigo)}`;
                })
                .catch(error => {
                    document.getElementById('detalhesContent').innerHTML =
                        '<p class="text-danger">Erro ao carregar detalhes: ' + error.message + '</p>';
                });
            });
        });

        // Alert box para confirmação de remoção
        document.querySelectorAll('.remove-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                if (confirm('Tem certeza que deseja remover este item? Esta ação não pode ser desfeita!')) {
                    window.location.href = href;
                }
            });
        });

        // Temporizador para a mensagem e limpeza da URL
        <?php if ($showMessage): ?>
            document.getElementById('messageContainer').innerHTML = '<div class="alert alert-<?php echo isset($_GET['error']) ? 'danger' : 'success'; ?>">' + '<?php echo addslashes($mensagem); ?>' + '</div>';
            document.getElementById('messageContainer').style.display = 'block';
            setTimeout(() => {
                document.getElementById('messageContainer').style.display = 'none';
                // Remove os parâmetros success/error da URL
                const url = new URL(window.location);
                url.searchParams.delete('success');
                url.searchParams.delete('error');
                window.history.replaceState({}, document.title, url);
            }, 3000); // 3 segundos
        <?php endif; ?>
    </script>
</body>
</html>