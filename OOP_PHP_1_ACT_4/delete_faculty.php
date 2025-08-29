<?php
require_once 'classes/Faculty.php';

$facultyManager = new Faculty();
$record = $facultyManager->getFacultyById($_GET['faculty_id'] ?? '');
if (!$record) { die('Faculty not found.'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Faculty</title>
<style>
  body { font-family: Arial; }
  a { display:inline-block; margin-bottom: 12px; }
  input { padding:8px; }
  input[type="submit"] { cursor:pointer; background:#dc2626; color:#fff; border:0; padding:8px 12px; border-radius:4px; }
  table, th, td { border:1px solid #000; border-collapse: collapse; }
  th, td { padding: 8px; }
  table { width:100%; }
</style>
</head>
<body>
<h1>Delete Faculty</h1>
<h3 style="color: red;">Are you sure you want to delete this faculty member?</h3>
<a href="index.php">Return to home</a>

<table>
  <tr><th>ID</th><th>Name</th><th>Department</th><th>Action</th></tr>
  <tr>
    <td><?= $record['id']; ?></td>
    <td><?= htmlspecialchars($record['name']); ?></td>
    <td><?= htmlspecialchars($record['department']); ?></td>
    <td>
      <form action="handleforms.php" method="POST" style="display:inline;">
        <input type="hidden" name="faculty_id" value="<?= $record['id']; ?>">
        <input type="submit" name="deleteFacultyBtn" value="Delete">
      </form>
    </td>
  </tr>
</table>
</body>
</html>

