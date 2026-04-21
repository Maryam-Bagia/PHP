<?php
require_once __DIR__ . '/../models/Contact.php';

$contact = new Contact();

$action = $_GET['action'] ?? 'index';

switch ($action) {

    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $contact->insert($_POST['name'], $_POST['email'], $_POST['phone']);
            header("Location: index.php");
        }
        include __DIR__ . '/../views/add.php';
        break;

    case 'delete':
        $contact->delete($_GET['id']);
        header("location: /../index.php");
        break;

    case 'edit':
        $data = $contact->getById($_GET['id']);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $contact->update($_GET['id'], $_POST['name'], $_POST['email'], $_POST['phone']);
            header("Location: index.php");
        }
        include 'views/edit.php';
        break;

    case 'search':
        $result = $contact->search($_GET['keyword']);
        include 'views/index.php';
        break;

    default:
        $result = $contact->getAll();
        include 'views/index.php';
}
?>