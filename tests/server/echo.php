<?php

declare(strict_types=1);

http_response_code(201);
echo json_encode([$_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_AUTHORIZATION'] ?? '', file_get_contents('php://input')]);
