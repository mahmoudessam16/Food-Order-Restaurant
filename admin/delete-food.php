<?php 
    include("../config/constants.php");

    if (isset($_GET['id']) && isset($_GET["image"])) {
        $id = (int) $_GET['id'];
        $image_name = $_GET['image'];

        if ($image_name != "") {
            $path = "../images/food/" . $image_name;

            if (file_exists($path)) {
                $remove = unlink($path);

                if ($remove == false) {
                    $_SESSION['remove'] = "<div class='error'>Failed to Remove Food Image.</div>";
                    header("location:" . SITE_URL . "admin/manage-food.php");
                    die();
                }
            }
        }

        $sql = "DELETE FROM tbl_food WHERE id=$id";
        $res = mysqli_query($conn, $sql);

        if ($res) {
            $_SESSION["delete-food"] = "<div class='success'>Food Deleted Successfully.</div>";
        } else {
            $_SESSION["delete-food"] = "<div class='error'>Food Was Not Deleted.</div>";
        }

        header("location:" . SITE_URL . "admin/manage-food.php");
        die();
    } else {
        header("location:" . SITE_URL . "admin/manage-food.php");
        die();
    }
?>