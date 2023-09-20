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
    $created_date=$_POST['add-date'];
    $department=$_POST['department'];
    $db->query("UPDATE attendance SET created_at='$created_date', department='$department' WHERE id=$edit_id");
    
    $db->query("DELETE FROM attendance_list WHERE attendance_id='$edit_id'");
    for($i=0;$i<count($_POST['emp-name']);$i++) {
        $emp_id=$_POST['emp-id'][$i];
        $time_in=$_POST['time-in'][$i];
        $time_out=$_POST['time-out'][$i];
        $t_hours=$_POST['t-hours'][$i];
        $status=$_POST['status'][$i];
        $db->query("INSERT INTO attendance_list(attendance_id,emp_id,time_in,time_out,t_hours,status) VALUES('$edit_id','$emp_id','$time_in','$time_out','$t_hours','$status')");
    }
    
}

$attendance=$db->query("SELECT * FROM attendance WHERE id='$edit_id'")->fetch_assoc();
?>


<body class="">
  <div class="wrapper ">
    <div class="content">
<?php
   if(isset($_GET['msg'])){
 	if($_GET['msg']==1){
 		  echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Attendance Has Been Generated Successfully.</b>
                  </div></div><br>';
 	}
 
 }
 ?>
      <a href="manage_attendance" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Attendance List(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Attendance</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            
              
            <div class="col-md-12 col-lg-12" style="margin-left:auto;margin-right:auto;; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Department. :</b>
                <select class="form-control" name="department" id="department" required>
                    <option value="0">Select Department</option>
                    <?php
                    
                    $department_data=$db->query("SELECT * FROM department");
                    if($department_data->num_rows>0) {
                        while($row=$department_data->fetch_assoc()) {
                            ?>
                            <option value="<?= $row['id'] ?>" <?php echo $attendance['department']==$row['id']?'selected':''  ?>><?= $row['department'] ?></option>
                            <?php
                        }
                    }
                    
                    ?>
                </select>
                                                                                                            
                <input type="hidden" name="id" value="<?= $id ?>"/>
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Date :</b>
                <input type="date" name="add-date" id="add-date" class="form-control col-lg-3 col-md-3" placeholder="Date" value="<?php echo $attendance['created_at']; ?>">
              </div>
            </div>  
              
              
              
              
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>
                
              <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_f_msg" style="color:red; margin:5px;"></div>
              <div class="col-md-12 col-lg-12" style=" margin:auto;" id="table-div">
                <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black;margin-left:-10px">
                  <thead id="thead-div">
                    <tr>
                      <th class="" style="border:1px solid black;">
                        <center>Employee Name</center>
                      </th>
                      <th colspan="" class="" style="border:1px solid black;">
                        <center>Time In</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Time Out</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Total Hours</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Status</center>
                      </th>
                    </tr>
                  </thead>
                    <tbody id="purchase_order_table">
                    <?php
                    $lists=$db->query("SELECT * FROM attendance_list WHERE attendance_id='".$attendance['id']."'");
                    $ids=[];
                    if($lists->num_rows>0) {
                        while($row=$lists->fetch_assoc()) {
                            // calculate hour
                            $time_in=$row['time_in'];
                            $time_out=$row['time_out'];
                            $htime_in=explode(":",$time_in)[0];
                            $htime_out=explode(":",$time_out)[0];
                            if($htime_in!='' && $htime_out!='') {
                                if($htime_in>=12 && ($htime_out<12 || $htime_out<$htime_in)) {
                                    $htime_out+=24;
                                    // print_r("Condition 1");
                                }
                                else if($htime_out==0) {
                                    $htime_out=12;
                                    // print_r("Condition 2");
                                }
                                else if($htime_in<12 && $htime_out<$htime_in) {
                                    $htime_out+=24;
                                    // print_r("Condition 3");
                                } else {
                                    // print_r("Time in : "+$htime_in);
                                    // print_r("Time out : "+$htime_out);
                                    // print_r("No Condition run");
                                    
                                }
                            }
                            
                            if($htime_in!='' && $htime_out!='') {
                            $calc_hour=$htime_out-$htime_in;
                            } else {
                                $calc_hour=0;
                            }
                            
                            // $ot_from=minutes($ot_from);
                            // $hour_amt=$ot_to-$ot_from;
                            // $hour_amt=abs($hour_amt);
                            $emp1_id=$row['emp_id'];
                            $employee1=$db->query("SELECT * FROM employee WHERE coa_num='$emp1_id' AND created_date<='".$attendance['created_at']."'")->fetch_assoc();
                    ?>
                    <tr>
                      <td class="" style="border:1px solid black;">
                          
                        <input type="text" name="emp-name[]" id="emp-name" value="<?php echo $employee1['name']; ?>" readonly>
                        <input type="hidden" name="emp-id[]" id="emp-id" value="<?php echo $row['emp_id']; ?>" readonly>
                      </td>
                      <td colspan="" class="" style="border:1px solid black;">
                        <input type="time" name="time-in[]" id="time-in" value="<?php echo $row['time_in']; ?>" onchange="calc_amt1(event)">
                      </td>
                      <td class="" style="border:1px solid black;">
                        <input type="time" name="time-out[]" id="time-out" value="<?php echo $row['time_out']; ?>" onchange="calc_amt2(event)">
                      </td>
                      <td class="" style="border:1px solid black;">
                        <input type="tel" name="t-hours[]" class="t-hours" id="t-hours" value="<?php echo $row['t_hours']??8;?>">
                      </td>
                      <td class="" style="border:1px solid black;">
                        <select name="status[]" class="status" id="status" onchange="t_attendance()">
                            <option value="1" <?php echo $row['status']==1?'selected':'' ?>>Present</option>
                            <option value="2" <?php echo $row['status']==2?'selected':'' ?>>Absent</option>
                            <option value="3" <?php echo $row['status']==3?'selected':'' ?>>Leave</option>
                            <option value="4" <?php echo $row['status']==4?'selected':'' ?>>Off Day</option>
                        </select>
                      </td>
                    </tr>
                    <?php
                        }
                    }
                      
                      
                    ?>
                    </tbody>
                </table>
              </div>
            
         
              <input type="hidden" name="length-count" id="length-count" value="0"/>
              
              <div class="col-lg-6 col-md-6" style="padding:10px; margin-left:auto;margin-right:12px; margin-bottom: 10px; border:2px solid black" id="tot-a-div">
              <center>
                            <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black;">Total Attendance :</b>
              <input id="p_total" name="p_total" class="form-control col-lg-12 col-md-12" value="0" type="number" placeholder="Total" required="" readonly="">
              </center>

            </div>
              <input type="hidden" name="edit_id" id="edit_id" value="<?= $attendance['id'] ?>"/>
              <div class="col-lg-12" id="save-div">
                <button type="submit" class="btn btn-primary btn-block" name="donee" style=" margin:auto;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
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
// 



// </tr>
// $(function() {
//     var id=0;
//     $("#skill_input").click(function(){
//         id++;
//         $("#purchase_order_table").append("<tr><td><input type='text' name='name[]' class='w-100' /></td><td><input type='time' name='from[]' class='w-100'/></td><td><input type='time' name='to[]' class='w-100' /></td><td><input type='number' onkeyup='calc_amt(event)' name='amt_h[]' class='w-100' /></td><td><input type='text' name='amt[]' class='w-100' value='' /></td><td class='text-center'><a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a></td></tr>");
//         var count=$("#length-count").val();
//         count=parseInt(count)+1;
//         $("#length-count").val(count);
//     });
// });



function calc_amt1(event) {
    var time_in=event.target.value;
    var time_out=event.target.parentNode.nextElementSibling.childNodes[1].value;
    var cal_hours=event.target.parentNode.nextElementSibling.nextElementSibling.childNodes[1];
    if(time_in=='' || time_out=='') {
     return;
    }
    htime_in=parseInt(time_in.split(":")[0]);
    htime_out=parseInt(time_out.split(":")[0]);
    if(htime_in>=12 && (htime_out<12 || htime_out<htime_in)) {
        htime_out+=24;
        // console.log("Condition 1");
    }
    else if(htime_out==0) {
        htime_out=12;
        // console.log("Condition 2");
    }
    else if(htime_in<12 && htime_out<htime_in) {
        htime_out+=24;
        // console.log("Condition 3");
    } else {
        // console.log("Time in : "+htime_in);
        // console.log("Time out : "+htime_out);
        // console.log("No Condition run");
        
    }
    cal_hours.value=htime_out-htime_in;
    t_attendance();
}
function calc_amt2(event) {
    var time_out=event.target.value;
    var time_in=event.target.parentNode.previousElementSibling.childNodes[1].value;
    var cal_hours=event.target.parentNode.nextElementSibling.childNodes[1];
    if(time_in=='' || time_out=='') {
     return;
    }
    htime_in=parseInt(time_in.split(":")[0]);
    htime_out=parseInt(time_out.split(":")[0]);
    if(htime_in>=12 && (htime_out<12 || htime_out<htime_in)) {
        htime_out+=24;
        // console.log("Condition 1");
    }
    else if(htime_out==0) {
        htime_out=12;
        // console.log("Condition 3");
    }
    else if(htime_in<12 && htime_out<htime_in) {
        htime_out+=24;
        // console.log("Condition 3");
    } else {
        // console.log("Time in : "+htime_in);
        // console.log("Time out : "+htime_out);
        // console.log("No Condition run");
        
    }
    cal_hours.value=htime_out-htime_in;
    t_attendance();
}
function t_attendance() {
    var status=$(".status");
    var count=0;
    for(var i=0;i<status.length;i++) {
        if(status[i].value==1 || status[i].value==3 || status[i].value==4) {
            count++;
        }
    }
    $('#p_total').val(count);
}
t_attendance();


function removeItem(event) {
    // document.querySelector("#purchase_order_table #id"+id).remove();
    // var count=$("#length-count").val();
    // count=parseInt(count)-1;;
    // console.log(count);
    // $("#length-count").val(count);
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
                
                
                document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Employee Already Added In List</b></center>";
                document.getElementById('del_p_s_msg').innerHTML = "";
                document.getElementById('p_s_msg').innerHTML = "";
                setTimeout(function() {
                  $("#p_f_msg").empty();
                }, 3000);
            } else {
                arr_ids.push(num);
                 $("#skill_input").val('');
                 document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Other incentives Successfully Added In List</center></b>";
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

$(function() {
    $("#department").change(function() {
        $id=$(this).val();
        if($id !=0) {
            
            
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          dept_id: $id
          
        },
        dataType: 'json',
        success: function(data, status) {

        if (data[0] == "Y") {
            var num = data[3]*1;
            $("#purchase_order_table").html(data[1]);
            $("#thead-div").show();
            $("#tot-a-div").show();
            $("#save-div").show();
            t_attendance();
            
        }
         else if (data[0] == "N") {
            $('#purchase_order_table').html('');
              $("#skill_input").val('');
            t_attendance();
            $("#thead-div").hide();
            $("#tot-a-div").hide();
            $("#save-div").hide();
            document.getElementById('p_f_msg').innerHTML = "<center><b>No Employee Found</b></center>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_s_msg').innerHTML = "";
            setTimeout(function() {
              $("#p_f_msg").empty();
            }, 3000);
          }


        }

      });
            
            
            
        } else {
            $("#purchase_order_table").html("");
            t_attendance();
            $("#thead-div").hide();
            $("#tot-a-div").hide();
            $("#save-div").hide();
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