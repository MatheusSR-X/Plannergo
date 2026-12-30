<?php
// Tela para criar uma conta.

// Carrega a conexão e as funções
require_once 'conexao.php';
require_once 'CLASS/usuario.php';
$u = new Usuario($pdo);
$aviso = '';
// Só roda quando o botão Cadastrar é clicado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPost();
    // Lê os campos digitados
    $nome = campo('nome');
    $email = campo('email');
    $senha = $_POST['senha'] ?? '';
    $conf = $_POST['confsenha'] ?? '';
    // Confere os campos e cria a conta
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($senha) || $senha === '') $aviso = 'Preencha todos os campos!';
    elseif ($senha !== $conf) $aviso = 'A senha e o confirmar senha não estão iguais!';
    elseif ($u->cadastrar($nome, $email, $senha)) $aviso = 'O usuário foi cadastrado com sucesso!';
    else $aviso = 'E-mail já cadastrado!';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/design.css">
</head>
<body class="principal">
<div class="cx1">
    <?php /* Logo */ ?>
    <div class="cxlogo"><img src="imagens/plannerGo1.png" class="logo" width="500" alt="PlannerGo"></div>
    <div class="cx2"><div class="cx3" align="center">
        <?php /* Formulário de cadastro */ ?>
        <form method="POST">
            <h1>Cadastre-se</h1>
            <?php /* Campo escondido de proteção */ ?>
            <input type="hidden" name="csrf" value="<?= token() ?>">
            <?php /* Campo Nome */ ?>
            <input class="input_border" type="text" name="nome" size="27" placeholder="Nome completo" required><br><br>
            <?php /* Campo E-mail */ ?>
            <input class="input_border" type="email" name="email" size="27" placeholder="E-mail" required><br><br>
            <?php /* Campo Senha */ ?>
            <input class="input_border" type="password" name="senha" size="27" placeholder="Senha" required><br><br>
            <?php /* Campo Confirmar senha */ ?>
            <input class="input_border" type="password" name="confsenha" size="27" placeholder="Confirmar senha" required><br><br>
            <?php /* Botão Cadastrar */ ?>
            <input type="submit" value="Cadastrar">
            <?php /* Botão Voltar ao login */ ?>
            <input type="button" value="Voltar" onclick="location.href='index.php'">
        </form>
    </div></div>
</div>
<?php /* Mostra o aviso */ ?>
<?php if ($aviso): ?><script>alert(<?= json_encode($aviso) ?>);</script><?php endif; ?>
</body>
</html>
