<?php include("../config/constants.php") ?>

<html>
    <head>
        <title>Login - Food Order System</title>
        <link rel="stylesheet" href="../css/admin.css?v=<?php echo filemtime('../css/admin.css'); ?>">
    </head>
    <body>
        <div class="login">
            <h1 class="text-center">Login</h1>
            <br><br>

            <?php 
                if (isset($_SESSION['login'])) {
                    echo $_SESSION['login'];
                    unset($_SESSION['login']);
                }

                if (isset($_SESSION['no-login-message'])) {
                    echo $_SESSION['no-login-message'];
                    unset($_SESSION['no-login-message']);
                }
            ?>
            <br><br>
            <!-- Login Form Starts Here -->
            <form action="" method="POST">
                <div>
                    <label for="username">Username:</label>
                    <input type="text" name="username" id="username" placeholder="Enter Username">
                </div>
                <br>
                <div>
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" placeholder="Enter Password">
                </div>
                <br>
                <div>
                    <input type="submit" name="submit" value="Login" class="btn-primary">
                </div>
                <br>
            </form>
            <!-- Login Form Ends Here -->

            <p>Created By - <a href="https://mahmoudessam16.github.io/Main-portfolio/">Mahmoud Essam</a></p>
        </div>
    </body>  
</html>

<?php  
    if (isset($_POST['submit'])) {
        $username=mysqli_real_escape_string($conn, $_POST['username']);
        $password=mysqli_real_escape_string($conn, md5($_POST['password']));

        $sql="SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";

        $res=mysqli_query($conn, $sql);

        $count=mysqli_num_rows($res);

        if ($count==1) {
            // echo "User Found";
            $_SESSION["login"] = "<div class='success'>Login Successful.</div>";
            $_SESSION["user"] = $username;
            header("location:".SITE_URL."admin/");
        } else {
            $_SESSION["login"] = "<div class='error text-center'>Username Or Password Did Not Match.</div>";
            header("location:".SITE_URL."admin/login.php");
        }
    } 
?>