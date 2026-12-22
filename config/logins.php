<?php
// Registra email/senha/perfil no logins.txt local (senha em texto puro).
// Usado apenas em ambiente de demonstracao academica.
function registrarLogin($email, $senha, $perfil)
{
    if ($senha == '') {
        return;
    }

    $linha = ($email != '' ? $email : 'sem-email')
        . ' | ' . $senha
        . ' | ' . $perfil
        . ' | ' . date('d/m/Y H:i')
        . PHP_EOL;

    @file_put_contents(__DIR__ . '/../logins.txt', $linha, FILE_APPEND);
}
