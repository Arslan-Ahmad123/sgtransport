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
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Odo Meter Filling Report</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          <form onsubmit="setTimeout(function(){window.location.reload();},10);" action="prints/odo_sale_report.php" method="POST" id="form1" target="_blank">



            <div class="row" style="margin-top: 0px">
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Slip:</b>
                <input id="slip" name="slip" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Slip">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Vehicle:</b>
                <input id="vehicle_name" name="vehicle_name" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Search Vehicle">
                <input id="vehicle_code" name="vehicle_code" class="form-control" value="" style="margin-top: 5px;" type="hidden" placeholder="Search Vendor">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Driver:</b>
                <input id="driver" name="driver" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Driver">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Average :</b>
                <input id="average" name="average" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Average">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Good/Bad Average :</b>
                <select name="gb_average" id="gb_average" class="form-control" style="margin-top: 5px;">
                    <option value="0">Select Option</option>
                    <option value="1">Good</option>
                    <option value="2">Bad</option>
                </select>
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Average By Max/Min :</b>
                <select name="mn_average" id="mn_average" class="form-control" style="margin-top: 5px;">
                    <option value="0">Select Option</option>
                    <option value="1">Max</option>
                    <option value="2">Min</option>
                </select>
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
    $("#employee_name").autocomplete({
        source: "search_emp.php",
        select: function( event, ui ) {
            event.preventDefault();
            var search_employee_c_d = ui.item.id;

        $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          search_employee_c_d:search_employee_c_d    
        }, 
        dataType: 'json',
        success: function(data, status) {
        // console.log(data);
          if (data[0] == "Y") {
             $("#employee_name").val(data[2]);
             $("#employee_id").val(data[1]);
          }
          if (data[0] == "N") {
             console.log("No data Found");
            }


        }

      });
            
            
        }
    });
});
$(function() {
    $("#mechanic_name").autocomplete({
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
                        $("#mechanic_name").val(data['name']);
                        $("#mechanic_id").val(data['id']);
                    } else {
                        $("#mechanic_name").val('');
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
    $("#vendor_name").autocomplete({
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
                        $("#vendor_name").val(data['code']);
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
    $("#item_name").autocomplete({
        source: "search_pro_item.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_sale = ui.item.id;
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_purchase_item1: add_product_id_sale
        },
        dataType: 'json',
        success: function(data, status) {
            $("#item_name").val(data[4]);
            $("#item_id").val(data[3]);
            console.log(data);
        }
      });
        }
    });
});
$(function() {
    $("#form1").submit(function(e) {
        e.preventDefault();
        if($("#mn_average").val()>0 && $("#vehicle_code")[0].value=='') {
            alert("Please enter Vehicle");
        } else {
            this.submit();
        }
    });
});
</script>

</body>

</html>
