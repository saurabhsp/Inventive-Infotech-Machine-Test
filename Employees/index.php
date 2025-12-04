<?php
session_start();
include '../db.php';

// Get dept & designations for dropdown
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY name ASC");
$designations = mysqli_query($conn, "SELECT * FROM designations ORDER BY title ASC");

$isEdit = false;
$emp_name = $address = $contact_no = $salary = $department_id = $designation_id = "";

// Create / Update
if (isset($_POST['save'])) {
    $emp_name = trim($_POST['emp_name']);
    $address = trim($_POST['address']);
    $contact_no = trim($_POST['contact_no']);
    $salary = trim($_POST['salary']);
    $department_id = trim($_POST['department_id']);
    $designation_id = trim($_POST['designation_id']);
    $profile_img = "";

    // Save cropped image
    if (!empty($_POST['cropped_img'])) {
        $img = $_POST['cropped_img'];
        $img = explode(",", $img)[1];
        $img = base64_decode($img);
        $profile_img = time() . ".png";
        file_put_contents("../public/" . $profile_img, $img);
    }

    $id = $_POST['id'] ?? "";

    // Validation
    if ($emp_name == "" || $address == "" || $contact_no == "" || $salary == "" || $department_id == "" || $designation_id == "") {
        $error = "All fields are required!";
    } elseif (!preg_match('/^[0-9]{10}$/', $contact_no)) {
        $error = "Contact No must be exactly 10 digits!";
    } elseif (!is_numeric($salary) || $salary <= 0) {
        $error = "Salary must be a valid number greater than 0!";
    } else {

        if ($id) { // UPDATE
            $query = "UPDATE employees SET emp_name='$emp_name', address='$address', contact_no='$contact_no',
                salary='$salary', department_id='$department_id', designation_id='$designation_id'";
            if ($profile_img != "") $query .= ", profile_img='$profile_img'";
            $query .= " WHERE id=$id";
            mysqli_query($conn, $query);
            $success = "Employee updated successfully!";
        } else { // INSERT
            mysqli_query($conn, "INSERT INTO employees(emp_name, address, contact_no, salary, department_id, designation_id, profile_img)
                VALUES ('$emp_name', '$address', '$contact_no', '$salary', '$department_id', '$designation_id', '$profile_img')");
            $success = "Employee added successfully!";
        }

        $emp_name = $address = $contact_no = $salary = $department_id = $designation_id = "";
    }
}

// Delete
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT profile_img FROM employees WHERE id=$deleteId"));
    if (!empty($data['profile_img']) && file_exists("../public/" . $data['profile_img'])) {
        unlink("../public/" . $data['profile_img']);
    }
    mysqli_query($conn, "DELETE FROM employees WHERE id=$deleteId");
    $success = "Employee deleted successfully!";
}

// Edit
if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM employees WHERE id=$editId"));
    $emp_name = $data['emp_name'];
    $address = $data['address'];
    $contact_no = $data['contact_no'];
    $salary = $data['salary'];
    $department_id = $data['department_id'];
    $designation_id = $data['designation_id'];
    $isEdit = true;
}

