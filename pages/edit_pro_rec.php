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
if (isset($_POST['donee'])) {
  $gen_date = $_POST['gen_date'];
  $gen_name = $_SESSION['MEMBER_ID'];
  $query = "UPDATE pro_rec_invoices SET gen_date='$gen_date',gen_name='$gen_name' WHERE id='" . $_GET['pro_id'] . "'";
  if ($db->query($query)) {
    $db->query("DELETE FROM pro_rec_invoices_products WHERE pro_inv_id='" . $_GET['pro_id'] . "'");

    $query_exe_1 = $db->query("SELECT * FROM pro_rec_pro_list");
    if ($query_exe_1->num_rows > 0) {
      while ($row = $query_exe_1->fetch_assoc()) {
        $pro_id = $row['pro_id'];
        $pro_qty = $_POST['p_qty'.$row['id']];
        $pro_rate = $row['pro_rate'];
        $last_stk_invoice_id = $_GET['pro_id'];
        $store_info = $_POST['store_info'.$row['id']];
        $query_insert = "INSERT INTO pro_rec_invoices_products( pro_id, pro_qty, pro_inv_id,pro_rate,store_id) VALUES('$pro_id','$pro_qty','$last_stk_invoice_id','$pro_rate','$store_info')";
        $db->query($query_insert);
      }
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Product Receive List Has Been Updated Successfully.</b>
                  </div></div>';
      $db->query("DELETE FROM pro_rec_pro_list");
    }
  } else {
    echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong</b>
                  </div></div>';
  }
}

?>

