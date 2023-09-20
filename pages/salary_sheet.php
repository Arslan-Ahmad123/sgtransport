<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
date_default_timezone_set("Asia/karachi");
// echo date_default_timezone_get();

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
    @media print {
        .container-fluid {
            margin:0 !important;
            padding:0 !important;
        }
        .navbar-nav,.navbar,.panel-title,.sticky-footer,.add-print-button,.save-data-button1,#row1 {
            display:none !important;
        }
        
        .panel-body {
            border:none !important;
        }
        .panel {
            width:100% !important;
            padding:0 !important;
            margin:0 !important;
        }
        .panel-body {
            margin:0 !important;
            padding:0 !important;
        }
        #data-table-div {
            margin:0 !important;
            padding:0 !important;
        }
        #site_detail {
            display:block !important;
        }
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

if (isset($_POST['done'])) {
    $created_date=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    $db->query("INSERT INTO overtime(created_by,created_at) VALUES('$created_by','$created_date')");
    $overtime=$db->query('SELECT * FROM overtime ORDER BY id DESC LIMIT 1')->fetch_assoc();
    $ot_id=$overtime['id'];
    $length_count=intval($_POST['length-count']);
    for($i=0;$i<count($_POST['name']);$i++) {
        $emp_id=$_POST['emp_id'][$i];
        $description=$_POST['description'][$i];
        $amt=$_POST['amt'][$i];
        $db->query("INSERT INTO overtime_list(ot_id,emp_name,description,amt) VALUES('$ot_id','$emp_id','$description','$amt')");
    }
 ?>
        <script type="text/javascript">                      
                      window.location = "overtime?msg=1";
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
                      <strong>Success...!</strong> <b>Overtime Has Been Generated Successfully.</b>
                  </div></div><br>';
 	}
 
 }
 ?>
      <a href="manage_salary_sheet" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Salary Sheet List(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Salary Sheet</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>



            <div id="row1" class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Department :</b>
                <select id="department-name" name="department-name" class="form-control col-lg-3 col-md-3" onChange="salary_data()">
                    <option>Select Department</option>
                    <?php
                    if($_SESSION['acc_level']=='1')
                    $department=$db->query("SELECT * FROM department");
                    else if($_SESSION['acc_level']=='6')
                    $department=$db->query("SELECT * FROM department WHERE id!='3'");
                    else if($_SESSION['acc_level']=='7')
                    $department=$db->query("SELECT * FROM department WHERE id='3'");
                    if($department->num_rows>0) {
                        while($row=$department->fetch_assoc()) {
                            ?>
                            <option value="<?= $row['id'] ?>"><?= $row['department'] ?></option>
                            <?php
                        }
                    }
                    
                    ?>
                </select>
                                                                                                            
                <input type="hidden" name="ot_id" value="<?= $id ?>"/>
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Month :</b>
                <input type="month" name="selected-month" id="selected-month" class="form-control col-lg-3 col-md-3" placeholder="Select month" value="" onChange="salary_data()">
              </div>
            </div>
            <!--<div id="row1" class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">-->
            <!--  <div class="form-group">-->

            <!--    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">From Date :</b>-->
            <!--    <div class=" col-lg-3 col-md-3 p-0" style="position:relatvie">-->
            <!--        <input type="date" name="from-date" id="from-date" class="form-control w-100" style="" placeholder="Select from date" value="" onChange="salary_data()">-->
            <!--        <p class="w-100 mt-1" id="dateError" style="color:red;position:absolute;font-size:12px;display:none;">Please enter number between 1 to 31</p>-->
            <!--    </div>-->
                                                                                                            
            <!--    <input type="hidden" name="ot_id" value="<?= $id ?>"/>-->
               
            <!--     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>-->

            <!--    <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">To Date :</b>-->
            <!--    <div class=" col-lg-3 col-md-3 p-0" style="position:relatvie">-->
            <!--        <input type="date" name="to-date" id="to-date" class="form-control w-100" style="" placeholder="Select from date" value="" onChange="salary_data()">-->
            <!--        <p class="w-100 mt-1" id="dateError" style="color:red;position:absolute;font-size:12px;display:none;">Please enter number between 1 to 31</p>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div> -->
                      
         
          <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <!--<hr style="background-color:black; margin-left: 14px; height: 2px">-->
              <!--<div class="form-group">-->
              <!--  <div class="form-group col-lg-6 col-sm-12">-->
              <!--     <input type="text" class="form-control" style="margin-left: 13px; width: 300px;" placeholder="Search Employee" name="skill_input" id="skill_input" autofocus="" />-->
              <!--  </div>-->
              <!--</div>-->
              <!--<hr style="background-color:black; margin-left: 14px; height: 2px">-->
            </div>
              <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_f_msg" style="color:red; margin:5px;"></div>
              <div id="site_detail" style="width:100%;display:none;">
                  <table width="" border="1" style="background-color:black;print-color-adjust: exact;">
     
                      <tr style="background-color:black;">
                        
                        <td bgcolor="black" style="color:white; border:none;background-color:black;print-color-adjust: exact;">
                          <div class="style12" style="font-size:25px;background-color:black;color:white;">
                            <center>
                              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                                  echo $title['site_title'];
                                  ?></b>
                            </center>
                          </div>
                        </td>
                       
                      </tr>
                    </table>
                     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Salary Sheet';
                      ?></div>
                      
                     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                                   echo ' ('.date("h:i:sa").')' ;
                      ?>
                         
                         </div>
                    <table width="200" style="margin:auto">
                      
                      <tr>
                        
                        <td bgcolor="white" style="color:black; border:none;">
                          <hr style="border:2px solid black; margin-bottom: 5px;">
                        </td>
                       
                      </tr>
                    </table>
                </div>
                <div class="d-flex justify-content-start w-100" style="margin:0 30px 30px 0px;display:none;">
                    <div cass="w-25" id="search-div1" style="display:none;">
                        <input type="text" name="search" id="search" class="form-control" placeholder="Search Employee"/>
                    </div>
                </div>
                <div id="data-table-div" class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px;">
                <table id="data-table" class="table table-bordered" style=" color:black; border:1px solid black;display:none;position:relative;">
                  <thead style="position:sticky;bottom:800px;">
                    <tr>
                      <th class="" style="border:1px solid black;">
                        <center>Employee Name</center>
                      </th>
                      <th colspan="" class="" style="border:1px solid black;">
                        <center>Total Days</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Present Days</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Leave Days</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Absent Days</center>
                      </th>
                      <!--<th class="" style="border:1px solid black;">-->
                      <!--  <center>Advance To Employee</center>-->
                      <!--</th>-->
                      <th class="" style="border:1px solid black;">
                        <center>Advance Deduction</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Other Incentive</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Basic Salary</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Per Day Wage</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Total salary</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Net Salary</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                        
                  </tbody>
                  
                  <p style="color:red;display:none;" id="recordError">No Record Found</p>
                </table>
                <div class="d-flex justify-content-between">
                    <div id="non-printable">
                        <div style="background-color:#4e73df;width:150px;text-align:center;color:white;border-radius:20px;padding:5px;cursor:pointer;display:none;" class="add-print-button" onclick="myFunction()"> Print this page</div>
                    </div>
                    <div id="save-data1">
                        <div style="background-color:#4e73df;width:150px;text-align:center;color:white;border-radius:20px;padding:5px;cursor:pointer;display:none;" class="save-data-button1" onclick="myFunction2()"> Save Data</div>
                    </div>
                </div>
              </div>
            
         
              <input type="hidden" name="length-count" id="length-count" value="0"/>
              <!--<div class="col-lg-12">-->
              <!--  <button type="submit" class="btn btn-primary btn-block" name="done" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Save</button>-->
              <!--</div>-->
              <!-- <div class="container-fluid w-100 col-lg-6" id="prt_btn">
                <a href="#" style="width: 150px" class="print btn btn-primary float-right" onclick="printContent('print')"><i class="mdi mdi-printer mr-1"></i>Print</a>
              </div> -->
            </form>
          </div>

        </div>
      </div>


    </div>
    <input type="hidden" name='month1' id='month1'>
    <input type="hidden" name='year1' id='year1'>

  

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

function myFunction() {

        window.print();
      }
      
// function printPageArea(areaID){
//     var printContent = document.getElementById(areaID);
//     var WinPrint = window.open('', '', 'width=900,height=650');
//     WinPrint.document.write(printContent.innerHTML);
//     WinPrint.document.close();
//     WinPrint.focus();
//     WinPrint.print();
//     WinPrint.close();
// }      
      

function calc_amt1(event) {
    var hour_rate=event.target.value;
    // var ot_to=event.target.parentNode.previousSibling.firstChild.value;
    var ot_to=event.target.parentNode.previousElementSibling.childNodes[1].value;
    // var ot_from=event.target.parentNode.previousSibling.previousSibling.firstChild.value;
    var ot_from=event.target.parentNode.previousElementSibling.previousElementSibling.childNodes[1].value;
    // var amt=event.target.parentNode.nextSibling.firstChild;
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
    // console.log(result);
    amt.value=Math.round(result);
}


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
    function salary_data() {
        var department_name=$("#department-name").val();
        var selected_month=$("#selected-month").val();
        var from_date=1;
        var arr1=selected_month.split('-');
        var month=arr1[1];
        var year=arr1[0];
       
        // var frominput = document.getElementById( 'from-date' ).value.split('-');
        // var frominput1=frominput[frominput.length-1];
        // var toinput = document.getElementById( 'to-date' ).value.split('-');
        // var toinput1=toinput[toinput.length-1];
        
        // var from_date=frominput1;
        // var to_date=toinput1;
        
        
        if(department_name!="" && selected_month!="") {
            selected_month=selected_month.split('-')[1];
            $.ajax({
        url: "backend.php",
        type: 'post',
        dataType:"json",
        data: {
          department_name1:department_name,
          selected_month1:selected_month,
          month1:month,
          year1:year
        },
        success: function(data, status) {
          if(data[0]=='Y') {
              $("#data-table").show();
              $("#purchase_order_table").empty();
              $("#purchase_order_table").append(data[1]);
              $(".add-print-button")[0].style.display='block';
              $(".save-data-button1")[0].style.display='block';
              $("#search-div1").show();
            //   console.log(data[1]);
          } else if(data[0]=='N') {
                $("#purchase_order_table").empty();
                $("#data-table").hide();
                $(".add-print-button")[0].style.display='none';
                $(".save-data-button1")[0].style.display='none';
                $("#recordError").show();
                setTimeout(function() {
                    $("#recordError").hide();
                },3000);
                $("#search-div1").hide();
                // console.log(data[1]);
          }
        }
      });
            
            
            
            
        } else {
            $("#purchase_order_table").empty();
            $("#data-table").hide();
            $(".add-print-button")[0].style.display='none';
            // console.log("Not All Field selected");
        }
    }
    $(function() {
        $("#search").autocomplete({
            source: function(request, response) {
            $.getJSON(
                "search_emp2.php",
                { term:request.term, extraParams:$("#department-name").val() }, 
                response
                );
            },
            select: function( event, ui ) {
                event.preventDefault();
                var id = ui.item.id;
                var department_name=$("#department-name").val();
                var selected_month=$("#selected-month").val();
                var from_date=1;
                var arr1=selected_month.split('-');
                var month=arr1[1];
                var year=arr1[0];
                $(this).val('');
                if(department_name!="" && selected_month!="") {
                    selected_month=selected_month.split('-')[1];
                    $.ajax({
                    url: "backend.php",
                    type: 'post',
                    dataType:"json",
                    data: {
                      department_name1:department_name,
                      selected_month1:selected_month,
                      month1:month,
                      year1:year,
                      search_employee_salary1:id,
                    },
                    success: function(data, status) {
                    if(data[0]=='Y') {
                      $("#data-table").show();
                      $("#purchase_order_table").empty();
                      $("#purchase_order_table").append(data[1]);
                      $(".add-print-button")[0].style.display='block';
                    //   console.log(data[1]);
                    } else if(data[0]=='N') {
                        $("#purchase_order_table").empty();
                        $("#data-table").hide();
                        $(".add-print-button")[0].style.display='none';
                        $("#recordError").show();
                        setTimeout(function() {
                            $("#recordError").hide();
                        },3000);
                        // console.log(data[1]);
                    }
                    }
                });
                } else {
                    $("#purchase_order_table").empty();
                    $("#data-table").hide();
                    $(".add-print-button")[0].style.display='none';
                    // console.log("Not All Field selected");
                }
                
                
                
                
            }
        });
    });
    function checkDate(this1) {
        this2=this1.value;
        if((this2>31 || this2<1) && this2!='') {
            this1.value='';
            $(this1).next().show();
            setTimeout(function() {
                $(this1).next().hide()
            },3000);
        }
    }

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
    function myFunction2() {
        var d_name=$("#department-name").val();
        var selected_month=$("#selected-month").val();
        var emp_name1=$(".emp_name1");
        var t_days1=$(".t_days1");
        var p_days1=$(".p_days1");
        var l_days1=$(".l_days1");
        var a_days1=$(".a_days1");
        var adv_deduction1=$(".adv_deduction1");
        var o_incentive1=$(".o_incentive1");
        var basic_salary1=$(".basic_salary1");
        var per_day_wage1=$(".per_day_wage1");
        var tot_salary1=$(".tot_salary1");
        var net_salary1=$(".net_salary1");
        var emp_name=[];
        var t_days=[];
        var p_days=[];
        var l_days=[];
        var a_days=[];
        var adv_deduction=[];
        var o_incentive=[];
        var basic_salary=[];
        var per_day_wage=[];
        var tot_salary=[];
        var net_salary=[];
        for(var i=0;i<emp_name1.length;i++) {
            emp_name.push(emp_name1[i].innerHTML);
            t_days.push(t_days1[i].innerHTML);
            p_days.push(p_days1[i].innerHTML);
            l_days.push(l_days1[i].innerHTML);
            a_days.push(a_days1[i].innerHTML);
            adv_deduction.push(adv_deduction1[i].innerHTML);
            o_incentive.push(o_incentive1[i].innerHTML);
            basic_salary.push(basic_salary1[i].innerHTML);
            per_day_wage.push(per_day_wage1[i].innerHTML);
            tot_salary.push(tot_salary1[i].innerHTML);
            net_salary.push(net_salary1[i].innerHTML);
        }
        $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
                department1:d_name,
                selected_month1:selected_month,
                emp_name1: emp_name,
                t_days1:t_days,
                p_days1:p_days,
                l_days1:l_days,
                a_days1:a_days,
                adv_deduction1:adv_deduction,
                o_incentive1:o_incentive,
                basic_salary1:basic_salary,
                per_day_wage1:per_day_wage,
                tot_salary1:tot_salary,
                net_salary1:net_salary,
            },
            success: function(data) {
              document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Salary Data Saved Successfully</center></b>";
                setTimeout(function() {
                  $("#p_s_msg").empty();
                }, 3000);
            }
        });
    }
  </script>

</body>

</html>