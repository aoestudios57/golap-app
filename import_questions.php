<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\Category;

// Database connection
$host = '127.0.0.1';
$port = 3306;
$dbname = 'GoLap';
$username = 'root';
$password = '';

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to database successfully!\n";
    
    // Read the SQL file
    $sqlFile = __DIR__ . '/setup-xampp-1000.sql';
    if (!file_exists($sqlFile)) {
        echo "SQL file not found: $sqlFile\n";
        exit(1);
    }
    
    echo "Reading SQL file...\n";
    $sqlContent = file_get_contents($sqlFile);
    
    // Extract the INSERT statements for questions
    $pattern = '/INSERT IGNORE INTO questions \(category_id, frage, antwort_a, antwort_b, antwort_c, antwort_d, richtige_antwort, schwierigkeit\) VALUES\s*\((.*?)\);/s';
    
    preg_match_all($pattern, $sqlContent, $matches);
    
    if (empty($matches[1])) {
        echo "No INSERT statements found in SQL file!\n";
        exit(1);
    }
    
    echo "Found " . count($matches[1]) . " question INSERT statements\n";
    
    // Prepare and execute each INSERT statement
    $insertCount = 0;
    $batchSize = 100; // Process in batches of 100
    
    foreach ($matches[1] as $index => $values) {
        $sql = "INSERT INTO questions (category_id, frage, antwort_a, antwort_b, antwort_c, antwort_d, richtige_antwort, schwierigkeit) VALUES ($values);";
        
        try {
            $pdo->exec($sql);
            $insertCount++;
            
            // Show progress every 100 inserts
            if (($index + 1) % $batchSize == 0) {
                echo "Inserted " . ($index + 1) . " questions...\n";
            }
        } catch (PDOException $e) {
            echo "Error inserting question " . ($index + 1) . ": " . $e->getMessage() . "\n";
            echo "SQL: $sql\n";
        }
    }
    
    echo "\nSuccessfully inserted $insertCount questions into the database!\n";
    
    // Verify the count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM questions");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total questions in database: " . $result['total'] . "\n";
    
    // Show sample of questions
    echo "\nSample questions:\n";
    $stmt = $pdo->query("SELECT id, frage, antwort_a, antwort_b, antwort_c, antwort_d, richtige_antwort, schwierigkeit FROM questions LIMIT 5");
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "\nQuestion ID: " . $row['id'] . "\n";
        echo "Frage: " . substr($row['frage'], 0, 100) . "...\n";
        echo "Antwort A: " . $row['antwort_a'] . "\n";
        echo "Antwort B: " . $row['antwort_b'] . "\n";
        echo "Antwort C: " . $row['antwort_c'] . "\n";
        echo "Antwort D: " . $row['antwort_d'] . "\n";
        echo "Richtige Antwort: " . $row['richtige_antwort'] . "\n";
        echo "Schwierigkeit: " . $row['schwierigkeit'] . "\n";
        echo "-------------------\n";
    }
    
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nImport completed successfully!\n";
