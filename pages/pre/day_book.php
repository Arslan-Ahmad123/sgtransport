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
      width: 11%;
      overflow: hidden;
    }

    tr td {
      width: 11%;
      overflow: hidden;
    }

    .zoom:hover {
      box-shadow: 0 0 0px 0 rgba(0, 0, 0, 0.1);
      transform: translateY(-2px);
      transition: 0.4s ease;

    }
  </style>

</head>



<body class="">
  <div class="wrapper ">
    <div class="content">
      <div class="row" style="margin-top: -9px;">
        <div class=" col-lg-6 col-md-6" style=" margin-top: 0px">
          <button class="btn zoom" name="done" style="width:150px; margin-bottom: 10px; background-color: #4e73df; color:white;" onclick="clear_fields();"><i class=""></i> <b>Cancel</b></button>
         <!--  <button type="submit" class="btn zoom" name="done" data-toggle="modal" data-target="#Change_Entry" style="width:150px; margin-bottom: 10px; background-color: #4e73df; color: white; " > <b>Change</b></button> -->
          <a href="manage_entries.php" class="btn zoom" name="done" style="width:150px; margin-bottom: 10px; background-color: #4e73df; color:white;"> <b>Manage Entries</b></a>
                 <button type="submit" class="btn zoom" name="done" data-toggle="modal" data-target="#cash_book" style="width:170px; margin-bottom: 10px; background-color: #4e73df; color:white;"> <b>Cash Book Report</b></button>
        </div>

        <!-- XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX -->

        <div id="right" class=" col-lg-6 col-md-6" style=" margin-top: 0px; text-align:right;">

          <a href="accounts_ledger.php" style="text-decoration: none;"><button class="btn zoom" name="done" style="width:150px; margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Ledger</b></button></a>
        </div>

        <!-- XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX -->

        <div class=" col-lg-12 col-md-12" style="margin-top: -7px;">
          <hr style="border:1px solid black">
        </div>

        <!-- XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX -->
 <?php
          $query = "SELECT * FROM opening_balance";
          $exe = $db->query($query);
          $result = $exe->fetch_assoc();
          
          ?>
        <div class="col-lg-3 col-md-3" style="margin-bottom: 10px;">
          <b>Opening Balance :</b>
          <input id="open_balance" name="open_balance" class="form-control" style="margin-top: 5px;" value="<?php echo $result['opening_balance']; ?>" type="number" placeholder="Opening Balance" readonly>
        </div>


        <div class="col-lg-3 col-md-3" style="margin-bottom: 10px;">
          <b>Date :</b>
          <input id="date" name="date" class="form-control" style="margin-top: 5px;" value="<?php echo date('Y-m-d');?>" type="date" placeholder="Date">
        </div>

 <?php
          $query_count = "SELECT * FROM day_book";
          $exe = $db->query($query_count);
          $result = $exe->num_rows + 1;
          
          ?>
        <div class="col-lg-3 col-md-3" style="margin-bottom: 10px;">
          <b>Entry No :</b>
          <input type ="number" id="entry_no" name="entry_no" value="<?php echo $result; ?>" class="form-control" style="margin-top: 5px;"  placeholder="Entry Number" readonly="">
        </div>
 <?php
          $query = "SELECT * FROM opening_balance";
          $exe = $db->query($query);
          $result = $exe->fetch_assoc();
          $result['opening_balance'];
          $query_day_book = $db->query("SELECT * FROM opening_balance")->fetch_assoc();
          
       
          ?>

        <div class="col-lg-3 col-md-3" style="margin-bottom: 10px;">
          <b>Closing Balance :</b>
          <input id="closing_balance" name="closing_balance" class="form-control" style="margin-top: 5px;" value="<?php    	$curr_date = date("Y-m-d");
	$credit = 0;
    $debit = 0;
    $total = 0;
	$query = $db->query("SELECT * FROM day_book WHERE e_date='$curr_date'");
    if ($query->num_rows > 0) {
     
          while ($row_1 = $query->fetch_assoc()) {
                
              if ($row_1['list_hint'] == 'credit') {
                                                  
                                                  $credit = $credit + $row_1['amount'];
                                                }
              if ($row_1['list_hint'] == 'debit') {
                                                  
                                                  $debit = $debit + $row_1['amount'];
                                                }
          }
          echo $total =  $credit - $debit;
      }
      else{
          echo $query_day_book['closing_balance'];
      }
       

	    
	 ?>" type="number" placeholder="Closing Balance" readonly="">
        </div>
    <!-- XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX -->
        <div id="right1" class="panel col-lg-6 col-md-6" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b> Reciepts</b></h3>

          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px">
            <div id="f_msg_r" style="color:red; margin:10px;"></div>
            <div id="s_msg_r" style="color:green; margin:10px;"></div>
            <div class="row" style="margin-top: -7px">
              <div class="col-lg-4">

                <b>Code :</b>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" id="code_r" name="code_r" placeholder="Code" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="">
                  <div class="input-group-append">
                    <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal1" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search" on></i></span>
                  </div>
                </div>

              </div>


              <div class="col-lg-4"><b>Name :</b>
                <input class="form-control" style="margin-top: 5px; font-size: 13px" id="name_r" name="name_r" type="text" placeholder="Name" readonly="">
              </div>
              <div class="col-lg-4"><b>Amount :</b>
                <input class="form-control" name="amount_r" id="amount_r" style="margin-top: 5px; font-size: 13px" type="number" placeholder="Amount">
              </div>
              <div class="col-lg-12">
                <input class="form-control" name="reason_r" id="reason_r" style="margin-top: -10px; margin-bottom:5px; font-size: 13px" type="text" placeholder="Reason Of Receipts">
              </div>

            </div>
            <div class="row" style="margin-top: 0px">
              <div class="col-lg-12">

                <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white" onclick="add_entry_reciepts()"><i class=""></i> <b>Add Entry</b></button>
              </div>

            </div>
            <div class="row" style="margin-top: -7px">
              <div class="col-lg-12">
                <table class="table table-bordered table-responsive" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th style="border:1px solid black">
                        <center>Code</center>
                      </th>
                      <th style="border:1px solid black">
                        <center>Name</center>
                      </th>
                      <th style="border:1px solid black">
                        <center>Amount</center>
                      </th>
                         <th style="border:1px solid black">
                        <center>Reason</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="tbody1">

                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX -->
        <!-- XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX -->

        <div class="panel col-lg-6 col-md-6" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b> Payments</b></h3>
          </div>
          <div class="panel-body col-md-12 col-lg-12" style="border:1px solid #66615B; margin-top: -10px; padding:10px">
            <div id="f_msg" style="color:red; margin:10px;"></div>
            <div id="s_msg" style="color:green; margin:10px;"></div>

            <div class="row" style="margin-top: -7px">
              <div class="col-lg-4">
                <b>Code :</b>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="Code" name="code_p" id="code_p" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="">
                  <div class="input-group-append">
                    <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search"></i></span>
                  </div>
                </div>

              </div>


              <div class="col-lg-4"><b>Name :</b>
                <input class="form-control" name="name_p" id="name_p" style="margin-top: 5px; font-size: 13px" type="text" placeholder="Name" readonly="">
              </div>
              <div class="col-lg-4"><b>Amount :</b>
                <input class="form-control" name="amount_p" id="amount_p" style="margin-top: 5px; font-size: 13px" type="number" placeholder="Amount">
              </div>
                            <div class="col-lg-12">
                <input class="form-control" name="reason_p" id="reason_p" style="margin-top: -10px; margin-bottom:5px; font-size: 13px" type="text" placeholder="Reason Of Payments">
              </div>
            </div>
            <div class="row" style="margin-top: -7px">
              <div class="col-lg-12">
                <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; margin-top:7px; background-color: #4e73df;color:white" onclick="add_entry_payments()"><i class=""></i> <b>Add Entry</b></button>
              </div>
            </div>
            <div class="row" style="margin-top: -7px">
              <div class="col-lg-12">
                <table class="table table-bordered table-responsive" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th style="border:1px solid black">
                        <center>Code</center>
                      </th>
                      <th style="border:1px solid black">
                        <center>Name</center>
                      </th>
                      <th style="border:1px solid black">
                        <center>Amount</center>
                      </th>
                         <th style="border:1px solid black">
                        <center>Reason</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="tbody">

                  </tbody>
                </table>
              </div>
            </div>
          </div>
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
      readRecords();
      readRecords1();
      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) 


        });
      });
          $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records1 tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) 


        });
      });
    });

    function readRecords() {
      var read = "readrecord";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          readrecord: read
        },
        success: function(data, status) {
          $('#records').html(data);
        }

      });
    }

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

    function AddVendorDetails(user_id) {
      var vendor_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          vendor_id: vendor_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_p').val(data[0]);
          $('#name_p').val(data[1]);



        }

      });
    }

    function AddCustDetails(user_id) {
      var cust_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_p').val(data[0]);
          $('#name_p').val(data[1]);



        }

      });
    }

    function AddMiscDetails(user_id) {
      var misc_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          misc_id: misc_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_p').val(data[0]);
          $('#name_p').val(data[1]);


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
        function AddWholeDetails1(user_id) {
      var whole_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          whole_id: whole_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);
        }

      });
    }
          function AddWholeDetails(user_id) {
      var whole_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          whole_id: whole_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_p').val(data[0]);
          $('#name_p').val(data[1]);
        }

      });
    }
    

    function add_entry_payments() {
      var code_p = document.getElementById('code_p').value.trim();
      var name_p = document.getElementById('name_p').value.trim();
      var amount_p = document.getElementById('amount_p').value.trim();
      var reason_p = document.getElementById('reason_p').value.trim();
      var p_date = document.getElementById('date').value.trim();

      if (code_p == '' || name_p == '' || amount_p == '' || reason_p == '') {
        document.getElementById('f_msg').innerHTML = '<b>Error ...! Please Fill All information</b>';
        document.getElementById('s_msg').innerHTML = '';
        setTimeout(function() {
          $("#f_msg").empty();
        }, 3000);
      } else {
        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            code_p: code_p,
            name_p: name_p,
            amount_p: amount_p,
            reason_p: reason_p,
            p_date: p_date
          },
          dataType: 'json',
          success: function(data, status) {
            document.getElementById('entry_no').value = data[0];
            document.getElementById('closing_balance').value = data[1];
          }

        });


        $('#tbody').append('<tr> <td style="border:1px solid black">' + code_p + '</td>' + '<td style="border:1px solid black">' + name_p + '</td>' + '<td style="border:1px solid black">' + amount_p + '</td>'+ '<td style="border:1px solid black">' + reason_p + '</td> </tr>');
        document.getElementById('code_p').value = '';
        document.getElementById('name_p').value = '';
        document.getElementById('amount_p').value = '';
        document.getElementById('f_msg').innerHTML = '';
        document.getElementById('s_msg').innerHTML = '<b>Success ...! Data Enter</b>';
        setTimeout(function() {
          $("#s_msg").empty();
        }, 3000);
      }


    }

    function add_entry_reciepts() {
      var code_r = document.getElementById('code_r').value.trim();
      var name_r = document.getElementById('name_r').value.trim();
      var amount_r = document.getElementById('amount_r').value.trim();
      var reason_r = document.getElementById('reason_r').value.trim();
      var r_date = document.getElementById('date').value.trim();
      
      if (code_r == '' || name_r == '' || amount_r == '' || reason_r == '') {
        document.getElementById('f_msg_r').innerHTML = '<b>Error ...! Please Fill All information</b>';
        document.getElementById('s_msg_r').innerHTML = '';
        setTimeout(function() {
          $("#f_msg_r").empty();
        }, 3000);
      } else {
        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            code_r: code_r,
            name_r: name_r,
            amount_r: amount_r,
            reason_r : reason_r,
            r_date: r_date
          },
          dataType: 'json',
          success: function(data, status) {
            document.getElementById('entry_no').value = data[0];
            document.getElementById('closing_balance').value = data[1];
          }

        });


        $('#tbody1').append('<tr> <td style="border:1px solid black">' + code_r + '</td>' + '<td style="border:1px solid black">' + name_r + '</td>' + '<td style="border:1px solid black">' + amount_r + '</td>'+ '<td style="border:1px solid black">' + reason_r + '</td>  </tr>');
        document.getElementById('code_r').value = '';
        document.getElementById('name_r').value = '';
        document.getElementById('amount_r').value = '';
        document.getElementById('reason_r').value = '';
        document.getElementById('f_msg_r').innerHTML = '';
        document.getElementById('s_msg_r').innerHTML = '<b>Success ...! Data Enter</b>';
        setTimeout(function() {
          $("#s_msg_r").empty();
        }, 3000);
      }


    }

    function clear_fields() {
      document.getElementById('code_p').value = '';
      document.getElementById('name_p').value = '';
      document.getElementById('amount_p').value = '';
      document.getElementById('code_r').value = '';
      document.getElementById('name_r').value = '';
      document.getElementById('amount_r').value = '';

    }

    function Get_Day_Book_Entry_Data() 
    {
      var get_db_entry_data = document.getElementById('get_db_entry_data').value.trim();
      if (get_db_entry_data == '') {
        document.getElementById('f_msg_db').innerHTML = '<center><b>Error ...! Please Fill information</b><center>';
        document.getElementById('s_msg_db').innerHTML = '';
        setTimeout(function() {
          $("#f_msg_db").empty();
        }, 3000);
      } else {
        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            get_db_entry_data: get_db_entry_data
          },
         
          success: function(data, status) {
            //document.getElementById('entry_no').value = data[0];
           // document.getElementById('closing_balance').value = data[1];
          }

        });
      }

    }

    function Del_Day_Book_Entry_Data() 
    {
      var del_db_entry_data = document.getElementById('del_db_entry_data').value.trim();
      if (del_db_entry_data == '') {
        document.getElementById('f_msg_db_del').innerHTML = '<center><b>Error ...! Please Fill information</b><center>';
        document.getElementById('s_msg_db_del').innerHTML = '';
        setTimeout(function() {
          $("#f_msg_db_del").empty();
        }, 3000);
      } else {
        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            del_db_entry_data: del_db_entry_data
          },
          
          success: function(data, status) {
            //document.getElementById('entry_no').value = data[0];
            //document.getElementById('closing_balance').value = data[1];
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
              
                //  document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }

  </script>

  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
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
              <tbody id="records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>
        <div class="modal fade" id="Delete_Entry" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Select Entry To Delete</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">
            <h4 class="text-primary"> <b></b></h4>
            <div id="f_msg_db_del" style="color:red; margin:10px;"></div>
            <div id="s_msg_db_del" style="color:green; margin:10px;"></div>
            <input class="form form-control" id="del_db_entry_data" type="number" placeholder="Enter Day Book Entry To Delete" autofocus><br />
            <button class="btn btn-block" style="background-color: #4e73df; color:white; font-weight:bold;" onclick="Del_Day_Book_Entry_Data();">Delete Entry Data</button>
          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="Change_Entry" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Select Entry To Change</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="container">
            <h4 class="text-primary"> <b></b></h4>
            <div id="f_msg_db" style="color:red; margin:10px;"></div>
            <div id="s_msg_db" style="color:green; margin:10px;"></div>
            <input class="form form-control" id="get_db_entry_data" type="number" placeholder="Enter Day Book Entry To Change" autofocus><br />
            <button class="btn btn-block" style="background-color: #4e73df; color:white; font-weight:bold;" onclick="Get_Day_Book_Entry_Data();">Get Entry Data</button>
          </div>
        </div>
      </div>
    </div>
  </div>
    <div class="modal fade" id="cash_book" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Cash Book (Specify Date Range Here)</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">
            <form action="prints/scb_report.php" method="POST" target="_blank">
              <h4 class="text-primary"> <b></b></h4>
              <div id="f_msg_db_del" style="color:red; margin:10px;"></div>
              <div id="s_msg_db_del" style="color:green; margin:10px;"></div>
              Date From: <input class="form form-control" id="date_from" name="date_from" type="date" value="<?php echo date("Y-m-d"); ?>" autofocus><br />
              Date To: <input class="form form-control" id="date_to" name="date_to" type="date" value="<?php echo date("Y-m-d"); ?>" autofocus><br />
              <button class="btn btn-block" type="submit" style="background-color: #4e73df; color:white; font-weight:bold;">Show Report</button>
            </form>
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
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Vendors ...." autofocus><br />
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
