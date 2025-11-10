<?php
$host = 'localhost';
$dbname = 'gestao_stock';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

// URL da API UPCItemDB (necessita de chave de API para o modo trial ou prod)
$api_url = 'https://api.upcitemdb.com/prod/trial/lookup?upc='; // Substitua pela chave correta se necessário
?>