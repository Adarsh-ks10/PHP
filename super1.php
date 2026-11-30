<?php
$name = $_GET['name'] ?: 'Guest';
$age = (int) ($_GET['age'] ?? 0);
echo "Hello, " .$name;
echo '<a href="sup1.html"><br>Enter another name</a>';
?>