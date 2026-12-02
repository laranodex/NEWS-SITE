<?php include "header.php";
include "config.php";

if (isset($_POST['submit'])) {

    $uid = mysqli_real_escape_string($conn, $_POST['uid']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);


    $sqlUser = "UPDATE user SET first_name='{$fname}', last_name= '{$lname}', username='{$username}', role='{$role}' WHERE id='{$uid}'";

    if (mysqli_query($conn, $sqlUser)) {
        header("location: {$hostname}/admin/users.php");

        mysqli_close($conn);
    } else {
        die("Query Unsuccessful!");
    }
}

?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Modify User Details</h1>
            </div>
            <div class="col-md-offset-4 col-md-4">
                <?php

                $id = mysqli_real_escape_string($conn, $_GET['uid']);

                $sql = "SELECT * FROM user WHERE id='{$id}'";
                $res = mysqli_query($conn, $sql);

                if (mysqli_num_rows($res) > 0) {

                    $row = mysqli_fetch_assoc($res);
                ?>
                    <!-- Form Start -->
                    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
                        <div class="form-group">
                            <input type="hidden" name="uid" class="form-control" value="1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="fname" class="form-control" value="<?php echo $row['first_name'] ?>" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="lname" class="form-control" value="<?php echo $row['last_name'] ?>" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label>User Name</label>
                            <input type="text" name="username" class="form-control" value="<?php echo $row['username'] ?>" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label>User Role</label>
                            <select class="form-control" name="role" value="<?php echo $row['role']; ?>">
                                <?php
                                if ($row['role'] == 1) {
                                    echo '<option value="0">normal User</option>
                                        <option value="1" selected>Admin</option>';
                                } else {
                                    echo '<option value="0" selected>normal User</option>
                                <option value="1">Admin</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <input type="submit" name="submit" class="btn btn-primary" value="Update" required />
                    </form>
                    <!-- /Form -->
                <?php
                }
                ?>

            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>