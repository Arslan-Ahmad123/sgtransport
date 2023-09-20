<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='7' || $_SESSION['acc_level']=='8') {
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


if (isset($_POST['done'])) {
    $created_date=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    $db->query("INSERT INTO scrab_sale(created_by,created_at) VALUES('$created_by','$created_date')");
    $purchase=$db->query('SELECT * FROM scrab_sale ORDER BY id DESC LIMIT 1')->fetch_assoc();
    $ss_id=$purchase['id'];
    // $length_count=intval($_POST['length-count']);
    for($i=0;$i<count($_POST['item_id']);$i++) {
        $item_id=$_POST['item_id'][$i];
        $amt=$_POST['amt'][$i];
        $desc=$_POST['desc'][$i];
        $db->query("INSERT INTO ss_lists(ss_id,item_id,description,amt) VALUES('$ss_id','$item_id','$desc','$amt')");
    }
 ?>
        <script type="text/javascript">                      
                      window.location = "scrab_sale?msg=1";
                  </script>
        <?php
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
                      <strong>Success...!</strong> <b>Scrap Sale Has Been Generated Successfully.</b>
                  </div></div><br>';
 	}
 }
 ?>
      <a href="manage_scrab_sale" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Scrap Sale Lists</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Scrap Sale</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Voucher No. :</b>
                <input id="voucher_no" name="voucher_no" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                            include("../includes/connection.php");
                                                                                                            $q = "SELECT * FROM scrab_sale ORDER BY id DESC LIMIT 1";
                                                                                                            $exe = $db->query($q);
                                                                                                            if ($exe->num_rows > 0) {
                                                                                                              $res = $exe->fetch_assoc();
                                                                                                              echo ($res['id'] + 1).'-SS';
                                                                                                            } else {
                                                                                                              echo '1-SS';
                                                                                                            }
                                                                                                            ?>" placeholder="Enter Code" readonly>
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Date :</b>
                <input id="voucher_date" name="voucher_date" class="form-control col-lg-3 col-md-3" type="date" placeholder="Voucher Date" value="<?php echo date('Y-m-d'); ?>">
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Created By :</b>
                <input type="text" name="created_by" id="created_id" class="form-control col-lg-3 col-md-3" placeholder="Created By" value="<?php
                        $user=$db->query("SELECT * FROM users WHERE id='".$_SESSION['MEMBER_ID']."'")->fetch_assoc();
                        echo $user['first_name'].' '.$user['last_name'];
                    ?>" readonly>
                <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
              </div>
            </div>
   

                      
         

            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="form-group">
                <div class="form-group col-lg-6 col-sm-12">
                   <input type="text" class="form-control" style="margin-left: 13px; width: 300px;" placeholder="Search Item" name="skill_input" id="skill_input" autofocus="" /> 
                </div>
             
              </div>

              <hr style="background-color:black; margin-left: 14px; height: 2px">
            </div>
            <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_s_msg" style="color:green; margin:5px; "></div>
            <div id="p_f_msg" style="color:red; margin:5px;"></div>
            <div class="col-md-12 col-lg-12" style=" margin-left:-25px;margin-bottom: 10px">
              <table class="table table-bordered table-responsive" style="color:black; border:1px solid black;">
                <thead>
                  <tr>
                    <th style="border:1px solid black">
                      <center>Item</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Description</center>
                    </th>
                    <th style="border:1px solid black">
                      <center>Amount</center>
                    </th>   
                    <th style="border:1px solid black">
                      <center>Action(s)</center>
                    </th>
                  </tr>
                </thead>
                <tbody id="purchase_order_table">

                </tbody>
              </table>

            </div>
        <div class="col-md-6 col-lg-6" style="margin-left:-35px; margin-bottom: 10px">
              <input type="hidden" name="id_values" id="id_values" />
            </div>
            <div class="col-lg-6 col-md-6" style="padding:10px; margin-left:8px; margin-bottom: 10px; border:2px solid black">
              <center>
                            <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black;">Total :</b>
              <input id="total" name="total" class="form-control col-lg-12 col-md-12" value="0" type="number" placeholder="Total" required="" readonly="">
              </center>

            </div>
            <button type="submit" class="btn btn-primary btn-block" name="done" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>

          </form>
        </div>
      </div>


    </div>


  </div>

  <?php
}else{
    ?>
  <script type="text/javascript">
    window.location = "index";
  </script>
    <?php
}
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
        source: "search_pro_item.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_sale = ui.item.id;
            $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
              add_purchase_item5: add_product_id_sale
              
            },
            dataType: 'json',
            success: function(data, status) {
    
            if (data[0] == "Y") {
                var num = data[3]*1;
                if(arr_ids.includes(num)) {
                    $("#skill_input").val('');
                
                    //$('#purchase_order_table').html(data[1]);
                    
                    
                    document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
                    document.getElementById('del_p_s_msg').innerHTML = "";
                    document.getElementById('p_s_msg').innerHTML = "";
                    setTimeout(function() {
                      $("#p_f_msg").empty();
                    }, 3000);
                } else {
                    arr_ids.push(num);
                     $("#skill_input").val('');
                     document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Overtime Successfully Added In List</center></b>";
                    document.getElementById('del_p_s_msg').innerHTML = "";
                    document.getElementById('p_f_msg').innerHTML = "";
                     $("#purchase_order_table").append(data[1]);
                     
                    count_tot();
                    setTimeout(function() {
                      $("#p_s_msg").empty();
                    }, 1000);
                }
            }
              if (data[0] == "N") {
                  $("#skill_input").val('');
                $('#purchase_order_table').html(data[1]);
                document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Not Found</b></center>";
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
    function count_tot(){
           var count = 0;
           var str = '';
             for(var i=0; i<arr_ids.length; i++){
              var ind = arr_ids[i];
        
              //str = str + arr_ids[i] +',';
              var amount = $("#voucher_payment"+ind).val()*1;
              
              count = count + amount;
             }
        
             $("#p_total").val(count);
    }
    function calc_tot() {
        var amts=$(".amt");
        var total=0;
        for(var i=0;i<amts.length;i++) {
            if(amts[i].value!='0' && amts[i].value!='')
            total+=parseFloat(amts[i].value);
        }
        $('[name=total]')[0].value=total.toFixed(2);
    }

    function del_data_from_list_vouchers(voucher_id) {
      alert(voucher_id);
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          voucher_id: voucher_id,
          added_by_del : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        success: function(data, status) {
          $("#my_id"+voucher_id).remove();
          var k = arr_ids.indexOf(voucher_id);
          arr_ids.splice(k, 1);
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
    function removeItem(event) {
        // document.querySelector("#purchase_order_table #id"+id).remove();
        // var count=$("#length-count").val();
        // count=parseInt(count)-1;;
        // console.log(count);
        // $("#length-count").val(count);
        var id=event.target.parentElement.closest("tr").getAttribute('id');
        console.log(id);
        arr_ids=arr_ids.filter((item)=>{
            return item != id;
        });
        event.target.parentElement.closest("tr").remove();
        
        calc_tot();
    }

    function func_price(id) {
      $("#voucher_payment" + id).on("input", function() {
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