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

  <link rel="stylesheet" href="../css/jquery-ui.css">
  <script src="../js/bootstrap.min.js"></script>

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
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Sale Invoice(s) Detail (Customer Wise)</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px; background-color: white;">
          <form action="" method="POST">



            <div class="row" style="margin-top: 0px">
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>Customer Code:</b>
                <input id="bank_account_nums" name="bank_account_nums" class="form-control" style="margin-top: 5px;" type="text" placeholder="Search Customer Here..." required="" autofocus>
              </div>
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>From Date:</b>
                <input id="date_from" name="date_from" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
              </div>
              <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                <b>To Date:</b>
                <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
              </div>
            </div>
            <div class="row" style="margin-top: 0px">
              <div class="col-lg-12 col-md-12">
                <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Show Invoice(s)</b></button>
              </div>
              <input type="hidden" name="customer_code" id="customer_code" />

            </div>
          </form>
          <?php
          if (isset($_POST['done'])) {
            $query = $db->query("SELECT * FROM sale_invoices WHERE party_name='" . $_POST['customer_code'] . "' AND inv_date>='" . $_POST['date_from'] . "' AND inv_date<='" . $_POST['date_to'] . "'");
            if ($query->num_rows > 0) {
          ?>

              <table id="example1" class="table table-responsive table-striped table-bordered" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;">
                <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
                <thead>
                  <tr style="border: 1px solid black;">

                    <th style="border: 1px solid black; font-size:12px;">Sr. #</th>
                    <th style="border: 1px solid black;font-size:12px;">Party Name</th>
                    <th style="border: 1px solid black;font-size:12px;">Vehicle No.</th>
                    <th style="border: 1px solid black; font-size:12px;">Store</th>
                    <th style="border: 1px solid black; font-size:12px;">Invoice Date</th>
                    <th style="border: 1px solid black; font-size:12px;">Prepared By</th>
                    <th style="border: 1px solid black; font-size: 12px;">Action</th>

                  </tr>
                </thead>
                <tbody style="">
                  <?php
                  $num = 1;
                  while ($row = $query->fetch_assoc()) {
                    $customer = $db->query("SELECT * FROM customers WHERE code='" . $row['party_name'] . "'")->fetch_assoc();
                    $store_info = $db->query("SELECT * FROM store_info WHERE id='" . $row['store_id'] . "'")->fetch_assoc();
                  ?>
                    <tr style="border: 1px solid black;">

                      <td style="border: 1px solid black;font-size: 12px;"><?php
                                                                            echo $num; ?></td>
                      <td style="border: 1px solid black;font-size: 12px;"><?php echo $customer['detail']; ?></td>

                      <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['vehicle_no'];
                                                                            ?></td>
                      <td style="border: 1px solid black;font-size: 12px;"><?php echo $store_info['store_information']; ?></td>

                      <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['inv_date']; ?></td>
                      <td style="border: 1px solid black; font-size: 12px;"><?php $adder_id = $db->query("SELECT * FROM users WHERE id='" . $row['prepared_by'] . "'")->fetch_assoc();
                                                                            echo $adder_id['first_name'] . ' ' . $adder_id['last_name'];
                                                                            ?></td>

                      <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">


                        <form action="prints/sale_invoice" method="POST" target="_blank">
                          <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>" />
                          <button type="submit" name="done" style="border:none; background:none"><i title="Print Sale Invoice" class="fa fa-money-bill" style="font-size:15px; color:black"></i></button>
                        </form>
                      </td>


                    </tr>
                <?php
                    $num++;
                    // $count++;
                  }
                } else {
                  echo "<center><h5>No Sale Invoice(s) Found...</h5></center>";
                }
                ?>
                </tbody>

              </table>
            <?php

          }
            ?>

        </div>

      </div>
    </div>
  </div>


  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- jQuery library -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

  <!-- jQuery UI library -->
  <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>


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

    $(function() {
      $("#bank_account_nums").autocomplete({
        source: "search_so.php",
        select: function(event, ui) {
          event.preventDefault();
          var bank_account_nums = ui.item.id;

          $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
              bank_account_nums_s: bank_account_nums
            },
            dataType: 'json',
            success: function(data, status) {

              if (data[0] == "Y") {
                $("#bank_account_nums").val(data[1] + ' (' + data[2] + ')');
                $("#bank_account_details").val(data[2]);
                $("#customer_code").val(data[1]);
              }
              if (data[0] == "N") {
                $("#bank_account_nums").val("");
                $("#bank_account_details").val("");
                $("#customer_code").val("");

              }


            }

          });


        }
      });
    });
  </script>



</body>

</html>