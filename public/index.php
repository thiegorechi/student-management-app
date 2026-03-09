<?php
session_start();

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Student.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';

$database = new Database();
$db = $database->connect();

$action = $_GET['action'] ?? 'login';

$authController = new AuthController($db);
$studentController = new StudentController($db);

switch ($action) {
    case 'register':
        $authController->register();
        break;
    case 'store_register':
        $authController->storeRegister();
        break;
    case 'login':
        $authController->login();
        break;
    case 'store_login':
        $authController->storeLogin();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'students':
        $studentController->index();
        break;
    case 'create_student':
        $studentController->create();
        break;
    case 'store_student':
        $studentController->store();
        break;
    case 'delete_student':
        $studentController->delete();
        break;
    default:
        $authController->login();
        break;
}