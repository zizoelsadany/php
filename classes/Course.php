<?php
require_once __DIR__ . '/Model.php';

class Course extends Model {
    protected $table = 'courses';

    public function create($name, $code, $description, $department_id) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, code, description, department_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $code, $description, $department_id]);
    }

    public function update($id, $name, $code, $description, $department_id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, code = ?, description = ?, department_id = ? WHERE id = ?");
        return $stmt->execute([$name, $code, $description, $department_id, $id]);
    }

    public function getWithDepartment() {
        $stmt = $this->db->prepare("
            SELECT c.*, d.name as department_name 
            FROM {$this->table} c 
            JOIN departments d ON c.department_id = d.id
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getByDepartment($department_id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE department_id = ?");
        $stmt->execute([$department_id]);
        return $stmt->fetchAll();
    }
}
?>
