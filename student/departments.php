<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

require_once '../classes/Department.php';
$departmentModel = new Department();
$departments = $departmentModel->getAll();

require_once '../includes/header.php';
?>
<div class="card">
    <h2>Departments</h2>
    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <?php foreach ($departments as $dept): ?>
            <div class="card" style="margin-bottom: 0;">
                <h3><?php echo htmlspecialchars($dept['name']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($dept['description'])); ?></p>
            </div>
        <?php endforeach; ?>
        <?php if(empty($departments)): ?>
            <p>No departments found.</p>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
