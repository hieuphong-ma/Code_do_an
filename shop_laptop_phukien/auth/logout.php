
<?php
session_start();

unset($_SESSION['user']);

session_regenerate_id(true);

header('Location: /shop_laptop_phukien/index.php');
exit;
