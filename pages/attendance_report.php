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
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Attendance Report</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
        <form action="prints/attendance_details1" method="POST" target="_blank">



            <div class="row" style="margin-top: 0px">
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>Department:</b>
                <select name="department" id="department" class="form-control" style="margin-top:5px;">
                  <?php
                  $department = $db->query("SELECT * FROM department");
                  if ($department->num_rows > 0) {
                    while ($department_row = $department->fetch_assoc()) {
                  ?>
                      <option value="<?php echo $department_row['id']; ?>"><?php echo $department_row['department']; ?></option>
                  <?php
                    }
                  }

                  ?>
                </select>
              </div>
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>From Date:</b>
                <input id="date_from" name="from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
              </div>
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>To Date:</b>
                <input id="date_to" name="to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
              </div>
            </div>
            <input type="hidden" name="customer_code" id="customer_code" />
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

  <!--   Core JS Files   -->

   
  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>

 
  <script type="text/javascript">
      $(document).ready(function() {

 
 $('#example1').DataTable(
{
     "ordering": false
}
  );   
  });
        function delete_sale_invoice(del_sale_id)
  {
        $.ajax({
            url: 'backend.php',
            type: 'post',
            data:{
                    del_sale_id  : del_sale_id     
                  },
            success: function(data)
                {
              
                 if(data == 1) 
                 {
                  
                   document.getElementById("s_msg").innerHTML = "Success...! Sale Invoice Deleted Successfully";
                      document.getElementById("f_msg").innerHTML = "";
                      setTimeout(function(){
                      $("#s_msg").empty();
                    
                      }, 3000);
                        setTimeout(function(){
                      window.location.replace("manage_sale_lists");
                    
                      }, 3000);
                 }
                }
           
          });
  }
    function del_cash_voucher(del_voucher_inv_id)
  {
    var con = confirm("Are You Sure To Want To Delete Cash Payment Voucher.?");
       if(con)
        {
        
          $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_voucher_inv_id: del_voucher_inv_id
       },
       success:function(data){
          
          if(data==1)
          {
            window.location.replace("cash_payment_vouchers");
           
       }
          }
    });
        }
  }
             cal_noti();
    function cal_noti()
        {
    var cal_noti = "cal_noti";
        $.ajax({
          url: 'backend2.php',
          type: 'post',
          data: {
            cal_noti : cal_noti
          },
          success: function(data) {
              
                // document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }

  </script>


</body>

</html>