// List
$employees = mysqli_query($conn, "
    SELECT employees.*, departments.name AS department, designations.title AS designation
    FROM employees
    JOIN departments ON departments.id = employees.department_id
    JOIN designations ON designations.id = employees.designation_id
    ORDER BY employees.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Employee Master</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
<div class="container mt-4">

<h3 class="mb-3">Employee Master</h3>
<a href="../dashboard.php" class="btn btn-secondary btn-sm mb-3">⬅ Back to Dashboard</a>

<!-- Form -->
<div class="card shadow">
<div class="card-header bg-primary text-white">
<h5><?= $isEdit ? "Edit Employee" : "Add Employee" ?></h5>
</div>
<div class="card-body">

<?php if (!empty($success)) { ?><div class="alert alert-success"><?= $success ?></div><?php } ?>
<?php if (!empty($error)) { ?><div class="alert alert-danger"><?= $error ?></div><?php } ?>

<form method="POST">
<input type="hidden" name="id" value="<?= $isEdit ? $editId : "" ?>">

<div class="row">
<div class="col-md-6 mb-2"><label>Employee Name:</label><input type="text" name="emp_name" class="form-control" value="<?= $emp_name ?>"></div>
<div class="col-md-6 mb-2"><label>Contact No:</label><input type="text" name="contact_no" class="form-control" value="<?= $contact_no ?>"></div>
<div class="col-md-6 mb-2"><label>Address:</label><input type="text" name="address" class="form-control" value="<?= $address ?>"></div>
<div class="col-md-6 mb-2"><label>Salary:</label><input type="number" name="salary" class="form-control" value="<?= $salary ?>"></div>

<div class="col-md-6 mb-2"><label>Profile Image:</label>
<input type="file" id="profile" class="form-control" accept="image/*">
<input type="hidden" name="cropped_img" id="cropped_img"></div>

<div class="col-md-6 mb-2"><label>Department:</label>
<select name="department_id" class="form-control">
<option value="">Select Department</option>
<?php while ($d = mysqli_fetch_assoc($departments)) { ?>
<option value="<?= $d['id'] ?>" <?= ($department_id == $d['id']) ? 'selected' : '' ?>><?= $d['name'] ?></option>
<?php } ?>
</select></div>

<div class="col-md-6 mb-2"><label>Designation:</label>
<select name="designation_id" class="form-control">
<option value="">Select Designation</option>
<?php while ($ds = mysqli_fetch_assoc($designations)) { ?>
<option value="<?= $ds['id'] ?>" <?= ($designation_id == $ds['id']) ? 'selected' : '' ?>><?= $ds['title'] ?></option>
<?php } ?>
</select></div>
</div>

<button type="submit" name="save" class="btn btn-primary mt-2"><?= $isEdit ? "Update" : "Save" ?></button>
<?php if ($isEdit) { ?><a href="index.php" class="btn btn-warning mt-2">Cancel Edit</a><?php } ?>
</form>
</div>
</div>

<!-- List -->
<div class="card mt-4 shadow">
<div class="card-header bg-dark text-white"><h5>Employee List</h5></div>
<div class="card-body p-0">
<table class="table table-bordered table-striped mb-0">
<thead><tr>
<th>#</th><th>Image</th><th>Name</th><th>Department</th><th>Designation</th><th>Salary</th><th>Contact</th><th>Address</th><th>Image</th><th>Action</th>
</tr></thead>
<tbody>
<?php $i = 1; while ($row = mysqli_fetch_assoc($employees)) { ?>
<tr>
<td><?= $i++ ?></td>
<td><img src="../public/<?= $row['profile_img'] ?>" width="60" height="60" style="border-radius:8px"></td>
<td><?= $row['emp_name'] ?></td>
<td><?= $row['department'] ?></td>
<td><?= $row['designation'] ?></td>
<td><?= $row['salary'] ?></td>
<td><?= $row['contact_no'] ?></td>
<td><?= $row['address'] ?></td>
<td>
    <img src="http://localhost/Inventive_inf/public/<?= $row['profile_img'] ?>" 
         width="50" height="50" style="border-radius:5px;">
</td>



<td>
<a href="index.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

</div>

<!-- Cropper Modal -->
<div class="modal fade" id="cropModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header"><h5 class="modal-title">Crop Image</h5></div>
<div class="modal-body text-center">
<img id="imagePreview" style="max-width:100%;">
</div>
<div class="modal-footer">
<button class="btn btn-success" id="cropBtn">Crop & Save</button>
</div>
</div>
</div>
</div>

<script>
let cropper;
document.getElementById('profile').addEventListener('change', function(e) {
    let file = e.target.files[0]; if (!file) return;
    document.getElementById('imagePreview').src = URL.createObjectURL(file);
    let modal = new bootstrap.Modal(document.getElementById('cropModal'));
    modal.show();
    setTimeout(() => {
        cropper?.destroy();
        cropper = new Cropper(document.getElementById('imagePreview'), {
            aspectRatio: 1, viewMode: 1
        });
    }, 500);
});

document.getElementById('cropBtn').addEventListener('click', function() {
    let canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
    document.getElementById('cropped_img').value = canvas.toDataURL("image/png");
    bootstrap.Modal.getInstance(document.getElementById('cropModal')).hide();
});
</script>

</body>
</html>
