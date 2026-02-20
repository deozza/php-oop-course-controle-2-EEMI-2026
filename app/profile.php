<?php
require_once __DIR__ . '/init.php';

use App\Src\Database\Connection;
use App\Src\Auth\Auth;
use App\Src\Repository\UserRepository;
use App\Src\Repository\PostRepository;

Auth::requireLogin();

$pdo = (new Connection())->getPdo();
$userRepo = new UserRepository($pdo);
$postRepo = new PostRepository($pdo);

$userId = Auth::id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = ($_POST['name'] ?? '');
    $email = ($_POST['email'] ?? '');
    $password = ($_POST['password'] ?? '');

    $userRepo->update($userId, $name, $email, $password);

    header('Location: /profile.php');
    exit;
}

$user = $userRepo->findById($userId);
$posts = $postRepo->findByUserId($userId);
?>

<!doctype html>
<html class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body  class="min-h-full">
    <main class="min-h-full">
        <div class="flex flex-col min-h-full w-full items-center justify-start">
            <div class="flex flex-row w-full h-24 bg-gray-900 items-center justify-center">
                <div class="w-11/12 flex flex-row items-center justify-end space-x-4">
                    <a href="/" class="text-white">Homepage</a>
                    <?php if (Auth::check()): ?>
                        <a href="/blogs/new.php" class="text-white">Create post</a>
                        <a href="/profile.php" class="text-white">Profile</a>
                        <a href="/logout.php" class="text-white">Logout</a>
                    <?php else: ?>
                        <a href="/login.php"  class="text-white">Login</a>
                        <a href="/register.php"  class="text-white">Register</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex flex-col w-11/12 items-center justify-start">
                <h1 class="text-4xl">Hello <?= $user['name'] ?></h1>

                <h2 class="text-2xl">Update your profile</h2>

                <form action="/profile.php" method="post" class="flex flex-col w-1/2 space-y-4">

                
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" value="<?= $user['name'] ?>" class="p-2 border
                    border-gray-300 rounded">
                
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= $user['email'] ?>" class="p-2 border
                    border-gray-300 rounded">
                
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="p-2 border border-gray-300 rounded">
                
                    <button type="submit" class="p-2 bg-blue-500 text-white rounded">Update</button>
                </form>

                <h2 class="text-2xl">Your posts</h2>

                <a href="/blogs/new.php" class="text-blue-500">Create a new post</a>

                <ul class="w-1/2">
                    <?php foreach ($posts as $post): ?>
                        <li class="border-b border-gray-300 p-2">
                            <a href="/blogs/index.php?id=<?= $post['id'] ?>" class="text-blue-500"><?= $post['title'] ?></a>
                            <p class="text-gray-500"><?= $post['created_at'] ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>
        </div>        
    </main>
</body>
</html>