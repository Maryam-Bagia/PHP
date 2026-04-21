<?php
require_once __DIR__ . '/../config/database.php';

class Contact {

    public function getAll() {
        global $conn;
        return $conn->query("SELECT * FROM contacts");
    }

    public function insert($name, $email, $phone) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        return $stmt->execute();
    }

    public function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM contacts WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getById($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM contacts WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $name, $email, $phone) {
        global $conn;
        $stmt = $conn->prepare("UPDATE contacts SET name=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $phone, $id);
        return $stmt->execute();
    }

    public function search($keyword) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM contacts WHERE name LIKE ?");
        $search = "%$keyword%";
        $stmt->bind_param("s", $search);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>