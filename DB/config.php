<?php
$SQL_HOST = "localhost";
$SQL_USER = "root";
$SQL_PASS = "";
$SQL_DB = "viraclothing";

try {
$conn = new PDO("mysql:host=$SQL_HOST; dbname=$SQL_DB", $SQL_USER, $SQL_PASS);

//Create a possible PDO error
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//Print out a success message if successful
echo "Connection successful";

} catch (PDOException $ex)  {
echo "I am not able to connect" .$ex->getMessage();
}

?>