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
<title>Edit Faculty</title>
<style>
  body { font-family: Arial; }
  a { display:inline-block; margin-bottom: 12px; }
  form p { margin: 8px 0; }
  input { padding:8px; border:1px solid #ccc; border-radius:4px; }
  input[type="submit"] { cursor:pointer; background:#2563eb; color:#fff; border:0; padding:8px 12px; border-radius:4px; }
</style>
</head>
<body>
<h1>Edit Faculty</h1>
<a href="index.php">Return to home</a>

<form action="handleforms.php" method="POST">
  <p>
    <label>Name</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($record['name']); ?>" required>
  </p>
  <p>
    <label>Department</label><br>
    <input type="text" name="department" value="<?= htmlspecialchars($record['department']); ?>" required>
  </p>
  <input type="hidden" name="faculty_id" value="<?= $record['id']; ?>">
  <input type="submit" name="editFacultyBtn" value="Save">
  </form>
</body>
</html>

