<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>
<h2>Login</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST" action="">
Username: <input type="text" name="username" required><br><br>
Password: <input type="password" name="password" required><br><br>
<input type="submit" value="Login">
</form>
</body>
</html>

<?php
session_start();
// Check if user is already logged in, redirect to dashboard
if(isset($_SESSION['username'])) {
header("Location: dashboard.php");
exit();
}
// PHP logic for handling form submission and showing error will go here
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// 1. Get username and password from $_POST
$name = $_POST['username'];
$pass = $_POST['password'];
// 2. Connect to DB (mysqli_connect)
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "user_auth";

$conn = new mysqli($servername, $username, $password, $db_name);
// 3. Prepare a query to select user by username
$query = "SELECT * FROM users WHERE username = '$name'";
// 4. Execute query and get result
$result = $conn->query($query);
$user = $result->fetch_assoc();
// 5. If user exists, get the stored password_hash
$pass_hash = "";
if ($user)
    {
        $pass_hash = $user["password_hash"];
    }
// 6. Use password_verify() to check if submitted password matches the hash
$verified = FALSE;
if ($user)
    {
        $verified = password_verify($pass, $pass_hash);
    }
// 7. If it matches:
// - Set $_SESSION['username'] = $username;
// - Redirect to dashboard.php
if ($verified) 
    {
        $_SESSION['username'] = $name;
        header("Location: dashboard.php");
        exit();
    }
// 8. Else, set $error = "Invalid username or password.";
else 
    {
        $error = "Invalid username or password.";
    }
}
?>
