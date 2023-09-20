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
<?php


?>

<body class="">
  <div class="wrapper ">
    <div class="content">



      <a href="add_loader_rec.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; background-color: #4e73df;"><b> Add Loader Receiving(s)</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Manage Loader Receiving(s)</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <?php

          $query = "SELECT * FROM loader_rec WHERE l_status=0 ORDER BY id DESC";
          $exe = $db->query($query);
          if ($exe->num_rows > 0) {
            $count = 1;
          ?>
            <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;">
              <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
              <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
              <thead>
                <tr style="border: 1px solid black;">
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Customer Code</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Customer Name</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Customer Contact</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Loader Name</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Refference #</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Amount</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Remarks</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Actions</th>
                </tr>
              </thead>
              <tbody style="">
                <?php
                while ($row = $exe->fetch_assoc()) {
                ?>
                  <tr style="border: 1px solid black;">
                    <td style="border: 1px solid black;"><?php echo $row['cust_code']; ?></td>
                    <td style="border: 1px solid black;"><?php $query_cust = $db->query("SELECT * FROM customer_account WHERE acc_code ='".$row['cust_code']."'")->fetch_assoc(); 
                     echo $query_cust['acc_name']; ?></td>
                    <td style="border: 1px solid black;"><?php echo  $query_cust['acc_mobile']; ?></td>
                    <td style="border: 1px solid black;"><?php $loader_name = $db->query("SELECT * FROM loader WHERE l_code='".$row['loader_code']."'")->fetch_assoc();
                    echo ucfirst($loader_name['f_name']).' '.ucfirst($loader_name['l_name']).' ('.$row['loader_code'].')'; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['ref_num']; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['amount']; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['remarks']; ?></td>
                    <td style="border: 1px solid black; padding-top: 15px; color:black">
                      <a href="edit_loader_rec.php?loader_id=<?php echo $row['id']; ?>"><i title="Edit Customer" class="fa fa-pencil" style="font-size:20px; color:black"></i></a>
                      <?php 
                      if($_SESSION['acc_level'] == '1')
                      {
                        ?>
                      <a onclick="done(<?php echo $row['id']; ?>);"><i title="Post Entry" class="fa fa-check" style="font-size:20px; color:black"></i></a>
                      <a onclick="delete_entry(<?php echo $row['id']; ?>);"><i title="Delete Entry" class="fa fa-trash" style="font-size:20px; color:black"></i></a>
                      <?php
                    }
                    ?>


                    </td>

                  </tr>
              <?php
                  $count++;
                }
              } else {
                echo "<center><h5>No Loader Information Found...</h5></center>";
              }
              ?>
              </tbody>

            </table>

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
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.1/js/dataTables.fixedHeader.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>

 
  <script type="text/javascript">
      $(document).ready(function() {

      $('#example1').DataTable({
        "ordering": false,
        fixedHeader: {
            header:true},
        responsive:false
      });

  });

    function done(id) {
      var con  = confirm("Are You Sure To Want To Post This Entry?");
      if(con)
      {
      $.ajax({
        url: 'backend.php',
        type: 'post',
        data: {
          loader_rec_id: id
        },
        success: function(data) {
            window.location.replace('manage_loader_rec.php');
        }

      });
    }
    }
    function delete_entry(id) {
      var con  = confirm("Are You Sure To Want To Delete This Entry?");
      if(con)
      {
      $.ajax({
        url: 'backend.php',
        type: 'post',
        data: {
          del_loader_rec_id: id
        },
        success: function(data) {
            window.location.replace('manage_loader_rec.php');
        }

      });
    }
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


</body>

</html>