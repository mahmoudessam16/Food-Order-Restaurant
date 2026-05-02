<?php
    // include constants.phph file 
    include("../config/constants.php");
    // 1. get the ID Admin to be deleted
    $id = $_GET["id"];

    // 2. create SQL Query to Delete Admin
    $sql = "DELETE FROM tbl_admin WHERE id = $id";

    // exdcute the query 
    $res = mysqli_query($conn, $sql);

    // Check whether the query executed successfully
    if ($res) {
        // Query Executed
        $_SESSION["delete"] = "<div class='success'>Admin Deleted successfully</div>";
        // 3. Redirect to Manage Admin page with message (success)
        header("location:".SITE_URL.'admin/manage-admin.php');
    } else {
        // failed to delete the row from db
        $_SESSION["delete"] = "<div class='error'>Failed to delete admin, Try Again Later.</div>";
        header("location:".SITE_URL.'admin/manage-admin.php');
    }
?>