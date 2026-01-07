<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

include 'conexao.php';
include 'Auth.php';

$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'] ?? '';
$senha = $data['senha'] ?? '';

if (empty($email) || empty($senha)) {
    echo json_encode(['success' => false, 'message' => 'Email e senha são obrigatórios']);
    exit;
}

// Verifica usuário no banco
$sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':email', $email);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Aqui você deve usar password_verify se as senhas estiverem hashadas
// Exemplo: if ($user && password_verify($senha, $user['senha'])) {
// Para este exemplo, comparamos texto puro conforme percebido no código original do usuário (o que NÃO é recomendado)
if ($user && $user['senha'] === $senha) {
    // Gera token
    $payload = [
        'id' => $user['id'],
        'email' => $user['email'],
        'exp' => time() + (60 * 60 * 24) // 24 horas de validade
    ];

    $token = Auth::generateToken($payload);

    // Remove a senha do retorno
    unset($user['senha']);

    echo json_encode([
        'success' => true,
        'message' => 'Login realizado com sucesso',
        'token' => $token,
        'user' => $user
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Credenciais inválidas']);
}
