<?php
// admin.php - FIXED VERSION WITH ORIGINAL DESIGN
session_start();

// Database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=charles_cms", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle form submissions
$success = $error = '';

// ADD PAGE
if (isset($_POST['add_page'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($content)) {
        $error = "Please fill in both title and content!";
    } else {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
        if (empty($slug)) $slug = 'page-' . time();
        
        // Make slug unique
        $counter = 1;
        $original_slug = $slug;
        while (true) {
            $check = $pdo->prepare("SELECT id FROM pages WHERE slug = ?");
            $check->execute([$slug]);
            if (!$check->fetch()) break;
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO pages (title, content, slug) VALUES (?, ?, ?)");
            if ($stmt->execute([$title, $content, $slug])) {
                $success = "✅ Page '$title' created successfully!";
                $_POST['title'] = $_POST['content'] = ''; // Clear form
            }
        } catch (PDOException $e) {
            $error = "❌ Error: " . $e->getMessage();
        }
    }
}

// ADD CATEGORY
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    
    if (empty($name)) {
        $error = "Please enter a category name!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            $success = "✅ Category '$name' added successfully!";
            $_POST['name'] = ''; // Clear form
        } catch (PDOException $e) {
            $error = "❌ Category '$name' already exists!";
        }
    }
}

// DELETE PAGE
if (isset($_POST['delete_page'])) {
    $page_id = (int)$_POST['page_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM pages WHERE id = ?");
        $stmt->execute([$page_id]);
        $success = "✅ Page deleted successfully!";
    } catch (PDOException $e) {
        $error = "❌ Error deleting page: " . $e->getMessage();
    }
}

// DELETE CATEGORY
if (isset($_POST['delete_category'])) {
    $category_id = (int)$_POST['category_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);
        $success = "✅ Category deleted successfully!";
    } catch (PDOException $e) {
        $error = "❌ Error deleting category: " . $e->getMessage();
    }
}

// Get current data
$pages = $pdo->query("SELECT * FROM pages ORDER BY created_at DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charles Nepomuceno CMS - Cloud Platform</title>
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

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            margin-bottom: 1.5rem;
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

        /* Cloud Elements */
        .cloud-badge {
            background: var(--gradient);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        /* Stats Cards */
        .card.bg-primary,
        .card.bg-success,
        .card.bg-info,
        .card.bg-warning {
            border: none;
            border-radius: 16px;
            color: white;
        }

        .card.bg-primary { background: var(--gradient) !important; }
        .card.bg-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; }
        .card.bg-info { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important; }
        .card.bg-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important; }

        /* Forms */
        .form-control {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Table */
        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        .table th {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            border-color: #f1f5f9;
        }

        /* Container */
        .container-fluid {
            padding: 20px;
        }

        /* Alert improvements */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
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
            
            <div class="navbar-nav ms-auto">
                <a href="index.php" class="btn btn-outline-primary btn-sm me-2">
                    <i class="fas fa-home me-1"></i>View Site
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid" style="padding-top: 80px;">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Admin Dashboard</h1>
                <p class="text-muted mb-0">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            </div>
            <div class="d-flex gap-2">
                <span class="cloud-badge">v3.0</span>
                <span class="cloud-badge" style="background: var(--success);">Cloud Ready</span>
            </div>
        </div>

        <!-- Alerts -->
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo count($pages); ?></h4>
                                <p class="mb-0">Total Pages</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-file-alt fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo count($categories); ?></h4>
                                <p class="mb-0">Categories</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tags fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">Active</h4>
                                <p class="mb-0">System Status</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-cloud fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">v3.0</h4>
                                <p class="mb-0">CMS Version</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-code fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Column - Forms -->
            <div class="col-xl-6">
                <!-- Add New Page -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Page</h5>
                        <span class="badge bg-light text-primary">Quick Create</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="pageForm">
                            <div class="mb-3">
                                <label for="title" class="form-label">Page Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" required 
                                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
                                       placeholder="Enter page title">
                                <div class="form-text">This will be used to generate the URL slug</div>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="content" name="content" rows="8" required 
                                          placeholder="Enter page content"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
                                <div class="form-text d-flex justify-content-between">
                                    <span id="charCount">0 characters</span>
                                    <span id="slugPreview" class="text-muted"></span>
                                </div>
                            </div>
                            <button type="submit" name="add_page" class="btn btn-primary w-100">
                                <i class="fas fa-plus me-2"></i>Create Page
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Add New Category -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-tag me-2"></i>Add New Category</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name</label>
                                <input type="text" class="form-control" id="name" name="name" required 
                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                                       placeholder="Enter category name">
                            </div>
                            <button type="submit" name="add_category" class="btn btn-info text-white w-100">
                                <i class="fas fa-tag me-2"></i>Add Category
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column - Lists -->
            <div class="col-xl-6">
                <!-- Manage Pages -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Manage Pages</h5>
                        <span class="badge bg-light text-success"><?php echo count($pages); ?> pages</span>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($pages)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Title</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pages as $page): ?>
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong class="d-block"><?php echo htmlspecialchars($page['title']); ?></strong>
                                                    <small class="text-muted">/<?php echo htmlspecialchars($page['slug']); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?php echo date('M j, Y', strtotime($page['created_at'])); ?></small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="page.php?slug=<?php echo urlencode($page['slug']); ?>" 
                                                       class="btn btn-outline-primary" 
                                                       target="_blank"
                                                       title="View Page">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this page?')">
                                                        <input type="hidden" name="page_id" value="<?php echo $page['id']; ?>">
                                                        <button type="submit" name="delete_page" class="btn btn-outline-danger" title="Delete Page">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No pages created yet.</p>
                                <small class="text-muted">Use the form to add your first page</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Categories List -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Categories</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($categories)): ?>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($categories as $category): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 p-3">
                                    <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($category['name']); ?>
                                    <form method="POST" class="d-inline ms-1" onsubmit="return confirm('Delete this category?')">
                                        <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                        <button type="submit" name="delete_category" class="btn btn-sm btn-outline-danger border-0 p-0 ms-1" style="font-size: 0.7rem;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <i class="fas fa-tags fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">No categories created yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const titleInput = document.getElementById('title');
        const contentInput = document.getElementById('content');
        const charCount = document.getElementById('charCount');
        const slugPreview = document.getElementById('slugPreview');

        // Generate slug preview
        if (titleInput && slugPreview) {
            titleInput.addEventListener('input', function() {
                const slug = this.value.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
                slugPreview.textContent = slug ? `Slug: ${slug}` : '';
            });
        }

        // Character count
        if (contentInput && charCount) {
            contentInput.addEventListener('input', function() {
                const count = this.value.length;
                charCount.textContent = `${count} characters`;
                
                if (count > 5000) {
                    charCount.className = 'form-text text-danger';
                } else if (count > 2000) {
                    charCount.className = 'form-text text-warning';
                } else {
                    charCount.className = 'form-text';
                }
            });

            // Initialize character count
            contentInput.dispatchEvent(new Event('input'));
        }
    });
    </script>
</body>
</html>