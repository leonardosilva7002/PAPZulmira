<?php
// Conta de cliente (área reservada do site).

/** Devolve o cliente com sessão iniciada, ou null. */
function cliente_atual(): ?array
{
    static $c = false;
    if ($c !== false) return $c;
    $c = null;
    if (!empty($_SESSION['cliente'])) {
        $st = db()->prepare('SELECT * FROM clientes WHERE id = ?');
        $st->execute([$_SESSION['cliente']]);
        $linha = $st->fetch();
        // Se a palavra-passe mudou noutro lado, esta sessão deixa de valer.
        if ($linha && hash_equals(marca_password($linha['password_hash']), $_SESSION['marca'] ?? '')) {
            $c = $linha;
        } else {
            unset($_SESSION['cliente'], $_SESSION['marca']);
        }
    }
    return $c;
}

function marca_password(?string $hash): string
{
    return hash('sha256', (string)$hash);
}

function iniciar_sessao_cliente(int $id, string $hash): void
{
    session_regenerate_id(true);
    $_SESSION['cliente'] = $id;
    $_SESSION['marca'] = marca_password($hash);
}

function exigir_cliente(): array
{
    return cliente_atual() ?? ir('login.php');
}

/** Regras da palavra-passe; acrescenta as falhas a $erros. */
function validar_password(string $nova, string $confirmar, array &$erros): void
{
    if (strlen($nova) < 8 || strlen($nova) > 72) $erros[] = 'A palavra-passe deve ter entre 8 e 72 caracteres.';
    if ($nova !== $confirmar)                    $erros[] = 'A confirmação não coincide com a palavra-passe.';
}
