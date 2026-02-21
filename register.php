<?php
include "config.php";

if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "Registration Successful!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<style>
body {
    background-image:linear-gradient(rgba(0,0,0,0.3),rgba(0,0,0,0.3)),url("bg.png");
    background-size: cover;        /* Full screen */
    background-repeat: no-repeat;  /* No repeat */
    /*background-position: center;    Center image */
    height: 100vh;
    margin: 0;
    background-attachment: fixed;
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
  <body oncontextmenu="return false">
        <div class="col-md-4"></div>
            <div class="col-md-4 p-3 mx-auto" style="background-color: rgba(0,0,0,0.4); margin-top:200px">
                <form method="POST" class="form-group">
                    <h2 class="bg-dark text-secondary p-2 text-center fw-bold text-uppercase">Register Here</h2>
                        <label class="label fw-bold text-light mt-3">Username:</label>
                        <input type="text" class="form-control" name="username" required>
                        <label class="label text-light fw-bold mt-3">Email:</label>
                        <input type="email" class="form-control" name="email" required>
                        <label class="label text-light fw-bold mt-3">Password:</label>
                        <input type="password" class="form-control" name="password" required>
                    <button type="submit" class="btn btn-dark mt-3" name="register">Register</button>
                </form>
            </div>
        <div class="col-md-4"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>



