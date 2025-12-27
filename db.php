<?php
$conn = new mysqli("localhost", "root","", "elka2026");
if ($conn->connect_error){
    die("ошибкаподключения: ". 
    $conn->connect_error);
}
?>