<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../classes/Course.php';
require_once '../classes/Department.php';

$courseModel = new Course();
$deptModel = new Department();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $name = trim($_POST['name']);
            $code = trim($_POST['code']);
            $description = trim($_POST['description']);
            $department_id = trim($_POST['department_id']);
            
            if (empty($name) || empty($code) || empty($department_id)) {
                $error = "Name, code, and department are required.";
            } else {
                if ($courseModel->create($name, $code, $description, $department_id)) {
                    $success = "Course created successfully.";
                } else {
                    $error = "Failed to create course. Code might already exist.";
                }
            }
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            if ($courseModel->delete($_POST['id'])) {
                $success = "Course deleted successfully.";
            } else {
                $error = "Failed to delete course.";
            }
        }
    }
}

$courses = $courseModel->getWithDepartment();
// Fallback if getWithDepartment is not fully fleshed out to join properly
if (!$courses) $courses = $courseModel->getAll(); 
$departments = $deptModel->getAll();

require_once '../includes/header.php';
?>
<div class="card">
    <h2>Manage Courses</h2>
    
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <div class="card" style="margin-bottom: 30px;">
        <h3>Add New Course</h3>
        <form method="POST" action="courses.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Course Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Course Code</label>
                <input type="text" name="code" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Department</label>
                <select name="department_id" class="form-control" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo htmlspecialchars($dept['id']); ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Course</button>
        </form>
    </div>

    <h3>Existing Courses</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?php echo htmlspecialchars($course['id']); ?></td>
                    <td><?php echo htmlspecialchars($course['code']); ?></td>
                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                    <td><?php echo isset($course['department_name']) ? htmlspecialchars($course['department_name']) : htmlspecialchars($course['department_id']); ?></td>
                    <td>
                        <form method="POST" action="courses.php" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($course['id']); ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No courses found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>
