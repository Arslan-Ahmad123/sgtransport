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
if($_POST['vehicle_code']) {
    $vehicle_code=$_POST['vehicle_code'];
}
if($_POST['distributor_code']) {
    $distributor_code=$_POST['distributor_code'];
}
if($_POST['driver_code']) {
    $driver_code=$_POST['driver_code'];
}
if($_POST['bility']) {
    $bility=$_POST['bility'];
}
if($_POST['costing']!='') {
    $costing=$_POST['costing'];
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Paishgee Report</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Paishgee Report';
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
        $ind_q="SELECT * FROM 3pl WHERE created_at>='$date_from' AND created_at<='$date_to'";
        if($vehicle_code!='') {
            $ind_q.=" AND vehicle_no='$vehicle_code'";
        }
        if($distributor_code!='') {
            $ind_q.=" AND destination_code='$distributor_code'";
        }
        if($driver_code!='') {
            $ind_q.=" AND driver_id='$driver_code'";
        }
        if($bility!='') {
            $ind_q.=" AND id='$bility'";
        }
        $indirect_data=$db->query($ind_q);
        $hau_q="SELECT * FROM haulage WHERE created_at>='$date_from' AND created_at<='$date_to'";
        if($vehicle_code!='') {
            $hau_q.=" AND vehicle_no='$vehicle_code'";
        }
        if($distributor_code!='') {
            $hau_q.=" AND destination_code='$distributor_code'";
        }
        if($driver_code!='') {
            $hau_q.=" AND driver_id='$driver_code'";
        }
        if($bility!='') {
            $hau_q.=" AND id='$bility'";
        }
    	$haulage_data=$db->query($hau_q);
    	$dir_q="SELECT * FROM direct_outload WHERE created_at>='$date_from' AND created_at<='$date_to'";
        if($vehicle_code!='') {
            $dir_q.=" AND vehicle_no='$vehicle_code'";
        }
        if($distributor_code!='') {
            $dir_q.=" AND destination_code='$distributor_code'";
        }
        if($driver_code!='') {
            $dir_q.=" AND driver_id='$driver_code'";
        }
        if($bility!='') {
            $dir_q.=" AND id='$bility'";
        }
    	$direct_data=$db->query($dir_q);
        $t_total=0;
        if($indirect_data->num_rows>0 || $haulage_data->num_rows>0 || $direct_data->num_rows>0) {  
            $data=[];
            $data[]=['Date','Bility','Driver','Vehicle','Size','Dist. Code','Distribution','Paishgee','Other','Master','Total'];
            
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Bility</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Driver</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;word-wrap:wrap;" class="style12" valign="middle">
              <div align="center"><strong><b>Vehicle</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Size</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Dist. Code</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Distribution</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Paishgee</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Other</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Master</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Total</b></strong></div>
            </th> 
          </tr>
        </thead>
        <tbody>
            <?php
        if($indirect_data->num_rows>0) {
            if($costing!='') {
                while($indirect=$indirect_data->fetch_assoc()) {
                $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$indirect['driver_id']."'")->fetch_assoc();
                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                $ind_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$ind_s_d['receiving_location']."'")->fetch_assoc();
                if($v_r['v_size']==1) {
                   $expense= $indirect['expense_20ft'];
                } else if($v_r['v_size']==2) {
                    $expense=$indirect['expense_40ft'];
                }
                if($expense==$costing) {
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['created_at'];$data1[0]=$indirect['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['id'].'-IND';$data1[1]=$indirect['id'].'-IND'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $driver_data['transactional_acc_name']??$indirect['driver_id'];$data1[2]=$driver_data['transactional_acc_name']??$indirect['driver_id']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $v_r['coa_detail'];$data1[3]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php  
                            if($v_r['v_size']==1) {
                                echo '20';
                                $data1[4]='20';
                                // $data1['paishgee']=$indirect['expense_20ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo '40';
                                $data1[4]='40';
                                // $data1['paishgee']=$indirect['expense_40ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_40ft'];
                            }
                        ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $indirect['destination_code'];$data1[5]=$indirect['destination_code'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $ind_r_l['receiving_location'];$data1[6]=$ind_r_l['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $indirect['expense_20ft'];
                               $data1[7]=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $indirect['expense_40ft'];
                                $data1[7]=$indirect['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $expense=$db->query("SELECT * FROM expense WHERE outload_table='3pl' AND outload_id='".$indirect['id']."'");
                             if($expense->num_rows>0) {
                             
                                 $e_row=$expense->fetch_assoc();
                                 echo $e_row['others'];
                                 $data1[8]=$e_row['others'];
                             }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                             $data1[9]='';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $indirect['expense_20ft'];
                               if($indirect['expense_20ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$indirect['expense_20ft']));
                               } else {
                                  $t_total+=(int)$indirect['expense_20ft'];
                               }
                               $data1[10]=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $indirect['expense_40ft'];
                               if($indirect['expense_40ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$indirect['expense_40ft']));
                               } else {
                                  $t_total+=(int)$indirect['expense_40ft'];
                               }
                                $data1[10]=$indirect['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                    </tr>
                    <?php
                    
                    $data[]=$data1;
                    $data1=[];
                }
                
            }
                
            } else {
                while($indirect=$indirect_data->fetch_assoc()) {
                $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$indirect['driver_id']."'")->fetch_assoc();
                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                $ind_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$ind_s_d['receiving_location']."'")->fetch_assoc();
                ?>
                <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['created_at'];$data1[0]=$indirect['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $indirect['id'].'-IND';$data1[1]=$indirect['id'].'-IND'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $driver_data['transactional_acc_name']??$indirect['driver_id'];$data1[2]=$driver_data['transactional_acc_name']??$indirect['driver_id']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $v_r['coa_detail'];$data1[3]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php  
                            if($v_r['v_size']==1) {
                                echo '20';
                                $data1[4]='20';
                                // $data1['paishgee']=$indirect['expense_20ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo '40';
                                $data1[4]='40';
                                // $data1['paishgee']=$indirect['expense_40ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_40ft'];
                            }
                        ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $indirect['destination_code'];
                            $data1[5]=$indirect['destination_code'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $ind_r_l['receiving_location'];$data1[6]=$ind_r_l['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $indirect['expense_20ft'];
                               $data1[7]=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $indirect['expense_40ft'];
                               $data1[7]=$indirect['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $expense=$db->query("SELECT * FROM expense WHERE outload_table='3pl' AND outload_id='".$indirect['id']."'");
                             if($expense->num_rows>0) {
                             
                                 $e_row=$expense->fetch_assoc();
                                 echo $e_row['others'];
                                 $data1[8]=$e_row['others'];
                             }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                             $data1[9]='';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $indirect['expense_20ft'];
                               if($indirect['expense_20ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$indirect['expense_20ft']));
                               } else {
                                  $t_total+=(int)$indirect['expense_20ft'];
                               }
                               $data1[10]=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $indirect['expense_40ft'];
                               if($indirect['expense_40ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$indirect['expense_40ft']));
                               } else {
                                  $t_total+=(int)$indirect['expense_40ft'];
                               }
                               $data1[10]=$indirect['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                    </tr>
            <?php
            $data[]=$data1;
                    $data1=[];
            }
            }
            
            
        }
        if($haulage_data->num_rows>0) {
            if($costing!='') {
                while($haulage=$haulage_data->fetch_assoc()) {
                $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$haulage['driver_id']."'")->fetch_assoc();
	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
	        $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
    	        $haulage_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$haulage_s_d['receiving_location']."'")->fetch_assoc();
    	        if($v_r['v_size']==1) {
                   $expense= $haulage['expense_20ft'];
                } else if($v_r['v_size']==2) {
                    $expense=$haulage['expense_40ft'];
                } 
                if($expense==$costing) {
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['created_at'];$data1[0]=$haulage['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['id'].'-HO';$data1[1]=$haulage['id'].'-HO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $driver_data['transactional_acc_name']??$haulage['driver_id'];$data1[2]=$driver_data['transactional_acc_name']??$haulage['driver_id']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $v_r['coa_detail'];$data1[3]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php  
                            if($v_r['v_size']==1) {
                                echo '20';
                                $data1[4]='20';
                                // $data1['paishgee']=$indirect['expense_20ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo '40';
                                $data1[4]='40';
                                // $data1['paishgee']=$indirect['expense_40ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_40ft'];
                            }
                        ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $haulage['destination_code'];
                            $data1[5]=$haulage['destination_code'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage_r_l['receiving_location'];$data1[6]=$haulage_r_l['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $haulage['expense_20ft'];
                               $data1[7]=$haulage['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $haulage['expense_40ft'];
                               $data1[7]=$haulage['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $expense=$db->query("SELECT * FROM expense WHERE outload_table='haulage' AND outload_id='".$haulage['id']."'");
                             if($expense->num_rows>0) {
                             
                                 $e_row=$expense->fetch_assoc();
                                 echo $e_row['others'];
                                 $data1[8]=$e_row['others'];
                             }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                             $data1[9]='';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $haulage['expense_20ft'];
                               if($haulage['expense_20ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$haulage['expense_20ft']));
                               } else {
                                  $t_total+=(int)$haulage['expense_20ft'];
                               }
                               $data1[10]=$haulage['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $haulage['expense_40ft'];
                               if($haulage['expense_40ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$haulage['expense_40ft']));
                               } else {
                                  $t_total+=(int)$haulage['expense_40ft'];
                               }
                               $data1[10]=$haulage['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                    </tr>
                    <?php
                    $data[]=$data1;
                    $data1=[];
                }
                
            }
            } else {
                while($haulage=$haulage_data->fetch_assoc()) {
                $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$haulage['driver_id']."'")->fetch_assoc();
	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
	        $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
	        $haulage_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$haulage_s_d['receiving_location']."'")->fetch_assoc();
                ?>
                <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['created_at'];$data1[0]=$haulage['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage['id'].'-HO';$data1[1]=$haulage['id'].'-HO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $driver_data['transactional_acc_name']??$haulage['driver_id'];$data1[2]=$driver_data['transactional_acc_name']??$haulage['driver_id']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $v_r['coa_detail'];$data1[3]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php  
                            if($v_r['v_size']==1) {
                                echo '20';
                                $data1[4]='20';
                                // $data1['paishgee']=$indirect['expense_20ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo '40';
                                $data1[4]='40';
                                // $data1['paishgee']=$indirect['expense_40ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_40ft'];
                            }
                        ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $haulage['destination_code'];$data1[5]=$haulage['destination_code'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $haulage_r_l['receiving_location'];$data1[6]=$haulage_r_l['receiving_location']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $haulage['expense_20ft'];
                               $data1[7]=$haulage['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $haulage['expense_40ft'];
                                $data1[7]=$haulage['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $expense=$db->query("SELECT * FROM expense WHERE outload_table='haulage' AND outload_id='".$haulage['id']."'");
                             if($expense->num_rows>0) {
                             
                                 $e_row=$expense->fetch_assoc();
                                 echo $e_row['others'];
                                 $data1[8]=$e_row['others'];
                             }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                             $data1[9]='';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $haulage['expense_20ft'];
                               if($haulage['expense_20ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$haulage['expense_20ft']));
                               } else {
                                  $t_total+=(int)$haulage['expense_20ft'];
                               }
                               $data1[10]=$haulage['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $haulage['expense_40ft'];
                                if($haulage['expense_40ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$haulage['expense_40ft']));
                               } else {
                                  $t_total+=(int)$haulage['expense_40ft'];
                               }
                               $data1[10]=$haulage['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                    </tr>
            <?php
            $data[]=$data1;
                    $data1=[];
            }
            }
            
        }
        if($direct_data->num_rows>0) {
            if($costing!='') {
                while($direct=$direct_data->fetch_assoc()) {
            
                $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$direct['driver_id']."'")->fetch_assoc();
    	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
    	        $direct_s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
    	        if($v_r['v_size']==1) {
                   $expense=$direct['expense_20ft'];
                } else if($v_r['v_size']==2) {
                    $expense=$direct['expense_40ft'];
                } 
                if($expense==$costing) {
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['created_at'];$data1[0]=$direct['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['id'].'-DO';$data1[1]=$direct['id'].'-DO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $driver_data['transactional_acc_name']??$direct['driver_id'];$data1[2]=$driver_data['transactional_acc_name']??$direct['driver_id']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $v_r['coa_detail'];$data1[3]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php  
                            if($v_r['v_size']==1) {
                                echo '20';
                                $data1[4]='20';
                                // $data1['paishgee']=$indirect['expense_20ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo '40';
                                $data1[4]='40';
                                // $data1['paishgee']=$indirect['expense_40ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_40ft'];
                            }
                        ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $direct['destination_code'];$data1[5]=$direct['destination_code'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct_s_d['customer_name'];$data1[6]=$direct_s_d['customer_name']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $direct['expense_20ft'];
                               $data1[7]=$direct['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $direct['expense_40ft'];
                               $data1[7]=$direct['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $expense=$db->query("SELECT * FROM expense WHERE outload_table='direct' AND outload_id='".$direct['id']."'");
                             if($expense->num_rows>0) {
                             
                                 $e_row=$expense->fetch_assoc();
                                 echo $e_row['others'];
                                 $data1[8]=$e_row['others'];
                             }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                             $data1[9]='';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $direct['expense_20ft'];
                               $t_total+=$direct['expense_20ft'];
                               if($direct['expense_20ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$direct['expense_20ft']));
                               } else {
                                  $t_total+=(int)$direct['expense_20ft'];
                               }
                               $data1[10]=$direct['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $direct['expense_40ft'];
                               if($direct['expense_40ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$direct['expense_40ft']));
                               } else {
                                  $t_total+=(int)$direct['expense_40ft'];
                               }
                               $data1[10]=$direct['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                    </tr>
                    <?php
                    $data[]=$data1;
                    $data1=[];
                }
                
            }
            } else {
                while($direct=$direct_data->fetch_assoc()) {
                $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$direct['driver_id']."'")->fetch_assoc();
    	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
    	        $direct_s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
                ?>
                <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['created_at'];$data1[0]=$direct['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct['id'].'-DO';$data1[1]=$direct['id'].'-DO'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $driver_data['transactional_acc_name']??$direct['driver_id'];$data1[2]=$driver_data['transactional_acc_name']??$direct['driver_id']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $v_r['coa_detail'];$data1[3]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php  
                            if($v_r['v_size']==1) {
                                echo '20';
                                $data1[4]='20';
                                // $data1['paishgee']=$indirect['expense_20ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo '40';
                                $data1[4]='40';
                                // $data1['paishgee']=$indirect['expense_40ft'];
                                // $data1['other']=$expense2['others'];
                                // $data1['total']=$indirect['expense_40ft'];
                            }
                        ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $direct['destination_code'];
                            $data1[5]=$direct['destination_code'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $direct_s_d['customer_name'];$data1[6]=$direct_s_d['customer_name']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $direct['expense_20ft'];
                               $data1[7]=$direct['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $direct['expense_40ft'];
                               $data1[7]=$direct['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            $expense=$db->query("SELECT * FROM expense WHERE outload_table='direct' AND outload_id='".$direct['id']."'");
                             if($expense->num_rows>0) {
                             
                                 $e_row=$expense->fetch_assoc();
                                 echo $e_row['others'];
                                 $data1[8]=$e_row['others'];
                             }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                             $data1[9]='';
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($v_r['v_size']==1) {
                               echo $direct['expense_20ft'];
                               if($direct['expense_20ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$direct['expense_20ft']));
                               } else {
                                  $t_total+=(int)$direct['expense_20ft'];
                               }
                               $data1[10]=$direct['expense_20ft'];
                            } else if($v_r['v_size']==2) {
                                echo $direct['expense_40ft'];
                               if($direct['expense_40ft']!='') {
                                    $t_total+=(int)implode('',explode(',',$direct['expense_40ft']));
                               } else {
                                  $t_total+=(int)$direct['expense_40ft'];
                               }
                               $data1[10]=$direct['expense_40ft'];
                            } 
                            ?></b></strong></div>
                        </td>
                    </tr>
            <?php
            $data[]=$data1;
                    $data1=[];
            }
            }
            
        }
        
                ?>
                <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;word-break: break-word !important;" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;font-weight:bold;" valign="middle">
                            <div align="center"><strong><b>
                            <?php
                             echo "Total"
                            ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b>
                            <?php
                            echo $t_total;
                            ?>
                            </b></strong></div>
                        </td>
                    </tr>
                    <?php
                    $data[]=['','','','','','','','','Total',$t_total];
                    
                    ?>
        </tbody>








      </table>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>
    <?php
    $filename = 'csv_files/paishgee.csv';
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
        <a href="./csv_files/paishgee.csv" download="paishgee.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Paishgee Data</b></button>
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