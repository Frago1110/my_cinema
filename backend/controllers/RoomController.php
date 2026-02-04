<?php
require_once __DIR__ . '/../repositories/RoomRepository.php';
require_once __DIR__ . '/../models/Room.php';

class RoomController {

    private $repository;

    public function __construct(PDO $pdo)
    {
        $this->repository = new RoomRepository($pdo);
    }

    public function list()
    {
        echo json_encode($this->repository->getAll());
    }

    public function create()
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input"]);
            return;
        }

        if (!isset($data['name'], $data['capacity'], $data['type'], $data['active'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing required fields"]);
            return;
        }

        $room = new Room();
        $room->name = $data['name'];
        $room->capacity = $data['capacity'];
        $room->type = $data['type'];
        $room->active = $data['active'];

        $success = $this->repository->add($room);

        if ($success === true) {
            http_response_code(201);
            echo json_encode(["message" => "Room created successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to create room"]);
        }
    }

    public function update(int $id)
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input or missing room ID"]);
            return;
        }

        if (!isset($data['name'], $data['capacity'], $data['type'], $data['active'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing required fields"]);
            return;
        }

        $room = $this->repository->findById($id);
        if ($room === null) {
            http_response_code(404);
            echo json_encode(["error" => "Room not found"]);
            return;
        }

        $room->name = $data['name'];
        $room->capacity = $data['capacity'];
        $room->type = $data['type'];
        $room->active = $data['active'];

        $success = $this->repository->update($room);

        if ($success === true) {
            http_response_code(200);
            echo json_encode(["message" => "Room updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to update room"]);
        }
    }

    public function delete(int $id)
    {
        $room = $this->repository->findById($id);

        if ($room === null) {
            http_response_code(404);
            echo json_encode(["error" => "Room not found"]);
            return;
        }

        if ($this->repository->hasScreenings($id)) {
            http_response_code(409);
            echo json_encode(["error" => "Cannot delete room with scheduled screenings"]);
            return;
        }

        $success = $this->repository->delete($id);

        if ($success === true) {
            http_response_code(200);
            echo json_encode(["message" => "Room deleted successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to delete room"]);
        }
    }
}