<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
    $slip=$_POST['slip'];
    $vehicle_code=$_POST['vehicle_code'];
    $driver=$_POST['driver'];
    $average=$_POST['average'];
    $gb_average=$_POST['gb_average'];
    $mn_average=$_POST['mn_average'];
    $costing=$_POST['costing'];
}
if($vehicle_code!='' && $mn_average>0) {
        $q1="SELECT * FROM odo_meter_sale WHERE delete_status=0 AND date>='$from' AND date<='$to' AND vehicle_coa='$vehicle_code'";
} else {
$q1="SELECT * FROM odo_meter_sale WHERE delete_status=0 AND date>='$from' AND date<='$to'";
if($vehicle_code!='') {
    $q1.=" AND vehicle_coa='$vehicle_code'";
}
if($driver!='') {
    $q1.=" AND driver='$driver'";
}
if($average!='') {
    $q1.=" AND average='$average'";
}
if($slip!='') {
    $q1.=" AND slip='$slip'";
}
if($costing!='') {
    $q1.=" AND average='$costing'";
}
}
$sale_data=$db->query($q1);
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Odo Meter Filling Report</title>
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
    if(isset($_POST['date_from'])){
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Odo Meter Filling Report';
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
            if($sale_data->num_rows>0) {
                $tot_avg=0;
                $count1=0;
                $data[]=['Date','Slip','Vehicle','Driver','Previous Reading','Current Reading',"km's",'Quantity','Average'];
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Slip</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Driver</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Previous Reading</b></b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Current Reading</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Km's</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Status</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Quantity</strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b></b>Average</strong></div>
            </th> 
          </tr>
        </thead>
        <tbody>
            <?php
                $count=1;
                $t_qty=0;
                $t_qty1=0;
                if($mn_average>0) {
                    if($mn_average==1) {
                        $value=0;
                        $s_row=[];
                        while($n_s_row=$sale_data->fetch_assoc()) {
                            if($n_s_row['average']>=$value) {
                                $s_row=$n_s_row;
                                $value=$n_s_row['average'];
                            }
                        }
                        ?>
                        <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['date'];$data1[0]=$s_row['date']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['slip'];$data1[1]=$s_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$s_row['vehicle_coa']."'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[2]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['driver'];$data1[3]=$s_row['driver'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['p_reading'];$data1[4]=$s_row['p_reading']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            
                            echo $s_row['n_reading'];$data1[5]=$s_row['n_reading'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['km'];$data1[6]=$s_row['km'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['status'];;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['qty'];
                            if($s_row['status']=='inhouse') {
                                $t_qty+=$s_row['qty'];
                            }
                            $t_qty1+=$s_row['qty'];
                            $data1[7]=$s_row['qty'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['average'];$data1[8]=$s_row['average'];
                            $tot_avg+=$s_row['average'];
                            $count1++;
                            ?></b></strong></div>
                        </td>
                    </tr>
                        <?php
                        $data[]=$data1;
                        $data1=[];
                    }
                        else if($mn_average==2) {
                        $value=0;
                        $s_row=[];
                        $inc=0;
                        while($n_s_row=$sale_data->fetch_assoc()) {
                            if($inc==0) {
                                $value=$n_s_row['average'];
                                $inc=1;
                            }
                            if($n_s_row['average']<=$value) {
                                $s_row=$n_s_row;
                                $value=$n_s_row['average'];
                            }
                        }
                        ?>
                        <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['date'];$data1[0]=$s_row['date']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['slip'];$data1[1]=$s_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$s_row['vehicle_coa']."'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[2]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['driver'];$data1[3]=$s_row['driver'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['p_reading'];$data1[4]=$s_row['p_reading']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            
                            echo $s_row['n_reading'];$data1[5]=$s_row['n_reading'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['km'];$data1[6]=$s_row['km'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['status'];;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['qty'];
                            if($s_row['status']=='inhouse') {
                                $t_qty+=$s_row['qty'];
                            }
                            $t_qty1+=$s_row['qty'];
                            $data1[7]=$s_row['qty'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['average'];$data1[8]=$s_row['average'];
                            $tot_avg+=$s_row['average'];
                            $count1++;
                            ?></b></strong></div>
                        </td>
                    </tr>
                        <?php
                        $data[]=$data1;
                        $data1=[];
                    }
                } else {
                while($s_row=$sale_data->fetch_assoc()) {
                    // start and last date of previous month
                    $date = $s_row['date'];
                    $start = date("Y-m-01", strtotime ( '-1 month' , strtotime ( $date ) )) ;
                    $end = date("Y-m-t", strtotime ( '-1 month' , strtotime ( $date ) )) ;
                    $prev_s=$db->query("SELECT * FROM odo_meter_sale WHERE delete_status=0 AND date>='$start' AND date<='$end' ORDER BY id DESC LIMIT 1")->fetch_assoc();
                    if($gb_average>0) {
                        if($gb_average==1) {
                            if(isset($prev_s)) {
                                if($s_row['average']>$prev_s['average']) {
                                    ?>
                                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['date'];$data1[0]=$s_row['date']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['slip'];$data1[1]=$s_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$s_row['vehicle_coa']."'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[2]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['driver'];$data1[3]=$s_row['driver'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['p_reading'];$data1[4]=$s_row['p_reading']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            
                            echo $s_row['n_reading'];$data1[5]=$s_row['n_reading'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['km'];$data1[6]=$s_row['km'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['status'];;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['qty'];
                            if($s_row['status']=='inhouse') {
                                $t_qty+=$s_row['qty'];
                            }
                            $t_qty1+=$s_row['qty'];
                            $data1[7]=$s_row['qty'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['average'];$data1[8]=$s_row['average'];
                            $tot_avg+=$s_row['average'];
                            $count1++;
                            ?></b></strong></div>
                        </td>
                    </tr>
                                    <?php
                                    $data[]=$data1;
                        $data1=[];
                                }
                            } else {
                                ?>
                                <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['date'];$data1[0]=$s_row['date']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['slip'];$data1[1]=$s_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$s_row['vehicle_coa']."'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[2]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['driver'];$data1[3]=$s_row['driver'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['p_reading'];$data1[4]=$s_row['p_reading']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            
                            echo $s_row['n_reading'];$data1[5]=$s_row['n_reading'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['km'];$data1[6]=$s_row['km'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['status'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['qty'];
                            if($s_row['status']=='inhouse') {
                                $t_qty+=$s_row['qty'];
                            }
                            $t_qty1+=$s_row['qty'];
                            $data1[7]=$s_row['qty'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['average'];$data1[8]=$s_row['average'];
                            $tot_avg+=$s_row['average'];
                            $count1++;
                            ?></b></strong></div>
                        </td>
                    </tr>
                                <?php
                                $data[]=$data1;
                        $data1=[];
                            }
                            
                        } else if($gb_average==2) {
                            if(isset($prev_s)) {
                                if($s_row['average']<$prev_s['average']) {
                                    ?>
                                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['date'];$data1[0]=$s_row['date']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['slip'];$data1[1]=$s_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$s_row['vehicle_coa']."'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[2]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['driver'];$data1[3]=$s_row['driver'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['p_reading'];$data1[4]=$s_row['p_reading']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            
                            echo $s_row['n_reading'];$data1[5]=$s_row['n_reading'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['km'];$data1[6]=$s_row['km'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['status'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['qty'];
                            if($s_row['status']=='inhouse') {
                                $t_qty+=$s_row['qty'];
                            }
                            $t_qty1+=$s_row['qty'];
                            $data1[7]=$s_row['qty'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['average'];$data1[8]=$s_row['average'];
                            $tot_avg+=$s_row['average'];
                            $count1++;
                            ?></b></strong></div>
                        </td>
                    </tr>
                                    <?php
                                    $data[]=$data1;
                        $data1=[];
                                }
                            }
                        }
                    } else {
                        ?>
                        <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['date'];$data1[0]=$s_row['date']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['slip'];$data1[1]=$s_row['slip']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$s_row['vehicle_coa']."'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[2]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['driver'];$data1[3]=$s_row['driver'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $s_row['p_reading'];$data1[4]=$s_row['p_reading']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            
                            echo $s_row['n_reading'];$data1[5]=$s_row['n_reading'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['km'];$data1[6]=$s_row['km'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['status'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['qty'];
                            if($s_row['status']=='inhouse') {
                                $t_qty+=$s_row['qty'];
                            }
                            $t_qty1+=$s_row['qty'];
                            $data1[7]=$s_row['qty'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_row['average'];$data1[8]=$s_row['average'];
                            $tot_avg+=$s_row['average'];
                            $count1++;
                            ?></b></strong></div>
                        </td>
                    </tr>
                        <?php
                        $data[]=$data1;
                        $data1=[];
                    }
                    
                    
                }
            }
            $data[]=['','','','','','','Total Quantity',$t_qty1,''];
            ?>
            <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;font-weight:bold;"><b>Total Quantity</b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $t_qty1;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b></b></strong></div>
                        </td>
                    </tr>
        </tbody>
      </table>
      <div style="width:25%;margin-top:30px;margin-bottom:15px !important;">
          <h3 style="text-align:left;font-weight:800;padding:10px 10px 10px 0px;font-size:16;">Summary</h3>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:600;">Average Sale</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;text-align:right;"><?php
              echo number_format($tot_avg/$count1,2);
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:600;">Odo Meter Filling</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;text-align:right;"><?php
              echo $t_qty;
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:600;">Manual Filling</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;text-align:right;"><?php
              $manual1=$db->query("SELECT * FROM manual_diesel1 WHERE status='inhouse' AND date>='$from' AND date<='$to'");
              $m_t_qty=0;
              if($manual1->num_rows>0) {
                  while($row=$manual1->fetch_assoc()) {
                      $m_t_qty+=$row['qty'];
                  }
              }
              echo $m_t_qty;
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:bold;">Remaining Stock</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;text-align:right;"><?php
              $r_s=0;
              $stock1=$db->query("SELECT * FROM odo_meter_opening WHERE created_at<='$to'");
              if($stock1->num_rows>0){
                  while($row=$stock1->fetch_assoc()) {
                     $r_s+=$row['qty']; 
                  }
              }
              $stock2=$db->query("SELECT * FROM odo_meter_pur WHERE created_at<='$to'");
              if($stock2->num_rows>0){
                  while($row=$stock2->fetch_assoc()) {
                     $r_s+=$row['qty']; 
                  }
              }
              echo $r_s-$t_qty-$m_t_qty;
              ?></div>
          </div>
      </div>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>
    <?php
    $data[]=['Average Sale',number_format($tot_avg/$count1,2)];
    $data[]=['Remaining Stock',$r_s-$t_qty];
    $filename = 'csv_files/odo_meter_sale.csv';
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
        <a href="./csv_files/odo_meter_sale.csv" download="odo_meter_sale.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Odo Meter Filling Data</b></button>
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