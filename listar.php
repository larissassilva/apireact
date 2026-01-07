<?php
// Limpa o cache do opcache (se estiver ativado)
if (function_exists('opcache_reset')) {
    opcache_reset();
}

// 1. Ajuste nos Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=utf-8');

// 2. Verificação do Método
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array("success" => false, "result" => "Método não permitido. Utilize POST."));
    exit;
}

include 'conexao.php';
include 'Auth.php';

// 3. Verificação do Token
Auth::check();

$sql = "SELECT * FROM usuarios order by id desc";
$stmt = $pdo->query($sql);

$res = $stmt->fetchAll(PDO::FETCH_ASSOC);
$dados = array();

for ($i = 0; $i < count($res); $i++) {
    $dados[] = array(
        "id" => $res[$i]['id'],
        "cpf" => $res[$i]['cpf'],
        "nome" => $res[$i]['nome'],
        "email" => $res[$i]['email'],
        "senha" => $res[$i]['senha'] // Considere não retornar a senha aqui por segurança
    );
}

if (count($res) > 0) {
    $result = json_encode(array("success" => true, "result" => $dados));
} else {
    $result = json_encode(array("success" => false, "result" => "0"));
}
echo $result;
