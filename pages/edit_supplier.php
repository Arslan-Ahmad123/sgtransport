<?php
include '../includes/connection.php';
include '../includes/sidebar.php';

?>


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

  </style>
</head>

<div class="panel" style="margin-top: 0px">
  <?php
  if (isset($_POST['done'])) {

    $bank_account_num    = trim($_POST['bank_account_num']);
    $verify_acc = $db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='$bank_account_num'");
    if ($verify_acc->num_rows > 0) {
      $bank_account_detail = trim($_POST['bank_account_detail']);
      $s_name              = trim($_POST['s_name']);
      $s_address           = trim($_POST['s_address']);
      $s_contact           = trim($_POST['s_contact']);
      $s_fax               = trim(strtolower($_POST['s_fax']));
      $s_email             = trim($_POST['s_email']);
      $city                = trim($_POST['city']);
      $created_by          = trim($_SESSION['MEMBER_ID']);
      $created_date        = date("Y-m-d");
      if ($db->query("UPDATE suppliers SET code='$bank_account_num', detail='$bank_account_detail', name='$s_name', address='$s_address', contact='$s_contact', fax='$s_fax', email='$s_email', city='$city' WHERE id='" . $_POST['user_id'] . "'")) {
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Supplier Data Has Been Updated Successfully.</b>
                  </div></div>';
        echo '<br/>';
      } else {
        echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Supplier Code Not Allowed.</b>
                  </div></div>';
        echo '<br/>';
      }
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b> Supplier Code Does Not Exist.</b>
                  </div></div>';
      echo '<br/>';
    }
  }
  if (isset($_POST['user_id'])) {
    $data = $db->query("SELECT * FROM suppliers WHERE id='" . $_POST['user_id'] . "'")->fetch_assoc();
  ?>
    <a href="manage_suppliers" style="text-decoration:none;">
      <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Supplier(s)</b></button>
    </a>
    <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
      <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Supplier Info.</b></h3>

    </div>

    <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">


      <form role="form" method="post">
        <input type="hidden" name="user_id" value="<?php echo $_POST['user_id']; ?>" />
        <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />

        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;">Supplier Code:</b>
          </div>
          <div class="col-sm-5">
            <input id="bank_account_num" name="bank_account_num" type="text" class="form-control" value="<?php echo $data['code']; ?>" placeholder="Supplier Code" readonly>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;"> Supplier Detail:</b>
          </div>
          <div class="col-sm-5">
            <input class="form-control" placeholder="Supplier Detail" id="bank_account_detail" value="<?php echo $data['detail']; ?>" name="bank_account_detail" readonly>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;"> Name:</b>
          </div>
          <div class="col-sm-5">
            <input class="form-control" value="<?php echo $data['name']; ?>" placeholder="Name" id="s_name" name="s_name" requried>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;"> Address:</b>
          </div>
          <div class="col-sm-5">
            <input class="form-control" placeholder="Address" value="<?php echo $data['address']; ?>" id="s_address" name="s_address" required>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;"> Contact:</b>
          </div>
          <div class="col-sm-5">
            <input class="form-control" placeholder="Contact" id="s_contact" value="<?php echo $data['contact']; ?>" name="s_contact" required>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;"> Fax #:</b>
          </div>
          <div class="col-sm-5">
            <input class="form-control" placeholder="Fax #" value="<?php echo $data['fax']; ?>" id="s_fax" name="s_fax" required>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;"> Email:</b>
          </div>
          <div class="col-sm-5">
            <input class="form-control" type="email" placeholder="Email" value="<?php echo $data['email']; ?>" id="s_email" name="s_email" required>
          </div>
        </div>
        <div class="form-group row text-left text-primary">
          <div class="col-sm-3" style="padding-top: 5px;">
            <b style="color:black;">City:</b>
          </div>
          <div class="col-sm-5">
            <select class='form-control' name='city' required>
              <?php
              $city_acc = $db->query("SELECT city_name FROM city WHERE id='" . $data['city'] . "'")->fetch_assoc(); ?>
              <option value="<?php echo $data['city']; ?>"><?php echo ucfirst($city_acc['city_name']); ?></option>
              <?php
              if ($_SESSION['acc_level'] == '2') {
                $city_ver = $db->query("SELECT city FROM users WHERE id='" . $_SESSION['MEMBER_ID'] . "'")->fetch_assoc();
                //$city = $db->query("SELECT id,location FROM branches WHERE id='".$city_ver['city']."'");
              } else {
                $city = $db->query("SELECT id,city_name FROM city WHERE id!='" . $data['city'] . "'");
              }
              //$city = $db->query("SELECT id,location FROM branches WHERE id!='".$result['city']."'");
              if ($city->num_rows > 0) {
                while ($row_city = $city->fetch_assoc()) {
              ?>
                  <option value="<?php echo $row_city['id']; ?>" style="color: black"><?php echo ucfirst($row_city['city_name']); ?></option>
              <?php
                }
              }
              ?>

            </select>
          </div>
        </div>
        <hr>

        <button type="submit" name="done" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-edit fa-fw"></i><b>Update</b></button>
      </form>
    </div>
</div>
<?php
  }
?>

<?php
include '../includes/footer.php';
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>



<script type="text/javascript">
  var arr_ids = [];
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
    $("#bank_account_num").autocomplete({
      source: "search.php",
      select: function(event, ui) {
        event.preventDefault();
        var bank_account_num = ui.item.id;

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            bank_account_num: bank_account_num
          },
          dataType: 'json',
          success: function(data, status) {

            if (data[0] == "Y") {
              $("#bank_account_num").val(data[1]);
              $("#bank_account_detail").val(data[2]);
            }
            if (data[0] == "N") {
              $("#bank_account_num").val("");
              $("#bank_account_detail").val("");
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
    var tax = count * 15 / 100;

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
        document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Sale Invoice List</b></center>";
        document.getElementById('p_s_msg').innerHTML = "";
        document.getElementById('p_f_msg').innerHTML = "";
        setTimeout(function() {
          $("#del_p_s_msg").empty();
        }, 1000);
      }
    });

  }

  function func1(id) {

    $("#p_qty" + id).on("input", function() {
      val_price = $(this).val();
      if (val_price.trim() < 0) {
        document.getElementById('p_qty' + id).value = 1;
      } else {
        var val_product = document.getElementById('p_ratee' + id).innerHTML;

        document.getElementById('p_amount' + id).innerHTML = (val_product * val_price);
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