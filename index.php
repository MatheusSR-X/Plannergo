<?php
// Tela de login: a primeira página do sistema.
// A pessoa digita e-mail e senha para entrar.

// Carrega a conexão e as funções
require_once 'conexao.php';
require_once 'CLASS/usuario.php';
// Prepara as ações de usuário
$u = new Usuario($pdo);
$aviso = '';
// Só roda quando o botão Entrar é clicado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPost();
    // E-mail digitado
    $email = campo('email');
    // Senha digitada
    $senha = $_POST['senha'] ?? '';
    // Confere, faz o login ou monta o aviso
    if ($email === '' || !is_string($senha) || $senha === '') $aviso = 'Preencha todos os campos!';
    elseif ($u->logar($email, $senha)) { header('Location: calendar.php'); exit; }
    else $aviso = 'Email e/ou senha estão incorretos!';
}
?>
<?php /* Começo da página */ ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <?php /* Arquivo de visual */ ?>
    <link rel="stylesheet" href="css/design.css">
</head>
<body class="principal">
<div class="cx1">
    <?php /* Logo */ ?>
    <div class="cxlogo"><img src="imagens/plannerGo1.png" class="logo" width="500" alt="PlannerGo"></div>
    <div class="cx2"><div class="cx3" align="center">
        <h1>Login</h1>
        <?php /* Formulário de login */ ?>
        <form method="POST">
            <?php /* Campo escondido de proteção */ ?>
            <input type="hidden" name="csrf" value="<?= token() ?>">
            <?php /* Campo E-mail */ ?>
            <input class="input_border" type="email" name="email" size="27" placeholder="exemplo@gmail.com" required><br><br>
            <?php /* Campo Senha */ ?>
            <input class="input_border" type="password" name="senha" size="27" placeholder="*********" required><br><br>
            <?php /* Botão Entrar */ ?>
            <input type="submit" value="Entrar"><br><br>
            <?php /* Link para o cadastro */ ?>
            <a href="cadastro.php">Ainda não é cadastrado? <strong>Cadastre-se!</strong></a>
        </form>
    </div></div>
</div>
<?php /* Mostra o aviso em uma janelinha */ ?>
<?php if ($aviso): ?><script>alert(<?= json_encode($aviso) ?>);</script><?php endif; ?>
</body>
</html>
