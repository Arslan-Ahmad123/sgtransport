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

#country-list{float:left;list-style:none;margin-top:-3px;padding:0;width:190px;position: absolute; z-index: 100}
#country-list li{padding-top: 10px; padding-left: 10px;padding-right: 10px;bottom: 0;background: white; border-bottom: #bbb9b9 1px solid; width: 340px;}
#country-list li:hover{background:#F0F0F0;cursor: pointer;}
#search-box{padding: 10px;border: #a8d4b1 1px solid;border-radius:4px;}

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
if (isset($_POST['done'])) {
  $status = 0;
  $s_code = $_POST['s_code'];
  $s_inv_num = $_POST['s_inv_num'];
  $s_name = ((trim($_POST['s_name']) == '') ? '' : $_POST['s_name']);
  if (!$_POST['s_date']) {
    $s_date = date('Y-m-d');
  } else {
    $s_date = $_POST['s_date'];
  }
  $address = ((trim($_POST['address']) == '') ? '' : $_POST['address']);

  $city = ((trim($_POST['city']) == '') ? '' : $_POST['city']);
    
  
  $s_ref_num = ((trim($_POST['s_ref_num']) == '') ? '' : $_POST['s_ref_num']);
  $p_adv_amount = ((trim($_POST['p_adv_amount']) == '') ? '' : $_POST['p_adv_amount']);
  $sale_status = ((trim($_POST['sale_status']) == '') ? '' : $_POST['sale_status']);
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
    $query = "UPDATE sale_invoices SET cust_id='$s_code', cust_name='$s_name', cust_add='$address', cust_city='$city', remarks='$remarks', s_date='$s_date', s_ref_num='$s_ref_num', p_status='$p_status',net_amt='$p_net_amount',total='$p_total',carrier='$p_carriage',discount='$p_discount',status='$status', inv_status='$sale_status', advance_tot = '$p_adv_amount' WHERE id ='".$_GET['post_id']."'";
    if ($db->query($query)) {
              
      $last_sale_invoice_id = $_GET['post_id'];
      $db->query("DELETE FROM sale_invoices_products WHERE sale_inv_id ='$last_sale_invoice_id'");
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
                      <strong>Success...!</strong> <b>Data Has Been Updated Successfully.</b>
                  </div></div>';
        $query_remove_pro_list = $db->query("DELETE FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
      }
    } else {
         echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';    }
  }
}
?>

