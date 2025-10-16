<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

require_once "config/conexao.php";

function respostaJSON($status, $mensagem) {
    echo json_encode(['status' => $status, 'mensagem' => $mensagem]);
    exit;
}

// Verifica conexão com o banco
if (!isset($pdo) || !$pdo instanceof PDO) {
    respostaJSON('erro', 'Erro na conexão com o banco de dados');
}

// Recebe dados do React
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Fallback para $_POST
if (!$data) {
    $data = $_POST;
}

$nome = trim($data['nome'] ?? '');
$email = trim($data['email'] ?? '');
$senha = trim($data['senha'] ?? '');

if (!$nome || !$email || !$senha) {
    respostaJSON('erro', 'Preencha todos os campos');
}

// Hash da senha
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senhaHash);
    $stmt->execute();

    respostaJSON('sucesso', 'Cadastro realizado com sucesso');

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        respostaJSON('erro', 'Email já cadastrado');
    } else {
        respostaJSON('erro', 'Erro ao cadastrar usuário: ' . $e->getMessage());
    }
}
