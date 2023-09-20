<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='3' || $_SESSION['acc_level']=='8') {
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
if(isset($_POST['done'])) {
    $edit_id=$_POST['edit_id'];
}
if (isset($_POST['donee'])) {
    $created_at=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    $edit_id=$_POST['edit_id'];
    $status=$_POST['status'];
    $date=$_POST['sending_date'];
    $vehicle_coa=$_POST['vehicle_code'];
    $driver_name=$_POST['driver_name'];
    $slip=$_POST['slip'];
    $cost=$_POST['cost'];
    $qty=$_POST['qty'];
    $m_km=$_POST['manual_kms'];
    // $db->query("INSERT INTO manual_diesel1(status,date,vehicle_coa,driver,slip,qty,cost,m_km,created_at,created_by) VALUES('$status','$date','$vehicle_coa','$driver_name','$slip','$qty','$cost','$m_km','$created_at','$created_by')");
    $db->query("UPDATE manual_diesel1 SET status='$status',date='$date',vehicle_coa='$vehicle_coa',driver='$driver_name',slip='$slip',qty='$qty',cost='$cost',m_km='$m_km' WHERE id='$edit_id'");
    $pl3=$db->query('SELECT * FROM manual_diesel1 ORDER BY id DESC LIMIT 1')->fetch_assoc();
    $md_id=$pl3['id'];
    $db->query("DELETE FROM manual_diesel1_LIST WHERE md_id='$md_id'");
    if(isset($md_id)) {
        for($i=0;$i<count($_POST['source1']);$i++) {
            $source=trim($_POST['source1'][$i]);
            $destination=trim($_POST['destination1'][$i]);
            $table_name=trim($_POST['table_name1'][$i]);
            $db->query("INSERT INTO manual_diesel1_LIST(md_id,table_name,source,destination) VALUES('$md_id','$table_name','$source','$destination')");
        }
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Manual Diesel Has Been Registered Successfully.</b>
                  </div></div>';
        echo '<br/>';
        
    }
    
}
$manual=$db->query("SELECT * FROM manual_diesel1 WHERE id='$edit_id'")->fetch_assoc();

?>

<body class="">
  <div class="wrapper ">
    <div class="content">
<?php
//   if(isset($_GET['msg'])){
//  	if($_GET['msg']==1){
//  		  echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
//                       <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
//                       <strong>Success...!</strong> <b>Indirect Has Been Generated Successfully.</b>
//                   </div></div><br>';
//  	}
 
//  }
 ?>
    <div id="vehicle_msg" class="py-2 mb-2">
        <div class="alert alert-danger" style="padding-top:10px; height:50px">
              <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                <div id="vehicle_msg_content">
                  
                </div>
        </div>
    </div>
      <a href="manage_manual_diesel" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Manage Manual Filling(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Manual Filling</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>

        <input type='hidden' name='edit_id' id='edit_id' value='<?php echo $edit_id; ?>'/>

            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Status. :</b>
                <input type="radio" id="inhouse" name="status" class="mr-2" value="inhouse" <?php echo $manual['status']=='inhouse'?'checked':''?>><label for="inhouse" class="text-dark col-lg-1 col-md-1"> Inhouse</label>
                  <input type="radio" id="outdoor" name="status" class="ml-3 mr-2" value="outdoor" <?php echo $manual['status']=='outdoor'?'checked':''?>><label for="outdoor" class="text-dark col-lg-1 col-md-1"> Outdoor</label>
                 <b class="col-lg-1 col-md-1 col-sm-12 ml-1" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting ml-3" style="font-size: 15px; font-weight: bold; color: black"> Date :</b>
                <input id="sending_date" name="sending_date" class="form-control col-lg-3 col-md-3" type="date" value="<?php echo $manual['date']; ?>" placeholder="Sending Date" required >
              </div>
            </div>
            <!--<div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">-->
            <!--  <div class="form-group">-->

            <!--    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Sender :</b>-->
            <!--    <input id="sender" name="sender" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Search Sender" required>-->
            <!--    <input id="receiving_code" name="receiving_code" class="form-control col-lg-3 col-md-3" type="hidden">-->
               
            <!--     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>-->

            <!--    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Receiver :</b>-->
            <!--    <input id="receiver" name="receiver" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Search Receiver" required readonly>-->
            <!--  </div>-->
            <!--</div> -->
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Vehicle No. :</b>
                    <?php
                    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$manual['vehicle_coa']."'")->fetch_assoc();
                    
                    ?>
                    <input id="vehicle_no" name="vehicle_no" class="form-control col-lg-3 col-md-3" type="text" placeholder="Search Vehicle No." value="<?php echo $v_r['coa_detail'];?>" required>
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" value="<?php echo $v_r['coa_num'];?>" type="hidden" required>
                   
                     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Driver Name :</b>
                    <input id="driver_name" name="driver_name" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Driver Name" value="<?php echo $manual['driver'];?>" required>
                 </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Slip :</b>
                    <input id="slip" name="slip" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Slip" value="<?php echo $manual['slip']; ?>" required>
                   
                     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Quantity :</b>
                    <input id="qty" name="qty" class="form-control col-lg-3 col-md-3" type="number" step='any' value="<?php echo $manual['qty']; ?>" placeholder="Enter Quantity" required>
                 </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Cost :</b>
                    <input id="cost" name="cost" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Cost" value="<?php echo $manual['cost']; ?>" <?php echo $manual['status']=='outdoor'?'required':''?>>
                   
                     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                 </div>
            </div>
          <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
              <div class="row" style="margin-left: 14px;">
                <div class="form-group col-lg-2 col-sm-12 p-0 mr-2">
                   <select class="form-control w-100" id="movement">
                       <option value="1">Indirect</option>
                       <option value="2">Haulage</option>
                       <option value="3">Direct</option>
                   </select> 
                </div>
                <!--<div class="form-group col-lg-3 col-sm-12 p-0 mr-2">-->
                <!--   <input type="text" class="form-control w-100" style="" placeholder="Search Goods" name="skill_input" id="skill_input" autofocus="" /> -->
                <!--</div>-->
                <!--<div class="form-group col-lg-3 col-sm-12 p-0 mr-2">-->
                <!--   <select class="form-control w-100" id="goods_id1">-->
                      
                <!--   </select>-->
                <!--</div>-->
                <div class="form-group col-lg-3 col-sm-12 p-0 mr-2">
                    <input type="text" class="form-control w-100" style="" placeholder="Search Source" name="source" id="source"/>
                </div>
                
                <div class="form-group col-lg-3 col-sm-12 p-0 mr-2">
                   <input type="text" class="form-control w-100" style="" placeholder="Search Destination" name="destination" id="destination" /> 
                </div>
                <div class="form-group col-lg-1 col-sm-12 p-0">
                   <button type="button" class="btn btn-primary w-100" id="add_goods">Add</button> 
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
                        <center>Category</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Source</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Destination</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>City</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>KM</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Action</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                    <?php
                    $lists=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$manual['id']."'");
                    if($lists->num_rows>0) {
                        $t_kms=0;
                        while($row=$lists->fetch_assoc()) {
                            $source=$row['source'];
                            $destination=$row['destination'];
                            if($row['table_name']=='Indirect') {
                                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='$source' AND receiving_code='$destination'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
        $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        $source1=$source.'('.$s_l['sending_location'].')';
        $destination1=$destination.'('.$r_l['receiving_location'].')';
                            } else if($row['table_name']=='Haulage') {
                                $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='$source' AND receiving_code='$destination'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
        $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        $source1=$source.'('.$s_l['sending_location'].')';
        $destination1=$destination.'('.$r_l['receiving_location'].')';
                            } else if($row['table_name']=='Direct') {
                             $s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$source' AND customer_code='$destination'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();   
        $source1=$source;
        $destination1=$destination.'('.$row['customer_name'].')';
                            }
                            $city1=$city['city']??'';
                            $km1=$s_d['km']??0;
                            $t_kms+=$km1;
                            ?>
                            <tr>
                	            <td>
                	                <input type='text' name='table_name1[]' value='<?php echo $row['table_name'];?>' class='w-100' readonly />
                	                <input type='hidden' name='table_name2[]' value='' class='w-100' readonly />
                	            </td>
                	            <td>
                	                <input type='text' name='source2[]' value='<?php echo $source1;?>' class='w-100' readonly />
                	                <input type='hidden' name='source1[]' value='<?php echo $row['source'];?>' class='w-100' readonly />
                	            </td>
                	            <td>
                	                <input type='text' name='destination2[]' value='<?php echo $destination1;?>' class='w-100' readonly />
                	                <input type='hidden' name='destination1[]' value='<?php echo $row['destination'];?>' class='w-100' readonly />
                	            </td>
                	            <td>
                	                <input type='text' name='city1[]' value='<?php echo $city1;?>' class='w-100' readonly />
                	            </td>
                	            
                	            <td>
                	                <input type='text' name='km1[]' value='<?php echo $km1;?>' class='w-100 km1' readonly />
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
                <table id="data-table1" class="table table-bordered" style="color:black; border:1px solid black;display:show;">
                    <thead>
                        <tr>
                          <th class="" style="border:1px solid black;">
                            <center>Calculated KM's</center>
                          </th>
                          <th class="" style="border:1px solid black;">
                            <center>Manual KM's</center>
                          </th>
                          <th class="" style="border:1px solid black;">
                            <center>Average</center>
                          </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type='text' name='calc_kms' id='calc_kms' value='<?php echo $t_kms;?>' class='w-100' readonly />
                            </td>
                            <td>
                                <input type='number' step='any' name='manual_kms' id='manual_kms' value='<?php echo $manual['m_km'];?>' class='w-100'/>
                            </td>
                            <td>
                                <input type='text' name='average1' id='average1' value='<?php echo number_format(($t_kms+$manual['m_km'])/$manual['qty'],2);?>' class='w-100' readonly/>
                            </td>
                        </tr>
                    </tbody>
                </table>
              </div>
            
         
              <input type="hidden" name="length-count" id="length-count" value="0"/>
              <div class="col-lg-12">
                <button type="submit" class="btn btn-primary btn-block" name="donee" id="donee" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Save</button>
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
    // $designation=$db->query("SELECT * FROM designation");
    $employee=$db->query("SELECT * FROM employee WHERE designation='2'");
    
    
    ?>
    <!-- Modal -->
<div class="modal fade" id="Modal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="height:500px;overflow:auto;">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Drivers</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input class="form-control col-lg-12 col-md-3" id="myInputd" type="text" placeholder="Search Drivers Here..."><br>
        <table class="table table-bordered text-center">
            <tr>
                <th>Name</th>
                <th>Mobile</th>
                <th>Action</th>
            </tr>
            <tbody id="myTable">
            <?php
            
            if($employee->num_rows>0) {
                while($row=$employee->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td/>
                        <td><?php echo $row['mobile']; ?></td>
                        <td>
                            <a class="bg-primary text-white decoration-none p-2" style='text-decoration:none;cursor:pointer;' data-dismiss="modal" onClick="addDriver('<?php echo $row['coa_num'];?>','<?php echo $row['name'];?>','<?php echo $row['mobile'];?>')">Add</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "Not Working";
            }
            
            ?>
            </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
        <!--<button type="button" class="btn btn-primary">Save changes</button>-->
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
<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<!-- jQuery UI library -->
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  
 

  <script type="text/javascript">
  
    var arr_ids = [];
    var arr_idss=[];
    var pallet_array=['800-000-525','800-000-508','RM-009'];
    var pallet_qty1=0;
    var tot_qty1=0;
    $(document).ready(function() {

  $("#myInputd").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });

      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) 
        });
      });
     $("#vehicle_msg").hide();
          $("#p_tax").on("keyup", function() {
            count_tot();
      });

    });




