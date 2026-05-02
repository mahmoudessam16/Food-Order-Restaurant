<?php include("partials-front/menu.php") ?>


    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Categories</h2>

            <?php 
                $sql="SELECT * FROM tbl_category WHERE active='Yes'";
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


 <?php include("partials-front/footer.php") ?>