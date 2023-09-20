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
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> General Ledger Details</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          <form class="form-inline" target="_blank" action="prints/general_ledger_details" method="POST">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Acc. Code:</b>
                <input id="bank_account_num" name="bank_account_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Search Account Code Here" value="" required="" autofocus="">
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Acc. Title :</b>
                <input id="bank_account_detail" name="bank_account_detail" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Account Title Details" readonly>
              </div>
            </div>
 
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">From Date :</b>
                <input value="<?php echo date("Y-m-d"); ?>" placeholder="Enter From Date" name="from" class="form-control col-lg-3 col-md-3" type="date"  required="">
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">To Date :</b>
                <input value="<?php echo date("Y-m-d"); ?>" placeholder="Enter To Date" name="to" class="form-control col-lg-3 col-md-3" type="date"  required>
              </div>
            </div>


  <button type="submit" name="done" class="btn btn-primary  col-lg-12" style=" margin-bottom: 10px; align-items: center; background-color: #4e73df;  "><i style="color:white" class="fa fa-search"></i> <b>Search</b></button>
 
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
    $("#bank_account_num").autocomplete({
        source: "search.php",
        select: function( event, ui ) {
            event.preventDefault();
            var bank_account_num = ui.item.id;

        $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          bank_account_num: bank_account_num    
        },
        dataType: 'json',
        success: function(data, status) {
        
          if (data[0] == "Y") {
             $("#bank_account_num").val(data[1]);
             $("#bank_account_detail").val(data[2]);
          }
          if (data[0] == "N") {
             $("#bank_account_num").val("");
             $("#bank_account_detail").val("");          }


        }

      });
            
            
        }
    });
});
</script>

</body>

</html>
