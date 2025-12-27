<?php
session_start();
include "db.php";
 echo "<a href ='login.php'>Войти<a/>";
echo "<h2>Каталог игрушек</h2>";
$result =$conn->query("SELECT * FROM products" );
while($row = $result->fetch_assoc()){
echo "название: ". $row['name_product'],
"<br>";
echo "производитель: ". $row['proizvoditel'],
"<br>";
echo "Материал: ". $row['material'],
"<br>";
echo "цена: ". $row['price'],
"<br>";

   
}
echo "<hr>";
?>