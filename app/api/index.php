<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Api\Router;
use App\Api\Controllers\PostController;
use App\Api\Controllers\CommentController;
use App\Api\Controllers\AuthController;
use App\Api\Controllers\ProfileController;
use App\Api\Controllers\UserController;

header('Content-Type: application/json; charset=utf-8');

session_start();

$router = new Router();

// posts
$postController = new PostController();
$router->get('/posts', [$postController, 'index']);
$router->get('/posts/{id}', [$postController, 'show']);
$router->post('/posts', [$postController, 'store']);

// comments
$commentController = new CommentController();
$router->post('/posts/{id}/comments', [$commentController, 'store']);

// auth
$authController = new AuthController();
$router->post('/register', [$authController, 'register']);
$router->post('/login', [$authController, 'login']);
$router->post('/logout', [$authController, 'logout']);

// users
$userController = new UserController();
$router->get('/users/{id}/posts', [$userController, 'posts']);

// profile
$profileController = new ProfileController();
$router->put('/profile', [$profileController, 'update']);

$router->dispatch();