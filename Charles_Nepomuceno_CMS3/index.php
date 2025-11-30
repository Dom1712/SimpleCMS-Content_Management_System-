<?php
// index.php
require_once 'config.php';

// Get all pages for navigation
$stmt = $pdo->query("SELECT * FROM pages ORDER BY created_at DESC");
$pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-3 fw-bold mb-4 fade-in-up">Welcome to CharlesCMS</h1>
            <p class="lead mb-4 fade-in-up" style="animation-delay: 0.2s;">
                A modern cloud-based content management system built for simplicity and performance
            </p>
            <div class="fade-in-up" style="animation-delay: 0.4s;">
                <a href="info.php" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-rocket me-2"></i>Explore Content
                </a>
                <a href="about.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-info-circle me-2"></i>Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="container mb-5">
    <div class="row text-center mb-5">
        <div class="col-lg-8 mx-auto">
            <h2 class="h1 mb-3">Cloud-Powered Content Management</h2>
            <p class="lead text-muted">Everything you need to manage your website content efficiently</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center cloud-card">
                <div class="card-body p-4">
                    <div class="cloud-badge mb-3 mx-auto" style="width: 60px; height: 60px; line-height: 44px;">
                        <i class="fas fa-file-alt fa-lg"></i>
                    </div>
                    <h5>Page Management</h5>
                    <p class="text-muted">Create, edit, and manage your website pages with our intuitive interface</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 text-center cloud-card">
                <div class="card-body p-4">
                    <div class="cloud-badge mb-3 mx-auto" style="width: 60px; height: 60px; line-height: 44px; background: var(--success);">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                    <h5>Category System</h5>
                    <p class="text-muted">Organize your content with a flexible category management system</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 text-center cloud-card">
                <div class="card-body p-4">
                    <div class="cloud-badge mb-3 mx-auto" style="width: 60px; height: 60px; line-height: 44px; background: var(--accent);">
                        <i class="fas fa-shield-alt fa-lg"></i>
                    </div>
                    <h5>Secure Admin</h5>
                    <p class="text-muted">Protected admin panel with user authentication and secure access</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Content Section -->
<section class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 mb-0">Recent Content</h2>
                <span class="cloud-badge" id="live-stats">15 active users</span>
            </div>
            
            <?php if (!empty($pages)): ?>
                <div class="row g-4">
                    <?php foreach (array_slice($pages, 0, 3) as $page): ?>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="cloud-badge me-3" style="background: var(--secondary);">
                                        <i class="fas fa-file me-1"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($page['title']); ?></h5>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            <span class="relative-time" data-timestamp="<?php echo strtotime($page['created_at']); ?>">
                                                <?php echo date('M j, Y', strtotime($page['created_at'])); ?>
                                            </span>
                                        </small>
                                    </div>
                                </div>
                                <p class="card-text text-muted"><?php echo substr(strip_tags($page['content']), 0, 120) . '...'; ?></p>
                                <a href="page.php?slug=<?php echo $page['slug']; ?>" class="btn btn-primary btn-sm">
                                    Read More <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card text-center py-5">
                    <div class="card-body">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h4>No Content Yet</h4>
                        <p class="text-muted mb-4">Get started by creating your first page in the admin panel</p>
                        <a href="login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Admin Login
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Quick Stats</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Total Pages:</span>
                        <span class="fw-bold text-primary"><?php echo count($pages); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Admin Status:</span>
                        <span class="badge bg-<?php echo isset($_SESSION['user_id']) ? 'success' : 'warning'; ?>">
                            <?php echo isset($_SESSION['user_id']) ? 'Online' : 'Offline'; ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>System:</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="info.php" class="btn btn-outline-primary text-start">
                            <i class="fas fa-file-alt me-2"></i>Browse All Pages
                        </a>
                        <a href="about.php" class="btn btn-outline-primary text-start">
                            <i class="fas fa-info-circle me-2"></i>About This CMS
                        </a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="admin.php" class="btn btn-outline-success text-start">
                                <i class="fas fa-cog me-2"></i>Admin Panel
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-success text-start">
                                <i class="fas fa-sign-in-alt me-2"></i>Admin Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>