<?php
include 'config.php';

$codigo = isset($_GET['codigo']) ? trim($_GET['codigo']) : '';

if (empty($codigo)) {
    die('Código de barras inválido.');
}

// Obter item com base no código de barras (pegando o primeiro registro, já que pode haver múltiplos locais)
$stmt = $pdo->prepare("SELECT * FROM itens WHERE codigo_barras = ? LIMIT 1");
$stmt->execute([$codigo]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die('Item não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $stock = (int)$_POST['stock'];
    $categoria_id = (int)$_POST['categoria_id'];
    $local_id = (int)$_POST['local_id'];

    // Atualizar todos os registros com o mesmo código de barras
    $stmt_update = $pdo->prepare("UPDATE itens SET nome = ?, descricao = ?, stock = ?, categoria_id = ?, local_id = ? WHERE codigo_barras = ?");
    $stmt_update->execute([$nome, $descricao, $stock, $categoria_id, $local_id, $codigo]);

    header('Location: index.php?success=1');
    exit;
}

// Obter categorias e locais para os dropdowns
$stmt_categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome");
$categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

$stmt_locais = $pdo->query("SELECT * FROM locais ORDER BY nome");
$locais = $stmt_locais->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Item</h1>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Voltar ao Stock</a>
        <form method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" name="nome" id="nome" value="<?php echo htmlspecialchars($item['nome']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="4" required><?php echo htmlspecialchars($item['descricao'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" name="stock" id="stock" value="<?php echo htmlspecialchars($item['stock']); ?>" min="0" required>
            </div>
            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoria</label>
                <select name="categoria_id" id="categoria_id" class="form-select" required>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $item['categoria_id'] == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="local_id" class="form-label">Local</label>
                <select name="local_id" id="local_id" class="form-select" required>
                    <?php foreach ($locais as $local): ?>
                        <option value="<?php echo $local['id']; ?>" <?php echo $item['local_id'] == $local['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($local['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Alterações</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>