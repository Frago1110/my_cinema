<?php

require_once __DIR__ . '/../models/Screening.php';

class ScreeningService {
    private ScreeningRepository $repository;
    private MovieRepository $movieRepository;
    private RoomRepository $roomRepository;

    public function __construct(
        MovieRepository $movieRepo,
        RoomRepository $roomRepo,
        ScreeningRepository $screeningRepo
    ) {
        $this->movieRepository = $movieRepo;
        $this->roomRepository = $roomRepo;
        $this->repository = $screeningRepo;
    }

    public function listScreenings(): array {
        return $this->repository->getAll();
    }

    public function create(Screening $screening): array {
        // movie existe
        $movie = $this->movieRepository->findById((int)$screening->movie_id);
        if ($movie === null) {
            return ['status' => 404, 'error' => 'Movie not found'];
        }

        // room existe
        $room = $this->roomRepository->findById((int)$screening->room_id);
        if ($room === null) {
            return ['status' => 404, 'error' => 'Room not found'];
        }

        // slot identique
        if ($this->repository->existsSameSlot((int)$screening->room_id, $screening->start_time)) {
            return ['status' => 409, 'error' => 'A screening is already scheduled in this room at the specified time'];
        }

        // overlapping
        if ($this->repository->hasOverlappingScreenings((int)$screening->room_id, $screening->start_time, (int)$movie->duration)) {
            return ['status' => 409, 'error' => 'Screening overlaps an existing screening in this room'];
        }

        if (empty($screening->created_at)) {
            $screening->created_at = date('Y-m-d H:i:s');
        }

        $ok = $this->repository->add($screening);
        if ($ok !== true) {
            return ['status' => 500, 'error' => 'Failed to create screening'];
        }

        return ['ok' => true, 'status' => 201, 'message' => 'Screening created successfully'];
    }

    public function update(int $id, Screening $screeningData): array {
        $screening = $this->repository->findById($id);
        if ($screening === null) {
            return ['status' => 404, 'error' => 'Screening not found'];
        }

        // movie final
        if ($screeningData->movie_id !== null) {
            $movie = $this->movieRepository->findById((int)$screeningData->movie_id);
            if ($movie === null) {
                return ['status' => 404, 'error' => 'Movie not found'];
            }
            $screening->movie_id = (int)$screeningData->movie_id;
        } else {
            $movie = $this->movieRepository->findById((int)$screening->movie_id);
            if ($movie === null) {
                return ['status' => 404, 'error' => 'Movie not found'];
            }
        }
        // room final
        if ($screeningData->room_id !== null) {
            $room = $this->roomRepository->findById((int)$screeningData->room_id);
            if ($room === null) {
                return ['status' => 404, 'error' => 'Room not found'];
            }
            $screening->room_id = (int)$screeningData->room_id;
        } else {
            $room = $this->roomRepository->findById((int)$screening->room_id);
            if ($room === null) {
                return ['status' => 404, 'error' => 'Room not found'];
            }
        }

        if ($screeningData->start_time !== null) {
            $screening->start_time = $screeningData->start_time;
        }

        if ($this->repository->existsSameSlot((int)$screening->room_id, $screening->start_time, $id)) {
            return ['status' => 409, 'error' => 'A screening is already scheduled in this room at the specified time'];
        }

        if ($this->repository->hasOverlappingScreenings((int)$screening->room_id, $screening->start_time, (int)$movie->duration, $id)) {
            return ['status' => 409, 'error' => 'Screening overlaps an existing screening in this room'];
        }

        $ok = $this->repository->update($screening);
        if ($ok !== true) {
            return ['status' => 500, 'error' => 'Failed to update screening'];
        }

        return ['ok' => true, 'status' => 200, 'message' => 'Screening updated successfully'];
    }

    public function deleteScreening(int $id): array {
        $screening = $this->repository->findById($id);
        if ($screening === null) {
            return ['status' => 404, 'error' => 'Screening not found'];
        }

        $ok = $this->repository->delete($id);
        if ($ok !== true) {
            return ['status' => 500, 'error' => 'Failed to delete screening'];
        }

        return ['ok' => true, 'status' => 200, 'message' => 'Screening deleted successfully'];
    }
}
