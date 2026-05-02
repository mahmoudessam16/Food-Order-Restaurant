<?php include("partials/menu.php") ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>
        <br><br>
        <?php 
            if (isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }

            if (isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }
        ?>
        <br>

              <?php 
            if (isset($_POST["submit"])) {
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $desc = mysqli_real_escape_string($conn, $_POST['desc']);
                $price = (float) $_POST['price'];
                $category_id = (int) $_POST["category"];
                $featured = $_POST["featured"] ?? "No";
                $active = $_POST["active"] ?? "No";

                $image_name = "";

                if (!empty($_FILES["image"]["name"])) {
                    $original_name = $_FILES["image"]["name"];
                    $ext = pathinfo($original_name, PATHINFO_EXTENSION);

                    $image_name = "Food_" . time() . "_" . rand(100, 999) . "." . $ext;

                    $source_path = $_FILES['image']['tmp_name'];
                    $destination_path = "../images/food/" . $image_name;

                    $upload = move_uploaded_file($source_path, $destination_path);

                    if (!$upload) {
                        $_SESSION['upload'] = '<div class="error">Failed to Upload Image</div>';
                        header('location:' . SITE_URL . "admin/add-food.php");
                        die();
                    }
                }

                $sql2 = "INSERT INTO tbl_food SET
                    title='$title',
                    description='$desc',
                    price=$price,
                    image_name='$image_name',
                    category_id=$category_id,
                    featured='$featured',
                    active='$active'
                ";

                $res2 = mysqli_query($conn, $sql2);

                if ($res2) {
                    $_SESSION['add'] = '<div class="success">Food Added Successfully.</div>';
                    header("location:".SITE_URL."admin/manage-food.php");
                    die();
                } else {
                    $_SESSION['add'] = '<div class="error">Failed to Add Food: " . mysqli_error($conn) . "</div>';
                    header("location:". SITE_URL."admin/add-food.php");
                    die();
                }
            }
        ?>


        <form action="" method="post" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Enter Food Title..." required>
                    </td>
                </tr>

                <tr>
                    <td>Desc: </td>
                    <td>
                        <textarea name="desc" placeholder="Enter Food Description..." style="width: 300px;height: 100px" required></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Price: </td>
                    <td>
                        <input type="number" name="price" placeholder="Enter Food Price...">
                    </td>
                </tr>

                <tr>
                    <td>Image: </td>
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
                                                $title=$row['title'];
                                                $id=$row['id'];
                                                ?>
                                                    <option value="<?php echo $id; ?>">
                                                        <?php echo htmlspecialchars($title); ?>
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
                        <input type="radio" name="featured" value="Yes"> Yes
                        <input type="radio" name="featured" value="No" checked> No
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes
                        <input type="radio" name="active" value="No" checked> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

    </div>
</div>

<?php include("partials/footer.php") ?>