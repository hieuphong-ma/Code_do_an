<?php
require_once __DIR__ . '/../config/app.php';
if (!is_post()) redirect('index.php');
csrf_check();
AuthController::logout();
