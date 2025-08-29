<?php
require_once 'classes/Attendance.php';
require_once 'classes/Faculty.php';

$attendanceManager = new Attendance();
$facultyManager = new Faculty();

$record = $attendanceManager->getAttendanceById($_GET['attendance_id'] ?? '');
if (!$record) { die('Attendance record not found.'); }

$faculty = $facultyManager->getFacultyById($record['faculty_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Attendance</title>
<style>
  input { padding: 8px; }
  table, th, td { border:1px solid #000; border-collapse: collapse; }
  th, td { padding: 8px; }
  body { font-family: Arial; }
  a { display:inline-block; margin-bottom: 12px; }
  input[type="submit"] { cursor: pointer; background:#dc2626; color:#fff; border:0; padding:8px 12px; border-radius:4px; }
  table { width:100%; }
</style>
</head>
<body>
<h1>Delete Attendance</h1>
<h3 style="color: red;">Are you sure you want to delete this attendance record?</h3>
<a href="index.php">Return to home</a>

<table>
  <tr><th>ID</th><th>Faculty</th><th>Department</th><th>Date</th><th>Status</th><th>Action</th></tr>
  <tr>
    <td><?= $record['id']; ?></td>
    <td><?= htmlspecialchars($faculty['name']); ?></td>
    <td><?= htmlspecialchars($faculty['department']); ?></td>
    <td><?= $record['date']; ?></td>
    <td><?= $record['status']; ?></td>
    <td>
      <form action="handleforms.php" method="POST" style="display:inline;">
        <input type="hidden" name="attendance_id" value="<?= $record['id']; ?>">
        <input type="submit" name="deleteAttendanceBtn" value="Delete">
      </form>
    </td>
  </tr>
</table>
</body>
</html>

