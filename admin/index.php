<?php include("partials/menu.php") ?>

<!-- Main Content Section Starts -->
    <div class="main-content">
        <div class="wrapper">
            <strong>DASHBOARD</strong>

            <br><br>
            <?php 
                if (isset($_SESSION['login'])) {
                    echo $_SESSION['login'];
                    unset($_SESSION['login']);
                }
            ?>
            <br><br>

            <div class="all-boxes">
                <div class="col-4 text-center">
                    <?php 
                        $sql="SELECT * FROM tbl_category";
                        $res=mysqli_query($conn, $sql);

                        $count=mysqli_num_rows($res);
                    ?>

                    <h1><?php echo $count ?></h1>
                    <br>
                    Categories
                </div>

                <div class="col-4 text-center">
                    <?php 
                        $sql2="SELECT * FROM tbl_food";
                        $res2=mysqli_query($conn, $sql2);

                        $count2=mysqli_num_rows($res2);
                    ?>
                    <h1><?php echo $count2 ?></h1>
                    <br>
                    Foods
                 </div>

                <div class="col-4 text-center">
                    <?php 
                        $sql3="SELECT * FROM tbl_order";
                        $res3=mysqli_query($conn, $sql3);

                        $count3=mysqli_num_rows($res3);
                    ?>
                    <h1><?php echo $count3 ?></h1>
                    <br>
                    Total Orders
                </div>

                 <div class="col-4 text-center">
                    <?php 
                        $sql4 = "SELECT SUM(total) AS total FROM tbl_order WHERE status='Delivered'";
                        $res4 = mysqli_query($conn, $sql4);
                        $row = mysqli_fetch_assoc($res4);
                    ?>
                    <h1>$ <?php echo $row['total'] ? $row['total'] : 0; ?></h1>
                    <br>
                    Revenue Generated
                </div>
            </div>

        </div>
    </div>
<!-- Main Content Section Ends -->

<?php include("partials/footer.php") ?>
