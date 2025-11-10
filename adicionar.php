<?php
include 'config.php';

// Obter categorias e locais para os dropdowns
$stmt_categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome");
$categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

$stmt_locais = $pdo->query("SELECT * FROM locais ORDER BY nome");
$locais = $stmt_locais->fetchAll(PDO::FETCH_ASSOC);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barcode = trim($_POST['codigo_barras']);
    $nome_manual = trim($_POST['nome_manual']);
    $descricao_manual = trim($_POST['descricao_manual']);
    $categoria_id = $_POST['categoria_id'];
    $nova_categoria = trim($_POST['nova_categoria'] ?? '');
    $local_id = $_POST['local_id'];
    $novo_local = trim($_POST['novo_local'] ?? '');
    $stock_inicial = (int)$_POST['stock_inicial'];

    // Valida campos obrigatórios
    if (empty($barcode)) {
        $mensagem = '<div class="alert alert-danger mt-3">Código de barras é obrigatório!</div>';
    } elseif ($categoria_id === 'nova' && empty($nova_categoria)) {
        $mensagem = '<div class="alert alert-danger mt-3">Nome da nova categoria é obrigatório!</div>';
    } elseif ($local_id === 'novo' && empty($novo_local)) {
        $mensagem = '<div class="alert alert-danger mt-3">Nome do novo local é obrigatório!</div>';
    } elseif (empty($nome_manual)) {
        $mensagem = '<div class="alert alert-danger mt-3">Nome é obrigatório!</div>';
    } elseif (empty($descricao_manual)) {
        $mensagem = '<div class="alert alert-danger mt-3">Descrição é obrigatória!</div>';
    } else {
        // Verifica se o código de barras já existe
        $stmt = $pdo->prepare("SELECT * FROM itens WHERE codigo_barras = ?");
        $stmt->execute([$barcode]);
        if ($stmt->rowCount() > 0) {
            $mensagem = '<div class="alert alert-warning mt-3">Item já existe no stock!</div>';
        } else {
            // Cria nova categoria, se necessário
            if ($categoria_id === 'nova') {
                $stmt = $pdo->prepare("INSERT INTO categorias (nome) VALUES (?)");
                $stmt->execute([$nova_categoria]);
                $categoria_id = $pdo->lastInsertId();
            } else {
                $categoria_id = (int)$categoria_id;
            }

            // Cria novo local, se necessário
            if ($local_id === 'novo') {
                $stmt = $pdo->prepare("INSERT INTO locais (nome) VALUES (?)");
                $stmt->execute([$novo_local]);
                $local_id = $pdo->lastInsertId();
            } else {
                $local_id = (int)$local_id;
            }

            // Insere o item no banco
            $stmt = $pdo->prepare("INSERT INTO itens (codigo_barras, nome, descricao, stock, categoria_id, local_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$barcode, $nome_manual, $descricao_manual, $stock_inicial, $categoria_id, $local_id]);
            $mensagem = '<div class="alert alert-success mt-3">Item adicionado: ' . htmlspecialchars($nome_manual) . '<br>Descrição: ' . htmlspecialchars($descricao_manual) . '<br>Stock Inicial: ' . $stock_inicial . '<br>Local: ' . htmlspecialchars($novo_local ?: $locais[array_search($local_id, array_column($locais, 'id'))]['nome']) . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        #messageContainer {
            display: block; /* Garantir que o container seja visível */
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Adicionar Item ao Stock</h1>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Voltar ao Stock</a>
        <form method="POST">
            <div class="mb-3">
                <label for="codigo_barras" class="form-label">Código de Barras (Escanear com Datalogic)</label>
                <input type="text" class="form-control" name="codigo_barras" id="codigo_barras" autocomplete="off" autofocus required>
                <div id="barcode_feedback" class="form-text"></div>
            </div>
            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoria</label>
                <select name="categoria_id" id="categoria_id" class="form-select" required>
                    <option value="">Selecione uma categoria</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="nova">Nova Categoria</option>
                </select>
            </div>
            <div class="mb-3" id="nova_categoria_div" style="display: none;">
                <label for="nova_categoria" class="form-label">Nome da Nova Categoria</label>
                <input type="text" class="form-control" name="nova_categoria" id="nova_categoria">
            </div>
            <div class="mb-3">
                <label for="local_id" class="form-label">Local</label>
                <select name="local_id" id="local_id" class="form-select" required>
                    <option value="">Selecione um local</option>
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
            <div class="mb-3">
                <label for="nome_manual" class="form-label">Nome</label>
                <input type="text" class="form-control" name="nome_manual" id="nome_manual" required>
            </div>
            <div class="mb-3">
                <label for="descricao_manual" class="form-label">Descrição</label>
                <textarea class="form-control" name="descricao_manual" id="descricao_manual" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label for="stock_inicial" class="form-label">Stock Inicial</label>
                <input type="number" class="form-control" name="stock_inicial" id="stock_inicial" value="0" min="0" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Adicionar Item</button>
        </form>
        <div id="messageContainer" class="alert">
            <?php echo $mensagem; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('codigo_barras').focus();

        // Mostrar/esconder campo de nova categoria
        const categoriaSelect = document.getElementById('categoria_id');
        const novaCategoriaDiv = document.getElementById('nova_categoria_div');
        const novaCategoriaInput = document.getElementById('nova_categoria');
        categoriaSelect.addEventListener('change', function() {
            if (this.value === 'nova') {
                novaCategoriaDiv.style.display = 'block';
                novaCategoriaInput.setAttribute('required', 'required');
            } else {
                novaCategoriaDiv.style.display = 'none';
                novaCategoriaInput.removeAttribute('required');
            }
        });

        // Mostrar/esconder campo de novo local
        const localSelect = document.getElementById('local_id');
        const novoLocalDiv = document.getElementById('novo_local_div');
        const novoLocalInput = document.getElementById('novo_local');
        localSelect.addEventListener('change', function() {
            if (this.value === 'novo') {
                novoLocalDiv.style.display = 'block';
                novoLocalInput.setAttribute('required', 'required');
            } else {
                novoLocalDiv.style.display = 'none';
                novoLocalInput.removeAttribute('required');
            }
        });

        // Função debounce
        function debounce(func, wait) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // Consulta API ao escanear ou digitar código de barras com debounce
        const barcodeInput = document.getElementById('codigo_barras');
        const nomeInput = document.getElementById('nome_manual');
        const descricaoInput = document.getElementById('descricao_manual');
        const messageContainer = document.getElementById('messageContainer');

        const fetchBarcodeData = debounce(function() {
            const barcode = barcodeInput.value.trim();
            if (barcode.length >= 8) { // Mínimo para evitar chamadas excessivas
                fetch('api_lookup.php?barcode=' + encodeURIComponent(barcode))
                    .then(response => response.json())
                    .then(data => {
                        messageContainer.style.display = 'none';
                        messageContainer.className = 'alert';
                        console.log('Resposta da API (única):', data); // Depuração única
                        if (data.error) {
                            messageContainer.className += ' alert-warning';
                            messageContainer.textContent = data.error;
                            messageContainer.style.display = 'block';
                            nomeInput.value = '';
                            descricaoInput.value = '';
                        } else if (data.warning) {
                            messageContainer.className += ' alert-warning';
                            messageContainer.textContent = data.warning;
                            messageContainer.style.display = 'block';
                            nomeInput.value = '';
                            descricaoInput.value = '';
                        } else if (data.items && data.items.length > 0) {
                            const product = data.items[0];
                            nomeInput.value = product.title || '';
                            descricaoInput.value = product.description || '';
                        } else {
                            messageContainer.className += ' alert-warning';
                            messageContainer.textContent = 'A API não devolveu informações sobre este produto. Por favor, introduza manualmente o nome e a descrição.';
                            messageContainer.style.display = 'block';
                            nomeInput.value = '';
                            descricaoInput.value = '';
                        }
                    })
                    .catch(error => {
                        messageContainer.className += ' alert-warning';
                        messageContainer.textContent = 'Erro ao processar a requisição. Por favor, introduza manualmente o nome e a descrição.';
                        messageContainer.style.display = 'block';
                        nomeInput.value = '';
                        descricaoInput.value = '';
                        console.error('Fetch error:', error);
                    });
            } else {
                messageContainer.style.display = 'none';
                nomeInput.value = '';
                descricaoInput.value = '';
            }
        }, 300); // Atraso de 300ms

        barcodeInput.addEventListener('input', fetchBarcodeData);
        // Opcional: disparar também ao perder foco ou pressionar Enter
        barcodeInput.addEventListener('blur', fetchBarcodeData);
        barcodeInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') fetchBarcodeData();
        });

        (function() {
            const form = document.querySelector('form');
            const barcodeInput = document.getElementById('codigo_barras');
            const feedback = document.getElementById('barcode_feedback');
            let lastValue = '';
            let timer = null;


            function setState({ exists, message }) {
            // classes Bootstrap utilitárias
            feedback.className = 'form-text';
            barcodeInput.classList.remove('is-valid', 'is-invalid');


            if (exists === true) {
            feedback.textContent = message || 'Este código já existe no stock.';
            barcodeInput.classList.add('is-invalid');
            form.querySelector('[type="submit"]').disabled = true;
            } else if (exists === false) {
            feedback.textContent = message || 'Código disponível.';
            barcodeInput.classList.add('is-valid');
            form.querySelector('[type="submit"]').disabled = false;
            } else {
            feedback.textContent = '';
            form.querySelector('[type="submit"]').disabled = false;
            }
            }


            async function check(value) {
            if (!value) { setState({ exists: null, message: '' }); return; }
            try {
            const resp = await fetch('check_barcode.php?codigo_barras=' + encodeURIComponent(value), { cache: 'no-store' });
            const data = await resp.json();
            if (data && data.ok) {
            setState({ exists: !!data.exists });
            } else {
            setState({ exists: null, message: 'Não foi possível verificar agora.' });
            }
            } catch (e) {
            setState({ exists: null, message: 'Erro ao verificar.' });
            }
            }


            function onInput() {
            const value = barcodeInput.value.trim();
            if (value === lastValue) return;
            lastValue = value;
            clearTimeout(timer);
            timer = setTimeout(() => check(value), 250);
            }


            barcodeInput.addEventListener('input', onInput);
            barcodeInput.addEventListener('blur', () => check(barcodeInput.value.trim()));
            barcodeInput.addEventListener('keypress', e => { if (e.key === 'Enter') check(barcodeInput.value.trim()); });
        })();
    </script>
</body>
</html>