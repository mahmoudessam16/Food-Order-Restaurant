<?php include("partials/menu.php") ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Manage Orders</h1>
        <br>
            <?php 
                if (isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }
            ?>
            <!-- btn to add admin -->
             <br><br>
             <a href="#" class="btn-primary">Add Order</a>
             <br>
             <br>
             <br>

            <table class="tbl-full">
                <tr>
                    <th>S.N.</th>
                    <th>Food</th>
                    <th>Price</th>
                    <th>Qty.</th>
                    <th>Total</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Customer Name</th>
                    <th>Customer Contact</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>

                <?php 
                    $sql="SELECT * FROM tbl_order ORDER BY id DESC";
                    $res=mysqli_query($conn, $sql);

                    $sn=1;

                    if ($res) 
                    {
                        $count=mysqli_num_rows($res);
                        if ($count>0)
                        {
                            while($rows=mysqli_fetch_assoc($res))
                            {
                                $order_id=$rows['id'];
                                $status=$rows['status'];
                                ?>
                                <tr>
                                    <td><?php echo $sn++ ?>.</td>
                                    <td><?php echo $rows['food'] ?></td>
                                    <td><?php echo $rows['price'] ?></td>
                                    <td><?php echo $rows['qty'] ?></td>
                                    <td><?php echo $rows['total'] ?></td>
                                    <td><?php echo $rows['order_date'] ?></td>
                                    <td>
                                        <?php 
                                            if ($rows['status']=="Ordered") 
                                            {
                                               echo "<div>$status</div>";
                                            }
                                            else if ($rows['status']=="On Delivery") 
                                            {
                                                echo "<div style='color: orange'>$status</div>";
                                            }
                                            else if ($rows['status']=="Delivered") 
                                            {
                                                echo "<div style='color: green'>$status</div>";
                                            }
                                            else if ($rows['status']=="Cancelled") 
                                            {
                                                echo "<div style='color: red'>$status</div>";
                                            }
                                        ?>
                                    </td>
                                    <td><?php echo $rows['customer_name'] ?></td>
                                    <td><?php echo $rows['customer_contact'] ?></td>
                                    <td><?php echo $rows['customer_email'] ?></td>
                                    <td><?php echo $rows['customer_address'] ?></td>
                                    <td>
                                        <a class="btn-secondary" href="<?php echo SITE_URL ?>admin/update-order.php?id=<?php echo $order_id ?>">Update Order</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        else 
                        {
                            echo "<tr><td colspan='12' class='error'>Orders Not Avaiable!</td></tr>";
                        }
                    }
                    else 
                    {
                        echo "Query Faild: ".mysqli_error($conn);
                    }
                ?>
            </table>
    </div>
</div>

<?php include("partials/footer.php") ?>