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
  <!--<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />-->
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <!--<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css" />-->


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
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Date Wise Sale</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px; background-color: white;">
          <form action="prints/dws_sale.php" method="POST" target="_blank">
           

         
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-2 col-md-2" style="margin-bottom: 10px;">
                 
                </div>
                <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                  <b>From Date :</b>
                  <input id="date_from" name="date_from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
                </div>
                <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                  <b>To Date :</b>
                  <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
                </div>
              
 


              </div>
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-12 col-md-12">
                  <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Show Report</b></button>
                </div>


              </div>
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
  <!--<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>-->
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <!--<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>-->
  <!--<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>-->


  <script type="text/javascript">
    $(document).ready(function() {
    //  readRecords();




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