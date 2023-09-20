<?php

include '../includes/connection.php';
include '../includes/sidebar.php';

?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />

  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">

  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

  <link href="assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />

  <link href="assets/demo/demo.css" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 <link rel="stylesheet" href="../css/jquery-ui.css">
 <script src="../js/bootstrap.min.js"></script>
  <style>
    @media only screen and (max-width: 600px) {
      .setting {
        margin-left: -22px;
      }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }

    .row {
      margin-top: 40px;
      padding: 0 10px;
    }

    .clickable {
      cursor: pointer;
    }

    .panel-heading span {
      margin-top: -20px;
      font-size: 15px;
    }

    tr th {
      width: 20%;
      overflow: hidden;
    }

    tr td {
      width: 20%;
      overflow: hidden;
    }

    .cart-item-center {
      margin: 20px 30px;
    }

    .cart-item-center1 {
      margin: 20px 30px;
    }

    #country-list {
      float: left;
      list-style: none;
      margin-top: -3px;
      padding: 0;
      width: 190px;
      position: absolute;
      z-index: 100
    }

    #country-list li {
      padding-top: 10px;
      padding-left: 10px;
      padding-right: 10px;
      bottom: 0;
      background: white;
      border-bottom: #bbb9b9 1px solid;
      width: 340px;
    }

    #country-list li:hover {
      background: #F0F0F0;
      cursor: pointer;
    }

    #search-box {
      padding: 10px;
      border: #a8d4b1 1px solid;
      border-radius: 4px;
    }
  </style>
</head>
<?php
$v_id = '';
$p_ref_num = '';
$v_name = '';
$p_inv_num = '';
$address = '';
$p_date = date('Y-m-d');
$city = '';
$remarks = '';
$new_arr =0;
$adder_id=$_SESSION['MEMBER_ID'];

