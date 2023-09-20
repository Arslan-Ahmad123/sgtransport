<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if(isset($_POST['done'])) {
    $freight_id=$_POST['freight_id'];
    $freight=$db->query("SELECT * FROM freight_market WHERE id='$freight_id'")->fetch_assoc();
    $coa_num=$freight['vehicle_num'];
    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='$coa_num'")->fetch_assoc();
}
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

      if (isset($_POST['donee'])) {
            $created_at = date("Y-m-d");
            $created_by = $_SESSION['MEMBER_ID'];
            $date1=$_POST['date'];
            $from_date=$_POST['from_date'];
            $to_date=$_POST['to_date'];
            $vehicle_num=$_POST['vehicle_num'];
            $freight=$_POST['freight'];
            $freight_id=$_POST['freight_id'];
            if($db->query("UPDATE freight_market SET date='$date1',from1='$from_date',to1='$to_date',vehicle_num='$vehicle_num',freight='$freight' WHERE id='$freight_id'")) {
                 echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Freight By Market Has Been Updated Successfully.</b>
                  </div></div><br>';
            } else {
                echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                          <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                          <strong>Error...!</strong> <b>Query Not Run.</b>
                      </div></div><br>';
              }
              
            $freight=$db->query("SELECT * FROM freight_market WHERE id='$freight_id'")->fetch_assoc();
            $coa_num=$freight['vehicle_num'];
            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='$coa_num'")->fetch_assoc();
    
            }
            
      

      ?>

      <a href="manage_freight_market" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Freight By Market</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Freight By Market</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Date :</b>
                <input id="date" name="date" class="form-control col-lg-5 col-md-5" value="<?php echo $freight['date']; ?>" type="date" placeholder="Enter Date" required>
                <input id="freight_id" name="freight_id" class="form-control col-lg-5 col-md-5" value="<?php echo $freight['id']; ?>" type="hidden" placeholder="Enter Date" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Vehicle :</b>

                <input id="vehicle_detail" name="vehicle_detail" class="form-control col-lg-5 col-md-5" value="<?php echo $v_r['coa_detail']; ?>" type="text" placeholder="Enter Vehicle" required>
                <input id="vehicle_num" name="vehicle_num" class="form-control col-lg-5 col-md-5" value="<?php echo $v_r['coa_num']; ?>" type="hidden" placeholder="Enter Vehicle" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">From:</b>

                <input id="from_date" name="from_date" class="form-control col-lg-5 col-md-5" value="<?php echo $freight['from1']; ?>" type="text" placeholder="Enter Date" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">To:</b>

                <input id="to_date" name="to_date" class="form-control col-lg-5 col-md-5" value="<?php echo $freight['to1']; ?>" type="text" placeholder="Enter Date" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Freight :</b>

                <input id="freight" name="freight" class="form-control col-lg-5 col-md-5" value="<?php echo $freight['freight']; ?>" type="text" placeholder="Enter Freight" required>

              </div>
            </div>


            <button type="submit" class="btn btn-block" name="donee" style="margin-left: -5px; color:white; background-color: #4e73df"><i class="fa fa-thumbs-up"></i> <b>Update</b></button>
          </form>
        </div>
      </div>


    </div>


  </div>

  <?php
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
      
      
      
  </script>
</body>

</html>