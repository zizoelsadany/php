<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = '/university_portal';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Portal</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="navbar-brand">
            <a href="<?php echo $base_url; ?>/index.php">UniPortal</a>
        </div>
        <nav class="navbar-nav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="badge badge-primary">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="<?php echo $base_url; ?>/admin/index.php">Dashboard</a>
                    <a href="<?php echo $base_url; ?>/admin/departments.php">Departments</a>
                    <a href="<?php echo $base_url; ?>/admin/courses.php">Courses</a>
                    <a href="<?php echo $base_url; ?>/admin/news.php">News</a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/student/index.php">Dashboard</a>
                    <a href="<?php echo $base_url; ?>/student/departments.php">Departments</a>
                    <a href="<?php echo $base_url; ?>/student/courses.php">Courses</a>
                    <a href="<?php echo $base_url; ?>/student/news.php">News</a>
                <?php endif; ?>
                <a href="<?php echo $base_url; ?>/logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="<?php echo $base_url; ?>/login.php">Login</a>
                <a href="<?php echo $base_url; ?>/register.php" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <div class="container">
