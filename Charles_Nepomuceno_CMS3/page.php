<?php
// page.php
require_once 'config.php';

if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit;
}

$slug = $_GET['slug'];
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = ?");
$stmt->execute([$slug]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {
    // If page not found, show 404
    header("HTTP/1.0 404 Not Found");
    echo "<div class='container text-center py-5'>
            <h1>Page Not Found</h1>
            <p>The page you're looking for doesn't exist.</p>
            <a href='index.php' class='btn btn-primary'>Go Home</a>
          </div>";
    exit;
}
?>

<?php include 'header.php'; ?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
            <li class="breadcrumb-item"><a href="info.php"><i class="fas fa-file-alt me-1"></i>All Pages</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($page['title']); ?></li>
        </ol>
    </nav>

    <article class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="card-title h2 mb-2"><?php echo htmlspecialchars($page['title']); ?></h1>
                    <p class="text-muted mb-0">
                        <i class="fas fa-calendar me-1"></i>
                        Published: <?php echo date('F j, Y \a\t g:i A', strtotime($page['created_at'])); ?>
                    </p>
                </div>
                <span class="badge bg-primary">Page</span>
            </div>
            
            <hr>
            
            <div class="page-content mt-4" style="line-height: 1.8;">
                <?php 
                // Preserve line breaks and basic formatting
                $content = htmlspecialchars($page['content']);
                $content = nl2br($content);
                echo $content;
                ?>
            </div>
        </div>
    </article>

    <div class="mt-4 d-flex gap-2">
        <a href="info.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to All Pages
        </a>
        <a href="index.php" class="btn btn-outline-primary">
            <i class="fas fa-home me-1"></i>Go to Home
        </a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="admin.php" class="btn btn-outline-success">
                <i class="fas fa-cog me-1"></i>Admin Panel
            </a>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>