<?php
// DB Connection
include 'db.php';

$name = $email = $password = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    // If no errors → insert
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $check = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $errors[] = "Email already exists!";
        } else {
            $query = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$hashedPassword')";
            if (mysqli_query($conn, $query)) {
                header("Location: login.php?registered=1");
                exit;
                // $success = "Registration Successful!";
                // $name = $email = $password = ""; // clear form
            } else {
                $errors[] = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>User Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>User Registration</h4>
                    </div>
                    <div class="card-body">

                        <!-- Validation Error messages -->
                        <?php if (!empty($errors)) { ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
                            </div>
                        <?php } ?>

                        <!-- Success message -->
                        <?php if (!empty($success)) { ?>
                            <div class="alert alert-success">
                                <?= $success ?>
                            </div>
                        <?php } ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label>Name:</label>
                                <input type="text" name="name" value="<?= $name ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Email:</label>
                                <input type="email" name="email" value="<?= $email ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Password:</label>
                                <input type="password" name="password" class="form-control">
                                <small class="text-muted">Minimum 6 characters required</small>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Register</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="login.php">Already have an account? Login Here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>