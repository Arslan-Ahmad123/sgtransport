<?php
include'../includes/connection.php';
include'../includes/sidebar.php';
// if($_SESSION['acc_level'] !='1')
// {
  ?>
             <script type="text/javascript">
                    //var conf = confirm("You are not allowed to access edit page...!");
                    //if(conf){                      
                      //window.location = "index";
                    //}
            </script>
            <?php
//}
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
    $fitness_c = trim($_POST['fitness_c']);
    $fitness_c_file = trim($_POST['fitness_c_file']);
    $fitness_c_exp_date = trim($_POST['fitness_c_exp_date']);
    $fitness_c_exp_date_new = trim($_POST['fitness_c_exp_date_new']);
    $fitness_c_amt = trim($_POST['fitness_c_amt']);
    //   file store code start
    if (($_FILES['fitness_c_file']['name']!="")){
    // Where the file is going to be stored
    	$target_dir = "certificates/";
    	$file = $_FILES['fitness_c_file']['name'];
    	$path = pathinfo($file);
    	$filename = $path['filename'];
    	$ext = $path['extension'];
    	$temp_name = $_FILES['fitness_c_file']['tmp_name'];
    	$new_file_name=uniqid(rand(), true).$filename.'.'.$ext;
    	$fitness_c_file=$new_file_name;
    	$path_filename_ext = $target_dir.$new_file_name;
        
        move_uploaded_file($temp_name,$path_filename_ext);
    }
    if($db->query("UPDATE vehicle_registration SET fitness_c='$fitness_c',fitness_c_file='$fitness_c_file',fitness_c_exp_date='$fitness_c_exp_date',fitness_c_exp_date_new='$fitness_c_exp_date_new',fitness_c_amt='$fitness_c_amt' WHERE id='$edit_id'"))
    {
        $last_token_id=$db->query("SELECT * FROM vehicle_fitness_c WHERE v_coa='$v_code' ORDER BY id DESC LIMIT 1")->fetch_assoc();
        $last_id=$last_token_id['id'];
        $db->query("UPDATE vehicle_fitness_c SET fitness_c='$fitness_c',fitness_c_file='$fitness_c_file',fitness_c_exp_date='$fitness_c_exp_date',fitness_c_exp_date_new='$fitness_c_exp_date_new',fitness_c_amt='$fitness_c_amt' WHERE id='$last_id'");
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Fitness Certificate Has Been Updated Successfully.</b>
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
    <a href="manage_fitness_certificate" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Fitness Certificate</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Fitness Certificate</b></h3>
          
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
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" value="<?php echo $v_reg['coa_num'];?>" type="hidden" required>
                </div>
              </div>

              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Fitness Certificate :</b>
                </div>
                <div class="col-sm-5">
                    <select class='form-control' name='fitness_c' id="fitness_c" style="margin-left:;" required>
                            <option value="">Select Option</option>
                            <option value="1" <?php if($v_reg['fitness_c']==1) { echo "selected";} ?> style="color: black">Fit</option>
                            <option value="2" <?php if($v_reg['fitness_c']==2) { echo "selected";} ?> style="color: black">Unfit</option>
                    </select>
                  <input class="form-control" type="file" id="fitness_c_file"  name="fitness_c_file" onchange="checkFileType(event)">
                  <p id="file-error" style="margin-left:10px;margin-top:5px;color:red;display:none;fnot-size:12px">Please change your file type to pdf or docx</p>
                  <!--<p id="cnic-error" style="display:none;margin-bottom:0 !important;font-size:12px;color:red !important;">Please write proper cnic like 12345-1234567-1</p>-->
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date Previous <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="fitness_c_exp_date"  name="fitness_c_exp_date" value="<?php echo $v_reg['fitness_c_exp_date']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date New <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="fitness_c_exp_date_new"  name="fitness_c_exp_date_new" value="<?php echo $v_reg['fitness_c_exp_date_new']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="number" id="fitness_c_amt"  name="fitness_c_amt" value="<?php echo $v_reg['fitness_c_amt']; ?>" required>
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
    function checkFileType(event) {
        var type=getExtension(event.target.value);
        if(type!='pdf' && type!='docx' ) {
            console.log("please change your file type to pdf or docx");
            var para1=event.target.nextElementSibling;
            para1.style.display='block'
            // event.target.NextSibling.show();
            setTimeout(function(){
                para1.style.display='none';
            },2000)
            event.target.value='';
        } 
    }
    function getExtension(filename) {
        var parts = filename.split('.');
        return parts[parts.length - 1];
    }

</script>      

