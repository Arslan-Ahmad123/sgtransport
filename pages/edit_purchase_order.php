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

  <link rel="stylesheet" href="../css/jquery-ui.css">
  <script src="../js/bootstrap.min.js"></script>
  <style>
    @media only screen and (max-width: 600px) {
      .setting {
        margin-left: -22px;
      }
    }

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
      width: 10%;
      overflow: hidden;
    }

    tr td {
      width: 10%;
      overflow: hidden;
    }

    .cart-item-center {
      margin: 20px 30px;
    }

    .cart-item-center1 {
      margin: 20px 30px;
    }

    #country-list {
      float: left;
      list-style: none;
      margin-top: -3px;
      padding: 0;
      width: 190px;
      position: absolute;
      z-index: 100
    }

    #country-list li {
      padding-top: 10px;
      padding-left: 10px;
      padding-right: 10px;
      bottom: 0;
      background: white;
      border-bottom: #bbb9b9 1px solid;
      width: 340px;
    }

    #country-list li:hover {
      background: #F0F0F0;
      cursor: pointer;
    }

    #search-box {
      padding: 10px;
      border: #a8d4b1 1px solid;
      border-radius: 4px;
    }
  </style>
</head>
<?php
$v_id = '';
$p_ref_num = '';
$v_name = '';
$p_inv_num = '';
$address = '';
$p_date = date('Y-m-d');
$city = '';
$remarks = '';
$new_arr = 0;
$adder_id = $_SESSION['MEMBER_ID'];
$edit_id = $_POST['edit_id'];
// Get data from purchase_order_invoice_products
$purchase_data = $db->query("select * from purchase_order_invoices WHERE id='$edit_id'")->fetch_assoc();



