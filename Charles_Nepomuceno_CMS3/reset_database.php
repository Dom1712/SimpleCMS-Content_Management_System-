<?php
// reset_database.php - This will completely reset and setup the database
echo "<h1>Charles CMS - Database Reset</h1>";

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div style='color: green;'>✓ Connected to MySQL server</div>";
    
    // Drop database if exists (to start fresh)
    $pdo->exec("DROP DATABASE IF EXISTS charles_cms");
    echo "<div style='color: green;'>✓ Dropped existing database</div>";
    
    // Create database
    $pdo->exec("CREATE DATABASE charles_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div style='color: green;'>✓ Created database 'charles_cms'</div>";
    
    // Select database
    $pdo->exec("USE charles_cms");
    
    // Create pages table
    $pdo->exec("
        CREATE TABLE pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            slug VARCHAR(255) UNIQUE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div style='color: green;'>✓ Created pages table</div>";
    
    // Create categories table
    $pdo->exec("
        CREATE TABLE categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div style='color: green;'>✓ Created categories table</div>";
    
    // Create users table
    $pdo->exec("
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div style='color: green;'>✓ Created users table</div>";
    
    // Insert default admin user
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (username, password) VALUES ('admin', '$hashedPassword')");
    echo "<div style='color: green;'>✓ Created admin user (username: admin, password: admin123)</div>";
    
    // Insert default categories
    $pdo->exec("INSERT INTO categories (name) VALUES 
        ('General'),
        ('News'), 
        ('Information'),
        ('Tutorials')
    ");
    echo "<div style='color: green;'>✓ Added default categories</div>";
    
    // Insert sample pages
    $samplePages = [
        ['Welcome to Charles CMS', 'This is your first page. You can edit or delete it from the admin panel.', 'welcome'],
        ['About This System', 'This CMS is built with PHP and MySQL. It features a modern admin interface.', 'about-system']
    ];
    
    foreach ($samplePages as $page) {
        $stmt = $pdo->prepare("INSERT INTO pages (title, content, slug) VALUES (?, ?, ?)");
        $stmt->execute($page);
    }
    echo "<div style='color: green;'>✓ Added sample pages</div>";
    
    // Verify data
    echo "<h3>Database Verification:</h3>";
    
    $pagesCount = $pdo->query("SELECT COUNT(*) FROM pages")->fetchColumn();
    $categoriesCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    
    echo "<div>Pages: $pagesCount</div>";
    echo "<div>Categories: $categoriesCount</div>"; 
    echo "<div>Users: $usersCount</div>";
    
    echo "<hr><h2 style='color: green;'>🎉 Database reset completed successfully!</h2>";
    echo "<p><a href='admin.php' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Go to Admin Panel</a></p>";
    
} catch (PDOException $e) {
    echo "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
}
?>