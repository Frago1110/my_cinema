<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/RoomController.php';
require_once __DIR__ . '/controllers/ScreeningController.php';
require_once __DIR__ . '/config/database.php';

$movieController = new MovieController($pdo);
$roomController = new RoomController($pdo);
$screeningController = new ScreeningController($pdo);
$method = $_SERVER['REQUEST_METHOD'];
$request = $_GET['action'] ?? '';

switch ($request) {

    // Movie 

    case 'list_movies':
        if ($method !== 'GET') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $movieController->list();
        exit;

    case 'create_movie':
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $movieController->create();
        exit;

    case 'update_movie':
        if ($method !== 'PUT') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if ($id === null || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid or missing movie ID"]);
            exit;
        }
        $movieController->update((int)$id);
        exit;

    case 'delete_movie':
        if ($method !== 'DELETE') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if ($id === null || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid or missing movie ID"]);
            exit;
        }
        $movieController->delete((int)$id);
        exit;


    // Room     

    case 'list_rooms':
        if ($method !== 'GET') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $roomController->list();
        exit;

    case 'create_room':
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $roomController->create();
        exit;

    case 'delete_room':
        if ($method !== 'DELETE') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if ($id === null || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid or missing room ID"]);
            exit;
        }
        $roomController->delete((int)$id);
        exit;

    case 'update_room':
        if ($method !== 'PUT') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if ($id === null || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid or missing room ID"]);
            exit;
        }
        $roomController->update((int)$id);
        exit;

    // Screening

    case 'list_screenings':
        if ($method !== 'GET') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $screeningController->list();
        exit;

    case 'create_screening':
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $screeningController->create();
        exit;

    case 'update_screening':
        if ($method !== 'PUT') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if ($id === null || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid or missing screening ID"]);
            exit;
        }
        $screeningController->update((int)$id);
        exit;

    case 'delete_screening':
        if ($method !== 'DELETE') {
            http_response_code(405);
            echo json_encode(["error" => "Invalid HTTP method"]);
            exit;
        }
        $id = $_GET['id'] ?? null;
        if ($id === null || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid or missing screening ID"]);
            exit;
        }
        $screeningController->delete((int)$id);
        exit;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Action not found"]);
        exit;
}
