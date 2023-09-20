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

  </style>

  <script>
    function printContent(el) {
      var restorepage = document.body.innerHTML;
      var printcontent = document.getElementById(el).innerHTML;
      document.getElementById("prt_btn").innerHTML = " ";
      document.body.innerHTML = printcontent;
      window.print();
      document.body.innerHTML = restorepage;
    }
  </script>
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
$stk_id='';
if(isset($_GET['stk_id'])) {
    $stk_id=$_GET['stk_id'];
}
if (isset($_POST['done'])) {
  $gen_date = $_POST['gen_date'];
  $gen_name = $_SESSION['MEMBER_ID'];
  $remarks = trim($_POST['remarks']);
  $store_name = $_POST['store_name'];
  $stk_id=$_POST['stk_inv_num'];
  $query = "UPDATE stk_invoices_issue SET gen_date='$gen_date',gen_name='$gen_name',remarks='$remarks',store_name='$store_name' WHERE id='".$stk_id."'";
  if ($db->query($query)) {
    $db->query("DELETE FROM stk_invoices_products_issue WHERE stk_inv_id='" .$stk_id. "'");
      
    $query_exe = $db->query("SELECT * FROM stk_invoices_issue ORDER BY id DESC LIMIT 1")->fetch_assoc();
    $last_stk_invoice_id = $query_exe['id'];
    $query_exe_1 = $db->query("SELECT * FROM stk_pro_list_issue");
    if ($query_exe_1->num_rows > 0) {
      while ($row = $query_exe_1->fetch_assoc()) {
        $pro_id = $row['pro_id'];
        $pro_qty = $_POST['p_qty'.$row['id']];
        $unit = $_POST['unit'.$row['id']];
        $query_insert = "INSERT INTO stk_invoices_products_issue( pro_id, pro_qty, stk_inv_id, unit) VALUES('$pro_id','$pro_qty','$stk_id','$unit')";
        $db->query($query_insert);
      }
      $db->query("DELETE * FROM stk_pro_list_issue");
      ?>
                <script type="text/javascript">                      
                    //   window.location = "stock_issue?msg=1";
                  </script>
                  <?php
     
    }
  } else {
           ?>
                <script type="text/javascript">                      
                    //   window.location = "stock_issue?msg=2";
                  </script>
                  <?php

  }
}



?>

