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
       tr th {
      width: 20%;
      overflow: hidden;
    }

    tr td {
      width: 20%;
      overflow: hidden;
    }
  </style>

</head>


<body class="">
  <div class="wrapper ">
    <div class="content">
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Product Wise Sale(s)</b></h3>

        </div>



        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px">
          <form action="prints/pws_report.php" method="POST" onsubmit=" return validate_func() ">
            <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="msg"></div>

            <?php
            if (!isset($_POST['done'])) {
            ?>
              <div class="row" style="margin-top:10px">
              
                <div class="col-lg-4">
                  <b>Code :</b>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="Product Code" name="pro_id_from" id="pro_id_from" aria-label="From Code" aria-describedby="basic-addon2" readonly="" required="">
                    <div class="input-group-append">
                      <span class="input-group-text" data-toggle="modal" data-target="#Add_Product" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search"></i></span>
                    </div>
                  </div>
                </div>
                <!--<div class="col-lg-5">-->
                <!--  <b>To Code :</b>-->
                <!--  <div class="input-group mb-3">-->
                <!--    <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="Product Code" name="pro_id_to" id="pro_id_to" aria-label="To Code" aria-describedby="basic-addon2" readonly="" required="">-->
                <!--    <div class="input-group-append">-->
                <!--      <span class="input-group-text" data-toggle="modal" data-target="#Add_Product1" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search"></i></span>-->
                <!--    </div>-->
                <!--  </div>-->
                <!--</div>-->
                
             
             
                <div class="col-lg-4">
                  <b>From Date :</b>
                  <div class="input-group mb-3">
                    <input type="date" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="From Date" name="date_from" id="date_from" aria-label="From Code" value="<?php echo date('Y-m-d'); ?>" aria-describedby="basic-addon2" required="">
                  </div>
                </div>
                <div class="col-lg-4">
                  <b>To Date :</b>
                  <div class="input-group mb-3">
                    <input type="date" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="From Date" name="date_to" id="date_to" aria-label="From Code" value="<?php echo date('Y-m-d'); ?>" aria-describedby="basic-addon2" required="">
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
    $(document).ready(function() {
      read_pro_records();
      read_pro_records_2();

      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#pro_records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.
        });
      });
      $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#pro_records1 tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
    });


    function validate_func() {
      var pro_from = $("#pro_id_from").val();
      var pro_to = $("#pro_id_to").val();
      if (pro_from[0] == pro_to[0]) {
        return true;
      } else {
        $("#msg").html("Please Select Products Code Of Same Category");
        setTimeout(function() {
          $("#msg").fadeOut(3000);
        }, 2000);
        return false;

      }


    }

    function read_pro_records() {
      var read_pro_records_sale = "read_pro_records_sale_1";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_pro_records_sale_1: read_pro_records_sale
        },
        success: function(data, status) {
          $('#pro_records').html(data);
        }

      });
    }

    function read_pro_records_2() {
      var read_pro_records_sale = "read_pro_records_sale";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_pro_records_sale_2: read_pro_records_sale
        },
        success: function(data, status) {
          $('#pro_records1').html(data);
        }

      });
    }

    function add_product_in_list_sale_1(add_product_id_sale) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_sale_1: add_product_id_sale
        },
        success: function(data, status) {
          $("#pro_id_from").val(data);
        }


      });

    }

    function add_product_in_list_sale_2(add_product_id_sale) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_sale_1: add_product_id_sale
        },
        success: function(data, status) {
          $("#pro_id_to").val(data);
        }


      });

    }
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

  <div class="modal fade" id="Add_Product" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Select Product</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Products ...." autofocus><br />
            <table id="table2" class="table table-bordered table-stripped table-hover" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="pro_records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="Add_Product1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Select Product</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Products ...." autofocus><br />
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Category</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="pro_records1" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>

</body>

</html>


<br />