<?php
include "config.php";

session_start();

if (isset($_SESSION['username'])) {
    header("Location: {$hostname}/admin/post.php");
}

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {

        // Check username
        $sql = "SELECT * FROM user WHERE username = '{$username}'";

        $res = mysqli_query($conn, $sql) or die("Query Unsuccessful!");

        if (mysqli_num_rows($res) > 0) {

            $row = mysqli_fetch_assoc($res);

            // Verify password
            if (password_verify($password, $row['password'])) {

                // Regenerate session ID
                session_regenerate_id(true);

                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                header("Location: {$hostname}/admin/post.php");
                exit();
            } else {

                $error = "Username and Password not matched!";
            }
        } else {

            $error = "Username and Password not matched!";
        }
    } else {

        $error = "Username and Password is required!";
    }
}
?>

<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>ADMIN | Login</title>

    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="font/font-awesome-4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div id="wrapper-admin" class="body-content">

        <div class="container">

            <div class="row">

                <div class="col-md-offset-4 col-md-4">

                    <img class="logo" src="images/news.jpg">

                    <h3 class="heading">Admin</h3>

                    <!-- Form Start -->

                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">

                        <div class="form-group">

                            <label>Username</label>

                            <input type="text" name="username" class="form-control" required>

                        </div>

                        <div class="form-group">

                            <label>Password</label>

                            <input type="password" name="password" class="form-control" required>

                        </div>

                        <input type="submit" name="login" class="btn btn-primary" value="Login" />

                    </form>

                    <!-- Form End -->

                    <?php
                    if (isset($error)) {
                        echo "<div class='alert alert-danger'>{$error}</div>";
                    }
                    ?>

                </div>

            </div>

        </div>

    </div>

</body>

</html>