<?php
// Apaga um evento.

require_once 'conexao.php';
// Exige login
$usuario = exigirLogin();
// Confere a origem do envio
exigirPost();

// Prepara a exclusão, só do próprio usuário
$sql = $pdo->prepare('DELETE FROM events WHERE id = ? AND id_usuario = ?');
// Apaga
$sql->execute([(int)campo('id'), $usuario]);
// Volta dizendo se deu certo
voltar($sql->rowCount() > 0, $sql->rowCount() > 0 ? 'O evento foi apagado com sucesso!' : 'O evento não foi apagado.');
