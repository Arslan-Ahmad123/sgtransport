<?php
include '../../includes/connection.php';
session_start();
extract($_POST);
if(isset($_POST['acc_level']))
{
    echo $_SESSION['acc_level'];
}
?>