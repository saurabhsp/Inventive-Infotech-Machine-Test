<?php
session_start();
include '../db.php';


// ---- CREATE / UPDATE ----
$deptName = "";
$isEdit = false;

if (isset($_POST['save'])) {
    $deptName = trim($_POST['department_name']);
    $id = $_POST['id'] ?? "";



    if ($deptName == "") {
        $error = "Department Name is required!";
    } else {
        if ($id) { // UPDATE
            mysqli_query($conn, "UPDATE departments SET name='$deptName' WHERE id=$id");
            $success = "Department updated successfully!";
        } else {
            // Check duplicate
            $check = mysqli_query($conn, "SELECT * FROM departments WHERE name = '$deptName'");
            if (mysqli_num_rows($check) > 0) {
                $error = "Department already exists!";
            } else {
                mysqli_query($conn, "INSERT INTO departments(name) VALUES('$deptName')");
                $success = "Department added successfully";
            }
        }
        $deptName = "";  // clear field
    }
}

// ---- DELETE ----
// if (isset($_GET['delete'])) {
//     $deleteId = $_GET['delete'];
//     mysqli_query($conn, "DELETE FROM departments WHERE id=$deleteId");
//     $success = "Department deleted successfully!";
// }

// ---- Delete mode ----
if (isset($_POST['delete'])) {
    $deleteId = $_POST['delete'];

    // Check if this department is assigned to any employee
    $checkUse = mysqli_query($conn, "SELECT emp_name FROM employees WHERE department_id = $deleteId");

    if (mysqli_num_rows($checkUse) > 0) {

        $empNames = [];
        while ($row = mysqli_fetch_assoc($checkUse)) {
            $empNames[] = $row['emp_name'];
        }

        $empList = implode(", ", $empNames);
        $error = "Unable to delete! This department is assigned to employees: $empList.";
        
    } else {
        mysqli_query($conn, "DELETE FROM departments WHERE id=$deleteId");
        $success = "Department deleted successfully!";
    }
}



if (isset($_POST['edit'])) {
    $editId = $_POST['edit'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM departments WHERE id=$editId"));
    $deptName = $data['name'];
    $isEdit = true;
}


// ---- LIST ----
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Department Master</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-4">

        <h3 class="mb-3">Department Master</h3>
        <a href="../dashboard.php" class="btn btn-secondary btn-sm mb-3">⬅ Back to Dashboard</a>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?= $isEdit ? "Edit Department" : "Add Department" ?></h5>
            </div>
            <div class="card-body">

                <!-- Success message -->
                <?php if (!empty($success)) { ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php } ?>

                <!-- Success message -->
                <?php if (!empty($message)) { ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php } ?>

                <!-- Error message -->
                <?php if (!empty($error)) { ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php } ?>

                <form method="POST">
                    <input type="hidden" name="id" value="<?= $isEdit ? $editId : "" ?>">
                    <div class="mb-3">
                        <label>Department Name:</label>
                        <input type="text" name="department_name" class="form-control"
                            value="<?= $deptName ?>" placeholder="Enter department name">
                    </div>
                    <button type="submit" name="save" class="btn btn-primary">
                        <?= $isEdit ? "Update" : "Save" ?>
                    </button>

                    <?php if ($isEdit) { ?>
                        <a href="index.php" class="btn btn-warning">Cancel Edit</a>
                    <?php } ?>
                </form>
            </div>
        </div>

        <!-- Department List -->
        <div class="card mt-4 shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Department List</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Department Name</th>
                            <th style="width:140px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($departments)) {
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $row['name'] ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="edit" value="<?= $row['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-warning">Edit</button>
                                    </form>

                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="delete" value="<?= $row['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>

                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>