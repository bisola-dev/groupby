# GROUP BY and Aggregate Functions Tutorial

## Overview
This tutorial demonstrates the use of `GROUP BY`, `HAVING`, and aggregate functions (`COUNT`, `SUM`, `AVG`, `MAX`, `MIN`) in SQL using a sample `students` table.

## Setting Up the Database
Run the `setup.php` script to create the `students` table and insert sample data.

```bash
php setup.php
```

Or visit `http://localhost/setup.php` in your browser.

The table structure:
```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    age INT NOT NULL
);
```

Sample data inserted:
| id | name         | department       | age |
|----|--------------|------------------|-----|
| 1  | John Doe     | Computer Science | 20  |
| 2  | Jane Smith   | Computer Science | 22  |
| 3  | Bob Johnson  | Computer Science | 21  |
| 4  | Alice Brown  | Mathematics      | 23  |
| 5  | Charlie Wilson| Mathematics     | 24  |
| 6  | Davis Lee    | Physics          | 19  |
| 7  | Emily Clark  | Physics          | 20  |
| 8  | Frank Taylor | Physics          | 21  |
| 9  | Grace Hall   | Physics          | 22  |
|10  | Henry Young  | Chemistry        | 20  |

## 1. GROUP BY Clause
The `GROUP BY` groups rows that have the same values in specified columns into summary rows.

### Example: Count students per department
```sql
SELECT department, COUNT(*) AS total_students
FROM students
GROUP BY department;
```

**Result:**
| department       | total_students |
|------------------|----------------|
| Computer Science | 3              |
| Mathematics      | 2              |
| Physics          | 4              |
| Chemistry        | 1              |

## 2. HAVING Clause
The `HAVING` clause filters groups based on aggregate conditions (used after `GROUP BY`).

### Example: Departments with more than 2 students
```sql
SELECT department, COUNT(*) AS total_students
FROM students
GROUP BY department
HAVING COUNT(*) > 2;
```

**Result:**
| department       | total_students |
|------------------|----------------|
| Computer Science | 3              |
| Physics          | 4              |

## 3. WHERE vs HAVING
- `WHERE` filters rows **before** grouping.
- `HAVING` filters groups **after** grouping.

### Example: Count students older than 20 per department, only show departments with count > 1
```sql
SELECT department, COUNT(*) AS total_students
FROM students
WHERE age > 20
GROUP BY department
HAVING COUNT(*) > 1;
```

**Result:**
| department       | total_students |
|------------------|----------------|
| Computer Science | 2              |
| Mathematics      | 2              |
| Physics          | 3              |

## 4. Aggregate Functions
Aggregate functions perform a calculation on a set of values and return a single value.

### COUNT()
Counts the number of rows.
```sql
SELECT COUNT(*) AS total_students FROM students;
```
**Result:** 10

### SUM()
Returns the sum of a numeric column.
```sql
SELECT SUM(age) AS total_age FROM students;
```
**Result:** 212

### AVG()
Returns the average value of a numeric column.
```sql
SELECT AVG(age) AS average_age FROM students;
```
**Result:** 21.20

### MAX()
Returns the maximum value.
```sql
SELECT MAX(age) AS oldest_age FROM students;
```
**Result:** 24

### MIN()
Returns the minimum value.
```sql
SELECT MIN(age) AS youngest_age FROM students;
```
**Result:** 19

## Combining Aggregate Functions with GROUP BY
You can use aggregate functions with `GROUP BY` to get summaries per group.

### Example: Average age per department
```sql
SELECT department, AVG(age) AS average_age
FROM students
GROUP BY department;
```
**Result:**
| department       | average_age |
|------------------|-------------|
| Computer Science | 21.00       |
| Mathematics      | 23.50       |
| Physics          | 20.50       |
| Chemistry        | 20.00       |

## Practice Exercises
1. Write a query to find the total number of students in each department where the average age is greater than 20.
2. List departments where the youngest student is at least 20 years old.
3. Calculate the sum of ages for each department, but only include departments where the total age exceeds 80.

## References
- MySQL Documentation: https://dev.mysql.com/doc/
- PHP PDO: https://www.php.net/manual/en/book.pdo.php
