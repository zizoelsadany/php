<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

require_once '../classes/News.php';
$newsModel = new News();
$newsItems = $newsModel->getAllWithAuthor();
if (!$newsItems) $newsItems = $newsModel->getAll();

require_once '../includes/header.php';
?>
<div class="card">
    <h2>University News</h2>
    
    <div class="grid" style="display: grid; grid-template-columns: 1fr; gap: 20px;">
        <?php if (!empty($newsItems)): ?>
            <?php foreach ($newsItems as $news): ?>
            <div class="card" style="margin-bottom: 0;">
                <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                <small style="color: #6c757d;">Published on <?php echo htmlspecialchars($news['published_at']); ?> by <?php echo isset($news['author_name']) ? htmlspecialchars($news['author_name']) : htmlspecialchars($news['created_by']); ?></small>
                <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">
                <p><?php echo nl2br(htmlspecialchars($news['content'])); ?></p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No news published yet.</p>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
