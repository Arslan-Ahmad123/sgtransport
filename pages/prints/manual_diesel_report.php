<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
    $vehicle_code=$_POST['vehicle_code'];
}
$manual_q="SELECT * FROM manual_diesel1 WHERE delete_status=0 AND date>='$from' AND date<='$to'";
if($vehicle_code!='') {
    $manual_q.=" AND vehicle_coa='$vehicle_code'";
}
$manual_data=$db->query($manual_q);
$manual_data1=$db->query($manual_q);
$manual_data2=$db->query($manual_q);

?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Manual Filling Report</title>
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
    if(isset($_POST['done'])){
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Manual Filling Report';
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
            <b style="font-weight:bold;">From Date : </b><?php echo $from ?> 
        </div>
        <div>
            <b style="font-weight:bold;">To Date : </b><?php echo $to ?> 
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

            <!--<b>As On: </b><?php echo $from; ?>-->

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
        
        <?php
            if($manual_data->num_rows>0) {
                $data1=[];
                $ndata=[];
                $ndata[]=['Date','Slip#','Veh.#','Qty','Cost','Location','Destination','City',"KM's",'Total','Average','MTD','YTD'];
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Slip#</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Veh.#</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Qty</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Cost</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Location</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Destination</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>City</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Km's</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Total</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Average</strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>MTD</strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>YTD</strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                while($m_row=$manual_data->fetch_assoc()) {
                    $mlists=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$m_row['id']."'");
                    $status3=0;
                    if($mlists->num_rows>0) {
                        $lkms=0;
                            $status=1;
                        while($mlist=$mlists->fetch_assoc()) {
                    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$m_row['vehicle_coa']."'")->fetch_assoc();
                    
                    if($mlist['table_name']=='Indirect') {
                        $status3=1;
                    ?>
                    <tr>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ? $m_row['date']:'';$ndata1[0]=$m_row['date'] ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['slip']:'';$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        if($status==1) {
                                            echo $v_r['coa_detail']??'';
                                        }
                                            $ndata1[2]=$v_r['coa_detail']??''; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['qty']:'';$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['cost']:'';$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$mlist['source']."' AND receiving_code='".$mlist['destination']."'")->fetch_assoc();
                                        $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                                        $source1=$mlist['source'].'<br>('.$s_l['sending_location'].')';
                                        
                                        echo $source1;
                                        
                                        $n_location.=$source1;
                                        
                                            $ndata1[5]=$mlist['source'].'('.$s_l['sending_location'].')';
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                        $destination1=$mlist['destination'].'('.$r_l['receiving_location'].')';
                                        
                                        
                                        echo $destination1;
                                        
                                        
                                        
                                        $n_location.=$destination1;
                                        $ndata1[6]=$mlist['destination'].'('.$r_l['receiving_location'].')';      
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                                        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                                        
                                        echo $city['city']; 
                                        
                                        $ndata1[7]=$city['city']; 
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;padding:0" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                                    
                                       echo $s_d['km'];
                                       
                                       $lkms+=$s_d['km'];
                                       $ndata1[8]=$s_d['km']; 
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        // echo $lkms;
                                        $ndata1[9]=$lkms;
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                                        // echo number_format($lkms/$m_row['qty'],2);
                                                        $ndata1[10]=number_format($lkms/$m_row['qty'],2); ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        // echo number_format($lkms/$m_row['qty'],2);
                                        $ndata1[11]=number_format($lkms/$m_row['qty'],2);                
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                    $parts = explode('-', $from);
                                    $nkms=0;
                                    $nqtys=0;
                                    $year_date=$parts['0'].'-1-1';
                                    $sale2=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND vehicle_coa='".$m_row['vehicle_coa']."' AND date>='$year_date'");
                                    if($sale2->num_rows>0) {
                                while($s_row=$sale2->fetch_assoc()) {
                                    $status2=1;
                                    $nkms+=$s_row['m_km'];
                                    $nqtys+=$s_row['qty'];
                                    $list=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$s_row['id']."'");
                                    if($list->num_rows>0) {
                                        while($row=$list->fetch_assoc()) {
                                            if($row['table_name']=='Indirect') {
                                                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                                $nkms+=$s_d['km'];
                                            }
                                        }
                                    }
                                }
                                // echo number_format($nkms/$nqtys,2);
                                $ndata1[12]=number_format($nkms/$nqtys,2);
                            }
                                        ?></b></strong></div>
                                                    </td>
                                                    
                                                </tr>
                    <?php
                    if($status==1) {
                        $status=0;
                    }
                    $ndata[]=$ndata1;
                    } else if($mlist['table_name']=='Haulage') {
                        $status3=1;
                    ?>
                    <tr>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['date']:'';$ndata1[0]=$m_row['date'] ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['slip']:'';$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        if($status==1) {
                                            echo $v_r['coa_detail']??'';
                                        }
                                        $ndata1[2]=$v_r['coa_detail']??''; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['qty']:'';$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1 ?$m_row['cost']:'';$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$mlist['source']."' AND receiving_code='".$mlist['destination']."'")->fetch_assoc();
                                        $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                                        $source1=$mlist['source'].'<br>('.$s_l['sending_location'].')';
                                        
                                        echo $source1;
                                        
                                        $n_location.=$mlist['source'].'('.$s_l['sending_location'].')';
                                        
                                            $ndata1[5]=$mlist['source'].'('.$s_l['sending_location'].')';
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                        $destination1=$mlist['destination'].'<br>('.$r_l['receiving_location'].')';
                                        
                                        
                                        echo $destination1;
                                        
                                        
                                        
                                        $n_location.=$lrow['destination'].'('.$r_l['receiving_location'].')';   $ndata1[6]=$mlist['destination'].'<br>('.$r_l['receiving_location'].')';
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                                        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                                        
                                        echo $city['city']; 
                                        
                                        $ndata1[7]=$city['city'];
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;padding:0" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                                    
                                       echo $s_d['km'];
                                       
                                       $lkms+=$s_d['km']; 
                                       $ndata1[8]=$s_d['km'];
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        // echo $lkms;
                                        $ndata1[9]=$lkms;
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                                        // echo number_format($lkms/$m_row['qty'],2);
                                                        $ndata1[10]=number_format($lkms/$m_row['qty'],2); ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        // echo number_format($lkms/$m_row['qty'],2);
                                        $ndata1[11]=number_format($lkms/$m_row['qty'],2);                
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                    $parts = explode('-', $from);
                                    $nkms=0;
                                    $nqtys=0;
                                    $year_date=$parts['0'].'-1-1';
                                    $sale2=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND vehicle_coa='".$m_row['vehicle_coa']."' AND date>='$year_date'");
                                    if($sale2->num_rows>0) {
                                while($s_row=$sale2->fetch_assoc()) {
                                    $status2=1;
                                    $nkms+=$s_row['m_km'];
                                    $nqtys+=$s_row['qty'];
                                    $list=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$s_row['id']."'");
                                    if($list->num_rows>0) {
                                        while($row=$list->fetch_assoc()) {
                                            if($row['table_name']=='Haulage') {
                                                $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                                $nkms+=$s_d['km'];
                                            }
                                        }
                                    }
                                }
                                // echo number_format($nkms/$nqtys,2);
                                $ndata1[12]=number_format($nkms/$nqtys,2);
                            }
                                        ?></b></strong></div>
                                                    </td>
                                                    
                                                </tr>
                    <?php
                    if($status==1) {
                        $status=0;
                    }
                    $ndata[]=$ndata1;
                    } else if($mlist['table_name']=='Direct') {
                        $status3=1;
                    ?>
                    <tr>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1?$m_row['date']:'';$ndata1[0]=$m_row['date'] ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1?$m_row['slip']:'';$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        if($status==1) {
                                            echo $v_r['coa_detail']??'';
                                        }
                                        $ndata1[2]=$v_r['coa_detail']??''; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1?$m_row['qty']:'';$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $status==1?$m_row['cost']:'';$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        echo $mlist['source'];
                                        
                                        // $n_location.=$mlist['source'].'('.$s_l['sending_location'].')';
                                        
                                            $ndata1[5]=$mlist['source'];
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                        $s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$mlist['source']."' AND customer_code='".$mlist['destination']."'")->fetch_assoc();
                                        
                                        echo $mlist['destination']."<br>(".$s_d['customer_name'].")";
                                        
                                        $ndata1[6]=$mlist['destination']."(".$s_d['customer_name'].")";
                                        
                                        // $n_location.=$lrow['destination'].'('.$r_l['receiving_location'].')';               
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                                        
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;padding:0" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                                    
                                                       
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                                       
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                        ?></b></strong></div>
                                                    </td>
                                                    
                                                </tr>
                    <?php
                    if($status==1) {
                        $status=0;
                    }
                    $ndata[]=$ndata1;
                    }
                ?>
                
                <?php
                        }
                    }
                    if($status3==1) {
                    ?>
                    
                    <tr>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php  ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php  ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                         ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php  ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php  ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                                      
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                                        
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black;padding:0" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        
                                                    
                                                       
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        echo $lkms;
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo number_format($lkms/$m_row['qty'],2); ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                            echo number_format($lkms/$m_row['qty'],2);          
                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                        $parts = explode('-', $from);
                                        $nkms=0;
                                        $nqtys=0;
                                        $year_date=$parts['0'].'-1-1';
                                        $sale2=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND vehicle_coa='".$m_row['vehicle_coa']."' AND date>='$year_date'");
                                        if($sale2->num_rows>0) {
                                            while($s_row=$sale2->fetch_assoc()) {
                                            $status2=1;
                                            $nkms+=$s_row['m_km'];
                                            $nqtys+=$s_row['qty'];
                                            $list=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$s_row['id']."'");
                                            if($list->num_rows>0) {
                                                while($row=$list->fetch_assoc()) {
                                                    if($row['table_name']=='Indirect') {
                                                        $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                                        $nkms+=$s_d['km'];
                                                    } else if($row['table_name']=='Haulage') {
                                                        $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                                        $nkms+=$s_d['km'];
                                                    }
                                                }
                                            }
                                            }
                                        echo number_format($nkms/$nqtys,2);
                                        }
                                        ?></b></strong></div>
                                                    </td>
                                                    
                                                </tr>
                    <?php
                    }
                }
            ?>
        </tbody>


      </table>

    </div>
        <?php
        $ndata=[];
        if($manual_data1->num_rows>0) {
            $t_mc=0;
            while($mrow1=$manual_data1->fetch_assoc()) {
                $mc=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$mrow1['id']."'")->num_rows;
                if($mc>$t_mc) {
                    $t_mc=$mc;
                }
            }
        }
        $ndata2[0]='Date';
        $ndata2[1]='Slip#';
        $ndata2[2]='Veh.#';
        $ndata2[3]='Qty';
        $ndata2[4]='Cost';
        $count=5;
        $count1=4*$t_mc;
        for($i=0;$i<$t_mc;$i++) {
            $ndata2[$count]='Location';
            $count++;
            $ndata2[$count]='Destination';
            $count++;
            $ndata2[$count]='City';
            $count++;
            $ndata2[$count]="KM's";
            $count++;
        }
        $count2=5+$count1;
        $ndata2[$count2++]='Total';
        $ndata2[$count2++]='Average';
        $ndata2[$count2++]='MTD';
        $ndata2[$count2++]='YTD';
        $count=5;
        $ndata[]=$ndata2;
        if($manual_data2->num_rows>0) {
            $t_mc=0;
            while($mrow1=$manual_data2->fetch_assoc()) {
                $mlist=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$mrow1['id']."'");
                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$mrow1['vehicle_coa']."'")->fetch_assoc();
                if($mlist->num_rows>0) {
                    $count=5;
                    $lkms=0;
                    $ndata1[0]=$mrow1['date'];
                    $ndata1[1]=$mrow1['slip'];
                    $ndata1[2]=$v_r['coa_detail']??'';
                    $ndata1[3]=$mrow1['qty'];
                    $ndata1[4]=$mrow1['cost'];
                    while($mlrow=$mlist->fetch_assoc()) {
                        if($mlrow['table_name']=='Indirect') {
                            $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$mlrow['source']."' AND receiving_code='".$mlrow['destination']."'")->fetch_assoc();
                            $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            $ndata1[$count++]=$mlrow['source'].'('.$s_l['sending_location'].')';
                            $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                            $ndata1[$count++]=$mlrow['destination'].'('.$r_l['receiving_location'].')'; 
                            $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            $ndata1[$count++]=$city['city'];
                            $lkms+=$s_d['km'];
                            $ndata1[$count++]=$s_d['km'];
                            
                        } else if($mlrow['table_name']=='Haulage') {
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$mlrow['source']."' AND receiving_code='".$mlrow['destination']."'")->fetch_assoc();
                            $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            $source1=$mlrow['source'].'<br>('.$s_l['sending_location'].')';
                            $ndata1[$count++]=$mlrow['source'].'('.$s_l['sending_location'].')';
                            $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                            $ndata1[$count++]=$mlrow['destination'].'('.$r_l['receiving_location'].')'; 
                            $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            $ndata1[$count++]=$city['city'];
                            $lkms+=$s_d['km'];
                            $ndata1[$count++]=$s_d['km'];
                        } else if($mlrow['table_name']=='Direct') {
                            $ndata1[$count++]=$mlrow['source'];
                            $s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$mlrow['source']."' AND customer_code='".$mlrow['destination']."'")->fetch_assoc();
                            $ndata1[$count++]=$mlrow['destination']."(".$s_d['customer_name'].")";
                            $ndata1[$count++]='';
                            $ndata1[$count++]='';
                        }
                    }
                    $count2=5+$count1;
                    if($count<$count2) {
                        for($i=$count;$i<$count2;$i++) {
                            $ndata1[$i]='';
                            $count++;
                        }
                    }
                    $ndata1[$count2++]=$lkms;
                    $ndata1[$count2++]=number_format($lkms/$mrow1['qty'],2);
                    $ndata1[$count2++]=number_format($lkms/$mrow1['qty'],2);
                    $parts = explode('-', $from);
                    $nkms=0;
                    $nqtys=0;
                    $year_date=$parts['0'].'-1-1';
                    $sale2=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND vehicle_coa='".$mrow1['vehicle_coa']."' AND date>='$year_date'");
                    if($sale2->num_rows>0) {
                        while($s_row=$sale2->fetch_assoc()) {
                        $status2=1;
                        $nkms+=$s_row['m_km'];
                        $nqtys+=$s_row['qty'];
                        $list=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$s_row['id']."'");
                        if($list->num_rows>0) {
                            while($row=$list->fetch_assoc()) {
                                if($row['table_name']=='Indirect') {
                                    $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                    $nkms+=$s_d['km'];
                                } else if($row['table_name']=='Haulage') {
                                    $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                    $nkms+=$s_d['km'];
                                }
                            }
                        }
                        }
                    $ndata1[$count2]=number_format($nkms/$nqtys,2);
                    }
                }
                $ndata[]=$ndata1;
                $ndata1=[];
            }
        }
        $ndata = array_filter($ndata);
        // print_r($ndata);
        // echo "<br>";
        ?>

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>
    <?php
    $filename = 'csv_files/manual_filling_report.csv';
    // open csv file for writing
    $f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/prints/$filename", 'w');
    
    if ($f === false) {
        die('Error opening the file ' . $filename);
    }
    // write each row at a time to a file
    foreach ($ndata as $row) {
        fputcsv($f, $row);
    }
    // close the file
    fclose($f);
    ?>



    <div style="margin-bottom:40px;">
        <a href="./csv_files/manual_filling_report.csv" download="manual_filling_report.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Manual Filling Data</b></button>
    </a>
    </div>


    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>
    
    
    <?php
    
            } else {
                echo "No Data Found";
            }
    }
    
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