<?php
session_start();
include '../db.php';


// ---- CREATE / UPDATE ----
$title = "";
$isEdit = false;

if (isset($_POST['save'])) {
    $title = trim($_POST['title']);
    $id = $_POST['id'] ?? "";

    if ($title == "") {
        $error = "Designation Title is required!";
    } else {
        if ($id) { // UPDATE
            mysqli_query($conn, "UPDATE designations SET title='$title' WHERE id=$id");
            $success = "Designation updated successfully!";
        } else { // INSERT
            mysqli_query($conn, "INSERT INTO designations (title) VALUES ('$title')");
            $success = "Designation added successfully!";
        }
        $title = "";  // clear field
    }
}

// ---- DELETE ----
// ---- Delete mode ----
if (isset($_POST['delete'])) {
    $deleteId = $_POST['delete'];

    // Check if this designation is assigned to any employee
    $checkUse = mysqli_query($conn, "SELECT emp_name FROM employees WHERE designation_id = $deleteId");

    if (mysqli_num_rows($checkUse) > 0) {

        $empNames = [];
        while ($row = mysqli_fetch_assoc($checkUse)) {
            $empNames[] = $row['emp_name'];
        }

        $empList = implode(", ", $empNames);
        $error = "Unable to delete! This designation is assigned to employees: $empList.";

    } else {
        mysqli_query($conn, "DELETE FROM designations WHERE id=$deleteId");
        $success = "Designation deleted successfully!";
    }
}




if (isset($_POST['edit'])) {
    $editId = $_POST['edit'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM designations WHERE id=$editId"));
$title = $data['title'];
    $isEdit = true;
}


// ---- LIST ----
$designations = mysqli_query($conn, "SELECT * FROM designations ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Designation Master</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<div class="container mt-4">

    <h3 class="mb-3">Designation Master</h3>
    <a href="../dashboard.php" class="btn btn-secondary btn-sm mb-3">⬅ Back to Dashboard</a>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><?= $isEdit ? "Edit Designation" : "Add Designation" ?></h5>
        </div>
        <div class="card-body">

            <!-- Success message -->
            <?php if (!empty($success)) { ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php } ?>

            <!-- Error message -->
            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <form method="POST">
                <input type="hidden" name="id" value="<?= $isEdit ? $editId : "" ?>">
                <div class="mb-3">
                    <label>Designation Title:</label>
                    <input type="text" name="title" class="form-control"
                           value="<?= $title ?>" placeholder="Enter designation title">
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

    <!-- Designation List -->
    <div class="card mt-4 shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Designation List</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Created At</th>
                    <th style="width: 140px;">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_assoc($designations)) {
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['title'] ?></td>
                        <td><?= date("d-m-Y", strtotime($row['created_at'])) ?></td>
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
