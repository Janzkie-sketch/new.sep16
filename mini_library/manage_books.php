<?php
session_start();
include "db.php";

// ADD BOOK
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $sql = "INSERT INTO books (title, author, status) VALUES ('$title', '$author', 'Available')";
    $conn->query($sql);
    header("Location: manage_books.php");
    exit();
}

// DELETE BOOK
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: manage_books.php");
    exit();
}

// GET BOOK DATA FOR EDIT
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
}

// UPDATE BOOK
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $conn->query("UPDATE books SET title='$title', author='$author' WHERE id=$id");
    header("Location: manage_books.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Books</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 230px;
      background: #970c10;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar h3 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
    }
    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: #fff;
      text-decoration: none;
      margin: 5px 15px;
      border-radius: 8px;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background: #b11c21;
    }
    .content {
      margin-left: 250px;
      padding: 30px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .table thead {
      background: #343a40;
      color: #fff;
    }
    .page-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .page-header h2 {
      margin: 0;
      font-weight: bold;
      color: #333;
    }
  </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<!-- Main Content -->
<div class="content">
  <div class="page-header">
    <h2> Manage Books</h2>
  </div>

  <!-- Add / Edit Book Form -->
  <div class="card p-4 mb-4">
    <form method="POST">
      <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
      <div class="row g-3">
        <div class="col-md-4">
          <input type="text" name="title" placeholder="Book Title" value="<?= $editData['title'] ?? '' ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="author" placeholder="Author" value="<?= $editData['author'] ?? '' ?>" class="form-control" required>
        </div>
        <div class="col-md-4 d-flex gap-2">
          <?php if ($editData): ?>
            <button type="submit" name="update" class="btn btn-success w-100"><i class="bi bi-check2-circle"></i> Update</button>
            <a href="manage_books.php" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Cancel</a>
          <?php else: ?>
            <button type="submit" name="add" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add Book</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>

  <!-- Books Table -->
  <div class="card p-3">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Author</th>
          <th>Status</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM books");
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['title']}</td>
                      <td>{$row['author']}</td>
                      <td><span class='badge bg-" . ($row['status'] == 'Available' ? "success" : "danger") . "'>{$row['status']}</span></td>
                      <td class='text-center'>
                        <a href='manage_books.php?edit={$row['id']}' class='btn btn-warning btn-sm'><i class='bi bi-pencil-square'></i></a>
                        <a href='manage_books.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete this book?');\"><i class='bi bi-trash'></i></a>
                      </td>
                    </tr>";
          }
        } else {
          echo "<tr><td colspan='5' class='text-center text-muted'>No books found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
