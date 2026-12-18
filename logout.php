<?php
require 'config/sessao.php';

// Apaga os dados da sessao e volta para o login
$_SESSION = array();
session_destroy();

header('Location: login.php');
exit;
