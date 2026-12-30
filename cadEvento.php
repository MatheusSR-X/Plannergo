<?php
// Grava no banco um evento novo.
// Não tem tela: recebe o formulário e volta ao calendário.

require_once 'conexao.php';
// Exige login
$usuario = exigirLogin();
// Confere a origem do envio
exigirPost();

// Lê os campos do evento
$e = lerEvento();
// Se algo estiver errado, avisa e para
if (!$e) voltar(false, 'Erro ao cadastrar o evento. Confira nome, categoria e datas.');
// Prepara a gravação
$sql = $pdo->prepare('INSERT INTO events (title, color, start, end, note, id_usuario) VALUES (?, ?, ?, ?, ?, ?)');
// Grava o evento para este usuário
$sql->execute(array_merge($e, [$usuario]));
// Volta com mensagem de sucesso
voltar(true, 'O evento foi cadastrado com sucesso!');
