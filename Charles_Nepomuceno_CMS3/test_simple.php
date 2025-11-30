<?php
// test_simple.php - Most basic test
echo "<h1>Ultra Simple Test</h1>";

// Test 1: Can we connect to MySQL?
try {
    $pdo = new PDO("mysql:host=localhost", 'root', '');
    echo "✅ Connected to MySQL<br>";
    
    // Test 2: Can we use the database?
    $pdo->exec("USE charles_cms");
    echo "✅ Using database charles_cms<br>";
    
    // Test 3: Can we insert data?
    $result = $pdo->exec("INSERT INTO pages (title, content, slug) VALUES ('Test', 'Content', 'test-slug-" . time() . "')");
    if ($result) {
        echo "✅ Inserted test page. Last ID: " . $pdo->lastInsertId() . "<br>";
    } else {
        echo "❌ Insert failed<br>";
    }
    
    // Test 4: Can we read data?
    $pages = $pdo->query("SELECT * FROM pages")->fetchAll();
    echo "✅ Found " . count($pages) . " pages in database<br>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test form submission
if ($_POST) {
    echo "<hr><h2>Form Test</h2>";
    echo "POST data received: <pre>";
    print_r($_POST);
    echo "</pre>";
}
?>

<form method="POST">
    <input type="text" name="test_field" value="test value">
    <button type="submit">Test Form</button>
</form>