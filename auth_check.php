<?php
if(!isset($_SESSION['uid'])){
    header("Location: auth.php");
    exit();
}
?>