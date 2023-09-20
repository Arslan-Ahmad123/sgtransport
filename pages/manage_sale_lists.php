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
     <a href="sale_invoice.php" style="text-decoration:none;">
          <button class="btn btn-primary" style=" margin-bottom: 20px; margin-top: -15px; background-color: #4e73df"><b>Add Sale Inv.</b></button>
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
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Sale Lists</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
      $db->query("DELETE FROM sale_invoices WHERE adder_id='0'");
        
          $query = "SELECT * FROM sale_invoices  WHERE status = 1 AND (s_date>='$from_date' AND s_date<='$to_date') ORDER BY id DESC";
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
          
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Name</th>
                      <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Contact</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Reffernce #.</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Date</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Rent.</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Discount</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Advance</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Total</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Net Amt.</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Inv. Status</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Added By</th>
                <?php 
                if($_SESSION['acc_level'] == '1')
                      {
                        ?>
                <th style="border: 1px solid black; font-size: 12px; background-color: #4e73df; color:white">Action</th>
                <?php 
              }
                ?>
                <?php
                
                  if($_SESSION['acc_level'] == '2')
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
                echo $row['cust_name'].' ('.$row['cust_id'].')'; ?></td>
                  <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['cust_city'];?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['s_ref_num']; ?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php $str = $row['s_date'];
                    $date_list = explode("-",$str);
                    echo $date_list[2].'-'.$date_list[1].'-'.$date_list[0];?></td>

                <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['carrier'].' Rs/'; ?></td>
                <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['discount'].' Rs/'; ?></td>
                 <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['advance_tot'].' Rs/'; ?></td>
                                 <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['total'].' Rs/'; ?></td>
                <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['total']+$row['carrier']- $row['discount']-$row['advance_tot'].' Rs/'; ?></td>
                  <td style="border: 1px solid black; font-size: 12px;"><?php if($row['inv_status']==0){
                    echo "Cash Sale";
                  }else{
                    echo "Credit Sale";
                  } 
                ?></td>
                    <td style="border: 1px solid black; font-size: 12px;"><?php $adder_id = $db->query("SELECT * FROM users WHERE id='".$row['adder_id']."'")->fetch_assoc();
                 echo $adder_id['first_name'].' '.$adder_id['last_name'];
                 ?></td>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
   <?php 
                        if($_SESSION['acc_level'] == '1')
                      {
                        
                  ?>
                <a href="edit_post_sale.php?post_id=<?php echo $row['id'];?>" ><i  title="Edit Sale Invoice" class="fa fa-pencil"  style="font-size:15px; color:black"></i></a>
              
                 
                  <a ><i title="Delete Post Sale Invoice" onclick="del_invoice(<?php echo $row['id']; ?>)" class="fa fa-trash" style="font-size:15px; color: black" ></i></a>
                  
                   
                <a target="_blank" href="prints/sale_gatepass_id.php?post_id=<?php echo $row['id'];?>" ><i  title="Sale Invoice Gatepass" class="fa fa-print"  style="font-size:15px; color:black"></i></a>
                <?php 
                      }
                      ?>
                      <?php 
                      if($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='2')
                      {
                          ?>
                  <a target="_blank" href="prints/sale_bill_id.php?post_id=<?php echo $row['id'];?>" ><i  title="Sale Invoice Bill" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></a>
                  
                </td>
                <?php
              }
              ?>
              
            </tr>
     <?php     
      $count++;
      } 
}
else
{
  echo "<center><h5>No Sale Invoice Found...</h5></center>";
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
                      window.location.replace("manage_sale_lists.php");
                    
                      }, 3000);
                 }
                }
           
          });
  }
    function del_invoice(del_sale_inv_id)
  {
    var con = confirm("Are You Sure To Want To Delete Post Sale Inv.?");
       if(con)
        {
        
          $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_sale_inv_id: del_sale_inv_id
       },
       success:function(data){
          
          if(data==1)
          {
            window.location.replace("manage_sale_lists.php");
           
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
