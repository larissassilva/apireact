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
// Handle preflight OPTIONS request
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

$id = $data['id'] ?? '';
$nome = $data['nome'] ?? '';
$email = $data['email'] ?? '';
$senha = $data['senha'] ?? '';
$cpf = $data['cpf'] ?? ''; // Opcional

// Validação básica
if (empty($id) || empty($nome) || empty($email) || empty($senha)) {
    echo json_encode(array("success" => false, "message" => "Todos os campos são obrigatórios"));
    exit;
}

try {
    // Prepara a query de atualização
    $sql = "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, cpf = :cpf WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Bind dos parâmetros
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':cpf', $cpf);

    // Executa a atualização
    $result = $stmt->execute();

    if ($result) {
        echo json_encode(array("success" => true, "message" => "Usuário atualizado com sucesso"));
    } else {
        echo json_encode(array("success" => false, "message" => "Erro ao atualizar usuário"));
    }
} catch (PDOException $e) {
    echo json_encode(array("success" => false, "message" => "Erro: " . $e->getMessage()));
}
