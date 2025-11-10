<?php
include 'config.php';

header('Content-Type: application/json');

$barcode = isset($_GET['barcode']) ? trim($_GET['barcode']) : '';

if (empty($barcode)) {
    echo json_encode(['error' => 'Código de barras não fornecido']);
    exit;
}

if (isset($api_url) && !empty($api_url)) {
    $url = $api_url . $barcode;
    // Depuração: log da URL
    error_log("Consultando API: $url");

    // Tentar com file_get_contents
    $response = @file_get_contents($url);
    if ($response !== false) {
        error_log("Resposta bruta file_get_contents: $response");
        $data = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            // Depuração: log da estrutura decodificada
            error_log("Dados decodificados: " . var_export($data, true));
            $items = [];
            if (isset($data['items']) && is_array($data['items']) && !empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    $items[] = [
                        'title' => $item['title'] ?? '',
                        'description' => $item['description'] ?? ''
                    ];
                }
                echo json_encode(['items' => $items]);
            } else {
                echo json_encode(['warning' => 'A API não devolveu itens válidos para este produto. Adicione o Nome e Descrição.']);
            }
        } else {
            error_log("Erro ao decodificar JSON: " . json_last_error_msg());
            echo json_encode(['error' => 'Erro ao decodificar a resposta da API']);
        }
    } else {
        // Tentar com cURL como fallback
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($response !== false) {
            error_log("Resposta bruta cURL: $response");
            $data = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                error_log("Dados decodificados cURL: " . var_export($data, true));
                $items = [];
                if (isset($data['items']) && is_array($data['items']) && !empty($data['items'])) {
                    foreach ($data['items'] as $item) {
                        $items[] = [
                            'title' => $item['title'] ?? '',
                            'description' => $item['description'] ?? ''
                        ];
                    }
                    echo json_encode(['items' => $items]);
                } else {
                    echo json_encode(['warning' => 'A API não devolveu itens válidos para este produto.']);
                }
            } else {
                error_log("Erro ao decodificar JSON com cURL: " . json_last_error_msg());
                echo json_encode(['error' => 'Erro ao decodificar a resposta da API com cURL']);
            }
        } else {
            error_log("Erro cURL: $curl_error");
            echo json_encode(['error' => 'Erro ao conectar à API (cURL: ' . $curl_error . ')']);
        }
    }
} else {
    echo json_encode(['error' => 'URL da API não configurada']);
}
exit;
?>