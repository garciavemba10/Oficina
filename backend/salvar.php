<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Método não permitido.']);
    exit;
}

// 1. Recolha e limpeza dos dados
$nome      = trim($_POST['nome'] ?? '');
$telefone  = trim($_POST['telefone'] ?? '');
$marca     = trim($_POST['marca'] ?? '');
$modelo    = trim($_POST['modelo'] ?? '');
$ano       = !empty($_POST['ano']) ? (int)$_POST['ano'] : null;
$km        = !empty($_POST['km']) ? (int)$_POST['km'] : null;
$servico   = !empty($_POST['servico']) ? trim($_POST['servico']) : 'Não sei / preciso de diagnóstico';
$descricao = trim($_POST['descricao'] ?? '');

// Validação básica dos obrigatórios
if (empty($nome) || empty($telefone) || empty($marca) || empty($modelo) || empty($descricao)) {
    http_response_code(400);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Preencha todos os campos obrigatórios.']);
    exit;
}

// 2. Upload da fotografia (se enviada)
$caminhoFoto = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $pastaDestino = __DIR__ . '/uploads/';
    
    // Cria a pasta uploads automaticamente caso não exista
    if (!is_dir($pastaDestino)) {
        mkdir($pastaDestino, 0755, true);
    }

    $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (in_array($extensao, $extensoesPermitidas)) {
        // Gera um nome único para evitar substituir fotos com o mesmo nome
        $nomeArquivo = uniqid('avaria_', true) . '.' . $extensao;
        $destinoFinal = $pastaDestino . $nomeArquivo;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $destinoFinal)) {
            $caminhoFoto = 'uploads/' . $nomeArquivo;
        }
    }
}

// 3. Inserção na Base de Dados
try {
    $sql = "INSERT INTO avaliacoes 
            (nome, telefone, marca_veiculo, modelo_veiculo, ano, quilometragem, servico, descricao_problema, foto_avaria) 
            VALUES 
            (:nome, :telefone, :marca, :modelo, :ano, :km, :servico, :descricao, :foto)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'      => $nome,
        ':telefone'  => $telefone,
        ':marca'     => $marca,
        ':modelo'    => $modelo,
        ':ano'       => $ano,
        ':km'        => $km,
        ':servico'   => $servico,
        ':descricao' => $descricao,
        ':foto'      => $caminhoFoto
    ]);

    echo json_encode([
        'status'   => 'sucesso',
        'mensagem' => 'Avaliação registada com sucesso!',
        'id'       => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao guardar no banco de dados.']);
}
?>
