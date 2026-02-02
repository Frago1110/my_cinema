<?php
require_once __DIR__.'/../models/Movie.php';

class MovieRepository{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo=$pdo;
    }

    /** @return Movie[] */
    public function getAll():array{
        $stmt=$this->pdo->query("SELECT * FROM movies");
        return $stmt->fetchAll(PDO::FETCH_CLASS,Movie::class);
    }

    public function add(Movie $movie):bool{
        $stmt=$this->pdo->prepare("INSERT INTO movies(title,description,duration,release_year,genre,director) VALUES(?,?,?,?,?,?)");
        return $stmt->execute([
            $movie->title,
            $movie->description,
            $movie->duration,
            $movie->release_year,
            $movie->genre,
            $movie->director
        ]);
    }

    public function update(Movie $movie):bool{
        $stmt=$this->pdo->prepare("UPDATE movies SET title=?,description=?,duration=?,release_year=?,genre=?,director=? WHERE id=?");
        return $stmt->execute([
            $movie->title,
            $movie->description,
            $movie->duration,
            $movie->release_year,
            $movie->genre,
            $movie->director,
            $movie->id
        ]);
    }

    public function delete(int $id):bool{
        $stmt=$this->pdo->prepare("DELETE FROM movies WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function findById(int $id):?Movie{
        $stmt=$this->pdo->prepare("SELECT * FROM movies WHERE id=?");
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS,Movie::class);
        $result=$stmt->fetch();
        return $result?:null;
    }
}
