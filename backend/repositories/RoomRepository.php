<?php

require_once __DIR__ . '/../models/Room.php';

class RoomRepository{
    private $pdo;

    public function __construct(PDO $pdo){
        $this->pdo=$pdo;
    }

    public function getAll(){
        $stmt=$this->pdo->query("SELECT * FROM rooms WHERE deleted_at IS NULL");
        return $stmt->fetchAll(PDO::FETCH_CLASS,"Room");
    }

    public function add(Room $room){
        $stmt=$this->pdo->prepare("INSERT INTO rooms(name,capacity,type,active) VALUES(?,?,?,?)");
        return $stmt->execute([
            $room->name,
            $room->capacity,
            $room->type,
            $room->active
        ]);
    }

    public function update(Room $room){
        $stmt=$this->pdo->prepare("UPDATE rooms SET name=?,capacity=?,type=?,active=? WHERE id=?");
        return $stmt->execute([
            $room->name,
            $room->capacity,
            $room->type,
            $room->active,
            $room->id
        ]);
    }

    public function delete(int $id): bool{
        $stmt=$this->pdo->prepare("UPDATE rooms SET deleted_at = NOW() WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function hasScreenings(int $roomId):bool{
        $stmt=$this->pdo->prepare("SELECT COUNT(*) FROM screenings WHERE room_id=?");
        $stmt->execute([$roomId]);
        $count=$stmt->fetchColumn();
        return $count > 0;
    }

    public function findById(int $id): ?Room{
        $stmt=$this->pdo->prepare("SELECT * FROM rooms WHERE id=? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS,"Room");
        $result=$stmt->fetch();
        return $result?:null;
    }
}