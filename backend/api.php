<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $dsn = "mysql:host=" . getenv('DB_HOST') . ";dbname=" . getenv('DB_NAME') . ";charset=utf8mb4";
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["erro" => "Falha ao conectar no banco"]);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    $stmt = $pdo->query("SELECT id, nome, preco, criado_em FROM produtos ORDER BY id DESC");
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($metodo === 'POST') {
    $dados = json_decode(file_get_contents("php://input"), true);
    $nome = trim($dados['nome'] ?? '');
    $preco = $dados['preco'] ?? null;

    if ($nome === '' || !is_numeric($preco)) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe nome e preco validos"]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco) VALUES (?, ?)");
    $stmt->execute([$nome, $preco]);

    http_response_code(201);
    echo json_encode([
        "id" => (int)$pdo->lastInsertId(),
        "nome" => $nome,
        "preco" => (float)$preco
    ]);
    exit;
}

http_response_code(405);
echo json_encode(["erro" => "Metodo nao permitido"]);