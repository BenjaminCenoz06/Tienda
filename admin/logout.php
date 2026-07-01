<?php
require_once dirname(__DIR__) . '/config/config.php';
auth_logout();
redirect(BASE_URL . '/admin/login.php');
