<?php
// info.php - REDESIGNED TO MATCH HOME PAGE
session_start();

// Database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=charles_cms", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get all pages
    $pages = $pdo->query("SELECT * FROM pages ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $pages = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Pages - Charles Nepomuceno CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #64748b;
            --accent: #f59e0b;
            --light: #f8fafc;
            --dark: #1e293b;
            --success: #10b981;
            --danger: #ef4444;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow);
        }

        .navbar-brand {
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Hero Section */
        .hero-section {
            background: var(--gradient);
            color: white;
            padding: 100px 0 60px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><circle cx="200" cy="200" r="2" fill="white" opacity="0.1"/><circle cx="600" cy="300" r="1" fill="white" opacity="0.1"/><circle cx="800" cy="150" r="1.5" fill="white" opacity="0.1"/><circle cx="400" cy="400" r="1" fill="white" opacity="0.1"/></svg>');
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            border-radius: 16px 16px 0 0 !important;
            border: none;
            padding: 1.5rem;
        }

        /* Buttons */
        .btn {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: var(--gradient);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        /* Cloud Elements */
        .cloud-badge {
            background: var(--gradient);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .cloud-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Page Cards */
        .page-card {
            height: 100%;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .page-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px) scale(1.02);
        }

        .page-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            color: white;
            font-size: 1.5rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-item {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-icon {
            font-size: 4rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0 40px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-cloud me-2"></i>
                <strong>CharlesCMS</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="info.php">
                            <i class="fas fa-file-alt me-1"></i>Pages
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">
                            <i class="fas fa-cog me-1"></i>Admin
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <span class="navbar-text me-3">Welcome, <?php echo $_SESSION['username']; ?>!</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4 fade-in-up">All Pages</h1>
                <p class="lead mb-4 fade-in-up" style="animation-delay: 0.2s;">
                    Browse through our complete collection of content pages
                </p>
                <div class="fade-in-up" style="animation-delay: 0.4s;">
                    <span class="cloud-badge me-2">
                        <i class="fas fa-file me-1"></i><?php echo count($pages); ?> Pages
                    </span>
                    <span class="cloud-badge" style="background: var(--success);">
                        <i class="fas fa-check-circle me-1"></i>Active
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number"><?php echo count($pages); ?></div>
                <div class="stat-label">Total Pages</div>
                <small class="text-muted">All content</small>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count($pages); ?></div>
                <div class="stat-label">Published</div>
                <small class="text-muted">Live pages</small>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count($pages) > 0 ? date('M j', strtotime($pages[0]['created_at'])) : 'N/A'; ?></div>
                <div class="stat-label">Last Updated</div>
                <small class="text-muted">Recent activity</small>
            </div>
            <div class="stat-item">
                <div class="stat-number">v3.0</div>
                <div class="stat-label">CMS Version</div>
                <small class="text-muted">Current system</small>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Content Library</h5>
                    <p class="text-muted mb-0">Manage and browse all your pages</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary active" onclick="filterPages('all')">
                            All Pages
                        </button>
                        <button type="button" class="btn btn-outline-primary" onclick="filterPages('recent')">
                            Recent
                        </button>
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="admin.php" class="btn btn-primary ms-2">
                            <i class="fas fa-plus me-1"></i>New Page
                        </a>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-primary ms-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Admin Login
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pages Grid -->
        <div class="row" id="pagesGrid">
            <?php if (!empty($pages)): ?>
                <?php foreach ($pages as $index => $page): ?>
                <div class="col-lg-4 col-md-6 mb-4 page-item" data-date="<?php echo strtotime($page['created_at']); ?>">
                    <div class="card page-card h-100 fade-in-up" style="animation-delay: <?php echo ($index * 0.1) + 0.2; ?>s;">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="page-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($page['title']); ?></h5>
                                    <small class="text-muted">
                                        <i class="fas fa-link me-1"></i>/<?php echo htmlspecialchars($page['slug']); ?>
                                    </small>
                                </div>
                            </div>
                            
                            <p class="card-text text-muted mb-3">
                                <?php 
                                $content = strip_tags($page['content']);
                                echo strlen($content) > 120 ? substr($content, 0, 120) . '...' : $content;
                                ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('M j, Y', strtotime($page['created_at'])); ?>
                                </small>
                                <a href="page.php?slug=<?php echo urlencode($page['slug']); ?>" class="btn btn-primary btn-sm">
                                    Read More <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Empty State -->
                <div class="col-12">
                    <div class="card empty-state">
                        <div class="card-body">
                            <div class="empty-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h3 class="mb-3">No Pages Yet</h3>
                            <p class="text-muted mb-4">There are no pages created yet. Start building your content library!</p>
                            <div class="d-flex justify-content-center gap-2">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="admin.php" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create First Page
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt me-2"></i>Admin Login
                                    </a>
                                <?php endif; ?>
                                <a href="index.php" class="btn btn-outline-primary">
                                    <i class="fas fa-home me-2"></i>Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Links -->
        <?php if (!empty($pages)): ?>
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="card cloud-card text-center text-white">
                    <div class="card-body">
                        <i class="fas fa-rocket fa-2x mb-3"></i>
                        <h5>Need More?</h5>
                        <p class="mb-3">Create additional pages to expand your content</p>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="admin.php" class="btn btn-light btn-sm">Add New Page</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-light btn-sm">Admin Login</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card cloud-card text-center text-white">
                    <div class="card-body">
                        <i class="fas fa-cog fa-2x mb-3"></i>
                        <h5>Manage Content</h5>
                        <p class="mb-3">Access the admin panel for full control</p>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="admin.php" class="btn btn-light btn-sm">Admin Panel</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-light btn-sm">Login Required</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card cloud-card text-center text-white">
                    <div class="card-body">
                        <i class="fas fa-home fa-2x mb-3"></i>
                        <h5>Back to Home</h5>
                        <p class="mb-3">Return to the main website homepage</p>
                        <a href="index.php" class="btn btn-light btn-sm">Go Home</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-cloud me-2"></i>Charles Nepomuceno CMS
                    </h5>
                    <p class="text-light">A modern cloud-based content management system built for simplicity and performance.</p>
                    <div class="d-flex gap-3">
                        <span class="cloud-badge">v3.0</span>
                        <span class="cloud-badge" style="background: var(--success);">Cloud Ready</span>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="about.php" class="text-light text-decoration-none">About</a></li>
                        <li class="mb-2"><a href="info.php" class="text-light text-decoration-none">All Pages</a></li>
                        <li><a href="login.php" class="text-light text-decoration-none">Admin Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h6 class="mb-3">System</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <small class="text-light">Pages: <span class="text-success"><?php echo count($pages); ?></span></small>
                        </li>
                        <li class="mb-2">
                            <small class="text-light">PHP: <?php echo PHP_VERSION; ?></small>
                        </li>
                        <li>
                            <small class="text-light">Folder: Charles_Nepomuceno_CMS3</small>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Charles Nepomuceno CMS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple filter functionality
        function filterPages(type) {
            const pageItems = document.querySelectorAll('.page-item');
            const buttons = document.querySelectorAll('.btn-outline-primary');
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter pages
            pageItems.forEach(item => {
                if (type === 'all') {
                    item.style.display = 'block';
                } else if (type === 'recent') {
                    const pageDate = parseInt(item.getAttribute('data-date'));
                    const oneWeekAgo = Date.now() / 1000 - (7 * 24 * 60 * 60); // 7 days ago
                    item.style.display = pageDate > oneWeekAgo ? 'block' : 'none';
                }
            });
        }

        // Add hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.page-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Add animation to stats
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach((item, index) => {
                item.style.animationDelay = (index * 0.1) + 's';
                item.classList.add('fade-in-up');
            });
        });
    </script>
</body>
</html>