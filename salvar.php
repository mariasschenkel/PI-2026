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

$nome         = trim($_POST["nome"] ?? "");
$idade        = intval($_POST["idade"] ?? 0);
$email        = strtolower(trim($_POST["email"] ?? ""));
$senha        = $_POST["senha"] ?? "";
$necessidades = $_POST["necessidades"] ?? [];
$nomeResp     = trim($_POST["nomeResp"] ?? "");
$telResp      = trim($_POST["telResp"] ?? "");
$emailResp    = trim($_POST["emailResp"] ?? "");

if ($nome === "" || $idade < 1 || $senha === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    responder(false, "Preencha nome, idade, e-mail válido e senha.");
}

try {
    $conn = new mysqli("localhost", "root", "", "inclusIA");
    $conn->set_charset("utf8mb4");
    $conn->begin_transaction();

    // usuário (a senha é salva criptografada)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, idade, email, senha_hash) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $nome, $idade, $email, $senhaHash);
    $stmt->execute();
    $usuarioId = $conn->insert_id;
    $stmt->close();

    // necessidades marcadas
    $permitidas = ["auditiva", "visual", "motora", "intelectual", "nenhuma"];
    $stmt = $conn->prepare("INSERT INTO usuario_necessidades (usuario_id, tipo) VALUES (?, ?)");
    foreach ((array) $necessidades as $tipo) {
        if (in_array($tipo, $permitidas, true)) {
            $stmt->bind_param("is", $usuarioId, $tipo);
            $stmt->execute();
        }
    }
    $stmt->close();

    // responsável (opcional)
    if ($nomeResp !== "" || $telResp !== "" || $emailResp !== "") {
        $stmt = $conn->prepare("INSERT INTO responsaveis (usuario_id, nome, telefone, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $usuarioId, $nomeResp, $telResp, $emailResp);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();
    $conn->close();

    responder(true, "Cadastro realizado com sucesso!", ["nome" => $nome, "idade" => $idade]);

} catch (mysqli_sql_exception $e) {
    if (isset($conn)) {
        $conn->rollback();
    }
    if ($e->getCode() === 1062) {
        responder(false, "Este e-mail já está cadastrado. Faça login.");
    }
    responder(false, "Erro ao cadastrar. Tente novamente.");
}