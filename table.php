<?php
require __DIR__ . '/config.php';

$name = trim($_POST['name'] ?? '');
$age  = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 150]]);

if ($name === '' || $age === false) {
    http_response_code(400);
    exit('❌ Please provide a name and a valid age.');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    exit('❌ Could not connect to the database.');
}

// Prepared statement: user input is never pasted into the SQL text.
$stmt = $conn->prepare('INSERT INTO DEEM (NAME, AGE) VALUES (?, ?)');
$stmt->bind_param('si', $name, $age);

if ($stmt->execute()) {
    echo htmlspecialchars($name) . '<br>' . $age . '<br>';
    echo '✅ New record created successfully. ID: ' . $stmt->insert_id;
} else {
    http_response_code(500);
    echo '❌ Could not save the record.';
}

$stmt->close();
$conn->close();
