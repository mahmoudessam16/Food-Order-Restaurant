    <?php 
        require_once("config/constants.php");
        if (isset($_POST['submit']))
        {
            $food=$_POST['food'];
            $price=$_POST['price'];
            $quantity=$_POST['qty'];
            $total=$quantity * $price;
            $order_date=date("Y-m-d H:i:sa");
            $status='Ordered';
            $customer_name=$_POST['full-name'];
            $customer_contact=$_POST['contact'];
            $customer_email=$_POST['email'];
            $customer_address=$_POST['address'];

            $sql_order_query="INSERT INTO tbl_order SET
                food='$food',
                price=$price,
                qty=$quantity,
                total=$total,
                order_date='$order_date',
                status='$status',
                customer_name='$customer_name',
                customer_contact='$customer_contact',
                customer_email='$customer_email',
                customer_address='$customer_address'
            ";

            $order_res=mysqli_query($conn, $sql_order_query);

            if ($order_res)
            {
                $_SESSION['order'] = "<div class='success text-center'>Food Ordered Successfully.</div>";
                header("location:".SITE_URL);
            }
            else 
            {
                $_SESSION['order'] = "<div class='error text-center'>Failed to Order Food.</div>";
                header("location:".SITE_URL);
            }
        }
    ?>

<?php include("partials-front/menu.php") ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search">
        <div class="container">
            
            <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

            <form action="" class="order" method='post'>
                <fieldset>
                    <legend>Selected Food</legend>

                    <?php 
                    if (isset($_GET['id']))
                    {
                        $food_id=(int) $_GET['id'];

                        if ($food_id <= 0) {
                            header("location:".SITE_URL."index.php");
                            die();
                        }

                        $sql="SELECT * FROM tbl_food WHERE id=$food_id";
                        $res=mysqli_query($conn, $sql);

                        if ($res)
                        {
                            $count=mysqli_num_rows($res);

                            if ($count==1)
                            {
                                $row = mysqli_fetch_assoc($res);
                                $food_title = $row['title'];
                                $food_price=$row['price'];
                                $food_image=$row['image_name'];
                                ?>
                                    <div class="food-menu-img">
                                        <?php 
                                            if ($food_image!="")
                                            {
                                                ?>
                                                <img src="<?php echo SITE_URL ?>images/food/<?php echo $food_image ?>" alt="<?php echo $food_image ?>-image" class="img-responsive img-curve">
                                                <?php
                                            }
                                            else 
                                            {
                                                echo "<div class='error'>No Image Added</div>";
                                            }
                                        ?>
                                    </div>
        
                                    <div class="food-menu-desc">
                                        <h3><?php echo htmlspecialchars($food_title) ?></h3>
                                        <input type="hidden" name="food" value="<?php echo $food_title ?>">
                                        
                                        <p class="food-price">$<?php echo $food_price ?></p>
                                        <input type="hidden" name="price" value="<?php echo $food_price ?>">

                                        <div class="order-label">Quantity</div>
                                        <input type="number" name="qty" class="input-responsive" min='1' value="1" required>
                                        
                                    </div>
                                <?php
                            }
                            else 
                            {
                                header("location:".SITE_URL."foods.php");
                                die();
                            }
                        }
                        else 
                        {
                            echo "Query failed: ".mysqli_error($conn);
                        }
                    }
                    else 
                    {
                        header("location:".SITE_URL);
                    }
                    ?>
                </fieldset>
                
                <fieldset>
                    <legend>Delivery Details</legend>
                    <div class="order-label">Full Name</div>
                    <input type="text" name="full-name" placeholder="E.g. Vijay Thapa" class="input-responsive" required>

                    <div class="order-label">Phone Number</div>
                    <input type="tel" name="contact" placeholder="E.g. 9843xxxxxx" class="input-responsive" required>

                    <div class="order-label">Email</div>
                    <input type="email" name="email" placeholder="E.g. hi@vijaythapa.com" class="input-responsive" required>

                    <div class="order-label">Address</div>
                    <textarea name="address" rows="10" placeholder="E.g. Street, City, Country" class="input-responsive" required></textarea>

                    <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
                </fieldset>

            </form>
        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->

 <?php include("partials-front/footer.php") ?>