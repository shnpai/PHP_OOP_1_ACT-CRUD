<?php
class Database {
    private $host = "localhost";
    private $dbname = "school_db";
    private $username = "root";
    private $password = "";
    protected $conn;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    public function selectAll($table, $whereClause = '', $params = []) {
        $sql = "SELECT * FROM {$table}";
        if ($whereClause) {
            $sql .= " WHERE {$whereClause}";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function selectOne($table, $whereClause, $params = []) {
        $sql = "SELECT * FROM {$table} WHERE {$whereClause} LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    public function insert($table, $data) {
        $columns = array_keys($data);
        $placeholders = array_map(function ($c) { return ':' . $c; }, $columns);
        $sql = "INSERT INTO {$table} (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->conn->prepare($sql);
        foreach ($data as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        return $stmt->execute();
    }

    public function update($table, $data, $whereClause, $whereParams = []) {
        $setParts = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = :set_{$key}";
        }
        $sql = "UPDATE {$table} SET " . implode(', ', $setParts) . " WHERE {$whereClause}";
        $stmt = $this->conn->prepare($sql);
        foreach ($data as $key => $value) {
            $stmt->bindValue(':set_' . $key, $value);
        }
        foreach ($whereParams as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        return $stmt->execute();
    }

    public function delete($table, $whereClause, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$whereClause}";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function fetchAllQuery($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
