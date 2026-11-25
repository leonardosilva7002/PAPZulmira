<?php
// ---- Ligação à base de dados (XAMPP por defeito) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'gymmanager');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- Dados do ginásio (alterar para os dados reais) ----
define('GINASIO_NOME',     'GymManager');
define('GINASIO_MORADA',   'Rua do Exemplo, 123, 4700-000 Braga');
define('GINASIO_TELEFONE', '253 000 000');
define('GINASIO_EMAIL',    'geral@gymmanager.pt');

// Horário de funcionamento (aparece no rodapé e nos contactos)
const FUNCIONAMENTO = [
    'Segunda a sexta' => '07:00 – 22:00',
    'Sábado'          => '09:00 – 18:00',
    'Domingo'         => '09:00 – 14:00',
];