function removeItem(event) {

    var id=event.target.parentElement.closest("tr").getAttribute('id');
    arr_idss=arr_idss.filter((item)=>{
        return item != id;
    });

    
    event.target.parentElement.closest("tr").remove();
    
    cal_tot1();
    calc_kms_func();
    calc_avg();
}

function calc_tot() {
    var amts=$(".amt");
    var total=0;
    for(var i=0;i<amts.length;i++) {
        if(amts[i].value!='0' && amts[i].value!='')
        total+=parseInt(amts[i].value);
    }
    $('[name=total]')[0].value=total;
    
}
function addDriver(coa_num,name,mobile) {
    $("#driver_name").val(name);
    $("#driver_cell").val(mobile);
    $("#driver_id").val(coa_num);
}







    $( "#skill_input" ).autocomplete({
        source: function(request, response) {
            $.getJSON(
                "search_fg_code.php",
                { term:request.term, extraParams:$('#movement').val() }, 
                response
            );
        },
        minLength: 1,
        select: function(event, ui){
               event.preventDefault();
             var add_goods_id = ui.item.id;
             var table_name;
             if($('#movement').val()==1){
                 table_name= "finished_good";
             }else if($('#movement').val()==2){
                 table_name= "empty";
             }
             
        $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_goods_id: add_goods_id,
          table_name: table_name
          
        },
        dataType: 'json',
        success: function(data, status) {
        // var id_name=data[3]+''+table_name;
        if (data[0] == "Y") {
            // if(arr_idss.indexOf(id_name)==-1) {
            //     $("#purchase_order_table").append(data[1]);
            //     $("#skill_input").val('');
            //     arr_ids1.push(data[4]);
            //     
            // }
            if(arr_idss.indexOf(data[4])==-1) {
                arr_idss.push(data[4]);
                $("#purchase_order_table").append(data[1]);
                $("#skill_input").val('');
                
                document.getElementById('p_s_msg').innerHTML = "<center><b>Goods Added Successfully</b></center>";
                setTimeout(function() {
                    $("#p_s_msg").empty();
                    }, 3000);
            } else {
                document.getElementById('p_f_msg').innerHTML = "<center><b>Already Added</b></center>";
                setTimeout(function() {
                    $("#p_f_msg").empty();
                    }, 3000);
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
    
    $("#add_goods").click(function() {
        var source=$('#source').val();
        var destination=$('#destination').val();
        var movement=$("#movement").val();
        if(movement==1) {
            var table_name='3pl';
        } else if(movement==2) {
            var table_name='haulage';
        } else if(movement==3) {
            var table_name='direct_outload';
        }
        $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
                manual_filling_data:'yes',
                source:source,
                destination:destination,
                table_name:table_name,
            },
            dataType: 'json',
            success: function(data) {
                $("#purchase_order_table").append(data);
                $("#source").val('');
                $("#destination").val('');
                $("#data-table1").show();
                calc_kms_func();
                calc_avg()
            }
        });
    });
    function calc_kms_func() {
        var km1=$(".km1");
        var calc_kms=0;
        for(var i=0;i<km1.length;i++) {
            calc_kms+=parseFloat(km1[i].value);
        }
        $("#calc_kms").val(calc_kms);
    }
    function calc_avg() {
        var c_km=parseFloat($("#calc_kms").val());
        var m_km=parseFloat($("#manual_kms").val());
        var qty=parseFloat($("#qty").val());
        if(qty==0) {
            $("#average1").val((0));    
        } else {
            var t_km=c_km+m_km;
            $("#average1").val((t_km/qty).toFixed(2));   
        }
    }
    $("#manual_kms").keyup(function() {
        calc_kms_func()
        calc_avg();
    });
    $("#qty").keyup(function() {
        calc_kms_func()
        calc_avg();
    });
    $("#movement").change(function(e) {
        $("#source").val('');
        $("#destination").val('');
        var cat=$(this).val();
        if(cat==1) {
            $("#source").autocomplete({
                source: "search_source_code.php",
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#source").val(ui.item.value);
                },
            });
            $("#destination").autocomplete({
                source: function(request, response) {
                    $.getJSON(
                        "search_destination_code.php",
                        { term:request.term, extraParams:$("#source").val() }, 
                        response
                    );
                },
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#destination").val(ui.item.value1);
                }
            });
        } else if(cat==2) {
             $("#source").autocomplete({
                source: "search_source_code1.php",
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#source").val(ui.item.value);
                }
            });
            $("#destination").autocomplete({
                source: function(request, response) {
                    $.getJSON(
                        "search_destination_code1.php",
                        { term:request.term, extraParams:$("#source").val() }, 
                        response
                    );
                },
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#destination").val(ui.item.value1);
                }
            });
        } else if(cat==3) {
            $("#source").autocomplete({
                source: "search_source_code3.php",
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#source").val(ui.item.value);
                }
            });
            $("#destination").autocomplete({
                source: function(request, response) {
                    $.getJSON(
                        "search_destination_code3.php",
                        { term:request.term, extraParams:$("#source").val() }, 
                        response
                    );
                },
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#destination").val(ui.item.value1);
                }
            });
        }
    });
    $(function() {
        var cat=$("#movement").val();
        if(cat==1) {
            $("#source").autocomplete({
                source: "search_source_code.php",
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#source").val(ui.item.value);
                },
            });
            $("#destination").autocomplete({
                source: function(request, response) {
                    $.getJSON(
                        "search_destination_code.php",
                        { term:request.term, extraParams:$("#source").val() }, 
                        response
                    );
                },
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#destination").val(ui.item.value1);
                }
            });
        } else if(cat==2) {
             $("#source").autocomplete({
                source: "search_source_code1.php",
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#source").val(ui.item.value);
                }
            });
            $("#destination").autocomplete({
                source: function(request, response) {
                    $.getJSON(
                        "search_destination_code1.php",
                        { term:request.term, extraParams:$("#source").val() }, 
                        response
                    );
                },
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#destination").val(ui.item.value1);
                }
            });
        } else if(cat==3) {
            $("#source").autocomplete({
                source: "search_source_code3.php",
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#source").val(ui.item.value);
                }
            });
            $("#destination").autocomplete({
                source: function(request, response) {
                    $.getJSON(
                        "search_destination_code3.php",
                        { term:request.term, extraParams:$("#source").val() }, 
                        response
                    );
                },
                select: function( event, ui ) {
                    event.preventDefault();
                    
                    var id = ui.item.id;
                    $("#destination").val(ui.item.value1);
                }
            });
        }
    //     $("#source").keyup(function() {
    //         var cat=$("#movement").val();
    //         if(cat==1) {
    //             $("#source").autocomplete({
    //     source: "search_source_code.php",
    //     select: function( event, ui ) {
    //         event.preventDefault();
            
    //         var id = ui.item.id;
    //         $("#source").val(ui.item.value);
    //     }
    // });
    //         } else if(cat==2) {
    //             $("#source").autocomplete({
    //     source: "search_source_code1.php",
    //     select: function( event, ui ) {
    //         event.preventDefault();
            
    //         var id = ui.item.id;
    //         $("#source").val(ui.item.value);
    //     }
    // });
    //         } else if(cat==3) {
    //             $("#source").autocomplete({
    //     source: "search_source_code3.php",
    //     select: function( event, ui ) {
    //         event.preventDefault();
            
    //         var id = ui.item.id;
    //         $("#source").val(ui.item.value);
    //     }
    // });
    //         }
    //     });
    });
    // $(function() {
    //     $("#destination").keyup(function() {
    //         var cat=$("#movement").val();
    //         if(cat==1) {
    //             $("#destination").autocomplete({
    //     source: function(request, response) {
    //         $.getJSON(
    //             "search_destination_code.php",
    //             { term:request.term, extraParams:$("#source").val() }, 
    //             response
    //         );
    //     },
    //     select: function( event, ui ) {
    //         event.preventDefault();
            
    //         var id = ui.item.id;
    //         $("#destination").val(ui.item.value);
    //     }
    // });
    //         } else if(cat==2) {
    //             $("#destination").autocomplete({
    //     source: function(request, response) {
    //         $.getJSON(
    //             "search_destination_code1.php",
    //             { term:request.term, extraParams:$("#source").val() }, 
    //             response
    //         );
    //     },
    //     select: function( event, ui ) {
    //         event.preventDefault();
            
    //         var id = ui.item.id;
    //         $("#destination").val(ui.item.value);
    //     }
    // });
    //         } else if(cat==3) {
    //             $("#destination").autocomplete({
    //     source: function(request, response) {
    //         $.getJSON(
    //             "search_destination_code3.php",
    //             { term:request.term, extraParams:$("#source").val() }, 
    //             response
    //         );
    //     },
    //     select: function( event, ui ) {
    //         event.preventDefault();
            
    //         var id = ui.item.id;
    //         $("#destination").val(ui.item.value);
    //     }
    // });
    //         }
    //     });
    // });
