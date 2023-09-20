<?php

include'../includes/connection.php';
include'../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='3') {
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
    tr th {
      width: 32%;
      overflow: hidden;
    }

    tr td {
      width: 32%;
      overflow: hidden;
    }
</style>
</head>
<?php 
// $from_date= date("Y-m-d");
// $to_date = date("Y-m-d");
// $inload_option = 1;
// if(isset($_POST['done']))
// {
//     $from_date = $_POST['from'];
//     $to_date = $_POST['to'];
//     $inload_option = $_POST['inload_option'];
// }

?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     <!--<a href="return_outload" style="text-decoration:none;">-->
     <!--     <button class="btn btn-primary" style=" margin-bottom: 20px; margin-top: -15px; background-color: #4e73df"><b>Add Return</b></button>-->
     <!--   </a>-->
     <!--<a href="./csv_files/return_outload.csv" download="return_outload.csv" style="text-decoration:none;">-->
     <!--   <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Download Return Data</b></button>-->
     <!--   </a>-->
        
<!--<form class="form-inline" action="" method="POST">-->
   
<!--  <label for="email" class="mr-sm-2"><b>From Date:</b></label>-->
<!--  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-3" value="<?php echo $from_date; ?>" placeholder="Enter From Date" name="from">-->
<!--  <label for="pwd" class="mr-sm-2"><b>To Date:</b></label>-->
<!--  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-3" value="<?php echo $to_date; ?>" placeholder="Enter To Date" name="to">-->
<!--  <label for="pwd" class="mr-sm-2"><b>Inload:</b></label>-->
<!--    <select class="form-control mb-2 mr-sm-2 col-lg-2" name="inload_option" id="inload_option">-->
<!--        <option selected value='1'>Without Inload</option>-->
<!--        <option value='2'>Inload</option>-->
<!--    </select>-->
<!--  <button type="submit" name="done" class="btn btn-primary mb-2" style=" margin-bottom: 10px; background-color: #4e73df;  "><i style="color:white" class="fa fa-search"></i></button>-->
<!--</form>-->




        <div class="panel" style=" margin-top: 20px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Unconfirmed Shipment</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
          $query1 = "SELECT * FROM 3pl WHERE received_status!='1' AND confirmation_status='0' ORDER BY id DESC";
          $exe1 = $db->query($query1);
          $query2 = "SELECT * FROM haulage WHERE received_status!='1' AND confirmation_status='0' ORDER BY id DESC";
          $exe2 = $db->query($query2);
          $quer3 = "SELECT * FROM direct_outload WHERE received_status!='1' AND confirmation_status='0' ORDER BY id DESC";
          $exe3 = $db->query($quer3);
          if($exe1->num_rows > 0 || $exe2->num_rows > 0 || $exe3->num_rows > 0)
          { 
            $count= 1;
                        ?>




         <table id="example1" class="table table-responsive table-striped table-bordered" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black">
          
                <th style="border: 1px solid black; font-size:12px;" class="w-25">Voucher Id</th>
                <th style="border: 1px solid black; font-size:12px;" class="w-25">Vehicle No.</th>
                <!--<th style="border: 1px solid black;font-size:12px;" class="w-25">Route Expense</th>-->
                <!--<th style="border: 1px solid black;font-size:12px;" class="w-25">Food Expense</th>-->
                <!--<th style="border: 1px solid black;font-size:12px;" class="w-25">Trip Allowance</th>-->
                <!--<th style="border: 1px solid black;font-size:12px;" class="w-25">Diesel</th>-->
                <th style="border: 1px solid black; font-size:12px;" class="w-25">Created By</th>
         
                <th style="border: 1px solid black; font-size: 12px;" class="w-25">Action</th>
                <?php 
              
                ?>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            $num = 1;
            while($row = $exe1->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;"><?= $row['id'].'-IND' ?><br><span style="font-size:13px;">( <?php echo $row['created_at']; ?> )</span></td>
                <td style="border: 1px solid black;"><?= $v_r1['coa_detail']??'' ?></td>
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="food_expense" method="POST">-->
                <!--       <input type="hidden" name="indirect_id" value="-->
                       <!--<?php echo $row['id']; ?>-->
                <!--       " />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;">-->
                <!--           <span class="badge p-2 text-white bg-primary">-->
                <!--           Food Expense-->
                <!--           </span>-->
                <!--           </button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="trip_allowance" method="POST">-->
                <!--       <input type="hidden" name="indirect_id" value="-->
                       <!--<?php echo $row['id']; ?>-->
                <!--       " />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Trip Allowance-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="diesel_expense" method="POST">-->
                <!--       <input type="hidden" name="indirect_id" value="<?php echo $row['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Diesel Expense-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <td style="border: 1px solid black;">
                    <?php
                        $user=$db->query("SELECT * FROM users WHERE id='".$row['created_by']."'")->fetch_assoc();
                        echo $user['first_name']." ".$user['last_name'];
                    ?>
                </td>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
   <?php 


                       
                      
                        
                  ?>
                <form action="edit_return_outload" method="POST">
                       <input type="hidden" name="edit_id" id="edit_indirect_id" value="<?php echo $row['id']; ?>" />
                       <?php
                       
                       if($row['confirmation_status']==1 && $row['received_status']!=1) {
                           ?>
                           <button type="button" name="done" onclick="received_outload('3pl',event)" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-secondary">Unreceived</span></button>
                           <?php
                       } else {
                           ?>
                           <button type="button" name="done" onclick="confirm_outload('3pl',event)" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-danger">Not Confirm</span></button>
                           <?php
                       }
                       
                       ?>
                       
                       
                  
                </form>     
                <form action="prints/3pl_outload_builty" method="GET">
                       <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="3PL Builty" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>
                       
                  
                </form>
                <!--<form action="prints/return_outload_builty" method="POST">-->
                <!--       <input type="hidden" name="builty_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="Edit Employee" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>-->
                       
                  
                <!--</form>-->
                <!--  
                  <a ><i title="Delete Cash Payment Voucher" onclick="del_cash_voucher(<?php// echo $row['id']; ?>)" class="fa fa-trash" style="font-size:15px; color: black" ></i></a> -->
                  
                   
            
                
              
            </tr>
     <?php     
     $num++;
      $count++;
            }
      } 
            while($row1 = $exe2->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row1['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                   
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;"><?= $row1['id'].'-HO' ?><br><span style="font-size:13px;">( <?php echo $row1['created_at']; ?> )</span></td>
                <td style="border: 1px solid black;"><?= $v_r1['coa_detail']??'' ?></td>
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="road_expense" method="GET">-->
                <!--       <input type="hidden" name="haulage_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Route Expense-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="food_expense" method="POST">-->
                <!--       <input type="hidden" name="haulage_id" value="-->
                       <!--<?php echo $row1['id']; ?>-->
                <!--       " />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;">-->
                <!--           <span class="badge p-2 text-white bg-primary">-->
                <!--           Food Expense-->
                <!--           </span>-->
                <!--           </button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="trip_allowance" method="POST">-->
                <!--       <input type="hidden" name="haulage_id" value="-->
                       <!--<?php echo $row1['id']; ?>-->
                <!--       " />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Trip Allowance-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="diesel_expense" method="POST">-->
                <!--       <input type="hidden" name="haulage_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Diesel Expense-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <td style="border: 1px solid black;">
                    <?php
                        $user=$db->query("SELECT * FROM users WHERE id='".$row1['created_by']."'")->fetch_assoc();
                        echo $user['first_name']." ".$user['last_name'];
                    ?>
                </td>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
   <?php 


                        
                  ?>
                <form action="edit_return_outload" method="POST">
                       <input type="hidden" name="edit_id" id="edit_haulage_id" value="<?php echo $row1['id']; ?>" />
                       <?php
                       
                       if($row1['confirmation_status']==1 && $row1['received_status']!=1) {
                           ?>
                           <button type="button" name="done" onclick="received_outload('haulage',event)" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-secondary">Unreceived</span></button>
                           <?php
                       } else {
                           ?>
                           <button type="button" name="done" onclick="confirm_outload('haulage',event)" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-danger">Not Confirm</span></button>
                           <?php
                       }
                       
                       ?>
                       
                  
                </form>
                <form action="prints/haulage_outload_builty" method="GET">
                       <input type="hidden" name="id" value="<?php echo $row1['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="Print Haulage Builty" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>
                       
                  
                </form>
                <!--<form action="prints/return_outload_builty" method="POST">-->
                <!--       <input type="hidden" name="builty_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="Edit Employee" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>-->
                       
                  
                <!--</form>-->
                <!--  
                  <a ><i title="Delete Cash Payment Voucher" onclick="del_cash_voucher(<?php// echo $row['id']; ?>)" class="fa fa-trash" style="font-size:15px; color: black" ></i></a> -->
                  
                   
            
               
              
            </tr>
     <?php    
            }
      } 
            while($row1 = $exe3->fetch_assoc())
            {
                if(isset($row1['vehicle_no'])) {
                    $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row1['vehicle_no']."'")->fetch_assoc();
                }
                if(isset($v_r1)) {
                    
                
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;"><?= $row1['id'].'-DO' ?><br><span style="font-size:13px;">( <?php echo $row1['created_at']; ?> )</span></td>
                <td style="border: 1px solid black;"><?= $v_r1['coa_detail']??'' ?></td>
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="road_expense" method="GET">-->
                <!--       <input type="hidden" name="direct_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Route Expense-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="food_expense" method="POST">-->
                <!--       <input type="hidden" name="direct_id" value="-->
                       <!--<?php echo $row1['id']; ?>-->
                <!--       " />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;">-->
                <!--           <span class="badge p-2 text-white bg-primary">-->
                <!--           Food Expense-->
                <!--           </span>-->
                <!--           </button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="trip_allowance" method="POST">-->
                <!--       <input type="hidden" name="direct_id" value="-->
                       <!--<?php echo $row1['id']; ?>-->
                <!--       " />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Trip Allowance-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <!--<td style="border: 1px solid black;">-->
                <!--    <form action="diesel_expense" method="POST">-->
                <!--       <input type="hidden" name="direct_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-primary">-->
                <!--           Diesel Expense-->
                <!--           </span></button>-->
                       
                  
                <!--</form>-->
                <!--</td>-->
                <td style="border: 1px solid black;">
                    <?php
                        $user=$db->query("SELECT * FROM users WHERE id='".$row1['created_by']."'")->fetch_assoc();
                        echo $user['first_name']." ".$user['last_name'];
                    ?>
                </td>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
   <?php 


                       
                        
                  ?>
                <form action="edit_return_outload" method="POST">
                       <input type="hidden" name="edit_id" id="edit_direct_id" value="<?php echo $row1['id']; ?>" />
                       <?php
                       
                       if($row1['confirmation_status']==1 && $row1['received_status']!=1) {
                           ?>
                           <button type="button" name="done" onclick="received_outload('direct_outload',event)" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-secondary">Unreceived</span></button>
                           <?php
                       } else {
                           ?>
                           <button type="button" name="done" onclick="confirm_outload('direct_outload',event)" style="border:none; background:none;cursor:pointer;"><span class="badge p-2 text-white bg-danger">Not Confirm</span></button>
                           <?php
                       }
                       
                       ?>
                       
                  
                </form>    
                <form action="prints/direct_outload_builty" method="GET">
                       <input type="hidden" name="id" value="<?php echo $row1['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="Print Haulage Builty" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>
                       
                  
                </form>
                <!--<form action="prints/return_outload_builty" method="POST">-->
                <!--       <input type="hidden" name="builty_id" value="<?php echo $row1['id']; ?>" />-->
                <!--       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="Edit Employee" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>-->
                       
                  
                <!--</form>-->
                <!--  
                  <a ><i title="Delete Cash Payment Voucher" onclick="del_cash_voucher(<?php// echo $row['id']; ?>)" class="fa fa-trash" style="font-size:15px; color: black" ></i></a> -->
                  
                   
            
                <?php 
                      
                      ?>
              
            </tr>
     <?php    
            }
      } 
}
else
{
  echo "<center><h5>No Data Found...</h5></center>";
}
      ?>
        </tbody>
   
    </table>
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
        
        function confirm_outload(table_name,event) {
            if(confirm("Are you sure you want to confirm the shipment.")) {
            var indirect_id=event.target.parentElement.previousElementSibling.value;
            var haulage_id=event.target.parentElement.previousElementSibling.value;
            var direct_id=event.target.parentElement.previousElementSibling.value;
            if(table_name=='3pl') {
                var edit_id=indirect_id;
            } else if(table_name=='haulage') {
                var edit_id=haulage_id;
            } else if(table_name=='direct_outload') {
                var edit_id=direct_id;
            }
            $.ajax({
          url: 'backend.php',
          type: 'post',
          data: {
            confirm_outload_status1 : 'yes',
            id:edit_id,
            table_name:table_name,
          },
          success: function(data) {
              
                window.location.replace("unconfirmed_shipment");
          }
        });
            }
        }
        function received_outload(table_name,event) {
            if(confirm("Are you sure you received the shipment.")) {
            var indirect_id=event.target.parentElement.previousElementSibling.value;
            var haulage_id=event.target.parentElement.previousElementSibling.value;
            var direct_id=event.target.parentElement.previousElementSibling.value;
            if(table_name=='3pl') {
                var edit_id=indirect_id;
            } else if(table_name=='haulage') {
                var edit_id=haulage_id;
            } else if(table_name=='direct_outload') {
                var edit_id=direct_id;
            }
            $.ajax({
          url: 'backend.php',
          type: 'post',
          data: {
            received_outload_status1 : 'yes',
            id:edit_id,
            table_name:table_name,
          },
          success: function(data) {
              
                window.location.replace("unconfirmed_shipment");
          }
        });
            }
        }

  </script>


</body>

</html>
