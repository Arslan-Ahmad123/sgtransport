<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if($_SESSION['MEMBER_ID']!=1){
  ?>
            <script type="text/javascript">
                    var conf = confirm("You are not allowed to access edit page...!");
                    if(conf){                      
                      window.location = "journal_entry_vouchers.php";
                    }
            </script>
<?php
}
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
$ciphering = "AES-128-CTR";
if(isset($_GET['v_id']))
$encryption = $_GET['v_id'];
else
$encryption = '';
$decryption_iv = '1234567891011121';
$decryption_key = "my name is shahzaib";
$options = 0;
$decryption=openssl_decrypt ($encryption, $ciphering,
    $decryption_key, $options, $decryption_iv);

$v_id = '';
$p_ref_num = '';
$v_name = '';
$p_inv_num = '';
$address = '';
$p_date = date('Y-m-d');
$city = '';
$remarks = '';
$new_arr =0;
$adder_id=$_SESSION['MEMBER_ID'];

if (isset($_POST['done'])) {
  $status = 0;
  $new_arr =1;
  // $voucher_no = ((trim($_POST['voucher_no']) == '') ? '' : $_POST['voucher_no']);
  $voucher_date = ((trim($_POST['voucher_date']) == '') ? '' : $_POST['voucher_date']);
  // $prepared_by = $_SESSION['MEMBER_ID'];
  // $cash_account_num = ((trim($_POST['cash_account_num']) == '') ? '' : $_POST['cash_account_num']);
  // $cash_account_detail = ((trim($_POST['cash_account_detail']) == '') ? '' : $_POST['cash_account_detail']);
  $validation = $db->query("SELECT * FROM journal_entry_voucher_list WHERE added_by = '".$_SESSION['MEMBER_ID']."'");
  if ($validation->num_rows==0) {
    echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                        <strong>Error...!</strong> Kindly Add Any Account Detail Data To Generate Voucher.
                        </div></div><br>';
  } else {
         
    $query = "UPDATE journal_entry_voucher SET voucher_date='$voucher_date' WHERE id='".$decryption."'";
    if ($db->query($query)) {
      $db->query("DELETE FROM journal_entry_voucher_data WHERE payment_voucher_id='".$decryption."'");
      $query_exe_1 = $db->query("SELECT * FROM journal_entry_voucher_list WHERE added_by = '".$_SESSION['MEMBER_ID']."'");
      if ($query_exe_1->num_rows > 0) {
        while ($row = $query_exe_1->fetch_assoc()) {
          $acc_title_id = $row['account_title_id'];
          $description = $_POST['description'.$row['id']];
          $added_date = $voucher_date;
          $voucher_payment_debit =$_POST['voucher_payment_debit'.$row['id']]; 
          $voucher_payment_credit =$_POST['voucher_payment_credit'.$row['id']]; 
          $payment_voucher_id = $decryption;
          $query_insert = "INSERT INTO journal_entry_voucher_data( acc_title_id, description, added_date, voucher_payment_debit, voucher_payment_credit, payment_voucher_id) VALUES('$acc_title_id','$description','$added_date','$voucher_payment_debit','$voucher_payment_credit','$payment_voucher_id')";
          $db->query($query_insert);
        }
$simple_string = $decryption;
$ciphering = "AES-128-CTR";

// Use OpenSSl Encryption method
$iv_length = openssl_cipher_iv_length($ciphering);
$options = 0;

// Non-NULL Initialization Vector for encryption
$encryption_iv = '1234567891011121';

// Store the encryption key
$encryption_key = "my name is shahzaib";

// Use openssl_encrypt() function to encrypt the data
$encryption = openssl_encrypt($simple_string, $ciphering,
      $encryption_key, $options, $encryption_iv);
        $id =$encryption;
        ?>
                <script type="text/javascript">                      
                      window.location = "edit_journal_entry_voucher.php?msg=1&v_id=<?php echo $id; ?>";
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
   if(isset($_GET['msg'])){
 	if($_GET['msg']==1){
 		  echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Journal Entry Voucher Has Been Updated Successfully.</b>
                  </div></div><br>';
        $query_remove_pro_list = $db->query("DELETE FROM journal_entry_voucher_list WHERE added_by='".$_SESSION['MEMBER_ID']."'");
 	}
 
 }
 ?>

      <?php 
      if(isset($_GET['v_id']) ){
        
        $data = $db->query("SELECT * FROM journal_entry_voucher WHERE id='".trim($decryption)."'")->fetch_assoc();
      if($new_arr == 0)
      {
          $db->query("DELETE FROM journal_entry_voucher_list WHERE added_by = '".$_SESSION['MEMBER_ID']."'");
          
      }
      ?>
      <a href="journal_entry_vouchers.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Journal Entry Voucher Lists</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Journal Entry Voucher</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Voucher No. :</b>
                <input id="voucher_no" name="voucher_no" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                            
                                                     echo $data['voucher_no'];
                                                                                                            
                                                                                                            ?>" placeholder="Enter Code" readonly>
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Date :</b>
                <input id="voucher_date" name="voucher_date" class="form-control col-lg-3 col-md-3" type="date" placeholder="Voucher Date" value="<?php echo $data['voucher_date']; ?>">
              </div>
            </div>
 <!--            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Cash Account :</b>
                <input id="cash_account_num" name="cash_account_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Prepared By" value="<?php //echo $data['cash_account_num']; ?>" readonly>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Cash Account Datail :</b>
                <input id="cash_account_detail" name="cash_account_detail" class="form-control col-lg-3 col-md-3" type="text" value="<?php //echo $data['cash_account_detail']; ?>" placeholder="Cash in hand" readonly>
              </div>
            </div> -->
   

                      
         

            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="form-group">
                <div class="form-group col-lg-6 col-sm-12">
                   <input type="text" class="form-control" style="margin-left: 13px; width: 300px;" placeholder="Search Journal Entry Account Here" name="skill_input" id="skill_input" autofocus="" /> 
                </div>
             
              </div>

              <hr style="background-color:black; margin-left: 14px; height: 2px">
            </div>
            <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_f_msg" style="color:red; margin:5px;"></div>
            <div class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px">
              <table class="table table-bordered table-responsive" style="color:black; border:1px solid black;">
                <thead>
                  <tr>
                    <th style="border:1px solid black">
                      <center>Account Code</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Account Title</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Description</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Debit</center>
                    </th>  
                    <th style="border:1px solid black">
                      <center>Credit</center>
                    </th>   
                    <th style="border:1px solid black">
                      <center>Action(s)</center>
                    </th>
                  </tr>
                </thead>
                <tbody id="journal_entry_voucher_table">
                    <?php 
                    $arr = [];
                    $str_arr  = '';
                    $num = 0;
                    $tot_d=0;
                    $tot_c=0;
                    $data_1 = $db->query("SELECT * FROM journal_entry_voucher_data WHERE payment_voucher_id='".trim($decryption)."'");
                    if($data_1->num_rows>0){
                      while($row = $data_1->fetch_assoc()){
                        $acc_code = $row['acc_title_id'];
                        $adder_id = $_SESSION['MEMBER_ID'];
                          $query = $db->query("INSERT INTO journal_entry_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')");
                          $id = $db->query("SELECT id FROM journal_entry_voucher_list WHERE added_by = '".$_SESSION['MEMBER_ID']."' ORDER BY id DESC LIMIT 1")->fetch_assoc();
                          array_push($arr, $id['id']);
                          
                        }
                      }
      $data_1 = $db->query("SELECT * FROM journal_entry_voucher_data WHERE payment_voucher_id='".trim($decryption)."'");
                    if($data_1->num_rows>0){
                      while($row = $data_1->fetch_assoc()){
                         $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$row['acc_title_id']."'")->fetch_assoc();
                               echo  '
                <tr id="my_id' . $arr[$num] . '">
                 <td style="text-align:center; border:1px solid black">' . $row['acc_title_id'] . '</td>
                <td style="text-align:center; border:1px solid black">'.$name['transactional_acc_name'].'</td>
                <td style="text-align:center; border:1px solid black"><input type="text" name="description'.$arr[$num].'" id="description' . $arr[$num] . '" value="'.$row['description'].'" style="border-radius:5px; border:1px solid black" required/></td>
             <td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment_debit'.$arr[$num].'" id="voucher_payment_debit' . $arr[$num] . '"  onfocus="func_price_d(' .$arr[$num].')" onclick="func_price_d(' .$arr[$num].')" onchange="func_price_d(' .$arr[$num].')" value="'.$row['voucher_payment_debit'].'"  style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
                <td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment_credit'. $arr[$num] .'" id="voucher_payment_credit' .  $arr[$num]  . '"  onfocus="func_price(' . $arr[$num] .')" onclick="func_price(' . $arr[$num] .')" onchange="func_price(' . $arr[$num] .')" value="'.$row['voucher_payment_credit'].'" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
                <td style="text-align:center; border:1px solid black">
                  <a style="text-decoration:none" onclick="del_data_from_list_vouchers(' . $arr[$num].')"><i class="fa fa-trash"></i></a>
                </td>
                </tr>';
                $tot_d = $tot_d + $row['voucher_payment_debit'];
                $tot_c = $tot_c + $row['voucher_payment_credit'];
                 $str_arr  .=  $arr[$num].',';
                                $num++;
                      }
                    }

                    ?>
                </tbody>
              </table>

            </div>
        <div class="col-md-6 col-lg-6" style="margin-left:-29px; margin-bottom: 10px">
              <input type="hidden" name="id_values" id="id_values" />
            </div>
            <div class="col-lg-6 col-md-6" style="padding:10px; margin-left:8px; margin-bottom: 10px; border:2px solid black">
              <center>
                              <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black;">Total Debit:</b>
              <input id="p_total_d" name="p_total_d" class="form-control col-lg-12 col-md-12" value="<?php echo $tot_d; ?>" type="number" placeholder="Total" required="" readonly="">
              </center>
              <br>
                            <center>
                            <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black;">Total Credit:</b>
              <input id="p_total_c" name="p_total_c" class="form-control col-lg-12 col-md-12" value="<?php echo $tot_c; ?>" type="number" placeholder="Total" required="" readonly="">
              </center>
            </div>
            <button type="submit" class="btn btn-primary btn-block" name="done" style=" margin-left: -5px;  color:white"><i class="fa fa-pencil"></i> <b>Update</b></button>

          </form>
        </div>
      </div>
<?php
}
?>

    </div>


  </div>

  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->
  
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  
 

  <script type="text/javascript">
      var arr_ids = [];
 var str = '<?php echo $str_arr; ?>';
 var str_split = str.split(",");
for(var j = 0;  j < str_split.length-1; j++){
  arr_ids.push(str_split[j]*1);

}


    
    $(document).ready(function() {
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
    $("#skill_input").autocomplete({
        source: "search.php",
        select: function( event, ui ) {
            event.preventDefault();
            var account_id_journal_voucher = ui.item.id;
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          account_id_journal_voucher: account_id_journal_voucher,
          added_by : <?php echo $_SESSION['MEMBER_ID']; ?>
          
        },
        dataType: 'json',
        success: function(data, status) {
        
          if (data[0] == "Y") {
            
             $("#skill_input").val('');
             document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Data Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
             $("#journal_entry_voucher_table").append(data[1]);
             var num = data[2]*1;
            arr_ids.push(num);
            count_tot();
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 1000);
          }
          if (data[0] == "N") {
              $("#skill_input").val('');
            //$('#purchase_order_table').html(data[1]);
            document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Data Already Added In List</b></center>";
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
            function count_tot_d(){
           var count = 0;
           var str = '';
             for(var i=0; i<arr_ids.length; i++){
              var ind = arr_ids[i];
              var amount = $("#voucher_payment_debit"+ind).val()*1;
              count = count + amount;
             }
             $("#p_total_d").val(count);
    }
    function count_tot(){
           var count = 0;
           var str = '';
             for(var i=0; i<arr_ids.length; i++){
              var ind = arr_ids[i];
              var amount_c = $("#voucher_payment_credit"+ind).val()*1;
              count = count + (amount_c);
             }
             $("#p_total_c").val(count);
    }

    function del_data_from_list_vouchers(voucher_id_jv) {
  
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          voucher_id_jv: voucher_id_jv,
          added_by_del : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        success: function(data, status) {
          $("#my_id"+voucher_id_jv).remove();
          var k = arr_ids.indexOf(voucher_id_jv);
          arr_ids.splice(k, 1);
          count_tot_d();
          count_tot();
          document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Data Deleted From Vouchers List</b></center>";
          document.getElementById('p_s_msg').innerHTML = "";
          document.getElementById('p_f_msg').innerHTML = "";
          setTimeout(function() {
          $("#del_p_s_msg").empty();
          }, 1000);
        }
      });
  
    }

  function func_price_d(id) {
      $("#voucher_payment_debit" + id).on("input", function() {
          count_tot_d();
      });
     
    }

    function func_price(id) {
    
      $("#voucher_payment_credit" + id).on("input", function() {
          count_tot();
      });
    }

    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);
  </script>



</body>

</html>