<?php
require_once __DIR__ . '/../Models/Event.php';

class EventController {

    public function addEvent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $event = new Event();
            $event->addEvent(
                $_POST['category'] ?? '',
                $_POST['name'] ?? '',
                $_POST['description'] ?? '',
                $_POST['price'] ?? 0,
                $_POST['duration'] ?? 0,
                $_POST['date'] ?? '',
                $_POST['longitude'] ?? '',
                $_POST['latitude'] ?? '',
                $_POST['place_name'] ?? '',
                $_POST['imageUrl'] ?? '',
                $_POST['capacity'] ?? 0
            );
            header("Location: ../../../views/back/pages/event.php?success=1");
            exit();
        }
    }

    public function listEvents() {
        $event = new Event();
        return $event->getAllEvents();
    }

    public function updateEvent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $event = new Event();
            $event->update(
                $_POST['id'],
                $_POST['name'],
                $_POST['category'],
                $_POST['description'],
                $_POST['price'],
                $_POST['duration'],
                $_POST['date'],
                $_POST['capacity'],
                $_POST['place_name'],
                $_POST['longitude'],
                $_POST['latitude'],
                $_POST['imageUrl']
            );
            echo "✅ Événement mis à jour avec succès !";
        }
    }

    public function deleteEvent($id) {
        if ($id) {
            Event::delete($id);
        }
        header('Location: index.php');
        exit;
    }
}
