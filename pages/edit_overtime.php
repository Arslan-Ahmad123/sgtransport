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
$new_arr =0;
$adder_id=$_SESSION['MEMBER_ID'];
$edit_id=$_POST['edit_id'];

if (isset($_POST['donee'])) {
    $edit_id=$_POST['edit_id'];
    $db->query("DELETE FROM overtime_list WHERE ot_id='$edit_id'");
    for($i=0;$i<count($_POST['emp_id']);$i++) {
        $emp_id=$_POST['emp_id'][$i];
        $description=$_POST['description'][$i];
        $amt=$_POST['amt'][$i];
        // $amt_per_hour=$_POST['amt_h'][$i];
        $db->query("INSERT INTO overtime_list(ot_id,emp_name,description,amt) VALUES('$edit_id','$emp_id','$description','$amt')");
    }
    
}
$overtime=$db->query("SELECT * FROM overtime WHERE id='$edit_id'")->fetch_assoc();


?>

<body class="">
  <div class="wrapper ">
    <div class="content">
<?php
   if(isset($_GET['msg'])){
 	if($_GET['msg']==1){
 		  echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Overtime Has Been Updated Successfully.</b>
                  </div></div><br>';
 	}
 
 }
 ?>
      <a href="manage_overtime" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Other Incentives List(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Edit Other Incentives</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Voucher No. :</b>
                <input id="voucher_id" name="voucher_id" class="form-control col-lg-3 col-md-3" type="text" value="<?= $overtime['id']."-OI" ?>" placeholder="Enter Code" readonly>
                                                                                                            
                <input type="hidden" name="id" value="<?= $id ?>"/>
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Created By :</b>
                <input type="text" name="created_by" id="created_id" class="form-control col-lg-3 col-md-3" placeholder="Created By" value="<?php
                        $user=$db->query("SELECT * FROM users WHERE id='".$overtime['created_by']."'")->fetch_assoc();
                        echo $user['first_name'].' '.$user['last_name'];
                    ?>" readonly>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
               
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Created Date :</b>
                <input id="created_date" name="created_date" class="form-control col-lg-3 col-md-3" type="date" value="<?= $overtime['created_at'] ?>" placeholder="Created Date" readonly required>
              </div>
            </div> 
                      
         
          <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="form-group">
                <div class="form-group col-lg-6 col-sm-12">
                   <input type="text" class="form-control" style="margin-left: 13px; width: 300px;" placeholder="Search Employee" name="skill_input" id="skill_input" autofocus="" /> 
                </div>
              </div>
              <hr style="background-color:black; margin-left: 14px; height: 2px">
            </div>
              <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_f_msg" style="color:red; margin:5px;"></div>
              <div class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px">
                <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th class="" style="border:1px solid black;">
                        <center>Employee Name</center>
                      </th>
                      <th colspan="" class="" style="border:1px solid black;">
                        <center>Description</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Amount</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Action</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                        <?php
                        function minutes($time){
                            $time = explode(':', $time);
                            return ($time[0]*60) + ($time[1]);
                        }
                        $lists=$db->query("SELECT * FROM overtime_list WHERE ot_id='".$overtime['id']."'");
                        $ids=[];
                        if($lists->num_rows>0) {
                            while($row=$lists->fetch_assoc()) {
                                $emp_id=$row['emp_name'];
                                $emp1=$db->query("SELECT * FROM employee WHERE coa_num='$emp_id'")->fetch_assoc();
                                // $ot_from=$row['ot_from'];
                                // $ot_to=$row['ot_to'];
                                // if($ot_from>12 && $ot_to<12) {
                                //     $ot_to=minutes($ot_to)+1440;
                                // } else {
                                //     $ot_to=minutes($ot_to);
                                // }
                                // $ot_from=minutes($ot_from);
                                // $hour_amt=$ot_to-$ot_from;
                                // $hour_amt=abs($hour_amt);
                                array_push($ids,$emp1['id']);
                                ?>
                                
                                
                                <tr id='<?= $emp1['id'] ?>'>
                                    <td>
                                        <input type='text' name='name[]' class='w-100' value="<?= $emp1['name'] ?>" readonly/>
                                        <input type='hidden' name='emp_id[]' value='<?= $emp1['coa_num'] ?>' class='w-100'/>
                                    </td>
                                    <td>
                                        <input type='text' name='description[]' class='w-100' value="<?= $row['description'] ?>" />
                                    </td>
                                    <td>
                                        <input type='text' name='amt[]' class='w-100' value='<?php echo $row['amt'] ?>' />
                                    </td>
                                    <td class='text-center'>
                                        <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
                                    </td>
                                </tr>
                                
                            
                                
                        <?php
                            }
                        }
                        
                        ?>
                        
                  </tbody>
                </table>
              </div>
            
         
              <input type="hidden" name="edit_id" id="edit_id" value="<?= $overtime['id'] ?>"/>
              <div class="col-lg-12">
                <button type="submit" class="btn btn-primary btn-block" name="donee" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
              </div>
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
    $(document).ready(function() {
        <?php foreach($ids as $key => $val){ ?>
            arr_ids.push(<?php echo $val; ?>);
        <?php } ?>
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
        select: function( event, ui ) {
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
             $("#bank_account_details").val("");          }


        }

      });
            
            
        }
    });
});

