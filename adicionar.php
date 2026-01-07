<?php
// Limpa o cache do opcache (se estiver ativado)
if (function_exists('opcache_reset')) {
    opcache_reset();
}

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
include 'conexao.php';
include 'Auth.php';

// Verificação do Token
Auth::check();

// Recebe os dados do POST
$data = json_decode(file_get_contents('php://input'), true);

$nome = $data['nome'] ?? '';
$email = $data['email'] ?? '';
$senha = $data['senha'] ?? '';
$cpf = $data['cpf'] ?? ''; // Opcional, caso queira adicionar CPF

// Validação básica
if (empty($nome) || empty($email) || empty($senha)) {
    echo json_encode(array("success" => false, "message" => "Todos os campos são obrigatórios"));
    exit;
}

try {
    // Prepara a query de inserção
    $sql = "INSERT INTO usuarios (nome, email, senha, cpf) VALUES (:nome, :email, :senha, :cpf)";
    $stmt = $pdo->prepare($sql);

    // Bind dos parâmetros
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':cpf', $cpf);

    // Executa a inserção
    $result = $stmt->execute();

    if ($result) {
        echo json_encode(array("success" => true, "message" => "Usuário cadastrado com sucesso"));
    } else {
        echo json_encode(array("success" => false, "message" => "Erro ao cadastrar usuário"));
    }
} catch (PDOException $e) {
    echo json_encode(array("success" => false, "message" => "Erro: " . $e->getMessage()));
}