<body class="">
  <div class="wrapper ">
    <div class="content">




      <a href="manage_sale_lists.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Sale Invoices List</b></button>
      </a>
      <?php 
              if(isset($_GET['post_id']))
              {
                $data = $db->query("SELECT * FROM sale_invoices WHERE status='1' AND id ='".$_GET['post_id']."'")->fetch_assoc();

      ?>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Sale Invoice</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">




            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Code :</b>
                <input id="s_code" name="s_code" class="form-control col-lg-3 col-md-3" type="text" 
                value="<?php echo $data['cust_id']; ?>" placeholder="Enter Code" readonly>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>


                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Invoice # :</b>
                <input id="s_inv_num" name="s_inv_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Invoice Number" value="<?php echo $data['id']; ?>" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Name:</b>
                <input id="s_name" name="s_name" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $data['cust_name']; ?>" placeholder="Enter Name" required readonly>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Date :</b>
                <input id="s_date" name="s_date" class="form-control col-lg-3 col-md-3" type="date" value="<?php echo $data['s_date']; ?>" placeholder="Purchase Invoice Number" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Address:</b>
                <input id="address" name="address" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Address" value="<?php echo $data['cust_add']; ?>" required readonly>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                 <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Invoice Status :</b>
                <select class="form-control col-lg-3 col-md-3" onchange="check_invoice_status()" id="sale_status" name="sale_status" required>
                  <?php
                  if($data['inv_status']==0){
                    ?>
                  <option value="0">Cash Sale</option>
                  <option value="1">Credit Sale</option>
                <?php }
                else{
                  ?>
                  <option value="1">Credit Sale</option>
                    <option value="0">Cash Sale</option>
                  <?php
                }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Contact:</b>
                <input id="city" name="city" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $data['cust_city']; ?>" placeholder="Enter Contact" required readonly>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Referrence # :</b>
                <input id="s_ref_num" name="s_ref_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Reference Number" value="<?php echo $data['s_ref_num']; ?>" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Remarks:</b>
                <input id="remarks" name="remarks" class="form-control col-lg-3 col-md-3" type="text"  placeholder="Enter Remarks" value="<?php echo $data['remarks']; ?>">
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Status :</b>
                <select class="form-control col-lg-3 col-md-3" id="p_status" name="p_status">
                  <option value="Post">Post</option>
                   
                  
                </select>
              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="form-group">
                <div class="frmSearch col-lg-5 col-sm-12">
                  <input type="text" class="" id="search-box" style="width:340px; margin-top: 5px;" placeholder="Search Product Here...">
                  <div id="suggesstion-box" style="margin-top: 10px;"></div>
                </div>
                 
                 <!--  <div class="input-group-append">
                    <span class="input-group-text" style="background-color: white; margin-top:5px;" data-toggle="modal" data-target="#Add_Product" title="Add Product" style="margin-top: 5px;" id="basic-addon2"><i class="fa fa-search" style="color:black"></i></span>
                  </div> -->
                
                <!-- <i class="btn btn-primary" style=" width:150px; margin-left:10px" title="Add Product" data-toggle="modal" data-target="#Add_Product" aria-hidden="true"><b>Add Product</b></i>  -->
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
            <?php 
                    $db->query("DELETE FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
                    $query1 = "SELECT * FROM sale_invoices_products WHERE sale_inv_id = '".$_GET['post_id']."'";
                    $exe1 = $db->query($query1);
                    if ($exe1->num_rows > 0) {
                      $adder_id = $_SESSION['MEMBER_ID'];
                      while ($result = $exe1->fetch_assoc()) {
                        $pro_id = $result['pro_id'];
                        $pro_qty = $result['pro_qty'];
                        $p_dis_per = $result['p_dis_per'];
                        $p_dis_Rs = $result['p_dis_Rs'];
                        $pro_sale_amount = $result['pro_sale_amount'];
                        $query =$db->query( "INSERT INTO sale_invoice_pro_list(pro_id,pro_qty,p_dis_per,p_dis_Rs,pro_sale_amount,adder_id) VALUES('$pro_id','$pro_qty','$p_dis_per','$p_dis_Rs','$pro_sale_amount','$adder_id')");
                    }
                         $select = $db->query("SELECT * FROM sale_invoice_pro_list WHERE adder_id='".$_SESSION['MEMBER_ID']."'");
                         while($res = $select->fetch_assoc())
                         {
                         $query_fetch_pro = "SELECT * FROM products WHERE id = '".$res['pro_id']."'";
                         $exe2 = $db->query($query_fetch_pro);
                         $result2 = $exe2->fetch_assoc();
                     ?>
                       
                          <tr id="my_id<?php echo $result2['id']; ?>">
                           <td style="text-align:center; border:1px solid black"><?php echo $result2['pro_code'] ?></td>
                          <td style="text-align:center; border:1px solid black"><?php echo $result2['pro_name']; ?></td>
                          <td style="text-align:center; border:1px solid black"><input type="number" id="p_qty<?php echo $res['id']; ?>" value="<?php echo $res['pro_qty']; ?>" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(<?php echo  $res['id']; ?>)" /></td>
                          <td style="text-align:center; border:1px solid black"><input type="text" id="p_price<?php echo $res['id']; ?>" value="<?php echo $res['pro_sale_amount']; ?>" onfocus="func_price(<?php echo $res['id']; ?>)" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
                          <td style="text-align:center; border:1px solid black" id="p_amount<?php echo $res['id']; ?>"><?php echo  ($res['pro_sale_amount'] * $res['pro_qty']);  ?></td>
                          <td style="text-align:center; border:1px solid black">
                            <a style="text-decoration:none" onclick="del_product_from_list_sale(<?php echo $result2['id']; ?>)"><i class="fa fa-trash"></i></a>
                          </td>
                          </tr>
                          <?php
      }
    }
      ?>


                </tbody>
              </table>

            </div>
            <div class="col-md-6 col-lg-6" style="margin-left:-29px; margin-bottom: 10px">

            </div>
            <div class="col-md-6 col-lg-6" style="padding:10px; margin-left:8px; margin-bottom: 10px; border:2px solid black">
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black">Rent. :</b>
              <input id="p_carriage" name="p_carriage" class="form-control col-lg-3 col-md-3" value="<?php echo $data['carrier'];?>" type="number" placeholder="Rent" required="" onclick="Cal_Carriage();">
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black"></b>
              <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black">Total :</b>
              <input id="p_total" name="p_total" class="form-control col-lg-3 col-md-3" value="" type="number" placeholder="Total" required="" readonly="">
              <br><br>
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black">Discount :</b>
              <input id="p_discount" name="p_discount" value="<?php echo $data['discount']; ?>" class="form-control col-lg-3 col-md-3" type="number" placeholder="Discount" required="" onclick="Cal_Discount();">
              <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black"></b>
              <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black">Net Amt. :</b>
              <input id="p_amount" name="p_net_amount" class="form-control col-lg-3 col-md-3" type="number" placeholder="Net Amount" required="" readonly><br><br>
              <span id="check_inv_status">
                <?php 
                 if($data['inv_status']==0){
                ?>
              <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b>
              <input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance" readonly>
              <?php
                  }else{
                    ?>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b>
              <input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" onclick="Cal_Advance();"  onchange="Cal_Advance();" onfocus="Cal_Advance();" type="number" value="<?php echo $data['advance_tot']; ?>" placeholder="Advance" required>
              <?php
                  }
              ?>
            </span>
            </div>


            <button type="submit" class="btn btn-primary btn-block" name="done" style=" margin-left: -5px;  color:white"><i class="fa fa-edit"></i> <b>Update</b></button>
          </form>
        </div>
      </div>
      <?php
    }
    ?>


    </div>


  </div>

  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


  <script type="text/javascript">
    $(document).ready(function() {
      readRecords();
      //read_pro_records();
    
      read_sale_pro_records1();
       $(":input").attr("tabindex", "-1");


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
        $("#search-box").keyup(function(){
    $.ajax({
    type: "POST",
    url: "readCountry.php",
    data:'keyword='+$(this).val(),
    beforeSend: function(){
      $("#search-box").css("background","#FFFFFF");
    },
    success: function(data){
      $("#suggesstion-box").show();
      $("#suggesstion-box").html(data);
      $("#search-box").css("background-color","#FFFFFF");
    }
    });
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
        var adv = $("#p_adv_amount").val()*1;
        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 +val_price * 1 - p_discount*1 - adv*1;



      });
    }

    function Cal_Discount() {
      var p_net_amount = document.getElementById('p_total').value;
      $("#p_discount").on("input", function() {
        var val_price = $(this).val();

        var adv = $("#p_adv_amount").val()*1;
        var p_carriage = document.getElementById('p_carriage').value;
        document.getElementById('p_amount').value = p_net_amount * 1 - val_price * 1 + p_carriage * 1 - adv;
      });
    }
    function Cal_Advance() {
      var p_net_amount = document.getElementById('p_total').value;

      $("#p_adv_amount").on("input", function() {
        var val_price = $(this).val();
        var p_carriage = document.getElementById('p_carriage').value;
        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 - val_price * 1 + p_carriage*1 - p_discount*1;
      });
    }
    function readRecords() {
      var read = "readrecord";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          readrecord: read
        },
        success: function(data, status) {
          $('#records').html(data);
        }

      });
    }

    function read_pro_records() {
      var read_pro_records_sale = "read_pro_records_sale";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_pro_records_sale: read_pro_records_sale
        },
        success: function(data, status) {
          $('#pro_records').html(data);
        }

      });
    }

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
          $('#purchase_order_table').html(data[0]);
          var p_carriage = document.getElementById('p_carriage').value;
          var p_discount = document.getElementById('p_discount').value;
          var p_adv_amount = document.getElementById('p_adv_amount').value;
          $('#p_total').val(data[1]);
          $('#p_amount').val(data[1]*1 +p_carriage*1 - p_discount*1-p_adv_amount*1);
           $(":input").attr("tabindex", "-1");
        }

      });
    }
    function read_sale_pro_records1() {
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
          //$('#purchase_order_table').html(data[0]);
          var p_carriage = document.getElementById('p_carriage').value;
          var p_discount = document.getElementById('p_discount').value;
          var p_adv_amount = document.getElementById('p_adv_amount').value;
          $('#p_total').val(data[1]);
          $('#p_amount').val(data[1]*1 +p_carriage*1 - p_discount*1-p_adv_amount*1);
           $(":input").attr("tabindex", "-1");
        }

      });
    }





   

    function add_product_in_list_sale(add_product_id_sale) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_sale_e: add_product_id_sale,
          adder_id_e : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {

            document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
            var p_carriage = document.getElementById('p_carriage').value;
          var p_discount = document.getElementById('p_discount').value;
          var p_adv = document.getElementById('p_adv_amount').value;
            document.getElementById('p_total').value = data[2];
            document.getElementById('p_amount').value = data[2]*1 + p_carriage*1 - p_discount*1-p_adv*1;
            $('#purchase_order_table').html(data[1]);
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 3000);
            $("#search-box").val(data[3]);
          $("#suggesstion-box").hide();
           $(":input").attr("tabindex", "-1");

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
           $(":input").attr("tabindex", "-1");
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

          document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Purchase Invoice List</b></center>";
          document.getElementById('p_s_msg').innerHTML = "";
          document.getElementById('p_f_msg').innerHTML = "";
          setTimeout(function() {
            $("#del_p_s_msg").empty();
          }, 3000);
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
              var p_adv_amount = document.getElementById('p_adv_amount').value;
              $('#p_amount').val(data*1 + car*1 - dis*1-p_adv_amount*1);

              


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
            var car = document.getElementById('p_carriage').value;
            var dis = document.getElementById('p_discount').value;
            var p_adv_amount = document.getElementById('p_adv_amount').value;
            $('#p_amount').val(data*1 + car*1 - dis*1-p_adv_amount*1);

          }

        });
        var val_amount = document.getElementById('p_price' + id).value;
        var val_qty = document.getElementById('p_qty' + id).value;
        if (val_price <= 0) {
          document.getElementById('p_dis_Rs' + id).value = '';

          var val_qty = document.getElementById('p_qty' + id).value;
          document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
        } else {
          


          document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
        }

      });
    }
    function check_invoice_status(){
      var val = $("#sale_status").val();
      if(val==1){
         $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input onclick="Cal_Advance();"  onchange="Cal_Advance();" id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance">');
      }
      else{
        var val = $("#p_adv_amount").val()*1;
        var val1 = document.getElementById('p_amount').value*1;
        document.getElementById('p_amount').value = val+val1;

        $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance" readonly>');
        
      }
    }
  </script>
  <div class="modal fade" id="Add_Product" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Select Product</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="container">
            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Products ...." autofocus><br />
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="pro_records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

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
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>


</body>

</html>