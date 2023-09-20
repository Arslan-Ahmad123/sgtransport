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
     
      

  

        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Product(s) Less Than Min. Stk Level</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
      if(isset($_GET['cat_id']))
      {
        
          $query = "SELECT * FROM products WHERE i_cat = '".$_GET['cat_id']."' ORDER BY id DESC";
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
            
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Category</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Code</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Name</th>
                 <th style="border: 1px solid black; background-color: #4e73df; color:white">Min. Stk Level</th>
                 <th style="border: 1px solid black; background-color: #4e73df; color:white">Existing Stock</th>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            while($row = $exe->fetch_assoc())
            {
                $pur_qty = 0;
            $sale_qty = 0;
            $stk_qty =0;
            $return_qty = 0;
            $pro_id = $row['id'];
                  $stk_count_query = $db->query("SELECT * FROM stk_invoices_products WHERE pro_id='$pro_id'");
            if($stk_count_query->num_rows > 0)
            {
                
              while($rowop = $stk_count_query->fetch_assoc())
              {
                  
                       $stk_qty = $stk_qty + $rowop['pro_qty'];
                       //$total_qty = $total_qty + $rowop['pro_qty'];
                  
              }

            }
            $purchase_count_query = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id='$pro_id'");
            if($purchase_count_query->num_rows > 0)
            {
                
              while($row1 = $purchase_count_query->fetch_assoc())
              {
                  //$pur_query = $db->query("SELECT * FROM purchase_invoices WHERE id= '".$row1['pur_list_id']."'")->fetch_assoc();
                  //if($pur_query['status'] == 1)
                  //{
                       $pur_qty = $pur_qty + $row1['pro_qty'];
                      // $total_qty = $total_qty + $row1['pro_qty'];
                  //}
              }

            }
            $sale_count_query = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if($sale_count_query->num_rows > 0)
            {
              while($row2 = $sale_count_query->fetch_assoc())
              {
                   //$sale_query = $db->query("SELECT * FROM sale_invoices WHERE id= '".$row2['sale_inv_id']."'")->fetch_assoc();
                   //if($sale_query['status'] == 1)
                   //{
                      $sale_qty = $sale_qty + $row2['pro_qty'];
                      //$total_qty = $total_qty - $row2['pro_qty'];
                   //}
              }

            }
            $return_count_query = $db->query("SELECT * FROM return_invoices_products WHERE pro_id='$pro_id'");
            if($return_count_query->num_rows > 0)
            {
              while($row3 = $return_count_query->fetch_assoc())
              {
                   //$return_query = $db->query("SELECT * FROM return_invoices WHERE id= '".$row3['sale_inv_id']."'")->fetch_assoc();
                   //if($return_query['status'] == 1)
                   //{
                      $return_qty = $return_qty + $row3['pro_qty'];
                      //$total_qty = $total_qty + $row3['pro_qty'];
                   //}
              }

            }
            $tot_qty = $stk_qty + $pur_qty-$sale_qty+$return_qty;
            if($row['pro_min_stk']*1 > $tot_qty)
            {
?>
            <tr style="border: 1px solid black;">
                
                <td style="border: 1px solid black;"><?php $cat = $db->query("SELECT product_category FROM product_categories WHERE id='".$row['i_cat']."'")->fetch_assoc(); 
                echo $cat['product_category'];
                ?>
                  
                </td>
             
             
                <td style="border: 1px solid black;"><?php echo $row['pro_code']; ?></td>
                <td style="border: 1px solid black;"><?php echo  $row['pro_name'];?></td>
                <td style="border: 1px solid black;"><?php echo  $row['pro_min_stk'];?></td>
                <td style="border: 1px solid black;"><?php echo  $stk_qty+$pur_qty-$sale_qty+$return_qty;?></td>
              

              
            </tr>
     <?php     
            }
      $count++;
      } 
}
else
{
  echo "<center><h5>No Products Found...</h5></center>";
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
