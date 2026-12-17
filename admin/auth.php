<?php
require_once dirname(__DIR__) . '/config/helpers.php';

function requireAdmin(): array
{
    if (empty($_SESSION['admin_user'])) {
        header('Location: login.php');
        exit;
    }
    return $_SESSION['admin_user'];
}
