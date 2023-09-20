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
    tr th {
      width: 20%;
      overflow: hidden;
    }

    tr td {
      width: 20%;
      overflow: hidden;
    }
</style>
</head>
<?php 
$from_date= date("Y-m-d");
$to_date = date("Y-m-d");
if(isset($_POST['done']))
{
    $from_date = $_POST['from'];
    $to_date = $_POST['to'];
}

?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     <a href="vehicle_registration" style="text-decoration:none;">
          <button class="btn btn-primary" style=" margin-bottom: 20px; margin-top: -15px; background-color: #4e73df"><b>Add Vehicle Registration</b></button>
        </a>
        
<form class="form-inline" action="" method="POST">
   
  <label for="email" class="mr-sm-2"><b>From Date:</b></label>
  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-4" value="<?php echo $from_date; ?>" placeholder="Enter From Date" name="from">
  <label for="pwd" class="mr-sm-2"><b>To Date:</b></label>
  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-4" value="<?php echo $to_date; ?>" placeholder="Enter To Date" name="to">

  <button type="submit" name="done" class="btn btn-primary mb-2" style=" margin-bottom: 10px; background-color: #4e73df;  "><i style="color:white" class="fa fa-search"></i></button>
</form>




        <div class="panel" style=" margin-top: 20px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Vehicle Registrations</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
          $query = "SELECT * FROM vehicle_registration  WHERE (created_at>='$from_date' AND created_at<='$to_date') AND delete_status=0 ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            $count= 1;
                        ?>




         <table id="example1" class="table table-responsive table-striped table-bordered" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black;">
          
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Sr. #</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Ownership</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Vehicle No.</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Driver Name</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Driver Number</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Vehicle Make</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Vehicle Size</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Model</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Created By</th>
                <?php 
                if($_SESSION['acc_level'] == '1')
                      {
                        ?>
                <th style="border: 1px solid black; font-size: 12px; background-color: #4e73df; color:white">Action</th>
                <?php 
              }
                ?>
                <?php
                
                  if($_SESSION['acc_level'] == '2' || $_SESSION['acc_level'] == '8')
                      {
                        ?>
                <th style="border: 1px solid black; font-size: 12px; background-color: #4e73df; color:white">Action</th>
                <?php 
              }
                ?>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            $num = 1;
            while($row = $exe->fetch_assoc())
            {
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;font-size: 12px;"><?php 
                echo $num; ?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php 
                echo $row['owner']; ?></td>
                <?php
                $acc_num=$row['coa_num'];
                $tran_acc=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='$acc_num'")->fetch_assoc();
                ?>
                <td style="border: 1px solid black;font-size: 12px;"><?php echo $tran_acc['transactional_acc_name'];?></td>
                <?php
                $acc_num=$row['driver_name'];
                $driver1=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='$acc_num'")->fetch_assoc();
                ?>
                <td style="border: 1px solid black;font-size: 12px;"><?php echo $driver1['transactional_acc_name']??$row['driver_name'];?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['driver_no'];?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php
                    $v_company = $db->query("SELECT * FROM vehicle_company WHERE id='".$row['v_company']."'")->fetch_assoc();
                        echo $v_company['v_c'];
                    ?>
                    
                    </td>
                    <td style="border: 1px solid black;font-size: 12px;"><?php
                        $v_size = $db->query("SELECT * FROM vehicle_size WHERE id='".$row['v_size']."'")->fetch_assoc();
                        echo $v_size['v_size'];
                    ?></td>
                    
                <td style="border: 1px solid black;font-size: 12px;"><?php
                    echo $row['model'];
                ?></td>
                    <td style="border: 1px solid black; font-size: 12px;"><?php $adder_id = $db->query("SELECT * FROM users WHERE id='".$row['created_by']."'")->fetch_assoc();
                 echo $adder_id['first_name'].' '.$adder_id['last_name'];
                 ?></td>                
 <?php 


                        if($_SESSION['acc_level'] == '1' || $_SESSION['acc_level'] == '8')
                      {
                        
                  ?>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
  
                <form action="edit_vehicle_registration" method="POST" target="_blank">
                       <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none"><i  title="Edit Employee" class="fa fa-pencil"  style="font-size:15px; color:black"></i></button>
                </form> 
                <?php
                if($_SESSION['acc_level'] == '1') {
                    
                
                ?>
                <button type="button" name="delete-item" id="delete-item" style="border:none; background:none" onClick="deleteItem(<?php echo $row['id']; ?>),event"><i  title="Edit Opening" class="fa fa-trash"  style="font-size:15px; color:black"></i></button>
                <?php
                }
                // if($row['owner']!='Sami Goods') {
                    if($row['v_status']==1) {
                        ?>
                        <button onClick="changeStatus(<?php echo $row['id'];?>)">Active</button>
                        <?php
                    } else {
                        ?>
                        <button onClick="changeStatus(<?php echo $row['id'];?>)">Inactive</button>
                        
                        <?php
                    }
                // }
                
                ?>
                <!--  
                  <a ><i title="Delete Cash Payment Voucher" onclick="del_cash_voucher(<?php// echo $row['id']; ?>)" class="fa fa-trash" style="font-size:15px; color: black" ></i></a> -->
                  
                   
            
                <?php 
                      }
                      ?>
              
            </tr>
     <?php     
     $num++;
      $count++;
      } 
}
else
{
  echo "<center><h5>No Registration Found...</h5></center>";
}
      ?>
        </tbody>
   
    </table>
      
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
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.1/js/dataTables.fixedHeader.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>

 
  <script type="text/javascript">
      $(document).ready(function() {

      $('#example1').DataTable({
        "ordering": false,
        fixedHeader: {
            header:true},
        responsive:false
      });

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
        function changeStatus(id) {
            $.ajax({
              url: 'backend.php',
              type: 'post',
              data: {
                change_v_r_status : 'yes',
                id:id,
              },
              success: function(data) {
                  
                    console.log(data);
                    location.reload();
    
              }
            });
        }
        
        function deleteItem(id,event) {
            console.log(event);
            $.ajax({
              url: 'backend.php',
              type: 'post',
              data: {
                delete_item : 'yes',
                id:id,
                table_name:'vehicle_registration',
              },
              success: function(data) {
                  
                    console.log(data);
                    location.reload();
    
              }
            });
        }

  </script>


</body>

</html>
