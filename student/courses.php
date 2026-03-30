<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

require_once '../classes/Course.php';
require_once '../classes/Enrollment.php';

$courseModel = new Course();
$enrollmentModel = new Enrollment();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'enroll' && isset($_POST['course_id'])) {
        if ($enrollmentModel->enroll($_SESSION['user_id'], $_POST['course_id'])) {
            $success = "Successfully enrolled in the course.";
        } else {
            $error = "Failed to enroll. You might already be enrolled.";
        }
    }
}

$courses = $courseModel->getWithDepartment();
if (!$courses) $courses = $courseModel->getAll(); 

$myEnrollments = $enrollmentModel->getByStudent($_SESSION['user_id']);
$enrolledCourseIds = [];
if ($myEnrollments) {
    foreach ($myEnrollments as $enr) {
        $enrolledCourseIds[] = $enr['course_id'];
    }
}

require_once '../includes/header.php';
?>
<div class="card">
    <h2>Available Courses</h2>
    
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <table class="table" style="margin-bottom: 40px;">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Details</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?php echo htmlspecialchars($course['code']); ?></td>
                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                    <td><?php echo isset($course['department_name']) ? htmlspecialchars($course['department_name']) : htmlspecialchars($course['department_id']); ?></td>
                    <td><?php echo htmlspecialchars($course['description']); ?></td>
                    <td>
                        <?php if (in_array($course['id'], $enrolledCourseIds)): ?>
                            <span class="badge" style="background-color: #28a745; color: white; padding: 5px 10px; border-radius: 4px;">Enrolled</span>
                        <?php else: ?>
                            <form method="POST" action="courses.php" style="display:inline;" onsubmit="return confirm('Do you want to enroll in this course?');">
                                <input type="hidden" name="action" value="enroll">
                                <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course['id']); ?>">
                                <button type="submit" class="btn btn-primary btn-sm">Enroll</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No courses available.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>My Enrollments</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Course Name</th>
                <th>Enrolled At</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($myEnrollments)): ?>
                <?php foreach ($myEnrollments as $enr): ?>
                <tr>
                    <td><?php echo isset($enr['course_name']) ? htmlspecialchars($enr['course_name']) : htmlspecialchars($enr['course_id']); ?></td>
                    <td><?php echo htmlspecialchars($enr['enrolled_at']); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">You are not enrolled in any courses yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>
