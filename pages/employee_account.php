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
$acc_description = '';
$acc_contact = '';
if (isset($_POST['done'])) {
  $acc_code = $_POST['acc_code'];
  $acc_name = $_POST['acc_name'];
  $acc_contact = ((trim($_POST['acc_contact']) == '') ? '' : $_POST['acc_contact']);
  $acc_cnic = ((trim($_POST['acc_cnic']) == '') ? '' : $_POST['acc_cnic']);
  $acc_address = ((trim($_POST['acc_address']) == '') ? '' : $_POST['acc_address']);



  $query = "INSERT INTO employee_aacount(cust_id,cust_name,cust_contact,cust_cnic,cust_add) VALUES('$acc_code','$acc_name','$acc_contact','$acc_cnic','$acc_address')";
  if ($db->query($query)) {

    echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Whole Sale Account Has Been Registered Successfully.</b>
                  </div></div>';
  } else {
    echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong</b>
                  </div></div>';
  }
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">




      <a href="manage_employee.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px"><b><i class="fa fa-pencil"></i> Manage Whole Sale Accounts</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Whole Sale Account</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Code :</b>
                <input id="acc_code" name="acc_code" class="form-control col-lg-5 col-md-5" type="text" value="<?php
                                                                                                                $q = "SELECT * FROM employee_aacount ORDER BY id DESC LIMIT 1";
                                                                                                                $exe = $db->query($q);
                                                                                                                if ($exe->num_rows > 0) {
                                                                                                                  $res = $exe->fetch_assoc();
                                                                                                                  echo $res['id'] + 50001;
                                                                                                                } else {
                                                                                                                  echo 50001;
                                                                                                                }
                                                                                                                ?>" placeholder="Enter Account Code" readonly>

              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black"> Name :</b>

                <input id="acc_name" name="acc_name" class="form-control col-lg-5 col-md-5" value="<?php echo $acc_name ?>" type="text" placeholder="Enter Account Name" required>


              </div>
            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Contact :</b>
                <input id="acc_contact" name="acc_contact" class="form-control col-lg-5 col-md-5" value="<?php echo $acc_name ?>" type="text" placeholder="Enter Account Contact" required>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">CNIC :</b>

                <input id="acc_cnic" name="acc_cnic" class="form-control col-lg-5 col-md-5" type="text" max="15" placeholder="Enter Account CNIC" required>
              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Address :</b>
                <textarea id="acc_address" name="acc_address" rows="4" class="col-lg-5 col-md-5" style="border:1px solid lightgrey" placeholder="Enter Address..." required><?php echo $acc_description; ?></textarea>



              </div>
            </div>

            <button type="submit" class="btn btn-primary" name="done" style="width:150px; margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Save</button>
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
    $('#acc_cnic').keydown(function() {

      //allow  backspace, tab, ctrl+A, escape, carriage return
      if (event.keyCode == 8 || event.keyCode == 9 ||
        event.keyCode == 27 || event.keyCode == 13 ||
        (event.keyCode == 65 && event.ctrlKey === true))
        return;
    //   if ((event.keyCode < 48 || event.keyCode > 57))
    //     event.preventDefault();

      var length = $(this).val().length;
      if (length > 14) {

        var str = $("#acc_cnic").val();;
        $("#acc_cnic").val(str.substring(0, 14));
      } else {
        if (length == 5 || length == 13)
          $(this).val($(this).val() + '-');
      }

    });
    $('#acc_contact').keydown(function() {

      //allow  backspace, tab, ctrl+A, escape, carriage return
      if (event.keyCode == 8 || event.keyCode == 9 ||
        event.keyCode == 27 || event.keyCode == 13 ||
        (event.keyCode == 65 && event.ctrlKey === true))
        return;
      if ((event.keyCode < 48 || event.keyCode > 57))
        event.preventDefault();

      var length = $(this).val().length;


      if (length > 11) {

        var str = $("#acc_contact").val();;
        $("#acc_contact").val(str.substring(0, 11));
      } else {
        if (length == 4)
          $(this).val($(this).val() + '-');
      }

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
              
                // document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>

  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Add Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="i_cat_m_s"></div>
          <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="i_cat_m_f"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-5 col-md-5" style="font-size: 15px; font-weight: bold">Product Category :</b>

                <input class="form-control col-lg-7 col-md-7" id="pro_cat_m" name="pro_cat_m" type="text" placeholder="Enter Product Category" required>

              </div>
            </div>
          </form>
          <button type="button" onclick="Add_Cat();" class="btn btn-block btn-primary" style="">Done</button>
        </div>
      </div>
    </div>
  </div>

</body>

</html>