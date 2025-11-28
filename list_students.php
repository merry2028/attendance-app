<?php
require 'db_connect.php';
$pdo = getDBConnection();
$rows = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Students List</title></head><body>
<h2>Students (DB)</h2>
<p><a href="add_student_db_form.html">Add Student (DB)</a></p>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Fullname</th><th>Matricule</th><th>Group</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?>
  <tr>
    <td><?php echo $r['id']; ?></td>
    <td><?php echo htmlspecialchars($r['fullname']); ?></td>
    <td><?php echo htmlspecialchars($r['matricule']); ?></td>
    <td><?php echo htmlspecialchars($r['group_id']); ?></td>
    <td>
      <a href="update_student_form.php?id=<?php echo $r['id']; ?>">edit</a> |
      <a href="delete_student.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete?')">delete</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
</body></html>
