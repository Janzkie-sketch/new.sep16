
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Library Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Logo at the very top -->
    <div class="top-logo">
        <img src="img/logo.png" alt="Library Logo">
    </div>

    <!-- Main container -->
    <div class="container">
        <!-- Left Side -->
        <div class="left-side">
            <h1>Welcome to Mini Library</h1>
            <p>
                Explore endless books, borrow with ease, and enjoy reading anytime.
                Discover new stories, gain knowledge, and make learning fun.
                Your next adventure starts here log in now and begin!
            </p>
        </div>

        <!-- Right Side -->
        <div class="right-side">
            <div class="login-card">
                <h2>Login to Continue</h2>


                    <!-- Error Notification -->
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo "<div class='error-message'>" . $_SESSION['error'] . "</div>";
                unset($_SESSION['error']);
            }
            ?>

                <form action="db.php" method="POST">
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required placeholder="Enter username">
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter password">
                    </div>             
                    <button type="submit" class="btn-login">Login</button>
                </form>
            </div>
        </div>
    </div>


</body>
</html>
