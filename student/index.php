<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/header.php';
require_once '../classes/Department.php';
require_once '../classes/Course.php';
require_once '../classes/News.php';

$deptModel = new Department();
$courseModel = new Course();
$newsModel = new News();

$departments = $deptModel->getAll();
$courses = $courseModel->getAll();
$news = $newsModel->getAll();
?>
<div class="card">
    <h2>Student Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
    
    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
        <div class="card">
            <h3>Departments</h3>
            <p>Total: <?php echo count($departments); ?></p>
            <a href="departments.php" class="btn btn-primary">View</a>
        </div>
        <div class="card">
            <h3>Courses</h3>
            <p>Total: <?php echo count($courses); ?></p>
            <a href="courses.php" class="btn btn-primary">View & Enroll</a>
        </div>
        <div class="card">
            <h3>News</h3>
            <p>Total: <?php echo count($news); ?></p>
            <a href="news.php" class="btn btn-primary">Read</a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
