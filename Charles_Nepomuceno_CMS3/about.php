<?php
// about.php
session_start();

// Database connection for stats
try {
    $pdo = new PDO("mysql:host=localhost;dbname=charles_cms", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get stats for the about page
    $totalPages = $pdo->query("SELECT COUNT(*) FROM pages")->fetchColumn();
    $totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $latestPage = $pdo->query("SELECT title, created_at FROM pages ORDER BY created_at DESC LIMIT 1")->fetch();
    
} catch (PDOException $e) {
    $totalPages = 0;
    $totalCategories = 0;
    $latestPage = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Charles Nepomuceno CMS</title>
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
            overflow-x: hidden;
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
            padding: 120px 0 80px;
            margin-bottom: 60px;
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
            border-radius: 20px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-lg);
        }

        /* Feature Cards */
        .feature-card {
            text-align: center;
            padding: 2rem 1.5rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* Stats Counter */
        .stat-card {
            text-align: center;
            padding: 2rem;
            background: var(--gradient);
            color: white;
            border-radius: 15px;
            margin: 1rem 0;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .stat-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--gradient);
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            margin: 2rem 0;
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.6s ease;
        }

        .timeline-item:nth-child(even) {
            transform: translateX(50px);
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .timeline-content {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow);
            position: relative;
            width: 45%;
        }

        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
        }

        .timeline-item:nth-child(even) .timeline-content {
            margin-right: auto;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 20px;
            height: 20px;
            background: var(--gradient);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
        }

        /* Interactive Tech Stack */
        .tech-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }

        .tech-item {
            background: white;
            padding: 1.5rem 1rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .tech-item:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
        }

        .tech-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Progress Bars */
        .skill-bar {
            background: #e2e8f0;
            border-radius: 10px;
            height: 8px;
            margin: 1rem 0;
            overflow: hidden;
        }

        .skill-progress {
            height: 100%;
            background: var(--gradient);
            border-radius: 10px;
            width: 0;
            transition: width 1.5s ease-in-out;
        }

        /* Floating Elements */
        .floating {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Interactive Demo */
        .demo-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .demo-card:hover .demo-content {
            transform: rotateY(10deg);
        }

        .demo-content {
            transition: all 0.3s ease;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .timeline::before { left: 30px; }
            .timeline-content { width: calc(100% - 80px); margin-left: 80px !important; }
            .timeline-dot { left: 30px; }
            .hero-section { padding: 100px 0 60px; }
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
                        <a class="nav-link active" href="about.php">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="info.php">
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
                <h1 class="display-3 fw-bold mb-4 floating">About CharlesCMS</h1>
                <p class="lead mb-4">A modern, cloud-powered content management system built for the future</p>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="tech-grid">
                            <div class="tech-item">
                                <div class="tech-icon">
                                    <i class="fab fa-php"></i>
                                </div>
                                <div>PHP 8.x</div>
                            </div>
                            <div class="tech-item">
                                <div class="tech-icon">
                                    <i class="fas fa-database"></i>
                                </div>
                                <div>MySQL</div>
                            </div>
                            <div class="tech-item">
                                <div class="tech-icon">
                                    <i class="fab fa-js"></i>
                                </div>
                                <div>JavaScript</div>
                            </div>
                            <div class="tech-item">
                                <div class="tech-icon">
                                    <i class="fab fa-bootstrap"></i>
                                </div>
                                <div>Bootstrap 5</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Stats Section -->
    <section class="container mb-5">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="h1 mb-3">System Overview</h2>
                <p class="lead text-muted">Real-time statistics and performance metrics</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card" id="stat-pages">
                    <div class="stat-number" data-count="<?php echo $totalPages; ?>">0</div>
                    <div class="stat-label">Total Pages</div>
                    <small>Active content</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" id="stat-categories">
                    <div class="stat-number" data-count="<?php echo $totalCategories; ?>">0</div>
                    <div class="stat-label">Categories</div>
                    <small>Content organization</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" id="stat-version">
                    <div class="stat-number">v3.0</div>
                    <div class="stat-label">CMS Version</div>
                    <small>Latest release</small>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container mb-5">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="h1 mb-3">Powerful Features</h2>
                <p class="lead text-muted">Everything you need for modern content management</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card demo-card">
                    <div class="demo-content">
                        <div class="feature-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4>Page Management</h4>
                        <p class="text-muted">Create, edit, and manage content with our intuitive drag-and-drop interface</p>
                        <div class="skill-bar">
                            <div class="skill-progress" data-width="95"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card demo-card">
                    <div class="demo-content">
                        <div class="feature-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h4>Category System</h4>
                        <p class="text-muted">Organize content with flexible categories and tags for better navigation</p>
                        <div class="skill-bar">
                            <div class="skill-progress" data-width="88"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card demo-card">
                    <div class="demo-content">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Secure Admin</h4>
                        <p class="text-muted">Enterprise-grade security with user authentication and role-based access</p>
                        <div class="skill-bar">
                            <div class="skill-progress" data-width="92"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Development Timeline -->
    <section class="container mb-5">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="h1 mb-3">Development Journey</h2>
                <p class="lead text-muted">The evolution of CharlesCMS</p>
            </div>
        </div>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>Concept & Design</h4>
                    <p class="text-muted">Initial planning and UI/UX design phase</p>
                    <small class="text-primary">Phase 1</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>Core Development</h4>
                    <p class="text-muted">Building the foundation with PHP and MySQL</p>
                    <small class="text-primary">Phase 2</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>Feature Implementation</h4>
                    <p class="text-muted">Adding pages, categories, and user management</p>
                    <small class="text-primary">Phase 3</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>UI/UX Enhancement</h4>
                    <p class="text-muted">Cloud-inspired design and interactive elements</p>
                    <small class="text-primary">Phase 4</small>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Demo Section -->
    <section class="container mb-5">
        <div class="row">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="mb-4">Try It Out</h3>
                        <p class="text-muted mb-4">Experience the power of CharlesCMS with this interactive demo:</p>
                        
                        <div class="mb-4">
                            <label class="form-label">Quick Page Preview</label>
                            <input type="text" class="form-control mb-2" id="demoTitle" placeholder="Enter page title" value="Welcome to CharlesCMS">
                            <textarea class="form-control mb-3" id="demoContent" rows="3" placeholder="Enter content">This is an interactive demo showing the power of our content management system.</textarea>
                            <button class="btn btn-primary w-100" onclick="updateDemo()">Update Preview</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="mb-3">Live Preview</h4>
                        <div class="border rounded p-4 bg-light">
                            <h5 id="previewTitle">Welcome to CharlesCMS</h5>
                            <p id="previewContent" class="mb-0">This is an interactive demo showing the power of our content management system.</p>
                            <div class="mt-3">
                                <small class="text-muted">Last updated: <span id="updateTime">Just now</span></small>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6>System Capabilities</h6>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="badge bg-primary">Responsive</span>
                                <span class="badge bg-success">Fast</span>
                                <span class="badge bg-info">Secure</span>
                                <span class="badge bg-warning">Modern</span>
                                <span class="badge bg-danger">Cloud-Ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                            <small class="text-light">Database: <span class="text-success">Connected</span></small>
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
        // Animated counter
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 30);
        }

        // Intersection Observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    // Animate counters
                    if (entry.target.classList.contains('stat-card')) {
                        const numberElement = entry.target.querySelector('.stat-number');
                        const target = parseInt(numberElement.getAttribute('data-count'));
                        if (!isNaN(target)) {
                            animateCounter(numberElement, target);
                        }
                    }
                    
                    // Animate progress bars
                    const progressBars = entry.target.querySelectorAll('.skill-progress');
                    progressBars.forEach(bar => {
                        const width = bar.getAttribute('data-width');
                        setTimeout(() => {
                            bar.style.width = width + '%';
                        }, 300);
                    });
                }
            });
        }, { threshold: 0.3 });

        // Observe elements
        document.addEventListener('DOMContentLoaded', function() {
            // Observe stat cards
            document.querySelectorAll('.stat-card').forEach(card => {
                observer.observe(card);
            });

            // Observe timeline items
            document.querySelectorAll('.timeline-item').forEach(item => {
                observer.observe(item);
            });

            // Observe feature cards for progress bars
            document.querySelectorAll('.feature-card').forEach(card => {
                observer.observe(card);
            });

            // Initialize progress bars
            document.querySelectorAll('.skill-progress').forEach(bar => {
                bar.style.width = '0%';
            });
        });

        // Interactive demo function
        function updateDemo() {
            const title = document.getElementById('demoTitle').value || 'Welcome to CharlesCMS';
            const content = document.getElementById('demoContent').value || 'This is an interactive demo.';
            
            document.getElementById('previewTitle').textContent = title;
            document.getElementById('previewContent').textContent = content;
            document.getElementById('updateTime').textContent = new Date().toLocaleTimeString();
            
            // Add animation effect
            const preview = document.querySelector('.border.rounded');
            preview.style.transform = 'scale(1.05)';
            setTimeout(() => {
                preview.style.transform = 'scale(1)';
            }, 300);
        }

        // Tech stack hover effects
        document.querySelectorAll('.tech-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                this.style.color = 'white';
                this.querySelector('.tech-icon').style.webkitTextFillColor = 'white';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.background = 'white';
                this.style.color = 'var(--dark)';
                this.querySelector('.tech-icon').style.webkitTextFillColor = 'transparent';
            });
        });

        // Feature card click effects
        document.querySelectorAll('.demo-card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Floating animation for hero elements
        function startFloatingAnimations() {
            const floatingElements = document.querySelectorAll('.floating');
            floatingElements.forEach((el, index) => {
                el.style.animationDelay = (index * 0.2) + 's';
            });
        }

        startFloatingAnimations();
    </script>
</body>
</html>