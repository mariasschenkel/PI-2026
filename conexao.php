<?php
// Conexão com o MySQL (XAMPP), usada por salvar.php e login.php.
// Se o banco "inclusIA" ou as tabelas ainda não existirem (ou forem de uma versão antiga),
// ela cria/ajusta tudo sozinha a partir do arquivo banco.sql.

ini_set("display_errors", "0"); // erros do PHP não podem sujar a resposta JSON
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

const DB_HOST = "localhost";
const DB_USER = "root";
const DB_PASS = "";
const DB_NOME = "inclusIA";

function sqlDoBanco() {
    $sql = file_get_contents(__DIR__ . "/banco.sql");
    if ($sql === false) {
        throw new RuntimeException("Arquivo banco.sql não encontrado.");
    }
    return $sql;
}

function executarSql($conn, $sql) {
    $conn->multi_query($sql);
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
}

// Deixa as tabelas prontas, mesmo que o banco já exista com uma estrutura antiga
function ajustarTabelas($conn) {
    $res = $conn->query(
        "SELECT COLUMN_NAME, COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios'"
    );
    $colunas = [];
    while ($c = $res->fetch_assoc()) {
        $colunas[$c["COLUMN_NAME"]] = $c["COLUMN_TYPE"];
    }
    $res->free();

    // tabela usuarios ainda não existe: cria tudo
    if (!$colunas) {
        executarSql($conn, sqlDoBanco());
        return;
    }

    // tabela usuarios antiga (só com nome e idade, por exemplo): acrescenta o que falta
    $alteracoes = [];
    if (!isset($colunas["email"]))        { $alteracoes[] = "ADD COLUMN email VARCHAR(255) NULL"; }
    if (!isset($colunas["senha_hash"]))   { $alteracoes[] = "ADD COLUMN senha_hash VARCHAR(255) NULL"; }
    if (!isset($colunas["criado_em"]))    { $alteracoes[] = "ADD COLUMN criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP"; }
    if (!isset($colunas["ultimo_login"])) { $alteracoes[] = "ADD COLUMN ultimo_login DATETIME NULL"; }
    if (!isset($colunas["email"]))        { $alteracoes[] = "ADD UNIQUE KEY uq_usuarios_email (email)"; }
    if ($alteracoes) {
        $conn->query("ALTER TABLE usuarios " . implode(", ", $alteracoes));
    }

    // cria as tabelas de necessidades e responsável se faltarem,
    // usando o mesmo tipo do id de usuarios (a chave estrangeira exige tipos iguais)
    $res = $conn->query(
        "SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('usuario_necessidades', 'responsaveis')"
    );
    $existentes = (int) $res->fetch_row()[0];
    $res->free();
    if ($existentes < 2) {
        $tipoId = $colunas["id"] ?? "INT UNSIGNED";
        executarSql($conn, str_replace("usuario_id INT UNSIGNED", "usuario_id " . $tipoId, sqlDoBanco()));
    }
}

function conectar() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NOME);
    } catch (mysqli_sql_exception $e) {
        if ((int) $e->getCode() !== 1049) { // 1049 = o banco ainda não existe
            throw $e;
        }
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        executarSql($conn, sqlDoBanco());
        $conn->select_db(DB_NOME);
    }
    $conn->set_charset("utf8mb4");
    ajustarTabelas($conn);
    return $conn;
}

// Transforma o erro do MySQL numa mensagem que ajuda a resolver
function mensagemDeErro($e, $padrao) {
    switch ((int) $e->getCode()) {
        case 1062:
            return "Este e-mail já está cadastrado. Faça login.";
        case 2002:
        case 2006:
            return "Não foi possível conectar ao MySQL. Verifique se o MySQL está ligado no painel do XAMPP.";
        case 1045:
            return "O MySQL recusou o usuário/senha definidos em conexao.php.";
        default:
            return $padrao;
    }
}
