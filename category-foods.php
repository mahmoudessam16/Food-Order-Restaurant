<?php include("partials-front/menu.php") ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">

            <?php 
                if (isset($_GET['id'])) 
                {
                    $cat_id = (int) $_GET['id'];

                    if ($cat_id <= 0) {
                        header("location:".SITE_URL."categories.php");
                        die();
                    }

                    $sql="SELECT title FROM tbl_category WHERE id=$cat_id";
                    $res=mysqli_query($conn, $sql);

                    if ($res)
                    {
                        $count=mysqli_num_rows($res);

                        if ($count==1)
                        {   
                            $row = mysqli_fetch_assoc($res);
                            $category_title = $row['title'];
                        }
                        else 
                        {
                            header("location:".SITE_URL."categories.php");
                             die();
                        }
                    }
                    else 
                    {
                        echo "Query failed: " . mysqli_error($conn);
                    }
                }
                else
                {
                    header("location:".SITE_URL."categories.php");
                }
            ?>
            
            <h2>Foods on <a href="#" class="text-white">"<?php echo htmlspecialchars($category_title) ?>"</a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            <?php 
                $sql_cat_food="SELECT * FROM tbl_food WHERE category_id=$cat_id AND active='Yes'";
                $res_cat_food=mysqli_query($conn, $sql_cat_food);

                $count=mysqli_num_rows($res_cat_food);

                if ($count==0) 
                {
                    echo "<h2 class='error text-center'>This Category's Food Not Available right now.</h2>";
                }
                else 
                {
                    while ($food_rows=mysqli_fetch_assoc($res_cat_food))
                    {
                        $food_id=$food_rows['id'];
                        $food_image=$food_rows['image_name'];
                        $food_price=$food_rows['price'];
                        $food_description=$food_rows['description'];
                        $food_title=$food_rows['title'];

                        ?>

                        <div class="food-menu-box">
                            <div class="food-menu-img">
                                <img src="<?php echo SITE_URL ?>images/food/<?php echo $food_image ?>" alt="<?php echo $food_image ?>-image" class="img-responsive img-curve" height="110px">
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
            ?>

    

            <div class="clearfix"></div>
        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->

<?php include("partials-front/footer.php") ?>