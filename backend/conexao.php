<?php
$host = 'localhost';
$dbname = 'wayama_auto_bd';
$usuario = 'root';
$senha = ''; // No XAMPP, a senha padrão do root é vazia

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro na ligação à base de dados: ' . $e->getMessage()]);
    exit;
}
?>
