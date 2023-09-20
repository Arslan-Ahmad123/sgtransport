<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='7' || $_SESSION['acc_level']=='8')  {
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
    if(isset($_POST['done'])) {
        $edit_id=$_POST['id'];
        $maintenance=$db->query("SELECT * FROM outsource_maintenance WHERE id='$edit_id'")->fetch_assoc();
        $mechanic=$db->query("SELECT * FROM outsource_vendor WHERE id='".$maintenance['vendor_id']."'")->fetch_assoc();
        $v_reg=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$maintenance['vehicle_code']."'")->fetch_assoc();
    }
    if (isset($_POST['donee'])) {
        $edit_id=$_POST['edit_id'];
        $date=$_POST['date'];
        $vendor_id=$_POST['vendor_id'];
        $vehicle_code=$_POST['vehicle_code'];
        $description=$_POST['description'];
        $amt=$_POST['amt'];
        if($db->query("UPDATE outsource_maintenance set date='$date',vendor_id='$vendor_id',vehicle_code='$vehicle_code',amt='$amt',description='$description' WHERE id='$edit_id'")) {
            echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Maintenance Has Been Registered Successfully.</b>
                  </div></div>';
            echo '<br/>';
        } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Maintenance is not Registered.</b>
                  </div></div>';
            echo '<br/>';
        }
        $maintenance=$db->query("SELECT * FROM outsource_maintenance WHERE id='$edit_id'")->fetch_assoc();
        $mechanic=$db->query("SELECT * FROM outsource_vendor WHERE id='".$maintenance['vendor_id']."'")->fetch_assoc();
        $v_reg=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$maintenance['vehicle_code']."'")->fetch_assoc();
    }
    
    ?>

      <a href="manage_outsource_maintenance" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Outsource Maintenance</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Outsource Maintenance</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" id="edit_id" value="<?php echo $maintenance['id']; ?>">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Date :</b>
                <input id="date" name="date" class="form-control col-lg-5 col-md-5" value="<?php echo $maintenance['date']; ?>" type="date" placeholder="Enter Date" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Vendor Code :</b>

                <input id="vendor_code" name="vendor_code" class="form-control col-lg-5 col-md-5" value="<?php echo $mechanic['code']; ?>" type="text" placeholder="Enter Vendor Code" required>
                <input id="vendor_id" name="vendor_id" class="form-control col-lg-5 col-md-5" value="<?php echo $mechanic['id']; ?>" type="hidden" placeholder="Enter Mechanic Code" required>
              </div>
            </div>
            <!--<div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">-->
            <!--  <div class="form-group">-->
            <!--    <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Vendor Name :</b>-->

            <!--    <input id="vendor_name" name="vendor_name" class="form-control col-lg-5 col-md-5" value="<?php echo $mechanic['name'];?>" type="text" placeholder="Enter Vendor Name" readonly required>-->
            <!--  </div>-->
            <!--</div>-->
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Vehicle No:</b>

                <input id="vehicle_no" name="vehicle_no" class="form-control col-lg-5 col-md-5" type="text" value="<?php echo $v_reg['coa_detail']; ?>" placeholder="Search Vehicle No." required>
                <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" value="<?php echo $v_reg['coa_num']; ?>" type="hidden" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Amount:</b>
                <input id="amt" name="amt" class="form-control col-lg-5 col-md-5" type="text" value="<?php echo $maintenance['amt']; ?>" placeholder="Search Amount" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Description :</b>

                <input id="description" name="description" class="form-control col-lg-5 col-md-5" value="<?php echo $maintenance['description']; ?>" type="text" placeholder="Enter Description" required>
              </div>
            </div>
            
            <button type="submit" class="btn btn-block" name="donee" style="margin-left: -5px; color:white; background-color: #4e73df"><i class="fa fa-thumbs-up"></i> <b>Update</b></button>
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
        $("#vendor_code").autocomplete({
            source: "search_vendor_code1.php",
            select: function( event, ui ) {
                event.preventDefault();
                var value = ui.item.value;
                var id1 = ui.item.id;
                $.ajax({
                    url: "backend.php",
                    type: 'post',
                    data: {
                      vendor_name2:id1,
                    },
                    dataType: 'json',
                    success: function(data, status) {
                        if(data['name']!='') {
                            $("#vendor_code").val(data['code']);
                            // $("#vendor_name").val(data['name']);
                            $("#vendor_id").val(data['id']);
                        } else {
                            $("#vendor_code").val('');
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
                $("#vehicle_code").val(data['coa_num']);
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