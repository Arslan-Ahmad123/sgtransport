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
                <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Transaction History</b></h3>
          
            </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          <form action="" method="POST" target="_blank">



            <div class="row justify-content-center" style="margin-top: 0px;">
              <!--<div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">-->
              <!--  <b>Employee:</b>-->
              <!--  <input id="employee_name" name="employee_name" class="form-control" value="" style="margin-top: 5px;" type="text" placeholder="Search Employee" autofocus required="">-->
              <!--  <input id="employee_id" name="employee_id" class="form-control" value="" style="margin-top: 5px;" type="hidden" placeholder="Search Employee" autofocus required="">-->
              <!--</div>-->
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>From Date:</b>
                <input id="date_from" name="date_from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
              </div>
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>To Date:</b>
                <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
              </div>
            </div>
            <input type="hidden" name="customer_code" id="customer_code" />
            <div class="row" style="margin-top: 0px">
              <div class="col-lg-12 col-md-12">
                <button id="right2" type="button" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white" onclick="download_data()"><i class=""></i> <b>Download</b></button>
              </div>

            </div>
          </form>
     
      </div>
  </div>
 
    
      </div>
  

  </div>
    <a href="./csv_files/transaction_history.csv" id="download1" download="transaction_history.csv" style="text-decoration:none;" hidden>
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Download Transaction History</b></button>
    </a>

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
             $("#employee_id").val(data[3]);
          }
          if (data[0] == "N") {
             console.log("No data Found");
            }


        }

      });
            
            
        }
    });
});
function download_data() {
    var from1=$("#date_from").val();    
    var to1=$("#date_to").val();
    $.ajax({
            url: "backend.php",
            type: 'post',
            
            data: {
              download_transaction_history:'yes',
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
}
</script>

</body>

</html>
