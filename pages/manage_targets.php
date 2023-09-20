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
             tr th
          {
            width: 23%;
            overflow: hidden;
          }
          tr td
          {
            width: 23%;
            overflow: hidden;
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
@media only screen and (max-width: 500px) {
  .down {
    margin-top: 2px !important;
  }
}
</style>
</head>
<?php 


?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     
      

  
 <a href="set_target.php" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Set Target</b></button>
      </a>
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Target(s)</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
      
        
          $query = "SELECT * FROM targets ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            $count= 1;
            
                        ?>
         <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black;">
            
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Sr #</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Month & Year</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Category</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Name</th>
                 <th style="border: 1px solid black; background-color: #4e73df; color:white">Short Code</th>
                 <th style="border: 1px solid black; background-color: #4e73df; color:white">Qty</th>
                 <th style="border: 1px solid black; background-color: #4e73df; color:white">Rate</th>
                 
                 <th style="border: 1px solid black; background-color: #4e73df; color:white">Action(s)</th>
            </tr>
        </thead>
        <tbody  style="">
            <?php while($row = $exe->fetch_assoc()){
                ?>
            <tr>
          <td style="border: 1px solid black;"><?php echo $count; ?></td>
          <td style="border: 1px solid black;"><?php if($row['month']=='01'){
                      echo 'Jan';
                  }else if($row['month']=='02'){
                      echo 'Feb';
                  }else if($row['month']=='03'){
                      echo 'Mar';
                  }else if($row['month']=='04'){
                      echo 'April';
                  }else if($row['month']=='05'){
                      echo 'May';
                  }else if($row['month']=='06'){
                      echo 'June';
                  }else if($row['month']=='07'){
                      echo 'July';
                  }else if($row['month']=='08'){
                      echo 'Aug';
                  }else if($row['month']=='09'){
                      echo 'Sep';
                  }else if($row['month']=='10'){
                      echo 'Oct';
                  }else if($row['month']=='11'){
                      echo 'Nov';
                  }else if($row['month']=='12'){
                      echo 'Dec';
                  } 
                  echo ' & '.$row['year']; ?> </td>
           <td style="border: 1px solid black;"><?php $cat_name = $db->query("SELECT * FROM product_categories WHERE id='".$row['i_cat']."'")->fetch_assoc();
           echo $cat_name['product_category']; ?></td>
            <td style="border: 1px solid black;"><?php $pro_name = $db->query("SELECT * FROM c_w_codes WHERE id='".$row['pro_name']."'")->fetch_assoc();
           echo $pro_name['pro_name']; ?></td>
             <td style="border: 1px solid black;"><?php echo $pro_name['pro_name_s_code']; ?></td>
             <td style="border: 1px solid black;"><?php echo $row['qty_from'].'-'.$row['qty_to']; ?></td>
             <td style="border: 1px solid black;"><?php echo $row['rate']; ?></td>
             
              <td style="border: 1px solid black; padding-top: 15px; color:black">
                <a href="edit_target.php?id=<?php echo $row['id'];?>" ><i  class="fa fa-pencil"  style="font-size:20px; color:black"></i></a>
            
                </td>
                </tr>
             <?php
             $count++;
            }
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
              
                 //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>


</body>

</html>
