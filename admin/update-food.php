<?php include("partials/menu.php") ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br><br>


        <?php 
            if (isset($_GET['id'])) 
            {
                $id = (int) $_GET["id"];

                $sql = "SELECT * FROM tbl_food WHERE id=$id";
                $res = mysqli_query($conn, $sql);

                if ($res) {
                    $count = mysqli_num_rows($res);

                    if ($count == 1) {
                        $row = mysqli_fetch_assoc($res);

                        $title = $row['title'];
                        $price = $row['price'];
                        $description = $row['description'];
                        $current_image = $row['image_name'];
                        $category_id = $row['category_id'];
                        $featured = $row['featured'];
                        $active = $row['active'];
                    } else {
                        $_SESSION['not-found'] = "<div class='error'>Food Not Found.</div>";
                        header('location:' . SITE_URL . 'admin/manage-food.php');
                        die();
                    }
                } else {
                    echo "Query Failed: " . mysqli_error($conn);
                }
            }
            else 
            {
                header('location:'.SITE_URL.'admin/manage-food.php');
            }
        ?>

        <?php 
            if (isset($_POST['submit'])) 
            {
                $id=(int) $_POST['id'];
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $price = (float) $_POST['price'];
                $desc = mysqli_real_escape_string($conn, $_POST['desc']);
                $current_image=$_POST['current_image'];
                $category_id = (int) $_POST['category'];
                $featured=$_POST['featured'];
                $active=$_POST['active'];

                if (isset($_FILES['image']['name']))
                {
                    $image_name=$_FILES['image']['name'];
                    if ($image_name!="") 
                    {
                        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                        $image_name = "Food_" . time() . "_" . rand(100, 999) . "." . $ext;
                        $source_path = $_FILES['image']['tmp_name'];
                        $destination_path = "../images/food/" . $image_name;
                        $upload = move_uploaded_file($source_path, $destination_path);

                        if (!$upload) {
                            $_SESSION['upload'] = '<div class="error">Failed to Upload Image</div>';
                            header('location:' . SITE_URL . "admin/update-food.php");
                            die();
                        }

                        if ($current_image!="")
                        {
                            $remove_path = "../images/food/".$current_image;
                            $remove = unlink($remove_path);

                            if ($remove==false) 
                            {
                                $_SESSION['failed-remove'] = "<div class='error'>Failed to remove current Image.</div>";
                                header("location:".SITE_URL."admin/manage-food.php");
                                die();
                            }
                        }
                    }
                    else 
                    {
                        $image_name=$current_image;
                    }
                }
                else 
                {
                    $image_name=$current_image;
                }

                $sql2="UPDATE tbl_food SET 
                    title='$title',
                    price='$price',
                    description='$desc',
                    image_name='$image_name',
                    category_id='$category_id',
                    featured='$featured',
                    active='$active'
                    WHERE id=$id
                ";

                $res2=mysqli_query($conn, $sql2);

                if ($res2) 
                {
                    $_SESSION['update']="<div class='success'>Food Updated Successfully.</div>";
                    header("location:".SITE_URL."admin/manage-food.php");
                }   
                else 
                {
                    $_SESSION['update']="<div class='error'>Failed To Update Food.</div>";
                    header("location:".SITE_URL."admin/manage-food.php");
                }
        }
?>

        <form action="" method="post" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Enter Food Title..." value="<?php echo htmlspecialchars($title) ?>" required>
                    </td>
                </tr>

                <tr>
                    <td>Desc: </td>
                    <td>
                        <textarea name="desc" placeholder="Enter Food Description..." style="width: 300px;height: 100px" required><?php echo htmlspecialchars($description); ?></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Price: </td>
                    <td>
                        <input type="number" name="price" placeholder="Enter Food Price..." value="<?php echo $price ?>">
                    </td>
                </tr>

                <tr>
                    <td>Current Image: </td>
                    <td>
                        <?php 
                            if ($current_image!="") 
                            {
                                ?>
                                <img src="../images/food/<?php echo $current_image ?>" alt="<?php echo $title ?>-image" width="100">
                                <?php
                            }
                            else 
                            {
                                ?>
                                <div class="error">No Image Added.</div>
                                <?php
                            }
                        ?>
                    </td>
                </tr>

                <!-- Did not finished -->
                <tr>
                    <td>New Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Category: </td>
                    <td>
                            <?php 
                                $sql="SELECT id, title FROM tbl_category";
                                $res=mysqli_query($conn, $sql);

                                if ($res) 
                                {
                                    $count=mysqli_num_rows($res);

                                    if ($count>0) 
                                    {
                                        ?>
                                        <select name="category">
                                        <?php
                                            while ($row=mysqli_fetch_assoc($res)) 
                                            {
                                                $cat_title = $row['title'];
                                                $cat_id = $row['id'];
                                                ?>
                                                    <option value="<?php echo $cat_id; ?>" <?php if ($category_id==$cat_id) echo 'selected'; ?> >
                                                        <?php echo htmlspecialchars($cat_title); ?>
                                                    </option>
                                                <?php
                                            }
                                        ?>
                                        </select>
                                        <?php
                                    }
                                    else 
                                    {
                                        ?>
                                        <p>No Category Found. <a href="<?php echo SITE_URL ?>admin/manage-categories.php">Create Category First</a></p>
                                        <?php 
                                    }
                                }
                                else 
                                {
                                    echo "Query Failed: ".mysqli_error($conn);
                                }
                            ?>
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input <?php if ($featured=="Yes") echo "checked"; ?> type="radio" name="featured" value="Yes"> Yes
                        <input <?php if ($featured=="No") echo "checked"; ?> type="radio" name="featured" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input <?php if ($active=="Yes") echo "checked"; ?> type="radio" name="active" value="Yes"> Yes
                        <input <?php if ($active=="No") echo "checked"; ?> type="radio" name="active" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

    </div>
</div>

<?php include("partials/footer.php") ?>

