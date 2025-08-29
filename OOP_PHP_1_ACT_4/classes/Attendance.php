<?php
require_once 'Database.php';

class Attendance extends Database {
    protected $table = 'attendance';

    public function createAttendance($faculty_id, $date, $status) {
        $data = [
            'faculty_id' => $faculty_id,
            'date' => $date,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->insert($this->table, $data);
    }

    public function getAttendance() {
        $sql = "SELECT a.id, a.faculty_id, f.name, f.department, a.date, a.status, a.created_at, a.updated_at
                FROM attendance a
                JOIN faculty f ON a.faculty_id = f.id
                ORDER BY a.date DESC, a.id DESC";
        return $this->fetchAllQuery($sql);
    }

    public function getAttendanceById($id) {
        return $this->selectOne($this->table, 'id = :id', ['id' => $id]);
    }

    public function getAttendanceByFacultyId($faculty_id) {
        return $this->selectAll($this->table, 'faculty_id = :faculty_id', ['faculty_id' => $faculty_id]);
    }

    public function updateAttendance($id, $faculty_id, $date, $status) {
        $data = [
            'faculty_id' => $faculty_id,
            'date' => $date,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        return $this->update($this->table, $data, 'id = :id', ['id' => $id]);
    }

    public function deleteAttendance($id) {
        return $this->delete($this->table, 'id = :id', ['id' => $id]);
    }
}
