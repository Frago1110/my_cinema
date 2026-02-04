<?php

require_once __DIR__ . '/../models/Screening.php';
require_once __DIR__ . '/../repositories/ScreeningRepository.php';
require_once __DIR__ . '/../repositories/MovieRepository.php';
require_once __DIR__ . '/../repositories/RoomRepository.php';
require_once __DIR__ . '/../services/ScreeningService.php';

class ScreeningController {
    private ScreeningRepository $repository;
    private ScreeningService $service;

    public function __construct(PDO $pdo) {
        $this->repository = new ScreeningRepository($pdo);
        $this->service = new ScreeningService(
            new MovieRepository($pdo),
            new RoomRepository($pdo),
            $this->repository
        );
    }

    public function list(): void {
        http_response_code(200);
        echo json_encode($this->service->listScreenings());
    }

    public function create(): void {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input"]);
            return;
        }

        if (!isset($data['movie_id'], $data['room_id'], $data['start_time'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing required fields"]);
            return;
        }

        if (!is_numeric($data['movie_id']) || !is_numeric($data['room_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "movie_id and room_id must be numeric"]);
            return;
        }

        $movieId = (int)$data['movie_id'];
        $roomId  = (int)$data['room_id'];

        if ($movieId <= 0 || $roomId <= 0) {
            http_response_code(400);
            echo json_encode(["error" => "movie_id and room_id must be positive integers"]);
            return;
        }

        if (strtotime($data['start_time']) === false) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid start_time format"]);
            return;
        }

        $screening = new Screening();
        $screening->movie_id = $movieId;
        $screening->room_id = $roomId;
        $screening->start_time = $data['start_time'];

        $result = $this->service->create($screening);

        http_response_code($result['status'] ?? 500);
        echo json_encode($result);
    }

    public function update(int $id): void {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input"]);
            return;
        }

        $screeningData = new Screening();

        if (isset($data['movie_id'])) {
            if (!is_numeric($data['movie_id']) || (int)$data['movie_id'] <= 0) {
                http_response_code(400);
                echo json_encode(["error" => "movie_id must be a positive integer"]);
                return;
            }
            $screeningData->movie_id = (int)$data['movie_id'];
        }

        if (isset($data['room_id'])) {
            if (!is_numeric($data['room_id']) || (int)$data['room_id'] <= 0) {
                http_response_code(400);
                echo json_encode(["error" => "room_id must be a positive integer"]);
                return;
            }
            $screeningData->room_id = (int)$data['room_id'];
        }

        if (isset($data['start_time'])) {
            if (strtotime($data['start_time']) === false) {
                http_response_code(400);
                echo json_encode(["error" => "Invalid start_time format"]);
                return;
            }
            $screeningData->start_time = $data['start_time'];
        }

        $result = $this->service->update($id, $screeningData);

        http_response_code($result['status'] ?? 500);
        echo json_encode($result);
    }

    public function delete(int $id): void {
        $result = $this->service->deleteScreening($id);

        http_response_code($result['status'] ?? 500);
        echo json_encode($result);
    }
}