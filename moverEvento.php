<?php
// Salva as novas datas quando o evento é arrastado ou esticado.

require_once 'conexao.php';
// Exige login
$usuario = exigirLogin();
exigirPost();

// Novas datas de início e fim
$inicio = dataBanco(campo('start'));
$fim = dataBanco(campo('end'));
// Recusa datas inválidas
if (!$inicio || !$fim || $fim < $inicio) { http_response_code(400); exit; }
// Salva o evento na nova posição
$sql = $pdo->prepare('UPDATE events SET start = ?, end = ? WHERE id = ? AND id_usuario = ?');
$sql->execute([$inicio, $fim, (int)campo('id'), $usuario]);
