<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/config/database.php';

$controller = new MovieController($pdo);
$method = $_SERVER['REQUEST_METHOD'];
$request = $_GET['action'] ?? '';

switch ($request) {
    case 'list_movies':
        if ($method !== 'GET') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $controller->list();
        exit;

    case 'create_movie':
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $controller->create();
        exit;

    case 'update_movie':
        if ($method !== 'PUT') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $controller->update();
        exit;

    case 'delete_movie':
        if ($method !== 'DELETE') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $controller->delete();
        exit;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Action not found"]);
        exit;
}
