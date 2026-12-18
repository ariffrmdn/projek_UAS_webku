<?php
class Database
{
    private $db;
    private $servername = "localhost";
    private $port = "3306";
    private $username = "root";
    private $password = "";
    private $dbname = "webku";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host={$this->servername};port={$this->port};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Koneksi database gagal. Pastikan MySQL aktif dan database webku_pdo sudah dibuat.");
        }
    }

    public function sql($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function get($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function execute($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function insert($table, $data = [])
    {
        if (!$data) return false;
        $columns = array_keys($data);
        $quotedColumns = array_map(fn($col) => "`$col`", $columns);
        $placeholders = implode(", ", array_fill(0, count($columns), "?"));
        $sql = "INSERT INTO `$table` (" . implode(", ", $quotedColumns) . ") VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(array_values($data));
    }

    public function getWhere($table, $where = [])
    {
        if (!$where) return $this->sql("SELECT * FROM `$table`");
        $parts = [];
        $values = [];
        foreach ($where as $key => $value) {
            $parts[] = "`$key` = ?";
            $values[] = $value;
        }
        return $this->sql("SELECT * FROM `$table` WHERE " . implode(" AND ", $parts), $values);
    }
}
