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

                        $limit = 1;

                        if (isset($_GET['page'])) {
                            $page = (int) $_GET['page'];
                        } else {
                            $page = 1;
                        }

                        if ($page < 1) {
                            $page = 1;
                        }

                        $offset = ($page - 1) * $limit;

                        // Fetch users
                        $sqlUsers = "SELECT * FROM user ORDER BY id DESC LIMIT {$offset}, {$limit}";

                        $resUsers = mysqli_query($conn, $sqlUsers);

                        if (mysqli_num_rows($resUsers) > 0) {

                            $i = $offset + 1;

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

                <?php
                // Count total records
                $sqlCount = "SELECT COUNT(*) AS total FROM user";
                $resCount = mysqli_query($conn, $sqlCount);

                $rowCount = mysqli_fetch_assoc($resCount);

                $total_record = $rowCount['total'];

                // Calculate total pages
                $total_pages = ceil($total_record / $limit);

                echo "<ul class='pagination admin-pagination'>";

                // Previous button
                if ($page > 1) {
                    $prev = $page - 1;

                    echo "<li><a href='users.php?page={$prev}'>Previous</a></li>";
                }

                // Page numbers
                for ($i = 1; $i <= $total_pages; $i++) {

                    $active = ($i == $page) ? "active" : "";

                    echo "<li class='{$active}'><a href='users.php?page={$i}'>{$i}</a></li>";
                }

                // Next button
                if ($page < $total_pages) {
                    $next = $page + 1;

                    echo "<li><a href='users.php?page={$next}'>Next</a></li>";
                }

                echo "</ul>";
                ?>
            </div>
        </div>
    </div>
</div>
<?php include "header.php"; ?>