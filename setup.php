<?php
include "conn.php";

try {
    // Create students table if it doesn't exist
    $createTableSQL = "
        CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            department VARCHAR(50) NOT NULL,
            age INT NOT NULL
        )
    ";
    $conn->exec($createTableSQL);
    echo "Table 'students' created or already exists.<br>";

    // Check if table is empty
    $countStmt = $conn->query("SELECT COUNT(*) AS total FROM students");
    $count = $countStmt->fetchColumn();

    if ($count == 0) {
        // Insert sample data
        $insertSQL = "
            INSERT INTO students (name, department, age) VALUES
            ('John Doe', 'Computer Science', 20),
            ('Jane Smith', 'Computer Science', 22),
            ('Bob Johnson', 'Computer Science', 21),
            ('Alice Brown', 'Mathematics', 23),
            ('Charlie Wilson', 'Mathematics', 24),
            ('Davis Lee', 'Physics', 19),
            ('Emily Clark', 'Physics', 20),
            ('Frank Taylor', 'Physics', 21),
            ('Grace Hall', 'Physics', 22),
            ('Henry Young', 'Chemistry', 20)
        ";
        $conn->exec($insertSQL);
        echo "Sample data inserted into students table.<br>";
    } else {
        echo "Table already contains data. Skipping insertion.<br>";
    }

    echo "Setup completed successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>