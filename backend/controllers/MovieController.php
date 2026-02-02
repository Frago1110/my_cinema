<?php
require_once __DIR__.'/../repositories/MovieRepository.php';
require_once __DIR__.'/../models/Movie.php';

class MovieController{
    private $repository;

    public function __construct(PDO $pdo){
        $this->repository=new MovieRepository($pdo);
    }

    public function list(){
        echo json_encode($this->repository->getAll());
    }

    public function create(){

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input"]);
            return;
        }

        if (!isset($data['title'], $data['description'], $data['duration'], $data['release_year'], $data['genre'], $data['director'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing required fields"]);
            return;
        }
        $movie = new Movie();
        $movie->title = $data['title'];
        $movie->description = $data['description'];
        $movie->duration = $data['duration'];
        $movie->release_year = $data['release_year'];
        $movie->genre = $data['genre'];
        $movie->director = $data['director'];

        $success = $this->repository->add($movie);


        if ($success === true) {
            http_response_code(201);
            echo json_encode(["message" => "Movie created successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to create movie"]);
        }

    }
}