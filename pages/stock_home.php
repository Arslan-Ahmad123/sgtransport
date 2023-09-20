<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='4') {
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
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .nohover {
      text-decoration: none !important;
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
  </style>
</head>

<body class="">
  <div class="wrapper ">
    <div class="content">
    <?php

    if (isset($_POST['done'])) {
        $category=$_POST['category'];
        $item_id=$_POST['item_id'];
        $qty=$_POST['qty'];
        $vendor=$_POST['vendor_id']??'';
        $vehicle_coa=$_POST['vehicle_coa']??'';
        $created_by= trim($_SESSION['MEMBER_ID']);
        $created_at= date("Y-m-d");
        $date= $_POST['date'];
        if($db->query("INSERT INTO purchase_inv(entry_type,date,item_id,qty,vendor_id,vehicle_coa,created_at,created_by) VALUES('$category','$date','$item_id','$qty','$vendor','$vehicle_coa','$created_at','$created_by')")) {
            echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Record Has Been Saved Successfully.</b>
                  </div></div>';
            echo '<br/>';
        } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Record is not Saved.</b>
                  </div></div>';
            echo '<br/>';
        }   
        
    }
    
    ?>

      <a href="manage_stock_home" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Purchase Inv</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Purchase Inv</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Entry Type :</b>
                <select class="form-control col-lg-5 col-md-5" id="category" name="category" required>
                    <option value="purchase" selected>Purchase</option>
                    <option value="issue">Issue</option>
                </select>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Last Voucher :</b>
                
                <input id="last_voucher" name="last_voucher" class="form-control col-lg-5 col-md-5" value="<?php
                                        include("../includes/connection.php");  $q = "SELECT * FROM purchase_inv ORDER BY id DESC LIMIT 1";
                                        $exe = $db->query($q);
                                        if($exe->num_rows==0) {
                                            echo "0";
                                        } else {
                                            $exe1=$exe->fetch_assoc();
                                            echo $exe1['id'];
                                        }
                                        ?>" type="text" placeholder="Last Voucher" required readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Voucher No</b>

                <input id="voucher_no" name="voucher_no" class="form-control col-lg-5 col-md-5" value="<?php
                                                                                                            include("../includes/connection.php");
                                                                                                            $q = "SELECT * FROM purchase_inv ORDER BY id DESC LIMIT 1";
                                                                                                            $exe = $db->query($q);
                                                                                                            if ($exe->num_rows > 0) {
                                                                                                              $res = $exe->fetch_assoc();
                                                                                                              echo ($res['id'] + 1);$id=$res['id']+1;
                                                                                                            } else {
                                                                                                              echo '1';$id=1;
                                                                                                            }
                                                                                                            ?>" type="text" placeholder="Voucher No" required readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Date :</b>

                <input id="date" name="date" class="form-control col-lg-5 col-md-5" value="<?php echo date('Y-m-d');?>" type="date" placeholder="Enter Date" required readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Item :</b>

                <input id="item" name="item" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Item" required>
                <input id="item_id" name="item_id" class="form-control col-lg-5 col-md-5" value="" type="hidden" placeholder="Search Item" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Qty :</b>

                <input id="qty" name="qty" class="form-control col-lg-5 col-md-5" value="" type="number" placeholder="Enter Qty" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Rate :</b>

                <input id="rate" name="rate" class="form-control col-lg-5 col-md-5" value="" type="number" placeholder="Enter Rate" required readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" id="vendor-b" style="font-size: 15px; font-weight: bold; color:black">Vendor :</b>

                <input id="vendor" name="vendor" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Vendor">
                <input id="vendor_id" name="vendor_id" class="form-control col-lg-5 col-md-5" value="" type="hidden" placeholder="Search Vendor">
                <b class="col-lg-3 col-md-3" id="vehicle-b" style="font-size: 15px; font-weight: bold; color:black;display:none;">Vehicle :</b>

                <input id="vehicle_no" name="vehicle_no" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Vehicler" style="display:none;">
                <input id="vehicle_coa" name="vehicle_coa" class="form-control col-lg-5 col-md-5" value="" type="hidden" placeholder="Enter Vehicler">
              </div>
            </div>
            
            <button type="submit" class="btn btn-block" name="done" style="margin-left: -5px; color:white; background-color: #4e73df"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>
          </form>
        </div>
      </div>


    </div>


  </div>

  <?php
}else{
    ?>
  <script type="text/javascript">
    window.location = "index";
  </script>
    <?php
}
  include '../includes/footer.php';
  ?>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
