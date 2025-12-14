<?php

declare(strict_types=1);

namespace Examples\Api;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Examples\Api\StartData;
use Examples\Api\ResultData;

final class Controller
{
    private $response;

    public function __construct(JsonResponse $response)
    {
        $this->response = $response;
    }

    public function getStart(): JsonResponse
    {
        $data = new StartData();

        return $this->response
            ->setData(["json" => $data->jsonData(), "array" => $data->arrayData()])
            ->setStatusCode(200);
    }

    public function getResult(Request $request): JsonResponse
    {
        $input = $request->toArray();
        $mode = $input["mode"] ?? null;
        $symbol = $input["symbol"] ?? null;
        $select = $input["select"] ?? null;
        $struct_errors = $input["struct_errors"] ?? null;
        $schema = $input["data"]["schema"] ?? null;
        $data = $input["data"]["data"] ?? null;

        if ($mode === null || $symbol === null || $select === null || $schema === null || $data === null) {
            throw new \Exception("[api getResult] input data error");
        }

        $data = new ResultData($mode, $symbol, $struct_errors, $schema, $data);

        return $this->response
            ->setData(["mode" => $mode, "select" => $select, "result" => $data->getResult(), "errors" => $data->getErrors()])
            ->setStatusCode(200);
    }
}
