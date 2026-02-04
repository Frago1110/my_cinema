<?php
require_once __DIR__.'/../repositories/MovieRepository.php';
require_once __DIR__.'/../models/Movie.php';

class MovieController{
    private $repository;

    public function __construct(PDO $pdo){
        $this->repository=new MovieRepository($pdo);
    }

    public function list() {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;

        if ($page < 1) $page = 1;
        if ($limit < 1) $limit = 20;
        if ($limit > 100) $limit = 100;

        $offset = ($page - 1) * $limit;

        $total = $this->repository->countAll();
        $movies = $this->repository->getPaginated($limit, $offset);

        $pages = (int) ceil($total / $limit);

        echo json_encode([
            "data" => $movies,
            "meta" => [
                "page" => $page,
                "limit" => $limit,
                "total" => $total,
                "pages" => $pages
            ]
        ]);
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

    public function update(int $id){
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input or missing movie ID"]);
            return;
        }
        
        if (!isset($data['title'], $data['description'], $data['duration'], $data['release_year'], $data['genre'], $data['director'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing required fields"]);
            return;
        }


        $movie = $this->repository->findById($id);

        if ($movie === null) {
            http_response_code(404);
            echo json_encode(["error" => "Movie not found"]);
            return;
        }

        $movie->title = $data['title'];
        $movie->description = $data['description'];
        $movie->duration = $data['duration'];
        $movie->release_year = $data['release_year'];
        $movie->genre = $data['genre'];
        $movie->director = $data['director'];

        $success = $this->repository->update($movie);

        if ($success === true) {
            http_response_code(200);
            echo json_encode(["message" => "Movie updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to update movie"]);
        }
    }

    public function delete(int $id){
        $movie = $this->repository->findById($id);

        if ($movie === null) {
            http_response_code(404);
            echo json_encode(["error" => "Movie not found"]);
            return;
        }

        if ($this->repository->hasScreenings($id)) {
            http_response_code(409);
            echo json_encode(["error" => "Cannot delete movie with existing screenings"]);
            return;
        }

        $success = $this->repository->delete($id);

        if ($success === true) {
            http_response_code(200);
            echo json_encode(["message" => "Movie deleted successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to delete movie"]);
        }
    }
}