<?php
// Sessão própria do site.
session_name('gymmanager_site');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/cliente.php';

try {
    db();
} catch (PDOException $ex) {
    http_response_code(503);
    exit('<!DOCTYPE html><meta charset="utf-8"><title>Indisponível</title>'
       . '<p style="font:16px sans-serif;padding:2rem">O site está temporariamente indisponível. Tenta novamente dentro de instantes.</p>');
}
