<?php

include '../includes/connection.php';
include '../includes/sidebar.php';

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

  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

  <link href="assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />

  <link href="assets/demo/demo.css" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }

    .row {
      margin-top: 40px;
      padding: 0 10px;
    }

    .clickable {
      cursor: pointer;
    }

    .panel-heading span {
      margin-top: -20px;
      font-size: 15px;
    }
  </style>
</head>
<?php
if(isset($_POST['main_account'])){
  $parent_acc_id = ((trim($_POST['parent_acc1']) == '') ? '' : $_POST['parent_acc1']);
  $main_acc_code = ((trim($_POST['acc_code1']) == '') ? '' : $_POST['acc_code1']);
  $main_acc_name = ((trim($_POST['acc_name1']) == '') ? '' : $_POST['acc_name1']);
  $hint = explode('-',$main_acc_code);
  $counting_number = $hint[1];
   if($db->query("INSERT INTO main_account(parent_acc_id, main_acc_code, main_acc_name, counting_number) VALUES('$parent_acc_id','$main_acc_code','$main_acc_name','$counting_number')")){
    ?>
    <script type="text/javascript">                      
                      window.location = "coa.php?msg=1&block=1";
                  </script>
                  <?php
  }else{
    ?>
    <script type="text/javascript">                      
                      window.location = "coa.php?msg=2&block=1";
                  </script>
                  <?php
  }
}else if(isset($_POST['group_account'])){
  $main_account_id = ((trim($_POST['main_acc2']) == '') ? '' : $_POST['main_acc2']);
  $group_acc_code = ((trim($_POST['acc_code2']) == '') ? '' : $_POST['acc_code2']);
  $group_acc_name = ((trim($_POST['acc_name2']) == '') ? '' : $_POST['acc_name2']);
  $hint = explode('-',$group_acc_code);
  $counting_number = $hint[2];
  $parent_acc_id = ((trim($_POST['parent_acc2']) == '') ? '' : $_POST['parent_acc2']);
   if($db->query("INSERT INTO group_account(main_account_id, group_acc_code, group_acc_name, counting_number,parent_acc_id) VALUES('$main_account_id','$group_acc_code','$group_acc_name','$counting_number', '$parent_acc_id')")){
    ?>
    <script type="text/javascript">                      
                      window.location = "coa.php?msg=1&block=2";
                  </script>
                  <?php
  }else{
    ?>
    <script type="text/javascript">                      
                      window.location = "coa.php?msg=2&block=2";
                  </script>
                  <?php
  }
}
else if(isset($_POST['transactional_account'])){
    $parent_acc_id = ((trim($_POST['parent_acc3']) == '') ? '' : $_POST['parent_acc3']);
  $main_acc_number = ((trim($_POST['main_acc3']) == '') ? '' : $_POST['main_acc3']);
    $group_acc_number = ((trim($_POST['group_acc3']) == '') ? '' : $_POST['group_acc3']);
  $transactional_acc_code = ((trim($_POST['acc_code3']) == '') ? '' : $_POST['acc_code3']);
  $transactional_acc_name = ((trim($_POST['acc_name3']) == '') ? '' : $_POST['acc_name3']);
  $hint = explode('-',$transactional_acc_code);
  $counting_number = $hint[3];

   if($db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code,transactional_acc_name,counting_number) VALUES('$parent_acc_id','$main_acc_number','$group_acc_number','$transactional_acc_code', '$transactional_acc_name', '$counting_number')")){
    ?>
    <script type="text/javascript">                      
                      window.location = "coa.php?msg=1&block=3";
                  </script>
                  <?php
  }else{
    ?>
    <script type="text/javascript">                      
                      window.location = "coa.php?msg=2&block=3";
                  </script>
                  <?php
  }
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">
      <?php
if(isset($_GET['msg'])){
  if($_GET['msg']==1){
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Data Has Been Inserted Successfully.</b>
                  </div></div>';
        
  }
  
  else if($_GET['msg']==2){
              echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
       
  }
 
 }

