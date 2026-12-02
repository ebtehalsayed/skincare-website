<?php
if(!isset($_SESSION)){
    session_start();
}
$error = array();

$db = mysqli_connect('localhost', 'root', '', 'my_project');

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($db, $_POST['un']);
    $email = mysqli_real_escape_string($db, $_POST['em']);
    $password1 = mysqli_real_escape_string($db, $_POST['psw1']);
    $password2 = mysqli_real_escape_string($db, $_POST['psw2']);

    if(empty($username)){ array_push($error, "Username is required"); }
    if(empty($email)){ array_push($error, "Email is required"); }
    if(empty($password1)){ array_push($error, "Password is required"); }
    
    if($password1 != $password2){
        array_push($error, "Passwords do not match");
}

    if(count($error) == 0){
        $sql1 = "INSERT INTO users (username, email, password) Values ('$username', '$email', '$password1')";
        mysqli_query($db, $sql1);
}
}

// login
if(isset($_POST['Login'])){
    $username = mysqli_real_escape_string($db, $_POST['un']);
    $password = mysqli_real_escape_string($db, $_POST['psw1']);

    if(empty($username)){ array_push($error, "Username is required"); }
    if(empty($password)){ array_push($error, "Password is required"); }

    if(count($error) == 0){
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = mysqli_query($db, $query);

        if(mysqli_num_rows($result) == 1){
            $_SESSION['username'] = $username;
            $_SESSION['success'] = "welcome you are logged in";
            header('location: index.php'); 
        }
    }
}
//logout
if(isset($_GET['logout'])){
    session_destroy();
    unset($_SESSION['username']);
    header('location:login.php');
}
?>