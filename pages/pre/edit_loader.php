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

if (isset($_POST['done'])) {
  $l_code = $_POST['l_code'];
  $f_name = $_POST['f_name'];
  $l_name = $_POST['l_name'];
  $contact = $_POST['contact'];
  $cnic = $_POST['cnic'];
  $address = $_POST['address'];
  $query = "UPDATE loader SET f_name='$f_name',contact='$contact', l_name='$l_name',address='$address', cnic='$cnic' WHERE id='".$_GET['loader_id']."'";
  if ($db->query($query)) {
    echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Loader Information Has Been Updated Successfully.</b>
                  </div></div>';
  } else {
    echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate CNIC Not Allowed</b>
                  </div></div>';
  }
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">

      <?php
      if (isset($_GET['loader_id'])) {
        $loader_id = $_GET['loader_id'];
        $query = "SELECT * FROM loader WHERE id ='$loader_id'";
        $exe = $db->query($query);
        $result = $exe->fetch_assoc();
      ?>


        <a href="manage_loader.php" style="text-decoration:none;">
          <button class="btn btn-primary" style=" margin-bottom: 10px"><b><i class="fa fa-pencil"></i> Manage Loader</b></button>
        </a>
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Edit Loader Information</b></h3>

          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

            <form class="form-inline" method="POST">
              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Code :</b>

                  <input id="l_code" name="l_code" class="form-control col-lg-5 col-md-5" value="<?php echo $result['l_code']; ?>" type="text" placeholder="" readonly>


                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">First Name :</b>

                  <input id="f_name" name="f_name" class="form-control col-lg-5 col-md-5" value="<?php echo $result['f_name']; ?>" type="text" placeholder="Enter First Name" required>


                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Last Name :</b>

                  <input id="l_name" name="l_name" class="form-control col-lg-5 col-md-5" value="<?php echo $result['l_name']; ?>" type="text" placeholder="Enter Last Name" required>


                </div>
              </div>

              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Contact :</b>

                  <input id="contact" name="contact" class="form-control col-lg-5 col-md-5" value="<?php echo $result['contact']; ?>" type="text" placeholder="Enter Contact" required>


                </div>
              </div>

              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">CNIC :</b>

                  <input id="cnic" name="cnic" class="form-control col-lg-5 col-md-5" value="<?php echo $result['cnic']; ?>" type="text" placeholder="Enter CNIC" required>


                </div>
              </div>

              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Address :</b>
                  <textarea id="address" name="address" rows="4" class="col-lg-5 col-md-5" style="border:1px solid lightgrey" placeholder="Enter Address..."><?php echo $result['address']; ?></textarea>
                </div>
              </div>
              <button type="submit" class="btn btn-primary btn-block" name="done" style=" margin-left: -5px;  color:white"><i class="fa fa-edit"></i> <b>Update</b></button>
            </form>
          </div>
        </div>
      <?php
      }
      ?>

    </div>
  </div>
  <?php
  include '../includes/footer.php';
  ?>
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
  $('#cnic').keydown(function(){

  //allow  backspace, tab, ctrl+A, escape, carriage return
  if (event.keyCode == 8 || event.keyCode == 9 
                    || event.keyCode == 27 || event.keyCode == 13 
                    || (event.keyCode == 65 && event.ctrlKey === true) )
                        return;
  if((event.keyCode < 48 || event.keyCode > 57))
   event.preventDefault();

  var length = $(this).val().length; 
              
  if(length == 5 || length == 13)
   $(this).val($(this).val()+'-');

 });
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
  </script>
</body>

</html>