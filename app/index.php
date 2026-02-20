<?php
require_once __DIR__ . '/init.php';

use App\Src\Database\Connection;
use App\Src\Auth\Auth;
use App\Src\Repository\PostRepository;

$pdo = (new Connection())->getPdo();
$postRepo = new PostRepository($pdo);

$page = ($_GET['page'] ?? 1);
$limit = ($_GET['limit'] ?? 10);
if ($page < 1) { $page = 1; }
if ($limit < 1) { $limit = 10; }
if ($limit > 50) { $limit = 50; }

$totalPosts = $postRepo->countAll();
$pagesCount = ceil($totalPosts / $limit);
if ($pagesCount < 1) { $pagesCount = 1; }
if ($page > $pagesCount) { $page = $pagesCount; }

$posts = $postRepo->findPaginated($page, $limit);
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
                <h1 class="text-4xl">Wonderful blog</h1>

                <div class="flex flex-col w-full items-center justify-start space-y-4">
                    <?php foreach ($posts as $post): ?>
                        <div class="flex flex-col w-full items-center justify-start border border-gray-300 p-4">
                            <a href="/blogs/index.php?id=<?= $post['id'] ?>" class="text-2xl"><?= $post['title'] ?></a>
                            <a href="/users.php?id=<?= $post['user_id'] ?>" class="p">By <?= $post['name'] ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex flex-row w-full items-center justify-center space-x-4">
                    <?php for ($i = 1; $i <= $pagesCount; $i++): ?>
                        <?php if($i !== $page): ?>
                            <a href="/?page=<?= $i ?>&limit=<?= $limit ?>" class="text-xl underline text-gray"><?= $i ?></a>
                        <?php else: ?>
                            <p class="text-2xl font-bold text-black"><?= $i ?></p>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </div>
        </div>        
    </main>
</body>
</html>