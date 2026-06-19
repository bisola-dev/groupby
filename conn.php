
<?php
// CONNECT TO DATABASE
$conn = new PDO("mysql:host=localhost;dbname=studentdata", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
