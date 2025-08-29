<?php
require_once 'classes/Faculty.php';
require_once 'classes/Attendance.php';

$facultyManager = new Faculty();
$attendanceManager = new Attendance();

$allFaculty = $facultyManager->getFacultyMembers();
$allAttendance = $attendanceManager->getAttendance();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Faculty & Attendance CRUD</title>
<style>
  body { font-family: Arial, Helvetica, sans-serif; background:#f6f7fb; color:#222; margin:0; }
  .container { max-width: 960px; margin: 24px auto; background:#fff; padding: 16px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
  h1 { margin: 0 0 16px; font-size: 22px; }
  h2 { margin: 24px 0 12px; font-size: 18px; }
  form p { margin: 8px 0; }
  input, select { padding: 8px; border:1px solid #ccc; border-radius: 4px; }
  input[type="submit"] { cursor: pointer; background:#2563eb; color:#fff; border:0; padding: 8px 12px; border-radius: 4px; }
  input[type="submit"]:hover { background:#1e3fa9; }
  table { border-collapse: collapse; width: 100%; margin-top: 12px; background:#fff; }
  table, th, td { border:1px solid #e5e7eb; }
  th { background:#f3f4f6; text-align: left; }
  th, td { padding: 10px; }
  a { color:#2563eb; text-decoration:none; margin-right:8px; }
  a:hover { text-decoration:underline; }
  .grid { display:grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .card { border:1px solid #e5e7eb; border-radius: 8px; padding: 12px; background:#fff; }
  @media (max-width: 800px) { .grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<div class="container">
  <h1>Faculty & Attendance CRUD</h1>

  <div class="grid">
    <div class="card">
      <h2>Add Faculty</h2>
      <form action="handleforms.php" method="POST">
        <p>
          <label>Name</label><br>
          <input type="text" name="name" required>
        </p>
        <p>
          <label>Department</label><br>
          <input type="text" name="department" required>
        </p>
        <input type="submit" name="createFacultyBtn" value="Add Faculty">
      </form>
    </div>

    <div class="card">
      <h2>Mark Attendance</h2>
      <form action="handleforms.php" method="POST">
        <p>
          <label>Faculty</label><br>
          <select name="faculty_id" required>
            <?php foreach ($allFaculty as $f): ?>
              <option value="<?= $f['id']; ?>"><?= htmlspecialchars($f['name']); ?> (<?= htmlspecialchars($f['department']); ?>)</option>
            <?php endforeach; ?>
          </select>
        </p>
        <p>
          <label>Date</label><br>
          <input type="date" name="date" required>
        </p>
        <p>
          <label>Status</label><br>
          <select name="status" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Late">Late</option>
          </select>
        </p>
        <input type="submit" name="createAttendanceBtn" value="Mark Attendance">
      </form>
    </div>
  </div>

  <h2>Faculty List</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Department</th>
      <th>Created</th>
      <th>Updated</th>
      <th>Action</th>
    </tr>
    <?php foreach ($allFaculty as $f): ?>
      <tr>
        <td><?= $f['id']; ?></td>
        <td><?= htmlspecialchars($f['name']); ?></td>
        <td><?= htmlspecialchars($f['department']); ?></td>
        <td><?= $f['created_at'] ?? ''; ?></td>
        <td><?= $f['updated_at'] ?? ''; ?></td>
        <td>
          <a href="edit_faculty.php?faculty_id=<?= $f['id']; ?>">Edit</a>
          <a href="delete_faculty.php?faculty_id=<?= $f['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <h2>Attendance Records</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Faculty</th>
      <th>Department</th>
      <th>Date</th>
      <th>Status</th>
      <th>Created</th>
      <th>Updated</th>
      <th>Action</th>
    </tr>
    <?php foreach ($allAttendance as $a): ?>
      <tr>
        <td><?= $a['id']; ?></td>
        <td><?= htmlspecialchars($a['name']); ?></td>
        <td><?= htmlspecialchars($a['department']); ?></td>
        <td><?= $a['date']; ?></td>
        <td><?= $a['status']; ?></td>
        <td><?= $a['created_at'] ?? ''; ?></td>
        <td><?= $a['updated_at'] ?? ''; ?></td>
        <td>
          <a href="edit_attendance.php?attendance_id=<?= $a['id']; ?>">Edit</a>
          <a href="delete_attendance.php?attendance_id=<?= $a['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

</body>
</html>
