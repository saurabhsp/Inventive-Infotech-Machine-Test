<?php
session_start();
include "db.php";
// Block unauthorized users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch counts for cards
$totalDepartments   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM departments"))[0];
$totalDesignations  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM designations"))[0];
$totalEmployees     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM employees"))[0];

// Latest 5 employee list with JOIN
$latestEmployees = mysqli_query($conn, "
    SELECT employees.emp_name, employees.address, employees.contact_no, employees.salary,
           departments.name AS department,
           designations.title AS designation,
           employees.created_at
    FROM employees
    JOIN departments ON departments.id = employees.department_id
    JOIN designations ON designations.id = employees.designation_id
    ORDER BY employees.id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h3>Welcome, <?= $_SESSION['username'] ?> 👋</h3><span></span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
        <hr>

        <!-- Cards Section -->
        <div class="row text-center">
            <div class="col-md-4">
                <div class="card shadow p-3">
                    <h4>Total Departments</h4>
                    <h2 class="text-primary"><?= $totalDepartments ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow p-3">
                    <h4>Total Designations</h4>
                    <h2 class="text-success"><?= $totalDesignations ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow p-3">
                    <h4>Total Employees</h4>
                    <h2 class="text-danger"><?= $totalEmployees ?></h2>
                </div>
            </div>
        </div>

        <div class="container mt-4 text-center">

            <a href="Department/index.php"><button class="btn btn-info ">Add Department</button></a>
            <a href="Designations/index.php"><button class="btn btn-info ">Add Designations</button></a>
            <a href="Employees/index.php"><button class="btn btn-info ">Add Employee</button></a>
        </div>


        <!-- Latest Employees Table -->
        <div class="card mt-4 shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Latest 5 Employees</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Contact No</th>
                            <th>Salary</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($latestEmployees)) {
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $row['emp_name'] ?></td>
                                <td><?= $row['department'] ?></td>
                                <td><?= $row['designation'] ?></td>
                                <td><?= $row['contact_no'] ?></td>
                                <td><?= $row['salary'] ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>