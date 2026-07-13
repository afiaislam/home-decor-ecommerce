<?php
include 'db.php';

if(isset($_POST['signup'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$password')";
    
    if(mysqli_query($conn, $sql)){
        $message = "Registration successful! You can <a href='login.php'>login</a> now.";
        $msg_type = "success";
    } else {
        $message = "Error: " . mysqli_error($conn);
        $msg_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - DecoCrafto</title>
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
    background: linear-gradient(135deg, #9baa5aff, #fad0c4);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 350px;
    text-align: center;
    position: relative;
}
form h2 {
    margin-bottom: 25px;
    color: #fff;
    font-size: 26px;
}
input[type="text"], input[type="email"], input[type="password"] {
    width: 90%;
    padding: 12px 15px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
    font-size: 15px;
}
button {
    width: 95%;
    background-color: #6a11cb;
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
    background-color: #2575fc;
}
.success-msg {
    color: #0f5132;
    background: #d1e7dd;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.error-msg {
    color: #842029;
    background: #f8d7da;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
}
a {
    color: #fff;
    text-decoration: underline;
}
p.bottom-link {
    margin-top: 15px;
    font-size: 14px;
    color: #fff;
}
</style>
</head>
<body>

<form method="post">
    <h2>Sign Up</h2>
    <?php
    if(isset($message)){
        echo "<div class='" . ($msg_type=="success"?"success-msg":"error-msg") . "'>$message</div>";
    }
    ?>
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="signup">Sign Up</button>
    <p class="bottom-link">Already have an account? <a href="login.php">Login</a></p>
</form>

</body>
</html>
