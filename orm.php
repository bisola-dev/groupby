<?php
include "conn.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple ORM Demo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2c3e50; }
        .query-box { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .result { background: #e8f5e8; padding: 10px; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Simple ORM Demonstration</h1>
    
    <div class="query-box">
        <h2>What is ORM?</h2>
        <p>ORM (Object Relational Mapper) helps you work with database data without writing SQL every time.</p>
        <p>Think of it as a helper function that does the SQL for you.</p>
    </div>
    
    <div class="query-box">
        <h2>Without ORM (You write SQL each time)</h2>
        <p>To get all students, you would write:</p>
        <p>$result = $conn->query("SELECT * FROM students");</p>
        <p>$students = $result->fetchAll();</p>
        <p>Then loop through $students to display each one.</p>
    </div>
    
    <div class="query-box">
        <h2>With a Simple Helper Function (Like a Mini ORM)</h2>
        <p>We create a function once:</p>
        <p>function getAllStudents() {</p>
        <p>    global $conn;</p>
        <p>    $stmt = $conn->prepare("SELECT * FROM students");</p>
        <p>    $stmt->execute([]);</p>
        <p>    return $stmt->fetchAll();</p>
        <p>}</p>
        <p>Then to get all students, we just call:</p>
        <p>$students = getAllStudents();</p>
        <p>And loop through them to display.</p>
    </div>
    
    <div class="query-box">
        <h2>See It Work</h2>
        <div class="result">
        <?php
        function getAllStudents($id) {
            global $conn;
            $stmt = $conn->prepare("SELECT * FROM students where id = ?");
            $stmt->execute([$id]);
            return $stmt->fetchAll();
        }
        $students = getAllStudents(1);
        if ($students) {
            foreach ($students as $student) {
                echo htmlspecialchars($student['name']) . " is in " . htmlspecialchars($student['department']) . "<br>";
            }
        } else {
            echo "No students found";
        }
        ?>
        </div>
    </div>
    
    <div class="query-box">
        <h2>Why This Helps Beginners</h2>
        <ul>
            <li>Write the SQL once in the function</li>
            <li>Reuse the function whenever you need all students</li>
            <li>Less chance of mistakes because you don't repeat SQL</li>
            <li>Easy to understand: getAllStudents() gets all students</li>
        </ul>
    </div>
</body>
</html>