<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../classes/News.php';
$newsModel = new News();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            
            if (empty($title) || empty($content)) {
                $error = "Title and content are required.";
            } else {
                if ($newsModel->create($title, $content, $_SESSION['user_id'])) {
                    $success = "News published successfully.";
                } else {
                    $error = "Failed to publish news.";
                }
            }
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            if ($newsModel->delete($_POST['id'])) {
                $success = "News deleted successfully.";
            } else {
                $error = "Failed to delete news.";
            }
        }
    }
}

$newsItems = $newsModel->getAllWithAuthor();
if (!$newsItems) $newsItems = $newsModel->getAll();

require_once '../includes/header.php';
?>
<div class="card">
    <h2>Manage News</h2>
    
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <div class="card" style="margin-bottom: 30px;">
        <h3>Publish News</h3>
        <form method="POST" action="news.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publish</button>
        </form>
    </div>

    <h3>Existing News</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($newsItems)): ?>
                <?php foreach ($newsItems as $news): ?>
                <tr>
                    <td><?php echo htmlspecialchars($news['id']); ?></td>
                    <td><?php echo htmlspecialchars($news['title']); ?></td>
                    <td><?php echo htmlspecialchars($news['published_at']); ?></td>
                    <td>
                        <form method="POST" action="news.php" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($news['id']); ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">No news found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>
