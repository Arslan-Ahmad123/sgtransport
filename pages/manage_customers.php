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

    tr th {
      width: 22%;
      overflow: hidden;
    }

    tr td {
      width: 22%;
      overflow: hidden;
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
      font-size: 14px;
    }
  </style>
</head>
<?php


?>

<body class="">

  <div class="wrapper ">
    <div class="content">

      <a href="customer_info" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Customer Info.</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">

        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Manage Users</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid black; margin-top: -10px; padding:20px">

          <?php
          if ($_SESSION['acc_level'] == '1') {
            $query = "SELECT * FROM customers ORDER BY id DESC";
          } else {
            $city_ver = $db->query("SELECT city FROM users WHERE id='" . $_SESSION['MEMBER_ID'] . "'")->fetch_assoc();
            $query = "SELECT * FROM customers WHERE city='" . $city_ver['city'] . "' ORDER BY id DESC ";
          }
          $exe = $db->query($query);
          if ($exe->num_rows > 0) {
            $count = 1;
          ?>
            <table id="example1" class="table table-striped table-bordered table-responsive" style="font-size:14px; max-width: 100%; text-align:center; border: 1px solid black; background-color: white;">
              <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
              <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px; " id="f_msg"></div>
              <thead>
                <tr style="border: 1px solid black;">
                  <th style="border: 1px solid black;  background-color: #4e73df; color:white">Supplier</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Name</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Address</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Contact</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Fax #</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Email</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">City</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Created Date</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Created By</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Action(s)</th>
                </tr>
              </thead>
              <tbody style="">
                <?php
                while ($row = $exe->fetch_assoc()) {
                ?>
                  <tr style="border: 1px solid black;">
                    <td style="border: 1px solid black;"><?php echo ucfirst($row['detail']) . ' (' . $row['code'] . ')'; ?></td>
                    <td style="border: 1px solid black;"><?php echo  ucfirst($row['name']); ?></td>
                    <td style="border: 1px solid black;"><?php
                                                          echo ucfirst($row['address']);
                                                          ?>
                    </td>
                    <td style="border: 1px solid black;"><?php echo ucfirst($row['contact']); ?></td>
                    <td style="border: 1px solid black;"><?php echo ucfirst($row['fax']); ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['email']; ?></td>
                    <td style="border: 1px solid black;"><?php $c_name = $db->query("SELECT city_name FROM city WHERE id='" . $row['city'] . "'")->fetch_assoc();
                                                          echo $c_name['city_name']; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['created_date']; ?></td>
                    <td style="border: 1px solid black;"><?php $city_ver = $db->query("SELECT first_name,last_name FROM users WHERE id='" . $row['created_by'] . "'")->fetch_assoc();
                                                          echo ucfirst($city_ver['first_name']) . ' ' . ucfirst($city_ver['last_name']);
                                                          ?></td>
                    <td style="border: 1px solid black; padding-top: 15px; color:black">
                      <form action="edit_customer" method="POST">
                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="done1" title="Edit Supplier" style="background-color: #4e73df; color:white; font-weight: bold"> Edit</button>
                      </form>


                    </td>

                  </tr>
              <?php
                  $count++;
                }
              } else {
                echo "<center><h5>No Users Found...</h5></center>";
              }
              ?>
              </tbody>

            </table>

        </div>
      </div>


    </div>


  </div>

  <div class="modal fade" id="del_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">
            <p style="color: black">Ready To Delete Account?</p>
          </h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <p style="color: black"></p>Are You Sure To Want To Delete This Account?</p>
        </div>
        <div class="modal-footer">
          <button class="btn" type="button" data-dismiss="modal">Cancel</button>
          <button class="btn" style="background-color: #4e73df; color: white" onclick="delete_user_record(<?php echo $_SESSION['user_id_cci']; ?>)"><b>Done</b></button>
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
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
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
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);

    function delete_user(id) {
      $.ajax({
        url: "backend.php",
        type: "POST",
        data: {
          del_user_id_cci: id
        },
        success: function(data) {

          var myModal = new bootstrap.Modal(document.getElementById("del_modal"), {});
          myModal.show();



        }

      });
    }

    function delete_user_record(id) {
      $.ajax({
        url: "backend.php",
        type: "POST",
        data: {
          del_user_record_cci: id
        },
        success: function(data) {

          window.location.replace('manage_users');



        }

      });
    }
    cal_noti();

    function cal_noti() {
      var cal_noti = "cal_noti";
      $.ajax({
        url: 'backend2.php',
        type: 'post',
        data: {
          cal_noti: cal_noti
        },
        success: function(data) {

          //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
          document.getElementById("badge_id_1").innerHTML = '<b>' + data + '</b>';

        }
      });

    }
  </script>


</body>

</html>