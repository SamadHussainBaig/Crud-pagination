<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-8 ">
        <h2 class=" text-primary mt-5">Add Employee</h2>
    
  <form action="insert.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="name" class="form-label">Name</label>
      <input type="text" class="form-control"  placeholder="Enter Your Name" name="name" required>
    </div>

    <div class="mb-3">
      <label for="mail" class="form-label">Mail</label>
      <input type="email" class="form-control"  placeholder="Enter Your Mail" name="mail" required>
    </div>

      <form action="insert.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="number" class="form-label">Number</label>
      <input type="number" class="form-control"  placeholder="Enter Your Phone Number" name="number" required>
    </div>

    <button type="submit " class="btn btn-primary " name="abb-btn">Add</button>
  </form>

     </div>
    </div>
  </div>
</body>

</html>