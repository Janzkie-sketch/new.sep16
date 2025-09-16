
<div class="sidebar">
  <h3> Admin</h3>
  <a href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="manage_books.php"><i class="bi bi-journal-bookmark-fill"></i> Manage Books</a>
  <a href="view_records.php"><i class="bi bi-view-list"></i> View Records</a>
  <a href="manage_users.php"><i class="bi bi-people-fill"></i> Manage Users</a>
  <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

  <!-- dynamic username -->
    <h6>
    Hello, 
    <?php 
    if (isset($_SESSION['username'])) {
        echo htmlspecialchars($_SESSION['username']); 
    } else {
        echo "Guest";
    }
  ?>
</h6>

</div>

<style>
  .sidebar {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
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
    margin: 5px 0;              /* add spacing between buttons */
    border-radius: 8px;
    transition: background 0.3s, transform 0.2s;
    width: 100%;                 /* make links fill full width */
  }

  .sidebar a:hover {
    background: #b11c21;
    transform: translateY(-3px); /* slight lift on hover */
  }

  .content {
    margin-left: 250px;
    padding: 30px;
  }

  .sidebar h6 {
    margin-top: 140%;
    margin-right: 50px;
    text-align: center;
  }
</style>