// <tr class="add d-none">
//                         <td><input type="text" class="form-control w-100" /></td>
//                         <td><input type="date" value="<?= date('Y-m-d')?>" /></td>
//                     </tr>
// $(function() {
//     var id=0;
//     $("#skill_input").click(function(){
//         id++;
//         $("#purchase_order_table").append("<tr><td><input type='text' name='name[]' class='w-100' /></td><td><input type='time' name='from[]' class='w-100' /></td><td><input type='time' name='to[]' class='w-100' /></td><td><input type='number' onkeyup='calc_amt(event)' name='amt_h[]' class='w-100' /></td><td><input type='text' name='amt[]' class='w-100' value='' /></td><td class='text-center'><a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a></td></tr>");
//         var count=$("#length-count").val();
//         count=parseInt(count)+1;;
//         $("#length-count").val(count);
//     });
// });

function calc_amt1(event) {
    var hour_rate=event.target.value;
    var ot_to=event.target.parentNode.previousElementSibling.childNodes[1].value;
    var ot_from=event.target.parentNode.previousElementSibling.previousElementSibling.childNodes[1].value;
    var amt=event.target.parentNode.nextElementSibling.childNodes[1];
    
    h_from=parseInt(ot_from.split(":")[0]);
    h_to=parseInt(ot_to.split(":")[0]);
    m_from=parseInt(ot_from.split(":")[1]);
    m_to=parseInt(ot_to.split(":")[1]);
    if(ot_from=='' || ot_to=='') {
     return;
    }
    if(h_from>=12 && h_to<12) {
        h_to+=24;
    }
    if(h_to==0) {
        h_to=12;
    }
    var tot_m=m_to-m_from;
    var tot_hour=h_to-h_from;
    var f_m=tot_hour*60+tot_m;
    var f_rate=hour_rate/60;
    var result=f_m*f_rate;
    // if(tot_hour<0) {
    // tot_hour=tot_hour.abs();
    // }
    console.log(result);
    amt.value=Math.round(result);
    
}
function calc_amt(event) {
    var hour_rate=event.target.value;
    var ot_to=event.target.parentNode.previousSibling.firstChild.value;
    var ot_from=event.target.parentNode.previousSibling.previousSibling.firstChild.value;
    var amt=event.target.parentNode.nextSibling.firstChild;
    
    
    h_from=parseInt(ot_from.split(":")[0]);
    h_to=parseInt(ot_to.split(":")[0]);
    m_from=parseInt(ot_from.split(":")[1]);
    m_to=parseInt(ot_to.split(":")[1]);
    if(ot_from=='' || ot_to=='') {
     return;
    }
    if(h_from>=12 && h_to<12) {
        h_to+=24;
    }
    if(h_to==0) {
        h_to=12;
    }
    var tot_m=m_to-m_from;
    var tot_hour=h_to-h_from;
    var f_m=tot_hour*60+tot_m;
    var f_rate=hour_rate/60;
    var result=f_m*f_rate;
    // if(tot_hour<0) {
    // tot_hour=tot_hour.abs();
    // }
    console.log(result);
    amt.value=Math.round(result);
}

function removeItem(event) {
    var id=event.target.parentElement.closest("tr").getAttribute('id');
    arr_ids=arr_ids.filter((item)=>{
        return item != id;
    });
    event.target.parentElement.closest("tr").remove();
}



$(function() {
    $("#skill_input").autocomplete({
        source: "search_emp.php",
        select: function( event, ui ) {
            event.preventDefault();
            var add_product_id_sale = ui.item.id;
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_emp_id_ot: add_product_id_sale
          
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
                 document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Other Incentives Successfully Added In List</center></b>";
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
              var amount = $("#p_amount"+ind).html()*1;
              count = count + amount;
             }
             var p_tax = $("#p_tax").val();
             if(p_tax<0) {
                 $("#p_tax").val(0);
                 p_tax=0;
             }
             var tax = count*p_tax/100;
             
             $("#total_amt").val(count);
             $("#net_amt").val(count+tax);
    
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
          adder_id_del : <?php echo $_SESSION['MEMBER_ID']; ?>
        },
        success: function(data, status) {
          $("#my_id"+list_pro_id_sale).remove();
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
          var val_product =document.getElementById('p_ratee' + id).innerHTML;
         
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

</body>

</html>