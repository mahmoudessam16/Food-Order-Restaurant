<?php include("partials-front/menu.php") ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            <h2>Foods on Your Search 
                <a href="#" class="text-white">
                    "<?php 
                        $search=$_POST['search'];
                        echo htmlspecialchars($search);
                    ?>"
                </a>
            </h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            <?php 
                $search_keyword = mysqli_real_escape_string($conn, $_POST['search']);
                $sql="SELECT * FROM tbl_food WHERE title LIKE '%$search_keyword%' OR description LIKE '%$search_keyword%'";

                $res=mysqli_query($conn, $sql);

                if ($res)
                {
                    $count=mysqli_num_rows($res);

                    if ($count>0)
                    {
                        while ($rows=mysqli_fetch_assoc($res))
                        {
                            $food_id=$rows['id'];
                            $food_title=$rows['title'];
                            $food_description=$rows['description'];
                            $food_price=$rows['price'];
                            $food_image_name=$rows['image_name'];

                            ?>
                            <div class="food-menu-box">
                                <div class="food-menu-img">
                                    <?php 
                                        if ($food_image_name!="") 
                                        {
                                            ?>
                                            <img src="<?php echo SITE_URL ?>images/food/<?php echo $food_image_name ?>" alt="<?php echo $food_title ?>-image" class="img-responsive img-curve">
                                            <?php
                                        }
                                        else 
                                        {
                                            echo "<div class='error'>No Image Found.</div>";
                                        }
                                    ?>
                                </div>

                                <div class="food-menu-desc">
                                    <h4><?php echo htmlspecialchars($food_title) ?></h4>
                                    <p class="food-price">$<?php echo (float) $food_price ?></p>
                                    <p class="food-detail">
                                        <?php echo htmlspecialchars($food_description) ?>
                                    </p>
                                    <br>

                                    <a href="<?php echo SITE_URL ?>order.php?id=<?php echo $food_id ?>" class="btn btn-primary">Order Now</a>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    else 
                    {
                        ?>
                        <h3 class='error text-center'>No Food Found with keyword "<?php echo $search_keyword ?>"</h3>
                        <?php
                    }
                }
                else 
                {
                    echo "Query failed: " . mysqli_error($conn);
                }
            ?>


            <div class="clearfix"></div>

            

        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->
<?php include("partials-front/footer.php") ?>