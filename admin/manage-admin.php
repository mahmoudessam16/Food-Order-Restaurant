<?php include("partials/menu.php") ?>

<!-- Main Content Section Starts -->
    <div class="main-content">
        <div class="wrapper">
            <p>
                <?php 
                    if (isset($_SESSION['add'])) {
                        echo $_SESSION['add']; // Display session message
                        unset($_SESSION['add']); // Removing Session Message
                    }
                    if (isset($_SESSION['delete'])) {
                        echo $_SESSION["delete"];
                        unset($_SESSION['delete']);
                    }
                    if (isset($_SESSION['update'])) {
                        echo $_SESSION["update"];
                        unset($_SESSION['update']);
                    }
                    if (isset($_SESSION['user-not-found'])) {
                        echo $_SESSION["user-not-found"];
                        unset($_SESSION['user-not-found']);
                    }
                    if (isset($_SESSION['pwd-not-match'])) {
                        echo $_SESSION["pwd-not-match"];
                        unset($_SESSION['pwd-not-match']);
                    }
                    if (isset($_SESSION['change-pwd'])) {
                        echo $_SESSION["change-pwd"];
                        unset($_SESSION['change-pwd']);
                    }
                ?>
            </p>
            <br>
            <h1>Manage Admin</h1>
            <br>

            <!-- btn to add admin -->
             <a href="add-admin.php" class="btn-primary">Add Admin</a>
             <br>
             <br>
             <br>

            <table class="tbl-full">
                <tr>
                    <th>S.N.</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>

                <?php 
                    // Query to get all admins from DB
                    $sql = "SELECT * FROM tbl_admin";

                    $res = mysqli_query($conn, $sql) or die(mysqli_error());
                    
                    // check whether query is executed
                    if ($res) {
                        // count rows to check whether we have data in database or not
                        $count = mysqli_num_rows($res); // function to get all the count in db

                        $sn = 1;

                        if ($count > 0) {
                            while($rows=mysqli_fetch_assoc($res)) {
                                $id=$rows['id'];
                                $fullName=$rows['full_name'];
                                $username=$rows['username'];

                                ?>
                                <tr>
                                    <td><?php echo $sn ?></td>
                                    <td><?php echo $fullName ?></td>
                                    <td><?php echo $username ?></td>
                                    <td>
                                        <a href="<?php echo SITE_URL ?>admin/update-password.php?id=<?php echo $id ?>" class="btn-primary">Change Password</a>
                                        <a class="btn-secondary" href="<?php echo SITE_URL ?>admin/update-admin.php?id=<?php echo $id ?>">Update Admin</a>
                                        <a href="<?php echo SITE_URL ?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-danger">Delete Admin</a>
                                    </td>
                                </tr>
                                <?php 
                                $sn++;
                            }
                        }
                    }
                ?>
            </table>
        </div>
    </div>
<!-- Main Content Section Ends -->

<?php include("partials/footer.php") ?>
