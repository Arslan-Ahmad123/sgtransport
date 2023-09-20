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
      
    $v_code             = trim($_POST['vehicle_code']);
    $edit_id             = trim($_POST['edit_id']);
    $route_permit        = [];
    for($j=0;$j<count($_POST['route_permit_id']);$j++) {
        $route_permit_id=$_POST['route_permit_id'][$j];
        $route_permit_date=$_POST['route_permit_date'][$j];
        $route_permit_date_new=$_POST['route_permit_date_new'][$j];
        $route_permit_amt=$_POST['route_permit_amt'][$j];
        $new_route_permit="$route_permit_id--$route_permit_date--$route_permit_date_new--$route_permit_amt";
        $route_permit[]=$new_route_permit;
    }
    $route_permit=implode(',',$route_permit);
    if($db->query("UPDATE vehicle_registration SET route_permit='$route_permit' WHERE id='$edit_id'"))
    {
        $last_token_id=$db->query("SELECT * FROM vehicle_route_permit WHERE v_coa='$v_code' ORDER BY id DESC LIMIT 1")->fetch_assoc();
        $last_id=$last_token_id['id'];
        $db->query("UPDATE vehicle_route_permit SET route_permit='$route_permit' WHERE id='$last_id'");
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Route Permit Has Been Updated Successfully.</b>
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
    <a href="manage_route_permit" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Route Permit</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Route Permit</b></h3>
          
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
                        <b style="color:black;"> Route Permit. <span style="color:red;">*</span>:</b>
                    </div>
                    <div class="col-sm-5" id="route_permit_div">
                      <select class='form-control' name='route_permit[]' id="route_permit" style="margin-left:;">
                                <option value="">Select Option</option>
                                <?php
                                $routes_array=explode(',',$v_reg['route_permit']);
                                $vehicle_route=$db->query("SELECT * FROM vehicle_route");
                                if($vehicle_route->num_rows>0) {
                                    while($v_r_row=$vehicle_route->fetch_assoc()) {
                                        ?>
                                        <option value="<?= $v_r_row['id'] ?>" <?php
                                        
                                        foreach($routes_array as $route) {
                                            if($route==$v_r_row['id']) {
                                                echo "selected";
                                            }
                                        }
                                        
                                        ?>><?= $v_r_row['v_route'] ?></option>
                                        <?php
                                    }
                                }
                                
                                
                                ?>
                        </select>
                        <?php
                        $route_permit=explode(',',$v_reg["route_permit"]);
                        $new_ids=[];
                        for($i=0;$i<count($route_permit);$i++) {
                            $route_permit_data=explode("--",$route_permit[$i]);
                            $new_ids[]=$route_permit_data[0];
                            $route_row=$db->query("SELECT * FROM vehicle_route WHERE id='".$route_permit_data[0]."'")->fetch_assoc();
                        ?>
                        
                        
                        
                        
                        <div class="row justify-content-between align-items-center p-0 m-0 mt-2" id="route-id">
            	           <div class="col-5 p-0">
                                <b style="color:black;">Route <span style="color:red;">*</span>:</b>
                            </div>
                            <div class="col-5 p-0">
                                <input type="text" value="<?= $route_row['v_route'] ?>" class="form-control" name="route_permit_value[]" readonly>
                                <input type="hidden" name="route_permit_id[]" value="<?= $route_permit_data[0] ?>" class="form-control" readonly>
                            </div>
                            <div class="col-2 p-0" style="display:flex;justify-content:center;align-items:center;">
                                <i title="Remove Route" class="fa fa-remove" style="font-size:20px; color:red;cursor:pointer;" onClick="removeRoute(event,'.$route_permit_data[0].')"></i>
                            </div>
                            <div class="col-5 p-0 mt-1">
                                <b style="color:black;">Expiry Date Previous <span style="color:red;">*</span>:</b>
                            </div>
                            <div class="col-5 p-0 mt-1">
                                <input type="date" name="route_permit_date[]" value="<?= $route_permit_data[1] ?>" class="form-control" required>
                            </div>
                            <div class="col-2 p-0 mt-1">
                                
                            </div>
                            <div class="col-5 p-0 mt-1">
                                <b style="color:black;">Expiry Date New <span style="color:red;">*</span>:</b>
                            </div>
                            <div class="col-5 p-0 mt-1">
                                <input type="date" name="route_permit_date_new[]" value="<?= $route_permit_data[2] ?>" class="form-control" required>
                            </div>
                            <div class="col-2 p-0 mt-1">
                                
                            </div>
                            <div class="col-5 p-0 mt-1">
                                <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                            </div>
                            <div class="col-5 p-0 mt-1">
                                <input type="number" name="route_permit_amt[]" class="form-control" value="<?= $route_permit_data[3] ?>" required>
                            </div>
                            <div class="col-2 p-0 mt-1">
                                
                            </div>
                        </div>
                        
                        
                        
                        <?php
                        }
                        
                        ?>
                        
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
        var route_permit_ids=<?php echo json_encode($new_ids); ?>;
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