<body class="">
  <div class="wrapper ">
    <div class="content">
      <a href="manage_stk_issue" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px;"><b>Stock issue List(s)</b></button>
      </a>
      <div id="print">
        <style>
          tr th {
            width: 20%;
            overflow: hidden;
          }

          tr td {
            width: 20%;
            overflow: hidden;
          }

          @media only screen and (max-width: 600px) {
            .setting {
              margin-left: -22px;
            }

            .print {
              float: left !important;
              margin-left: -17px;
              margin-top: 10px;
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

          .cart-item-center {
            margin: 20px 30px;
          }

          .cart-item-center1 {
            margin: 20px 30px;
          }
        </style>
         <?php
        $db->query("DELETE FROM stk_pro_list_issue");
        if(isset($_GET['msg'])){
            if($_GET['msg']==1){
                 echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Stock issue List Has Been Generated Successfully.</b>
                  </div></div>';
      $query_remove_pro_list = $db->query("DELETE FROM stk_pro_list_issue");
            }else if($_GET['msg']==2){
                    echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong</b>
                  </div></div>';
                  $query_remove_pro_list = $db->query("DELETE FROM stk_pro_list_issue");
            }
        }
        $issue_data=$db->query("SELECT * FROM stk_invoices_issue WHERE id='".$stk_id."'")->fetch_assoc();
        ?>
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Stock issue</b></h3>
          </div>
          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
            <form class="form-inline" method="POST" enctype="multipart/form-data">

              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Gen. Date:</b>
                  <input id="gen_date" name="gen_date" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $issue_data['gen_date']; ?>" placeholder="Enter Generated Date" required="" readonly="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">List # :</b>
                  <input id="stk_inv_num" name="stk_inv_num" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                                        echo $issue_data['id'];
                                                                                                                        ?>" placeholder="Enter Purchase Invoice Number" readonly required="">
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Generator Name:</b>
                  <input id="gen_name" name="gen_name" class="form-control col-lg-3 col-md-3" type="text" value="<?php $user_query = $db->query("SELECT * FROM users WHERE id='" . $_SESSION['MEMBER_ID'] . "'")->fetch_assoc();
                                                                                                                  echo $user_query['first_name'].' '.$user_query['last_name']; ?>" placeholder="Enter Generated Date" required="" readonly="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Remarks :</b>
                  <input id="remarks" name="remarks" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $issue_data['remarks'];?>" placeholder="Enter Remarks" required="">
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Store Name:</b>
                  <select class='form-control col-lg-3 col-md-3' name='store_name' id="store_name" required>
                  <?php
                  $store_data=$db->query("SELECT * FROM store_info");
                  while($row=$store_data->fetch_assoc()) {
                  ?>
                    <option value="1" <?php if($issue_data['store_name']==$row['id']) echo "selected"; ?>><?= $row['store_information']; ?></option>
                  <?php } ?>
                  </select> 
               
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
              <div class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px">
                <table class="table table-bordered" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th style="border:1px solid black; ">
                        <center>Code</center>
                      </th>
                      <th style="border:1px solid black;">
                        <center>Name</center>
                      </th>
                      <th style="border:1px solid black;">
                        <center>Unit</center>
                      </th>
                    
                      <th style="border:1px solid black; ">
                        <center>Qty</center>
                      </th>
                      <th style="border:1px solid black;">
                        <center>Actions</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                      <?php
                    $db->query("DELETE FROM stk_pro_list_issue");
                    $query1 = "SELECT * FROM stk_invoices_products_issue WHERE stk_inv_id = '" . $stk_id . "'";
                    $exe1 = $db->query($query1);
                    
                    if ($exe1->num_rows > 0) {
                        $unit_id=[];
                        $ratee=[];

                      while ($result = $exe1->fetch_assoc()) {
                        $pro_id = $result['pro_id'];
                        $pro_qty = $result['pro_qty'];
                        $pro_rate = $result['pro_rate'];
                        // $store_info1=$result['store_info'];
                        // $add_less=$result['add_less'];
                        $adder_id=$_SESSION['MEMBER_ID'];
                        $query = $db->query("INSERT INTO stk_pro_list_issue(pro_id,pro_qty,adder_id) VALUES('$pro_id','$pro_qty','$adder_id')");
                        array_push($unit_id,$result['unit']);
                        array_push($ratee,$result['pro_rate']);
                      }
                      $select = $db->query("SELECT * FROM stk_pro_list_issue");
                        $inc=0;
                      while ($res = $select->fetch_assoc()) {
                        $query_fetch_pro = "SELECT * FROM products WHERE id = '" . $res['pro_id'] . "'";
                        $exe2 = $db->query($query_fetch_pro);
                        $result2 = $exe2->fetch_assoc();
                        // product info data
                        $product_data=$db->query('SELECT * FROM product_unit');
                        $product_info="<select name='unit".$res['id']."'>";
                        while($row=$product_data->fetch_assoc()) {
                            $selected="";
                            if($unit_id[$inc]==$row['id']) {
                                $selected="selected";
                            } else {
                                $selected="";
                            }
                            $product_info.="<option value='".$row['id']."' ".$selected.">".$row['product_unit']."</option>";
                        }
                        $product_info.="</select>";
                        
                       
                    ?>

                        <tr id="my_id<?php echo $result2['id']; ?>">
                            <td style="text-align:center; border:1px solid black"><?php echo $result2['product_code'] ?></td>
                            <td style="text-align:center; border:1px solid black"><?php echo $result2['product_detail']; ?></td>
                            <td style="text-align:center; border:1px solid black"><?php echo $product_info; ?></td>
                         
                            <td style="text-align:center; border:1px solid black"><input type="number" class="p_qty" id="p_qty<?php echo $res['id']; ?>" name="p_qty<?php echo $res['id']; ?>" value="<?php echo $res['pro_qty']; ?>" style="width:50px; border-radius:5px; border:2px solid black" onkeyup="func2()" /></td>
                            <td style="text-align:center; border:1px solid black">
                            <a style="text-decoration:none" onclick="del_product_from_list(<?php echo $result2['id']; ?>)"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                        
                        
                        
                        
                        
                        
                    <?php
                    $inc++;
                    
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
              <b  style="font-size: 15px; font-weight: bold;color: black;">Total Quantity :</b>
              <input id="total_qty1" name="total_qty1" class="form-control col-lg-10 col-md-10" type="number" value="0" placeholder="Rent" readonly>
              <!--="" onclick="Cal_Total();"  onchange="Cal_Total();" onfocus="Cal_Total();"-->
            </div>
            <!--    <div class="col-md-6 col-lg-6">-->
            <!--  <b class=" setting" style="font-size: 15px; font-weight: bold;color: black">Sales Tax in % :</b>-->
            <!--  <input id="p_total" name="p_total" class="form-control col-lg-10 col-md-10" value="15" type="number" placeholder="Sales Tax in %" required="" readonly="">-->
            <!--</div>-->
            <!--    <div class="col-md-6 col-lg-6">-->
            <!--  <b class=" " style="font-size: 15px; font-weight: bold;color: black; margin-bottom:20px;">Net Amt. :</b>-->
            <!--  <input id="net_amt" name="net_amt" class="form-control col-lg-10 col-md-10" type="number" placeholder="Net Amt." value="0" readonly>-->
            <!--</div>-->
            </div>


              <div class="col-lg-6">
                <button type="submit" class="btn btn-primary" name="done" style="width:150px; margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
              </div>
              <!-- <div class="container-fluid w-100 col-lg-6" id="prt_btn">
                <a href="#" style="width: 150px" class="print btn btn-primary float-right" onclick="printContent('print')"><i class="mdi mdi-printer mr-1"></i>Print</a>
              </div> -->
            </form>
          </div>

        </div>
      </div>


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
 var p_qtys=document.querySelectorAll('.p_qty');
 for(var i=0;i<p_qtys.length;i++) {
     arr_ids.push(p_qtys[i]);
 }
 
    $(document).ready(function() {
        func2();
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
    $("#skill_input").autocomplete({
        source: "pro_search.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_sale = ui.item.id;
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_stk_issue: add_product_id_sale,
          adder_id:<?php echo $_SESSION['MEMBER_ID']; ?>
          
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {
            
             $("#skill_input").val('');
             document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
             $("#purchase_order_table").append(data[1]);
             var num = data[3]*1;
            arr_ids.push(num);
           // count_tot();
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

        function total_quantity1() {
            var pro_qty=document.getElementsByClassName('p_qty');
            var t_qty=document.getElementById('total_qty1');
            var t_amt=0;
            for(var i=0;i<arr_ids.length;i++) {
                var amt=parseInt(pro_qty[i].value);
                if(amt==0 || amt>0) {
                    t_amt+=amt;
                }
            }
            t_qty.value=t_amt;
        }
        function func2() {
            total_quantity1();
        }

        function count_tot(){
           var count = 0;
           var str = '';
             for(var i=0; i<arr_ids.length; i++){
              var ind = arr_ids[i];
              //str = str + arr_ids[i] +',';
              var amount = $("#p_amount"+ind).html()*1;
              count = count + amount;
             }
             var car = $("#p_carriage").val()*1;
             var dis = $("#p_discount").val()*1;
             var adv = $("#p_adv_amount").val()*1;
             Cal_Carriage();
             Cal_Discount();
             Cal_Advance();
             $("#p_total").val(count);
             $("#p_amount").val(count+car-dis-adv);
             //$("#id_values").val(str.slice(0,-1));
        }
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);

    function Cal_Carriage() {
      var p_net_amount = document.getElementById('p_total').value;
      $("#p_carriage").on("input", function() {

        var val_price = $(this).val();
        var adv = $("#p_adv_amount").val()*1;
        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 +val_price * 1 - p_discount*1 - adv*1;



      });
    }

    function Cal_Discount() {
      var p_net_amount = document.getElementById('p_total').value;
      $("#p_discount").on("input", function() {
        var val_price = $(this).val();

        var adv = $("#p_adv_amount").val()*1;
        var p_carriage = document.getElementById('p_carriage').value;
        document.getElementById('p_amount').value = p_net_amount * 1 - val_price * 1 + p_carriage * 1 - adv;
      });
    }
    function Cal_Advance() {
      var p_net_amount = document.getElementById('p_total').value;
      $("#p_adv_amount").on("input", function() {
        var val_price = $(this).val();
        var p_carriage = document.getElementById('p_carriage').value;
        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 - val_price * 1 + p_carriage*1 - p_discount*1;
      });
    }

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
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val(data[4]);
          $('#add_cust').val('1');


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
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val(data[4]);
          $('#add_cust').val('1');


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
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val('');
          $('#add_cust').val('1');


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
          $('#s_code').val(data[0]);
          $('#s_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val('');
        }
      });
    }

    function del_product_from_list(list_pro_id_sale, tab_id) {
    
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          list_pro_id_stock_issue: list_pro_id_sale,
          adder_id:<?php echo $_SESSION['MEMBER_ID']; ?>
        },
        success: function(data, status) {
          $("#my_id"+list_pro_id_sale).remove();
          var k = arr_ids.indexOf(tab_id);
          arr_ids.splice(k, 1);
          func2();
         // count_tot();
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
          var val_product = document.getElementById('rate' + id).value;
          document.getElementById('amount' + id).innerHTML = (val_product*1 * val_price);
          //count_tot();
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
    function check_invoice_status(){
      var val = $("#sale_status").val();
      if(val==1){
         $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input onclick="Cal_Advance();"  onchange="Cal_Advance();" id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance">');
      }
      else{
        var val = $("#p_adv_amount").val()*1;
        var val1 = document.getElementById('p_amount').value*1;
        document.getElementById('p_amount').value = val+val1;

        $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance" readonly>');
        
      }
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
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Products ...." autofocus><br />
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
            
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Action</th>
              </tr>
              <tbody id="pro_records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black">Search Vendor</h5>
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

                <th style="text-align:center; color: black">Code</th>
                <th style="text-align:center; color: black">Name</th>
                <th style="text-align:center; color: black">Action</th>
              </tr>
              <tbody id="records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="Add_Category" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Select Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
           
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                
                <th style="text-align:center; color:black">Category</th>
                <th style="text-align:center; color:black">Products</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="cat_records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>



</body>

</html>