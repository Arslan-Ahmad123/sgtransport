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

<body class="">
  <div class="wrapper ">
     <div class="content">
      <?php
            if(isset($_POST['done'])) 
            {
              if($db->query("UPDATE sale_invoices SET status='1', p_status='Post' WHERE id ='".$_POST['sub_btn']."'"))
              {
                  echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Invoice Has Been Posted Successfully.</b>
                  </div></div>';
                  
              }
              else {
                  echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
                  
  }
            }
      ?>
     <a href="manage_sale_lists.php" style="text-decoration:none;">
          <button class="btn btn-primary" style=" margin-bottom: 20px; margin-top: -15px; background-color: #4e73df"><b>Sale Invoices List</b></button>
        </a>




        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Unpost Sale List(s)</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
        
          $query = "SELECT * FROM sale_invoices  WHERE status = 0 ORDER BY id DESC";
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
               
                <th style="border: 1px solid black;">Name</th>
                <th style="border: 1px solid black;">Contact</th>
                <th style="border: 1px solid black;">Reffernce #.</th>
                <th style="border: 1px solid black;">Date</th>
                <th style="border: 1px solid black;">Total</th>
                <th style="border: 1px solid black;">Net Amt.</th>
                <th style="border: 1px solid black;">Rent.</th>
                <th style="border: 1px solid black;">Discount</th>
                <th style="border: 1px solid black;">Added By</th>
                <th style="border: 1px solid black;">Action</th>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            $num = 1;
            while($row = $exe->fetch_assoc())
            {
?>
            <tr style="border: 1px solid black;">
                
                <td style="border: 1px solid black;"><?php 
                echo $row['cust_name'].' ('.$row['cust_id'].')'; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['cust_city']; 
                $num++;?></td>
                <td style="border: 1px solid black;"><?php echo $row['s_ref_num']; ?></td>
                <td style="border: 1px solid black;"><?php $str = $row['s_date'];
                    $date_list = explode("-",$str);
                    echo $date_list[2].'-'.$date_list[1].'-'.$date_list[0];

                ?></td>
                <td style="border: 1px solid black;"><?php echo $row['total'].' Rs/'; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['total']+$row['carrier']- $row['discount'].' Rs/'; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['carrier'].' Rs/'; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['discount'].' Rs/'; ?></td>
                 <td style="border: 1px solid black;"><?php $adder_id = $db->query("SELECT * FROM users WHERE id='".$row['adder_id']."'")->fetch_assoc();
                 echo $adder_id['first_name'].' '.$adder_id['last_name'];
                 ?></td>
                <td style="border: 1px solid black; padding-top: 15px; color:black">
                <a href="edit_unpost_sale.php?unpost_id=<?php echo $row['id'];?>" ><i  title="Edit Sale Invoice" class="fa fa-pencil"  style="font-size:20px; color:black"></i></a>
                <?php 
                if($_SESSION['acc_level']=='1')
                {
                    ?>
               <a ><i title="Post Inv." onclick="post_invoice(<?php echo $row['id']; ?>)" class="fa fa-check" style="font-size:20px; margin-left: 05px; color: black" ></i></a>
                      <a ><i title="Delete Unpost Sale Invoice" onclick="del_invoice(<?php echo $row['id']; ?>)" class="fa fa-trash" style="font-size:20px; margin-left: 05px; color: black" ></i></a>
               <?php 
                }
                ?>
               <a target="_blank" href="prints/sale_gatepass_id.php?post_id=<?php echo $row['id'];?>" ><i  title="Unpost Sale Invoice GatePass" class="fa fa-print"  style="font-size:20px; color:black"></i></a>
               <a target="_blank" href="prints/sale_bill_id.php?post_id=<?php echo $row['id'];?>" ><i  title="Sale Invoice Bill" class="fa fa-money-bill"  style="font-size:20px; color:black"></i></a>
                </td>
              
            </tr>
     <?php     
      $count++;
      } 
}
else
{
  echo "<center><h5>No Unpost Sale Invoice List Found...</h5></center>";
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
 <div class="modal fade" id="del_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><p style="color: black">Ready To Post Invoice?</p></h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body"><p style="color: black"></p>Are You Sure To Want To Post This Sale Inv.?</p></div>
        <div class="modal-footer">
          <button class="btn" type="button" data-dismiss="modal">Cancel</button>
          <form method="POST">
          <input class="btn" type="submit" style="background-color: #4e73df; color: white" value="Done" name="done"/>
          <input type="hidden" id="sub_btn" name="sub_btn" value="">

          </form>
        </div>
      </div>
    </div>
  </div>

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
       setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);
     function post_invoice(del_p_id)
  {
       // $.ajax({
       // url:"backend1.php",
       // type:"POST",
       // data: { del_sal_id: del_p_id
       // },
       // success:function(data){
          
          var myModal = new bootstrap.Modal(document.getElementById("del_modal"), {});
          myModal.show();
          $('#sub_btn').val(del_p_id);
           
       
       
   // });
  }

    function del_invoice(del_sale_inv_id)
  {
    var con = confirm("Are You Sure To Want To Delete Unpost Sale Inv.?");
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
            window.location.replace("manage_unpost_sale_list.php");
           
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
              
                 document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }

  </script>


</body>

</html>
