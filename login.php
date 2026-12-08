<?php
require('DB/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

//    //Now, connect to the database
//    $SQL_HOST = "localhost";
//    $SQL_DB = "mycollege";
//    $SQL_USERNAME = "root";
//    $SQL_PASSWORD = "";

try {
$conn = new PDO("mysql:host=$SQL_HOST; dbname=$SQL_DB",$SQL_USER, $SQL_PASS);


$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//Now, check if user actually exists in database
$stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
$stmt->bindParam(":username", $username);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
// Check the password
if (password_verify($password, $user["password"])) {
    session_start();
    $_SESSION["user"] = $user;

echo '<script type="text/javascript">
   window.onload = function() {
   alert("Welcome to Johnsith Business");
   window.location.href = "storefront.php";
  };
</script>';

} else {
  echo "<h2>Login Unsuccessful</h2>";
  echo "Invalid email or password.";
}

} else {
  echo "<h2>Login Unsuccessful</h2>";
  echo "User doesn't exist";
}

} catch (PDOException $ex) {
echo "Unable to connect: " . $ex->getMessage();
}

}
?>
