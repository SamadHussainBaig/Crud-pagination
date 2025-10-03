<?php
include('db.php');

// Agar ID request me hai
if (isset($_REQUEST['id'])) {
    $id = intval($_REQUEST['id']);
} else {
    die("<h1>Error: ID not provided!</h1>");
}

// Purana data nikal lo
$query = "SELECT * FROM `sam-tbl` WHERE id='$id' ";
$request = mysqli_query($connection, $query);
$data = mysqli_fetch_array($request);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg p-4">
                <h2 class="text-center mb-4">Update Employee</h2>

                <form action="update-code.php" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Employee Name</label>
                        <input type="text" class="form-control" id="name" 
                               value="<?php echo $data['name']; ?>" 
                               placeholder="Enter Name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="mail" class="form-label">Mail</label>
                        <input type="email" class="form-control" id="mail" 
                               value="<?php echo $data['mail']; ?>" 
                               placeholder="Enter Mail" name="mail" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="number" class="form-control" id="phone" 
                               value="<?php echo $data['phone']; ?>" 
                               placeholder="Enter Phone" name="phone" required>
                    </div>

                    <!-- Hidden ID -->
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                    <button type="submit" class="btn btn-primary w-100" name="update-btn">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
