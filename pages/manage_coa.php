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
     <a href="coa.php" style="text-decoration:none;">
          <button class="btn btn-primary" style="background-color: #4e73df"><b>Charts of Account</b></button>
        </a>
        <div class="panel" style=" margin-top: 20px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> COA List</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
      
        
          $query = "SELECT * FROM transactional_account ORDER BY id DESC";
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
          <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Sr #.</th>

                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Parent Acc.</th>
                      <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Main Acc.</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white">Group Acc.</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Transactional Acc.</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white">Transactional Acc. Code</th>
                
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            $num = 1;
            while($row = $exe->fetch_assoc())
            {
?>
            <tr style="border: 1px solid black;">
              <td style="border: 1px solid black; font-size:12px;"><?php echo $num; ?></td>
              <td style="border: 1px solid black; font-size:12px;"><?php 
              if($row['parent_acc_id']==1){
                echo "Capital";
              }else if($row['parent_acc_id']==2){
                echo "Liability";
              }else if($row['parent_acc_id']==3){
                echo "Asset";
              }else if($row['parent_acc_id']==4){
                echo "Revenue";
              }else if($row['parent_acc_id']==5){
                echo "Expense";
              }
               ?></td>
               <td style="border: 1px solid black; font-size:12px;"><?php 
                    $main_acc_name = $db->query("SELECT main_acc_name FROM main_account WHERE parent_acc_id='".$row['parent_acc_id']."' AND counting_number='".$row['main_acc_number']."'")->fetch_assoc();
                    echo ucfirst($main_acc_name['main_acc_name']);
               ?></td> 
              <td style="border: 1px solid black; font-size:12px;"><?php 
                    $group_acc_name = $db->query("SELECT group_acc_name FROM group_account WHERE parent_acc_id='".$row['parent_acc_id']."' AND main_account_id = '".$row['main_acc_number']."' AND counting_number='".$row['group_acc_number']."'")->fetch_assoc();
                    echo ucfirst($group_acc_name['group_acc_name']);
               ?></td>
              <td style="border: 1px solid black; font-size:12px;"><?php 
                    
                    echo ucfirst($row['transactional_acc_name']);
               ?></td>
              <td style="border: 1px solid black; font-size:12px;"><?php 
                    
                    echo $row['transactional_acc_code'];
               ?></td>
            </tr>
     <?php     
      $num++;
      } 
}
else
{
  echo "<center><h5>No Chart of Accounts Found...</h5></center>";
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
