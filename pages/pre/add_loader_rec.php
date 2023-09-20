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

$ref_num = '';
$amount = '';
$remarks='';
if (isset($_POST['done'])) {
  $code_r = trim($_POST['code_r']);
  $code_l = trim($_POST['code_l']);
  $ref_num = trim($_POST['ref_num']);
  $amount = trim($_POST['amount']);
  $remarks = trim($_POST['remarks']);


if($code_r =='' || $code_l=='')
{
     echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Customer/Loader Code Is Missing.</b>
                  </div></div>';
}
else
{
  $query = "INSERT INTO loader_rec(cust_code, loader_code, ref_num, amount, l_status, remarks ) VALUES('$code_r','$code_l','$ref_num','$amount','0','$remarks')";
  if ($db->query($query)) {

    echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Loader Receiving Data Has Been Added Successfully.</b>
                  </div></div>';
  } else {
    echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong</b>
                  </div></div>';
  }
}
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">




      <a href="manage_loader_rec.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px"><b> Manage Loader Receiving(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Loader Receiving</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Customer Code :</b>
                  <div class="input-group">
                  <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" id="code_r" name="code_r" placeholder="Code" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="">
                  <div class="input-group-append">
                    <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal1" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search" on></i></span>
                  </div>
                </div>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Loader Code :</b>
                  <div class="input-group">
                  <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" id="code_l" name="code_l" placeholder="Code" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="">
                  <div class="input-group-append">
                    <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal2" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search" on></i></span>
                  </div>
                </div>

              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Reffernce # :</b>

                <input id="ref_num" name="ref_num" class="form-control col-lg-5 col-md-5" value="<?php echo $ref_num; ?>" type="text" placeholder="Enter Reffernce Number" required>


              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Amount :</b>

                <input id="amount" name="amount" class="form-control col-lg-5 col-md-5" value="<?php echo $amount; ?>" type="number" placeholder="Enter Received Amount">


              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Remarks :</b>
                <textarea id="remarks" name="remarks" rows="3" class="col-lg-5 col-md-5" style="border:1px solid lightgrey" placeholder="Enter Remarks..." required><?php echo $remarks; ?></textarea>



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
       $(document).ready(function() {
  
      readRecords1();
      readRecords_loader();
      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records1 tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) 


        });
      });
            $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records2 tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) 


        });
      });
    
    });
    function readRecords1() {
      var read1 = "readrecord";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          readrecord1: read1
        },
        success: function(data, status) {
          $('#records1').html(data);
        }

      });
    }
        function readRecords_loader() {
      var read1 = "readrecord_loader";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          readrecord_loader: read1
        },
        success: function(data, status) {
          $('#records2').html(data);
        }

      });
    }
        function AddVendorDetails1(user_id) {
      var vendor_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          vendor_id: vendor_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);



        }

      });
    }

    function AddCustDetails1(user_id) {
      var cust_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);



        }

      });
    }
        function Addloader(user_id) {
      var loader_id_info = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          loader_id_info: loader_id_info
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_l').val(data[0]);
          $('#name_l').val(data[1]);



        }

      });
    }

    function AddMiscDetails1(user_id) {
      var misc_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          misc_id: misc_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);
        }

      });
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
 
  </script> 
    <div class="modal fade" id="AddCatModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Search Loader Information</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Loader Information...." autofocus><br />
            <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color: black">Name</th>
                <th style="text-align:center; color: black">CNIC</th>
                <th style="text-align:center; color: black">Actions</th>
              </tr>
              <tbody id="records2" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>
   <div class="modal fade" id="AddCatModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Search Vendor</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Vendors ...." autofocus><br />
            <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color: black">Name</th>
                <th style="text-align:center; color: black">Contact</th>
                <th style="text-align:center; color: black">Actions</th>
              </tr>
              <tbody id="records1" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>



</body>

</html>