<?php
require __DIR__ . '/includes/init.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    unset($_SESSION['cliente'], $_SESSION['marca']);
    session_regenerate_id(true);
}
ir('index.php');
