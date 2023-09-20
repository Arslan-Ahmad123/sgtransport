<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='8' || $_SESSION['acc_level']=='7') {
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
        $code=$_POST['code'];
        $parts=$_POST['parts'];
        // $price=$_POST['price'];
        $created_by= trim($_SESSION['MEMBER_ID']);
        $created_at= date("Y-m-d");
        $check=$db->query("SELECT * FROM product_reg  WHERE code='$code'")->num_rows;
        if($check>0) {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Product Code not allowed.</b>
                  </div></div>';
            echo '<br/>';
        } else {
            if($db->query("INSERT INTO product_reg(category,code,parts,created_at,created_by) VALUES('$category','$code','$parts','$created_at','$created_by')")) {
                echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                          <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                          <strong>Success...!</strong> <b>Product Has Been Registered Successfully.</b>
                      </div></div>';
                echo '<br/>';
            } else {
                echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                          <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                          <strong>Error...!</strong> <b>Product is not Registered.</b>
                      </div></div>';
                echo '<br/>';
            }   
        }
    }
    
    ?>

      <a href="manage_product_register" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Product</b></button>
      </a>
      <a href="upload_product_reg_csv" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Upload CSV File</b></button>
      </a>
      <a href="csv_files/parts1.csv" download="format_for_upload_products" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Format for CSV File</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Product</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Category :</b>
                <select class="form-control col-lg-5 col-md-5" id="category" name="category" required>
                    <option value="">Select Category</option>
                    <?php
                    $category=$db->query("SELECT * FROM product_category");
                    if($category->num_rows>0) {
                        while($row=$category->fetch_assoc()) {
                            ?>
                            <option value="<?php echo $row['id']?>"><?php echo $row['category']?></option>
                            <?php
                        }
                    }
                    ?>
                </select>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Code :</b>

                <input id="code" name="code" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Code" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Parts</b>

                <input id="parts" name="parts" class="form-control col-lg-5 col-md-5" type="text" placeholder="Enter Parts" required>
              </div>
            </div>
            <!--<div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">-->
            <!--  <div class="form-group">-->
            <!--    <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Purchase Price :</b>-->

            <!--    <input id="price" name="price" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Purchase Price" required>-->
            <!--  </div>-->
            <!--</div>-->
            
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
    setTimeout(function() {
        $("#failed_msg").fadeOut(3000);
    }, 2000);
    
    setTimeout(function() {
        $("#success_msg").fadeOut(3000);
    }, 2000);
      
      
  </script>
</body>

</html>