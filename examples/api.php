<?php

\error_reporting(E_ALL & ~E_WARNING);

// composer dump-autoload
require_once(__DIR__."/../vendor/autoload.php");

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Examples\Api\Controller;

try {
    $request = new Request($_GET, $_POST, [], $_COOKIE, $_FILES, $_SERVER);
    $controller = new Controller(new JsonResponse());
    $response = null;

    $com = $request->toArray()["com"] ?? "";

    switch ($com) {
        case "start":
            $response = $controller->getStart();
            break;

        case "result":
            $response = $controller->getResult($request);
            break;
    }

    if ($response === null) {
        throw new \Exception("api error");
    }

    $response->send();
} catch (\Throwable $e) {
    $response = new JsonResponse(["message" => \get_class($e)."\n{$e->getMessage()}"], 500);
    $response->send();
}