if (isset($_POST['update'])) {
  $status = 0;
  $new_arr = 1;
  $voucher_id = ((trim($_POST['voucher_id']) == '') ? '' : $_POST['voucher_id']);
  $edit_voucher_id = $_POST['edit_voucher_id'];
  //$created_date = date("Y-m-d");
  $prepared_by = $_SESSION['MEMBER_ID'];
  $p_tax = ((trim($_POST['p_tax']) == '') ? '' : $_POST['p_tax']);
  $company_name = ((trim($_POST['bank_account_nums']) == '') ? '' : $_POST['bank_account_nums']);
  $company_details = ((trim($_POST['bank_account_details']) == '') ? '' : $_POST['bank_account_details']);
  $concerned_person = ((trim($_POST['concerned_person']) == '') ? '' : $_POST['concerned_person']);
  $subject = ((trim($_POST['subject']) == '') ? '' : $_POST['subject']);
  $delivery_date = ((trim($_POST['delivery_date']) == '') ? '' : $_POST['delivery_date']);
  $covering_note = ((trim($_POST['covering_note']) == '') ? '' : $_POST['covering_note']);
  $validation = $db->query("SELECT code FROM suppliers WHERE code='$company_name'");
  if ($validation->num_rows == 0) {
    echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                        <strong>Error...!</strong> Kindly Add Any Account Detail Data To Generate Voucher.
                        </div></div><br>';
  } else {

    $query = "UPDATE purchase_order_invoices SET voucher_id='$voucher_id', company_name='$company_name', company_details='$company_details', concerned_person='$concerned_person',subject='$subject',delivery_date='$delivery_date',covering_note='$covering_note',prepared_by='$prepared_by',p_tax='$p_tax' WHERE id= '" . $edit_voucher_id . "'";
    if ($db->query($query)) {
      $last_cash_payment_id = $edit_voucher_id;
      $query_exe_1 = $db->query("SELECT * FROM purchase_order_invoices_pro_list WHERE adder_id = '" . $_SESSION['MEMBER_ID'] . "'");
      $db->query("DELETE FROM purchase_order_invoices_products WHERE purchase_order_inv_id= '" . $edit_voucher_id . "'");
      if ($query_exe_1->num_rows > 0) {
        while ($row = $query_exe_1->fetch_assoc()) {
          $pro_id = $row['pro_id'];
          $query_exe2 = $db->query("SELECT product_pur_rate FROM products WHERE id = '$pro_id'")->fetch_assoc();
          $pro_qty = $_POST['p_qty' . $row['id']];
          $added_date = $purchase_data['created_date'];
          $p_ratee = $query_exe2['product_pur_rate'];
          $purchase_order_inv_id = $last_cash_payment_id;
          $query_insert = "INSERT INTO purchase_order_invoices_products( pro_id, pro_qty, purchase_order_inv_id, pro_rate, added_date) VALUES('$pro_id','$pro_qty','$purchase_order_inv_id','$p_ratee','$added_date')";
          $db->query($query_insert);
        }

        $edit_id = $edit_voucher_id;
        $purchase_data = $db->query("select * from purchase_order_invoices WHERE id='" . $edit_id . "'")->fetch_assoc();
        $db->query("DELETE FROM purchase_order_invoices_pro_list WHERE adder_id='" . $_SESSION['MEMBER_ID'] . "'");
?>
        <script type="text/javascript">
          //window.location = "edit_purchase_order?msg=1";
        </script>
<?php

      }
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div><br>';
    }
  }
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">
      <?php
      if (isset($_GET['msg'])) {
        if ($_GET['msg'] == 1) {
          echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Purchase Order Voucher Has Been Generated Successfully.</b>
                  </div></div><br>';
          $query_remove_pro_list = $db->query("DELETE FROM purchase_order_invoices_pro_list WHERE adder_id='" . $_SESSION['MEMBER_ID'] . "'");
        }
      }
      ?>

      <?php
      if ($new_arr == 0) {
        $db->query("DELETE FROM purchase_order_invoices_pro_list WHERE adder_id = '" . $_SESSION['MEMBER_ID'] . "'");
      }
      ?>
      <a href="purchase_order_lists" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Purchase Order List(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Purchase Order</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off" />



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Order No. :</b>
                <input id="voucher_id" name="voucher_id" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                                    echo $purchase_data['voucher_id'];
                                                                                                                    ?>" placeholder="Enter Code" readonly>
                <input id="edit_voucher_id" name="edit_voucher_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                                                                                                                                echo $purchase_data['id'];
                                                                                                                                ?>" placeholder="Enter Code" readonly>

                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Date :</b>
                <input id="created_date" name="created_date" class="form-control col-lg-3 col-md-3" type="date" placeholder="Voucher Date" value="<?php echo date('Y-m-d'); ?>" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Company Name :</b>
                <input id="bank_account_nums" name="bank_account_nums" class="form-control col-lg-3 col-md-3" type="text" value="<?= $purchase_data['company_name'] ?>" placeholder="Search Company Name/Code" required>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Company Details :</b>
                <input id="bank_account_details" name="bank_account_details" class="form-control col-lg-3 col-md-3" type="text" value="<?= $purchase_data['company_details'] ?>" placeholder="Company Details" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Concern Person :</b>
                <input id="concerned_person" name="concerned_person" class="form-control col-lg-3 col-md-3" type="text" placeholder="Concern Person If Any...!" value="<?= $purchase_data['concerned_person'] ?>">
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Subject :</b>
                <input id="subject" name="subject" class="form-control col-lg-3 col-md-3" type="text" value="<?= $purchase_data['subject'] ?>" placeholder="Subject" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Delivery Date :</b>
                <input id="delivery_date" name="delivery_date" class="form-control col-lg-3 col-md-3" type="date" value="<?= $purchase_data['delivery_date'] ?>" placeholder="Delivery Date" required>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Covering Note :</b>
                <input id="covering_note" name="covering_note" class="form-control col-lg-3 col-md-3" type="text" value="<?= $purchase_data['covering_note'] ?>" placeholder="Covering Note" required>
              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="form-group">
                <div class="form-group col-lg-6 col-sm-12">
                  <input type="text" class="form-control" style="margin-left: 13px; width: 300px;" placeholder="Search Products Here" name="skill_input" id="skill_input" autofocus="" />
                </div>
              </div>
              <hr style="background-color:black; margin-left: 14px; height: 2px">
            </div>
            <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_f_msg" style="color:red; margin:5px;"></div>
            <div class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px;">
              <table class="table table-bordered" style="color:black; border:1px solid black;">
                <thead>
                  <tr>
                    <th style="border:1px solid black; ">
                      <center>Code</center>
                    </th>
                    <th style="border:1px solid black;">
                      <center>Name</center>
                    </th>

                    <th style="border:1px solid black; ">
                      <center>Qty</center>
                    </th>
                    <th style="border:1px solid black; ">
                      <center>Rate</center>
                    </th>
                    <th style="border:1px solid black; ">
                      <center>Amount</center>
                    </th>
                    <th style="border:1px solid black;">
                      <center>Actions</center>
                    </th>
                  </tr>
                </thead>
                <tbody id="purchase_order_table">
                  <?php
                  $arr = [];
                  $str_arr  = '';
                  $num = 0;
                  $tot_amt = 0;
                  $tot = 0;
                  $arr_id = [];
                  $sale_tax = 0;
                  $data_1 = $db->query("SELECT * FROM purchase_order_invoices_products WHERE purchase_order_inv_id='$edit_id'");
                  if ($data_1->num_rows > 0) {
                    while ($row = $data_1->fetch_assoc()) {

                      $pro_id = $row['pro_id'];
                      $adder_id = $_SESSION['MEMBER_ID'];
                      $checking = $db->query("SELECT * FROM purchase_order_invoices_pro_list WHERE pro_id='$pro_id' AND adder_id='$adder_id'");
                      if ($checking->num_rows == 0) {
                        // echo "working";
                        $query = $db->query("INSERT INTO purchase_order_invoices_pro_list(pro_id, adder_id) VALUES('$pro_id','$adder_id')");
                        $id = $db->query("SELECT id FROM purchase_order_invoices_pro_list WHERE adder_id = '" . $_SESSION['MEMBER_ID'] . "' ORDER BY id DESC")->fetch_assoc();
                        array_push($arr, $id['id']);
                      }
                    }
                  }
                  $result = $db->query("SELECT * FROM purchase_order_invoices_pro_list WHERE adder_id='" . $_SESSION['MEMBER_ID'] . "'");
                  $result1 = $db->query("SELECT * FROM purchase_order_invoices_products WHERE purchase_order_inv_id={$edit_id}");
                  if ($result->num_rows > 0 && $result1->num_rows > 0) {
                    while (($row = $result->fetch_assoc()) && ($order_products = $result1->fetch_assoc())) {
                      $result2 = $db->query("SELECT * FROM products WHERE id='" . $row['pro_id'] . "'")->fetch_assoc();
                      $result_id = $row['id'];
                      $result2_id = $result2['id'];
                      // $order_products=$db->query("SELECT * FROM purchase_order_invoices_products WHERE pro_id={$result2['id']}")->fetch_assoc();
                      $pro_qty = $order_products['pro_qty'];
                      $tot_amt += $pro_qty * $order_products['pro_rate'];
                      echo    "
                                        <tr id='my_id{$result2_id}'>
                                            <td style='text-align:center; border:1px solid black'>{$result2['product_code']}</td>
                                            <td style='text-align:center; border:1px solid black'>{$result2['product_detail']}</td>
                                            <td style='text-align:center; border:1px solid black'>
                                                <input type='number' name='p_qty{$result_id}' id='p_qty{$result_id}' value='{$pro_qty}' style='width:50px; border-radius:5px; border:2px solid black' onfocus='func1({$result_id})' onchange='func1({$result_id})' onclick='func1({$result_id})' />
                                            </td>
                                            <td style='text-align:center; border:1px solid black' class='p_ratee' id='p_ratee{$result_id}'>{$order_products['pro_rate']}</td>
                                            <td style='text-align:center; border:1px solid black' class='p_amount' id='p_amount{$result_id}'>" . $pro_qty * $order_products['pro_rate'] . "</td>
                                            <td style='text-align:center; border:1px solid black'>
        									        <a style='text-decoration:none' onclick='del_product_from_list_po({$result2_id},{$result_id})'><i class='fa fa-trash'></i></a>
        								    </td>
    								    </tr>
                                    ";
                      // onclick='calc1({$result_id})'

                      //$tot = $tot + $row['voucher_payment'];
                      $str_arr  .=  $arr[$num] . ',';
                      $num++;
                    }
                  }

                  ?>
                </tbody>
              </table>
            </div>
            <div class="col-md-6 col-lg-6" style="margin-left:-35px; margin-bottom: 10px">
              <input type="hidden" name="id_values" id="id_values" />
            </div>
            <div class="col-md-6 col-lg-6 form-inline" style="padding:10px; margin-left:8px; margin-bottom: 10px; border:2px solid black">
              <div class="col-md-6 col-lg-6">
                <b style="font-size: 15px; font-weight: bold;color: black;">Total Amt. :</b>
                <input id="total_amt" name="total_amt" class="form-control col-lg-10 col-md-10" type="number" value="<?= $tot_amt ?>" placeholder="Rent" required="" onclick="Cal_Total();" onchange="Cal_Total();" onfocus="Cal_Total();" readonly>
              </div>
              <div class="col-md-6 col-lg-6">
                <b class=" setting" style="font-size: 15px; font-weight: bold;color: black">Sales Tax in % :</b>
                <input id="p_tax" name="p_tax" class="form-control col-lg-10 col-md-10" value="<?php echo $purchase_data['p_tax']; ?>" type="number" placeholder="Sales Tax in %" required="">
              </div>
              <div class="col-md-6 col-lg-6">
                <b class=" " style="font-size: 15px; font-weight: bold;color: black; margin-bottom:20px;">Net Amt. :</b>
                <input id="net_amt" name="net_amt" class="form-control col-lg-10 col-md-10" type="number" placeholder="Net Amt." value="<?= $tot_amt += $tot_amt * $purchase_data['p_tax'] / 100 ?>" readonly>
              </div>
            </div>


            <div class="col-lg-12">
              <button type="submit" class="btn btn-primary btn-block" name="update" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
            </div>
            <input type="hidden" name="edit_id" value="<?php echo $purchase_data['id']; ?>" />
            <!-- <div class="container-fluid w-100 col-lg-6" id="prt_btn">
            <a href="#" style="width: 150px" class="print btn btn-primary float-right" onclick="printContent('print')"><i class="mdi mdi-printer mr-1"></i>Print</a>
        </div> -->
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
  <!-- jQuery library -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

  <!-- jQuery UI library -->
  <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>



  <script type="text/javascript">
    var arr_ids = [];
    var str = '<?php echo $str_arr; ?>';
    var str_split = str.split(",");
    for (var j = 0; j < str_split.length - 1; j++) {
      arr_ids.push(str_split[j] * 1);

    }
    console.log(arr_ids);
    $(document).ready(function() {
      // $(":input, a").attr("tabindex", "-1");

      //readRecords();
      //read_pro_records();
      // read_sale_pro_records();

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
      $("#p_tax").on("keyup", function() {
        count_tot();
      });
      $("#search-box").keyup(function() {
        $.ajax({
          type: "POST",
          url: "readCountry.php",
          data: 'keyword=' + $(this).val(),
          beforeSend: function() {
            $("#search-box").css("background", "#FFFFFF");
          },
          success: function(data) {
            $("#suggesstion-box").show();
            $("#suggesstion-box").html(data);
            $("#search-box").css("background-color", "#FFFFFF");
          }
        });
      });
    });
    $(function() {
      $("#bank_account_nums").autocomplete({
        source: "searchs.php",
        select: function(event, ui) {
          event.preventDefault();
          var bank_account_nums = ui.item.id;

          $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
              bank_account_nums: bank_account_nums
            },
            dataType: 'json',
            success: function(data, status) {

              if (data[0] == "Y") {
                $("#bank_account_nums").val(data[1]);
                $("#bank_account_details").val(data[2]);
              }
              if (data[0] == "N") {
                $("#bank_account_nums").val("");
                $("#bank_account_details").val("");
              }


            }

          });


        }
      });
    });

    $(function() {
      $("#skill_input").autocomplete({
        source: "pro_search.php",
        select: function(event, ui) {
          event.preventDefault();
          var add_product_id_sale = ui.item.id;

          $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
              add_product_id_po: add_product_id_sale,
              adder_id: <?php echo $_SESSION['MEMBER_ID']; ?>

            },
            dataType: 'json',
            success: function(data, status) {

              if (data[0] == "Y") {
                $("#skill_input").val('');
                document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
                document.getElementById('del_p_s_msg').innerHTML = "";
                document.getElementById('p_f_msg').innerHTML = "";
                $("#purchase_order_table").append(data[1]);
                var num = data[3] * 1;
                arr_ids.push(num);
                // total_func();
                count_tot();
                setTimeout(function() {
                  $("#p_s_msg").empty();
                }, 1000);
              }
              if (data[0] == "N") {
                $("#skill_input").val('');
                //$('#purchase_order_table').html(data[1]);
                document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
                document.getElementById('del_p_s_msg').innerHTML = "";
                document.getElementById('p_s_msg').innerHTML = "";
                setTimeout(function() {
                  $("#p_f_msg").empty();
                }, 3000);
              }


            }

          });


        }
      });
    });

    function count_tot() {
      var count = 0;
      var str = '';
      for (var i = 0; i < arr_ids.length; i++) {
        var ind = arr_ids[i];
        //str = str + arr_ids[i] +',';
        var amount = $("#p_amount" + ind).html() * 1;
        count = count + amount;
      }
      var p_tax = $("#p_tax").val();
      if (p_tax < 0) {
        $("#p_tax").val(0);
        p_tax = 0;
      }
      var tax = count * p_tax / 100;

      $("#total_amt").val(count);
      $("#net_amt").val(count + tax);

    }
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);


    $('#city').keydown(function() {

      //allow  backspace, tab, ctrl+A, escape, carriage return
      if (event.keyCode == 8 || event.keyCode == 9 ||
        event.keyCode == 27 || event.keyCode == 13 ||
        (event.keyCode == 65 && event.ctrlKey === true))
        return;
      if ((event.keyCode < 48 || event.keyCode > 57))
        event.preventDefault();

      var length = $(this).val().length;


      if (length > 11) {

        var str = $("#acc_contact").val();
        $("#acc_contact").val(str.substring(0, 11));
      } else {
        if (length == 4)
          $(this).val($(this).val() + '-');
      }

    });



    function del_product_from_list_po(list_pro_id_sale, tab_id) {
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          list_pro_id_po: list_pro_id_sale,
          adder_id_del: <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        success: function(data, status) {
          $("#my_id" + list_pro_id_sale).remove();
          var k = arr_ids.indexOf(tab_id);
          arr_ids.splice(k, 1);
          count_tot();
          //   total_func();
          document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Sale Invoice List</b></center>";
          document.getElementById('p_s_msg').innerHTML = "";
          document.getElementById('p_f_msg').innerHTML = "";
          setTimeout(function() {
            $("#del_p_s_msg").empty();
          }, 1000);
        }
      });

    }

    function total_func() {
      var tot_amt = $('#total_amt');
      var net_amt = $('#net_amt');
      // var price=$("#p_qty"+id).val();
      // var val_product =document.getElementById('p_ratee' + id).innerHTML;
      var all_tr = document.querySelectorAll('#purchase_order_table > tr');
      var new_total = 0;
      for (var i = 0; i < all_tr.length; i++) {
        var new_amount = document.querySelectorAll('#purchase_order_table tr .p_amount')[i].innerHTML;
        new_total += parseInt(new_amount);
      }
      tot_amt.val(new_total);
      net_amt.val(new_total += new_total * 15 / 100);
    }

    function calc1(id) {
      func1(id);
      var tot_amt = $('#total_amt');
      var net_amt = $('#net_amt');
      var price = $("#p_qty" + id).val();
      var val_product = document.getElementById('p_ratee' + id).innerHTML;
      var all_tr = document.querySelectorAll('#purchase_order_table > tr');
      var new_total = 0;
      for (var i = 0; i < all_tr.length; i++) {
        var new_amount = document.querySelectorAll('#purchase_order_table tr .p_amount')[i].innerHTML;
        new_total += parseInt(new_amount);
      }
      tot_amt.val(new_total);
      net_amt.val(new_total += new_total * 15 / 100);

    }

    function func1(id) {

      $("#p_qty" + id).on("input", function() {
        val_price = $(this).val();

        if (val_price.trim() < 0) {
          document.getElementById('p_qty' + id).value = 1;
        } else {
          var val_product = document.getElementById('p_ratee' + id).innerHTML;

          document.getElementById('p_amount' + id).innerHTML = (val_product * val_price);
          console.log(arr_ids);
          count_tot();
        }
      });
    }

    function func_price(id) {
      $("#p_price" + id).on("input", function() {

        val_price = $(this).val();
        var val_amount = document.getElementById('p_price' + id).value;
        var val_qty = document.getElementById('p_qty' + id).value;
        document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
        count_tot();
      });
    }

    function check_invoice_status() {
      var val = $("#sale_status").val();
      if (val == 1) {
        $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input onclick="Cal_Advance();"  onchange="Cal_Advance();" id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance">');
      } else {
        var val = $("#p_adv_amount").val() * 1;
        var val1 = document.getElementById('p_amount').value * 1;
        document.getElementById('p_amount').value = val + val1;

        $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance" readonly>');

      }
    }
  </script>

</body>

</html>