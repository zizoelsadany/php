<?php
require_once __DIR__ . '/Model.php';

class Department extends Model {
    protected $table = 'departments';

    public function create($name, $description) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, description) VALUES (?, ?)");
        return $stmt->execute([$name, $description]);
    }

    public function update($id, $name, $description) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, description = ? WHERE id = ?");
        return $stmt->execute([$name, $description, $id]);
    }
}
?>
