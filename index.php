
<?php include("partials-front/menu.php") ?>
    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <form action="<?php echo SITE_URL ?>food-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>
            
        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->

    <?php 
        if (isset($_SESSION['order'])) 
        {
            echo $_SESSION['order'];
            unset($_SESSION['order']);
        }
    ?>

    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Categories</h2>

            <?php 
                $sql="SELECT * FROM tbl_category WHERE featured='Yes' AND active='Yes' LIMIT 3";
                $res=mysqli_query($conn, $sql);

                if ($res) 
                {
                    $count=mysqli_num_rows($res);
                    if ($count==0) 
                    {
                        ?>
                        <h3 class="error text-center">Category Not Added.</h3>
                        <?php
                    }
                    else 
                    {
                        while($rows=mysqli_fetch_assoc($res))
                        {
                            $cat_id=$rows["id"];
                            $cat_title=$rows["title"];
                            $cat_image=$rows["image_name"];
                            ?>
                            <a href="<?php echo SITE_URL ?>category-foods.php?id=<?php echo $cat_id ?>">
                                <div class="box-3 float-container">
                                    <?php 
                                        if ($cat_image=="") 
                                        {
                                            echo "<div class='error'>Image Not Available</div>";
                                        }
                                        else 
                                        {
                                            ?>
                                            <img src="<?php echo SITE_URL ?>images/category/<?php echo $cat_image ?>" alt="<?php echo $cat_title ?>-image" class="img-responsive img-curve">
                                            <?php
                                        }
                                    ?>

                                    <h3 class="float-text text-white"><?php echo htmlspecialchars($cat_title) ?></h3>
                                </div>
                            </a>
                            <?php
                        }
                    }
                }
            ?>
            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->

    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            
            <?php 
                $sql_food_query="SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 2";
                $res_food=mysqli_query($conn, $sql_food_query);

                $count_food=mysqli_num_rows($res_food);


                if ($count_food>0)
                {
                    while($rows_food=mysqli_fetch_assoc($res_food))
                    {
                        $food_id=$rows_food['id'];
                        $food_title=$rows_food['title'];
                        $food_description=$rows_food['description'];
                        $food_price=$rows_food['price'];
                        $food_image_name=$rows_food['image_name'];

                        ?>
                         <div class="food-menu-box">
                            <div class="food-menu-img">
                                <?php 
                                    if ($food_image_name=="") 
                                    {
                                        echo "<div class='error'>No Image Added.</div>";
                                    }
                                    else 
                                    {
                                        ?>
                                        <img src="<?php echo SITE_URL ?>images/food/<?php echo $food_image_name ?>" alt="<?php echo $food_title ?>-image" class="img-responsive img-curve" height="110px">
                                        <?php
                                    }
                                ?>
                            </div>

                            <div class="food-menu-desc">
                                <h4><?php echo $food_title ?></h4>
                                <p class="food-price">$<?php echo $food_price ?></p>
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
                    echo "<div class='error'>Food Not Added.</div>";
                }
            ?>
            <div class="clearfix"></div>
        </div>

        <p class="text-center">
            <a href="<?php echo SITE_URL ?>foods.php">See All Foods</a>
        </p>
    </section>
    <!-- fOOD Menu Section Ends Here -->

<?php include("partials-front/footer.php") ?>