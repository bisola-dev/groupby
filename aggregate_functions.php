<?php
include "conn.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Aggregate Functions Demo</title>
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
    <h1>Aggregate Functions Demonstration</h1>
    
    <div class="query-box">
        <h2>1. COUNT() Function</h2>
        <p>Counts total number of records in students table:</p>
        <pre>SELECT COUNT(*) AS total_students FROM students;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT COUNT(*) AS total_students FROM students");
            $result = $stmt->fetch();
            if ($result) { 
        ?>
                <table>
                    <tr>
                        <th>Total Students</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($result['total_students']) ?></td>
                    </tr>
                </table>
        <?php } else { ?>
                <p>No data found.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
    
    <div class="query-box">
        <h2>2. SUM() Function</h2>
        <p>Calculates the sum of all student ages:</p>
        <pre>SELECT SUM(age) AS total_age FROM students;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT SUM(age) AS total_age FROM students");
            $result = $stmt->fetch();
            if ($result) { 
        ?>
                <table>
                    <tr>
                        <th>Total Age (Sum of All Ages)</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($result['total_age']) ?></td>
                    </tr>
                </table>
        <?php } else { ?>
                <p>No data found.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
    
    <div class="query-box">
        <h2>3. AVG() Function</h2>
        <p>Calculates the average age of students:</p>
        <pre>SELECT AVG(age) AS average_age FROM students;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT AVG(age) AS average_age FROM students");
            $result = $stmt->fetch();
            if ($result) { 
        ?>
                <table>
                    <tr>
                        <th>Average Age</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars(round($result['average_age'], 2)) ?></td>
                    </tr>
                </table>
        <?php } else { ?>
                <p>No data found.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
    
    <div class="query-box">
        <h2>4. MAX() Function</h2>
        <p>Returns the maximum age among students:</p>
        <pre>SELECT MAX(age) AS oldest_age FROM students;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT MAX(age) AS oldest_age FROM students");
            $result = $stmt->fetch();
            if ($result) { 
        ?>
                <table>
                    <tr>
                        <th>Oldest Age</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($result['oldest_age']) ?></td>
                    </tr>
                </table>
        <?php } else { ?>
                <p>No data found.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
    
    <div class="query-box">
        <h2>5. MIN() Function</h2>
        <p>Returns the minimum age among students:</p>
        <pre>SELECT MIN(age) AS youngest_age FROM students;</pre>
        <?php 
        try { 
            $stmt = $conn->query("SELECT MIN(age) AS youngest_age FROM students");
            $result = $stmt->fetch();
            if ($result) { 
        ?>
                <table>
                    <tr>
                        <th>Youngest Age</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($result['youngest_age']) ?></td>
                    </tr>
                </table>
        <?php } else { ?>
                <p>No data found.</p>
        <?php } 
        } catch (PDOException $e) { ?>
                <p>Error: <?= htmlspecialchars($e->getMessage()) ?></p>
        <?php } ?>
    </div>
</body>
</html>