if (isset($_POST['done'])) {
  $status = 0;
  $new_arr =1;
  $s_code = trim($_POST['s_code']);
  $s_inv_num = $_POST['s_inv_num'];
  $s_name = ((trim($_POST['s_name']) == '') ? '' : $_POST['s_name']);
  if (!$_POST['s_date']) {
    $s_date = date('Y-m-d');
  } else {
    $s_date = $_POST['s_date'];
  }
  $address = ((trim($_POST['address']) == '') ? '' : $_POST['address']);
    $status_cust = 0;
  $city = ((trim($_POST['city']) == '') ? '' : $_POST['city']);
  if ($s_code[0] == '1') {
    $query_cust = $db->query("SELECT * FROM customer_account WHERE acc_code ='$s_code'");
    if ($query_cust->num_rows == 0) {

      $query_cust_run = "INSERT INTO customer_account(acc_code,acc_name,acc_add,acc_city,acc_phone,acc_country,acc_contact,acc_mobile,acc_email,acc_type,acc_area,acc_category,acc_description) VALUES('$s_code','$s_name','-','-','-','-','0','$city','$s_code','0','0','0','$address')";
      if($db->query($query_cust_run))
      {
          $status_cust = 1;
      }
    }

  }

  $s_ref_num = ((trim($_POST['s_ref_num']) == '') ? '' : $_POST['s_ref_num']);
  $remarks = ((trim($_POST['remarks']) == '') ? '' : $_POST['remarks']);
  $p_status = ((trim($_POST['p_status']) == '') ? '' : $_POST['p_status']);
  if ($p_status == "Post") {
    $status = 1;
  }
  $p_net_amount = ((trim($_POST['p_net_amount']) == 0) ? 0  : $_POST['p_net_amount']);
  $p_total = ((trim($_POST['p_total']) == 0) ? 0 : $_POST['p_total']);
  $p_carriage = ((trim($_POST['p_carriage']) == 0) ? 0 : $_POST['p_carriage']);
  $p_discount = ((trim($_POST['p_discount']) == 0) ? 0 : $_POST['p_discount']);
  if ((trim($_POST['p_net_amount'])) < 0 || (trim($_POST['p_total'])) < 0  || (trim($_POST['p_carriage'])) < 0 || (trim($_POST['p_discount'])) < 0) {
    echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                        <strong>Error...!</strong> Kindly Select Any Product.
                        </div></div>';
  } else {
         if($_POST['add_cust']=='1' || $status_cust == '1' || $s_code[0] != '1')
         {
    $query = "INSERT INTO sale_invoices( cust_id, cust_name, cust_add, cust_city, remarks, s_date, s_ref_num, p_status,net_amt,total,carrier,discount,status,adder_id) VALUES('$s_code','$s_name','$address','$city','$remarks','$s_date','$s_ref_num','$p_status','$p_net_amount','$p_total','$p_carriage','$p_discount','$status','$adder_id')";
    if ($db->query($query)) {
      $query_exe = $db->query("SELECT * FROM sale_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();
      $last_sale_invoice_id = $query_exe['id'];
      $query_exe_1 = $db->query("SELECT * FROM sale_invoice_pro_list WHERE adder_id = '".$_SESSION['MEMBER_ID']."'");
      if ($query_exe_1->num_rows > 0) {
        while ($row = $query_exe_1->fetch_assoc()) {
          $pro_id = $row['pro_id'];
          $pro_qty = $row['pro_qty'];
          $pro_dis_per = $row['p_dis_per'] * 1;
          $pro_dis_Rs = $row['p_dis_Rs'] * 1;
          $pro_sale_amount = $row['pro_sale_amount'];
          $query_insert = "INSERT INTO sale_invoices_products( pro_id, pro_qty,p_dis_per,p_dis_Rs, pro_sale_amount, sale_inv_id,s_date) VALUES('$pro_id','$pro_qty','$pro_dis_per','$pro_dis_Rs','$pro_sale_amount','$last_sale_invoice_id','$s_date')";
          $db->query($query_insert);
        }
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Sale Invoice Has Been Generated Successfully.</b>
                  </div></div>';
        $query_remove_pro_list = $db->query("DELETE FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
      }
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
    }
  }
  else
  {
       echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Customer Already Exists Kindly Search In Existing Customers....!!</b>
                  </div></div>';
  }
}
}
if (isset($_POST['done1'])) {
 $status = 0;
 $new_arr =1;
  $s_code = trim($_POST['s_code']);
  $s_inv_num = $_POST['s_inv_num'];
  $s_name = ((trim($_POST['s_name']) == '') ? '' : $_POST['s_name']);
  if (!$_POST['s_date']) {
    $s_date = date('Y-m-d');
  } else {
    $s_date = $_POST['s_date'];
  }
  $address = ((trim($_POST['address']) == '') ? '' : $_POST['address']);
    $status_cust = 0;
  $city = ((trim($_POST['city']) == '') ? '' : $_POST['city']);
  if ($s_code[0] == '1') {
    $query_cust = $db->query("SELECT * FROM customer_account WHERE acc_code ='$s_code'");
    if ($query_cust->num_rows == 0) {

      $query_cust_run = "INSERT INTO customer_account(acc_code,acc_name,acc_add,acc_city,acc_phone,acc_country,acc_contact,acc_mobile,acc_email,acc_type,acc_area,acc_category,acc_description) VALUES('$s_code','$s_name','-','-','-','-','0','$city','$s_code','0','0','0','$address')";
      if($db->query($query_cust_run))
      {
          $status_cust = 1;
      }
    }
   
  }

  $s_ref_num = ((trim($_POST['s_ref_num']) == '') ? '' : $_POST['s_ref_num']);
  $remarks = ((trim($_POST['remarks']) == '') ? '' : $_POST['remarks']);
  $p_status = ((trim($_POST['p_status']) == '') ? '' : $_POST['p_status']);
  if ($p_status == "Post") {
    $status = 1;
  }
  $p_net_amount = ((trim($_POST['p_net_amount']) == 0) ? 0  : $_POST['p_net_amount']);
  $p_total = ((trim($_POST['p_total']) == 0) ? 0 : $_POST['p_total']);
  $p_carriage = ((trim($_POST['p_carriage']) == 0) ? 0 : $_POST['p_carriage']);
  $p_discount = ((trim($_POST['p_discount']) == 0) ? 0 : $_POST['p_discount']);

  if ((trim($_POST['p_net_amount'])) < 0 || (trim($_POST['p_total'])) < 0  || (trim($_POST['p_carriage'])) < 0 || (trim($_POST['p_discount'])) < 0) {
    echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                        <strong>Error...!</strong> Kindly Select Any Product.
                        </div></div>';
  } else {
      if($_POST['add_cust']=='1' || $status_cust == '1' || $s_code[0] != '1')
         {
    $query = "INSERT INTO sale_invoices( cust_id, cust_name, cust_add, cust_city, remarks, s_date, s_ref_num, p_status,net_amt,total,carrier,discount,status,adder_id) VALUES('$s_code','$s_name','$address','$city','$remarks','$s_date','$s_ref_num','$p_status','$p_net_amount','$p_total','$p_carriage','$p_discount','$status','$adder_id')";
    if ($db->query($query)) {
      $query_exe = $db->query("SELECT * FROM sale_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();
      $last_sale_invoice_id = $query_exe['id'];
      $query_exe_1 = $db->query("SELECT * FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
      if ($query_exe_1->num_rows > 0) {
        while ($row = $query_exe_1->fetch_assoc()) {
          $pro_id = $row['pro_id'];
          $pro_qty = $row['pro_qty'];
          $pro_dis_per = $row['p_dis_per'] * 1;
          $pro_dis_Rs = $row['p_dis_Rs'] * 1;
          $pro_sale_amount = $row['pro_sale_amount'];
          $query_insert = "INSERT INTO sale_invoices_products( pro_id, pro_qty,p_dis_per,p_dis_Rs, pro_sale_amount, sale_inv_id,s_date) VALUES('$pro_id','$pro_qty','$pro_dis_per','$pro_dis_Rs','$pro_sale_amount','$last_sale_invoice_id','$s_date')";
          $db->query($query_insert);
        }
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Sale Invoice Has Been Generated Successfully.</b>
                  </div></div>';
        $query_remove_pro_list = $db->query("DELETE FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
        echo "<script>
                window.location.replace('prints/sale_gatepass.php','_blank');
                </script>
        ";
      }
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
    }
         }
         else
  {
       echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Customer Already Exists Kindly Search In Existing Customers....!!</b>
                  </div></div>';
  }
  }

}
if (isset($_POST['done2'])) {
  $status = 0;
  $new_arr =1;
  $s_code = trim($_POST['s_code']);
  $s_inv_num = $_POST['s_inv_num'];
  $s_name = ((trim($_POST['s_name']) == '') ? '' : $_POST['s_name']);
  if (!$_POST['s_date']) {
    $s_date = date('Y-m-d');
  } else {
    $s_date = $_POST['s_date'];
  }
  $address = ((trim($_POST['address']) == '') ? '' : $_POST['address']);
    $status_cust = 0;
  $city = ((trim($_POST['city']) == '') ? '' : $_POST['city']);
  if ($s_code[0] == '1') {
    $query_cust = $db->query("SELECT * FROM customer_account WHERE acc_code ='$s_code'");
    if ($query_cust->num_rows == 0) {

      $query_cust_run = "INSERT INTO customer_account(acc_code,acc_name,acc_add,acc_city,acc_phone,acc_country,acc_contact,acc_mobile,acc_email,acc_type,acc_area,acc_category,acc_description) VALUES('$s_code','$s_name','-','-','-','-','0','$city','$s_code','0','0','0','$address')";
      if($db->query($query_cust_run))
      {
          $status_cust = 1;
      }
    }

  }

  $s_ref_num = ((trim($_POST['s_ref_num']) == '') ? '' : $_POST['s_ref_num']);
  $remarks = ((trim($_POST['remarks']) == '') ? '' : $_POST['remarks']);
  $p_status = ((trim($_POST['p_status']) == '') ? '' : $_POST['p_status']);
  if ($p_status == "Post") {
    $status = 1;
  }
  $p_net_amount = ((trim($_POST['p_net_amount']) == 0) ? 0  : $_POST['p_net_amount']);
  $p_total = ((trim($_POST['p_total']) == 0) ? 0 : $_POST['p_total']);
  $p_carriage = ((trim($_POST['p_carriage']) == 0) ? 0 : $_POST['p_carriage']);
  $p_discount = ((trim($_POST['p_discount']) == 0) ? 0 : $_POST['p_discount']);
 
  if ((trim($_POST['p_net_amount'])) < 0 || (trim($_POST['p_total'])) < 0  || (trim($_POST['p_carriage'])) < 0 || (trim($_POST['p_discount'])) < 0) {
    echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                        <strong>Error...!</strong> Kindly Select Any Product.
                        </div></div>';
  } else {
      if($_POST['add_cust']=='1' || $status_cust == '1' || $s_code[0] != '1')
         {
    $query = "INSERT INTO sale_invoices( cust_id, cust_name, cust_add, cust_city, remarks, s_date, s_ref_num, p_status,net_amt,total,carrier,discount,status,adder_id) VALUES('$s_code','$s_name','$address','$city','$remarks','$s_date','$s_ref_num','$p_status','$p_net_amount','$p_total','$p_carriage','$p_discount','$status','$adder_id')";
    if ($db->query($query)) {
      $query_exe = $db->query("SELECT * FROM sale_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();
      $last_sale_invoice_id = $query_exe['id'];
      $query_exe_1 = $db->query("SELECT * FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
      if ($query_exe_1->num_rows > 0) {
        while ($row = $query_exe_1->fetch_assoc()) {
          $pro_id = $row['pro_id'];
          $pro_qty = $row['pro_qty'];
          $pro_dis_per = $row['p_dis_per'] * 1;
          $pro_dis_Rs = $row['p_dis_Rs'] * 1;
          $pro_sale_amount = $row['pro_sale_amount'];
          $query_insert = "INSERT INTO sale_invoices_products( pro_id, pro_qty,p_dis_per,p_dis_Rs, pro_sale_amount, sale_inv_id,s_date) VALUES('$pro_id','$pro_qty','$pro_dis_per','$pro_dis_Rs','$pro_sale_amount','$last_sale_invoice_id','$s_date')";
          $db->query($query_insert);
        }
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Sale Invoice Has Been Generated Successfully.</b>
                  </div></div>';
        $query_remove_pro_list = $db->query("DELETE FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
         echo "<script>
                window.location.replace('prints/sale_bill.php');
                </script>
        ";
      }
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
    }
         }
          else
  {
       echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Customer Already Exists Kindly Search In Existing Customers....!!</b>
                  </div></div>';
  }
         
  }

}
?>

<body class="">
  <div class="wrapper ">
    <div class="content">



      <?php 
      if($new_arr == 0)
      {
          $db->query("DELETE FROM sale_invoice_pro_list WHERE adder_id = '".$_SESSION['MEMBER_ID']."'");
          
      }
      ?>
      <a href="manage_sale_lists.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Sale Invoices List</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Sale Invoice</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Code :</b>
                <input id="s_code" name="s_code" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                            include("../includes/connection.php");
                                                                                                            $q = "SELECT * FROM customer_account ORDER BY id DESC LIMIT 1";
                                                                                                            $exe = $db->query($q);
                                                                                                            if ($exe->num_rows > 0) {
                                                                                                              $res = $exe->fetch_assoc();
                                                                                                              echo $res['id'] + 10001;
                                                                                                            } else {
                                                                                                              echo 10001;
                                                                                                            }
                                                                                                            ?>" placeholder="Enter Code" readonly>
                <i class="fa fa-search col-lg-1 col-md-1" title="Search Account" style="color: black; font-size: 30px;" data-toggle="modal" data-target="#AddCatModal" title="Select Vendor" aria-hidden="true"></i>


                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Invoice # :</b>
                <input id="s_inv_num" name="s_inv_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Invoice Number" value="<?php
                                                                                                                                                    include("../includes/connection.php");
                                                                                                                                                    $query = "SELECT * FROM sale_invoices";
                                                                                                                                                    $exe = $db->query($query);
                                                                                                                                                    if ($exe->num_rows > 0) {
                                                                                                                                                      $res = $exe->num_rows + 1;
                                                                                                                                                      echo $res;
                                                                                                                                                    } else {
                                                                                                                                                      echo 1;
                                                                                                                                                    }
                                                                                                                                                    ?>" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Name:</b>
                <input id="s_name" name="s_name" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Name" required>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Date :</b>
                <input id="s_date" name="s_date" class="form-control col-lg-3 col-md-3" type="date" value="<?php echo date('Y-m-d'); ?>" placeholder="Purchase Invoice Number" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Address:</b>
                <input id="address" name="address" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Address" required>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Contact:</b>
                <input id="city" name="city" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Contact" required>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Referrence # :</b>
                <input id="s_ref_num" name="s_ref_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Reference Number" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Remarks:</b>
                <input id="remarks" name="remarks" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Enter Remarks">
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Status :</b>
                <select class="form-control col-lg-3 col-md-3" id="p_status" name="p_status" required readonly>
                  <option value="Post">Post</option>
                  
                </select>
              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="form-group">
                <div class="form-group col-lg-6 col-sm-12">
                   <input type="text" class="form-control" style="margin-left: 13px; width: 300px;" placeholder="Search Products Here" name="skill_input" id="skill_input" autofocus="" /> 
                </div>
                <div class="col-lg-3 col-sm-12">
                  <button type="submit" class="btn btn-primary " name="done1" style="width: 150px; margin-left: -5px;  color:white"><i class="fa fa-ticket"></i> <b>Gate Pass</b></button>
                </div>
                <div class="col-lg-3 col-sm-12">

                  <button type="submit" class="btn btn-primary " name="done2" style="width: 150px; margin-left: -5px;  color:white"><i class="fa fa-money"></i> <b>Est. Total</b></button>
                </div>
              </div>

              <hr style="background-color:black; margin-left: 14px; height: 2px">
            </div>
            <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_f_msg" style="color:red; margin:5px;"></div>
            <div class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px">
              <table class="table table-bordered table-responsive" style="color:black; border:1px solid black">
                <thead>
                  <tr>
                    <th style="border:1px solid black">
                      <center>Code</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Name</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Qty</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Price</center>
                    </th>

                    <th style="border:1px solid black">
                      <center>Amount</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Action(s)</center>
                    </th>
                  </tr>
                </thead>
                <tbody id="purchase_order_table">

                </tbody>
              </table>

            </div>
            <div class="col-md-6 col-lg-6" style="margin-left:-29px; margin-bottom: 10px">

            </div>
            <div class="col-md-6 col-lg-6" style="padding:10px; margin-left:8px; margin-bottom: 10px; border:2px solid black">
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black">Rent. :</b>
              <input id="p_carriage" name="p_carriage" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Rent" required="" onclick="Cal_Carriage();">
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black"></b>
              <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black">Total :</b>
              <input id="p_total" name="p_total" class="form-control col-lg-3 col-md-3" value="0" type="number" placeholder="Total" required="" readonly="">
              <br><br>
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black">Discount :</b>
              <input id="p_discount" name="p_discount" class="form-control col-lg-3 col-md-3" type="number" placeholder="Discount" value="0" required="" onclick="Cal_Discount();">
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black"></b>
              <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black">Net Amt. :</b>
              <input id="p_amount" name="p_net_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Net Amount" required="" readonly>
            </div>
            <button type="submit" class="btn btn-primary btn-block" name="done" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>
          </form>
        </div>
      </div>


    </div>


  </div>
  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black">Search Vendor</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Vendors ...." autofocus><br />
            <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                  <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Contact</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="records" style=" height:400px;overflow-y: scroll;">
                  <?php 
                  $data = '';
                  	$q = "SELECT * FROM customer_account ORDER BY id DESC";
	$exe = $db->query($q);
	$q1 = "SELECT * FROM vendor_account ORDER BY id DESC";
	$exe1 = $db->query($q1);
	$q2 = "SELECT * FROM misc_account ORDER BY id DESC";
	$exe2 = $db->query($q2);
	$q3 = "SELECT * FROM employee_aacount ORDER BY id DESC";
	$exe3 = $db->query($q3);
	$num = 1;
	if ($exe->num_rows > 0 || $exe1->num_rows || $exe2->num_rows) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result['acc_code'] . '</td>
						
					<td style="text-align:center; color:black">' . $result['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddCustDetails(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		while ($result1 = $exe1->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result1['acc_code'] . '</td>
					
					<td style="text-align:center; color:black">' . $result1['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result1['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddVendorDetails(' . $result1['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		while ($result3 = $exe3->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result3['cust_id'] . '</td>
					
					<td style="text-align:center; color:black">' . $result3['cust_name'] . '</td>
					<td style="text-align:center; color:black">' . $result3['cust_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddWholeDetails(' . $result3['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		if ($_SESSION['acc_level'] == '1') {
			while ($result2 = $exe2->fetch_assoc()) {
				$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result2['acc_code'] . '</td>
					<td style="text-align:center; color:black">' . $result2['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result2['acc_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddMiscDetails(' . $result2['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
				$num++;
			}
		}


	
		echo $data;
	} else {
		$data = 'No Data Found ...';
		
		echo $data;
	}
	?>
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>
  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<!-- jQuery UI library -->
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  
 

  <script type="text/javascript">

    $(document).ready(function() {
        // $(":input, a").attr("tabindex", "-1");

      //readRecords();
      //read_pro_records();
      read_sale_pro_records();

      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
      $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#pro_records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
      $("#search-box").keyup(function() {
        $.ajax({
          type: "POST",
          url: "readCountry.php",
          data: 'keyword=' + $(this).val(),
          beforeSend: function() {
            $("#search-box").css("background", "#FFFFFF");
          },
          success: function(data) {
            $("#suggesstion-box").show();
            $("#suggesstion-box").html(data);
            $("#search-box").css("background-color", "#FFFFFF");
          }
        });
      });
    });
        $(function() {
    $("#skill_input").autocomplete({
        source: "search.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_sale = ui.item.id;
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_sale: add_product_id_sale,
          adder_id : <?php echo $_SESSION['MEMBER_ID']; ?>
          
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {
             $("#skill_input").val('');
             document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
            document.getElementById('p_total').value = data[2];
            var advance = document.getElementById('p_carriage').value;
            var dis = document.getElementById('p_discount').value;
            document.getElementById('p_amount').value = data[2]*1 + advance*1 - dis*1;
            $('#purchase_order_table').html(data[1]);
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 1000);
            // $("#search-box").val(data[3]);
            // $("#suggesstion-box").hide();
            // $(":input").attr("tabindex", "-1");
          
      
            

          }
          if (data[0] == "N") {

            $('#purchase_order_table').html(data[1]);
            document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_s_msg').innerHTML = "";
            setTimeout(function() {
              $("#p_f_msg").empty();
            }, 3000);

            // $("#search-box").val(data[3]);
            // $("#suggesstion-box").hide();
             //$(":input").attr("tabindex", "-1");
          }


        }

      });
            
            
        }
    });
});
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);

    function Cal_Carriage() {
      var p_net_amount = document.getElementById('p_total').value;
      $("#p_carriage").on("input", function() {

        var val_price = $(this).val();

        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 +val_price * 1 - p_discount * 1;


      });
    }

    function Cal_Discount() {
      var p_net_amount = document.getElementById('p_amount').value;
      $("#p_discount").on("input", function() {
        var val_price = $(this).val();
        var p_carriage = document.getElementById('p_carriage').value;
        document.getElementById('p_amount').value = p_net_amount * 1 - val_price * 1;
      });
    }

    // function readRecords() {
    //   var read = "readrecord";
    //   $.ajax({
    //     url: "backend.php",
    //     type: 'post',
    //     data: {
    //       readrecord: read
    //     },
    //     success: function(data, status) {
    //       $('#records').html(data);
    //     }

    //   });
    // }

    // function read_pro_records() {
    //   var read_pro_records_sale = "read_pro_records_sale";
    //   $.ajax({
    //     url: "backend.php",
    //     type: 'post',
    //     data: {
    //       read_pro_records_sale: read_pro_records_sale
    //     },
    //     success: function(data, status) {
    //       $('#pro_records').html(data);
    //     }

    //   });
    // }
    $('#city').keydown(function() {

      //allow  backspace, tab, ctrl+A, escape, carriage return
      if (event.keyCode == 8 || event.keyCode == 9 ||
        event.keyCode == 27 || event.keyCode == 13 ||
        (event.keyCode == 65 && event.ctrlKey === true))
        return;
      if ((event.keyCode < 48 || event.keyCode > 57))
        event.preventDefault();

      var length = $(this).val().length;


      if (length > 11) {

        var str = $("#acc_contact").val();;
        $("#acc_contact").val(str.substring(0, 11));
      } else {
        if (length == 4)
          $(this).val($(this).val() + '-');
      }

    });
    function read_sale_pro_records() {
      var read_sale_pro_records = "read_sale_pro_records";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_sale_pro_records: read_sale_pro_records,
          adder_id_read : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        dataType: 'json',
        success: function(data, status) {
            var advance = document.getElementById('p_carriage').value;
            var dis = document.getElementById('p_discount').value;
          $('#purchase_order_table').html(data[0]);
          $('#p_total').val(data[1]);
          $('#p_amount').val(data[1] + advance*1 - dis*1);
        //   $(":input").attr("tabindex", "-1");
        }

      });
    }

    function AddVendorDetails(user_id) {
      var vendor_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          vendor_id: vendor_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val(data[4]);
          $('#add_cust').val('1');


        }

      });
    }

    function AddCustDetails(user_id) {
      var cust_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val(data[4]);
          $('#add_cust').val('1');


        }

      });
    }

    function AddMiscDetails(user_id) {
      var misc_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          misc_id: misc_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val('');
          $('#add_cust').val('1');


        }

      });
    }
       function AddWholeDetails(user_id) {
      var whole_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          whole_id: whole_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val('');


        }

      });
    }
    function add_product_in_list_sale(add_product_id_sale) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_sale: add_product_id_sale,
          adder_id : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {

            document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
            document.getElementById('p_total').value = data[2];
            var advance = document.getElementById('p_carriage').value;
            var dis = document.getElementById('p_discount').value;
            document.getElementById('p_amount').value = data[2]*1 + advance*1 - dis*1;
            $('#purchase_order_table').html(data[1]);
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 1000);
            $("#search-box").val(data[3]);
            $("#suggesstion-box").hide();
             //$(":input").attr("tabindex", "-1");

          }
          if (data[0] == "N") {
            $('#purchase_order_table').html(data[1]);
            document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_s_msg').innerHTML = "";
            setTimeout(function() {
              $("#p_f_msg").empty();
            }, 3000);

            $("#search-box").val(data[3]);
            $("#suggesstion-box").hide();
             //$(":input").attr("tabindex", "-1");
          }


        }

      });

    }

    function del_product_from_list_sale(list_pro_id_sale) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          list_pro_id_sale: list_pro_id_sale,
          adder_id_del : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        success: function(data, status) {

          document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Sale Invoice List</b></center>";
          document.getElementById('p_s_msg').innerHTML = "";
          document.getElementById('p_f_msg').innerHTML = "";
          setTimeout(function() {
            $("#del_p_s_msg").empty();
          }, 1000);
          read_sale_pro_records()
        }

      });

    }

    function func1(id) {

      $("#p_qty" + id).on("input", function() {

        val_price = $(this).val();

        if (val_price.trim() < 0) {
          document.getElementById('p_qty' + id).value = 1;
        } else {
          $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
              val_price_sale: val_price,
              val_id_sale: id,
              adder_id_qty : <?php echo $_SESSION['MEMBER_ID']; ?>
            },
            success: function(data, status) {

              document.getElementById('p_total').value = data;
              var car = document.getElementById('p_carriage').value;
              var dis = document.getElementById('p_discount').value;
              $('#p_amount').val(data * 1 +car * 1 - dis * 1);




            }

          });
          var val_product = document.getElementById('p_price' + id).value;


          document.getElementById('p_amount' + id).innerHTML = (val_product * val_price);


        }



      });

    }




    function func_price(id) {

      $("#p_price" + id).on("input", function() {

        val_price = $(this).val();

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            val_price_change: val_price,
            val_id_price_change: id,
            adder_id_price : <?php echo $_SESSION['MEMBER_ID']; ?>
          },
          success: function(data, status) {


            document.getElementById('p_total').value = data;
            var car = document.getElementById('p_carriage').value*1;
            var dis = document.getElementById('p_discount').value*1;
            $('#p_amount').val(data * 1 + car * 1 - dis * 1);

          }

        });
        var val_amount = document.getElementById('p_price' + id).value;
        var val_qty = document.getElementById('p_qty' + id).value;
          document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
      });
    }
    //             cal_noti();
    // function cal_noti()
    //     {
    // var cal_noti = "cal_noti";
    //     $.ajax({
    //       url: 'backend2.php',
    //       type: 'post',
    //       data: {
    //         cal_noti : cal_noti
    //       },
    //       success: function(data) {
              
    //              document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
    //               document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

    //       }
    //     });
            
    //     }
  </script>



</body>

</html>