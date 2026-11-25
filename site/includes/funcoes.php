<?php
const DIAS = [1 => 'Segunda-feira', 2 => 'Terça-feira', 3 => 'Quarta-feira', 4 => 'Quinta-feira',
              5 => 'Sexta-feira', 6 => 'Sábado', 7 => 'Domingo'];
const DIAS_CURTOS = [1 => 'Seg', 2 => 'Ter', 3 => 'Qua', 4 => 'Qui', 5 => 'Sex', 6 => 'Sáb', 7 => 'Dom'];

/** Escapa texto antes de o mostrar (protege contra XSS). */
function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function preco($v): string
{
    return number_format((float)$v, 2, ',', '.') . ' €';
}

function hora(string $t): string
{
    return substr($t, 0, 5);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/** Limita pedidos repetidos do mesmo visitante (anti-spam simples). */
function muito_rapido(string $chave, int $segundos = 20): bool
{
    $agora = time();
    if (isset($_SESSION['t_' . $chave]) && $agora - $_SESSION['t_' . $chave] < $segundos) {
        return true;
    }
    $_SESSION['t_' . $chave] = $agora;
    return false;
}

function linhas(?string $texto): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$texto))));
}
