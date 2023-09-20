<?php

include'../includes/connection.php';
include'../includes/sidebar.php';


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
        <!--<a href="./csv_files/3pl.csv" download="indirect.csv" style="text-decoration:none;">-->
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;" data-toggle="modal" data-target="#Modal1"><b>Download Freight Inward Data</b></button>
        <!--</a>-->
        <div class="panel" style=" margin-top: 20px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Freight Inward Report</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          <form action="prints/freight_inward_report" method="POST" target="_blank">



            <div class="row" style="margin-top: 0px">
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>From Date:</b>
                <input id="date_from" name="date_from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>To Date:</b>
                <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date">
              </div>
            </div>
            <div class="row" style="margin-top: 0px">
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>Select Item:</b>
                <select id="select_item" onchange="select_row(event)" class="form-control" name="select_item" style="margin-top: 5px;">
                    <option value="">Select Item</option>
                    <option value="stn">STN No.</option>
                    <option value="vehicle">Vehicle.</option>
                    <option value="bilty">Bilty No.</option>
                    <option value="distributor">Distributor</option>
                </select>
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;display:none;" id="vehicle_row">
                <b>Vehicle:</b>
                <input id="vehicle_detail" name="vehicle_detail" value="" class="form-control" style="margin-top: 5px;" type="text" placeholder="Search Vehicle">
                <input id="vehicle_num" name="vehicle_num" value="" class="form-control" style="margin-top: 5px;" type="hidden" placeholder="Search Vehicle">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;display:none;" id="distributor_row">
                <b>Distributor:</b>
                <input id="distributor_name" name="distributor_name" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Search Distributor">
                <input id="distributor_code" name="distributor_code" class="form-control" value="" style="margin-top: 5px;" type="hidden" placeholder="Search Distributor">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;display:none;" id="stn_no_row">
                <b>STN No.:</b>
                <input id="stn_no" name="stn_no" value="" class="form-control" style="margin-top: 5px;" type="text" placeholder="Search STN No.">
                <input id="stn_no_id" name="stn_no_id" value="" class="form-control" style="margin-top: 5px;" type="hidden" placeholder="Search Vehicle">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;display:none;" id="bilty_no_row">
                <b>Bilty No:</b>
                <input id="bilty_no" name="bilty_no" value="" class="form-control" style="margin-top: 5px;" type="text" placeholder="Search Bilty No">
                <input id="bilty_no_id" name="bilty_no_id" value="" class="form-control" style="margin-top: 5px;" type="hidden" placeholder="Search Vehicle">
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
  <a href="./csv_files/freight_inward.csv" id="download1" download="freight_inward.csv" style="text-decoration:none;" hidden>
          
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Download Freight inward Data</b></button>
        </a>
  
  
   <!-- Modal -->
<div class="modal fade" id="Modal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="height:;overflow:auto;">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Freight Inward</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered text-center">
            <div class="row" style="margin-top: 0px">
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>From Date:</b>
                <input id="download_date_from" name="download_date_from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date">
              </div>
              <div class="col-lg-6 col-md-6" style="margin-bottom: 10px;">
                <b>To Date:</b>
                <input id="download_date_to" name="download_date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date">
              </div>
            </div>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="download-button" data-dismiss="modal">Download</button>
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
        <!--<button type="button" class="btn btn-primary">Save changes</button>-->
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
include'../includes/footer.php';
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  
 
<script type="text/javascript">
    $(function() {
        $("#download-button").click(function() {
            var from1=$("#download_date_from").val();
            var to1=$("#download_date_to").val();
            
            $.ajax({
            url: "backend.php",
            type: 'post',
            
            data: {
              download_freight_inward:'yes',
              date_from:from1,
              date_to:to1,
            },
            dataType: 'json',
            success: function(data, status) {
                // console.log(data[1]);
                if(data[0]=='ok') {
                    document.getElementById('download1').click();
                }
    
            }
    
          });
            
            
            
        });
    });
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
        $("#city").autocomplete({
            source: "search_city.php",
            select: function( event, ui ) {
                event.preventDefault();
                var value = ui.item.value;
                var id1 = ui.item.id;
                $.ajax({
            url: "backend.php",
            type: 'post',
            
            data: {
              city1:id1,
            },
            dataType: 'json',
            success: function(data, status) {
                
                $("#city").val(data['city']);
                $("#city_id").val(data['id']);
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
    $("#select_item").change(function(event) {
        var value=event.target.value;
        if(value=="stn") {
            $("#vehicle_num").val('');
            $("#vehicle_detail").val('');
            $("#bilty_no").val('');
            $("#bilty_no_id").val('');
            $("#distributor_name").val('');
            $("#distributor_code").val('');
            $("#vehicle_row")[0].style.display='none';
            $("#bilty_no_row")[0].style.display='none';
            $("#distributor_row")[0].style.display='none';
            $("#stn_no_row")[0].style.display='block';
        } else if(value=="vehicle") {

            $("#bilty_no").val('');
            $("#bilty_no_id").val('');
            $("#stn_no").val('');
            $("#stn_no_id").val('');
            $("#distributor_name").val('');
            $("#distributor_code").val('');
            $("#vehicle_row")[0].style.display='block';
            $("#bilty_no_row")[0].style.display='none';
            $("#distributor_row")[0].style.display='none';
            $("#stn_no_row")[0].style.display='none';
        } else if(value=="bilty") {
            $("#vehicle_num").val('');
            $("#vehicle_detail").val('');
            $("#stn_no").val('');
            $("#stn_no_id").val('');
            $("#distributor_name").val('');
            $("#distributor_code").val('');
            $("#vehicle_row")[0].style.display='none';
            $("#bilty_no_row")[0].style.display='block';
            $("#distributor_row")[0].style.display='none';
            $("#stn_no_row")[0].style.display='none';
        } else if(value=="distributor") {
            $("#vehicle_num").val('');
            $("#vehicle_detail").val('');
            $("#bilty_no").val('');
            $("#bilty_no_id").val('');
            $("#stn_no").val('');
            $("#stn_no_id").val('');
            $("#vehicle_row")[0].style.display='none';
            $("#bilty_no_row")[0].style.display='none';
            $("#distributor_row")[0].style.display='block';
            $("#stn_no_row")[0].style.display='none';
        } else if(value=="") {
            $("#vehicle_num").val('');
            $("#vehicle_detail").val('');
            $("#bilty_no").val('');
            $("#bilty_no_id").val('');
            $("#stn_no").val('');
            $("#stn_no_id").val('');
            $("#distributor_name").val('');
            $("#distributor_code").val('');
            $("#vehicle_row")[0].style.display='none';
            $("#bilty_no_row")[0].style.display='none';
            $("#distributor_row")[0].style.display='none';
            $("#stn_no_row")[0].style.display='none';
        }
    });
</script>

</body>

</html>
