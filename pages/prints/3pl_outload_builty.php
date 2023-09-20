<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();?>
<?php
$pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
$pallet_qty1=0;
if(isset($_GET['id'])) {
    $builty_id=$_GET['id'];
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Indirect Builty</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="icon" href="<?php
                          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo '../'.$exe['site_logo'];

                          ?>">
  <style type="text/css">
    
    .style12 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14px;
      font-weight: bold;
    }
    body {
    z-index: 50;
}
.watermark {
    position: relative;
    color: lightgray;
    opacity: 0.7;
    font-size: 08em;
    width: 100%;
    top: 8%;    
    text-align: center;
    z-index: 0;
    transform: rotate(-45deg);

}
  </style>

<body>
  <style type="text/css" media="print">
    .hideMeInPrint {
      display: none;
    }
  </style>
  <div style=" margin-bottom:10px;">
    <?php 
        $query = $db->query("SELECT * FROM 3pl WHERE id=$builty_id")->fetch_assoc();
        $v_no = $db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$query['vehicle_no']."'")->fetch_assoc();
    ?>
    <br>
    <table width="200" border="1" style="margin-top:-25px">
      <tr>
        <td bgcolor="black" style="color:white; border:none">
          <div class="style12" style="font-size:30px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?></b>
            </center>
          </div>
        </td>
      </tr>
    </table>
   
   
     <div align="center" style="font-size:14px; margin-top:10px; margin-bottom:10px" class="style12">Print Date & Time: <?php echo date("d-m-Y");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>

          <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:none; padding-left:63px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
            <p class="style12" style="font-size:20px">Hassan Toor</p>
            <p class="style12" style="font-size:20px; margin-left:-05px">0302-4180005</p>
          
        </td>
        <td bgcolor="white" style="color:black; border:none;  padding-left:78px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <p class="style12" style="font-size:20px">Help Line</p>
          <p class="style12" style="font-size:20px; margin-left:-18px; color:white">0302-2338273</p>
        </td>
        <td bgcolor="white" colspan="2" style="color:black; border:none; padding-top:10px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <center><p class="style12" style="font-size:20px">Head Office Sialkot</p></center>
          <center><p class="style12" style="font-size:15px; ">Allama Iqbal Road, Cantt Sialkot Opp. Coca Cola Factory.</p></center>
          <center><p class="style12" style="font-size:15px; ">Office: Near Coca Cola Factory Estate By Pass Road, Gujranwala</p></center>
          <center><p class="style12" style="font-size:15px; ">Email: samigoods86@gmail.com</p></center>
        </td>
      </tr>
    </table>   
    <br />
    
          <table>
      
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Sending Date:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo $query['created_at']; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Builty No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo 'IND-'.$query['id'].' (';
                        if($v_no['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_no['owner']=='Contracted') {
                            echo "2";
                        }  else if($v_no['owner']=='Spot on time') {
                            echo "3";
                        }
                   echo ')';
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Vehicle No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $v_no['coa_detail'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Driver Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                    // $d_name = $db->query("SELECT coa_detail FROM employee WHERE coa_num='".$query['driver_id']."'")->fetch_assoc();
                    $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$query['driver_id']."'")->fetch_assoc();
                        if(!isset($query1['transactional_acc_name'])) {
                        // $data['driver_name']=$pl3['driver_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                          $driver_name=$query['driver_id'];
                        } else {
                        // $data['driver_name']=$query1['transactional_acc_name'];
                          $driver_name=$query1['transactional_acc_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                        }
                    echo ucfirst($driver_name).' ('.$query['driver_cell'].')';
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Plant:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['source_code']."'")->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Shipment #.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['stn_no'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      </table>
      <table>
      <tr>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor Code:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['destination_code'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT receiving_location FROM source_destination WHERE receiving_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT receiving_location FROM receiving_location WHERE id='".$r_l['receiving_location']."'")->fetch_assoc();
                      echo $query_loc['receiving_location'];
                        }else{
                    $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['destination_code']."'")->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor City:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT city FROM source_destination WHERE receiving_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT city FROM city_om WHERE id='".$r_l['city']."'")->fetch_assoc();
                      echo $query_loc['city'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
      </tr>
    </table>   
    <br />



    <div style=" margin-bottom:10px;">
          <?php if($query['print_status']==1) { ?> 
          <div class="watermark">Duplicate</div>
          <?php }else{ ?>
          <div class="watermark">Original</div>
          <?php } ?>
      <table  style="border-collapse: collapse; margin-top:-110px; z-index:1000 !important">

        <thead>

          <tr>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Sr. #</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>SKU</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Qty.</b></strong></div>
            </th>

          </tr>
        </thead>
        <tbody>
<?php 
        $builty_sku=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$builty_id."'");
        if($builty_sku->num_rows>0){
            $count = 1;
            $total = 0;
            $pallet_qty1=0;
            while($row = $builty_sku->fetch_assoc()){
                $goods_id=$row['goods_id'];
                $goods_table=$row['goods_table'];
                $goods_row=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                $pallet_result=(array_search($goods_row['article_number']??$goods_row['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$row['qty'];
                             
                                } else {
?>
         
           
           <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['article_number'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }
                  ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['description'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        } else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        }
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                        echo $row['qty'];
                        $total = $total + $row['qty'];
                  ?></b></strong></div>
                </td>

              </tr>
<?php
$count++;
}
}
}
?>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total"
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $total;
                                                  ?></b></strong></div>
                </td>


              </tr>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total Pallet"
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $pallet_qty1;
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>








      </table>
      
      <br><br>
        <table>
      
      <tr>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Clerk Signature:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Shipping Supervisor:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>


      </tr>
      </table>
      <br>
      
    <table>
      
      <tr>

        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Gate Staff:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Distribution Receiving:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
      </tr>
      </table>
    </div>


    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
    <div style="break-after:page"></div>
    <div style=" margin-bottom:10px;margin-top:40px !important;">
    <?php 
        $query = $db->query("SELECT * FROM 3pl WHERE id=$builty_id")->fetch_assoc();
        $v_no = $db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$query['vehicle_no']."'")->fetch_assoc();
    ?>
    <br>
    <table width="200" border="1" style="margin-top:-25px">
      <tr>
        <td bgcolor="black" style="color:white; border:none">
          <div class="style12" style="font-size:30px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?></b>
            </center>
          </div>
        </td>
      </tr>
    </table>
   
     <div align="center" style="font-size:18px; margin-top:10px; margin-bottom:10px;font-weight:bold;" class="style12"><h2><?php
    // if($query['print_status']==1) {
    //     echo "Duplicate";
    // } else {
    //     echo "Copy";
    // }
    ?></h2></div>
     <div align="center" style="font-size:14px; margin-top:10px; margin-bottom:10px" class="style12">Print Date & Time: <?php echo date("d-m-Y");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>

          <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:none; padding-left:63px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
            <p class="style12" style="font-size:20px">Hassan Toor</p>
            <p class="style12" style="font-size:20px; margin-left:-05px">0302-4180005</p>
          
        </td>
        <td bgcolor="white" style="color:black; border:none;  padding-left:78px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <p class="style12" style="font-size:20px">Help Line</p>
          <p class="style12" style="font-size:20px; margin-left:-18px; color:white">0302-2338273</p>
        </td>
        <td bgcolor="white" colspan="2" style="color:black; border:none; padding-top:10px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <center><p class="style12" style="font-size:20px">Head Office Sialkot</p></center>
          <center><p class="style12" style="font-size:15px; ">Allama Iqbal Road, Cantt Sialkot Opp. Coca Cola Factory.</p></center>
          <center><p class="style12" style="font-size:15px; ">Office: Near Coca Cola Factory Estate By Pass Road, Gujranwala</p></center>
          <center><p class="style12" style="font-size:15px; ">Email: samigoods86@gmail.com</p></center>
        </td>
      </tr>
    </table>   
    <br />
          <table>
      
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Sending Date:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo $query['created_at']; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Builty No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo 'IND-'.$query['id'].' (';
                        if($v_no['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_no['owner']=='Contracted') {
                            echo "2";
                        }  else if($v_no['owner']=='Spot on time') {
                            echo "3";
                        }
                   echo ')'; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Vehicle No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php $v_no = $db->query("SELECT coa_detail FROM vehicle_registration WHERE coa_num='".$query['vehicle_no']."'")->fetch_assoc();
                        echo $v_no['coa_detail'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Driver Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                    // $d_name = $db->query("SELECT coa_detail FROM employee WHERE coa_num='".$query['driver_id']."'")->fetch_assoc();
                    $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$query['driver_id']."'")->fetch_assoc();
                        if(!isset($query1['transactional_acc_name'])) {
                        // $data['driver_name']=$pl3['driver_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                          $driver_name=$query['driver_id'];
                        } else {
                        // $data['driver_name']=$query1['transactional_acc_name'];
                          $driver_name=$query1['transactional_acc_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                        }
                    echo ucfirst($driver_name).' ('.$query['driver_cell'].')';
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Plant:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['source_code']."'")->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Shipment #.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['stn_no'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      </table>
      <table>
      <tr>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor Code:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['destination_code'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT receiving_location FROM source_destination WHERE receiving_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT receiving_location FROM receiving_location WHERE id='".$r_l['receiving_location']."'")->fetch_assoc();
                      echo $query_loc['receiving_location'];
                        }else{
                    $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['destination_code']."'")->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor City:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT city FROM source_destination WHERE receiving_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT city FROM city_om WHERE id='".$r_l['city']."'")->fetch_assoc();
                      echo $query_loc['city'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
      </tr>
    </table>   
    <br />



    <div style=" margin-bottom:10px;">
          <?php if($query['print_status']==1) { ?> 
          <div class="watermark">Duplicate</div>
          <?php }else{ ?>
          <div class="watermark">Copy</div>
          <?php } ?>
      <table  style="border-collapse: collapse; margin-top:-110px">
        <thead>

          <tr>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Sr. #</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>SKU</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Qty.</b></strong></div>
            </th>

          </tr>
        </thead>
        <tbody>
<?php 
        $builty_sku=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$builty_id."'");
        if($builty_sku->num_rows>0){
            $count = 1;
            $total = 0;
            $pallet_qty1=0;
            while($row = $builty_sku->fetch_assoc()){
                $goods_id=$row['goods_id'];
                $goods_table=$row['goods_table'];
                $goods_row=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                $pallet_result=(array_search($goods_row['article_number']??$goods_row['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$row['qty'];
                                
                                } else {
?>
         
           
           <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['article_number'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }
                  ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['description'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        } else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        }
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                        echo $row['qty'];
                        $total = $total + $row['qty'];
                  ?></b></strong></div>
                </td>

              </tr>
<?php
$count++;
}
}
}
?>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total";
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $total;
                                                  ?></b></strong></div>
                </td>


              </tr>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total Pallet"
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $pallet_qty1;
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>








      </table>
      <br><br>
        <table>
      
      <tr>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Clerk Signature:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Shipping Supervisor:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>


      </tr>
      </table>
      <br>
      
    <table>
      
      <tr>

        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Gate Staff:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Distribution Receiving:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
      </tr>
      </table>
    </div>

    


    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
        <div style="break-after:page"></div>

    <div style=" margin-bottom:10px;margin-top:40px !important;">
        <?php 
        $query = $db->query("SELECT * FROM 3pl WHERE id=$builty_id")->fetch_assoc();
        $v_no = $db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$query['vehicle_no']."'")->fetch_assoc();
        ?>
    <br>
    <table width="200" border="1" style="margin-top:-25px">
      <tr>
        <td bgcolor="black" style="color:white; border:none">
          <div class="style12" style="font-size:30px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?></b>
            </center>
          </div>
        </td>
      </tr>
    </table>
   

     <div align="center" style="font-size:14px; margin-top:10px; margin-bottom:10px" class="style12">Print Date & Time: <?php echo date("d-m-Y");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>

          <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:none; padding-left:63px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
            <p class="style12" style="font-size:20px">Hassan Toor</p>
            <p class="style12" style="font-size:20px; margin-left:-05px">0302-4180005</p>
          
        </td>
        <td bgcolor="white" style="color:black; border:none;  padding-left:78px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <p class="style12" style="font-size:20px">Help Line</p>
          <p class="style12" style="font-size:20px; margin-left:-18px; color:white">0302-2338273</p>
        </td>
        <td bgcolor="white" colspan="2" style="color:black; border:none; padding-top:10px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <center><p class="style12" style="font-size:20px">Head Office Sialkot</p></center>
          <center><p class="style12" style="font-size:15px; ">Allama Iqbal Road, Cantt Sialkot Opp. Coca Cola Factory.</p></center>
          <center><p class="style12" style="font-size:15px; ">Office: Near Coca Cola Factory Estate By Pass Road, Gujranwala</p></center>
          <center><p class="style12" style="font-size:15px; ">Email: samigoods86@gmail.com</p></center>
        </td>
      </tr>
    </table>   
    <br />
          <table>
      
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Sending Date:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo $query['created_at']; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Builty No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo 'IND-'.$query['id'].' (';
                        if($v_no['owner']=='Sami Goods') {
                            echo "1";
                        } else if($v_no['owner']=='Contracted') {
                            echo "2";
                        }  else if($v_no['owner']=='Spot on time') {
                            echo "3";
                        }
                   echo ')'; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Vehicle No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php $v_no = $db->query("SELECT coa_detail FROM vehicle_registration WHERE coa_num='".$query['vehicle_no']."'")->fetch_assoc();
                        echo $v_no['coa_detail'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Driver Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                    // $d_name = $db->query("SELECT coa_detail FROM employee WHERE coa_num='".$query['driver_id']."'")->fetch_assoc();
                    $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$query['driver_id']."'")->fetch_assoc();
                        if(!isset($query1['transactional_acc_name'])) {
                        // $data['driver_name']=$pl3['driver_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                          $driver_name=$query['driver_id'];
                        } else {
                        // $data['driver_name']=$query1['transactional_acc_name'];
                          $driver_name=$query1['transactional_acc_name'];
                        //   $data['d_n']=$v_r['driver_name'];
                        }
                    echo ucfirst($driver_name).' ('.$query['driver_cell'].')';
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Plant:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['source_code']."'")->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Shipment #.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['stn_no'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      </table>
      <table>
      <tr>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor Code:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['destination_code'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT receiving_location FROM source_destination WHERE receiving_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT receiving_location FROM receiving_location WHERE id='".$r_l['receiving_location']."'")->fetch_assoc();
                      echo $query_loc['receiving_location'];
                        }else{
                    $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['destination_code']."'")->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Distributor City:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT city FROM source_destination WHERE receiving_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT city FROM city_om WHERE id='".$r_l['city']."'")->fetch_assoc();
                      echo $query_loc['city'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
      </tr>
    </table>   
    <br />



    <div style=" margin-bottom:10px;">
        <?php if($query['print_status']==1) { ?> 
          <div class="watermark">Duplicate</div>
          <?php }else{ ?>
          <div class="watermark">Copy</div>
          <?php } ?>
      <table  style="border-collapse: collapse; margin-top:-110px">
        <thead>

          <tr>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Sr. #</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>SKU</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Qty.</b></strong></div>
            </th>

          </tr>
        </thead>
        <tbody>
<?php 
        $builty_sku=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$builty_id."'");
        if($builty_sku->num_rows>0){
            $count = 1;
            $total = 0;
            $pallet_qty1=0;
            while($row = $builty_sku->fetch_assoc()){
                $goods_id=$row['goods_id'];
                $goods_table=$row['goods_table'];
                $goods_row=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                $pallet_result=(array_search($goods_row['article_number']??$goods_row['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$row['qty'];
                               
                                } else {
?>
         
           
           <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['article_number'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }
                  ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['description'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        } else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        }
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                        echo $row['qty'];
                        $total = $total + $row['qty'];
                  ?></b></strong></div>
                </td>

              </tr>
<?php
$count++;
}
}
}
?>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total"
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $total;
                                                  ?></b></strong></div>
                </td>


              </tr>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total Pallet"
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $pallet_qty1;
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>








      </table>
      <br><br>
        <table>
      
      <tr>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Clerk Signature:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Shipping Supervisor:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>


      </tr>
      </table>
      <br>
      
    <table>
      
      <tr>

        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Gate Staff:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Distribution Receiving:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
      </tr>
      </table>
    </div>

    <div>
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
        var id1=<?php echo $query['id'];?>;
        $.ajax({
          url: '../backend.php',
          type: 'post',
          data: {
            print_status_ind1:1,
            ind_id:id1,
          },
          success: function(data) {

            console.log(data);
          }
        });
      }
jQuery(document).bind("keyup keydown", function(e){
    if(e.ctrlKey && e.keyCode == 80){
       myFunction();
    }
})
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