<script>
      
      $(function() {
    $("#vehicle_detail").autocomplete({
        source: "search_vehicle_code.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            var id1 = ui.item.id;
            $.ajax({
            url: "backend.php",
            type: 'post',
            
            data: {
              v_r_coa_num:id1,
            },
            dataType: 'json',
            success: function(data, status) {
                
                $("#vehicle_detail").val(data['coa_detail']);
                $("#vehicle_num").val(data['coa_num']);
                // $("#driver_coa").val(data['coa_num']);
                // $("#driver_name").val(data['name']);
                // $("#source_location").val(data['s_l_value']);
                // $("#receiver").val(data['r_l_value']);
                // $("#receiving_code").val(value);
    
            }
    
          });
                
                
                
            }
        });
    });
    $(function() {
        $("#mechanic_code").autocomplete({
            source: "search_mechanic_code1.php",
            select: function( event, ui ) {
                event.preventDefault();
                var value = ui.item.value;
                var id1 = ui.item.id;
                $.ajax({
                    url: "backend.php",
                    type: 'post',
                    data: {
                      mechanic_name2:id1,
                    },
                    dataType: 'json',
                    success: function(data, status) {
                        if(data['name']!='') {
                            $("#mechanic_code").val(data['code']);
                            $("#mechanic_id").val(data['id']);
                        } else {
                            $("#mechanic_code").val('');
                            $("#mechanic_id").val('');
                        }
                        // $("#driver_name").val(data['name']);
                        // $("#source_location").val(data['s_l_value']);
                        // $("#receiver").val(data['r_l_value']);
                        // $("#receiving_code").val(value);
                    }
                });
            }
        });
    });
    $(function() {
    $("#vehicle_no").autocomplete({
        source: "search_vehicle_code1.php",
        select: function( event, ui ) {
            event.preventDefault();
            
            var id = ui.item.id;
            
            $.ajax({
            url: "backend.php",
            type: 'post',
            
            data: {
              v_r_coa_num:id,
            },
            dataType: 'json',
            success: function(data, status) {
                $("#vehicle_no").val(data['coa_detail']);
                $("#vehicle_code").val(data['coa_num']);
                }
            });
        }
        });
    });
    $(function() {
        $("#category").change(function() {
            if(this.value=='purchase') {
                $("#vehicle-b").hide();
                $("#vehicle_no").hide();
                $("#vehicle_coa").hide();
                $("#vendor-b").show();
                $("#vendor").show();
                $("#vehicle_no").val('');
                $("#vehicle_coa").val('');
            } else if(this.value=='issue') {
                $("#vendor-b").hide();
                $("#vendor").hide();
                $("#vehicle-b").show();
                $("#vehicle_no").show();
                $("#vendor").val('');
                $("#vendor_id").val('');
            }
        });
    });
    $(function() {
        $("#item").blur(function() {
        if(this.value=="") {
            $("#item").val('');
            $("#item_id").val('');
            $("#rate").val('');
        } else {
            var value=this.value;
            $.ajax({
                url: "backend.php",
                type: 'post',
                
                data: {
                  product_reg1_check:value,
                },
                dataType: 'json',
                success: function(data, status) {
                    if(data[1]==0) {
                        $("#item").val('');
                        $("#item_id").val('');
                        $("#rate").val('');
                    }
                }
            });
        }
    });
    $("#item").autocomplete({
        source: "search_pro_item.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_sale = ui.item.id;
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_purchase_item4: add_product_id_sale
          
        },
        dataType: 'json',
        success: function(data, status) {
        if (data[0] == "Y") {
            $("#item").val(data['item']);
            $("#item_id").val(data['item-id']);
            $("#rate").val(data['rate']);
        }
        }

      });
        }
    });
});
$(function() {
        $("#vendor").autocomplete({
            source: "search_pro_vendor_code1.php",
            select: function( event, ui ) {
                event.preventDefault();
                var value = ui.item.value;
                var id1 = ui.item.id;
                $.ajax({
                    url: "backend.php",
                    type: 'post',
                    data: {
                      vendor_name3:id1,
                    },
                    dataType: 'json',
                    success: function(data, status) {
                        if(data['name']!='') {
                            $("#vendor").val(data['name']);
                            $("#vendor_id").val(data['id']);
                        } else {
                            $("#vendor").val('');
                            $("#vendor_id").val('');
                        }
                        // $("#driver_name").val(data['name']);
                        // $("#source_location").val(data['s_l_value']);
                        // $("#receiver").val(data['r_l_value']);
                        // $("#receiving_code").val(value);
                    }
                });
            }
        });
    });
    $(function() {
    $("#vehicle_no").autocomplete({
        source: "search_vehicle_code1.php",
        select: function( event, ui ) {
            event.preventDefault();
            
            var id = ui.item.id;
            
            $.ajax({
            url: "backend.php",
            type: 'post',
            
            data: {
              v_r_coa_num:id,
            },
            dataType: 'json',
            success: function(data, status) {
                $("#vehicle_no").val(data['coa_detail']);
                $("#vehicle_coa").val(data['coa_num']);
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
      
      
  </script>
</body>

</html>