<?php
require_once 'classes/Faculty.php';
require_once 'classes/Attendance.php';

$facultyManager = new Faculty();
$attendanceManager = new Attendance();

if (isset($_POST['createFacultyBtn'])) {
    $name = $_POST['name'] ?? '';
    $department = $_POST['department'] ?? '';
    $facultyManager->createFaculty($name, $department);
    header("Location: index.php");
    exit;
}

if (isset($_POST['editFacultyBtn'])) {
    $id = $_POST['faculty_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $department = $_POST['department'] ?? '';
    $facultyManager->updateFaculty($id, $name, $department);
    header("Location: index.php");
    exit;
}

if (isset($_POST['deleteFacultyBtn'])) {
    $id = $_POST['faculty_id'] ?? '';
    $facultyManager->deleteFaculty($id);
    header("Location: index.php");
    exit;
}

if (isset($_POST['createAttendanceBtn'])) {
    $faculty_id = $_POST['faculty_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $status = $_POST['status'] ?? '';
    $attendanceManager->createAttendance($faculty_id, $date, $status);
    header("Location: index.php");
    exit;
}

if (isset($_POST['editAttendanceBtn'])) {
    $id = $_POST['attendance_id'] ?? '';
    $faculty_id = $_POST['faculty_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $status = $_POST['status'] ?? '';
    $attendanceManager->updateAttendance($id, $faculty_id, $date, $status);
    header("Location: index.php");
    exit;
}

if (isset($_POST['deleteAttendanceBtn'])) {
    $id = $_POST['attendance_id'] ?? '';
    $attendanceManager->deleteAttendance($id);
    header("Location: index.php");
    exit;
}
