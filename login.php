<?php
session_start();
include "config.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
        } else {
            echo "Invalid Password!";
        }

    } else {
        echo "User not found!";
    }
}
?>
<style>
body {
    background-image: url("bg.jpg");
    background-size: cover;        /* Full screen */
    background-repeat: no-repeat;  /* No repeat */
    background-position: center;   /* Center image */
    height: 100vh;
    margin: 0;
    background-attachment: fixed;
}

.card{
    opacity: 0.9;
    background-color:black;
    top:10%;
}
</style>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Here</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <div class="col-md-4"></div>
            <div class="col-md-4 card p-3 mx-auto">
<form method="POST" class="fom-group">
    <h2 class="bg-dark text-secondary p-2 text-center fw-bold text-uppercase">Login</h2><hr>
    <label class="label fw-bold mt-3">Username:</label>
    <input type="text" class="form-control" name="username" required>
    <label class="label fw-bold mt-3">Password:</label>
    <input type="password" class="form-control" name="password" required>
    <button type="submit" class="btn btn-dark mt-3" name="login">Login</button>
</form>

</div>
        <div class="col-md-4"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>
