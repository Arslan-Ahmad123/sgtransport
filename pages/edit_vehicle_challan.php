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
        $v_reg=$db->query("SELECT * FROM vehicle_challan WHERE id='$edit_id'")->fetch_assoc();
        if(isset($_POST['donee']))
        {
              
            $v_code              = trim($_POST['vehicle_code']);
            $edit_id             = trim($_POST['edit_id']);
            $challan_date = trim($_POST['challan_date']);
            $challan_amt = trim($_POST['challan_amt']);
            $driver = trim($_POST['driver']);
            if($db->query("UPDATE vehicle_challan SET date='$challan_date',amt='$challan_amt',driver='$driver' WHERE id='$edit_id'"))
            {
                $last_token_id=$db->query("SELECT * FROM vehicle_all_challan WHERE v_coa='$v_code' ORDER BY id DESC LIMIT 1")->fetch_assoc();
                $last_id=$last_token_id['id'];
                $db->query("UPDATE vehicle_all_challan SET date='$challan_date',amt='$challan_amt',driver='$driver' WHERE id='$last_id'");
              echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                              <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                              <strong>Success...!</strong> <b>Challan Has Been Updated Successfully.</b>
                          </div></div>';
                          echo '<br/>';
                $v_reg=$db->query("SELECT * FROM vehicle_challan WHERE id='$edit_id'")->fetch_assoc();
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
    <a href="manage_vehicle_challan" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Challan</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Challan</b></h3>
          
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
                <?php
                $acc_num=$v_reg['v_num'];
                $v_reg1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='$acc_num'")->fetch_assoc();
                ?>
                  <input id="vehicle_no" name="vehicle_no" type="text" placeholder="Search Vehicle No." class="form-control" value="<?php echo $v_reg1['coa_detail']; ?>" required readonly>
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $v_reg1['coa_num']; ?>" required>
                </div>
            </div>
            <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                  <b style="color:black;"> Driver <span style="color:red;">*</span>:</b>
                </div>
                <?php
                $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$v_reg1['driver_name']."'")->fetch_assoc();
                if(!isset($query1['transactional_acc_name'])) {
                    $driver_name=$v_reg1['driver_name'];
                } else {
                    $driver_name=$query1['transactional_acc_name'];
                }
                ?>
                <div class="col-sm-5">
                  <input id="driver" name="driver" type="text" placeholder="Search Driver" value="<?php echo $v_reg['driver']; ?>" class="form-control">
                </div>
              </div>

              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Challan Date <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Challan Date" name="challan_date" type="date" value="<?php echo $v_reg['date']?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="number" id="challan_amt"  name="challan_amt" value="<?php echo $v_reg['amt']?>" required>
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

