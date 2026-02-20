<?php 

namespace Api\Lib\Controller;

abstract class AbstractController
{
    public abstract function handle(\Api\Lib\Http\Request $request): \Api\Lib\Http\Response;
}

