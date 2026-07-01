<?php
require_once dirname(__DIR__) . '/config/config.php';

// Si ya tiene sesión iniciada va al dashboard, si no al login
if (auth_check()) {
    redirect(BASE_URL . '/admin/dashboard.php');
} else {
    redirect(BASE_URL . '/admin/login.php');
}
