<?php
require_once __DIR__ . '/Model.php';

class News extends Model {
    protected $table = 'news';

    public function create($title, $content, $created_by) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (title, content, created_by) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $content, $created_by]);
    }

    public function update($id, $title, $content) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$title, $content, $id]);
    }
    
    public function getAllWithAuthor() {
        $stmt = $this->db->prepare("
            SELECT n.*, u.name as author_name 
            FROM {$this->table} n 
            JOIN users u ON n.created_by = u.id
            ORDER BY n.published_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
