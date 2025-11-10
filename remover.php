<?php
include 'config.php';

if (isset($_GET['id']) && isset($_GET['type']) && $_GET['type'] === 'barcode') {
    $barcode = trim($_GET['id']);

    try {
        // Inicia transação
        $pdo->beginTransaction();

        // Obtém todos os item_id associados ao codigo_barras
        $stmt = $pdo->prepare("SELECT id FROM itens WHERE codigo_barras = ?");
        $stmt->execute([$barcode]);
        $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($itens as $item) {
            $item_id = $item['id'];
            // Remove os movimentos associados a este item_id
            $stmt = $pdo->prepare("DELETE FROM movimentos WHERE item_id = ?");
            $stmt->execute([$item_id]);
        }

        // Remove o item (todos os registros com o codigo_barras)
        $stmt = $pdo->prepare("DELETE FROM itens WHERE codigo_barras = ?");
        $stmt->execute([$barcode]);

        // Confirma a transação
        $pdo->commit();
        header("Location: index.php?success=1");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: index.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

header("Location: index.php");
exit;
?>