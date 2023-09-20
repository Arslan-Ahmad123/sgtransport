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
$(document).ready(function(){
  $("#main-flip").click(function(){
    $("#demoo").slideToggle("slow");
  });
  $("#main-flip1").click(function(){
    $("#demoo1").slideToggle("slow");
  });
    $("#main-flip2").click(function(){
    $("#demoo2").slideToggle("slow");
  });
      $("#main-flip3").click(function(){
    $("#demoo3").slideToggle("slow");
  });
        $("#main-flip4").click(function(){
    $("#demoo4").slideToggle("slow");
  });
});


function arrow(e)
{
	
	if(e.classList.contains("fa-angle-down"))
	{
		e.classList.remove("fa-angle-down");
		e.classList.add("fa-angle-up");
    }
	else
	{
		e.classList.remove("fa-angle-up");
        e.classList.add("fa-angle-down");

	}

}
</script>
<style type="text/css">

  
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
             tr th
          {
            width: 20%;
            overflow: hidden;
          }
          tr td
          {
            width: 20%;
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
              .zoom:hover {
 box-shadow: 0 0 0px 0 rgba(0,0,0,0.1);
transform: translateY(-5px);
transition: 0.4s ease;

}
</style>
</head>
<?php 


?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     
   

    <a href="add_product.php" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Add Product(s)</b></button>
      </a>

        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Product Categories</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px;">
              	
          	
	<div class="row">
      <?php 
        
          $query = "SELECT * FROM product_categories";
          $exe1 = $db->query($query);
          if($exe1->num_rows > 0)
          { 
              while($roww = $exe1->fetch_assoc())
              {
            ?>

			<div class="col-lg-6 col-md-6">
		
				<a href="min_stk.php?cat_id=<?php echo $roww['id']?>" style="text-decoration: none">
					<div class="col-lg-12 col-md-12 mb-3 zoom">
						<div class="card shadow h-50 py-2" style="border-radius:08px">
							<div class="card-body" >
								<div class="row no-gutters align-items-center" style="margin-top:-5px">
									<div class="col mr-0">
										<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><?php echo '<h6><b>'.$roww['product_category'].'</b></h6>'; ?></div>
										<div class="h6 mb-0 font-weight-bold text-gray-800" >
										
										</div>
									</div>
									<div class="col-auto">
										<span class="badge" style="background-color:#4e73df; margin-top:0px; color:white; font-weight:bold;padding:8px"><b style="font-size:17px;">
										              <?php 
		$query = "SELECT * FROM products WHERE i_cat='".$roww['id']."'";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            
            $count= 0;
                      
            while($row = $exe->fetch_assoc())
          {
            $pur_qty = 0;
            $sale_qty = 0;
            $return_qty = 0;
            $stk_qty = 0;
            $tot_qty = 0;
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
                       $pur_qty = $pur_qty + $row1['pro_qty']*1;
                       
                  //}
              }
            }
            $sale_count_query = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if($sale_count_query->num_rows > 0)
            {
              while($row2 = $sale_count_query->fetch_assoc())
              {
                  // $sale_query = $db->query("SELECT * FROM sale_invoices WHERE id= '".$row2['sale_inv_id']."'")->fetch_assoc();
                   //if($sale_query['status'] == 1)
                   //{
                      $sale_qty = $sale_qty + $row2['pro_qty']*1;
                    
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
                      $return_qty = $return_qty + $row3['pro_qty']*1;
                     
                   //}
              }

            }
    
           $tot_qty = $stk_qty + $pur_qty - $sale_qty + $return_qty; 
          
            if($row['pro_min_stk']*1 > $tot_qty*1)
            {
                $count++;
            }
          }
          echo $count;  
        }
        ?>
										</b></span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
</div>
</div>
</div>



			<?php
              }
      
}
else
{
  echo "<center><h5>No Products Found...</h5></center>";
}
      ?>
      	

</div>
        </tbody>
   
    </table>
      
      </div>
  </div>
 
    
      </div>
  

  </div>

<?php
include'../includes/footer.php';
?>
</body>
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript">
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
</html>
