<?php
header("Content-Type: application/json; charset=utf-8");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function responder($ok, $mensagem, $extra = []) {
    echo json_encode(array_merge(["ok" => $ok, "mensagem" => $mensagem], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(false, "Método inválido.");
}

$email = strtolower(trim($_POST["email"] ?? ""));
$senha = $_POST["senha"] ?? "";

if ($email === "" || $senha === "") {
    responder(false, "Informe e-mail e senha.");
}

try {
    $conn = new mysqli("localhost", "root", "", "inclusIA");
    $conn->set_charset("utf8mb4");

    $stmt = $conn->prepare("SELECT id, nome, idade, senha_hash FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$usuario || empty($usuario["senha_hash"]) || !password_verify($senha, $usuario["senha_hash"])) {
        responder(false, "E-mail ou senha incorretos.");
    }

    $stmt = $conn->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
    $stmt->bind_param("i", $usuario["id"]);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    responder(true, "Login realizado com sucesso!", [
        "nome"  => $usuario["nome"],
        "idade" => (int) $usuario["idade"]
    ]);

} catch (mysqli_sql_exception $e) {
    responder(false, "Erro ao fazer login. Tente novamente.");
}