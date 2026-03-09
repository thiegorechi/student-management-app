<?php

class Student {

    private $conn;
    private $table = 'students';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {

        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($student_name, $student_id, $email) {

        $query = "INSERT INTO " . $this->table . "
        (student_name, student_id, email)
        VALUES
        (:student_name, :student_id, :email)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_name', $student_name);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    public function delete($id) {

        $query = "DELETE FROM " . $this->table . "
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

}