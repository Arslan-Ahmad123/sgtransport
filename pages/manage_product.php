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
     
   

    <a href="add_product" style="text-decoration:none;">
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
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
              while($row = $exe->fetch_assoc())
              {
            ?>

			<div class="col-lg-6 col-md-6">
		
				<a href="manage_products?cat_id=<?php echo $row['id']?>" style="text-decoration: none">
					<div class="col-lg-12 col-md-12 mb-3 zoom">
						<div class="card shadow h-50 py-2" style="border-radius:08px">
							<div class="card-body" >
								<div class="row no-gutters align-items-center" style="margin-top:-5px">
									<div class="col mr-0">
										<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><?php echo '<h6><b>'.$row['product_category'].'</b></h6>'; ?></div>
										<div class="h6 mb-0 font-weight-bold text-gray-800" >
											<?php 
											$query = "SELECT COUNT(*) FROM products WHERE i_cat='".$row['id']."'";
											$result = mysqli_query($db, $query) or die(mysqli_error($db));
											while ($row = mysqli_fetch_array($result)) {
												echo "$row[0]";
											}
											?> Product(s)
										</div>
									</div>
									<div class="col-auto">
										<i class="fab fa-product-hunt fa-2x text-dark-300"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</a>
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
  <div class="modal fade" id="del_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><p style="color: black">Ready To Delete Product?</p></h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body"><p style="color: black"></p>Are You Sure To Want To Delete This Product?</p></div>
        <div class="modal-footer">
          <button class="btn" type="button" data-dismiss="modal">Cancel</button>
          <button class="btn" style="background-color: #4e73df; color: white" onclick="delete_product_record(<?php echo $_SESSION['del_p_id']; ?>)" ><b>Done</b></button>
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
        function delete_product(del_p_id)
  {
       $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_p_id: del_p_id
       },
       success:function(data){
            
          var myModal = new bootstrap.Modal(document.getElementById("del_modal"), {});
          myModal.show();
           
       }
       
   });
  }
function delete_product_record(id)
{
   $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_product_record: id
       },
       success:function(data){
      
          window.location.replace('manage_products');
                

           
       }
       
   });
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
              
                 //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>


</body>

</html>
