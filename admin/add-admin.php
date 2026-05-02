<?php include("partials/menu.php") ?>

<div class="main-content">
    <div class="wrapper">
        <p>
            <?php 
                if (isset($_SESSION["add"])) {
                    echo $_SESSION["add"];
                    unset($_SESSION["add"]);
                }
            ?>
        </p>

        <br>
        <br>
        <h1>Add Admin</h1>

        <br>
        <br>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name: </td>
                    <td><input type="text" name="full_name" placeholder="Enter Your Name"></td>
                </tr>

                <tr>
                    <td>Username: </td>
                    <td><input type="text" name="username" placeholder="Your Username"></td>
                </tr>

                <tr>
                    <td>Password: </td>
                    <td><input type="password" name="password" placeholder="Your Password"></td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php include("partials/footer.php") ?>

<?php 
    // Process the Value from Form and Save it in DB
    // Check whether the button is clicked or not
    if (isset($_POST['submit'])) {
        // Button Clicked
        //1. Get data from Form
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $password = md5($_POST['password']); // md5 make password encrypted

        //2. SQL Query to save data in DB
        $sql = "INSERT INTO tbl_admin SET 
            full_name='$full_name',
            username='$username',
            password='$password'
        ";

        // 3. Executing Query and save data into database
        $res = mysqli_query($conn, $sql) or die(mysqli_error());

        // 4. Check whether the (Query is Executed) data is inserted or not and display appropriate message
        if ($res) {
            // Create a session var to display message
            $_SESSION['add'] = "<div class='success'>Admin Added Successfully</div>";
            // Redirect page to the main page
            header("location:".SITE_URL.'admin/manage-admin.php');
        } else {
            // Create a session var to display message
            $_SESSION['add'] = "<div class='error'>Failed to Add admin</div>";
            // Redirect page to the main page
            header("location:".SITE_URL.'admin/add-admin.php');
        }
    } 
?>