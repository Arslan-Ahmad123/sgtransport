<?php
include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='7' || $_SESSION['acc_level']=='8') {
    
    
    // checking for duplicate entry
    // $query1="SELECT id, coa_detail FROM vehicle_registration WHERE coa_detail IN ( SELECT coa_detail FROM vehicle_registration GROUP BY coa_detail HAVING COUNT(id) > 1)";
    
    // $data1=$db->query($query1);
    // if($data1->num_rows>0) {
    //     while($row=$data1->fetch_assoc()) {
    //         print_r($row);
    //         echo "</br>";
    //     }
    // }
    // die();
    
?>


<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />
  <link href="assets/demo/demo.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="../css/jquery-ui.css">
  <script src="../js/bootstrap.min.js"></script>
  <style>

  </style>
</head>
<div class="panel" style="margin-top: 0px">
  <?php
  if (isset($_POST['done'])) {
      $owner = trim($_POST['v_owner']);
      if($owner=='Contracted') {
        $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='3' && group_acc_number='2' && main_acc_number='2'");
    	$bank_account_num    = "3-2-2-".$emp_count->num_rows + 1;
    	$counting_number = $emp_count->num_rows + 1;  
      } else if($owner=='Sami Goods') {
        $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='3' && group_acc_number='1' && main_acc_number='2'");
    	$bank_account_num    = "3-2-1-".$emp_count->num_rows + 1;
    	$counting_number = $emp_count->num_rows + 1; 
      } else if($owner=='Spot on time') {
        $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='3' && group_acc_number='4' && main_acc_number='2'");
    	$bank_account_num    = "3-2-4-".$emp_count->num_rows + 1;
    	$counting_number = $emp_count->num_rows + 1;
      }
    //$bank_account_num    = trim($_POST['bank_account_num']);
     $bank_account_detail = trim($_POST['vehicle_no']);
    $verify_acc = $db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='$bank_account_num'");
    // if ($verify_acc->num_rows > 0) {
    
      
      

    // $bank_account_num    = trim($_POST['bank_account_num']);
    // $verify_acc = $db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='$bank_account_num'");
    // if ($verify_acc->num_rows > 0) {
        
    //   $bank_account_num    = trim($_POST['bank_account_num']) ?? null;
    //   $bank_account_detail = trim($_POST['bank_account_detail']) ?? null;
      $v_company           = trim($_POST['v_company']);
      $v_size              = trim($_POST['v_size']);
      $model               = trim(strtolower($_POST['model']));
      $engine_no           = trim($_POST['eng_no']);
      $chassis_no          = trim($_POST['chassis_no']) ?? null;
    //   $token_tax           = trim($_POST['token_tax']) ?? null;
    //   $token_tax_date      = trim($_POST['token_tax_date']) ?? null;
    //   $route_permit        = [];
    //   $fitness_c           = trim($_POST['fitness_c']) ?? null;
    //   $fitness_c_file      = trim($_POST['fitness_c_file']) ?? null;
    //   $fitness_c_exp_date  = trim($_POST['fitness_c_exp_date']) ?? null;
    //   $emission_test       = trim($_POST['emission_test']) ?? null;
    //   $emission_test_file  = trim($_POST['emission_test_file']) ?? null;
    //   $emission_test_exp_date  = trim($_POST['emission_test_exp_date']) ?? null;
      $driver_name         = trim($_POST['driver_coa']);
      if($driver_name=='') {
          $driver_name=$_POST['driver_name'];
      }
      $driver_no         = trim($_POST['driver_no']) ?? null;
      $created_by             = trim($_SESSION['MEMBER_ID']);
      $created_at             = date("Y-m-d");
      
    //   for($i=0;$i<count($_POST['route_permit']);$i++) {
    //     $route_permit[]=$_POST['route_permit'][$i];
    // }
    //   $route_permit=implode(",",$route_permit);
      
    // for($j=0;$j<count($_POST['route_permit_id']);$j++) {
    //     $route_permit_id=$_POST['route_permit_id'][$j];
    //     $route_permit_date=$_POST['route_permit_date'][$j];
    //     $new_route_permit="$route_permit_id--$route_permit_date";
    //     $route_permit[]=$new_route_permit;
    // }
    //     $route_permit=implode(',',$route_permit);
      
      
      
    //   $department          = trim($_POST['department']);
    //   $designation         = trim($_POST['designation']);
    //   $joining             = trim($_POST['joining']) ?? null;
    //   $leaving             = trim($_POST['status']) ?? null;
    //   $religion            = trim($_POST['religion']) ?? null;
    //   $salary              = trim($_POST['salary']) ?? null;
    //   $marital_status      = trim($_POST['marital_status']) ?? null;
    //   $company_exp         = trim($_POST['company-exp']);
    //   $designation_exp     = trim($_POST['designation-exp']);
    //   $period_exp          = trim($_POST['period-exp']);
    //   $reference_name      = trim($_POST['reference-name']);
    //   $reference_number    = trim($_POST['reference-number']);
    //   $fc_number           = trim($_POST['fc-number']);
    //   $bank_name           = trim($_POST['bank-name']);
    //   //   driver variables
    //   $name_dl             = trim($_POST['name-dl']);
    //   $so_dl               = trim($_POST['so-dl']);
    //   $lt_dl               = trim($_POST['lt-dl']);
    //   $license_dl          = trim($_POST['license-dl']);
    //   $issue_dl            = trim($_POST['issue-dl']);
    //   $expire_dl           = trim($_POST['expire-dl']);
    //   $bg_dl               = trim($_POST['bg-dl']);
    //   $dob_dl              = trim($_POST['dob-dl']);
    //   $medc_dl             = trim($_POST['medc-dl']);
    //   $file_dl             = '';
    
    
    // check status
    // if($leaving==2) {
    //     $leaving=$_POST['status-date'];
    // }
    
    
    //   file store code start
    // if (($_FILES['fitness_c_file']['name']!="")){
    // // Where the file is going to be stored
    // 	$target_dir = "certificates/";
    // 	$file = $_FILES['fitness_c_file']['name'];
    // 	$path = pathinfo($file);
    // 	$filename = $path['filename'];
    // 	$ext = $path['extension'];
    // 	$temp_name = $_FILES['fitness_c_file']['tmp_name'];
    // 	$new_file_name=uniqid(rand(), true).$filename.'.'.$ext;
    // 	$fitness_c_file=$new_file_name;
    // 	$path_filename_ext = $target_dir.$new_file_name;
        
    //     move_uploaded_file($temp_name,$path_filename_ext);
    // }
    // if (($_FILES['emission_test_file']['name']!="")){
    // // Where the file is going to be stored
    // 	$target_dir = "certificates/";
    // 	$file = $_FILES['emission_test_file']['name'];
    // 	$path = pathinfo($file);
    // 	$filename = $path['filename'];
    // 	$ext = $path['extension'];
    // 	$temp_name = $_FILES['emission_test_file']['tmp_name'];
    // 	$new_file_name=uniqid(rand(), true).$filename.'.'.$ext;
    // 	$emission_test_file=$new_file_name;
    // 	$path_filename_ext = $target_dir.$new_file_name;
        
    //     move_uploaded_file($temp_name,$path_filename_ext);
    // }
    // file store code end
      // accountant variables
    //   $d_c_q             = trim($_POST['d-c-q']);
    //   $institute_q       = trim($_POST['institute-q']);
    //   $py_q              = trim($_POST['py-q']);
    //   $p_g_q             = trim($_POST['p-g-q']);
      $emp_data=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='$bank_account_num'");
      if($emp_data->num_rows<1) {
          
          
        if($owner=='Contracted') {
          $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('3','2','2','$bank_account_num','$bank_account_detail','$counting_number')");
        } else if($owner=='Sami Goods') {
          $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('3','2','1','$bank_account_num','$bank_account_detail','$counting_number')");
        } else if($owner=='Spot on time') {
          $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('3','2','4','$bank_account_num','$bank_account_detail','$counting_number')");
        }
          
          
          
          
          
          

          if ($db->query("INSERT INTO vehicle_registration(coa_num,coa_detail,owner,v_company,v_size,model,engine_no,chassis_no,created_at,created_by,driver_name,driver_no) VALUES('$bank_account_num','$bank_account_detail','$owner','$v_company','$v_size','$model','$engine_no','$chassis_no','$created_at','$created_by','$driver_name','$driver_no')")) {
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Vehicle Has Been Registered Successfully.</b>
                  </div></div>';
        echo '<br/>';
      }
      } else {
          echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Register Code Not Allowed.</b>
                  </div></div>';
        echo '<br/>';
      }
    // } else {
    //   echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
    //                   <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
    //                   <strong>Error...!</strong> <b> Register Code Does Not Exist.</b>
    //               </div></div>';
    //   echo '<br/>';
    // }
  }
  ?>
    <div id="failed_msg1">
        <div class="alert alert-danger mb-4" style="padding-top:10px; height:50px;display:none;">
        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
        <strong> Vehicle No. already exist. Please use another vehicle No.</strong> 
        </div>
    </div>
  <a href="manage_vehicle_registrations" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Vehicle Registration(s)</b></button>
  </a>
  <?php if($_SESSION['acc_level']!='3'){ ?>
  <a href="upload_vehicle_csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Upload CSV File</b></button>
  </a>
  <?php } ?>
  <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
    <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Vehicle Registration</b></h3>

  </div>

  <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">


    <form role="form" name="main-form" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />

      <!--<div class="form-group row text-left text-primary">-->
      <!--  <div class="col-sm-3" style="padding-top: 5px;">-->
      <!--    <b style="color:black;">Registration Code <span style="color:red;">*</span>:</b>-->
      <!--  </div>-->
      <!--  <div class="col-sm-5">-->
      <!--    <input id="bank_account_num" name="bank_account_num" type="text" class="form-control" placeholder="Registration Code" required autofocus>-->
      <!--  </div>-->
      <!--</div>-->
      <!--<div class="form-group row text-left text-primary">-->
      <!--  <div class="col-sm-3" style="padding-top: 5px;">-->
      <!--    <b style="color:black;"> Registration Detail:</b>-->
      <!--  </div>-->
      <!--  <div class="col-sm-5">-->
      <!--    <input class="form-control" placeholder="Registration Detail" id="bank_account_detail" name="bank_account_detail" readonly>-->
      <!--  </div>-->
      <!--</div>-->
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Vehicle No. <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Vehicle Number" id="vehicle_no" name="vehicle_no" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Owner <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='v_owner' id="v_owner" required>
            <option value="">Select Vehicle Owner</option>
            <option value="Contracted">Contracted</option>
             <?php if($_SESSION['acc_level']!='3'){ ?>
            <option value="Sami Goods">Sami Goods</option>
            <?php } ?>
            <option value="Spot on time">Spot on Time</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Make :</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='v_company' id="v_company">
            <option value="">Select Vehicle Make</option>
            <?php
            $company=$db->query("SELECT * FROM vehicle_company");
            if($company->num_rows>0) {
                while($company_row=$company->fetch_assoc()){

            ?>
                <option value="<?php echo $company_row['id']; ?>" style="color: black"><?php echo $company_row['v_c']; ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Size :</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='v_size' id="v_size">
            <option value="">Select Vehicle Size</option>
            <?php
            $v_size=$db->query("SELECT * FROM vehicle_size");
            if($v_size->num_rows>0) {
                while($v_size_row=$v_size->fetch_assoc()){

            ?>
                <option value="<?php echo $v_size_row['id']; ?>" style="color: black"><?php echo $v_size_row['v_size']; ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Driver Name <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Driver Name" id="driver_name" name="driver_name" required>
          <input type="hidden" class="form-control" placeholder="Driver Name" id="driver_coa" name="driver_coa" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Driver No. <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Driver Number" id="driver_no" name="driver_no" required readonly>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Model :</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Model" id="model" name="model">
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Engine Number :</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Engine Number" id="eng_no" name="eng_no">
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Chassis Number :</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Chassis Number" id="chassis_no" name="chassis_no">
        </div>
      </div>
      
      
      
      
      
      
      
      
      
      
      
      
     
      
      
      
     
      
      
    
      
      
      
    <div id="demo"></div>
      
      
      
      <hr>

      <button type="submit" name="done" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Register</b></button>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>



<script type="text/javascript">
  var arr_ids = [];
  var route_permit_ids=[];
  $(document).ready(function() {
    // $(":input, a").attr("tabindex", "-1");

    //readRecords();
    //read_pro_records();
    // read_sale_pro_records();

    $("#myInput").on("keyup", function() {
      var value = $(this).val().toLowerCase();
      $("#records tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
        //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


      });
    });
    $("#v_owner").change(function() {
        if(this.value!="Sami Goods") {
            $("#model").removeAttr("required");
            $("#eng_no").removeAttr("required");
            $("#chassis_no").removeAttr("required");
            $("#driver_no").removeAttr("readonly");
            $("#driver_name").val("");
            $("#driver_coa").val("");
            $("#driver_no").val("");
        } else {
            $("#model").attr("required","true");
            $("#eng_no").attr("required","true");
            $("#chassis_no").attr("required","true");
            $("#driver_no").attr("readonly","true");
            $("#driver_name").val("");
            $("#driver_coa").val("");
            $("#driver_no").val("");
        }
    });
    $("#myInput1").on("keyup", function() {
      var value = $(this).val().toLowerCase();
      $("#pro_records tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
        //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


      });
    });
    $('#vehicle_no').blur(function(e) {
        let element1=e.target;
        const value1=e.target.value;
        $.ajax({
                 url:"backend.php",
                 type:'POST',
                 data:{
                     check_vehicle_no:'yes',
                     value1:value1
                 },
                 dataType:'json',
                 success:function(data) {
                 if(data==1) {
                     element1.value='';
                     $("#failed_msg1 div").show();
                     setTimeout(function() {
                        $("#failed_msg1 div").hide();
                     },5000);
                 }
             }   
          });
    });
    $("#search-box").keyup(function() {
      $.ajax({
        type: "POST",
        url: "readCountry.php",
        data: 'keyword=' + $(this).val(),
        beforeSend: function() {
          $("#search-box").css("background", "#FFFFFF");
        },
        success: function(data) {
          $("#suggesstion-box").show();
          $("#suggesstion-box").html(data);
          $("#search-box").css("background-color", "#FFFFFF");
        }
      });
    });
  });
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
  $(function() {
      var designation=$('#designation').change(function() {
        //   $("#driver").empty();
        //   $("#accountant").empty();
          var desVal=parseInt($('#designation').val());
        //   var driver=$("#driver").html();
        //   var content1="<div class='row' style='margin-top:5px;padding:0' id='driver1'></div>";
        //   $('main-form').append(content1);
        //   $('#main-form #driver1').append(driver);
          if(desVal==1) {
              $("#driver").empty();
              $("#accountant").append(accountant);
              $()
          } else if(desVal==2) {
              $("#accountant").empty();
              $("#driver").append(driver);
            } else {
              $("#accountant").empty();
              $("#driver").empty();
            }
      });
  });
  $(function(){
      $("#nic").blur(function() {
          var nic=this.value;
          var cnic_pattern = /^([0-9]{5}[-])[0-9]{7}([-][0-9])$/;
        //   
          console.log(cnic_pattern.test(nic));
          if(cnic_pattern.test(nic)) {
              console.log("working");
          } else {
              $('#cnic-error').show();
              $(this).val('');
              setTimeout(function() {
              $('#cnic-error').hide();
              },3000);
          }
        //   console.log(this.value.search('-'));
      });
  });
  $(function() {
      $("#status").change(function() {
          if(this.value==2) {
              $("#status-date").show();
          } else {
              $("#status-date").val('');
              $("#status-date").hide();
          }
      });
  });
  $(function() {
      $("main-form").submit(function() {
          var desVal=parseInt($('#designation').val());
          if(desVal==1) {
              $("#driver").remove();
          } else if(desVal==2) {
              $("#accountant").remove();
            } else {
              $("#accountant").remove();
              $("#driver").remove();
            }
            console.log("Working");
            return false;
      });
  });
  $(function() {
    $("#bank_account_num").autocomplete({
      source: "search.php",
      select: function(event, ui) {
        event.preventDefault();
        var bank_account_num = ui.item.id;

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            bank_account_num: bank_account_num
          },
          dataType: 'json',
          success: function(data, status) {

            if (data[0] == "Y") {
              $("#bank_account_num").val(data[1]);
              $("#bank_account_detail").val(data[2]);
            }
            if (data[0] == "N") {
              $("#bank_account_num").val("");
              $("#bank_account_detail").val("");
            }


          }

        });


      }
    });
  });
  
  $(function() {
    $("#driver_name").on("focus", function(){
    if($('#v_owner').val() === 'Sami Goods'){
        $("#driver_name").autocomplete({
            source: "search_driver_name.php",
            select: function( event, ui ) {
                event.preventDefault();
                var value = ui.item.value;
                var id1 = ui.item.id;
                $.ajax({
                    url: "backend.php",
                    type: 'post',
                    data: {
                      driver_name1:id1,
                    },
                    dataType: 'json',
                    success: function(data, status) {
                        $("#driver_name").val(data['name']);
                        $("#driver_no").val(data['m_no']);
                        $("#driver_coa").val(data['coa_num']);
                        // $("#driver_name").val(data['name']);
                        // $("#source_location").val(data['s_l_value']);
                        // $("#receiver").val(data['r_l_value']);
                        // $("#receiving_code").val(value);
                    }
                });
            }
        });
    } else {
        $("#driver_name").autocomplete("destroy");
    }
    });
});
  
  

  $(function() {
    $("#skill_input").autocomplete({
      source: "pro_search.php",
      select: function(event, ui) {
        event.preventDefault();
        var add_product_id_sale = ui.item.id;

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            add_product_id_po: add_product_id_sale,
            adder_id: <?php echo $_SESSION['MEMBER_ID']; ?>

          },
          dataType: 'json',
          success: function(data, status) {

            if (data[0] == "Y") {

              $("#skill_input").val('');
              document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
              document.getElementById('del_p_s_msg').innerHTML = "";
              document.getElementById('p_f_msg').innerHTML = "";
              $("#purchase_order_table").append(data[1]);
              var num = data[3] * 1;
              arr_ids.push(num);
              count_tot();
              setTimeout(function() {
                $("#p_s_msg").empty();
              }, 1000);
            }
            if (data[0] == "N") {
              $("#skill_input").val('');
              //$('#purchase_order_table').html(data[1]);
              document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
              document.getElementById('del_p_s_msg').innerHTML = "";
              document.getElementById('p_s_msg').innerHTML = "";
              setTimeout(function() {
                $("#p_f_msg").empty();
              }, 3000);
            }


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
  function count_tot() {
    var count = 0;
    var str = '';
    for (var i = 0; i < arr_ids.length; i++) {
      var ind = arr_ids[i];
      //str = str + arr_ids[i] +',';
      var amount = $("#p_amount" + ind).html() * 1;
      count = count + amount;
    }
    var tax = count * 15 / 100;

    $("#total_amt").val(count);
    $("#net_amt").val(count + tax);

  }
  setTimeout(function() {
    $("#failed_msg").fadeOut(3000);
  }, 2000);

  setTimeout(function() {
    $("#success_msg").fadeOut(3000);
  }, 2000);


  $('#city').keydown(function() {

    //allow  backspace, tab, ctrl+A, escape, carriage return
    if (event.keyCode == 8 || event.keyCode == 9 ||
      event.keyCode == 27 || event.keyCode == 13 ||
      (event.keyCode == 65 && event.ctrlKey === true))
      return;
    if ((event.keyCode < 48 || event.keyCode > 57))
      event.preventDefault();

    var length = $(this).val().length;


    if (length > 11) {

      var str = $("#acc_contact").val();
      $("#acc_contact").val(str.substring(0, 11));
    } else {
      if (length == 4)
        $(this).val($(this).val() + '-');
    }

  });



  function del_product_from_list_po(list_pro_id_sale, tab_id) {

    $.ajax({
      url: "backend.php",
      type: 'post',
      data: {
        list_pro_id_po: list_pro_id_sale,
        adder_id_del: <?php echo $_SESSION['MEMBER_ID']; ?>
      },
      success: function(data, status) {
        $("#my_id" + list_pro_id_sale).remove();
        var k = arr_ids.indexOf(tab_id);
        arr_ids.splice(k, 1);
        count_tot();
        document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Sale Invoice List</b></center>";
        document.getElementById('p_s_msg').innerHTML = "";
        document.getElementById('p_f_msg').innerHTML = "";
        setTimeout(function() {
          $("#del_p_s_msg").empty();
        }, 1000);
      }
    });

  }

  function func1(id) {

    $("#p_qty" + id).on("input", function() {
      val_price = $(this).val();
      if (val_price.trim() < 0) {
        document.getElementById('p_qty' + id).value = 1;
      } else {
        var val_product = document.getElementById('p_ratee' + id).innerHTML;

        document.getElementById('p_amount' + id).innerHTML = (val_product * val_price);
        count_tot();
      }
    });
  }

  function func_price(id) {
    $("#p_price" + id).on("input", function() {

      val_price = $(this).val();
      var val_amount = document.getElementById('p_price' + id).value;
      var val_qty = document.getElementById('p_qty' + id).value;
      document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
      count_tot();
    });
  }

  function check_invoice_status() {
    var val = $("#sale_status").val();
    if (val == 1) {
      $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input onclick="Cal_Advance();"  onchange="Cal_Advance();" id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance">');
    } else {
      var val = $("#p_adv_amount").val() * 1;
      var val1 = document.getElementById('p_amount').value * 1;
      document.getElementById('p_amount').value = val + val1;

      $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance" readonly>');

    }
  }
</script>

