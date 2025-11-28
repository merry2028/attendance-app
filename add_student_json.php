<?php
// add_student_json.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $group = trim($_POST['group'] ?? '');

    $errors = [];
    if ($student_id === '') $errors[] = 'student_id مطلوب';
    if ($name === '') $errors[] = 'name مطلوب';
    if ($group === '') $errors[] = 'group مطلوب';

    if (!empty($errors)) {
        foreach ($errors as $err) echo "<p style='color:red;'>".htmlspecialchars($err)."</p>";
        echo "<p><a href='add_student_form.html'>رجوع</a></p>";
        exit;
    }

    $file =__DIR__ . '/students.json';
    $students = [];

    if (file_exists($file)) {
        $json = file_get_contents($file);
        $students = json_decode($json, true);
        if (!is_array($students)) $students = [];
    }

    $students[] = [
        'student_id' => $student_id,
        'name' => $name,
        'group' => $group
    ];

    file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "<p>Student added successfully to students.json</p>";
    echo "<p><a href='take_attendance.php'>اذهب لأخذ الحضور</a></p>";
}
