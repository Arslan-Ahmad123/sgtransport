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

    .nohover {
      text-decoration: none !important;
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

<body class="">
  <div class="wrapper ">
    <div class="content">
      <?php

      if (isset($_POST['done'])) {
          $pro_unit_title = ((trim($_POST['pro_unit_title']) == '') ? '' : $_POST['pro_unit_title']);
            $added_date = date("Y-m-d");
            $adder_id = $_SESSION['MEMBER_ID'];
            $query = "INSERT INTO product_unit(product_unit,added_date,adder_id) VALUES('$pro_unit_title', '$added_date', '$adder_id')";
            if ($db->query($query)) {
              echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Product Unit Has Been Added Successfully.</b>
                  </div></div><br>';
            
          } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Code Not Allowed.</b>
                  </div></div><br>';
          }
        }
      

      ?>

      <a href="manage_product_unit" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Product Unit(s)</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Product Unit Reg.</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">



            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Product Unit :</b>

                <input id="pro_unit" name="pro_unit" class="form-control col-lg-5 col-md-5" value="<?php  include("../includes/connection.php");
                                                                                                            $q = "SELECT * FROM product_unit ORDER BY id DESC LIMIT 1";
                                                                                                            $exe = $db->query($q);
                                                                                                            if ($exe->num_rows > 0) {
                                                                                                              $res = $exe->fetch_assoc();
                                                                                                              echo $res['id'] + 1;
                                                                                                            } else {
                                                                                                              echo 1;
                                                                                                            }
                                                                                                            ?>" type="number" placeholder="Enter Product Unit" readonly>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Product Unit Title :</b>

                <input id="pro_unit_title" name="pro_unit_title" class="form-control col-lg-5 col-md-5" value="" type="text" placeholder="Enter Product Unit Title" required>

              </div>
            </div>


            <button type="submit" class="btn btn-block" name="done" style="margin-left: -5px; color:white; background-color: #4e73df"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>
          </form>
        </div>
      </div>


    </div>


  </div>

  <?php
  include '../includes/footer.php';
  ?>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</body>

</html>