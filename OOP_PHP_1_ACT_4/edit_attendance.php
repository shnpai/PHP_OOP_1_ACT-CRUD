<?php
require_once 'classes/Attendance.php';
require_once 'classes/Faculty.php';

$attendanceManager = new Attendance();
$facultyManager = new Faculty();

$record = $attendanceManager->getAttendanceById($_GET['attendance_id'] ?? '');
if (!$record) { die('Attendance record not found.'); }

$faculty = $facultyManager->getFacultyMembers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Attendance</title>
<style>
  input, select { padding: 8px; }
  body { font-family: Arial; }
  a { display:inline-block; margin-bottom: 12px; }
  form p { margin: 8px 0; }
  input[type="submit"] { cursor: pointer; background:#2563eb; color:#fff; border:0; padding:8px 12px; border-radius:4px; }
  select, input[type="date"] { min-width: 240px; border:1px solid #ccc; border-radius:4px; }
</style>
</head>
<body>
<h1>Edit Attendance</h1>
<a href="index.php">Return to home</a>

<form action="handleforms.php" method="POST">
  <p>
    <label>Faculty</label><br>
    <select name="faculty_id" required>
      <?php foreach ($faculty as $f): ?>
        <option value="<?= $f['id']; ?>" <?= ($f['id'] == $record['faculty_id']) ? 'selected' : ''; ?>>
          <?= htmlspecialchars($f['name']); ?> (<?= htmlspecialchars($f['department']); ?>)
        </option>
      <?php endforeach; ?>
    </select>
  </p>
  <p>
    <label>Date</label><br>
    <input type="date" name="date" value="<?= $record['date']; ?>" required>
  </p>
  <p>
    <label>Status</label><br>
    <select name="status" required>
      <option value="Present" <?= $record['status']=='Present'?'selected':''; ?>>Present</option>
      <option value="Absent" <?= $record['status']=='Absent'?'selected':''; ?>>Absent</option>
      <option value="Late" <?= $record['status']=='Late'?'selected':''; ?>>Late</option>
    </select>
  </p>
  <input type="hidden" name="attendance_id" value="<?= $record['id']; ?>">
  <input type="submit" name="editAttendanceBtn" value="Save">
</form>
</body>
</html>