<body class="">
  <div class="wrapper ">
    <div class="content">
      <a href="manage_pro_receive.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px;"><b>Product Receive List</b></button>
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
        $db->query("DELETE FROM pro_rec_pro_list");
        $query_stk  = $db->query("SELECT * FROM pro_rec_invoices WHERE id='" . $_GET['pro_id'] . "' AND gen_name='".$_SESSION['MEMBER_ID']."'")->fetch_assoc();
        ?>
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Edit Product Receive</b></h3>
          </div>
          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
            <form class="form-inline" method="POST" enctype="multipart/form-data">

              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Gen. Date:</b>
                  <input id="gen_date" name="gen_date" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $query_stk['gen_date']; ?>" placeholder="Enter Generated Date" required="" readonly="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">List # :</b>
                  <input id="stk_inv_num" name="stk_inv_num" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                                        echo $query_stk['id'];
                                                                                                                        ?>" placeholder="Enter Stock Invoice Number" readonly required="">
                <input type="hidden" name="hidden_id" class="hidden_id" value="<?php echo $query_stk['id']; ?>">
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Generator Name:</b>
                  <input id="gen_name" name="gen_name" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                                  $adder_id = $db->query("SELECT * FROM users WHERE id='".$query_stk['gen_name']."'")->fetch_assoc();
                 echo $adder_id['first_name'].' '.$adder_id['last_name'];?>" placeholder="Enter Generated Date" required="" readonly="">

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
                    
                      <th style="border:1px solid black; ">
                        <center>Store Info</center>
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

                    $db->query("DELETE FROM pro_rec_pro_list");
                    $query1 = "SELECT * FROM pro_rec_invoices_products WHERE pro_inv_id = '" . $_GET['pro_id'] . "'";
                    $exe1 = $db->query($query1);
                    
                    if ($exe1->num_rows > 0) { 

                      while ($result = $exe1->fetch_assoc()) {
                        $pro_id = $result['pro_id'];
                        $pro_qty = $result['pro_qty'];
                        $pro_rate = $result['pro_rate'];
                        $store_info1=$result['store_id'];
                        $adder_id=$_SESSION['MEMBER_ID'];
                        $query = $db->query("INSERT INTO pro_rec_pro_list(pro_id,pro_qty,pro_rate,store_id,adder_id) VALUES('$pro_id','$pro_qty','$pro_rate','$store_info1','$adder_id')");
                        
                      }
                      $select = $db->query("SELECT * FROM pro_rec_pro_list");
                      
                      while ($res = $select->fetch_assoc()) {
                        $query_fetch_pro = "SELECT * FROM products WHERE id = '" . $res['pro_id'] . "'";
                        $exe2 = $db->query($query_fetch_pro);
                        $result2 = $exe2->fetch_assoc();
                        
                       
                    ?>

                        <tr id="my_id<?php echo $result2['id']; ?>">
                          <td style="text-align:center; border:1px solid black"><?php echo $result2['product_code'] ?></td>
                          <td style="text-align:center; border:1px solid black"><?php echo $result2['product_detail']; ?></td>
                          <td style="text-align:center; border:1px solid black"><?php
                            // store info data
                            $store_data=$db->query('SELECT * FROM store_info');
                            $store_info="<select name='store_info".$res['id']."'>";
                            while($row=$store_data->fetch_assoc()) {
                                if($row['id']==$res['store_info'] ) {
                                    $store_info.="<option value='".$row['id']."' selected>".$row['store_information']."</option>";
                                } else {
                                    $store_info.="<option value='".$row['id']."'>".$row['store_information']."</option>";
                                }
                            }
                            $store_info.="</select>";
                            echo $store_info;
                          ?></td>
                         
                          <td style="text-align:center; border:1px solid black"><input type="number" id="p_qty<?php echo $res['id']; ?>" name="p_qty<?php echo $res['id']; ?>" value="<?php echo $res['pro_qty']; ?>" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(<?php echo  $res['id']; ?>)"  onfocus="func1(<?php echo  $res['id']; ?>)" onchange="func1(<?php echo  $res['id']; ?>)"/></td>
	                      <td style="text-align:center; border:1px solid black"> 
	                      <input type="number" id="rate<?php echo $res['id']; ?>" name="rate<?php echo $res['id']; ?>" value="<?php echo $res['pro_rate']; ?>" style="width:50px; border-radius:5px; border:2px solid black" readonly />
	                      </td>
		                  <td style="text-align:center; border:1px solid black" id="amount<?php echo $res['id']; ?>"><?php echo $res['pro_qty']* $res['pro_rate']; ?></td>
                          <td style="text-align:center; border:1px solid black">
                            <a style="text-decoration:none" onclick="del_product_from_list(<?php echo $result2['id']; ?>)"><i class="fa fa-trash"></i></a>
                          </td>
                        </tr>
                    <?php
                    
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>


              <div class="col-lg-6">
                <button type="submit" class="btn btn-primary" name="donee" style="width:150px; margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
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
  
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      //readRecords();
      read_pro_records();
      read_cat_records();
    //   read_purchase_pro_records();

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

        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 + val_price * 1 - p_discount * 1;


      });
    }   
    //   $("#search-box").keyup(function() {
    //     $.ajax({
    //       type: "POST",
    //       url: "readCountry.php",
    //       data: 'keyword=' + $(this).val(),
    //       beforeSend: function() {
    //         $("#search-box").css("background", "#FFFFFF");
    //       },
    //       success: function(data) {
    //         $("#suggesstion-box").show();
    //         $("#suggesstion-box").html(data);
    //         $("#search-box").css("background-color", "#FFFFFF");
    //       }
    //     });
    //   });
    // });
            $(function() {
    $("#skill_input").autocomplete({
        source: "pro_search.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_stk = ui.item.id;
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id_pro_rec: add_product_id_stk
         
          
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {
            
             $("#skill_input").val('');
             document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
             $("#purchase_order_table").append(data[1]);
             //var num = data[3]*1;
           // arr_ids.push(num);
            //count_tot();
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

    function Cal_Discount() {
      var p_net_amount = document.getElementById('p_amount').value;
      var p_total = document.getElementById('p_total').value;
      $("#p_discount").on("input", function() {
        var val_price = $(this).val();
        var p_carriage = document.getElementById('p_carriage').value;
        document.getElementById('p_amount').value = p_total * 1 + p_carriage * 1 - val_price * 1;
      });
    }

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

    function read_pro_records() {
      var read_pro_records = "read_pro_records";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_pro_records: read_pro_records
        },
        success: function(data, status) {
          $('#pro_records').html(data);
        }

      });
    }

    function read_purchase_pro_records() {
      var read_stk_pro_records = "read_stk_pro_records";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_stk_pro_records: read_stk_pro_records
        },
        dataType: 'json',
        success: function(data, status) {

          $('#purchase_order_table').html(data[0]);

        }

      });
    }


    // function add_product_in_list(add_product_id_stk) {

    //   $.ajax({
    //     url: "backend.php",
    //     type: 'post',
    //     data: {
    //       add_product_id_stk: add_product_id_stk
    //     },
    //     dataType: 'json',
    //     success: function(data, status) {

    //       if (data[0] == "Y") {

    //         document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
    //         document.getElementById('del_p_s_msg').innerHTML = "";
    //         document.getElementById('p_f_msg').innerHTML = "";
    //         $('#purchase_order_table').html(data[1]);
    //         setTimeout(function() {
    //           $("#p_s_msg").empty();
    //         }, 3000);
    //       }
    //       if (data[0] == "N") {
    //         $('#purchase_order_table').html(data[1]);
    //         document.getElementById('p_total').value = data[2];
    //         document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
    //         document.getElementById('del_p_s_msg').innerHTML = "";
    //         document.getElementById('p_s_msg').innerHTML = "";

    //         setTimeout(function() {
    //           $("#p_f_msg").empty();
    //         }, 3000);


    //       }

    //     }

    //   });

    // }
        function read_cat_records() {
      var read_cat_records = "read_cat_records";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_cat_records: read_cat_records
        },
        success: function(data, status) {
          $('#cat_records').html(data);
        }

      });
    }
        function add_cat_in_list(add_category_id_stk) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_category_id_stk: add_category_id_stk
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {

            document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product(s) Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
            

            // $('#purchase_order_table').html(data[1]);uncomment
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 3000);
          }
          if (data[0] == "N") {
            // $('#purchase_order_table').html(data[1]);uncomment
            document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product(s) Already Added In List</b></center>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_s_msg').innerHTML = "";

            setTimeout(function() {
              $("#p_f_msg").empty();
            }, 3000);


          }

        }

      });

    }
    function del_product_from_list(list_pro_id_pro) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          list_pro_id_pro_rec: list_pro_id_pro
        },
        success: function(data, status) {
          $('#my_id'+list_pro_id_pro).remove();
          document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Purchase Invoice List</b></center>";
          document.getElementById('p_s_msg').innerHTML = "";
          document.getElementById('p_f_msg').innerHTML = "";
          setTimeout(function() {
            $("#del_p_s_msg").empty();
          }, 3000);

        //   read_purchase_pro_records();
        }

      });

    }

    // function func1(id) {
    //   $("#p_qty" + id).on("input", function() {

    //     val_price = $(this).val();
    //     rate = $('#rate'+id).html();
    //   // alert(rate+" "+val_price);
    //     if (val_price.trim() < 0) {
    //       document.getElementById('p_qty' + id).value = 1;
    //       $('#amount'+id).html(val_price * rate);

    //     } else {
        
    //       $.ajax({
    //         url: "backend.php",
    //         type: 'post',
    //         data: {
    //           val_price_stk: val_price,
    //           val_id_stk: id
    //         },
    //         success: function(data, status) {
    //          $('#amount'+id).html(val_price * rate);

    //         }

    //       });
    //     }



    //   });

    // }
    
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
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Products ...." autofocus><br />
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Category</th>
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


</body>

</html>