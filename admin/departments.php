<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../classes/Department.php';
$departmentModel = new Department();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            if (empty($name)) {
                $error = "Department name is required.";
            } else {
                if ($departmentModel->create($name, $description)) {
                    $success = "Department created successfully.";
                } else {
                    $error = "Failed to create department.";
                }
            }
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            if ($departmentModel->delete($_POST['id'])) {
                $success = "Department deleted successfully.";
            } else {
                $error = "Failed to delete department.";
            }
        }
    }
}

$departments = $departmentModel->getAll();
require_once '../includes/header.php';
?>
<div class="card">
    <h2>Manage Departments</h2>
    
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <div class="card" style="margin-bottom: 30px;">
        <h3>Add New Department</h3>
        <form method="POST" action="departments.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Department</button>
        </form>
    </div>

    <h3>Existing Departments</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departments as $dept): ?>
            <tr>
                <td><?php echo htmlspecialchars($dept['id']); ?></td>
                <td><?php echo htmlspecialchars($dept['name']); ?></td>
                <td><?php echo htmlspecialchars($dept['description']); ?></td>
                <td>
                    <form method="POST" action="departments.php" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($dept['id']); ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($departments)): ?>
                <tr><td colspan="4">No departments found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>
