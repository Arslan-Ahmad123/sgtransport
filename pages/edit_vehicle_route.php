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

    @media only screen and (max-width: 500px) {
      .down {
        margin-top: 2px !important;
      }
    }
  </style>
</head>

<body class="">
  <div class="wrapper ">
    <div class="content">



      <?php if (isset($_POST['v_route']) || isset($_POST['update'])) {
        $p_id = $_POST['v_route'];
        $query = "SELECT * FROM vehicle_route WHERE id='$p_id'";
        $exe = $db->query($query);
        $res = $exe->fetch_assoc();

      ?>
        <?php
        $pro_code = '';
        $pro_name = '';
        $pro_pur_rate = '';
        $pro_qty = '';
        $pro_sale_rate = '';
        $pro_min_stk = '';
        $pro_desc = '';
        $sale_rate_tax = '';
        if (isset($_POST['update'])) {
          $v_route = $_POST['v_route'];

          
          if($db->query("SELECT * FROM vehicle_route WHERE v_route='$v_route'")->num_rows>0) {
                echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Vehicle Route Not Allowed.</b>
                  </div></div><br>';
                  $query = "SELECT * FROM vehicle_route WHERE id='".$_POST['v_id']."'";
                  $exe = $db->query($query);
                  $res = $exe->fetch_assoc();
            } else {
                $query = "UPDATE vehicle_route SET v_route='$v_route' WHERE id='" . $_POST['v_id'] . "'";
                
          if ($db->query($query)) {

            echo '<div id="success_msg"><div class="alert alert-success" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong><b> Vehicle Route Updated Successfully</b>.
                  </div></div>';
            echo '<br/>';
            $query = "SELECT * FROM vehicle_route WHERE id='".$_POST['v_id']."'";
            $exe = $db->query($query);
            $res = $exe->fetch_assoc();
          } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong><b> Something Went Wrong.</b>
                  </div></div>';
            echo '<br/>';
          }
            }
        }

        ?>

        <a href="manage_vehicle_routes" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Vehicle Route(s)</b></button>
        </a>



        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Edit Vehicle Route</b></h3>

          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

            <form class="form-inline" method="POST" enctype="multipart/form-data">
              <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Vehicle Route:</b>
                  <input type="hidden" name="v_id" value="<?php echo $res['id']; ?>" />
                  <input id="v_route" name="v_route" class="form-control col-lg-5 col-md-5" value="<?php echo $res['v_route']; ?>" type="text" placeholder="Enter Vehicle Name" required>

                </div>
              </div>

              <button type="submit" class="btn btn-block btn-primary" name="update" style=" margin-left: -5px;  color:white"><i class="fa fa-edit"></i> <b>Update</b></button>
            </form>
          </div>
        </div>
      <?php  } else {
        //header("location:manage_products.php");
      }
      ?>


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