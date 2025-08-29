<?php
require_once 'Database.php';

class Faculty extends Database {
    protected $table = 'faculty';

    public function createFaculty($name, $department) {
        $data = ['name' => $name, 'department' => $department, 'created_at' => date('Y-m-d H:i:s')];
        return $this->insert($this->table, $data);
    }

    public function getFacultyMembers() {
        return $this->selectAll($this->table);
    }

    public function getFacultyById($id) {
        return $this->selectOne($this->table, 'id = :id', ['id' => $id]);
    }

    public function updateFaculty($id, $name, $department) {
        $data = ['name' => $name, 'department' => $department, 'updated_at' => date('Y-m-d H:i:s')];
        return $this->update($this->table, $data, 'id = :id', ['id' => $id]);
    }

    public function deleteFaculty($id) {
        return $this->delete($this->table, 'id = :id', ['id' => $id]);
    }
}

