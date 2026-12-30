<?php
// Liga o sistema ao banco de dados.
// Também guarda as funções usadas pelas outras páginas.

// Inicia a sessão (lembra quem está logado)
if (session_status() === PHP_SESSION_NONE) session_start();

mysqli_report(MYSQLI_REPORT_OFF);
try {
    // Conecta no banco: endereço, nome do banco, usuário e senha
    $pdo = new PDO('mysql:host=localhost;dbname=plannerGo;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Não foi possível conectar ao banco de dados.');
}

// h: deixa um texto seguro para mostrar na tela
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Barra quem não fez login
function exigirLogin() {
    if (empty($_SESSION['id_usuario'])) { header('Location: index.php'); exit; }
    return (int)$_SESSION['id_usuario'];
}

// Cria o código secreto que protege os formulários
function token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

// Só aceita envio vindo dos formulários do sistema
function exigirPost() {
    $t = $_POST['csrf'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($t) || !hash_equals(token(), $t)) {
        http_response_code(403);
        exit('Requisição inválida. Volte e recarregue a página.');
    }
}

// Pega um campo enviado, sem espaços nas pontas
function campo($nome) {
    $v = $_POST[$nome] ?? '';
    return is_string($v) ? trim($v) : '';
}

// Aceita "31/12/2026 18:00:00" e devolve no formato do banco, ou null
// Converte a data do formato brasileiro para o do banco
function dataBanco($texto) {
    $d = DateTime::createFromFormat('!d/m/Y H:i:s', $texto);
    return $d && $d->format('d/m/Y H:i:s') === $texto ? $d->format('Y-m-d H:i:s') : null;
}

// Lê e valida os campos do formulário de evento
// Junta e confere os campos do evento
function lerEvento() {
    $e = [campo('title'), campo('color'), dataBanco(campo('start')), dataBanco(campo('end')), campo('note')];
    if ($e[0] === '' || !preg_match('/^#[0-9A-Fa-f]{6}$/', $e[1]) || !$e[2] || !$e[3] || $e[3] < $e[2]) return null;
    return $e;
}

// Guarda a mensagem e volta ao calendário
function voltar($ok, $texto) {
    $tipo = $ok ? 'success' : 'danger';
    $_SESSION['msg'] = "<div class='alert alert-$tipo' role='alert'>" . h($texto) .
        "<button type='button' class='close' data-dismiss='alert' aria-label='Fechar'><span aria-hidden='true'>&times;</span></button></div>";
    header('Location: calendar.php');
    exit;
}
