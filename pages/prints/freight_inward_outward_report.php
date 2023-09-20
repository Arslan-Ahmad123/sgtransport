<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $date_from=$_POST['date_from'];
    $date_to=$_POST['date_to'];
    $pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
    $total_freight=0;
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Freight inward & outward Summary</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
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
    // if(isset($_POST['done'])){
    //   $date_from = $_POST['from'];
      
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Freight inward & outward Summary';
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
            <b style="font-weight:bold;">From Date : </b><?php echo $date_from ?> 
        </div>
        <div>
            <b style="font-weight:bold;">To Date : </b><?php echo $date_to ?> 
        </div>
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
         
        </td>
        <td bgcolor=""  style="border:none">
            <div class="style12" align="center" style="font-size:16px;">

            <!--<b>As On: </b><?php echo $date_from; ?>-->

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
        
        <?php
        $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
        $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
        $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
        $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to'");
        if($indirect_data->num_rows>0 || $haulage_data->num_rows>0 || $direct_data->num_rows>0 || $return_data->num_rows>0) {
            $data[]=['Date','Supply Point','Customer/
Distributor/Warehouse BASIS CODE','Customer/Distributor/Warehouse NAME','Shipment Number','Vehicle Reg.#','Bill-T No','Article Code','Quantity PHC','Rates/Ton','SKU Weight Kg','Net Weight Ton','Discount Factor','Inward Amount','Outward Freight'];
            
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Supply Point</b></strong></div>
            </th>
            <th width="15%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Customer/<br>Distributor/<br> Warehouse BASIS CODE</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;word-wrap:wrap;" class="style12" valign="middle">
              <div align="center"><strong><b>Customer/<br>Distributor/<br> Warehouse NAME</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Shipment Number</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Vehicle Reg.#</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Bill-T No</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Article Code</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Quantity PHC</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Rates/Ton</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>SKU Weight Kg</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Net Weight Ton</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Discount Factor</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Inward Amount</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Outward Freight</b></strong></div>
            </th> 
          </tr>
        </thead>
        <tbody>
            <?php
                    if($indirect_data->num_rows>0) {
                  while($indirect=$indirect_data->fetch_assoc()) {
                       $ind_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
                        $tot_amt1=0;
                        $pallet_qty1=0;
                        $count=1;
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
                                $freight_outward=$indirect['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                
                                
                                ?>
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo$indirect['created_at'];$data1[0]=$indirect['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['source_code'];$data1[1]=$indirect['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['destination_code'];$data1[2]=$indirect['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                            if(!isset($s_d)) {
                                $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['destination_code']."'")->fetch_assoc();
                                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                            } else {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            echo $receiving_location['receiving_location']??$sending_location['sending_location'];$data1[3]=$receiving_location['receiving_location']??$sending_location['sending_location'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['stn_no'];$data1[4]=$indirect['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo  $indirect['id'].'-IND';$data1[6]=$indirect['id'].'-IND'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[9]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[10]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[11]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[12]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[13]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['freight_outward']??'0';$data1[14]=$indirect['freight_outward']??'0'; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                                
                                
                                $data[]=$data1;
                                $data1=[];
                                }
                                
                                else {
                                    
                                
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
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['created_at'];$data1[0]=$indirect['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['source_code'];$data1[1]=$indirect['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['destination_code'];$data1[2]=$indirect['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                            if(!isset($s_d)) {
                                $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['destination_code']."'")->fetch_assoc();
                                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                            } else {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            echo $receiving_location['receiving_location']??$sending_location['sending_location'];$data1[3]=$receiving_location['receiving_location']??$sending_location['sending_location'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['stn_no'];$data1[4]=$indirect['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['id'].'-IND';$data1[6]=$indirect['id'].'-IND'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['freight_inward']??'0';$data1[9]=$indirect['freight_inward']??'0'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);$data1[10]=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $net_weight;$data1[11]=$net_weight; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[12]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $amount1??0;$data1[13]=$amount1??0; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[14]=''; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                    $data[]=$data1;
                                $data1=[];
                                }
                           }
                       }
                   }
        }
        if($haulage_data->num_rows>0) {
                  while($haulage=$haulage_data->fetch_assoc()) {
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
                                $freight_outward=$haulage['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                
                                
                                ?>
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['created_at'];$data1[0]=$haulage['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['source_code'];$data1[1]=$haulage['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['destination_code'];$data1[2]=$haulage['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                           $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                            if(!isset($s_d)) {
                                $s_d1=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['destination_code']."'")->fetch_assoc();
                                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                            } else {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            echo $receiving_location['receiving_location']??$sending_location['sending_location'];$data1[3]=$receiving_location['receiving_location']??$sending_location['sending_location'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['stn_no'];$data1[4]=$haulage['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['id'].'-HO';$data1[6]=$haulage['id'].'-HO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[9]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[10]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[11]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[12]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[13]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['freight_outward']??'0';$data1[14]=$haulage['freight_outward']??'0'; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                                
                                
                                $data[]=$data1;
                                $data1=[];
                                }
                                
                                else {
                                    
                                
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
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['created_at'];$data1[0]=$haulage['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['source_code'];$data1[1]=$haulage['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['destination_code'];$data1[2]=$haulage['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                            if(!isset($s_d)) {
                                $s_d1=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['destination_code']."'")->fetch_assoc();
                                $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
                            } else {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            echo $receiving_location['receiving_location']??$sending_location['sending_location'];$data1[3]=$receiving_location['receiving_location']??$sending_location['sending_location'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['stn_no'];$data1[4]=$haulage['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['id'].'-HO';$data1[6]=$haulage['id'].'-HO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['freight_inward']??'0';$data1[9]=$haulage['freight_inward']??'0'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);$data1[10]=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $net_weight;$data1[11]=$net_weight; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[12]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $amount1??0;$data1[13]=$amount1??0; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[14]=''; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                    $data[]=$data1;
                                $data1=[];
                                }
                           }
                       }
                   }
        }
        if($direct_data->num_rows>0) {
                  while($direct=$direct_data->fetch_assoc()) {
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
                             
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                                $freight_outward=$direct['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1; 
                                
                                
                                ?>
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['created_at'];$data1[0]=$direct['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['source_code'];$data1[1]=$direct['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['destination_code'];$data1[2]=$direct['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
                            echo $s_d['customer_name']??'';$data1[3]=$s_d['customer_name']??'';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['stn_no'];$data1[4]=$direct['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$direct['source_code']."' AND receiving_code='".$direct['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['id'].'-DO';$data1[6]=$direct['id'].'-DO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[9]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[10]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[11]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[12]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php $data1[13]='';?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['freight_outward']??'0';$data1[14]=$direct['freight_outward']??'0'; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                                $data[]=$data1;
                                $data1=[];
                                
                                
                                }
                                
                                else {
                                    
                                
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
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['created_at'];$data1[0]=$direct['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['source_code'];$data1[1]=$direct['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['destination_code'];$data1[2]=$direct['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
                            echo $s_d['customer_name']??'';$data1[3]=$s_d['customer_name']??'';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['stn_no'];$data1[4]=$direct['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$direct['source_code']."' AND receiving_code='".$direct['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['id'].'-DO';$data1[6]=$direct['id'].'-DO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['freight_inward']??'0';$data1[9]=$direct['freight_inward']??'0'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);$data1[10]=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $net_weight;$data1[11]=$net_weight; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[12]=''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $amount1??0;$data1[13]=$amount1??0; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[14]=''; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                    $data[]=$data1;
                                $data1=[];
                                }
                           }
                       }
                   }
        }
        if($return_data->num_rows>0) {
                  while($return=$return_data->fetch_assoc()) {
                    
                      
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
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $return['created_at'];$data1[0]=$return['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $return['source_code'];$data1[1]=$return['source_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $return['destination_code'];$data1[2]=$return['destination_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['destination_code']."'")->fetch_assoc();
                            $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            echo $sending_location['sending_location'];$data1[3]=$sending_location['sending_location'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $return['stn_no'];$data1[4]=$return['stn_no']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$return['vehicle_no']."'")->fetch_assoc();
                            $s_d2=$s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['source_code']."' AND receiving_code='".$return['destination_code']."'")->fetch_assoc();
                           echo $v_r['coa_detail'];$data1[5]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $return['id'].'-RO';$data1[6]=$return['id'].'-RO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['article_number']??$goods_data['material_code'];$data1[7]=$goods_data['article_number']??$goods_data['material_code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $list1['qty'];$data1[8]=$list1['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $return['freight_inward']??'0';$data1[9]=$return['freight_inward']??'0'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);$data1[10]=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $net_weight;$data1[11]=$net_weight; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '30%';$data1[12]='30%'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $amount1??0;$data1[13]=$amount1??0; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo '';$data1[14]=''; ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                    $data[]=$data1;
                                $data1=[];
                                }
                           }
                       }
                   }
                ?>
        </tbody>








      </table>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>
    <?php
    $filename = 'csv_files/freight_inward_outward.csv';
    // open csv file for writing
    $f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/prints/$filename", 'w');
    
    if ($f === false) {
        die('Error opening the file ' . $filename);
    }
    // write each row at a time to a file
    foreach ($data as $row) {
        fputcsv($f, $row);
    }
    // close the file
    fclose($f);
    ?>



    <div style="margin-bottom:40px;">
        <a href="./csv_files/freight_inward_outward.csv" download="freight_inward_outward.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Freight Inward Outward Data</b></button>
    </a>
    </div>



    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>
    
    
    <?php
        }
                        
         else {
                echo "No Data Found";
            }
    // }
    
    ?>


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