document.addEventListener('keydown', e => {
  if (e.ctrlKey && e.key === 's') {
    // Prevent the Save dialog to open
    e.preventDefault();
    // Place your code here
    document.getElementById("myCheck").click();
  }
});
$(function() {
    $("#vehicle_no").autocomplete({
        source: "search_vehicle_code2.php",
        select: function( event, ui ) {
            event.preventDefault();
            
            var id = ui.item.id;
            
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          v_r_coa_num:id,
        },
        dataType: 'json',
        success: function(data, status) {
            $("#vehicle_no").val(data['coa_detail']);
            $("#vehicle_code").val(data['coa_num']);
            $("#driver_name").val(data['driver_name']);
        }

      });
            
            
            
        }
    });
});
$(function() {
    $("#sku_code").keyup(function() {
    var movement=$("#movement").val();
        if(movement==1) {
            
        $("#sku_code").autocomplete({
        source: "search_fg_code.php",
        select: function( event, ui ) {
            event.preventDefault();
            
            var id = ui.item.id;
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          f_g_code1:id,
        },
        dataType: 'json',
        success: function(data, status) {
            
            
            $("#sku_code").val(data['article_number']);
            $("#sku_name").val(data['description']);
            $("#sku_weight").val(data['weight_kg']);
        }

        });
        }
        });
                    
        } else if(movement==2) {
           
           $("#sku_code").autocomplete({
        source: "search_empty_code.php",
        select: function( event, ui ) {
            event.preventDefault();
            
            var id = ui.item.id;
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          empty_code1:id,
        },
        dataType: 'json',
        success: function(data, status) {
          
          
            $("#sku_code").val(data['article_number']);
            $("#sku_name").val(data['description']);
            $("#sku_weight").val(data['weight_kg']);
        }

        });
        }
        });
            
        } else if(movement==3) {
            
        }
    
    });
    
});

        function cal_tot_wt(event,wt) {
            var qty=event.target.value;
            event.target.parentElement.nextElementSibling.nextElementSibling.children[0].value=parseFloat(qty*wt).toFixed(2);
            var qty1=$(".qty1");
            var sku1=$(".sku");
            tot_qty1=0;
            pallet_qty1=0;
            for(var i=0;i<qty1.length;i++) {
                
                if(pallet_array.indexOf(sku1[i].value)!=-1) {
                pallet_qty1+=parseInt(qty1[i].value)*1;
                // $("#purchase_order_table tr")[$("#purchase_order_table tr").length-1].style.display='none';
                } else {
                tot_qty1+=parseInt(qty1[i].value)*1;
                }
            }
            $("#tot_amount1").val(tot_qty1);
            $("#tot_pallet").val(pallet_qty1);
        }
        function cal_tot1() {
            var qty1=$(".qty1");
            var sku1=$(".sku");
            tot_qty1=0;
            pallet_qty1=0;
            for(var i=0;i<qty1.length;i++) {
                
                if(pallet_array.indexOf(sku1[i].value)!=-1) {
                pallet_qty1+=parseInt(qty1[i].value)*1;
                // $("#purchase_order_table tr")[$("#purchase_order_table tr").length-1].style.display='none';
                } else {
                tot_qty1+=parseInt(qty1[i].value)*1;
                }
            }
            $("#tot_amount1").val(tot_qty1);
            $("#tot_pallet").val(pallet_qty1);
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
    $("input[name=status]").change(function() {
        if(this.checked && this.value=='outdoor') {
            $("#cost").attr('required','true');
        } else {
            $("#cost").attr('required','false');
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