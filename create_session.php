<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $group_id = $_POST['group_id'];
    $opened_by = $_POST['opened_by'];

    $pdo = getDBConnection();

    $stmt = $pdo->prepare(
        "INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status)
         VALUES (?, ?, ?, ?, 'open')"
    );

    $stmt->execute([$course_id, $group_id, date('Y-m-d'), $opened_by]);

    echo "Session created successfully! ID = " . $pdo->lastInsertId();
}
