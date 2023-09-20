<?php
include '../includes/connection.php';
include '../includes/sidebar.php';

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
  $edit_id=$_POST['edit_id'];
  $employee=$db->query("SELECT * FROM employee WHERE id='$edit_id'")->fetch_assoc();
  
  
  
  if (isset($_POST['donee'])) {

    $bank_account_num    = trim($_POST['bank_account_num']);
    $verify_acc = $db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='$bank_account_num'");
    if ($verify_acc->num_rows > 0) {
      $edit_id             = trim($_POST['edit_id']);
      $bank_account_num    = trim($_POST['bank_account_num']) ?? null;
      $bank_account_detail = trim($_POST['bank_account_detail']) ?? null;
      $name                = trim($_POST['name']);
      $gender              = trim($_POST['gender']);
      $father_husband      = trim(strtolower($_POST['father_husband']));
      $address             = trim($_POST['address']);
      $dob                 = trim($_POST['dob']) ?? null;
      $city                = trim($_POST['city']) ?? null;
      $mobile              = trim($_POST['mobile']);
      $nic                 = trim($_POST['nic']);
      $blood_group         = trim($_POST['blood_group']) ?? null;
      $qualification       = trim($_POST['qualification']) ?? null;
      $bank                = trim($_POST['bank']) ?? null;
      $department          = trim($_POST['department']);
      $designation         = trim($_POST['designation']);
      $joining             = trim($_POST['joining']) ?? null;
      $leaving             = trim($_POST['status']) ?? null;
      $religion            = trim($_POST['religion']) ?? null;
      $salary              = trim($_POST['salary']) ?? null;
      $marital_status      = trim($_POST['marital_status']) ?? null;
      $created_by          = trim($_SESSION['MEMBER_ID']);
      $created_date        = date("Y-m-d");
      $company_exp         = trim($_POST['company-exp']);
      $designation_exp     = trim($_POST['designation-exp']);
      $period_exp          = trim($_POST['period-exp']);
      $reference_name      = trim($_POST['reference-name']);
      $reference_number    = trim($_POST['reference-number']);
      $fc_number           = trim($_POST['fc-number']);
      $bank_name           = trim($_POST['bank-name']);
      //   driver variables
      $name_dl             = trim($_POST['name-dl']);
      $so_dl               = trim($_POST['so-dl']);
      $lt_dl               = trim($_POST['lt-dl']);
      $license_dl          = trim($_POST['license-dl']);
      $issue_dl            = trim($_POST['issue-dl']);
      $expire_dl           = trim($_POST['expire-dl']);
      $bg_dl               = trim($_POST['bg-dl']);
      $dob_dl              = trim($_POST['dob-dl']);
      $medc_dl             = trim($_POST['medc-dl']);
      $file_dl             = '';
      
      
    // check status
    if($leaving==2) {
        $leaving=$_POST['status-date'];
    }
    //   file store code start
    if (($_FILES['med-ctf-dl']['name']!="")){
    // Where the file is going to be stored
    	$target_dir = "certificates/";
    	$file = $_FILES['med-ctf-dl']['name'];
    	$path = pathinfo($file);
    	$filename = $path['filename'];
    	$ext = $path['extension'];
    	$temp_name = $_FILES['med-ctf-dl']['tmp_name'];
    	$new_file_name=uniqid(rand(), true).$filename.'.'.$ext;
    	$file_dl=$new_file_name;
    	$path_filename_ext = $target_dir.$new_file_name;
        
        move_uploaded_file($temp_name,$path_filename_ext);
    }
    // file store code end
      // accountant variables
      $d_c_q             = trim($_POST['d-c-q']);
      $institute_q       = trim($_POST['institute-q']);
      $py_q              = trim($_POST['py-q']);
      $p_g_q             = trim($_POST['p-g-q']);
      $emp_data=$db->query("SELECT * FROM employee WHERE coa_num='$bank_account_num'");
      
      
      
      
      if ($db->query("UPDATE employee SET name='$name', gender='$gender', father_husband='$father_husband', address='$address', dob='$dob', city='$city', mobile='$mobile', nic='$nic', blood_group='$blood_group',qualification='$qualification',bank='$bank',department='$department',designation='$designation',joining='$joining',leaving='$leaving',religion='$religion',salary='$salary',marital_status='$marital_status',name_dl='$name_dl', so_dl='$so_dl', lt_dl='$lt_dl', license_dl='$license_dl', issue_dl='$issue_dl', expire_dl='$expire_dl', bg_dl='$bg_dl', dob_dl='$dob_dl', medc_dl='$medc_dl', file_dl='$file_dl', d_c_q='$d_c_q', institute_q='$institute_q', py_q='$py_q', p_g_q='$p_g_q', company_exp='$company_exp', designation_exp='$designation_exp', period_exp='$period_exp',reference_name='$reference_name',reference_number='$reference_number',fc_number='$fc_number',bank_name='$bank_name' WHERE id='$edit_id'")) {
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Employee Data Has Been Updated Successfully.</b>
                  </div></div>';
        echo '<br/>';
        $employee=$db->query("SELECT * FROM employee WHERE id='$edit_id'")->fetch_assoc();
      } else {
        echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Employee Code Not Allowed.</b>
                  </div></div>';
        echo '<br/>';
      }
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b> Employee Code Does Not Exist.</b>
                  </div></div>';
      echo '<br/>';
    }
  }
  $driver_designation=$db->query("SELECT * FROM designation WHERE designation='Driver' OR designation='Drivers'")->fetch_assoc();
  ?>
  <a href="manage_employee" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Employee(s)</b></button>
  </a>
  <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
    <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Edit Employee</b></h3>

  </div>

  <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">


    <form role="form" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />
      <input type="hidden" name="edit_id" value="<?php echo $employee['id']; ?>" />
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Employee Code <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input id="bank_account_num" name="bank_account_num" type="text" class="form-control" placeholder="Employee Code" value="<?= $employee['coa_num']; ?>" required readonly>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Employee Detail:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Employee Detail" id="bank_account_detail" name="bank_account_detail" value="<?= $employee['coa_detail']; ?>" readonly>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Name <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Name" id="name" name="name" value="<?= $employee['name']; ?>" requried>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Gender <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='gender' required>
            <option value="">Select Gender</option>
                <option value="1" style="color: black" <?= $employee['gender']==1?'selected':'' ?>>Male</option>
                <option value="2" style="color: black" <?= $employee['gender']==2?'selected':'' ?>>Female</option>
                <option value="3" style="color: black" <?= $employee['gender']==3?'selected':'' ?>>Other</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Son of/Daughter of <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Father / Husband" id="father_husband" name="father_husband" value="<?= $employee['father_husband']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Address <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Address" id="address" name="address" value="<?= $employee['address']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Date of birth:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="date" placeholder="Date of birth" id="dob" name="dob" value="<?= $employee['dob']; ?>">
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">City:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='city'>
            <option value="">Select City</option>
            <?php
            if ($_SESSION['acc_level'] == '2') {
              $city_ver = $db->query("SELECT city FROM users WHERE id='" . $_SESSION['MEMBER_ID'] . "'")->fetch_assoc();
              $city = $db->query("SELECT id,city_name FROM city WHERE id='" . $city_ver['city'] . "'");
            } else {
              $city = $db->query("SELECT id,city_name FROM city");
            }
            if ($city->num_rows > 0) {
              while ($row_city = $city->fetch_assoc()) {

            ?>
                <option value="<?php echo $row_city['id']; ?>" style="color: black" <?= $employee['city']==$row_city['id']?'selected':'' ?>><?php echo ucfirst($row_city['city_name']); ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Mobile No. <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="number" placeholder="Mobile No." id="mobile" name="mobile" value="<?= $employee['mobile']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> NIC # <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="NIC #" id="nic" name="nic" value="<?= $employee['nic']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Blood Group:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='blood_group' id="blood_group" style="margin-left:;">
                <option value="">Select Blood Group</option>
                <option value="1" style="color: black" <?php echo $employee['blood_group']=='1' ? 'selected' : '' ?>>A+</option>
                <option value="2" style="color: black" <?php echo $employee['blood_group']=='2'?'selected':'' ?>>A-</option>
                <option value="3" style="color: black" <?php echo $employee['blood_group']=='3'?'selected':'' ?>>B+</option>
                <option value="4" style="color: black" <?php echo $employee['blood_group']=='4'?'selected':'' ?>>B-</option>
                <option value="5" style="color: black" <?php echo $employee['blood_group']=='5'?'selected':'' ?>>AB+</option>
                <option value="6" style="color: black" <?php echo $employee['blood_group']=='6'?'selected':'' ?>>AB-</option>
                <option value="7" style="color: black" <?php echo $employee['blood_group']=='7'?'selected':'' ?>>O+</option>
                <option value="8" style="color: black" <?php echo $employee['blood_group']=='8'?'selected':'' ?>>O-</option>
            </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Bank Name:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Bank Name" id="bank-name" value="<?php echo $employee['bank_name']; ?>" name="bank-name" >
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Bank A/C:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Bank A/C" id="bank" name="bank" value="<?= $employee['bank']; ?>">
        </div>
      </div>
      
      
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Joining Date:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="date" placeholder="Joining Date" id="joining" name="joining" value="<?= $employee['joining']; ?>">
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Status:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='status' id="status">
                <option value="">Select Status</option>
                <option value="1" style="color: black" <?php echo $employee['leaving']==1?'selected':''; ?>>Continue</option>
                <option value="2" style="color: black" <?php echo $employee['leaving']!=1?'selected':''; ?>>Select Leaving Date</option>
            </select>
            <input type="date" name="status-date" id="status-date" class="form-control mt-3" style="<?php echo $employee['leaving']!=1?'display:block;':'display:none;' ?>" value="<?php echo $employee['leaving']; ?>" >
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Religion:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='religion' id="religion">
            <option value="">Select Religion</option>
                <option value="1" style="color: black" <?php echo $employee['religion']==1?'selected':''; ?>>Muslim</option>
                <option value="2" style="color: black" <?php echo $employee['religion']==2?'selected':''; ?>>Christian</option>
                <option value="3" style="color: black" <?php echo $employee['religion']==3?'selected':''; ?>>Hindu</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Marital Status:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='marital_status'>
            <option value="">Select Marital Status</option>
                <option value="1" style="color: black" <?= $employee['marital_status']==1?'selected':'' ?>>Single</option>
                <option value="2" style="color: black" <?= $employee['marital_status']==2?'selected':'' ?>>Married</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Basic Salary:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Basic Salary" id="salary" name="salary" value="<?= $employee['salary']; ?>">
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Reference Name:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" value="<?php echo $employee['reference_name']; ?>" placeholder="Reference Name" id="reference-name" name="reference-name" >
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Reference Number:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Reference Number" id="reference-number" value="<?php echo $employee['reference_number']; ?>" name="reference-number" >
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Family Contact Number:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Family Contact Number" id="fc-number" value="<?php echo $employee['fc_number']==0?'':$employee['fc_number']; ?>" name="fc-number" >
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Department <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='department' required>
            <option value="">Select Department</option>
            <?php
           
              $department = $db->query("SELECT id,department FROM department");
            
            if ($department->num_rows > 0) {
              while ($row_department = $department->fetch_assoc()) {

            ?>
                <option value="<?php echo $row_department['id']; ?>" style="color: black" <?= $employee['department']==$row_department['id']?'selected':'' ?>><?php echo ucfirst($row_department['department']); ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Designation <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='designation' id='designation' required>
            <option value="">Select Designation</option>
            <?php
           
              $designation = $db->query("SELECT id,designation FROM designation");
            
            if ($designation->num_rows > 0) {
              while ($row_designation = $designation->fetch_assoc()) {

            ?>
                <option value="<?php echo $row_designation['id']; ?>" style="color: black" <?= $employee['designation']==$row_designation['id']?'selected':'' ?>><?php echo ucfirst($row_designation['designation']); ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      
        <div class="row" style="margin-top: 05px;" id="driver">
      <?php if($employee['designation']==2) { $designation_status=$employee['designation']; ?>
            <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Driving License</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Name :</b>
                <input id="name-dl" name="name-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['name_dl']; ?>" placeholder="Enter Code Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> S/O :</b>
                <input id="so-dl" name="so-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['so_dl']; ?>" placeholder="Enter Code Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> License Type :</b>
                <select class='form-control' name='lt-dl' style="margin-left:10px;">
                    <option value="">Select Type</option>
                    <option value="1" style="color: black" <?php echo $employee['lt_dl']==1?'selected':''; ?>>LTV</option>
                    <option value="2" style="color: black" <?php echo $employee['lt_dl']==2?'selected':''; ?>>HTV</option>
                    <option value="3" style="color: black" <?php echo $employee['lt_dl']==3?'selected':''; ?>>PSV</option>
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> License# :</b>
                <input id="license-dl" name="license-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['license_dl']; ?>" placeholder="Enter Liccense Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Issue Date :</b>
                <input id="issue-dl" name="issue-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="date" value="<?php echo $employee['issue_dl']; ?>" placeholder="Enter Issue Date Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Expire Date :</b>
                <input id="expire-dl" name="expire-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="date" value="<?php echo $employee['expire_dl']; ?>" placeholder="Enter Expire Date Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Blood Group :</b>
                <select class='form-control' name='bg-dl' id="bg-dl" style="margin-left:10px;">
                <option value="">Select Blood Group</option>
                <option value="1" style="color: black" <?php echo $employee['bg_dl']=='1' ? 'selected' : '' ?>>A+</option>
                <option value="2" style="color: black" <?php echo $employee['bg_dl']=='2'?'selected':'' ?>>A-</option>
                <option value="3" style="color: black" <?php echo $employee['bg_dl']=='3'?'selected':'' ?>>B+</option>
                <option value="4" style="color: black" <?php echo $employee['bg_dl']=='4'?'selected':'' ?>>B-</option>
                <option value="5" style="color: black" <?php echo $employee['bg_dl']=='5'?'selected':'' ?>>AB+</option>
                <option value="6" style="color: black" <?php echo $employee['bg_dl']=='6'?'selected':'' ?>>AB-</option>
                <option value="7" style="color: black" <?php echo $employee['bg_dl']=='7'?'selected':'' ?>>O+</option>
                <option value="8" style="color: black" <?php echo $employee['bg_dl']=='8'?'selected':'' ?>>O-</option>
            </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Date of Birth :</b>
                <input id="dob-dl" name="dob-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="date" value="<?php echo $employee['dob_dl']; ?>" placeholder="Enter Date of Birth Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">  Medical Certificate:</b>
                <select class='form-control' name='medc-dl' style="margin-left:10px;">
                    <option value="">Select Type</option>
                    <option value="1" style="color: black" <?php echo $employee['medc_dl']==1?'selected':''; ?>>Fit</option>
                    <option value="2" style="color: black" <?php echo $employee['medc_dl']==2?'selected':''; ?>>Unfit</option>
                </select>
                <input id="med-ctf-dl" name="med-ctf-dl" title="selected" style="margin-left: 10px; margin-top: 10px;" class="" onchange="checkFileType()"  type="file" value="<?php echo $employee['file_dl']; ?>">
                <p id="file-error" style="margin-left:10px;margin-top:5px;color:red;display:none;fnot-size:12px">Please change your file type to pdf or docx</p>
              </div>
            </div>
                </span>
        </div>
      </div>
        </div>
      </div>
    <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Experience</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Company :</b>
                <input id="company-exp" name="company-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['company_exp']; ?>" placeholder="Enter Company Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Designation :</b>

                <input id="designation-exp" name="designation-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['designation_exp']; ?>" placeholder="Enter Designation Here">


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Time Period :</b>

                <input id="period-exp" name="period-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" type="text" value="<?php echo $employee['period_exp']; ?>" placeholder="Enter Time Period">


              </div>
            </div> 
                </span>
        </div>
      </div>
        </div>
      </div>
      <?php  }    ?>
    </div>
      
      
    
     
      <div class="row" style="margin-top: 05px" id="accountant">
          <?php if($employee['designation']!=2) {
          $designation_status=$employee['designation'];
          ?>
            <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Qualification</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Degree/Certification :</b>
                <input id="d-c-q" name="d-c-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['d_c_q']; ?>" placeholder="Enter Degree/Certification Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Institute :</b>
                <input id="institute-q" name="institute-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" value="<?php echo $employee['institute_q']; ?>"  type="text" placeholder="Enter Institute Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Passing Year :</b>
                <input id="py-q" name="py-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="number" value="<?php echo $employee['py_q']==0? '':$employee['py_q']; ?>" placeholder="Enter Passing Year Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Percentage/Grades :</b>
                <input id="p-g-q" name="p-g-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" value="<?php echo $employee['p_g_q']; ?>" placeholder="Enter Percentage/Grades Here">
              </div>
            </div>
                </span>
        </div>
      </div>
        </div>
      </div>
    <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Experience</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Company :</b>
                <input id="company-exp" name="company-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" value="<?php echo $employee['company_exp']; ?>"  type="text" placeholder="Enter Company Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Designation :</b>

                <input id="designation-exp" name="designation-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" value="<?php echo $employee['designation_exp']; ?>"  type="text" placeholder="Enter Designation Here">


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Time Period :</b>

                <input id="period-exp" name="period-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" type="text" value="<?php echo $employee['period_exp']; ?>" placeholder="Enter Time Period">


              </div>
            </div> 
                </span>
        </div>
      </div>
        </div>
      </div>
      <?php } ?>
    </div>
      
      
      
      
    <div class="row" style="margin-top: 05px;" id="driver1">
            <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Driving License</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Name :</b>
                <input id="name-dl" name="name-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Code Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> S/O :</b>
                <input id="so-dl" name="so-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Code Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> License Type :</b>
                <select class='form-control' name='lt-dl' style="margin-left:10px;">
                    <option value="">Select Type</option>
                    <option value="1" style="color: black">LTV</option>
                    <option value="2" style="color: black">HTV</option>
                    <option value="3" style="color: black">PSV</option>
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> License# :</b>
                <input id="license-dl" name="license-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Liccense Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Issue Date :</b>
                <input id="issue-dl" name="issue-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="date" placeholder="Enter Issue Date Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Expire Date :</b>
                <input id="expire-dl" name="expire-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="date" placeholder="Enter Expire Date Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Blood Group :</b>
                <input id="bg-dl" name="bg-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type='text' placeholder="Enter Blood Group Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Date of Birth :</b>
                <input id="dob-dl" name="dob-dl" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="date" placeholder="Enter Date of Birth Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">  Medical Certificate:</b>
                <select class='form-control' name='medc-dl' style="margin-left:10px;">
                    <option value="">Select Type</option>
                    <option value="1" style="color: black">Fit</option>
                    <option value="2" style="color: black">Unfit</option>
                </select>
                <input id="med-ctf-dl" name="med-ctf-dl" style="margin-left: 10px; margin-top: 10px;" class="" onchange="checkFileType()"  type="file">
                <p id="file-error" style="margin-left:10px;margin-top:5px;color:red;display:none;fnot-size:12px">Please change your file type to pdf or docx</p>
              </div>
            </div>
                </span>
        </div>
      </div>
        </div>
      </div>
    <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Experience</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Company :</b>
                <input id="company-exp" name="company-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Company Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Designation :</b>

                <input id="designation-exp" name="designation-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Designation Here">


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Time Period :</b>

                <input id="period-exp" name="period-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" type="text" placeholder="Enter Time Period">


              </div>
            </div> 
                </span>
        </div>
      </div>
        </div>
      </div>
    </div>
      
      
    
    <div class="row" style="margin-top: 05px" id="accountant1">
            <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Qualification</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Degree/Certification :</b>
                <input id="d-c-q" name="d-c-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Degree/Certification Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Institute :</b>
                <input id="institute-q" name="institute-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Institute Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Passing Year :</b>
                <input id="py-q" name="py-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="number" placeholder="Enter Passing Year Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Percentage/Grades :</b>
                <input id="p-g-q" name="p-g-q" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Percentage/Grades Here">
              </div>
            </div>
                </span>
        </div>
      </div>
        </div>
      </div>
    <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Experience</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Company :</b>
                <input id="company-exp" name="company-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Company Here">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Designation :</b>

                <input id="designation-exp" name="designation-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Designation Here">


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Time Period :</b>

                <input id="period-exp" name="period-exp" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" type="text" placeholder="Enter Time Period">


              </div>
            </div> 
                </span>
        </div>
      </div>
        </div>
      </div>
    </div> 
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      <hr>

      <button type="submit" name="donee" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Update</b></button>
    </form>
  </div>
</div>

<?php
include '../includes/footer.php';
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>



<script type="text/javascript">
  var arr_ids = [];
  var driver=document.getElementById('driver1').innerHTML;
  var accountant=document.getElementById('accountant1').innerHTML;
  var designation_status=<?php echo $designation_status;?>;
  if(designation_status==2) {
    var oldData=document.getElementById('driver').innerHTML;    
  } else {
    var oldData=document.getElementById('accountant').innerHTML;    
  }
  document.getElementById('driver1').remove();
  document.getElementById('accountant1').remove();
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
    $("#myInput1").on("keyup", function() {
      var value = $(this).val().toLowerCase();
      $("#pro_records tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
        //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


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
      $('#designation').change(function() {
          
        //   $("#driver").empty();
        //   $("#accountant").empty();
          var desVal=parseInt($('#designation').val());
        //   var driver=$("#driver").html();
        //   var content1="<div class='row' style='margin-top:5px;padding:0' id='driver1'></div>";
        //   $('main-form').append(content1);
        //   $('#main-form #driver1').append(driver);
        var driver_id=<?php echo $driver_designation['id']; ?>;
        // if(designation_status==desVal && designation_status==2) {
        //     // $("#driver").hide();
        //     // $("#accountant1").show();
        //     $("#driver")[0].stye.dislpay='block';
        //     $("#accountant1")[0].stye.dislpay='none';
        // } else {
        //     // $("#driver1").hide();
        //     // $("#accountant").show();
        //     $("#driver1")[0].style.display='none';
        //     $("#accountant")[0].style.display='block';
        // }
        // if(desVal!=driver_id && desVal>0) {
        //   $("#driver").empty();
        //   $("#accountant").empty();
        //   $("#accountant").append(accountant);
        //   $()
        // } else if(desVal==driver_id) {
        //   $("#accountant").empty();
        //   $("#driver").append(driver);
        // } else {
        //   $("#accountant").empty();
        //   $("#driver").empty();
        // }
        if(desVal!=2 && designation_status!=2) {
            $("#driver").empty();
            $("#accountant").empty();
            $("#accountant").append(oldData);
        } else if(desVal!=designation_status && designation_status!=2) {
            $("#driver").empty();
            $("#accountant").empty();
            $("#driver").append(driver);
        } else if(desVal==2 && designation_status==2) {
            $("#driver").empty();
            $("#accountant").empty();
            $("#driver").append(oldData);
        } else if(desVal!=2 && designation_status==2) {
            $("#driver").empty();
            $("#accountant").empty();
            $("#accountant").append(accountant);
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

<?php
include '../includes/footer.php';
?>