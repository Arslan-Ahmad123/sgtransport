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
            $created_at = date("Y-m-d");
            $created_by = $_SESSION['MEMBER_ID'];
            $date1=$_POST['date'];
            $from_date=$_POST['from_date'];
            $month = $_POST['month'];
            $to_date=$_POST['to_date'];
            $vehicle_num=$_POST['vehicle_num'];
            $vehicle_no=$_POST['vehicle_detail'];
            $unit_cost=$_POST['unit_cost'];
            $unit_cost_days_wise=$_POST['unit_cost_days_wise'];
            if($unit_cost_days_wise>0){
            if($db->query("INSERT INTO vehicle_bill_dedicated(e_date,vehicle_num,vehicle_no,month, from1,to1,unit_cost, total_cost,created_at,created_by) VALUES('$date1','$vehicle_num','$vehicle_no','$month','$from_date','$to_date','$unit_cost','$unit_cost_days_wise','$created_at','$created_by')")) {
                 echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Dedicated Vehicle Bill Has Been Added Successfully.</b>
                  </div></div><br>';
            } else {
                echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                          <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                          <strong>Error...!</strong> <b>Query Not Run.</b>
                      </div></div><br>';
              }
            }else{
                echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                          <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                          <strong>Error...!</strong> <b>Total (Days Wise) Cost Must Be Greater Than Zero</b>
                      </div></div><br>';
            }
            }
            
            $date    =    date('Y-m-d');
            $first_date_find = strtotime(date("Y-m-d", strtotime($date)) . ", first day of this month");
            $first_date = date("Y-m-d",$first_date_find);
            $last_date_find = strtotime(date("Y-m-d", strtotime($date)) . ", last day of this month");
             $last_date = date("Y-m-d",$last_date_find);

      ?>

      <a href="manage_vehicle_bill" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Vehicle Bill</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Vehicle Bill (Dedicated)</b></h3>

        </div>
        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Date :</b>

                <input id="date" name="date" class="form-control col-lg-5 col-md-5" value="<?php echo date('Y-m-d'); ?>" type="date" placeholder="Enter Date" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Vehicle :</b>

                <input id="vehicle_detail" name="vehicle_detail" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Vehicle" required autofocus>
                <input id="vehicle_num" name="vehicle_num" class="form-control col-lg-5 col-md-5" value="" type="hidden" placeholder="Enter Vehicle" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Month:</b>

                <input id="month" name="month" class="form-control col-lg-5 col-md-5" value="<?php                 
                $date = date_create(date('Y-m-d'));
                echo date_format($date,"F"); 
    ?>" type="text"  placeholder="From" readonly>

              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">From:</b>

                <input id="from_date" name="from_date" class="form-control col-lg-5 col-md-5" value="<?php echo date('Y-m-d'); ?>" type="date" min="<?php echo $first_date; ?>" onchange="cal_total()" max="<?php echo $last_date; ?>"  placeholder="From" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">To :</b>

                <input id="to_date" name="to_date" class="form-control col-lg-5 col-md-5" value="<?php echo date('Y-m-d'); ?>" min="<?php echo $first_date; ?>" onchange="cal_total()" max="<?php echo $last_date; ?>" type="date" placeholder="To" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Unit Cost :</b>

                <input id="unit_cost" name="unit_cost" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Unit Cost Value" readonly>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Total (Days Wise) :</b>

                <input id="unit_cost_days_wise" name="unit_cost_days_wise" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Total Cost" readonly>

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
        source: "search_vehicle_code_unit_cost.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            var id1 = ui.item.id;
       
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          v_r_coa_num:id1
        },
        dataType: 'json',
        success: function(data, status) {
        
            $("#vehicle_detail").val(data['coa_detail']);
            $("#vehicle_num").val(data['coa_num']);
        $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          per_unit_cost:data['coa_num']
        },
        success: function(data, status) {
    
            var unit_cost = $("#unit_cost").val(data);
            var from = $("#from_date").val();
            var to   = $("#to_date").val();
            var date1 = new Date(from);
            var date2 = new Date(to);
            var Difference_In_Time = date2.getTime() - date1.getTime();
            var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
            var val = ((data*1/30)*(Difference_In_Days+1));
            
            if(Difference_In_Days<0){
                alert("Kindly Enter The Correct Dates");
                $("#unit_cost_days_wise").val("");
            }else{
            $("#unit_cost_days_wise").val(Math.ceil(val));
            }
            
        

        }

      });

        }

      });
            
            
            
        }
    });
});
      
      function cal_total(){
             var unit_cost = $("#unit_cost").val();
            var from = $("#from_date").val();
            var to   = $("#to_date").val();
            var date1 = new Date(from);
            var date2 = new Date(to);
            var Difference_In_Time = date2.getTime() - date1.getTime();
            var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
            var val = ((unit_cost*1/30)*(Difference_In_Days+1));
            if(Difference_In_Days<0){
                alert("Kindly Enter The Correct Dates");
                $("#unit_cost_days_wise").val("");
            }else{
            $("#unit_cost_days_wise").val(Math.ceil(val));
            }
      }
      
  </script>
</body>

</html>