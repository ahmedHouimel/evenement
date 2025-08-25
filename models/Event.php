<?php
require_once __DIR__ . '/../Config.php';

class Event {

    private $table_name = "events";

    // Ajouter un événement
    public function addEvent($category, $name, $description, $price, $duration, $date, $longitude, $latitude, $place_name, $imageUrl, $capacity) {
        $pdo = config::getConnexion();
        $sql = "INSERT INTO events (category, name, description, price, duration, date, longitude, latitude, place_name, image_url, capacity) 
                VALUES (:category, :name, :description, :price, :duration, :date, :longitude, :latitude, :place_name, :image_url, :capacity)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':category'   => $category,
            ':name'       => $name,
            ':description'=> $description,
            ':price'      => $price,
            ':duration'   => $duration,
            ':date'       => $date,
            ':longitude'  => $longitude,
            ':latitude'   => $latitude,
            ':place_name' => $place_name,
            ':image_url'  => $imageUrl,
            ':capacity'   => $capacity
        ]);
    }

    // Récupérer tous les événements
    public function getAllEvents() {
        $pdo = config::getConnexion();
        $sql = "SELECT * FROM events ORDER BY date DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer par ID
    public static function getById($id) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mettre à jour
    public function update($id, $name, $category, $description, $price, $duration, $date, $capacity, $place_name, $longitude, $latitude, $image_url) {
        $pdo = config::getConnexion();
        $query = "UPDATE events 
                  SET name=:name, category=:category, description=:description, price=:price,
                      duration=:duration, date=:date, capacity=:capacity, place_name=:place_name,
                      longitude=:longitude, latitude=:latitude, image_url=:image_url
                  WHERE id=:id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':id'         => $id,
            ':name'       => $name,
            ':category'   => $category,
            ':description'=> $description,
            ':price'      => $price,
            ':duration'   => $duration,
            ':date'       => $date,
            ':capacity'   => $capacity,
            ':place_name' => $place_name,
            ':longitude'  => $longitude,
            ':latitude'   => $latitude,
            ':image_url'  => $image_url
        ]);
    }

    // Supprimer
    public static function delete($id) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("DELETE FROM events WHERE id=?");
        $stmt->execute([$id]);
    }
}
