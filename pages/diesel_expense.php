<?php

include '../includes/connection.php';
include '../includes/sidebar.php';

if(isset($_POST['done'])) {
    if(isset($_POST['indirect_id'])) {
        $indirect_id=$_POST['indirect_id'];
        $expense1=$db->query("SELECT * FROM diesel_expense WHERE outload_table='3pl' && outload_id='$indirect_id'");
        if($expense1->num_rows>0) {
            $expense_row=$expense1->fetch_assoc();
        }
        $indirect=$db->query("SELECT * FROM 3pl WHERE id=$indirect_id")->fetch_assoc();
    } else if(isset($_POST['haulage_id'])) {
        $haulage_id=$_POST['haulage_id'];
        $expense1=$db->query("SELECT * FROM diesel_expense WHERE outload_table='haulage' && outload_id='$haulage_id'");
        if($expense1->num_rows>0) {
            $expense_row=$expense1->fetch_assoc();
        }
        $haulage=$db->query("SELECT * FROM haulage WHERE id=$haulage_id")->fetch_assoc();
       
    } else if(isset($_POST['direct_id'])) {
        $direct_id=$_POST['direct_id'];
        $expense1=$db->query("SELECT * FROM diesel_expense WHERE outload_table='direct_outload' && outload_id='$direct_id'");
        if($expense1->num_rows>0) {
            $expense_row=$expense1->fetch_assoc();
        }
        $direct=$db->query("SELECT * FROM direct_outload WHERE id=$direct_id")->fetch_assoc();
    }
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
$v_id = '';
$p_ref_num = '';
$v_name = '';
$p_inv_num = '';
$address = '';
$p_date = date('Y-m-d');
$city = '';
$remarks = '';
$adder_id=$_SESSION['MEMBER_ID'];

if (isset($_POST['donee'])) {
    $created_at=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    $table_name=$_POST['table_name'];
    $table_id=$_POST['table_id'];
    $v_no=$_POST['vehicle_no'];
    $slip=$_POST['diesel_slip'];
    $qty=$_POST['diesel_qty'];
    $cost=$_POST['diesel_cost'];
    $diesel_date=$_POST['diesel_date'];
    if($db->query("INSERT INTO diesel_expense(outload_table,outload_id,slip,v_no,qty,cost,created_at,created_by) VALUES('$table_name','$table_id','$slip','$v_no','$qty','$cost','$diesel_date','$created_by')")) {
 ?>
        <script type="text/javascript">                      
                      window.location = "sami_goods";
                  </script>
        <?php
    }
    
} else if (isset($_POST['updatee'])) {
    $created_at=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    $table_name=$_POST['table_name'];
    $table_id=$_POST['table_id'];
    $v_no=$_POST['vehicle_no'];
    $slip=$_POST['diesel_slip'];
    $qty=$_POST['diesel_qty'];
    $cost=$_POST['diesel_cost'];
    $diesel_date=$_POST['diesel_date'];
    $expense_id=$_POST['expense_row_id'];
    if($db->query("UPDATE diesel_expense SET slip='$slip',v_no='$v_no',qty='$qty',cost='$cost',created_at='$diesel_date' WHERE id='$expense_id'")) {
 ?>
        <script type="text/javascript">                      
                      window.location = "sami_goods";
                  </script>
        <?php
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
                      <strong>Success...!</strong> <b>Indirect Has Been Generated Successfully.</b>
                  </div></div><br>';
 	}
 
 }
 ?>
      <!--<a href="manage_3pl_outload" style="text-decoration:none;">-->
      <!--  <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Indirect List(s)</b></button>-->
      <!--</a>-->
      <!--<a href="./csv_files/3pl.csv" download="indirect.csv" style="text-decoration:none;">-->
      <!--  <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Download Indirect Data</b></button>-->
      <!--  </a>-->
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Diesel Expense</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>
                
                
                
                <input id="table_id" name="table_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($indirect)) {
                        echo $indirect['id'];
                    } else if(isset($haulage)) {
                        echo $haulage['id'];
                    } else if(isset($direct)) {
                        echo $direct['id'];
                    }
                  ?>" placeholder="Enter Code" readonly>
                <input id="table_name" name="table_name" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($indirect)) {
                        echo "3pl";
                    } else if(isset($haulage)) {
                        echo "haulage";
                    } else if(isset($direct)) {
                        echo "direct";
                    }
                  ?>" placeholder="Enter Code" readonly>



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Source Code :</b>
                <input id="source_code" name="source_code" class="form-control col-lg-3 col-md-3" type="text" value="<?php
            if(isset($indirect)) {
                echo $indirect['source_code'];
            } else if(isset($haulage)) {
                echo $haulage['source_code'];
            } else if(isset($direct)) {
                echo $direct['source_code'];
            }
          
            
            ?>" placeholder="Source Code" required readonly>
                <input id="receiving_code" name="receiving_code" class="form-control col-lg-3 col-md-3" type="hidden">
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Source Name :</b>
                <input id="source_location" name="source_location" class="form-control col-lg-3 col-md-3" type="text" value="<?php
            if(isset($indirect)) {
                $s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."'")->fetch_assoc();
                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                echo $sending_location['sending_location'];
            } else if(isset($haulage)) {
                $s_d = $db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."'")->fetch_assoc();
                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                echo $sending_location['sending_location'];
            } else if(isset($direct)) {
                
                echo "Coca Cola Gujranwala";
            }
          
            
            ?>" placeholder="Source Name" required readonly>
                <!--<input id="receiver_code" name="receiver_code" class="form-control col-lg-3 col-md-3" type="hidden" value="">-->
              </div>
            </div> 
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Destination Code :</b>
                <input id="destination_code" name="destination_code" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                if(isset($indirect)) {
                    echo $indirect['destination_code'];
                } else if(isset($haulage)) {
                    echo $haulage['destination_code'];
                } else if(isset($direct)) {
                    echo $direct['destination_code']??'';
                }
              
                
                ?>" placeholder="Destination Code" required readonly>
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Destination Name :</b>
                <input id="destination_location" name="destination_location" class="form-control col-lg-3 col-md-3" type="text" value="<?php
            if(isset($indirect)) {
                $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                if(!isset($s_d)) {
                    $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['destination_code']."'")->fetch_assoc();
                    $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                    $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                } else {
                    $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                    $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                }
                echo $receiving_location['receiving_location']??$sending_location['sending_location'];
            } else if(isset($haulage)) {
                $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                if(!isset($s_d)) {
                    $s_d1=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['destination_code']."'")->fetch_assoc();
                    $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                    $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                } else {
                    $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                    $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                }
                echo $receiving_location['receiving_location']??$sending_location['sending_location'];
            } else if(isset($direct)) {
                $s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
                // if(!isset($s_d)) {
                    // $s_d1=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
                    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                    // $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                // } else {
                    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                    // $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                // }
                echo $s_d['customer_name']??'';
            }
          
            
            ?>" placeholder="Destination Name" required readonly>
                <!--<input id="receiver_code" name="receiver_code" class="form-control col-lg-3 col-md-3" type="hidden" value="">-->
              </div>
            </div> 
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Destination City :</b>
                    <input id="destination_city" name="destination_city" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                        echo $city['city']??"Gujranwala";
                        ?>" placeholder="Destination City" required readonly>

                    
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" type="hidden" required>
                   
                     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                     <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Vehicle No. :</b>
                    <input id="vehicle_detail" name="vehicle_detail" class="form-control col-lg-3 col-md-3" type="text" placeholder="Search Vehicle No." value="<?php
                    if(isset($indirect)) {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                        $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                       echo $v_r['coa_detail']; 
                    } else if(isset($haulage)) {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
                        $s_d2=$s_d = $db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                       echo $v_r['coa_detail'];
                    } else if(isset($direct)) {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
                        $s_d2=$s_d = $db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                       echo $v_r['coa_detail'];
                    }
                  
                    
                    ?>" required readonly>
                    <input id="vehicle_no" name="vehicle_no" class="form-control col-lg-3 col-md-3" type="hidden" placeholder="Search Vehicle No." value="<?php
                    if(isset($indirect)) {
                        echo $indirect['vehicle_no'];
                    } else if(isset($haulage)) {
                        echo $haulage['vehicle_no'];
                    } else if(isset($direct)) {
                        echo $direct['vehicle_no'];
                    }
                  
                    
                    ?>" required readonly>
                 </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Driver Name :</b>
                    <input id="driver_name" name="driver_name" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                    if(isset($indirect)) {
                        $driver_num=$indirect['driver_id'];
                        $employee=$db->query("SELECT * FROM employee WHERE coa_num='$driver_num'")->fetch_assoc();
                        echo $employee['name'];
                    } else if(isset($haulage)) {
                        $driver_num=$haulage['driver_id'];
                        $employee=$db->query("SELECT * FROM employee WHERE coa_num='$driver_num'")->fetch_assoc();
                        echo $employee['name'];
                    } else if(isset($direct)) {
                        $driver_num=$direct['driver_id'];
                        $employee=$db->query("SELECT * FROM employee WHERE coa_num='$driver_num'")->fetch_assoc();
                        echo $employee['name'];
                    }
                  
                    
                    ?>" placeholder="Enter Driver Name" required readonly>
                    <input id="driver_id" name="driver_id" class="form-control col-lg-3 col-md-3" type="hidden" value="" placeholder="Enter Driver Name" required readonly>
                    <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
    
                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Driver Cell :</b>
                    <input id="driver_cell" name="driver_cell" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                    if(isset($indirect)) {
                       echo $employee['mobile']; 
                    } else if(isset($haulage)) {
                       echo $employee['mobile']; 
                    } else if(isset($direct)) {
                       echo $employee['mobile']; 
                    }
                  
                    
                    ?>" placeholder="Driver Cell" required readonly>
                </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Date :</b>
                    <input id="date" name="date" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                    if(isset($indirect)) {
                        echo $indirect['created_at'];
                    } else if(isset($haulage)) {
                        echo $haulage['created_at'];
                    } else if(isset($direct)) {
                        echo $direct['created_at'];
                    }
                  
                    
                    ?>" placeholder="Enter Driver Name" required readonly>
                    
                </div>
            </div>
            <?php
            $tot_kms=0;
            $no_rows=0;
            if(isset($indirect)) {
                
                $vehicle_no=$indirect['vehicle_no'];
                $diesel_expense=$db->query("SELECT * FROM diesel_expense WHERE v_no='$vehicle_no'");
                if($diesel_expense->num_rows>0) {
                    $row=$db->query("SELECT * FROM diesel_expense WHERE v_no='$vehicle_no' ORDER BY id DESC LIMIT 1")->fetch_assoc();
                    $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($pl3->num_rows>0) {
                        $no_rows+=$pl3->num_rows;
                        while($pl3_row=$pl3->fetch_assoc()) {
                            $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                            $tot_kms+=$s_d['km'];
                        }
                    }
                    $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($haulage1->num_rows>0) {
                        $no_rows+=$haulage1->num_rows;
                        while($haulage_row=$haulage1->fetch_assoc()) {
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                            $tot_kms+=$s_d['km'];
                        }
                    }
                    $direct1=$db->query("SELECT * FROM direct_outload WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($direct1->num_rows>0) {
                        $no_rows+=$direct1->num_rows;
                    }
                    
                }
            } else if(isset($haulage)) {
                $vehicle_no=$haulage['vehicle_no'];
                $diesel_expense=$db->query("SELECT * FROM diesel_expense WHERE v_no='$vehicle_no'");
                if($diesel_expense->num_rows>0) {
                    $row=$db->query("SELECT * FROM diesel_expense WHERE v_no='$vehicle_no' ORDER BY id DESC LIMIT 1")->fetch_assoc();
                    
                    $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($pl3->num_rows>0) {
                        $no_rows+=$pl3->num_rows;
                        while($pl3_row=$pl3->fetch_assoc()) {
                            $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                            $tot_kms+=$s_d['km'];
                        }
                    }
                    $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($haulage1->num_rows>0) {
                        $no_rows+=$haulage1->num_rows;
                        while($haulage_row=$haulage1->fetch_assoc()) {
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                            $tot_kms+=$s_d['km'];
                        }
                    }
                    $direct1=$db->query("SELECT * FROM direct_outload WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($direct1->num_rows>0) {
                        $no_rows+=$direct1->num_rows;
                    }
                    
                }
            } else if(isset($direct)) {
                $vehicle_no=$direct['vehicle_no'];
                $diesel_expense=$db->query("SELECT * FROM diesel_expense WHERE v_no='$vehicle_no'");
                if($diesel_expense->num_rows>0) {
                    $row=$db->query("SELECT * FROM diesel_expense WHERE v_no='$vehicle_no' ORDER BY id DESC LIMIT 1")->fetch_assoc();
                    $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($pl3->num_rows>0) {
                        $no_rows+=$pl3->num_rows;
                        while($pl3_row=$pl3->fetch_assoc()) {
                            $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                            $tot_kms+=$s_d['km'];
                        }
                    }
                    $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($haulage1->num_rows>0) {
                        $no_rows+=$haulage1->num_rows;
                        while($haulage_row=$haulage1->fetch_assoc()) {
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                            $tot_kms+=$s_d['km'];
                        }
                    }
                    $direct1=$db->query("SELECT * FROM direct_outload WHERE created_at>='".$row['created_at']."' AND vehicle_no='$vehicle_no'");
                    if($direct1->num_rows>0) {
                        $no_rows+=$direct1->num_rows;
                    }
                    
                }
            }
            if($tot_kms==0) {
                $avg=0;
            } else {
                if(isset($expense_row)) {
                $avg=$tot_kms/$expense_row['qty'];
                $avg=number_format($avg, 2, '.', "");
                } else {
                $avg=$tot_kms;
                }
            }
            ?>
            <input id="tot_kms" name="tot_kms" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    echo $tot_kms;
                    ?>">
            <input id="no_rows" name="no_rows" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    echo $no_rows;
                    ?>">
            <input id="last_qty" name="last_qty" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    echo $row['qty']??0;
                    ?>">
            
            
             <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <hr style="background-color:black; margin-left: 14px; height: 2px">
            </div>
            <div class="col-md-12 col-lg-12 p-0" style=" margin-left:-19px;margin-bottom: 20px">
                <div class="row m-0 p-0">
                    <div class="col-2 p-0 ml-4">
                        
                        <div class="row m-0 p-0 align-items-center">
                            <b class="col-lg-4 col-md-4 col-sm-12 p-0" style="font-size: 13px; font-weight: bold; color: black">Slip# :</b>
                            <input id="slip_no" name="slip_no" class="form-control col-lg-8 col-md-8" style="font-size:13px;" type="text" value="" placeholder="Slip#" >
                            <input id="item_date" name="item_date" class="form-control col-lg-8 col-md-8" style="font-size:13px;" type="hidden" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        
                        
                    </div>
                    <div class="col-2 p-0 ml-4">
                        
                        <div class="row m-0 p-0 align-items-center">
                            <b class="col-lg-4 col-md-4 col-sm-12 p-0" style="font-size: 13px; font-weight: bold; color: black">Qty :</b>
                            <input id="qty" name="qty" class="form-control col-lg-8 col-md-8" style="font-size:13px;" type="text" value="" placeholder="Qty">
                        </div>
                        
                        
                        
                    </div>
                    <div class="col-2 p-0 ml-4">
                        
                        <div class="row m-0 p-0 align-items-center">
                            <b class="col-lg-4 col-md-4 col-sm-12 p-0" style="font-size: 13px; font-weight: bold; color: black">Cost :</b>
                            <input id="cost" name="cost" class="form-control col-lg-8 col-md-8" style="font-size:13px;" type="text" value="" placeholder="Cost">
                        </div>
                        
                        
                        
                    </div>
                    <!--<div class="col-2 p-0 ml-4">-->
                        
                    <!--    <div class="row m-0 p-0 align-items-center">-->
                    <!--        <b class="col-lg-6 col-md-6 col-sm-12 p-0" style="font-size: 13px; font-weight: bold; color: black">Number of Bility/V no :</b>-->
                    <!--        <input id="bility_no" name="bility_no" class="form-control col-lg-6 col-md-6" style="font-size:13px;" type="text" value="" placeholder="Number of Bility/V no">-->
                    <!--    </div>-->
                        
                        
                        
                    <!--</div>-->
                    <div class="col-2 p-0 ml-4">
                        <a class="bg-primary d-inline-block text-white py-2 px-4" style="cursor:pointer;" onclick="add_item1()">Add</a>
                    </div>
                </div>
              </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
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
                        <center>Date</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Slip#</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Veh.#</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Qty</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Average</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Trips/Number of bility</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Cost</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Action</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                    <?php
                      
                    if(isset($expense_row)) {
                    ?>
                    <tr>
                        <td>
                            <input type='date' name='diesel_date' id='diesel_date' placeholder='' class='w-100' value='<?php echo $expense_row['created_at']; ?>'>
                        </td>
                        <td>
                            <input type='text' name='diesel_slip' id='diesel_slip' placeholder='' class='w-100' value='<?php echo $expense_row['slip']; ?>'>
                        </td>
                        <td>
                            <?php
                            
                            $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$expense_row['v_no']."'")->fetch_assoc()
                            
                            
                            ?>
                            <input type='diesel_v_no' name='diesel_v_no' id=''placeholder='' class='w-100' value='<?php echo $v_r1['coa_detail']; ?>' readonly>
                        </td>
                        <td>
                            <input type='text' name='diesel_qty' id='diesel_qty' placeholder='' class='w-100' onkeyup='add_item2()' value='<?php echo $expense_row['qty']; ?>'>
                        </td>
                        <td>
                            <input type='text' name='diesel_average' id='diesel_average' placeholder='' class='w-100' value='<?php echo $avg; ?>' readonly>
                        </td>
                        <td>
                            <input type='text' name='diesel_trips' id='diesel_trips' placeholder='' class='w-100' value='<?php echo $no_rows; ?>' readonly>
                        </td>
                        <td>
                            <input type='text' name='diesel_cost' id='diesel_cost' placeholder='' class='w-100' value='<?php echo $expense_row['cost']; ?>'>
                        </td>
                        <td class='text-center'>
                            <a style='text-decoration:none;cursor:pointer;' onclick='removeItem1(event)'><i class='fa fa-trash'></i></a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                      
                      
                      
                      
                  </tbody>
                </table>
              </div>
            
         
              <input type="hidden" name="length-count" id="length-count" value="0"/>
              <div class="col-lg-12">
                <?php
                  if(isset($expense_row)) {
                      ?>
                      <input type="hidden" name="expense_row_id" value="<?php echo $expense_row['id']; ?>">
                      <button type="submit" class="btn btn-primary btn-block" name="updatee" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
                      <?php
                  } else {
                  
                  ?>
                <button type="submit" class="btn btn-primary btn-block" name="donee" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Save</button>
                <?php
                  }
                
                ?>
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
        <table class="table table-bordered text-center">
            <tr>
                <th>Name</th>
                <th>Mobile</th>
                <th>Action</th>
            </tr>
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
    <?php
    if(isset($expense_row)) {
        ?>
    var add_item=1;
        <?php
    }
    else {
    ?>
    var add_item=0;
    <?php
    }
    ?>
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
      
     var inputs = $(':input').keypress(function (e) {
             if (e.which == 13) {
                 e.preventDefault();
                 var nextInput = inputs.get(inputs.index(this) + 1);
                 if (nextInput) {
                     nextInput.focus();
                 }
             }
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
//         $("#purchase_order_table").append("<tr><td><input type='text' name='title[]' class='w-100' /></td><td><input type='text' name='desc[]' class='w-100' value='' /></td><td><input type='text' name='amt[]' class='w-100 amt' onkeyup='calc_tot()'/></td><td class='text-center'><a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a></td></tr>");
//         var count=$("#length-count").val();
//         count=parseInt(count)+1;;
//         $("#length-count").val(count);
//     });
// });

function removeItem(event) {
    // document.querySelector("#purchase_order_table #id"+id).remove();
    // var count=$("#length-count").val();
    // count=parseInt(count)-1;;
    // console.log(count);
    // $("#length-count").val(count);
    var id=event.target.parentElement.closest("tr").getAttribute('id');
    arr_idss=arr_idss.filter((item)=>{
        return item != id;
    });
    event.target.parentElement.closest("tr").remove();
    
    // calc_tot();
}
function removeItem1(event) {
    var id=event.target.parentElement.closest("tr").getAttribute('id');
    event.target.parentElement.closest("tr").remove();
    add_item=0;
    // calc_tot();
}

function calc_tot() {
    var amts=$(".amt");
    var total=0;
    for(var i=0;i<amts.length;i++) {
        if(amts[i].value!='0' && amts[i].value!='')
        total+=parseInt(amts[i].value);
    }
    $('[name=total]')[0].value=total;
    console.log("Working");
}
function addDriver(coa_num,name,mobile) {
    $("#driver_name").val(name);
    $("#driver_cell").val(mobile);
    $("#driver_id").val(coa_num);
}
function add_item1() {
    var slip=$("#slip_no").val();
    var qty=$("#qty").val();
    var cost=$("#cost").val();
    // var bility=$("#bility_no").val();
    var item_date=$("#item_date").val();
    var v_no=$("#vehicle_detail").val();
    var no_trips=$("#no_rows").val();
    var kms=parseInt($("#tot_kms").val());
    var last_qty=parseInt($("#last_qty").val());
    if(kms==0) {
        avg=0;
    } else {
    var avg=kms/qty;
    }
    if(slip!='' && qty!='' && cost!='' &&  add_item!=1) {
        $("#purchase_order_table").html("<tr><td><input type='date' name='diesel_date' id='diesel_date' placeholder='' class='w-100' value='"+item_date+"'></td><td><input type='text' name='diesel_slip' id='diese_slip' placeholder='' class='w-100' value='"+slip+"'></td><td><input type='diesel_v_no' name='diesel_v_no' id=''placeholder='' class='w-100' value='"+v_no+"' readonly></td><td><input type='text' name='diesel_qty' id='diesel_qty' onkeyup='add_item2()' placeholder='' class='w-100' value='"+qty+"'></td><td><input type='text' name='diesel_average' id='diesel_average' placeholder='' class='w-100' value='"+avg.toFixed(2)+"' readonly></td><td><input type='text' name='diesel_trips' id='diesel_trips' placeholder='' class='w-100' value='"+no_trips+"' readonly></td><td><input type='text' name='diesel_cost' id='diesel_cost' placeholder='' class='w-100' value='"+cost+"'></td><td class='text-center'><a style='text-decoration:none;cursor:pointer;' onclick='removeItem1(event)'><i class='fa fa-trash'></i></a></td></tr>");
        add_item=1;
        $("#slip_no").val('');
        $("#qty").val('');
        $("#cost").val('');
        $("#bility_no").val('');
    }
}
function add_item2() {
    var kms=parseInt($("#tot_kms").val());
    var qty=$("#diesel_qty").val();
    console.log(kms);
    console.log(qty);
    if(qty!='') {
    var avg=kms/qty;
    var qty=$("#diesel_average").val(avg.toFixed(2));
    }
    
    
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
            //     console.log(arr_ids1);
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
        var table_id=$("#movement").val();
        if(table_id==1) {
            table_name='finished_good';
        } else if(table_id==2) {
            table_name='empty';
        } else if(table_id==3){
            table_name='rm';
        }
        
        var value = $('#goods_id1').val();

        var add_goods_id=$('#goods_rows [value="' + value + '"]').data('value');
        console.log(add_goods_id);
                
        
        
        // console.log(add_goods_id);
        var qty1=$("#qty1").val();
        if(table_id!='' && add_goods_id!='' && qty1!='') {
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_goods_id: add_goods_id,
          table_name: table_name,
          qty1:qty1,
          
        },
        dataType: 'json',
        success: function(data, status) {
        // var id_name=data[3]+''+table_name;
        if (data[0] == "Y") {
            // if(arr_idss.indexOf(id_name)==-1) {
            //     $("#purchase_order_table").append(data[1]);
            //     $("#skill_input").val('');
            //     arr_ids1.push(data[4]);
            //     console.log(arr_ids1);
            // }
            if(arr_idss.indexOf(data[4])==-1) {
                arr_idss.push(data[4]);
                $("#purchase_order_table").append(data[1]);
                $("#goods_id1").val('');
                $("#qty1").val('');
                
                document.getElementById('p_s_msg').innerHTML = "<center><b>Goods Added Successfully</b></center>";
                setTimeout(function() {
                    $("#p_s_msg").empty();
                    }, 3000);
            } else {
                document.getElementById('p_f_msg').innerHTML = "<center><b>Already Added</b></center>";
                $("#goods_id1").val('');
                $("#qty1").val('');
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
    $("#movement").change(function() {
        var table_id=this.value;
        if(table_id==1) {
            table_name='finished_good';
        } else if(table_id==2) {
            table_name='empty';
        } else if(table_id==3){
            table_name='rm';
        }
        $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          goods_table_name1: table_name
          
        },
        dataType: 'json',
        success: function(data, status) {
        if (data[0] == "Y") {
            $("#goods_rows").html(data[1]);
        }
          if (data[0] == "N") {
              $("#goods_rows").html('');
        }
        }
      });
    });


        
    //     $("#skill_input").autocomplete({
    //     source: "search_fg_code.php",
    //     select: function( event, ui ) {
    //         event.preventDefault();
    //         var add_goods_id = ui.item.id;
    //         console.log(add_goods_id);
    //         $.ajax({
    //     url: "backend.php",
    //     type: 'post',
        
    //     data: {
    //       add_goods_id: add_goods_id,
    //       table_name: table_name
          
    //     },
    //     dataType: 'json',
    //     success: function(data, status) {
    //     // var id_name=data[3]+''+table_name;
    //     if (data[0] == "Y") {
    //         console.log(data);
    //         $("#purchase_order_table").append(data[1]);
    //         $("#skill_input").val('');
    //         // if(arr_idss.indexOf(id_name)==-1) {
    //         //     arr_idss.push(id_name);
    //         //     $("#purchase_order_table").append(data[1]);
    //         //     $("#skill_input").val('');
                
    //         //     document.getElementById('p_s_msg').innerHTML = "<center><b>Goods Added Successfully</b></center>";
    //         //     setTimeout(function() {
    //         //         $("#p_s_msg").empty();
    //         //         }, 3000);
    //         // } else {
    //         //     document.getElementById('p_f_msg').innerHTML = "<center><b>Already Added</b></center>";
    //         //     setTimeout(function() {
    //         //         $("#p_f_msg").empty();
    //         //         }, 3000);
    //         //     }
            
    //     }
    //       if (data[0] == "N") {
    //           $("#skill_input").val('');
    //         $('#purchase_order_table').html(data[1]);
    //         document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Not Found</b></center>";
    //         document.getElementById('del_p_s_msg').innerHTML = "";
    //         document.getElementById('p_s_msg').innerHTML = "";
    //         setTimeout(function() {
    //           $("#p_f_msg").empty();
    //         }, 3000);
    //       }


    //     }

    //   });
      
      
            
            
            
    //     }
    // });

    



$(function() {
    $("#sender").autocomplete({
        source: "search_receiving_code.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          receiving_code1:value,
        },
        dataType: 'json',
        success: function(data, status) {
            $("#sender").val(data['s_l_value']);
            $("#receiver").val(data['r_l_value']);
            $("#receiving_code").val(value);

        }

      });
            
            
            
        }
    });
});


$(function() {
    
    $("#source_code").autocomplete({
        source: "search_source_code.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          source_code1:value,
        },
        dataType: 'json',
        success: function(data, status) {
            
            $("#source_code").val(value);
            $("#source_location").val(data['s_l_value']);
            // $("#receiver").val(data['r_l_value']);
            // $("#receiving_code").val(value);

        }

      });
            
            
            
        }
    });
    
});
$(function() {
    $("#destination_code").autocomplete({
        source: "search_destination_code.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          destination_code1:value,
        },
        dataType: 'json',
        success: function(data, status) {
            
            $("#destination_code").val(value);
            $("#destination_location").val(data['r_l_value']);
            $("#destination_city").val(data['city']);
            // $("#receiver").val(data['r_l_value']);
            // $("#receiving_code").val(value);

        }

      });
            
            
            
        }
    });
});
$(function() {
    $("#vehicle_no").autocomplete({
        source: "search_vehicle_code.php",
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
            $("#driver_cell").val(data['driver_mobile']);
            $("#driver_id").val(data['d_n']);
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
            console.log(data);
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
            console.log(data);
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