<?php
include 'config.php';

$codigo = $_GET['codigo'] ?? '';

$item = null;

if ($codigo) {
    $stmt = $pdo->prepare("
        SELECT codigo_barras, nome, descricao
        FROM itens
        WHERE codigo_barras = ?
        LIMIT 1
    ");
    $stmt->execute([$codigo]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barcode = trim($_POST['codigo_barras']);
    $quantidade = (int)$_POST['quantidade'];
    $local_id = (int)$_POST['local_id'];
    $gasto_compra = trim($_POST['gasto_compra'] ?? '');

    // Verifica se o item existe
    $stmt = $pdo->prepare("SELECT id, stock FROM itens WHERE codigo_barras = ? AND local_id = ?");
    $stmt->execute([$barcode, $local_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        $mensagem = '<div class="alert alert-danger mt-3">Item com código ' . htmlspecialchars($barcode) . ' não encontrado no local selecionado.</div>';
    } else {
        $novo_stock = $item['stock'] + $quantidade;
        if ($novo_stock < 0) {
            $mensagem = '<div class="alert alert-danger mt-3">O stock não pode ser negativo. Quantidade atual: ' . $item['stock'] . '</div>';
        } else {
            // Atualiza o stock
            $stmt = $pdo->prepare("UPDATE itens SET stock = ? WHERE id = ?");
            $stmt->execute([$novo_stock, $item['id']]);

            // Regista o movimento
            $tipo = $quantidade >= 0 ? 'entrada' : 'saida';
            $stmt = $pdo->prepare("INSERT INTO movimentos (item_id, quantidade, tipo, data, descricao) VALUES (?, ?, ?, NOW(), ?)");
            $stmt->execute([$item['id'], $quantidade, $tipo, $gasto_compra]);

            $mensagem = '<div class="alert alert-success mt-3">Stock atualizado: ' . $novo_stock . ' unidades. ' . ($quantidade >= 0 ? 'Compra' : 'Gasto') . ' registada: ' . htmlspecialchars($gasto_compra) . '</div>';
        }
    }
}

// Obter locais para o dropdown
$stmt_locais = $pdo->query("SELECT * FROM locais ORDER BY nome");
$locais = $stmt_locais->fetchAll(PDO::FETCH_ASSOC);
$codigo_preselecionado = $_GET['codigo'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .search-results {
            position: absolute;
            z-index: 1000;
            max-height: 200px;
            overflow-y: auto;
            width: 100%;
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            display: none;
        }
        .search-results ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .search-results li {
            padding: 0.5rem 1rem;
            cursor: pointer;
        }
        .search-results li:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Atualizar Stock</h1>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Voltar ao Stock</a>
        <form method="POST">
            <div class="mb-3 position-relative">
                <label for="searchInput" class="form-label">Pesquisar por Código ou Nome</label>
                <input type="text" class="form-control" id="searchInput" name="searchInput" placeholder="Digite código ou nome" autofocus>
                <input type="text"
                    name="codigo_barras"
                    id="codigo_barras"
                    class="form-control"
                    value="<?php echo htmlspecialchars($codigo); ?>">
                <div id="searchResults" class="search-results"></div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text"
                        id="nome"
                        class="form-control"
                        value="<?php echo htmlspecialchars($item['nome'] ?? ''); ?>"
                        readonly>
                </div>
                <div class="col-md-6">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea id="descricao"
                        class="form-control"
                        readonly><?php echo htmlspecialchars($item['descricao'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <label for="local_id" class="form-label">Local</label>
                    <select name="local_id" id="local_id" class="form-select" required>
                        <option value="">Selecione um local</option>
                        <?php foreach ($locais as $local): ?>
                            <option value="<?php echo $local['id']; ?>">
                                <?php echo htmlspecialchars($local['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="quantidade" class="form-label">Quantidade (Negativo para Gasto, Positivo para Compra)</label>
                    <input type="number" class="form-control" name="quantidade" id="quantidade" required>
                </div>
            </div>
            <div class="row g-3 mt-3">
                <div class="col-md-12">
                    <label for="gasto_compra" class="form-label">Onde foi Gasto ou Descrição da Compra</label>
                    <input type="text" class="form-control" name="gasto_compra" id="gasto_compra" placeholder="Ex.: Oficina, Fornecedor XYZ">
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Atualizar Stock</button>
            </div>
        </form>

        <?php if (!empty($mensagem)) echo $mensagem; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchInput').focus();

        // Filtrar itens por código ou nome
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim().toLowerCase();
            const results = document.getElementById('searchResults');
            if (searchTerm.length >= 1) {
                fetch(`get_search_items.php?term=${encodeURIComponent(searchTerm)}`)
                    .then(response => response.json())
                    .then(data => {
                        results.style.display = 'block';
                        results.innerHTML = '';
                        if (data.length > 0) {
                            const ul = document.createElement('ul');
                            ul.className = 'list-group';
                            data.forEach(item => {
                                const li = document.createElement('li');
                                li.className = 'list-group-item list-group-item-action';
                                li.textContent = `${item.nome} - Código: ${item.codigo_barras} - Local: ${item.local_nome}`;
                                li.addEventListener('click', function() {
                                    document.getElementById('codigo_barras').value = item.codigo_barras;
                                    document.getElementById('nome').value = item.nome;
                                    document.getElementById('descricao').value = item.descricao || '';
                                    document.getElementById('local_id').value = item.local_id || '';
                                    results.style.display = 'none';
                                });
                                ul.appendChild(li);
                            });
                            results.appendChild(ul);
                        } else {
                            results.innerHTML = '<div class="alert alert-info">Nenhum item encontrado.</div>';
                        }
                    })
                    .catch(error => {
                        results.style.display = 'none';
                        console.error('Erro ao buscar itens:', error);
                    });
            } else {
                results.style.display = 'none';
            }
        });

        // Fechar resultados ao clicar fora
        document.addEventListener('click', function(event) {
            const search = document.getElementById('searchInput');
            const results = document.getElementById('searchResults');
            if (!search.contains(event.target) && !results.contains(event.target)) {
                results.style.display = 'none';
            }
        });

        // Garantir que o código de barras seja enviado no formulário
        document.querySelector('form').addEventListener('submit', function(event) {
            const codigoBarras = document.getElementById('codigo_barras').value;
            if (!codigoBarras) {
                event.preventDefault();
                alert('Por favor, selecione um item na pesquisa.');
            }
        });
    </script>
</body>
</html>