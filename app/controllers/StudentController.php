<?php

class StudentController {

    private $studentModel;

    public function __construct($db) {
        $this->studentModel = new Student($db);
    }

    private function checkAuth() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function index() {
        $this->checkAuth();
        $students = $this->studentModel->getAll();
        include __DIR__ . '/../views/students/index.php';
    }

    public function create() {
        $this->checkAuth();
        include __DIR__ . '/../views/students/create.php';
    }

    public function store() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_name = trim($_POST['student_name']);
            $student_id = trim($_POST['student_id']);
            $email = trim($_POST['email']);

            $this->studentModel->create($student_name, $student_id, $email);

            header('Location: index.php?action=students');
            exit;
        }
    }

    public function delete() {
        $this->checkAuth();

        if (isset($_GET['id'])) {
            $this->studentModel->delete($_GET['id']);
        }

        header('Location: index.php?action=students');
        exit;
    }
}