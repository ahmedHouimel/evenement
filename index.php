<?php
require_once 'Controllers/EventController.php';

$action = $_GET['action'] ?? '';

$controller = new EventController();

switch ($action) {
    case 'addEvent':
        $controller->addEvent();
        break;

    case 'updateEvent':
        $controller->updateEvent();  // ✅ hedhi el nouvelle action
        break;

    case 'deleteEvent':
        $eventId = $_GET['id'] ?? null;
        if ($eventId !== null) {
            $controller->deleteEvent($eventId);  // pour supprimer b click
        } else {
            // handle missing id, e.g., show error or redirect
        }
        break;

    default:
        $controller->listEvents();
        break;
}
