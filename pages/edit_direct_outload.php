<?php

include '../includes/connection.php';
include '../includes/sidebar.php';
if(isset($_POST['edit_id'])) {
    $edit_id=$_POST['edit_id'];
}
$pl3=$db->query("SELECT * FROM direct_outload WHERE id='$edit_id'")->fetch_assoc();
$pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
$pallet_qty1=0;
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

if (isset($_POST['donee'])) {
    $created_at=date("Y-m-d");
    $created_by=$_SESSION['MEMBER_ID'];
    $source_code=trim($_POST['source_code']);
    $destination_code=trim($_POST['destination_code']);
    $vehicle_no=trim($_POST['vehicle_code']);
    $driver_id=trim($_POST['driver_id']);
    $stn_no=trim($_POST['stn_no']);
    $edit_id=trim($_POST['edit_id']);
    $expense_20ft=trim($_POST['expense_20ft']);
    $expense_40ft=trim($_POST['expense_40ft']);
    $freight_inward=trim($_POST['freight_inward']);
    $freight_outward=trim($_POST['freight_outward']);
    $driver_cell=trim($_POST['driver_cell']);
    $destination_code1=[];
    if(isset($_POST['destination_code1'])) {
    for($i=0;$i<count($_POST['destination_code1']);$i++) {
        $destination_code1[]=$_POST['destination_code1'][$i];
    }
    $destination_code1=implode(',',$destination_code1);
    } else {
        $destination_code1='';
    }
    $db->query("UPDATE direct_outload SET source_code='$source_code',destination_code='$destination_code1',vehicle_no='$vehicle_no',stn_no='$stn_no',driver_id='$driver_id',driver_cell='$driver_cell',expense_20ft='$expense_20ft',expense_40ft='$expense_40ft',freight_inward='$freight_inward',freight_outward='$freight_outward' where id='$edit_id'");
    $pl3=$db->query('SELECT * FROM direct_outload ORDER BY id DESC LIMIT 1')->fetch_assoc();
    $pl3_id=$pl3['id'];
    
    $db->query("DELETE FROM do_lists WHERE do_id='$edit_id'");
    if(isset($pl3_id)) {
        $check=true;
        for($i=0;$i<count($_POST['goods_id']);$i++) {
            $goods_id=$_POST['goods_id'][$i];
            $goods_table=$_POST['table_name'][$i];
            $qty=$_POST['qty'][$i];
            $d_s_n=$_POST['d_s_n'][$i];
            $d_d_c=$_POST['d_d_c'][$i];
            // echo $h_id."<br>";
            // echo $goods_id."<br>";
            // echo $goods_table."<br>";
            // echo $qty."<br>";
            $db->query("INSERT INTO do_lists(do_id,goods_id,goods_table,qty,stn_no,destination_code) VALUES('$edit_id','$goods_id','$goods_table','$qty','$d_s_n','$d_d_c')");
        }
        if($check==true) {
            echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                          <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                          <strong>Success...!</strong> <b>Direct Has Been Updated Successfully.</b>
                      </div></div>';
            echo '<br/>';
        } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b> Something went wrong.</b>
                  </div></div>';
            echo '<br/>';
        }
    }
    $pl3=$db->query("SELECT * FROM direct_outload WHERE id='$edit_id'")->fetch_assoc();
    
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
                      <strong>Success...!</strong> <b>Direct Has Been Updated.</b>
                  </div></div><br>';
 	}
 
 }
 ?>
      <a href="manage_direct_outload" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px"><b>Direct List(s)</b></button>
      </a>
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Direct</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>



            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Voucher No. :</b>
                <input id="voucher_id" name="voucher_id" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $pl3['id'].'-DO'; ?>" placeholder="Enter Code" readonly>
                <input id="edit_id" name="edit_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $pl3['id']; ?>" placeholder="Enter Code" readonly>
                                                                                                            
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black"> Date :</b>
                <input id="sending_date" name="sending_date" class="form-control col-lg-3 col-md-3" type="date" value="<?php echo $pl3['created_at']; ?>" placeholder="Sending Date" required>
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

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Source Code :</b>
                <input id="source_code" name="source_code" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $pl3['source_code']; ?>" placeholder="Source Code" required>
                <input id="receiving_code" name="receiving_code" class="form-control col-lg-3 col-md-3" type="hidden">
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Source Name :</b>
                <?php
                
                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3['source_code']."'")->fetch_assoc();
                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                ?>
                <input id="source_location" name="source_location" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo "Coca Cola Gujranwala"; ?>" placeholder="Source Location" required readonly>
                <!--<input id="receiver_code" name="receiver_code" class="form-control col-lg-3 col-md-3" type="hidden" value="">-->
              </div>
            </div> 
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Outlet Code :</b>
                    <input id="destination_code" name="destination_code" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Destination Code">
               
                 <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>

                
              </div>
            </div> 
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">

                
               
                 <!--<b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>-->

                
                <!--<input id="receiver_code" name="receiver_code" class="form-control col-lg-3 col-md-3" type="hidden" value="">-->
              </div>
            </div> 
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Vehicle No. :</b>
                    <?php
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$pl3['vehicle_no']."'")->fetch_assoc();
                        $employee=$db->query("SELECT * FROM employee WHERE coa_num='".$v_r['driver_name']."'")->fetch_assoc();
                        
                    ?>
                    <input id="vehicle_no" name="vehicle_no" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $v_r['coa_detail']; ?>" placeholder="Search Vehicle No." required>
                    <input id="vehicle_code" name="vehicle_code" class="form-control col-lg-3 col-md-3" value="<?php echo $pl3['vehicle_no']; ?>" type="hidden" required>
                   
                     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                     <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Vehicle Category :</b>
                    <input id="vehicle_category" name="vehicle_category" class="form-control col-lg-3 col-md-3" readonly  value="<?php
                        if($v_r['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_r['owner']=='Contracted') {
                            echo "2";
                        } else if($v_r['owner']=='Spot on time') {
                            echo "3";
                        }
                        ?>"/>
                     
                     
                     
                     
    
                 </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                    
    
                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Driver Cell :</b>
                    <input id="driver_cell" name="driver_cell" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $pl3['driver_cell']; ?>" placeholder="Driver Cell" required >
                    <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Driver Name :</b>
                    <?php
                    if(isset($pl3['driver_id'])) {
                        // $driver=$db->query("SELECT * FROM employee WHERE coa_num='".$pl3['driver_id']."'")->fetch_assoc();
                        $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$pl3['driver_id']."'")->fetch_assoc();
                        if(!isset($query1['transactional_acc_name'])) {
                        // $data['driver_name']=$pl3['driver_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                          $driver_name=$pl3['driver_id'];
                        } else {
                        // $data['driver_name']=$query1['transactional_acc_name'];
                          $driver_name=$query1['transactional_acc_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                        }
                    }
                    ?>
                    <input id="driver_name" name="driver_name" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $driver_name; ?>" placeholder="Enter Driver Name" required readonly>
                    <input id="driver_id" name="driver_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $pl3['driver_id']; ?>" placeholder="Enter Driver Name" required readonly>
                    <!-- Button trigger modal -->
                    <button type="button" class="m-1" data-toggle="modal" data-target="#Modal1" style="border:none !important">
                      <i  title="Edit Employee" class="fa fa-search"  style="font-size:17px; color:black"></i>
                    </button>
                    
                </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                    <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">STN No. :</b>
                    <input id="stn_no" name="stn_no" class="form-control col-lg-3 col-md-3" type="text" value="<?php echo $pl3['stn_no']; ?>" placeholder="Enter STN No">
                    <input id="expense_20ft" name="expense_20ft" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $pl3['expense_20ft'];?>">
                    <input id="expense_40ft" name="expense_40ft" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $pl3['expense_40ft'];?>">
                    <input id="freight_inward" name="freight_inward" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $pl3['freight_inward'];?>">
                    <input id="freight_outward" name="freight_outward" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php echo $pl3['freight_outward'];?>">
                     <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                     
                    
                </div>
            </div>
            
            <!--<div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">-->
            <!--    <div class="form-group">-->
            <!--        <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">SKU code :</b>-->
            <!--        <input id="sku_code" name="sku_code" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="SKU Code" required>-->
            <!--         <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>-->
            <!--        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">SKU Name :</b>-->
            <!--        <input id="sku_name" name="sku_name" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="SKU Name" required readonly>-->
                    
            <!--    </div>-->
            <!--</div>-->
            <!--<div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">-->
            <!--    <div class="form-group">-->
            <!--        <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">SKU Qty :</b>-->
            <!--        <input id="sku_qty" name="sku_qty" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="SKU Qty" required>-->
            <!--         <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>-->
            <!--        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">SKU Weight :</b>-->
            <!--        <input id="sku_weight" name="sku_weight" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="SKU Weight" required readonly>-->
            <!--    </div>-->
            <!--</div>-->
            
                <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <hr style="background-color:black; margin-left: 14px; height: 2px">
                    <div class="row mx-2" id="badges">
                        <?php
                        if($pl3['destination_code']!='') {
                            $d_c1=$pl3['destination_code'];
                            $d_c1=explode(",",$d_c1);
                            $d_c11=[];
                            for($i=0;$i<count($d_c1);$i++) {
                                $d_c11[]=$d_c1[$i];
                                echo '<div class="col-2 bagde1 mb-2 p-1"><span class="badge badge-pill badge-primary p-2">'.$d_c1[$i].'<input id="destination_code1" name="destination_code1[]" class="form-control col-lg-3 col-md-3" type="hidden" value="'.$d_c1[$i].'" placeholder="Outlet City" required="" readonly=""><button style="all:unset;" class="ml-1" type="button" onclick="remove_d_c(event)">X</button></span></div>';
                            }
                        }
                        
                        ?>
                    </div>
                </div>      
         
                <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                  <hr style="background-color:black; margin-left: 14px; height: 2px">
                  <div class="row" style="margin-left: 14px;">
                    <div class="form-group col-lg-1 col-sm-12 p-0 mr-2">
                       <select class="form-control w-100" id="movement">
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
                        <input type="text" class="form-control w-100" style="" placeholder="Search Goods" name="goods_id1" id="goods_id1" autofocus="" list="goods_rows" />
                        <datalist id="goods_rows">
                            <?php
                           $goods=$db->query("SELECT * FROM direct GROUP BY material_code");
                           if($goods->num_rows>0) {
                               while($row=$goods->fetch_assoc()) {
                                   ?>
                                    <option value="<?php echo $row['material_code'].' ( '.$row['material_name'] ;?> )" data-value="<?php echo $row['id'];?>">
                                   <?php
                               }
                           }
                           
                           ?>
                        </datalist>
                    </div>
                    
                    <div class="form-group col-lg-2 col-sm-12 p-0 mr-2">
                       <input type="text" class="form-control w-100" style="" placeholder="Add Qty" name="qty1" id="qty1" /> 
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
                        <center>Shipment</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>SKU Code</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Description</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>QTY</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Conversion</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Total Conversion</center>
                      </th>
                      <th class="" style="border:1px solid black;">
                        <center>Action</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                      
                      <?php
                        $lists=$db->query("SELECT * FROM do_lists WHERE do_id='".$pl3['id']."'");
                        $h_amt_total=0;
                        $arr_idss1=[];
                        if($lists->num_rows>0) {
                            while($row=$lists->fetch_assoc()) {
                                $goods_id=$row['goods_id'];
                                $goods_table=$row['goods_table'];
                                $goods_id=$row['goods_id'];
                                $qty=$row['qty'];
                                $d_s_n=$row['stn_no'];
                                $d_d_c=$row['destination_code'];
                                $idss=$goods_id.''.$goods_table;
                                $goods_row=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_row['article_number']??$goods_row['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$row['qty'];
                                // $adv_amt_total+=$row['amount'];
                                array_push($arr_idss1,$idss);
                                ?>
                            <tr id='<?php echo $idss; ?>'>
                                <td>
                                    <input type='text' name='d_s_n[]' value='<?php echo $d_s_n; ?>' class='w-100' readonly />
                                </td>
                                
                                <td>
                                    <input type='text' name='sku[]' value='<?php echo $goods_row['article_number'] ?? $goods_row['material_code']; ?>' class='w-100 sku' readonly />
                                </td>
                                <td>
                                    <input type='text' name='description[]' value='<?php echo $goods_row['material_name']??"Goods"; ?>' class='w-100' readonly />
                                    <input type='hidden' name='goods_id[]' value='<?php echo $goods_row['id']?>' class='w-100'/>
                                    <input type='hidden' name='table_name[]' value='<?php echo $goods_table; ?>' class='w-100'/>
                                </td>
                                <?php $wt1=$goods_row['conversion'] ?? $goods_row['wtkg'] ?? $goods_row['weight_kg'] ?? $goods_row['wt']; 
                                ?>
                                <td>
                                    <input type='number' name='qty[]' onkeyup="cal_tot_wt(event,<?php echo $wt1; ?>)" value='<?php echo $row['qty']; ?>' class='w-100 qty1' required/>
                                </td>
                                <td>
                	                <input type='text' name='wt[]' value='<?php echo $goods_row['conversion'] ?? $goods_row['wtkg'] ?? $goods_row['weight_kg'] ?? $goods_row['wt']; ?>' class='w-100' required readonly/>
                	            </td>
                	            <td>
                	                <input type='text' name='tot_wt[]' value='<?php
                	                
                	                    if(isset($goods_row['conversion'])) {
                	                        echo $goods_row['conversion']*$row['qty'];
                	                    } else if(isset($goods_row['wtkg'])) {
                	                        echo $goods_row['wtkg']*$row['qty'];
                	                    }else if(isset($goods_row['weight_kg'])) {
                	                        echo $goods_row['weight_kg']*$row['qty'];
                	                    }else if(isset($goods_row['wt'])) {
                	                        echo $goods_row['wt']*$row['qty'];
                	                    }
                	                
                	                
                	                ?>' class='w-100' required readonly/>
                	            </td>
                                <td class='text-center'>
                                    <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
                                </td>
                            </tr>
                                
                        <?php
                                } else {
                                    $tot_qty1+=$row['qty'];
                                    // $adv_amt_total+=$row['amount'];
                                
                                array_push($arr_idss1,$idss);
                                ?>
                            <tr id='<?php echo $idss; ?>'>
                                <td>
                                    <input type='text' name='d_s_n[]' value='<?php echo $d_s_n; ?>' class='w-100' readonly />
                                </td>
                                <td>
                                    <input type='text' name='sku[]' value='<?php echo $goods_row['article_number'] ?? $goods_row['material_code']; ?>' class='w-100 sku' readonly />
                                </td>
                                <td>
                                    <input type='text' name='description[]' value='<?php echo $goods_row['material_name']; ?>' class='w-100' readonly />
                                    <input type='hidden' name='goods_id[]' value='<?php echo $goods_row['id']?>' class='w-100'/>
                                    <input type='hidden' name='table_name[]' value='<?php echo $goods_table; ?>' class='w-100'/>
                                </td>
                                <?php $wt1=$goods_row['conversion'] ?? $goods_row['wtkg'] ?? $goods_row['weight_kg'] ?? $goods_row['wt']; 
                                ?>
                                <td>
                                    <input type='number' name='qty[]' onkeyup="cal_tot_wt(event,<?php echo $wt1; ?>)" value='<?php echo $row['qty']; ?>' class='w-100 qty1' required/>
                                </td>
                                <td>
                	                <input type='text' name='wt[]' value='<?php echo $goods_row['conversion'] ?? $goods_row['wtkg'] ?? $goods_row['weight_kg'] ?? $goods_row['wt']; ?>' class='w-100' required readonly/>
                	            </td>
                	            <td>
                	                <input type='text' name='tot_wt[]' value='<?php
                	                
                	                    if(isset($goods_row['conversion'])) {
                	                        echo $goods_row['conversion']*$row['qty'];
                	                    } else if(isset($goods_row['wtkg'])) {
                	                        echo $goods_row['wtkg']*$row['qty'];
                	                    }else if(isset($goods_row['weight_kg'])) {
                	                        echo $goods_row['weight_kg']*$row['qty'];
                	                    }else if(isset($goods_row['wt'])) {
                	                        echo $goods_row['wt']*$row['qty'];
                	                    }
                	                
                	                
                	                ?>' class='w-100' required readonly/>
                	            </td>
                                <td class='text-center'>
                                    <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
                                </td>
                            </tr>
                                
                        <?php
                                }
                            }
                        }
                        
                        ?>
                      
                      
                  </tbody>
                  <tfoot>
                        <tr>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center>Total Pallet</center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <input type="text" name="tot_pallet" id="tot_pallet" value="<?php echo $pallet_qty1; ?>">
                          </td>
                        </tr>
                        <tr>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center></center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <center>Total Qty</center>
                          </td>
                          <td class="" style="border:1px solid black;">
                            <input type="text" name="tot_amount1" id="tot_amount1" value="<?php echo $tot_qty1; ?>">
                          </td>
                        </tr>
                    </tfoot>
                </table>
              </div>
            
         
              <input type="hidden" name="length-count" id="length-count" value="0"/>
              <div class="col-lg-12">
                <button type="submit" class="btn btn-primary btn-block" name="donee" id="done" style=" margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i> Update</button>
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
    var pallet_qty1=<?php echo $pallet_qty1; ?>;
    var tot_qty1=<?php echo $tot_qty1; ?>;
    var d_c1=[];
    $(document).ready(function() {
        <?php foreach($arr_idss1 as $key => $val){ ?>
            arr_idss.push("<?php echo $val; ?>");
        <?php } ?>
        <?php foreach($d_c11 as $key => $val){ ?>
            d_c1.push("<?php echo $val; ?>");
        <?php } ?>
        // $(":input, a").attr("tabindex", "-1");
      //readRecords();
      //read_pro_records();
     // read_sale_pro_records();
  $("#myInputd").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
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
var inputs = $(':input').keypress(function (e) {
         
            if (e.which == 13){
                var id = $(event.target).attr("id");
                    if(id=="add_goods"){
        
                    }else if(id=="source_code"){
                        e.preventDefault();
                        var value = $("#source_code").val();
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
                    var s_l=$("#source_location").val();
                    if(s_l) {
                          
                        
                        $("#destination_code").removeAttr("disabled");
                       
                        document.getElementById("destination_code").focus();
                        
                    } else {
                        // $("#destination_code").attr("disabled","true");
                        // $("#vehicle_no").val('');
                        // $("#vehicle_no").attr("disabled","true");
                        // $("#driver_name").val('');
                        // $("#driver_cell").val('');
                        // $("#expense_20ft").val('');
                        // $("#expense_40ft").val('');
                        // $("#freight_inward").val('');
                        // $("#freight_outward").val('');
                    }
                   
        
                }
        
            });
                    }else if(id=="destination_code"){
                        e.preventDefault();
                        var value = $("#destination_code").val(); 
            var source_code=$("#source_code").val();
         
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          destination_code3:value,
          d_source_code3:source_code,
        },
        dataType: 'json',
        success: function(data, status) {
            $("#vehicle_no").removeAttr("disabled");
                       
                        document.getElementById("vehicle_no").focus();
            $("#destination_code").val(value);
            $("#destination_location").val(data[2]);
            $("#destination_city").val('Gujranwala');
            $("#expense_20ft").val(data['expense_20ft']);
            $("#expense_40ft").val(data['expense_40ft']);
            $("#freight_inward").val(data['freight_inward']);
            $("#freight_outward").val(data['freight_outward']);
            var d_l=$("#destination_code").val();
            if(data[2]!='' && data[2]!=null) {
                
                if(d_c1.indexOf(value)==-1) {
                d_c1.push(value);
                $("#badges").append('<div class="col-2 bagde1 mb-2 p-1"><span class="badge badge-pill badge-primary p-2">'+value+'<input id="destination_code1" name="destination_code1[]" class="form-control col-lg-3 col-md-3" type="hidden" value="'+value+'" placeholder="Outlet City" required="" readonly=""><button style="all:unset;" class="ml-1" type="button" onclick="remove_d_c(event)">X</button></span></div>');
                }
                
                $("#vehicle_no").removeAttr("disabled");
                
            } else {
                $("#vehicle_no").attr("disabled","true");
            }
        }

      });
                    }else if(id=="vehicle_no"){
                        e.preventDefault();
                        var id = $("#vehicle_no").val(); 
                        $.ajax({
                        url: "backend.php",
                        type: 'post',
                        
                        data: {
                          v_r_coa_num_id:id,
                        },
                        dataType: 'json',
                        success: function(data, status) {
                            document.getElementById("driver_cell").focus();
                            $("#vehicle_no").val(data['coa_detail']);
                            $("#vehicle_code").val(data['coa_num']);
                            $("#driver_name").val(data['driver_name']);
                            $("#driver_cell").val(data['driver_mobile']);
                            $("#driver_id").val(data['d_n']);
                            if(data['vehicle_owner']=="Sami Goods") {
                                // $("#vehicle_category")[0].options[1].selected="true";
                                $("#vehicle_category").val("1");
                            } else if(data['vehicle_owner']=="Contracted") {
                                // $("#vehicle_category")[0].options[2].selected="true";
                                $("#vehicle_category").val("2");
                            } else if(data['vehicle_owner']=="Spot on time") {
                                // $("#vehicle_category")[0].options[3].selected="true";
                                $("#vehicle_category").val("3");
                            }
                        }
                
                      });
                    }else if(id=="driver_cell"){
                        e.preventDefault();
                        document.getElementById("stn_no").focus();
                        
                    }else if(id=="stn_no"){
                        e.preventDefault();
                        document.getElementById("goods_id1").focus();
                        
                    }else{
                        e.preventDefault();
                        var nextInput = inputs.get(inputs.index(this) + 1);
                        if (nextInput) {
                     nextInput.focus();
                        }
                     }
                }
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
    console.log(arr_idss);
    
    // calc_tot();
    cal_tot1();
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
            table_name='direct';
        }
        
        var value = $('#goods_id1').val();
        var stn_no = $('#stn_no').val();
        var destination_code = $('#destination_code').val();
        var add_goods_id=$('#goods_rows [value="' + value + '"]').data('value');
        // console.log(add_goods_id);
                
        
        
        // console.log(add_goods_id);
        var qty1=$("#qty1").val();
        if(table_id!='' && add_goods_id!='' && qty1!='') {
            $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_goods_id1: add_goods_id,
          table_name: table_name,
          qty1:qty1,
          stn_no:stn_no,
          destination_code:destination_code,
          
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
                if(pallet_array.indexOf(data[6])!=-1) {
                pallet_qty1+=parseInt(data[5]);
                // $("#purchase_order_table tr")[$("#purchase_order_table tr").length-1].style.display='none';
                } else {
                    tot_qty1+=parseInt(data[5]);;
                }
                $("#tot_amount1").val(tot_qty1);
                $("#tot_pallet").val(pallet_qty1);
                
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
            table_name='';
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
    $("#source_code").blur(function() {
        if(this.value=="") {
            
            // $("#source_code").val('');
            // $("#source_location").val('');
            // $("#destination_code").val('');
            // $("#destination_location").val('');
            // $("#destination_city").val('');
            // $("#destination_code").attr("disabled","true");
            // $("#vehicle_no").val('');
            // $("#vehicle_no").attr("disabled","true");
            // $("#driver_name").val('');
            // $("#driver_cell").val('');
            // $("#expense_20ft").val('');
            // $("#expense_40ft").val('');
            // $("#freight_inward").val('');
            // $("#freight_outward").val('');
        } else {
            var value=this.value;
            $.ajax({
                url: "backend.php",
                type: 'post',
                
                data: {
                  source_code1_check:value,
                },
                dataType: 'json',
                success: function(data, status) {
                    
                 
                    if(data[1]==0) {
                        $("#source_code").val('');
                        $("#destination_code").val('');
                        $("#destination_location").val('');
                        $("#destination_city").val('');
                        $("#source_location").val('');
                        $("#destination_code").attr("disabled","true");
                        $("#vehicle_no").val('');
                        $("#vehicle_no").attr("disabled","true");
                        $("#driver_name").val('');
                        $("#driver_cell").val('');
                        $("#expense_20ft").val('');
                        $("#expense_40ft").val('');
                        $("#freight_inward").val('');
                        $("#freight_outward").val('');
                    }
        
                }
        
            });
            
            
        }
    });
    $("#source_code").autocomplete({
        source: "search_source_code3.php",
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value;
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          source_code3:value,
        },
        dataType: 'json',
        success: function(data, status) {
            
            $("#source_code").val(value);
            $("#source_location").val("Coca Cola Gujranwala");
            var s_l=$("#source_location").val();
            if(s_l) {
                $("#destination_code").removeAttr("disabled");
            } else {
                $("#destination_code").attr("disabled","true");
                $("#vehicle_no").val('');
                $("#vehicle_no").attr("disabled","true");
                $("#driver_name").val('');
                $("#driver_cell").val('');
                $("#expense_20ft").val('');
                $("#expense_40ft").val('');
                $("#freight_inward").val('');
                $("#freight_outward").val('');
            }

        }

      });
            
            
            
        }
    });
});
$(function() {
    $("#destination_code").blur(function() {
        if(this.value=="") {
            // $("#destination_code").val('');
            // $("#vehicle_no").val('');
            // $("#vehicle_no").attr("disabled","true");
            // $("#driver_name").val('');
            // $("#driver_cell").val('');
            // $("#vehicle_category")[0].options[0].selected="true";
            // $("#expense_20ft").val('');
            // $("#expense_40ft").val('');
            // $("#freight_inward").val('');
            // $("#freight_outward").val('');
        } else {
            var value=this.value;
            $.ajax({
                url: "backend.php",
                type: 'post',
                
                data: {
                  destination_code3_check:value,
                },
                dataType: 'json',
                success: function(data, status) {
                    
                    
                    if(data[1]==0) {
                        $("#destination_code").val('');
                        $("#vehicle_no").val('');
                        $("#vehicle_no").attr("disabled","true");
                        $("#driver_name").val('');
                        $("#driver_cell").val('');
                        $("#vehicle_category")[0].options[0].selected="true";
                        $("#expense_20ft").val('');
                        $("#expense_40ft").val('');
                        $("#freight_inward").val('');
                        $("#freight_outward").val('');
                    }
        
                }
        
            });
            
            
        }
    });
    $("#destination_code").autocomplete({
        source: function(request, response) {
            $.getJSON(
                "search_destination_code3.php",
                { term:request.term, extraParams:$("#source_code").val() }, 
                response
            );
        },
        select: function( event, ui ) {
            event.preventDefault();
            var value = ui.item.value1;
            var source_code=$("#source_code").val();
            $.ajax({
        url: "backend.php",
        type: 'post',
        
        data: {
          destination_code3:value,
          d_source_code3:source_code,
        },
        dataType: 'json',
        success: function(data, status) {
            
            $("#destination_code").val(value);
            $("#destination_location").val(data[2]);
            $("#destination_city").val(data['Gujranwala']);
            $("#expense_20ft").val(data['expense_20ft']);
            $("#expense_40ft").val(data['expense_40ft']);
            $("#freight_inward").val(data['freight_inward']);
            $("#freight_outward").val(data['freight_outward']);
            var d_l=$("#destination_code").val();
            
            console.log(data[2]);
            if(data[2]!='' && data[2]!=null) {
                
                if(d_c1.indexOf(value)==-1) {
                d_c1.push(value);
                $("#badges").append('<div class="col-2 bagde1 mb-2 p-1"><span class="badge badge-pill badge-primary p-2">'+value+'<input id="destination_code1" name="destination_code1[]" class="form-control col-lg-3 col-md-3" type="hidden" value="'+value+'" placeholder="Outlet City" required="" readonly=""><button style="all:unset;" class="ml-1" type="button" onclick="remove_d_c(event)">X</button></span></div>');
                }
                
                
                    
                $("#vehicle_no").removeAttr("disabled");
                
            } else {
                $("#vehicle_no").attr("disabled","true");
            }

        }

      });
            
            
            
        }
    });
});
$(function() {
    $("#vehicle_no").blur(function() {
        if(this.value=="") {
           
            // $("#vehicle_no").val('');
           
            // $("#driver_name").val('');
            // $("#driver_cell").val('');
            $("#vehicle_category")[0].options[0].selected="true";
        } else {
            var value=this.value;
            $.ajax({
                url: "backend.php",
                type: 'post',
                
                data: {
                  v_r_coa_num_check:value,
                },
                dataType: 'json',
                success: function(data, status) {
                    
                    console.log(data);
                    if(data[1]==0) {
                        $("#vehicle_no").val('');
                        $("#driver_name").val('');
                        $("#driver_cell").val('');
                        $("#vehicle_category")[0].options[0].selected="true";
                    }
        
                }
        
            });
            
            
        }
    });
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
            $("#driver_cell").val(data['driver_mobile']);
            $("#driver_id").val(data['d_n']);
            if(data['vehicle_owner']=="Sami Goods") {
                // $("#vehicle_category")[0].options[1].selected="true";
                $("#vehicle_category").val("1");
            } else if(data['vehicle_owner']=="Contracted") {
                // $("#vehicle_category")[0].options[2].selected="true";
                $("#vehicle_category").val("2");
            } else if(data['vehicle_owner']=="Spot on time") {
                // $("#vehicle_category")[0].options[3].selected="true";
                $("#vehicle_category").val("3");
            }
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
    
    function remove_d_c(event) {
        d_c1=d_c1.filter((item)=>{
            return item != event.target.previousElementSibling.value;
        });
        event.target.closest("div").remove();
    }
  </script>

</body>

</html>