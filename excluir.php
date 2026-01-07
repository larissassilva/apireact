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

$id = $data['id'] ?? '';

// Validação básica
if (empty($id)) {
    echo json_encode(array("success" => false, "message" => "ID do usuário é obrigatório"));
    exit;
}

try {
    // Prepara a query de exclusão
    $sql = "DELETE FROM usuarios WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Bind do parâmetro
    $stmt->bindParam(':id', $id);

    // Executa a exclusão
    $result = $stmt->execute();

    if ($result) {
        echo json_encode(array("success" => true, "message" => "Usuário excluído com sucesso"));
    } else {
        echo json_encode(array("success" => false, "message" => "Erro ao excluir usuário"));
    }
} catch (PDOException $e) {
    echo json_encode(array("success" => false, "message" => "Erro: " . $e->getMessage()));
}
