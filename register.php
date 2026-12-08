<?php
require('DB/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    //Here we hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
try{

$conn = new PDO("mysql:host=$SQL_HOST; dbname=$SQL_DB",$SQL_USER, $SQL_PASS);

//Create possible PDO errors
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Insert a user into database with a prepared statement
$stmt = $conn->prepare(
    "INSERT INTO users (firstname, lastname, username, email, password)
    VALUES (:firstname, :lastname, :username, :email, :password)");

$stmt->bindParam(":firstname", $firstname);
$stmt->bindParam(":lastname", $lastname);
$stmt->bindParam(":username", $username);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":password", $hashed_password);
$stmt->execute();

echo "<p>Registration successful</p>";
echo "Thanks for registering, " . $firstname . ".<br>";
echo "You will soon be redirected to the login page.";
header("refresh:4; url=login.html");

//Print something out if successful
// echo "I am able to connect successfully";
} catch(PDOException $ex) {
 echo "I am unable to connect to database" .$ex->getMessage();
}

}

?>