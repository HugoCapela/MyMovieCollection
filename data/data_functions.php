<?php

function delete($conn) {
    /*
    |--------------------------------------------------------------------------
    | ELIMINAR DADOS DA TABELA MOVIES
    |--------------------------------------------------------------------------
    */
    $conn->beginTransaction();
    try {
        $deleteQuery = "DELETE FROM movies";
        $conn->exec($deleteQuery);
        
        $dropQuery = "DROP TABLE movies";
        $conn->exec($dropQuery);
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}

function create($conn) {
    /*
    |--------------------------------------------------------------------------
    | CRIAR TABELA MOVIES
    |--------------------------------------------------------------------------
    */
    $conn->beginTransaction();
    try {
        $file = __DIR__ . '/../db/tabela_movies.sql';
        $sql = file_get_contents($file);
        $conn->exec($sql);
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}

function insert($conn) {
    /*
    |--------------------------------------------------------------------------
    | INSERIR DADOS NA TABELA MOVIES
    |--------------------------------------------------------------------------
    */
    $conn->beginTransaction();
    try {
        for ($i = 1; $i < 11; $i++) {

            $filename = "response_page" . $i . ".json";
            $json = file_get_contents('data/' . $filename);
            $data = json_decode($json, true);

            $baseUrl = "https://image.tmdb.org/t/p/w185";

            $insertQuery = "INSERT INTO movies (title, original_title, lang, overview, release_date, image_url)
                            VALUES (:title, :og_title, :lang, :overview, :rel_date, :img_url)";
            $insertStmt = $conn->prepare($insertQuery);
            
                foreach ($data['results'] as $movie) {
                    // Inserir cada filme
                    $insertStmt->execute([
                        "title" => $movie["title"],
                        "og_title" => $movie["original_title"],
                        "lang" => $movie["original_language"],
                        "overview"=> $movie["overview"],
                        "rel_date" => $movie["release_date"],
                        "img_url" => $baseUrl . $movie["poster_path"]
                    ]);
                    
                }
        }
        $conn->commit();
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        die($e->getMessage());
    }
}
?>