<?php
include('db.php');

// --- Step 1: Records per page
$limit = 5; // per page kitne records

// --- Step 2: Current page number
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1; // default
}

// --- Step 3: Search Query
$search = "";
$where = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($connection, $_GET['search']);
    $where = "WHERE name LIKE '%$search%' OR mail LIKE '%$search%' OR phone LIKE '%$search%'";
}

// --- Step 4: Offset calculate
$offset = ($page - 1) * $limit;

// --- Step 5: Fetch records with LIMIT + SEARCH
$sql = "SELECT * FROM `sam-tbl` $where LIMIT $offset, $limit";
$result = mysqli_query($connection, $sql);

// --- Step 6: Count total rows for pagination
$countQuery = "SELECT COUNT(*) as total FROM `sam-tbl` $where";
$countResult = mysqli_query($connection, $countQuery);
$totalRow = mysqli_fetch_assoc($countResult)['total'];

// Total pages
$totalPages = ceil($totalRow / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Info</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">Employee Info</h2>
  <a href="Add.php"><button  class="btn btn-primary mb-3">Add New</button></a>

  <!-- 🔎 Search Form -->
  <form class="row g-3 mb-4" method="GET" action="">
    <div class="col-md-6">
      <input type="text" class="form-control" name="search" placeholder="Search by name, mail or phone" 
             value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary">Search</button>
    </div>
    <div class="col-md-2">
      <a href="read.php" class="btn btn-secondary">Reset</a>
    </div>
  </form>

  <!-- Table -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Mail</th>
        <th>Phone</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['mail']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td>
              <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Edit</a>
              <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr>
          <td colspan="5" class="text-center">No records found</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <!-- Pagination -->
  <nav>
    <ul class="pagination">
      <!-- Previous Button -->
      <li class="page-item <?php if($page <= 1){ echo 'disabled'; } ?>">
        <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
      </li>

      <!-- Page Numbers -->
      <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
        <li class="page-item <?php if($i == $page){ echo 'active'; } ?>">
          <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
        </li>
      <?php } ?>

      <!-- Next Button -->
      <li class="page-item <?php if($page >= $totalPages){ echo 'disabled'; } ?>">
        <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
      </li>
    </ul>
  </nav>
</div>
</body>
</html>
