<?php
session_start();
require_once __DIR__ . '/includes/header.php';
?>

<div class="hero">
    <h1>Welcome to UniPortal</h1>
    <p>The centralized hub for all your academic information, departmental courses, and university announcements in one beautiful interface.</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn btn-primary" style="background: white; color: var(--primary); font-size: 1.1rem; padding: 0.8rem 2rem;">Get Started Now</a>
    <?php else: ?>
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/index.php" class="btn btn-primary" style="background: white; color: var(--primary); font-size: 1.1rem; padding: 0.8rem 2rem;">Go to Admin Dashboard</a>
        <?php else: ?>
            <a href="student/index.php" class="btn btn-primary" style="background: white; color: var(--primary); font-size: 1.1rem; padding: 0.8rem 2rem;">Go to Student Dashboard</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="dashboard-grid" style="margin-top: -5rem; position: relative; z-index: 10;">
    <div class="stat-card">
        <div class="stat-title">Departments</div>
        <p class="stat-value">Explore</p>
        <p style="color: var(--text-light); margin-top: 0.5rem; font-size: 0.95rem;">Browse all academic departments offered at our university.</p>
    </div>
    <div class="stat-card">
        <div class="stat-title">Courses</div>
        <p class="stat-value">Enroll</p>
        <p style="color: var(--text-light); margin-top: 0.5rem; font-size: 0.95rem;">Find the right courses for you and register easily.</p>
    </div>
    <div class="stat-card">
        <div class="stat-title">News</div>
        <p class="stat-value">Updates</p>
        <p style="color: var(--text-light); margin-top: 0.5rem; font-size: 0.95rem;">Stay informed with the latest announcements automatically.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
