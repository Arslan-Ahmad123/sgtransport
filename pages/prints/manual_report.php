<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
    $vehicle_code=$_POST['vehicle_code'];
    $costing=$_POST['costing'];
    $qty=$_POST['qty'];
    // $trip=$_POST['trip'];
    $average=$_POST['average'];
}
$manual_q="SELECT * FROM diesel_expense WHERE delete_status=0 AND created_at>='$from' AND created_at<='$to'";
if($vehicle_code!='') {
    $manual_q.=" AND v_no='$vehicle_code'";
} 
if($costing!='') {
    $manual_q.=" AND cost='$costing'";
}
if($qty!='') {
    $manual_q.=" AND qty='$qty'";
}
$manual_data=$db->query($manual_q);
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
                $ndata[]=['Date','Slip#','Veh.#','Qty','Cost','Location','Destination','City',"KM's",'Total','MTD','Average'];
        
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
              <div align="center"><strong style="word-break:break-all"><b></b>Status</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Km's</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Total</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>MTD</strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Average</strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                while($m_row=$manual_data->fetch_assoc()) {
                    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$m_row['v_no']."'")->fetch_assoc();
                    $slip_date=$m_row['slip_date'];
                    $no_rows=0;
                    $tot_kms=0;
                    $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='".$slip_date."' AND vehicle_no='".$m_row['v_no']."'");
                    $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='".$slip_date."' AND vehicle_no='".$m_row['v_no']."'");
                    $direct1=$db->query("SELECT * FROM direct_outload WHERE created_at>='".$m_row['created_at']."' AND vehicle_no='".$m_row['v_no']."'");
                    if($pl3->num_rows>0 || $haulage1->num_rows>0 || $direct1->num_rows>0) {
                        if($pl3->num_rows>0) {
                                    $no_rows+=$pl3->num_rows;
                                    $arr1=[];
                                    $arr1['vehicle']=$v_r['coa_detail'];
                                    $arr1['no_rows']=$no_rows;
                                    $data1[]=$arr1;
                                    while($pl3_row=$pl3->fetch_assoc()) {
                                        $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."'")->fetch_assoc();
                                        $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                                        
                                        
                                        if($pl3_row['destination_code']!='') {
                                            $s_d2=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$pl3_row['destination_code']."'");
                                            $s_d3=$s_d2->fetch_assoc();
                                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d3['receiving_location']."'")->fetch_assoc();
                                        }
                                        
                
                
                                        $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                                        if($s_d!='') {
                                            $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'"    )->fetch_assoc();
                                            $tot_kms+=$s_d['km'];
                                        }
                                        // start and last date of previous month
                                        $date = $m_row['created_at'];
                                        $start = date("Y-m-01", strtotime ( '-1 month' , strtotime ( $date ) )) ;
                                        $end = date("Y-m-t", strtotime ( '-1 month' , strtotime ( $date ) )) ;
                                        // previous month average
                                        $tot_kms_n=0;
                                        $pl3_n=$db->query("SELECT * FROM 3pl WHERE created_at>='".$start."' AND created_at<='$end' AND vehicle_no='".$m_row['v_no']."'");
                                        if($pl3_n->num_rows>0) {
                                            while($pl3_row_n=$pl3_n->fetch_assoc())     {
                                                $s_d1_n=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row_n['source_code']."'")->fetch_assoc();
                                            $sending_location_n=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1_n['sending_location']."'")->fetch_assoc();
                                            
                                            
                                            if($pl3_row_n['destination_code']!='') {
                                                $s_d2_n=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$pl3_row_n['destination_code']."'");
                                                $s_d3_n=$s_d2_n->fetch_assoc();
                                                    $receiving_location_n=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d3_n['receiving_location']."'")->fetch_assoc();
                                            }
                                            
                    
                    
                                            $s_d_n=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row_n['source_code']."' AND receiving_code='".$pl3_row_n['destination_code']."'")->fetch_assoc();
                                            if($s_d_n!='') {
                                                $city_n=$db->query("SELECT * FROM city_om WHERE id='".$s_d_n['city']."'"    )->fetch_assoc();
                                                $tot_kms_n+=$s_d_n['km'];
                                            }   
                                            }
                                            $prev_avg=$tot_kms_n/$m_row['qty'];
                                            $curr_avg=$tot_kms/$m_row['qty'];
                                        }
                                        if($average>0) {
                                            if($average==1) {
                                                if($prev_avg==0 || $curr_avg>$prev_avg) {
                                                    ?>
                                                    <tr>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['created_at'];$ndata1[0]=$m_row['created_at'] ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail']??'';$ndata1[2]=$v_r['coa_detail']??''; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km']??0;$ndata1[8]=$s_d['km']??0; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                                        if($m_row['qty']==0) {
                                                            echo "0";
                                                            $ndata1[10]="0";
                                                        } else {
                                                            echo number_format($tot_kms/$m_row['qty'],2);
                                                            $ndata1[10]=number_format($tot_kms/$m_row['qty'],2);
                                                        }
                                                        ?></b></strong></div>
                                                    </td>
                                                    <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                                        <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                                        if($prev_avg==0) {
                                                            echo "Good";
                                                            $ndata1[11]="Good";
                                                        } else {
                                                            echo $curr_avg>$prev_avg?'Good':'Bad';
                                                            $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                                                        }
                                                        ?></b></strong></div>
                                                    </td>
                                                    
                                                </tr>
                                                    <?php
                                                    $ndata[]=$ndata1;
                                                    $ndata1=[];
                                                }
                                            } else if($average==2) {
                                                if($prev_avg!=0 && $curr_avg<$prev_avg) {
                                                  ?>
                                                  <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['created_at'];$ndata1[0]=$m_row['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail']??'';$ndata1[2]=$v_r['coa_detail']??''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km']??0;$ndata1[8]=$s_d['km']??0; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($m_row['qty']==0) {
                                echo "0";
                                $ndata1[10]='0';
                            } else {
                                echo number_format($tot_kms/$m_row['qty'],2);
                                $ndata1[10]=number_format($tot_kms/$m_row['qty'],2);
                            }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($prev_avg==0) {
                                echo "Good";
                                $ndata1[11]='Good';
                            } else {
                                echo $curr_avg>$prev_avg?'Good':'Bad';
                                $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                            }
                            ?></b></strong></div>
                        </td>
                        
                    </tr>
                                                  <?php
                                                  $ndata[]=$ndata1;
                                                }
                                            }
                                        } else {
                                            ?>
                                            <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['created_at'];$ndata1[0]=$m_row['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail']??'';$ndata1[2]=$v_r['coa_detail']??''; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km']??0;$ndata1[8]=$s_d['km']??0; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($m_row['qty']==0) {
                                echo "0";
                                $ndata1[10]='0';
                            } else {
                                echo number_format($tot_kms/$m_row['qty'],2);
                                $ndata1[10]=number_format($tot_kms/$m_row['qty'],2);
                            }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($prev_avg==0) {
                                echo "Good";
                                $ndata1[11]='Good';
                            } else {
                                echo $curr_avg>$prev_avg?'Good':'Bad';
                                $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                            }
                            ?></b></strong></div>
                        </td>
                        
                    </tr>
                                            <?php
                                            $ndata[]=$ndata1;
                                            $ndata1=[];
                                        }
                                        
                            }
                        }
                    if($haulage1->num_rows>0) {
                    $no_rows+=$haulage1->num_rows;
                    $arr1=[];
                    $arr1['vehicle']=$v_r['coa_detail'];
                    $arr1['no_rows']=$no_rows;
                    $data1[]=$arr1;
                    while($haulage_row=$haulage1->fetch_assoc()) {
                        $s_d1=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."'")->fetch_assoc();
                        $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
                        
                        
                        $s_d2=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage_row['destination_code']."'");
                        $s_d3=$s_d2->fetch_assoc();
                        $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d3['receiving_location']."'")->fetch_assoc();
                        
                            
                        $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                        $tot_kms+=$s_d['km'];
                        // start and last date of previous month
                        $date = $m_row['created_at'];
                        $start = date("Y-m-01", strtotime ( '-1 month' , strtotime ( $date ) )) ;
                        $end = date("Y-m-t", strtotime ( '-1 month' , strtotime ( $date ) )) ;
                        // previous month average
                        $tot_kms_n=0;
                        $haulage1_n=$db->query("SELECT * FROM haulage WHERE created_at>='".$start."' AND created_at<='$end' AND  vehicle_no='".$m_row['v_no']."'");
                        if($haulage1_n->num_rows>0) {
                        while($haulage_row_n=$haulage1_n->fetch_assoc())     
                                {
                                    $s_d1_n=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row_n['source_code']."'")->fetch_assoc();
                                    $sending_location_n=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1_n['sending_location']."'")->fetch_assoc();
                                    
                                    
                                    $s_d2_n=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage_row_n['destination_code']."'");
                                    $s_d3_n=$s_d2_n->fetch_assoc();
                                    $receiving_location_n=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d3_n['receiving_location']."'")->fetch_assoc();
                                    
                                        
                                    $s_d_n=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row_n['source_code']."' AND receiving_code='".$haulage_row_n['destination_code']."'")->fetch_assoc();
                                    $tot_kms_n+=$s_d_n['km']; 
                                }
                            $prev_avg=$tot_kms_n/$m_row['qty'];
                            $curr_avg=$tot_kms/$m_row['qty'];
                        }
                        if($average>0) {
                            if($average==1) {
                                if($prev_avg==0 || $curr_avg>$prev_avg) {
                                    ?>
                                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo "Haulage";$ndata1[0]="Haulage"; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail'];$ndata1[2]=$v_r['coa_detail']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km'];$ndata1[8]=$s_d['km']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo number_format($tot_kms/$m_row['qty'],2);$ndata1[10]=number_format($tot_kms/$m_row['qty'],2); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($prev_avg==0) {
                                echo "Good";
                                $ndata1[11]='Good';
                            } else {
                                echo $curr_avg>$prev_avg?'Good':'Bad';
                                $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                            }  
                            ?></b></strong></div>
                        </td>
                        
                    </tr>
                                    <?php
                                    $ndata[]=$ndata1;
                                    $ndata1=[];
                                }
                            } else if($average==2) {
                                if($prev_avg!=0 || $curr_avg<$prev_avg) {
                                    ?>
                                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo "Haulage";$ndata1[0]="Haulage"; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail'];$ndata1[2]=$v_r['coa_detail']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km'];$ndata1[8]=$s_d['km']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo number_format($tot_kms/$m_row['qty'],2);$ndata1[10]=number_format($tot_kms/$m_row['qty'],2); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($prev_avg==0) {
                                echo "Good";
                                $ndata1[11]='Good';
                            } else {
                                echo $curr_avg>$prev_avg?'Good':'Bad';
                                $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                            }  
                            ?></b></strong></div>
                        </td>
                        
                    </tr>
                                    <?php
                                    $ndata[]=$ndata1;
                                    $ndata1=[];
                                }
                            }
                        } else {
                            ?>
                            <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo "Haulage";$ndata1[0]="Haulage"; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail'];$ndata1[2]=$v_r['coa_detail']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km'];$ndata1[8]=$s_d['km']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo number_format($tot_kms/$m_row['qty'],2);$ndata1[10]=number_format($tot_kms/$m_row['qty'],2); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($prev_avg==0) {
                                echo "Good";
                                $ndata1[11]='Good';
                            } else {
                                echo $curr_avg>$prev_avg?'Good':'Bad';
                                $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                            }  
                            ?></b></strong></div>
                        </td>
                        
                    </tr>
                            <?php
                            $ndata[]=$ndata1;
                            $ndata1=[];
                            
                        }
                        ?>
                        <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo "Haulage";$ndata1[0]="Haulage"; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['slip'];$ndata1[1]=$m_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $v_r['coa_detail'];$ndata1[2]=$v_r['coa_detail']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['qty'];$ndata1[3]=$m_row['qty']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['cost'];$ndata1[4]=$m_row['cost']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $sending_location['sending_location'];$ndata1[5]=$sending_location['sending_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $receiving_location['receiving_location'];$ndata1[6]=$receiving_location['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $city['city'];$ndata1[7]=$city['city']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['status']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_d['km'];$ndata1[8]=$s_d['km']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $tot_kms;$ndata1[9]=$tot_kms; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo number_format($tot_kms/$m_row['qty'],2);$ndata1[10]=number_format($tot_kms/$m_row['qty'],2); ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($prev_avg==0) {
                                echo "Good";
                                $ndata1[11]='Good';
                            } else {
                                echo $curr_avg>$prev_avg?'Good':'Bad';
                                $ndata1[11]=$curr_avg>$prev_avg?'Good':'Bad';
                            }  
                            ?></b></strong></div>
                        </td>
                        
                    </tr>
                        <?php
                        $ndata[]=$ndata1;
                        $ndata1=[];
                            }
                        }
                        if($direct1->num_rows>0) {
                                    $no_rows+=$direct1->num_rows;
                        }
                    }
                }
            ?>
        </tbody>





    <?php
    $ndata[]=['',''];
    $ndata[]=['Vehicle','Trip'];
    
    
    ?>


      </table>
      <table style="border-collapse:collapse;border:2px solid black;margin-top:40px">
          <tr>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:centertext-align:center;;">Vehicle</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Trip</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Vehicle</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Trip</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Vehicle</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Trip</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Vehicle</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Trip</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Vehicle</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Trip</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Vehicle</th>
            <th style="border:2px solid black;font-weight:bold;font-size:12px;text-align:center;">Trip</th>
          </tr>
          <?php
          $count=0;
          foreach($data1 as $data) {
              if($count==0) {
                  ?>
                  <tr>
                  <?php
              }
              ?>
                  <td style="border:2px solid black;font-size:12px;text-align:center;"><?php echo $data['vehicle'];$ndata1[0]=$data['vehicle'];?></td>
            <td style="border:2px solid black;font-size:12px;text-align:center;"><?php echo $data['no_rows'];$ndata1[1]=$data['no_rows'];?></td>
              <?php
              $count+=1;
              if($count==6) {
                  $count=0;
                  ?>
                  </tr>
                  <?php
              }
              $ndata[]=$ndata1;
              $ndata1=[];
          }
          ?>
      </table>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>
    <?php
    $filename = 'csv_files/manual.csv';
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
        <a href="./csv_files/manual.csv" download="manual.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Manual Data</b></button>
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