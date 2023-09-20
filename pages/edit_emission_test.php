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
    $emission_test       = trim($_POST['emission_test']) ?? null;
    $emission_test_file  = trim($_POST['emission_test_file']) ?? null;
    $emission_test_exp_date  = trim($_POST['emission_test_exp_date']) ?? null;
    $emission_test_exp_date_new  = trim($_POST['emission_test_exp_date_new']) ?? null;
    $emission_test_amt  = trim($_POST['emission_test_amt']) ?? null;
    if (($_FILES['emission_test_file']['name']!="")){
    // Where the file is going to be stored
    	$target_dir = "certificates/";
    	$file = $_FILES['emission_test_file']['name'];
    	$path = pathinfo($file);
    	$filename = $path['filename'];
    	$ext = $path['extension'];
    	$temp_name = $_FILES['emission_test_file']['tmp_name'];
    	$new_file_name=uniqid(rand(), true).$filename.'.'.$ext;
    	$emission_test_file=$new_file_name;
    	$path_filename_ext = $target_dir.$new_file_name;
        move_uploaded_file($temp_name,$path_filename_ext);
    }
    if($db->query("UPDATE vehicle_registration SET emission_test='$emission_test',emission_test_file='$emission_test_file',emission_test_exp_date='$emission_test_exp_date',emission_test_exp_date_new='$emission_test_exp_date_new',emission_test_amt='$emission_test_amt' WHERE id='$edit_id'"))
    {
        $last_token_id=$db->query("SELECT * FROM vehicle_emission_test WHERE v_coa='$v_code' ORDER BY id DESC LIMIT 1")->fetch_assoc();
        $last_id=$last_token_id['id'];
        $db->query("UPDATE vehicle_emission_test SET emission_test='$emission_test',	emission_test_file='$emission_test_file',emission_test_exp_date='$emission_test_exp_date',emission_test_exp_date_new='$emission_test_exp_date_new',emission_test_amt='$emission_test_amt' WHERE id='$last_id'");
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Emission Test Has Been Updated Successfully.</b>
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
    <a href="manage_emission_test" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Emission Test</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Emission Test</b></h3>
          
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
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" value="<?php echo $v_reg['coa_num']; ?>" type="hidden" required>
                </div>
              </div>

                <div class="form-group row text-left text-primary">
                    <div class="col-sm-3" style="padding-top: 5px;">
                        <b style="color:black;"> Emission Test :</b>
                    </div>
                    <div class="col-sm-5">
                        <select class='form-control' name='emission_test' id="emission_test" style="margin-left:;" required>
                                <option value="">Select Option</option>
                                <option value="1" <?php if($v_reg['emission_test']==1) { echo "selected";} ?> style="color: black">Fit</option>
                                <option value="2" <?php if($v_reg['emission_test']==2) { echo "selected";} ?> style="color: black">Unfit</option>
                        </select>
                        <input class="form-control" type="file" id="emission_test_file"  name="emission_test_file" onchange="checkFileType(event)">
                        <p id="file-error" style="margin-left:10px;margin-top:5px;color:red;display:none;fnot-size:12px">Please change your file type to pdf or docx</p>
                    </div>
                </div>
                <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date Previous <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="emission_test_exp_date"  name="emission_test_exp_date" value="<?php echo $v_reg['emission_test_exp_date']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Expiry Date New <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="date" id="emission_test_exp_date_new"  name="emission_test_exp_date_new" value="<?php echo $v_reg['emission_test_exp_date_new']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" type="number" id="emission_test_amt"  name="emission_test_amt" value="<?php echo $v_reg['emission_test_amt']; ?>" required>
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
        var route_permit_ids=[];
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
    $(function() {
      $("#route_permit").change(function(event) {
          var new_id=event.target.value;
          if(route_permit_ids.indexOf(new_id)=='-1' && new_id!='') {
            route_permit_ids.push(new_id);
             $.ajax({
                 url:"backend.php",
                 type:'POST',
                 data:{
                     route_permit_id:new_id
                 },
                 dataType:'json',
                 success:function(data) {
                     
                 $("#route_permit_div").append(data[0]);
             }   
          });
        }
        
      });
    });
    function removeRoute(event,id) {
      event.target.closest("#route-id").remove();
      route_permit_ids = route_permit_ids.filter(item => item != id)
    }

</script>      

