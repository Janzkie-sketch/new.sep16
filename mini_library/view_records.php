<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Borrow Records</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    /* Make return date badge text bigger */
    .return-badge {
      font-size: 1rem;   /* default is 0.75rem in Bootstrap */
      padding: 0.5em 0.75em;
    }
  </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<!-- Main Content -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-journal-text text-primary"></i> Borrow Records</h2>
  </div>

  <!-- Borrow Records Table -->
  <div class="card p-3 shadow-sm">
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th><i class="bi bi-book"></i> Book Title</th>
          <th><i class="bi bi-person-lines-fill"></i> Author</th>
          <th><i class="bi bi-person-fill"></i> Borrower Name</th>
          <th><i class="bi bi-mortarboard-fill"></i> Course</th>
          <th><i class="bi bi-calendar-event"></i> Borrow Date</th>
          <th><i class="bi bi-calendar-check"></i> Return Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT br.*, b.title, b.author 
                FROM borrow_records br
                JOIN books b ON br.book_id = b.id
                ORDER BY br.borrow_date DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['title']}</td>
                      <td>{$row['author']}</td>
                      <td>{$row['borrower_name']}</td>
                      <td>{$row['borrower_course']}</td>
                      <td>{$row['borrow_date']}</td>
                      <td>" . 
                        ($row['return_date'] 
                          ? "<span class='badge bg-success return-badge'>{$row['return_date']}</span>" 
                          : "<span class='badge bg-danger return-badge'>Not Returned</span>") 
                      . "</td>
                    </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-center text-muted'>No records found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
