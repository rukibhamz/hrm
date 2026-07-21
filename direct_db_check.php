<?php
$host = '127.0.0.1';
$db   = 'whisper_hrm';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     $tables = ['users', 'sessions', 'personal_access_tokens'];
     foreach ($tables as $table) {
         echo "\nTable: $table\n";
         $stmt = $pdo->query("DESCRIBE `$table` ");
         while ($row = $stmt->fetch()) {
             echo " - " . $row['Field'] . " (" . $row['Type'] . ") " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . " " . $row['Key'] . " " . ($row['Default'] ?? 'NO DEFAULT') . "\n";
         }
     }

} catch (\PDOException $e) {
     echo "Connection failed: " . $e->getMessage();
}
