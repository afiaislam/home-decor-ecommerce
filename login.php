<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password is incorrect!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - DecoCrafto</title>
<style>
body {
    font-family: 'Lato', sans-serif;
    background-image:url("photo/image.png") ;
    background-size:cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
form {
    background: linear-gradient(135deg, #7e8a3bff, #2575fc);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 350px;
    text-align: center;
    position: relative;
    color: #fff;
}
form h2 {
    margin-bottom: 25px;
    font-size: 26px;
}
input[type="email"], input[type="password"] {
    width: 90%;
    padding: 12px 15px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
    font-size: 15px;
}
button {
    width: 95%;
    background-color: #ff9a9e;
    color: white;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
}
button:hover {
    background-color: #fad0c4;
}
.error-msg {
    color: #842029;
    background: #f8d7da;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
}
p.bottom-link {
    margin-top: 15px;
    font-size: 14px;
}
p.bottom-link a {
    color: #fff;
    text-decoration: underline;
}
</style>
</head>
<body>

<form method="post">
    <h2>Login</h2>
    <?php if(isset($error)) { echo "<div class='error-msg'>$error</div>"; } ?>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
    <p class="bottom-link">Don't have an account? <a href="signup.php">Sign Up</a></p>
</form>

</body>
</html>
