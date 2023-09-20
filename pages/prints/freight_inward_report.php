<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
$pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
$total_freight=0;
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Freight Inward Report</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
 <link rel="icon" href="<?php
                          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo '../'.$exe['site_logo'];

                          ?>">
  <style type="text/css">
    <!--
    .style12 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14px;
      font-weight: bold;
    }
    -->
  </style>

<body>
  <style type="text/css" media="print">
    .hideMeInPrint {
      display: none;
    }
  </style>
  <div style=" margin-bottom:10px;">
<?php
    if(isset($_POST['done'])){
        $date_from = $_POST['date_from'];
        $date_to = $_POST['date_to'];
        if($_POST['vehicle_num']!=''){
            $vehicle_num=$_POST['vehicle_num'];
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND vehicle_no='$vehicle_num'");
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND vehicle_no='$vehicle_num'");
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND vehicle_no='$vehicle_num'");
            $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to' AND vehicle_no='$vehicle_num'");
            
        }else if($_POST['stn_no']!=''){
            $stn_no=$_POST['stn_no'];
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND stn_no='$stn_no'");
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND stn_no='$stn_no'");
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND stn_no='$stn_no'");
            $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to' AND stn_no='$stn_no'");
            
        }else if($_POST['bilty_no']!=''){
            $bilty_no=$_POST['bilty_no'];
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND id='$bilty_no'");
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND id='$bilty_no'");
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to' AND id='$bilty_no'");
            $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to' AND id='$bilty_no'");
            
        } else {
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
            $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to'");
        }
      
      
        
?>

    <br>
    <table width="200" border="1" style="margin-top:-25px">
     
      <tr>
        
        <td bgcolor="black" style="color:white; border:none">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?></b>
            </center>
          </div>
        </td>
       
      </tr>
    </table>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Freight Inward Report';
      ?></div>
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:none">
          <hr style="border:2px solid black; margin-bottom: 5px">
        </td>
       
      </tr>
    </table>
         
    <br />

     


    <table width="200" border="1" style="margin-top:-30px">
     
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:16px;">

            <b>From Date: </b><?php echo $date_from; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">
          <div class="style12" style="font-size:16px; float:right">

            <b>To Date: </b><u><?php echo $date_to; ?></u>

          </div>
        </td>
      </tr>
 

    </table>
    
    
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;margin:0 7px;box-sizing:border-box;">
        <?php
            if($indirect_data->num_rows>0) {
                
                while($indirect=$indirect_data->fetch_assoc()) {
        
                ?>
                
                
        <div style="width:49%;border:1px solid black;padding:10px;box-sizing:border-box;margin-bottom:10px;">
            
            
            
            
            
            
            
            
            
            <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>
                
            <input id="table_id" name="table_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($indirect)) {
                        echo $indirect['id'];
                    }
                  ?>" placeholder="Enter Code" readonly>
                <input id="table_name" name="table_name" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($indirect)) {
                        echo "3pl";
                    }
                  ?>" placeholder="Enter Code" readonly>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Code :</b>
                        <p id="source_code" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($indirect)) {
                            echo $indirect['source_code'];
                        }
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Name :</b>
                        <p id="source_location" name="source_location" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($indirect)) {
                            $s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."'")->fetch_assoc();
                            $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            echo $sending_location['sending_location'];
                        }
                        ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Destination Code :</b>
                        <p id="destination_code" name="destination_code" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($indirect)) {
                            echo $indirect['destination_code'];
                        }
                      
                        
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Destination Name:</b>
                        <p id="destination_location" name="destination_location" style="width:50%;font-size:12px;padding:5px;"><?php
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
            }
          
            
            ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">STN No. :</b>
                        <p id="stn_no" name="stn_no" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($indirect)) {
                        echo $indirect['stn_no']; 
                        }
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Vehicle No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($indirect)) {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                        $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                       echo $v_r['coa_detail']; 
                    }
                  
                    
                    ?></p>
                        <input id="vehicle_no" name="vehicle_no" type="hidden" style="width:50%;font-size:12px;border:1px solid black;padding:5px;" value="<?php
                    if(isset($indirect)) {
                        echo $indirect['vehicle_no'];
                    }
                  
                    
                    ?>" placeholder="Search Vehicle No." required readonly>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Date :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($indirect)) {
                        echo $indirect['created_at'];
                    }
                  
                    
                    ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Voucher No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($indirect)) {
                        echo $indirect['id']."-IND (";
                        if($v_r['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_r['owner']=='Contracted') {
                            echo "2";
                        } else if($v_r['owner']=='Spot on time') {
                            echo "3";
                        }
                        echo ")";
                    }
                  
                    
                    ?></p>
                    </div>
                  </div>
                  <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Article Code</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Quantity</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Freight Inward</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>SKU Weight kg</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Net Weight Ton</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Amount</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                      <?php
                      
                      
                    $count=1;
                    if(isset($indirect)) {
                        $ind_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
                            $tot_amt1=0;
                            $pallet_qty1=0;
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                } else {
                                    
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='3pl' AND outload_id='".$indirect["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                                $freight_inward=$indirect['freight_inward'];;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                    $amount1=number_format($amount1, 2, '.', "");
                                    $tot_amt1+=$amount1;
                            ?>
                            <tr id="id<?php echo $count; ?>">
                                <input type="hidden" name="freight_id[]" id="freight_id" value="<?php echo $freight['id']; ?>">
                                <td>
                                    <p id="article_code[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['article_number']??$goods_data['material_code']; ?></p>
                                    <input type="hidden" name="list_id[]" id="list_id" class="w-100" placeholder="Article Code" value="<?php echo $list1['id']; ?>" readonly>
                                </td>
                                <td>
                                    <p id="qty[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $list1['qty']; ?></p>
                                </td>
                                <td>
                                    <p id="rate_ton[]" style="width:50%;font-size:12px;padding:5px;" onkeyup="calc_amt1(event)"><?php echo $indirect['freight_inward']??'0'; ?></p>
                                </td>
                                <td>
                                    <p id="weight_kg" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></p>
                                    
                                </td>
                                <td>
                                    <p id="net_weight" style="width:50%;font-size:12px;padding:5px;"><?php echo $net_weight; ?></p>
                                </td>
                                <td>
                                    <p id="amount" style="width:50%;font-size:12px;padding:5px;"><?php echo $amount1??0?></p>
                                </td>
                            </tr>
                            <?php
                            $count++;
                                }
                            
                        }
                        }
                    }
                      ?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>Total Amount</td>
                          <td>
                              <p id="tot_amount" name="tot_amount" style="width:50%;font-size:12px;padding:5px;"><?php
                              $tot_amt1=number_format($tot_amt1, 2, '.', "");
                              $total_freight+=$tot_amt1;
                              echo $tot_amt1;?></p>
                          </td>
                      </tr>
                    <?php
                    if($pallet_qty1!=0) {
                    ?>
                    <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>Total Pallet</td>
                          <td>
                              <p id="tot_pallet" name="tot_pallet" style="width:50%;font-size:12px;padding:5px;"><?php echo $pallet_qty1;?></p>
                          </td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tfoot>
                </table>
            </form>
        </div>
        
        
        <?php
                }
            }
        ?>
        <?php
            if($haulage_data->num_rows>0) {
                while($haulage=$haulage_data->fetch_assoc()) {
                ?>
                
                
        <div style="width:49%;border:1px solid black;padding:10px;box-sizing:border-box;margin-bottom:10px;">
            
            
            
            
            
            
            
            
            
            <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>
                
            <input id="table_id" name="table_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($haulage)) {
                        echo $haulage['id'];
                    }
                  ?>" placeholder="Enter Code" readonly>
                <input id="table_name" name="table_name" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($haulage)) {
                        echo "haulage";
                    }
                  ?>" placeholder="Enter Code" readonly>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Code :</b>
                        <p id="source_code" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($haulage)) {
                            echo $haulage['source_code'];
                        }
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Name :</b>
                        <p id="source_location" name="source_location" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($haulage)) {
                            $s_d = $db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."'")->fetch_assoc();
                            $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            echo $sending_location['sending_location'];
                        }
                        ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Destination Code :</b>
                        <p id="destination_code" name="destination_code" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($haulage)) {
                            echo $haulage['destination_code'];
                        }
                      
                        
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Destination Name:</b>
                        <p id="destination_location" name="destination_location" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($haulage)) {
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
                    }
          
            
            ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">STN No. :</b>
                        <p id="stn_no" name="stn_no" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($haulage)) {
                            echo $haulage['stn_no']; 
                        }
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Vehicle No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($haulage)) {
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];
                        }
                  
                    
                    ?></p>
                        <input id="vehicle_no" name="vehicle_no" type="hidden" style="width:50%;font-size:12px;border:1px solid black;padding:5px;" value="<?php
                        if(isset($haulage)) {
                            echo $haulage['vehicle_no'];
                        }
                  
                    
                    ?>" placeholder="Search Vehicle No." required readonly>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Date :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($haulage)) {
                        echo $haulage['created_at'];
                    }
                  
                    
                    ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Voucher No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($haulage)) {
                        echo $haulage['id']."-HO (";
                        if($v_r['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_r['owner']=='Contracted') {
                            echo "2";
                        } else if($v_r['owner']=='Spot on time') {
                            echo "3";
                        }
                        echo ")";
                    }
                  
                    
                    ?></p>
                    </div>
                  </div>
                  <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Article Code</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Quantity</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Freight Inward</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>SKU Weight kg</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Net Weight Ton</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Amount</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                      <?php
                      
                    $count=1;
                    if(isset($haulage)) {
                        $ind_list=$db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage['id']."'");
                        
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                } else {
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='haulage' AND outload_id='".$haulage["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                                $freight_inward=$haulage['freight_inward'];
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                    $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                
                                
                                
                            ?>
                            <tr id="id<?php echo $count; ?>">
                                <input type="hidden" name="freight_id[]" id="freight_id" value="<?php echo $freight['id']; ?>">
                                <td>
                                    <p id="article_code[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['article_number']??$goods_data['material_code']; ?></p>
                                    <input type="hidden" name="list_id[]" id="list_id" class="w-100" placeholder="Article Code" value="<?php echo $list1['id']; ?>" readonly>
                                </td>
                                <td>
                                    <p id="qty[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $list1['qty']; ?></p>
                                </td>
                                <td>
                                    <p id="rate_ton[]" style="width:50%;font-size:12px;padding:5px;" onkeyup="calc_amt1(event)"><?php echo $haulage['freight_inward']??0; ?></p>
                                </td>
                                <td>
                                    <p id="weight_kg" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></p>
                                    
                                </td>
                                <td>
                                    <p id="net_weight" style="width:50%;font-size:12px;padding:5px;"><?php echo $net_weight; ?></p>
                                </td>
                                <td>
                                    <p id="amount" style="width:50%;font-size:12px;padding:5px;"><?php echo $amount1??0?></p>
                                </td>
                            </tr>
                            <?php
                            $count++;
                                }
                        }
                        }
                    }
                      ?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>Total Amount</td>
                          <td>
                              <p id="tot_amount" name="tot_amount" style="width:50%;font-size:12px;padding:5px;"><?php
                              $tot_amt1=number_format($tot_amt1, 2, '.', "");
                              $total_freight+=$tot_amt1;
                              echo $tot_amt1; ?></p>
                          </td>
                      </tr>
                      <?php
                    if($pallet_qty1!=0) {
                    ?>
                    <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>Total Pallet</td>
                          <td>
                              <p id="tot_pallet" name="tot_pallet" style="width:50%;font-size:12px;padding:5px;"><?php echo $pallet_qty1;?></p>
                          </td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tfoot>
                </table>
            </form>
        </div>
        
        
        <?php
                }
            }
        ?>
        <?php
            if($direct_data->num_rows>0) {
                while($direct=$direct_data->fetch_assoc()) {
                ?>
                
                
        <div style="width:49%;border:1px solid black;padding:10px;box-sizing:border-box;margin-bottom:10px;">
            
            
            
            
            
            
            
            
            
            <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>
                
            <input id="table_id" name="table_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($direct)) {
                        echo $direct['id'];
                    }
                  ?>" placeholder="Enter Code" readonly>
                <input id="table_name" name="table_name" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    if(isset($direct)) {
                        echo "direct_outload";
                    }
                  ?>" placeholder="Enter Code" readonly>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Code :</b>
                        <p id="source_code" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($direct)) {
                            echo $direct['source_code'];
                        }
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Name :</b>
                        <p id="source_location" name="source_location" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($direct)) {
                            
                            echo "Coca Cola Gujranwala";
                        }
                        ?></p>
                    </div>
                  </div>
                  
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Vehicle No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($direct)) {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
                        $s_d2=$s_d = $db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                        echo $v_r['coa_detail'];
                    }
                  
                    
                    ?></p>
                        <input id="vehicle_no" name="vehicle_no" type="hidden" style="width:50%;font-size:12px;border:1px solid black;padding:5px;" value="<?php
                    if(isset($direct)) {
                        echo $direct['vehicle_no'];
                    }
                  
                    
                    ?>" placeholder="Search Vehicle No." required readonly>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Voucher No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($direct)) {
                        echo $direct['id']."-DO (";
                        if($v_r['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_r['owner']=='Contracted') {
                            echo "2";
                        } else if($v_r['owner']=='Spot on time') {
                            echo "3";
                        }
                        echo ")";
                    }
                  
                    
                    ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Date :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($direct)) {
                        echo $direct['created_at'];
                    }
                  
                    
                    ?></p>
                    </div>
                    
                  </div>
                  <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                   
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Outlet</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Article Code</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Quantity</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Freight Inward</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Conversion</center>
                      </th>
                      
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Amount</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                      <?php
                      
                    $count=1;
                    if(isset($direct)) {
                       $ind_list=$db->query("SELECT * FROM do_lists WHERE do_id='".$direct['id']."'");
                        $tot_amt1=0;
                        $pallet_qty1=0;
                        
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                } else {
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                                $qty=$list1['qty'];
                                $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                                $freight_inward=28.75;
                                    $amount1=$freight_inward*$wt*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;  
                               
                                
                            ?>
                            <tr id="id<?php echo $count; ?>">
                                <input type="hidden" name="freight_id[]" id="freight_id" value="<?php echo $freight['id']; ?>">
                             
                                <td style="word-break: break-word;">
                                    <p id="outlet_code" style="width:50%;font-size:12px;padding:5px;"><?php echo $list1['destination_code']??''; ?></p>
                                </td>
                                <td>
                                    <p id="article_code[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['article_number']??$goods_data['material_code']; ?></p>
                                    <input type="hidden" name="list_id[]" id="list_id" class="w-100" placeholder="Article Code" value="<?php echo $list1['id']; ?>" readonly>
                                </td>
                                <td>
                                    <p id="qty[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $list1['qty']; ?></p>
                                </td>
                                <td>
                                    <p id="rate_ton[]" style="width:50%;font-size:12px;padding:5px;" onkeyup="calc_amt1(event)"><?php echo $freight_inward??'0'; ?></p>
                                </td>
                                <td>
                                    <p id="weight_kg" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion'])); ?></p>
                                    
                                </td>
                                
                                <td>
                                    <p id="amount" style="width:50%;font-size:12px;padding:5px;"><?php echo number_format($amount1,2)??0?></p>
                                </td>
                            </tr>
                            <?php
                            $count++;
                                }
                        }
                        }
                    }
                      
                      
                      ?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                      
                          <td></td>
                          <td>Total Amount</td>
                          <td>
                              <p id="tot_amount" name="tot_amount" style="width:50%;font-size:12px;padding:5px;"><?php
                              $tot_amt1=number_format($tot_amt1, 2, '.', "");
                              $total_freight+=$tot_amt1;
                              echo number_format($tot_amt1,2); ?></p>
                          </td>
                      </tr>
                      <?php
                    if($pallet_qty1!=0) {
                    ?>
                    <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                   
                          <td></td>
                          <td>Total Pallet</td>
                          <td>
                              <p id="tot_pallet" name="tot_pallet" style="width:50%;font-size:12px;padding:5px;"><?php echo $pallet_qty1;?></p>
                          </td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tfoot>
                </table>
            </form>
        </div>
        
        
        <?php
                }
            }
        ?>
        <?php
            if($return_data->num_rows>0) {
                
                while($return=$return_data->fetch_assoc()) {
        
                ?>
                
                
        <div style="width:49%;border:1px solid black;padding:10px;box-sizing:border-box;margin-bottom:10px;">
            
            
            
            
            
            
            
            
            
            <form class="form-inline" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="add_cust" name="add_cust" value="0" autocomplete="off"/>
                
            <input id="table_id" name="table_id" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    echo $return['id'];
                    
                  ?>" placeholder="Enter Code" readonly>
                <input id="table_name" name="table_name" class="form-control col-lg-3 col-md-3" type="hidden" value="<?php
                    echo "return_outload";
                  ?>" placeholder="Enter Code" readonly>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Code :</b>
                        <p id="source_code" style="width:50%;font-size:12px;padding:5px;"><?php
                        echo $return['source_code'];
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Source Name :</b>
                        <p id="source_location" name="source_location" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($return)) {
                            $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$return['source_code']."'")->fetch_assoc();
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            
                            echo $receiving_location['receiving_location']??$sending_location['sending_location'];
                        }
                        
                        
                        
                        
                        
                        
                        ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Destination Code :</b>
                        <p id="destination_code" name="destination_code" style="width:50%;font-size:12px;padding:5px;"><?php
                            echo $return['destination_code']??'';
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Destination Name:</b>
                        <p id="destination_location" name="destination_location" style="width:50%;font-size:12px;padding:5px;"><?php
                        if(isset($return)) {
                            $s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['destination_code']."'")->fetch_assoc();
                            $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            echo $sending_location['sending_location'];
                        }
          
            
            ?></p>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">STN No. :</b>
                        <p id="stn_no" name="stn_no" style="width:50%;font-size:12px;padding:5px;"><?php
                        echo $return['stn_no']??''; 
                        ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Vehicle No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                    if(isset($return)) {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$return['vehicle_no']."'")->fetch_assoc();
                        $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['destination_code']."' AND receiving_code='".$return['source_code']."'")->fetch_assoc();
                       echo $v_r['coa_detail']; 
                    }
                  
                    
                    ?></p>
                        <input id="vehicle_no" name="vehicle_no" type="hidden" style="width:50%;font-size:12px;border:1px solid black;padding:5px;" value="<?php
                        echo $return['vehicle_no'];
                  
                    
                    ?>" placeholder="Search Vehicle No." required readonly>
                    </div>
                  </div>
                  <div style="display:flex;width:100%;margin-bottom:10px;">
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Date :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                        echo $return['created_at'];
                    ?></p>
                    </div>
                    <div style="width:50%;display:flex;align-items:center;;box-sizing:border-box;">
                        <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 12px; font-weight: bold; color: black;width:40%;">Voucher No. :</b>
                        <p id="vehicle_detail" name="vehicle_detail" style="width:50%;font-size:12px;padding:5px;"><?php
                        echo $return['id']."-RO (";
                        if($v_r['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_r['owner']=='Contracted') {
                            echo "2";
                        } else if($v_r['owner']=='Spot on time') {
                            echo "3";
                        }
                        echo ")";
                  
                    
                    ?></p>
                    </div>
                  </div>
                  <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Article Code</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Quantity</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Freight Inward</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>SKU Weight kg</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Net Weight Ton</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Discount</center>
                      </th>
                      <th class="" style="border:1px solid black;background-color:black;color:white;">
                        <center>Amount</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                      <?php
                      
                      
                    $count=1;
                    if(isset($return)) {
                        $ind_list=$db->query("SELECT * FROM ro_lists WHERE ro_id='".$return['id']."'");
                            $tot_amt1=0;
                            $pallet_qty1=0;
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                }
                                    
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='return_outload' AND outload_id='".$return["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['destination_code']."' AND receiving_code='".$return['source_code']."'")->fetch_assoc();
    
                                $freight_inward=$return['freight_inward']??0;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                    $discount1=($amount1*30)/100;
                                    $amount1=$amount1-$discount1;
                                    $amount1=number_format($amount1, 2, '.', "");
                                    $tot_amt1+=$amount1;
                            ?>
                            <tr id="id<?php echo $count; ?>">
                                <input type="hidden" name="freight_id[]" id="freight_id" value="<?php echo $freight['id']; ?>">
                                <td>
                                    <p id="article_code[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['article_number']??$goods_data['material_code']; ?></p>
                                    <input type="hidden" name="list_id[]" id="list_id" class="w-100" placeholder="Article Code" value="<?php echo $list1['id']; ?>" readonly>
                                </td>
                                <td>
                                    <p id="qty[]" style="width:50%;font-size:12px;padding:5px;"><?php echo $list1['qty']; ?></p>
                                </td>
                                <td>
                                    <p id="rate_ton[]" style="width:50%;font-size:12px;padding:5px;" onkeyup="calc_amt1(event)"><?php echo $return['freight_inward']??'0'; ?></p>
                                </td>
                                <td>
                                    <p id="weight_kg" style="width:50%;font-size:12px;padding:5px;"><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></p>
                                    
                                </td>
                                <td>
                                    <p id="net_weight" style="width:50%;font-size:12px;padding:5px;"><?php echo $net_weight; ?></p>
                                </td>
                                <td>
                                    <p id="net_weight" style="width:50%;font-size:12px;padding:5px;"><?php echo "30%"; ?></p>
                                </td>
                                <td>
                                    <p id="amount" style="width:50%;font-size:12px;padding:5px;"><?php echo $amount1??0?></p>
                                </td>
                            </tr>
                            <?php
                            $count++;
                                
                            
                        }
                        }
                    }
                    ?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>Total Amount</td>
                          <td>
                              <p id="tot_amount" name="tot_amount" style="width:50%;font-size:12px;padding:5px;"><?php
                              $tot_amt1=number_format($tot_amt1, 2, '.', "");
                              $total_freight+=$tot_amt1;
                              echo $tot_amt1;?></p>
                          </td>
                      </tr>
                  </tfoot>
                </table>
            </form>
        </div>
        
        
        <?php
                }
            }
        ?>
    </div>
    

        
<?php
}
?>
    <div id="total_freight">
        <div style="display:flex;width:25%;background-color:black;color:white;margin-left:5px;">
            <div style="width:50%;border:1px solid white;padding:10px;text-align:center;">Total Freight</div>
            <div style="width:50%;border:1px solid white;padding:10px;text-align:center;"><?php echo number_format($total_freight,2);?></div>
        </div>

    </div>

    <div style="margin-top:20px;">
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>



    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
      function myFunction() {

        window.print();
      }

      load_level();

      function load_level() {

        var acc_level = "acc_level";

        $.ajax({
          url: 'backend.php',
          type: 'post',
          data: {
            acc_level: acc_level
          },
          success: function(data) {

            if (data == 2) {
              disable();

              function disable() {
                document.onkeydown = function(e) {
                  return false;
                }
              }
            }
          }
        });
      }
    </script>


    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
</body>
<?php mysqli_close($db); ?>

</html>