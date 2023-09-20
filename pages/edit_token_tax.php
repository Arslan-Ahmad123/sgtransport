<?php
include'../includes/connection.php';
include'../includes/sidebar.php';
// if($_SESSION['acc_level'] !='1')
// {
  ?>
             <script type="text/javascript">
                    //var conf = confirm("You are not allowed to access edit page...!");
                    //if(conf){                      
                    //   window.location = "index";
                    //}
            </script>
            <?php
// }
?>


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

   <div class="panel" style="margin-top: 0px">
        <?php 
        $edit_id=$_POST['edit_id'];
        $v_reg=$db->query("SELECT * FROM vehicle_registration WHERE id='$edit_id'")->fetch_assoc();
        if(isset($_POST['donee']))
  {
      
    $v_code              = trim($_POST['vehicle_code']);
    $edit_id             = trim($_POST['edit_id']);
    $token_tax           = trim($_POST['token_tax']) ?? null;
    $token_tax_date      = trim($_POST['token_tax_date']) ?? null;
    $token_tax_date_new = trim($_POST['token_tax_date_new']);
    $token_tax_amt = trim($_POST['token_tax_amt']);
    if($db->query("UPDATE vehicle_registration SET token_tax='$token_tax',token_tax_date='$token_tax_date',token_tax_date_new='$token_tax_date_new',token_tax_amt='$token_tax_amt' WHERE id='$edit_id'"))
    {
    $last_token_id=$db->query("SELECT * FROM vehicle_token_tax WHERE v_coa='$v_code' ORDER BY id DESC LIMIT 1")->fetch_assoc();
    $last_id=$last_token_id['id'];
    $db->query("UPDATE vehicle_token_tax SET v_coa='$v_code',token_tax='$token_tax',token_tax_date='$token_tax_date',token_tax_date_new='$token_tax_date_new',token_tax_amt='$token_tax_amt' WHERE id='$last_id'");
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Token tax Has Been Updated Successfully.</b>
                  </div></div>';
                  echo '<br/>';
        $v_reg=$db->query("SELECT * FROM vehicle_registration WHERE id='$edit_id'")->fetch_assoc();
    }
    else
    {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
                  echo '<br/>';
    }
 
  }
    ?>
    <a href="manage_token_tax" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Token Tax</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Token Tax</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
      

            <form role="form" method="post">
              <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />
              <input type="hidden" name="edit_id" value="<?php echo $v_reg['id']; ?>" />
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                  <b style="color:black;"> Vehicle No. <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input id="vehicle_no" name="vehicle_no" type="text" placeholder="Search Vehicle No." class="form-control" value="<?php echo $v_reg['coa_detail']; ?>" required readonly>
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" value="<?php
                    echo $v_reg['coa_num'];
                    ?>" type="hidden" required>
                </div>
              </div>

              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                  <b style="color:black;">Token Tax <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="text" placeholder="Token tax" id="token_tax" name="token_tax"  value="<?php echo $v_reg['token_tax']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date Previous <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="token_tax_date"  name="token_tax_date" value="<?= $v_reg['token_tax_date'] ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date New <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="token_tax_date_new"  name="token_tax_date_new" value="<?= $v_reg['token_tax_date_new'] ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="number" id="token_tax_amt"  name="token_tax_amt" value="<?= $v_reg['token_tax_amt'] ?>" required>
                </div>
              </div>
              

                <button type="submit" name="donee" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Update</b></button>    
              </form>  
            </div>
          </div>  
          <?php
  include '../includes/footer.php';
  ?>


<!--   Core JS Files   -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<!-- jQuery UI library -->
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
<script type="text/javascript">  
        setTimeout(function(){
           $("#failed_msg").fadeOut(3000);
          }, 2000);
        setTimeout(function(){
           $("#success_msg").fadeOut(3000);
          }, 2000);
    $(function() {
        $("#vehicle_no").autocomplete({
            source: "search_vehicle_code.php",
            select: function( event, ui ) {
                event.preventDefault();
                var id = ui.item.id;
                $.ajax({
                    url: "backend.php",
                    type: 'post',
                    
                    data: {
                      v_r_coa_num:id,
                    },
                    dataType: 'json',
                    success: function(data, status) {
                        $("#vehicle_no").val(data['coa_detail']);
                        $("#vehicle_code").val(data['coa_num']);
                    }
            
                });
            }
        });
    });

</script>      

