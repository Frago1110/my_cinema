<?php
class MovieRepository {
    private $pdo ;
    public function __construct () {
        global $pdo ;
        $this -> pdo = $pdo ;
    }

    public function getAll () {
        $stmt = $this -> pdo -> query (" SELECT * FROM movies ");
        return $stmt -> fetchAll ( PDO :: FETCH_CLASS , " Movie ");
    }

    public function add ( Movie $movie ) {
        $stmt = $this -> pdo -> prepare (" INSERT INTO movies ( title , description , duration ,
            release_year , genre , director ) VALUES (? , ?, ?, ?, ?, ?) ");
        $stmt -> execute ([
            $movie -> title ,
            $movie -> description ,
            $movie -> duration ,
            $movie -> release_year ,
            $movie -> genre ,
            $movie -> director
        ]) ;
    }
// Méthodes update , delete , find , etc similaires
    public function update ( Movie $movie ) {
        $stmt = $this -> pdo -> prepare (" UPDATE movies SET title = ? , description = ? , duration = ? ,
            release_year = ? , genre = ? , director = ? WHERE id = ? ");
        $stmt -> execute ([
            $movie -> title ,
            $movie -> description ,
            $movie -> duration ,
            $movie -> release_year ,
            $movie -> genre ,
            $movie -> director ,
            $movie -> id
        ]) ;
    }

    public function delete ( $id ) {
        $stmt = $this -> pdo -> prepare (" DELETE FROM movies WHERE id = ? ");
        $stmt -> execute ([$id]) ;
    }
    
    public function findById ( $id ) {
        $stmt = $this -> pdo -> prepare (" SELECT * FROM movies WHERE id = ? ");
        $stmt -> execute ([$id]) ;
        $stmt -> setFetchMode ( PDO :: FETCH_CLASS , " Movie ") ;
        return $stmt -> fetch () ;
    }
}