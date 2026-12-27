<?php
session_start();

header('Content-Type: application/json');

if (isset($_SESSION['student_id'])) {
    echo json_encode([
        "success" => true,
        "name" => $_SESSION['student_name'],
        "email" => $_SESSION['student_email']
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Student not logged in"
    ]);
}
?>