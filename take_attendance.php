<?php
// take_attendance.php
$file = __DIR__ . '/students.json';
if (!file_exists($file)) {
    echo "<p>لا يوجد ملف students.json — أضف طلاباً أولاً.</p>";
    echo "<p><a href='add_student_form.html'>أضف طالب</a></p>";
    exit;
}

$students = json_decode(file_get_contents($file), true);
if (!is_array($students)) $students = [];

$today = date('Y-m-d');
$attendance_file = __DIR__ . "/attendance_{$today}.json";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (file_exists($attendance_file)) {
        echo "<p>Attendance for today has already been taken.</p>";
        exit;
    }

    $attendance = [];
    foreach ($students as $s) {
        $id = $s['student_id'];
        $status = $_POST["status_{$id}"] ?? 'absent';
        $attendance[] = [
            'student_id' => $id,
            'status' => $status
        ];
    }

    file_put_contents($attendance_file, json_encode($attendance, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    echo "<p>Attendance saved to {$attendance_file}</p>";
    echo "<p><a href='take_attendance.php'>عودة</a></p>";
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Take Attendance</title></head>
<body>
  <h2>Take Attendance for <?php echo htmlspecialchars($today); ?></h2>
  <?php if (file_exists($attendance_file)): ?>
    <p style="color:orange;">Attendance for today has already been taken.</p>
    <p><a href="<?php echo htmlspecialchars($attendance_file); ?>">عرض ملف الحضور لليوم</a></p>
  <?php else: ?>
    <form method="post" action="">
      <table border="1" cellpadding="6">
        <tr><th>student_id</th><th>name</th><th>status</th></tr>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?php echo htmlspecialchars($s['student_id']); ?></td>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td>
              <label><input type="radio" name="status_<?php echo htmlspecialchars($s['student_id']); ?>" value="present" checked> Present</label>
              <label><input type="radio" name="status_<?php echo htmlspecialchars($s['student_id']); ?>" value="absent"> Absent</label>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
      <button type="submit">Save Attendance</button>
    </form>
  <?php endif; ?>
  <p><a href="add_student_form.html">أضف طالب جديد</a></p>
</body>
</html>
