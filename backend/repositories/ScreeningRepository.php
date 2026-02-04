<?php

require_once __DIR__ . '/../models/Screening.php';

class ScreeningRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /** @return Screening[] */
    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM screenings ORDER BY start_time ASC");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $screenings = [];
        foreach ($rows as $data) {
            $screening = new Screening();
            $screening->id = (int)$data['id'];
            $screening->movie_id = (int)$data['movie_id'];
            $screening->room_id = (int)$data['room_id'];
            $screening->start_time = $data['start_time'];
            $screening->created_at = $data['created_at'];
            $screenings[] = $screening;
        }

        return $screenings;
    }

    public function add(Screening $screening): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO screenings (movie_id, room_id, start_time, created_at)
            VALUES (:movie_id, :room_id, :start_time, :created_at)
        ");

        return $stmt->execute([
            ':movie_id'   => $screening->movie_id,
            ':room_id'    => $screening->room_id,
            ':start_time' => $screening->start_time,
            ':created_at' => $screening->created_at,
        ]);
    }

    public function update(Screening $screening): bool {
        $stmt = $this->pdo->prepare("
            UPDATE screenings
            SET movie_id = :movie_id, room_id = :room_id, start_time = :start_time
            WHERE id = :id
        ");

        return $stmt->execute([
            ':movie_id'   => $screening->movie_id,
            ':room_id'    => $screening->room_id,
            ':start_time' => $screening->start_time,
            ':id'         => $screening->id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM screenings WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function findById(int $id): ?Screening {
        $stmt = $this->pdo->prepare("SELECT * FROM screenings WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        $screening = new Screening();
        $screening->id = (int)$data['id'];
        $screening->movie_id = (int)$data['movie_id'];
        $screening->room_id = (int)$data['room_id'];
        $screening->start_time = $data['start_time'];
        $screening->created_at = $data['created_at'];
        return $screening;
    }

    public function existsSameSlot(int $roomId, string $startTime, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM screenings WHERE room_id = :room_id AND start_time = :start_time";
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $roomId, PDO::PARAM_INT);
        $stmt->bindValue(':start_time', $startTime, PDO::PARAM_STR);
        if ($excludeId !== null) {
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    public function hasOverlappingScreenings(int $roomId, string $startTime, int $duration, ?int $excludeId = null): bool {
        $startTs = strtotime($startTime);
        if ($startTs === false) return true;

        $endTs = $startTs + ($duration * 60);

        $startFormatted = date('Y-m-d H:i:s', $startTs);
        $endFormatted   = date('Y-m-d H:i:s', $endTs);

        $sql = "
            SELECT COUNT(*)
            FROM screenings s
            JOIN movies m ON m.id = s.movie_id
            WHERE s.room_id = :room_id
              AND s.start_time < :end_time
              AND DATE_ADD(s.start_time, INTERVAL m.duration MINUTE) > :start_time
        ";

        if ($excludeId !== null) {
            $sql .= " AND s.id != :exclude_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $roomId, PDO::PARAM_INT);
        $stmt->bindValue(':start_time', $startFormatted, PDO::PARAM_STR);
        $stmt->bindValue(':end_time', $endFormatted, PDO::PARAM_STR);

        if ($excludeId !== null) {
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }
}