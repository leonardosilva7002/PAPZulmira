<?php
// Sessão própria do gestor (nome e cookie diferentes dos do site).
session_name('gymmanager_gestor');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
session_start();

// O gestor não deve ser indexado por motores de pesquisa nem guardado em cache.
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';

function admin_atual(): ?array { return $_SESSION['admin'] ?? null; }

function exigir_login(): void
{
    if (!admin_atual()) ir('login.php');
}

echo'<link rel="icon" type="image/png" href="../site/images/favicon.png">';