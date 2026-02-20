<?php
require_once __DIR__ . '/init.php';

use App\Src\Auth\Auth;

Auth::logout();
header('Location: /');
exit;

?>