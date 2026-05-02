<?php 
    include("../config/constants.php");

    if (isset($_GET['id']) AND isset($_GET["image_name"])) 
    {
        $id = $_GET["id"];
        $image_name=$_GET["image_name"];

        if ($image_name!="") {
            $path="../images/category/".$image_name;
            $remove=unlink($path);

            echo $path;

            if ($remove == false) {
                $_SESSION['remove'] = "<div class='error'>Failed to Remove Category Image.</div>";
                header("location:".SITE_URL."admin/manage-categories.php");
                die();
            }
        }

        $sql = "DELETE FROM tbl_category where id=$id";
        $res=mysqli_query($conn, $sql);

        if ($res) {
            $_SESSION["delete-category"] = "<div class='success'>Category Deleted Successfully.</div>";
            header("location:".SITE_URL."admin/manage-categories.php");
        }
        else 
        {
            $_SESSION["delete-category"] = "<div class='error'>Category Did Not Deleted.</div>";
            header("location:".SITE_URL."admin/manage-categories.php");
        }
    }
    else 
    {
        header("location:".SITE_URL."admin/manage-categories.php");
    }
?>