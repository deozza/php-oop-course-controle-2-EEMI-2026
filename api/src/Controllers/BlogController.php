<?php

namespace Api\Controllers;

class BlogController extends \Api\Lib\Controller\AbstractController
{
    public function handle(\Api\Lib\Http\Request $request): \Api\Lib\Http\Response
    {
        $data = $request->getBody();
        if (!isset($data['title']) || !isset($data['content'])) {
            return new \Api\Lib\Http\Response(400, [], ['error' => 'Title and content are required']);
        }
        return new \Api\Lib\Http\Response(201, [], ['message' => 'Blog post created successfully']);
    }
}