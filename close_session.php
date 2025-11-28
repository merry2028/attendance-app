<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $session_id = $_POST['session_id'];

    $pdo = getDBConnection();

    $stmt = $pdo->prepare("UPDATE attendance_sessions SET status='closed' WHERE id=?");
    $stmt->execute([$session_id]);

    if ($stmt->rowCount() > 0) {
        echo "✅ Session closed successfully!";
    } else {
        echo "❌ No session found with this ID!";
    }
}