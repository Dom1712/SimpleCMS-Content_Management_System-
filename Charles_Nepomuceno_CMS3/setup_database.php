<?php
// setup_database.php
echo "<h1>Charles CMS - Database Setup</h1>";

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL without selecting database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div style='color: green;'>✓ Connected to MySQL server successfully!</div>";
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS charles_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div style='color: green;'>✓ Database 'charles_cms' created or already exists!</div>";
    
    // Select the database
    $pdo->exec("USE charles_cms");
    
    // Create pages table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            slug VARCHAR(255) UNIQUE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div style='color: green;'>✓ Pages table created successfully!</div>";
    
    // Create categories table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div style='color: green;'>✓ Categories table created successfully!</div>";
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div style='color: green;'>✓ Users table created successfully!</div>";
    
    // Insert default user (password: admin123)
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO users (username, password) VALUES ('admin', '$hashedPassword')");
    echo "<div style='color: green;'>✓ Default admin user created (username: admin, password: admin123)</div>";
    
    // Insert default categories
    $pdo->exec("INSERT IGNORE INTO categories (name) VALUES 
        ('General'),
        ('News'),
        ('Information'),
        ('Tutorials')
    ");
    echo "<div style='color: green;'>✓ Default categories created!</div>";
    
    // Insert sample pages
    $samplePages = [
        [
            'title' => 'Welcome to Charles CMS',
            'content' => 'This is a sample welcome page for your Charles CMS. You can edit or delete this page from the admin panel.',
            'slug' => 'welcome'
        ],
        [
            'title' => 'About Our System',
            'content' => 'This CMS is built with PHP, MySQL, and Bootstrap. It features a modern design and easy content management.',
            'slug' => 'about-system'
        ]
    ];
    
    foreach ($samplePages as $page) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO pages (title, content, slug) VALUES (?, ?, ?)");
        $stmt->execute([$page['title'], $page['content'], $page['slug']]);
    }
    echo "<div style='color: green;'>✓ Sample pages created!</div>";
    
    // Show tables status
    echo "<h3>Database Status:</h3>";
    $tables = ['pages', 'categories', 'users'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "<div>Table '$table': $count records</div>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>🎉 Database setup completed successfully!</h3>";
    echo "<p><a href='index.php' class='btn btn-primary'>Go to Website</a> <a href='admin.php' class='btn btn-success'>Go to Admin</a></p>";
    
} catch (PDOException $e) {
    echo "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
    echo "<p>Make sure your MySQL server is running in XAMPP.</p>";
}
?>