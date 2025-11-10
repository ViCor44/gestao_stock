<?php
include 'config.php';

// Obter locais existentes
$stmt_locais = $pdo->query("SELECT * FROM locais ORDER BY nome");
$locais = $stmt_locais->fetchAll(PDO::FETCH_ASSOC);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barcode = trim($_POST['codigo_barras']);
    $quantidade = (int)$_POST['quantidade'];
    $local_origem_id = (int)$_POST['local_origem_id'];
    $local_destino_id = $_POST['local_destino_id'];
    $novo_local = trim($_POST['novo_local'] ?? '');

    // Verifica se o item existe no local de origem
    $stmt = $pdo->prepare("SELECT id, stock FROM itens WHERE codigo_barras = ? AND local_id = ?");
    $stmt->execute([$barcode, $local_origem_id]);
    $item_origem = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item_origem) {
        $mensagem = '<div class="alert alert-danger mt-3">Item com código ' . htmlspecialchars($barcode) . ' não encontrado no local de origem selecionado.</div>';
    } elseif ($quantidade <= 0) {
        $mensagem = '<div class="alert alert-danger mt-3">Quantidade deve ser maior que zero.</div>';
    } elseif ($quantidade > $item_origem['stock']) {
        $mensagem = '<div class="alert alert-danger mt-3">Quantidade (' . $quantidade . ') excede o stock disponível (' . $item_origem['stock'] . ') no local de origem.</div>';
    } elseif ($local_destino_id === 'novo' && empty($novo_local)) {
        $mensagem = '<div class="alert alert-danger mt-3">Nome do novo local de destino é obrigatório.</div>';
    } else {
        // Cria novo local, se necessário
        if ($local_destino_id === 'novo') {
            $stmt = $pdo->prepare("INSERT INTO locais (nome) VALUES (?)");
            $stmt->execute([$novo_local]);
            $local_destino_id = $pdo->lastInsertId();
        } else {
            $local_destino_id = (int)$local_destino_id;
        }

        // Inicia transação
        $pdo->beginTransaction();
        try {
            // Atualiza o stock no local de origem (saída)
            $stmt = $pdo->prepare("UPDATE itens SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$quantidade, $item_origem['id']]);

            // Verifica se o item já existe no local de destino
            $stmt = $pdo->prepare("SELECT id, stock FROM itens WHERE codigo_barras = ? AND local_id = ?");
            $stmt->execute([$barcode, $local_destino_id]);
            $item_destino = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($item_destino) {
                // Atualiza stock no local de destino
                $stmt = $pdo->prepare("UPDATE itens SET stock = stock + ? WHERE id = ?");
                $stmt->execute([$quantidade, $item_destino['id']]);
                $item_destino_id = $item_destino['id'];
            } else {
                // Cria novo item no local de destino com stock transferido
                $stmt = $pdo->prepare("INSERT INTO itens (codigo_barras, nome, descricao, stock, categoria_id, local_id) 
                    SELECT codigo_barras, nome, descricao, ?, categoria_id, ? FROM itens WHERE id = ?");
                $stmt->execute([$quantidade, $local_destino_id, $item_origem['id']]);
                $item_destino_id = $pdo->lastInsertId();
            }

            // Regista movimentos com descrição baseada na mensagem de sucesso
            $local_origem_nome = $locais[array_search($local_origem_id, array_column($locais, 'id'))]['nome'] ?? 'Desconhecido';
            $local_destino_nome = $local_destino_id === 'novo' ? $novo_local : $locais[array_search($local_destino_id, array_column($locais, 'id'))]['nome'] ?? 'Desconhecido';
            $descricao = "Transferência concluída: $quantidade unidades de $barcode transferidas de $local_origem_nome para $local_destino_nome";

            $stmt = $pdo->prepare("INSERT INTO movimentos (item_id, quantidade, tipo, data, descricao) VALUES (?, ?, 'saida', NOW(), ?)");
            $stmt->execute([$item_origem['id'], $quantidade, $descricao]);

            $stmt = $pdo->prepare("INSERT INTO movimentos (item_id, quantidade, tipo, data, descricao) VALUES (?, ?, 'entrada', NOW(), ?)");
            $stmt->execute([$item_destino_id, $quantidade, $descricao]);

            $pdo->commit();
            $mensagem = '<div class="alert alert-success mt-3">Transferência concluída: ' . $quantidade . ' unidades de ' . htmlspecialchars($barcode) . ' transferidas de ' . htmlspecialchars($local_origem_nome) . ' para ' . htmlspecialchars($local_destino_nome) . '.</div>';
        } catch (Exception $e) {
            $pdo->rollBack();
            $mensagem = '<div class="alert alert-danger mt-3">Erro na transferência: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transferir Itens</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Transferir Itens</h1>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Voltar ao Stock</a>
        <form method="POST">
            <div class="mb-3">
                <label for="codigo_barras" class="form-label">Código de Barras (Escanear)</label>
                <input type="text" class="form-control" name="codigo_barras" id="codigo_barras" autofocus required>
            </div>
            <div class="mb-3">
                <label for="local_origem_id" class="form-label">Local de Origem</label>
                <select name="local_origem_id" id="local_origem_id" class="form-select" required>
                    <option value="">Selecione o local de origem</option>
                    <?php
                    if (isset($_POST['codigo_barras'])) {
                        $barcode = trim($_POST['codigo_barras']);
                        $stmt = $pdo->prepare("SELECT i.local_id, l.nome FROM itens i LEFT JOIN locais l ON i.local_id = l.id WHERE i.codigo_barras = ?");
                        $stmt->execute([$barcode]);
                        $locais_item = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($locais_item as $local) {
                            echo '<option value="' . $local['local_id'] . '">' . htmlspecialchars($local['nome']) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="quantidade" class="form-label">Quantidade a Transferir</label>
                <input type="number" class="form-control" name="quantidade" min="1" required>
            </div>
            <div class="mb-3">
                <label for="local_destino_id" class="form-label">Local de Destino</label>
                <select name="local_destino_id" id="local_destino_id" class="form-select" required>
                    <option value="">Selecione um local ou crie novo</option>
                    <?php foreach ($locais as $local): ?>
                        <option value="<?php echo $local['id']; ?>">
                            <?php echo htmlspecialchars($local['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="novo">Novo Local</option>
                </select>
            </div>
            <div class="mb-3" id="novo_local_div" style="display: none;">
                <label for="novo_local" class="form-label">Nome do Novo Local</label>
                <input type="text" class="form-control" name="novo_local" id="novo_local">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-exchange-alt"></i> Transferir</button>
        </form>

        <?php if (!empty($mensagem)) echo $mensagem; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('codigo_barras').focus();

        // Atualizar opções de origem ao mudar o código de barras
        document.getElementById('codigo_barras').addEventListener('change', function() {
            const barcode = this.value;
            if (barcode) {
                fetch(`get_item_locations.php?codigo=${encodeURIComponent(barcode)}&type=origem`)
                    .then(response => response.text())
                    .then(data => {
                        const select = document.getElementById('local_origem_id');
                        select.innerHTML = '<option value="">Selecione o local de origem</option>' + data;
                    })
                    .catch(error => {
                        console.error('Erro ao carregar locais de origem:', error);
                        document.getElementById('local_origem_id').innerHTML = '<option value="">Erro ao carregar locais</option>';
                    });
            }
        });

        // Mostrar/esconder campo de novo local
        const destinoSelect = document.getElementById('local_destino_id');
        const novoLocalDiv = document.getElementById('novo_local_div');
        const novoLocalInput = document.getElementById('novo_local');
        destinoSelect.addEventListener('change', function() {
            if (this.value === 'novo') {
                novoLocalDiv.style.display = 'block';
                novoLocalInput.setAttribute('required', 'required');
            } else {
                novoLocalDiv.style.display = 'none';
                novoLocalInput.removeAttribute('required');
            }
        });
    </script>
</body>
</html>