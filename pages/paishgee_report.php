<?php

include'../includes/connection.php';
include'../includes/sidebar.php';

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
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css"/>


<style >
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
  .row{
    margin-top:40px;
    padding: 0 10px;
}

.clickable{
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
        <div class="panel" style=" margin-top: 20px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Paishgee Report</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          <form onsubmit="setTimeout(function(){window.location.reload();},10);" action="prints/paishgee_report" method="POST" target="_blank">



            <div class="row" style="margin-top: 0px">
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Vehicle:</b>
                <input id="vehicle_name" name="vehicle_name" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Search Vehicle">
                <input id="vehicle_code" name="vehicle_code" class="form-control" value="" style="margin-top: 5px;" type="hidden" placeholder="Search Vehicle">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Distribution:</b>
                <input id="distributor_code" name="distributor_code" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Search Distributor">
                <!--<input id="distributor_code" name="distributor_code" class="form-control" value="" style="margin-top: 5px;" type="hidden" placeholder="">-->
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Driver:</b>
                <input id="driver_name" name="driver_name" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Search Driver">
                <input id="driver_code" name="driver_code" class="form-control" value="" style="margin-top: 5px;" type="hidden" placeholder="Search Vehicle">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Bility:</b>
                <input id="bility" name="bility" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Enter Bility">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Costing:</b>
                <input id="costing" name="costing" value="" class="form-control" style="margin-top: 5px;" type="number" placeholder="Costing">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>From Date:</b>
                <input id="date_from" name="date_from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>To Date:</b>
                <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
              </div>
            </div>
            <div class="row" style="margin-top: 0px">
              <div class="col-lg-12 col-md-12">
                <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Show Report</b></button>
              </div>

            </div>
          </form>
     
      </div>
  </div>
 
    
      </div>
  

  </div>

<?php
include'../includes/footer.php';
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  
 

  <script type="text/javascript">
  $(function() {
    $("#distributor_code").autocomplete({
        source: "search_destination_code5.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            $(this).val(ui.item.value);
        //     $.ajax({
        // url: "backend.php",
        // type: 'post',
        
        // data: {
        //   destination_code1:value,
        //   d_source_code1:source_code,
        // },
        // dataType: 'json',
        // success: function(data, status) {
            
            // $("#destination_code").val(value);
            // $("#destination_location").val(data['r_l_value']);
            // $("#destination_city").val(data['city']);
            // $("#expense_20ft").val(data['expense_20ft']);
            // $("#expense_40ft").val(data['expense_40ft']);
            // $("#freight_inward").val(data['freight_inward']);
            // $("#freight_outward").val(data['freight_outward']);
            // var d_l=$("#destination_location").val();
            // if(d_l) {
                
            //     $("#vehicle_no").removeAttr("disabled");
                
            // } else {
            //     $("#vehicle_no").attr("disabled","true");
            // }
            //       document.getElementById("vehicle_no").focus();

    //     }

    //   });
            
            
            
        }
    });
});
$(function() {
    $("#vehicle_name").autocomplete({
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
                $("#vehicle_name").val(data['coa_detail']);
                $("#vehicle_code").val(data['coa_num']);
                }
            });
        }
    });
});
$(function() {
    $("#driver_name").autocomplete({
        source: "search_driver_name.php",
        select: function( event, ui ) {
            event.preventDefault();
            var search_employee_c_d = ui.item.id;
        $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          driver_name1:search_employee_c_d    
        }, 
        dataType: 'json',
        success: function(data, status) {
              console.log(data['coa_detail']);
             $("#driver_name").val(data['coa_detail']);
             $("#driver_code").val(data['coa_num']);
        }

      });
            
            
        }
    });
});
</script>

</body>

</html>
