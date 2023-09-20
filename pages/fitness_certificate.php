<?php
include'../includes/connection.php';
include'../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='7' || $_SESSION['acc_level']=='8') {
?>


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

   <div class="panel" style="margin-top: 0px">
          <?php 
        if(isset($_POST['donee']))
  {
      
    $vehicle_code = trim($_POST['vehicle_code']);
    $fitness_c = trim($_POST['fitness_c'])??'';
    $fitness_c_file = trim($_POST['fitness_c_file'])??'';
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
    $created_at=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    if($db->query("UPDATE vehicle_registration SET fitness_c='$fitness_c',fitness_c_file='$fitness_c_file',fitness_c_exp_date='$fitness_c_exp_date',fitness_c_exp_date_new='$fitness_c_exp_date_new',fitness_c_amt='$fitness_c_amt' WHERE coa_num='$vehicle_code'"))
    {
        $db->query("INSERT INTO vehicle_fitness_c(v_coa,fitness_c,fitness_c_file,fitness_c_exp_date,fitness_c_exp_date_new,fitness_c_amt,created_at,created_by) values('$vehicle_code','$fitness_c','$fitness_c_file','$fitness_c_exp_date','$fitness_c_exp_date_new','$fitness_c_amt','$created_at','$created_by')");
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Fitness Certificate Has Been Registered Successfully.</b>
                  </div></div>';
                  echo '<br/>';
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
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                  <b style="color:black;"> Vehicle No. <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input id="vehicle_no" name="vehicle_no" type="text" placeholder="Search Vehicle No." class="form-control" required>
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" type="hidden" required>
                </div>
              </div>

              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Fitness Certificate:</b>
                </div>
                <div class="col-sm-5">
                    <select class='form-control' name='fitness_c' id="fitness_c" style="margin-left:;" required>
                            <option value="">Select Option</option>
                            <option value="1" style="color: black">Fit</option>
                            <option value="2" style="color: black">Unfit</option>
                    </select>
                  <input class="form-control" type="file" id="fitness_c_file"  name="fitness_c_file" onchange="checkFileType(event)" >
                  <p id="file-error" style="margin-left:10px;margin-top:5px;color:red;display:none;fnot-size:12px">Please change your file type to pdf or docx</p>
                  
                  <!--<p id="cnic-error" style="display:none;margin-bottom:0 !important;font-size:12px;color:red !important;">Please write proper cnic like 12345-1234567-1</p>-->
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date Previous <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="fitness_c_exp_date"  name="fitness_c_exp_date" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date New <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="fitness_c_exp_date_new"  name="fitness_c_exp_date_new" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="number" id="fitness_c_amt"  name="fitness_c_amt" required>
                </div>
              </div>
              

                <button type="submit" name="donee" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Register</b></button>    
              </form>  
            </div>
          </div>  
          <?php
}else{
    ?>
  <script type="text/javascript">
    window.location = "index";
  </script>
    <?php
}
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

