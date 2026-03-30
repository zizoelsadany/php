<?php
require_once __DIR__ . '/Model.php';

class Enrollment extends Model {
    protected $table = 'enrollments';

    public function enroll($student_id, $course_id) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (student_id, course_id) VALUES (?, ?)");
        try {
            return $stmt->execute([$student_id, $course_id]);
        } catch (PDOException $e) {
            return false; // e.g., duplicate enrollment
        }
    }

    public function getByStudent($student_id) {
        $stmt = $this->db->prepare("
            SELECT e.*, c.name as course_name, c.code as course_code 
            FROM {$this->table} e 
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = ?
        ");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }
    
    public function isEnrolled($student_id, $course_id) {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$student_id, $course_id]);
        return $stmt->fetch() !== false;
    }
}
?>
