 <?php
// Database Configuration
$host = '127.0.0.1';
$db   = 'boekuitwisselingsplatform';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

// Data Source Name (The connection string)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw errors if something goes wrong
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return data as an array (key => value)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Attempt to connect
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // TEMPORARY: Echo a message to prove it works
    //echo "Database connection successful! ✅";
    
} catch (\PDOException $e) {
    // If it fails, stop and show the error message
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>

