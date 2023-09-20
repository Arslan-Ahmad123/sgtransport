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
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css" />


  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    @media only screen and (max-width: 767px) {
      #right {
        text-align: left !important;
      }

      #right1 {
        margin-top: 10px !important;
      }

      #right2 {
        margin-top: 20px !important;
      }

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
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i>  Target Report</b></h3>

        </div>



        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px">
          <form action="prints/target_report.php" method="POST">
            <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="msg"></div>

            <?php
            if (!isset($_POST['done'])) {
            ?>

              <div class="row" style="margin-top:10px">
           
<div class="col-lg-4">
                  <b>Select Month:</b>
                  <div class="input-group mb-3" style="margin-top:5px;">
                <select class="form-control " id="month" name="month"  required>
                  <option value="<?php echo date('m'); ?>"><?php if(date('m')=='01'){
                      echo 'Jan';
                  }else if(date('m')=='02'){
                      echo 'Feb';
                  }else if(date('m')=='03'){
                      echo 'Mar';
                  }else if(date('m')=='04'){
                      echo 'April';
                  }else if(date('m')=='05'){
                      echo 'May';
                  }else if(date('m')=='06'){
                      echo 'June';
                  }else if(date('m')=='07'){
                      echo 'July';
                  }else if(date('m')=='08'){
                      echo 'Aug';
                  }else if($query['month']=='09'){
                      echo 'Sep';
                  }else if(date('m')=='10'){
                      echo 'Oct';
                  }else if(date('m')=='11'){
                      echo 'Nov';
                  }else if(date('m')=='12'){
                      echo 'Dec';
                  }
                  ?></option>
                  <option value="01">Jan</option>
                  <option value="02">Feb</option>
                  <option value="03">Mar</option>
                  <option value="04">April</option>
                  <option value="05">May</option>
                  <option value="06">June</option>
                  <option value="07">July</option>
                  <option value="08">Aug</option>
                  <option value="09">Sep</option>
                  <option value="10">Oct</option>
                  <option value="11">Nov</option>
                  <option value="12">Dec</option>
                </select>
               
              </div>
            </div>

                <div class="col-lg-4">
                  <b>Categories:</b>
                  <div class="input-group mb-3" style="margin-top:5px;">
                <select class="form-control " id="cat_id" name="cat_id" onchange="load_sub_cat()" required>
                    <?php
                               $query =  $db->query("SELECT * FROM product_categories");
                              ?>
                              <option value="">Select Category</option>
                              <?php
                               while($row = $query->fetch_assoc())
                               {
                    ?>
                  <option value="<?php echo $row['id']; ?>"><?php echo $row['product_category']; ?></option>
                  <?php 
                               } 
                               ?>
                </select>
                  </div>
                </div>
                     <div class="col-lg-4">
                  <b>Code(s):</b>
                  <div class="input-group mb-3" style="margin-top:5px;">
                <select class="form-control " id="sub_cat_id" name="sub_cat_id" required>
                    
                              <option value="">Select Product Code</option>

                </select>
                  </div>
                </div>
                                <div class="col-lg-4">
                  <b>Sales Person:</b>
                  <div class="input-group mb-3" style="margin-top:5px;">
                <select class="form-control " id="user_id" name="user_id"  required>
                    <?php
                               $query =  $db->query("SELECT * FROM users");
                              ?>
                              <option value="">Select Sales Person</option>
                              <?php
                               while($row = $query->fetch_assoc())
                               {
                    ?>
                  <option value="<?php echo $row['id']; ?>"><?php echo ucfirst($row['first_name']).' '.ucfirst($row['last_name']); ?></option>
                  <?php 
                               } 
                               ?>
                </select>
                  </div>
                </div>
              </div>
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-12 col-md-12">
                  <button id="right2" type="" class="btn btn-block" name="" style=" margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Show Report</b></button>
                </div>



              </div>
            <?php
            } ?>

          </form>

        </div>
      </div>
    </div>


  </div>

  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->


  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>


  <script type="text/javascript">
    function load_sub_cat() {
      var cat_id_for_name = document.getElementById("cat_id").value;
      
      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          cat_id_for_name: cat_id_for_name
        },
        success: function(data) {

          document.getElementById("sub_cat_id").innerHTML = data;
          

        }
      });
    }
  </script>


</body>

</html>


<br />