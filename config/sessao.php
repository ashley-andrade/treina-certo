<?php
require_once __DIR__ . '/config.php';

// Inicia a sessao (o "cracha" do usuario logado)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redireciona para o login se ninguem estiver logado
function exigirLogin()
{
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

// Exige que o perfil logado esteja na lista permitida
function exigirPerfil(array $perfis)
{
    exigirLogin();

    if (!in_array($_SESSION['perfil'], $perfis)) {
        die('Acesso negado: seu perfil nao tem permissao para esta pagina.');
    }
}

// Diz se o perfil logado esta na lista (usado para esconder botoes)
function temPerfil(array $perfis)
{
    return isset($_SESSION['perfil']) && in_array($_SESSION['perfil'], $perfis);
}

// Dados do usuario logado
function perfilLogado()
{
    return $_SESSION['perfil'] ?? '';
}

function nomeLogado()
{
    return $_SESSION['nome'] ?? '';
}
