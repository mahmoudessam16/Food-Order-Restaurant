<?php include("partials/menu.php") ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Manage Food</h1>
        <br>
        <?php 
            if (isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if (isset($_SESSION['delete-food']))
            {
                echo $_SESSION['delete-food'];
                unset($_SESSION['delete-food']);
            }
            if (isset($_SESSION['remove']))
            {
                echo $_SESSION['remove'];
                unset($_SESSION['remove']);
            }
            if (isset($_SESSION['not-found']))
            {
                echo $_SESSION['not-found'];
                unset($_SESSION['not-found']);
            }

            if (isset($_SESSION['update']))
            {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
            }

            if (isset($_SESSION['failed-remove']))
            {
                echo $_SESSION['failed-remove'];
                unset($_SESSION['failed-remove']);
            }

            if (isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <br>
            <!-- btn to add admin -->
             <a href="<?php echo SITE_URL ?>admin/add-food.php" class="btn-primary">Add Food</a>
             <br>
             <br>
             <br>

            <table class="tbl-full">
                <tr>
                    <th>S.N.</th>
                    <th>Title</th>
                    <th>Desc</th>
                    <th>Price</th>
                    <th>Image Name</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>

                    <?php 
                        $sql="SELECT * FROM tbl_food"; // using join to prevent unnecessery queries

                        $res=mysqli_query($conn, $sql);

                        if ($res) 
                        {
                            $count=mysqli_num_rows($res);

                            if ($count==0)
                            {
                                ?>
                                    <h2>No Food Added, Please Add Food.</h2>
                                <?php
                            }
                            else if ($count>0)
                            {
                                $sn=1;
                                while($row=mysqli_fetch_assoc($res)) 
                                {
                                    $id=$row['id'];
                                    $title=$row['title'];
                                    $desc=$row['description'];
                                    $price=$row['price'];
                                    $image=$row['image_name'];
                                    $category_id=$row['category_id'];
                                    $featured=$row['featured'];
                                    $active=$row['active'];
                                    ?>
                                        <tr>
                                            <td><?php echo $sn++ ?> </td>
                                            <td><?php echo htmlspecialchars($title); ?></td>
                                            <td title="<?php echo $desc ?>"><?php echo substr(htmlspecialchars($desc), 0, 50) . "..."; ?></td>
                                            <td>$<?php echo (float) $price; ?></td>
                                            <?php 
                                                if ($image!="") 
                                                {
                                                    ?>
                                                    <td>
                                                        <img src="<?php echo SITE_URL ?>images/food/<?php echo $image ?>" alt="<?php echo $image ?>" width="100" />
                                                    </td>
                                                    <?php
                                                }
                                                else 
                                                {
                                                    ?>
                                                    <td>
                                                        <div class='error'>No Image Added</div>
                                                    </td>
                                                    <?php
                                                };
                                            ?>
                                            <td>
                                                <?php
                                                    $sql2 = "SELECT title FROM tbl_category WHERE id=$category_id";
                                                    $res2 = mysqli_query($conn, $sql2);

                                                    if ($res2) {
                                                        $cat_count = mysqli_num_rows($res2);

                                                        if ($cat_count > 0) {
                                                            $cat_row = mysqli_fetch_assoc($res2);
                                                            echo htmlspecialchars($cat_row['title']);
                                                        } else {
                                                            echo '<div class="error">Category Not Found.</div>';
                                                        }
                                                    }
                                                ?>
                                            </td>
                                            <td><?php echo $featured ?></td>
                                            <td><?php echo $active ?></td>
                                            <td>
                                                <a href="<?php echo SITE_URL ?>admin/update-food.php?id=<?php echo $id ?>" class="btn-secondary">Update Food</a>
                                                <a href="<?php echo SITE_URL ?>admin/delete-food.php?id=<?php echo $id ?>&image=<?php echo $image ?>" class="btn-danger">Delete Food</a>
                                            </td>
                                        </tr>
                                    <?php
                                }
                            }
                        }
                        else 
                        {
                            echo mysqli_error($conn);
                        }
                    ?>
                
            </table>
    </div>
</div>

<?php include("partials/footer.php") ?>