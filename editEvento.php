<?php
// Salva as alterações de um evento.

require_once 'conexao.php';
// Exige login
$usuario = exigirLogin();
// Confere a origem do envio
exigirPost();

// Lê os campos do evento
$e = lerEvento();
// Se algo estiver errado, avisa e para
if (!$e) voltar(false, 'Erro ao editar o evento. Confira nome, categoria e datas.');
// Prepara a alteração, só do próprio usuário
$sql = $pdo->prepare('UPDATE events SET title = ?, color = ?, start = ?, end = ?, note = ? WHERE id = ? AND id_usuario = ?');
// Salva as alterações
$sql->execute(array_merge($e, [(int)campo("id"), $usuario]));
// Volta com mensagem de sucesso
voltar(true, 'O evento foi editado com sucesso!');
