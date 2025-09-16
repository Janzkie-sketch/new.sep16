<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
  <h2 class="mb-5"> Dashboard</h2>

 <div class="row text-center">
  <div class="col-md-4">
    <div class="card stat-card p-4">
      <h4 class="stat-number">120</h4>
      <p class="stat-label">All Books</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card stat-card p-4">
      <h4 class="stat-number">23</h4>
      <p class="stat-label">Issued Books</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card stat-card p-4">
      <h4 class="stat-number">5</h4>
      <p class="stat-label">Users</p>
    </div>
  </div>
</div>

<style>
  .stat-card {
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
  }
  .stat-number {
    font-size: 2rem;       /* bigger numbers */
    font-weight: bold;
    margin-bottom: 10px;   /* space between number and label */
  }
  .stat-label {
    font-size: 1rem;
    color: #6c757d;
    margin: 0;
  }
</style>


  </div>
</div>

</body>
</html>
