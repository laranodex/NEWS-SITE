
<?php
include "config.php";

if (isset($_GET['uid']) && !empty($_GET['uid'])) {

    $uid = mysqli_real_escape_string($conn, $_GET['uid']);

    if (!is_numeric($uid)) {
        die("Invalid User ID!");
    }

    $sql = "DELETE FROM user WHERE id = '{$uid}'";

    if (mysqli_query($conn, $sql)) {

        header("Location: {$hostname}/admin/users.php");
        exit();
    } else {
        echo "<p style='color:red; margin:10px 0;'>
                Can't Delete the User Record.
              </p>";
    }
} else {
    echo "<p style='color:red; margin:10px 0;'>
            User not found!
          </p>";
}

mysqli_close($conn);
?>
