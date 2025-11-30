<?php
// debug.php - Comprehensive diagnostic tool
echo "<h1>🔧 Charles CMS - Debug Diagnostic</h1>";
echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto;'>";

// Test 1: Basic PHP
echo "<h2>1. PHP Environment</h2>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

// Test 2: Database Connection
echo "<h2>2. Database Connection Test</h2>";
$host = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to MySQL server successfully<br>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'charles_cms'");
    if ($stmt->fetch()) {
        echo "✅ Database 'charles_cms' exists<br>";
        
        // Use the database
        $pdo->exec("USE charles_cms");
        
        // Check tables
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "✅ Tables found: " . implode(', ', $tables) . "<br>";
        
        // Check data in each table
        foreach ($tables as $table) {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo "&nbsp;&nbsp;Table '$table': $count records<br>";
            
            // Show sample data
            if ($count > 0) {
                $data = $pdo->query("SELECT * FROM $table LIMIT 3")->fetchAll();
                echo "<pre style='background: #f5f5f5; padding: 10px; margin: 5px;'>";
                echo "Sample data from $table:\n";
                print_r($data);
                echo "</pre>";
            }
        }
    } else {
        echo "❌ Database 'charles_cms' does NOT exist<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ MySQL Connection Failed: " . $e->getMessage() . "<br>";
    echo "Make sure XAMPP MySQL is running on port 3306<br>";
}

// Test 3: Form Simulation
echo "<h2>3. Form Submission Test</h2>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<strong>Form was submitted!</strong><br>";
    echo "POST data: <pre>" . print_r($_POST, true) . "</pre>";
    
    if (isset($_POST['test_page'])) {
        echo "<strong>Testing page creation...</strong><br>";
        
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=charles_cms", 'root', '');
            $title = "Test Page " . date('Y-m-d H:i:s');
            $content = "This is a test page created via debug form";
            $slug = "test-page-" . time();
            
            $stmt = $pdo->prepare("INSERT INTO pages (title, content, slug) VALUES (?, ?, ?)");
            if ($stmt->execute([$title, $content, $slug])) {
                echo "✅ Test page created successfully!<br>";
                echo "Page ID: " . $pdo->lastInsertId() . "<br>";
            } else {
                echo "❌ Failed to create test page<br>";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "<br>";
        }
    }
}

// Test form
echo "
<form method='POST' style='border: 2px solid #007bff; padding: 15px; margin: 10px 0;'>
    <h3>Test Form Submission</h3>
    <button type='submit' name='test_page' value='1' style='background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;'>
        Create Test Page via Form
    </button>
</form>
";

// Test 4: File Permissions
echo "<h2>4. File System Check</h2>";
$files = ['config.php', 'admin.php', 'reset_database.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file exists<br>";
        echo "&nbsp;&nbsp;Size: " . filesize($file) . " bytes, ";
        echo "Writable: " . (is_writable($file) ? 'Yes' : 'No') . "<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

echo "</div>";
?>