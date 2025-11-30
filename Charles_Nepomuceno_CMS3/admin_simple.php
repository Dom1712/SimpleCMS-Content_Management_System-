<?php
// admin_simple.php - Minimal working version
session_start();

// Simple database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=charles_cms", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle form submissions
if ($_POST) {
    echo "<div style='background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>Form Data Received:</strong><br>";
    print_r($_POST);
    echo "</div>";
    
    if (isset($_POST['title']) && isset($_POST['content'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $slug = 'page-' . time();
        
        $stmt = $pdo->prepare("INSERT INTO pages (title, content, slug) VALUES (?, ?, ?)");
        if ($stmt->execute([$title, $content, $slug])) {
            echo "<div style='background: #d1ecf1; color: #0c5460; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
            echo "✅ Page created successfully! ID: " . $pdo->lastInsertId();
            echo "</div>";
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
            echo "❌ Failed to create page";
            echo "</div>";
        }
    }
}

// Get current pages
$pages = $pdo->query("SELECT * FROM pages ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin: 10px 0; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .page-item { border: 1px solid #ddd; padding: 10px; margin: 5px 0; }
    </style>
</head>
<body>
    <h1>Simple Admin Panel</h1>
    
    <h2>Add New Page</h2>
    <form method="POST">
        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Content:</label>
            <textarea name="content" rows="4" required></textarea>
        </div>
        <button type="submit">Create Page</button>
    </form>
    
    <h2>Current Pages (<?php echo count($pages); ?>)</h2>
    <?php foreach ($pages as $page): ?>
    <div class="page-item">
        <strong><?php echo htmlspecialchars($page['title']); ?></strong>
        <br><small>ID: <?php echo $page['id']; ?> | Slug: <?php echo $page['slug']; ?></small>
        <p><?php echo substr($page['content'], 0, 100); ?>...</p>
    </div>
    <?php endforeach; ?>
    
    <hr>
    <p><a href="debug.php">Run Debug Diagnostic</a> | <a href="reset_database.php">Reset Database</a></p>
</body>
</html>