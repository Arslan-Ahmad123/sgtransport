<?php
include'../includes/connection.php';
include'../includes/sidebar.php';
if($_SESSION['acc_level'] =='3')
{
  ?>
             <script type="text/javascript">
                    //var conf = confirm("You are not allowed to access edit page...!");
                    //if(conf){                      
                      window.location = "index";
                    //}
            </script>
            <?php
}
?>


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

   <div class="panel" style="margin-top: 0px">
          <?php 
        if(isset($_POST['done']))
  {
      
    $pro_type = $_POST['pro_type'];
    $pro_code = $_POST['pro_code'];
    $pro_detail = $_POST['pro_detail'];
    $unit = $_POST['unit'];
    $pro_pur_rate  = $_POST['pro_pur_rate'];
    $pro_sale_rate = strtolower($_POST['pro_sale_rate']);
    $created_by = $_SESSION['MEMBER_ID'];
    $created_date = date("Y-m-d");
    if($db->query("INSERT INTO products(product_type, product_code, product_detail, product_unit, product_pur_rate, product_sale_rate, created_by, created_date) VALUES ('$pro_type','$pro_code','$pro_detail','$unit','$pro_pur_rate','$pro_sale_rate','$created_by','$created_date')"))
    {
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Product Has Been Registered Successfully.</b>
                  </div></div>';
                  echo '<br/>';
    }
    else
    {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Product Not Allowed.</b>
                  </div></div>';
                  echo '<br/>';
    }
 
  }
    ?>
    <a href="manage_products" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Product(s)</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Product(s) Registration</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
      

            <form role="form" method="post">
              <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />
            
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Product Title:</b>
                </div>
                <div class="col-sm-5">
                  <select class='form-control' name='pro_type' id="pro_type" onchange="select_code()" required>
                    <option value="">Select Product Type</option>
                    <?php
                    	$pro_cat = $db->query("SELECT id,product_type FROM product_type");
                    
                        if($pro_cat->num_rows>0){
                          while($row = $pro_cat->fetch_assoc()){
                    
                    ?>
                    <option value="<?php echo $row['id']; ?>" style="color: black"><?php echo ucfirst($row['product_type']); ?></option>
                    <?php
                        }
                      }
                    ?>
                    
                  </select>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Product Code:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Prodcut Code" name="pro_code" id="pro_code" readonly>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Product Detail:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Product Detail" name="pro_detail"  required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Unit:</b>
                </div>
                <div class="col-sm-5">
                  <select class='form-control' name='unit' required>
                  <option value="">Select Unit</option>
                  <?php
                    	$pro_unit = $db->query("SELECT id,product_unit FROM product_unit");
                    
                        if($pro_unit->num_rows>0){
                          while($row = $pro_unit->fetch_assoc()){
                    
                    ?>
                    <option value="<?php echo $row['id']; ?>" style="color: black"><?php echo ucfirst($row['product_unit']); ?></option>
                    <?php
                        }
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Product Purchase Rate:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Product Pruchase Rate"  name="pro_pur_rate"  required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Product Sale Rate:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Product Sale Rate" name="pro_sale_rate"  required>
                </div>
              </div>
              <hr>

                <button type="submit" name="done" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Register</b></button>    
              </form>  
            </div>
          </div>  


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">  
        setTimeout(function(){
           $("#failed_msg").fadeOut(3000);
          }, 2000);

        setTimeout(function(){
           $("#success_msg").fadeOut(3000);
          }, 2000);
                        
    function select_code(){
        
    var cat_id = document.getElementById("pro_type").value;
    
        $.ajax({
          url: 'backend2.php',
          type: 'post',
          data: {
            cat_id : cat_id
          },
          success: function(data) {
              
           document.getElementById("pro_code").value=cat_id+"-"+data;

          }
        });
            
        }
</script>      

<?php
include'../includes/footer.php';
?>

