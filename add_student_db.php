<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $group_id = trim($_POST['group_id'] ?? '');

    if ($fullname === '' || $matricule === '') {
        die('fullname و matricule مطلوبان');
    }

    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO students (fullname, matricule, group_id) VALUES (:fullname, :matricule, :group_id)");
    try {
        $stmt->execute([
            ':fullname' => $fullname,
            ':matricule' => $matricule,
            ':group_id' => $group_id
        ]);
        echo "Student added to DB successfully. <a href='list_students.php'>عرض الطلاب</a>";
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            echo "Matricule already exists.";
        } else {
            echo "Error: " . htmlspecialchars($e->getMessage());
        }
    }
}
