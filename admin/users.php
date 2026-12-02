<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Users</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-user.php">add user</a>
            </div>
            <div class="col-md-12">
                <table class="content-table">
                    <thead>
                        <th>S.No.</th>
                        <th>Full Name</th>
                        <th>User Name</th>
                        <th>Role</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <?php

                        include "config.php";

                        $sqlUsers = "SELECT * FROM user";
                        $resUsers = mysqli_query($conn, $sqlUsers);

                        if (mysqli_num_rows($resUsers) > 0) {
                            $i = 1;
                            while ($rowUser = mysqli_fetch_assoc($resUsers)) {
                        ?>
                                <tr>
                                    <td class='id'><?php echo $i++ ?></td>
                                    <td><?php echo $rowUser['first_name'] . " " . $rowUser['last_name']; ?></td>
                                    <td><?php echo $rowUser['username']; ?></td>
                                    <td>
                                        <?php
                                        echo ($rowUser['role'] == 1) ? "Admin" : "Normal User";
                                        ?>
                                    </td>
                                    <td class='edit'>
                                        <a href='update-user.php?uid=<?php echo $rowUser['id']; ?>'><i class='fa fa-edit'></i></a>
                                        &ensp; <a href='delete-user.php?uid=<?php echo $rowUser['id']; ?>'><i class='fa fa-trash-o'></i></a>
                                    </td>
                                </tr>

                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5'>Users Not Found!</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <ul class='pagination admin-pagination'>
                    <li class="active"><a>1</a></li>
                    <li><a>2</a></li>
                    <li><a>3</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php include "header.php"; ?>