<?php

require_once __DIR__ . '/src/Database/Dsn.php';
require_once __DIR__ . '/src/Database/UserDatabase.php';
require_once __DIR__ . '/src/Database/Connection.php';

require_once __DIR__ . '/src/Auth/Session.php';
require_once __DIR__ . '/src/Auth/Auth.php';

require_once __DIR__ . '/src/Repository/PostRepository.php';
require_once __DIR__ . '/src/Repository/CommentRepository.php';
require_once __DIR__ . '/src/Repository/UserRepository.php';

\App\Src\Auth\Session::start();