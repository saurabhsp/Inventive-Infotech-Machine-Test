<?php
session_start();
include "db.php";
$email = $password = "";
$errors = [];

// If redirected after registration
$regSuccess = isset($_GET['registered']) ? true : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email)) {
        $errors[] = "Email is required";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if (empty($errors)) {
        $query  = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['name'];
                header("Location: dashboard.php");
                exit;
            } else {
                $errors[] = "Invalid password";
            }
        } else {
            $errors[] = "Email not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h4>User Login</h4>
                </div>
                <div class="card-body">

                    <!-- Success message from registration -->
                    <?php if ($regSuccess) { ?>
                        <div class="alert alert-success">
                            User registered successfully! Please login.
                        </div>
                    <?php } ?>

                    <!-- Error messages -->
                    <?php if (!empty($errors)) { ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Email:</label>
                            <input type="email" name="email" value="<?= $email ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Password:</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>
  <div class="text-center mt-3">
        <a href="register.php">Don't have an account? Register here.</a>
    </div>
                </div>
            </div>
        </div>
    </div>

  

</div>
</body>
</html>