?>

      <a href="manage_coa.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px"><b> Manage COA(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Chart of Accounts</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

      <div class="row" style="margin-top: 05px">
            <div class="col-md-6 col-lg-6" style="border:0px solid black; ">
              <div class="col-lg-12 form-group" >
                     <p style=" border:2px solid black; border-radius: 5px; padding: 30px">
        <button class="btn btn-primary btn-block" style=" margin-bottom: 20px; margin-top: 
        20px" onclick="main_account()"><b> Main Account</b></button>
              <button class="btn btn-primary btn-block" style=" margin-bottom: 20px" onclick="group_account()"> <b> Group Account</b></button>
        <button class="btn btn-primary btn-block" style=" margin-bottom: 20px" onclick="transactional_account()"><b> Transactional Account</b></button>
</p>
      </div>

    
            </div>
    <div class="col-md-6 col-lg-6" style="border:0px solid black; border-radius: 5px">
              <div class="col-lg-12 form-group" style="padding: 00px; ">
            <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> COA Form(s)</b></h3>

        </div>

        <div class="panel-body" style="border:2px solid black; margin-top: -10px; padding:20px">
          
            <span id="main_account">
              <form method="post" action="">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Parent A/C :</b>
                <select class="form-control col-lg-12 col-md-12" style="margin-left: 10px; margin-top: 3px;"  id="parent_acc1" name="parent_acc1" onchange="check_parent_account1()" required>
                  <option value="">Select Parent A/C</option>
                  <option value="1">Capital</option>
                  <option value="2">Liability</option>
                  <option value="3">Asset</option>
                  <option value="4">Revenue</option>
                  <option value="5">Expense</option>
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Code :</b>

                <input id="acc_code1" name="acc_code1" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Code Here" required readonly>


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Main A/C :</b>

                <input id="acc_name1" name="acc_name1" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12" type="text" placeholder="Enter Main A/C Name" required>


              </div>
            </div> 
                  <button type="submit" class="btn btn-primary btn-block" name="main_account" style="margin-left: -5px;  color:white;"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>
                  </form> 
                </span>
                <!-- Group Account -->
                        <span id="group_account">
                          <form method="post" action="">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Parent A/C :</b>
                <select class="form-control col-lg-12 col-md-12" style="margin-left: 10px; margin-top: 3px;" onchange="check_parent_account2()" id="parent_acc2" name="parent_acc2" required>
                  <option value="">Select Parent A/C</option>
                  <option value="1">Capital</option>
                  <option value="2">Liability</option>
                  <option value="3">Asset</option>
                  <option value="4">Revenue</option>
                  <option value="5">Expense</option>
                </select>
              </div>
            </div>

              <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Main A/C :</b>
                <select class="form-control col-lg-12 col-md-12" style="margin-left: 10px; margin-top: 3px;" onchange="group_acc_code()"  id="main_acc2" name="main_acc2" required>
                  <option value="">Select Main A/C</option>
                
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Code :</b>

                <input id="acc_code2" name="acc_code2" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Code Here" required readonly>


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Group A/C :</b>

                <input id="acc_name2" name="acc_name2" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Group A/C Name" required>


              </div>
            </div> 
                  <button type="submit" class="btn btn-primary btn-block" name="group_account" style="margin-left: -5px;  color:white;"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>  
                </form>
                </span>
                <!-- Transactional Account -->
          <span id="transactional_account">
            <form method="post" action="">
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Parent A/C :</b>
                <select class="form-control col-lg-12 col-md-12" style="margin-left: 10px; margin-top: 3px;" onchange="check_parent_account3()" id="parent_acc3" name="parent_acc3" required>
                  <option value="">Select Parent A/C</option>
                  <option value="1">Capital</option>
                  <option value="2">Liability</option>
                  <option value="3">Asset</option>
                  <option value="4">Revenue</option>
                  <option value="5">Expense</option>
                </select>
              </div>
            </div>

              <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Main A/C :</b>
                <select class="form-control col-lg-12 col-md-12" style="margin-left: 10px; margin-top: 3px;"  id="main_acc3" name="main_acc3" onchange="group_acc_code_t()" required>
                  <option value="">Select Main A/C</option>
                
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Group A/C :</b>
                <select class="form-control col-lg-12 col-md-12" style="margin-left: 10px; margin-top: 3px;" onchange="select_transactional_code()" id="group_acc3" name="group_acc3" required>
                  <option value="">Select Group A/C</option>
                
                </select>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Code :</b>

                <input id="acc_code3" name="acc_code3" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Code Here" required readonly>


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-15px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Transactional A/C :</b>

                <input id="acc_name3" name="acc_name3" style="margin-left: 10px; margin-top: 3px;" class="form-control col-lg-12 col-md-12"  type="text" placeholder="Enter Transactional A/C Name" required>


              </div>
            </div> 
                  <button type="submit" class="btn btn-primary btn-block" name="transactional_account" style="margin-left: -5px;  color:white;"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>  
                  </form>   
                </span>
                    
        </div>
      </div>
        </div>
      </div>
    </div>
    </div>
  </div>
</div>
</div>

  <?php
  include '../includes/footer.php';
  ?>
  <!--   Core JS Files   -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <script type="text/javascript">
    var visibility_hint ='<?php if(isset($_GET['block'])){ echo $_GET['block']; } else{ echo "0"; } ?>';
    if(visibility_hint==1){
            var z = document.getElementById('main_account');
            z.style.display = 'block';
              var x = document.getElementById('group_account');
           x.style.display = 'none';
           var y = document.getElementById('transactional_account'); 
           y.style.display = 'none';
    }else if(visibility_hint==2){
       var z = document.getElementById('group_account');
            z.style.display = 'block';
           var x = document.getElementById('main_account');
           x.style.display = 'none';
          var y = document.getElementById('transactional_account');
          y.style.display = 'none';
        }else if(visibility_hint==3){
    
              var z = document.getElementById('group_account');
            z.style.display = 'none';
           var x = document.getElementById('main_account');
           x.style.display = 'none';
          var y = document.getElementById('transactional_account');
          y.style.display = 'block';
        }else{
           start_function();
        function start_function() {
           var x = document.getElementById('group_account');
           x.style.display = 'none';
           var y = document.getElementById('transactional_account'); 
           y.style.display = 'none';
}
        }
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);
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
              
                //  document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
        function select_transactional_code(){
          var id = document.getElementById("parent_acc3").value;
          var id2 = document.getElementById("main_acc3").value;
          var id3 = document.getElementById("group_acc3").value;
          $.ajax({
          url: 'backend_coa.php',
          type: 'post',
          data: {
            parent_id_t : id,
            main_acc_id_t : id2,
            group_acc_id_t : id3
          },
          success: function(data) {
              
                document.getElementById("acc_code3").value = data;

          }
        });
        }
        function check_parent_account1(){
          var id = document.getElementById("parent_acc1").value;
          $.ajax({
          url: 'backend_coa.php',
          type: 'post',
          data: {
            parent_id : id
          },
          success: function(data) {
              
                document.getElementById("acc_code1").value = data;

          }
        });
        }
        function group_acc_code_t(){
          var id = document.getElementById("parent_acc3").value;
          var id2 = document.getElementById("main_acc3").value;
          if (id==''){
            id = 0;
          }
          if(id2==''){
            id2 = 0;
          }

          $.ajax({
          url: 'backend_coa.php',
          type: 'post',
          data: {
            parent_id_3_hint : id,
            main_id_3_hint : id2
          },
          success: function(data) {
                document.getElementById("group_acc3").innerHTML = data;
                document.getElementById("acc_code3").value = '';
                document.getElementById("acc_name3").value = '';
          }
        });

        }
        function check_parent_account2(){
          var id = document.getElementById("parent_acc2").value;
          if (id==''){
            id = 0;
          }

          $.ajax({
          url: 'backend_coa.php',
          type: 'post',
          data: {
            parent_id_2 : id
          },
          success: function(data) {
                document.getElementById("main_acc2").innerHTML = data;
                document.getElementById("acc_code2").value = '';
                document.getElementById("acc_name2").value = '';
          }
        });
        }
        function group_acc_code(){
          var id = document.getElementById("parent_acc2").value;
          var sub_id = document.getElementById("main_acc2").value;
          $.ajax({
          url: 'backend_coa.php',
          type: 'post',
          data: {
            parent_id_hint_1 : id,
            main_acc_id_1 : sub_id
          },
          success: function(data) {
              
                document.getElementById("acc_code2").value = data;
                
          }
        });
        }
        function check_parent_account3(){
          var id = document.getElementById("parent_acc3").value;
          //var id = document.getElementById("parent_acc2").value;
          if (id==''){
            id = 0;
          }

          $.ajax({
          url: 'backend_coa.php',
          type: 'post',
          data: {
            parent_id_3 : id
          },
          dataType: "json",
          success: function(data) {
                document.getElementById("main_acc3").innerHTML = data[0];
                document.getElementById("group_acc3").innerHTML = data[1];
                document.getElementById("acc_code3").value = '';
                document.getElementById("acc_name3").value = '';
          }
        });
        }
        function main_account(){
             var z = document.getElementById('main_account');
            z.style.display = 'block';
              var x = document.getElementById('group_account');
           x.style.display = 'none';
           var y = document.getElementById('transactional_account'); 
           y.style.display = 'none';
        }
        function group_account(){
           var z = document.getElementById('group_account');
            z.style.display = 'block';
           var x = document.getElementById('main_account');
           x.style.display = 'none';
          var y = document.getElementById('transactional_account');
          y.style.display = 'none';
          }
        function transactional_account(){
                    var z = document.getElementById('group_account');
            z.style.display = 'none';
           var x = document.getElementById('main_account');
           x.style.display = 'none';
          var y = document.getElementById('transactional_account');
          y.style.display = 'block';
        }

       
  </script>



</body>

</html>