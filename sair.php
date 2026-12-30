<?php
// Encerra o login e volta à primeira página.

// Abre a sessão
session_start();
// Esvazia os dados do login
$_SESSION = [];
// Encerra a sessão
session_destroy();
// Volta para o login
header('Location: index.php');
