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
$acc_code = '';
$acc_name = '';
$acc_add = '';
$acc_city = '';
$acc_country = '';
$acc_phone = '';
$acc_mobile = '';
$acc_email = '';
$acc_address = '';
$acc_contact = '';
if (isset($_POST['done'])) {
  $acc_code = $_POST['acc_code'];
  $acc_name = $_POST['acc_name'];
  $acc_contact = ((trim($_POST['acc_contact']) == '') ? '' : $_POST['acc_contact']);
  $acc_desig = ((trim($_POST['acc_desig']) == '') ? '' : $_POST['acc_desig']);
  $acc_address = ((trim($_POST['acc_address']) == '') ? '' : $_POST['acc_address']);
  $acc_city = '';



  $query = "INSERT INTO misc_account(acc_code,acc_name,acc_contact,acc_desig,acc_address,acc_city) VALUES('$acc_code','$acc_name','$acc_contact','$acc_desig','$acc_address','$acc_city')";
  if ($db->query($query)) {

    echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Misc. Has Been Added Successfully.</b>
                  </div></div>';
  } else {
    echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
  }
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">




      <a href="manage_misc.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px"><b> Manage Misc. Account(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Misc. Account</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Code :</b>
                <input id="acc_code" name="acc_code" class="form-control col-lg-5 col-md-5" type="text" value="<?php
                                                                                                                include("../includes/connection.php");
                                                                                                                $q = "SELECT * FROM misc_account ORDER BY id DESC LIMIT 1";
                                                                                                                $exe = $db->query($q);
                                                                                                                if ($exe->num_rows > 0) {
                                                                                                                  $res = $exe->fetch_assoc();
                                                                                                                  echo $res['id'] + 40001;
                                                                                                                } else {
                                                                                                                  echo 40001;
                                                                                                                }
                                                                                                                ?>" placeholder="Enter Account Code" readonly>

              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Name :</b>

                <input id="acc_name" name="acc_name" class="form-control col-lg-5 col-md-5" value="<?php echo $acc_name ?>" type="text" placeholder="Enter Account Name" required>


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Contact :</b>

                <input id="acc_contact" name="acc_contact" class="form-control col-lg-5 col-md-5" value="<?php ?>" type="text" placeholder="Enter Contact" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Designation :</b>

                <input id="acc_desig" name="acc_desig" class="form-control col-lg-5 col-md-5" value="<?php ?>" type="text" placeholder="Enter Designation" required>

              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Address :</b>
                <textarea id="acc_description" name="acc_address" rows="4" class="col-lg-5 col-md-5" style="border:1px solid lightgrey" placeholder="Enter Address..." required><?php echo $acc_address; ?></textarea>



              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block" name="done" style="margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>
          </form>
        </div>
      </div>


    </div>


  </div>

  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


  <script type="text/javascript">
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
              
                 //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>



</body>

</html>