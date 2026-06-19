<?php
include "conn.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>GROUP BY and HAVING Demo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2c3e50; }
        table { border-collapse: collapse; width: 80%; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .query-box { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>GROUP BY and HAVING Demonstration</h1>
    
    <div class="query-box">
        <h2>1. GROUP BY Example</h2>
        <p>Count students per department:</p>
        <pre>SELECT department, COUNT(*) AS total_students
FROM students
GROUP BY department;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT department, COUNT(*) AS total_students FROM students GROUP BY department");
            $results = $stmt->fetchAll();
            if ($results) { 
        ?>
                <table>
                    <tr>
                        <th>Department</th>
                        <th>Total Students</th>
                    </tr>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['total_students']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
        <?php } else { ?>
                <p>No data found.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
    
    <div class="query-box">
        <h2>2. HAVING Example</h2>
        <p>Departments with more than 2 students:</p>
        <pre>SELECT department, COUNT(*) AS total_students
FROM students
GROUP BY department
HAVING COUNT(*) > 2;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT department, COUNT(*) AS total_students FROM students GROUP BY department HAVING COUNT(*) > 2");
            $results = $stmt->fetchAll();
            if ($results) { 
        ?>
                <table>
                    <tr>
                        <th>Department</th>
                        <th>Total Students</th>
                    </tr>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['total_students']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
        <?php } else { ?>
                <p>No departments have more than 2 students.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
    
    <div class="query-box">
        <h2>3. WHERE vs HAVING Illustration</h2>
        <p>WHERE filters rows before grouping (age > 20):</p>
        <pre>SELECT department, COUNT(*) AS total_students
FROM students
WHERE age > 20
GROUP BY department
HAVING COUNT(*) > 1;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT department, COUNT(*) AS total_students FROM students WHERE age > 20 GROUP BY department HAVING COUNT(*) > 1");
            $results = $stmt->fetchAll();
            if ($results) { 
        ?>
                <table>
                    <tr>
                        <th>Department</th>
                        <th>Total Students (Age > 20)</th>
                    </tr>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['total_students']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
        <?php } else { ?>
                <p>No data matches the criteria.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
</body>
</html>