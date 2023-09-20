<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['category']) {
    $category=$_POST['category'];
    $from=$_POST['from'];
    $to=$_POST['to'];
} else {
    $from=$_POST['from'];
    $to=$_POST['to'];
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Builty Detail</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Builty Detail';
      ?></div>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php
     if(isset($category)) {
      if($category==1) {
          echo "Indirect";
      } else if($category==2) {
          echo "Haulage";
      } else if($category==3) {
          echo "Direct";
      } else if($category==4) {
          echo "Return";
      }
     }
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
        
        if(isset($category)) {
            if($category==1) {
                $outload_cat="3pl";
            } else if($category==2) {
              $outload_cat="haulage";
            } else if($category==3) {
              $outload_cat="direct_outload";
            } else if($category==4) {
              $outload_cat="return";
            }
        
        $outload=$db->query("SELECT * FROM $outload_cat WHERE created_at>='$from' AND created_at<='$to'");
        if($outload->num_rows>0) {
            $data=[];
        ?>
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Sr No#</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Voucher No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Date</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Source Code</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Source Loc.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Destination Code</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Destination Loc.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle Category</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Driver Name</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Driver Cell</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Stn No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>SKU Code</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Description</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Qty</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Weight</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Total Weight</b></strong></div>
            </th>
            
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                while($outload_row=$outload->fetch_assoc()) {
                    if($category==1) {
                    $outload_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$outload_row['id']."'");
                    } else if($category==2) {
                    $outload_list=$db->query("SELECT * FROM haulage_lists WHERE h_id='".$outload_row['id']."'");
                    } else if($category==3) {
                    $outload_list=$db->query("SELECT * FROM do_lists WHERE do_id='".$outload_row['id']."'");
                    } else if($category==4) {
                    $outload_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$outload_row['id']."'");
                    }
                    if($outload_list->num_rows>0) {
                        while($outload_list_row=$outload_list->fetch_assoc()) {
                    ?>
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php $data1['sr_no']=$count;echo $count++; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            if($category==1) {
                                $data1['voucher_id']='IND-'.$outload_row['id'];
                                echo 'IND-'.$outload_row['id'];    
                            } else if($category==2) {
                                $data1['voucher_id']='HO-'.$outload_row['id'];
                                echo 'HO-'.$outload_row['id'];    
                            } else if($category==3) {
                                $data1['voucher_id']='DO-'.$outload_row['id'];
                                echo 'DO-'.$outload_row['id'];    
                            } 
                             ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['date']=$outload_row['created_at'];
                               echo $outload_row['created_at'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['source_code']=$outload_row['source_code'];
                               echo $outload_row['source_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           if($category==1) {
                                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$outload_row['source_code']."'")->fetch_assoc();
                                $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                                $data1['source_loc']=$s_l['sending_location'];
                                echo $s_l['sending_location'];
                           } else if($category==2) {
                               $h_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$outload_row['source_code']."'")->fetch_assoc();
                                $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$h_s_d['sending_location']."'")->fetch_assoc();
                                $data1['source_loc']=$s_l['sending_location'];
                                echo $s_l['sending_location'];
                           } else if($category==3) {
                               $data1['source_loc']="Coca Cola Gujranwala";
                                echo "Coca Cola Gujranwala";
                           }
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['destination_code']=$outload_row['destination_code'];
                               echo $outload_row['destination_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           if($category==1) {
                                $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$outload_row['destination_code']."'")->fetch_assoc();
                                $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $data1['destination_loc']=$r_l['receiving_location'];
                                echo $r_l['receiving_location'];
                           } else if($category==2) {
                               $h_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$outload_row['destination_code']."'")->fetch_assoc();
                                $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$h_s_d['receiving_location']."'")->fetch_assoc();
                                $data1['destination_loc']=$r_l['receiving_location'];
                                echo $r_l['receiving_location'];
                           } else if($category==3) {
                            //   $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$outload_row['destination_code']."'")->fetch_assoc();
                            //     echo $d_s_d['customer_name'];
                            $data1['destination_loc']='';
                            echo '';
                           }
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$outload_row['vehicle_no']."'")->fetch_assoc();
                                $data1['vehicle_no']=$v_r['coa_detail'];
                                echo $v_r['coa_detail'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                               $data1['owner']=$v_r['owner'];
                                echo $v_r['owner'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $tran_acc=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$outload_row['driver_id']."'");
                                
                                if($tran_acc->num_rows>0) {
                                    $tran_acc_row=$tran_acc->fetch_assoc();
                                    $driver_name=$tran_acc_row['transactional_acc_name'];
                                } else {
                                    $driver_name=$outload_row['driver_id'];
                                }
                                $data1['driver_name']=$driver_name;
                                echo $driver_name;
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['driver_cell']=$outload_row['driver_cell'];
                                echo $outload_row['driver_cell'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['stn_no']=$outload_row['stn_no']??$outload_list_row['stn_no'];
                                echo $outload_row['stn_no']??$outload_list_row['stn_no'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $goods_row=$db->query("SELECT * FROM ".$outload_list_row['goods_table']." WHERE id='".$outload_list_row['goods_id']."'")->fetch_assoc();
                                $data1['sku_code']=$goods_row['article_number']??$goods_row['material_code'];
                                echo $goods_row['article_number']??$goods_row['material_code'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['description']=$goods_row['description']??$goods_row['material_name'];
                                echo $goods_row['description']??$goods_row['material_name'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           $data1['qty']=$outload_list_row['qty'];
                                echo $outload_list_row['qty'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['weight']=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                echo $goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           $qty=$outload_list_row['qty'];
                                $weight=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                $data1['total_weight']=$qty*$weight;
                                echo $qty*$weight;
                           ?>
                            </b></strong></div>
                        </td>
                        
                    </tr>
                    
                    
                    <?php
                        $data[]=$data1;
                        $data1=[];
                        }
                    }
                }
                function get_column_names()
                {
                    $row1[0]='Sr No#';
                    $row1[1]='Voucher No.';
                    $row1[2]='Date';
                    $row1[3]='Source Code';
                    $row1[4]='Source Loc.';
                    $row1[5]='Destination Code';
                    $row1[6]='Destination Loc.';
                    $row1[7]='Vehicle No.';
                    $row1[8]='Vehicle Category';
                    $row1[9]='Driver Name';
                    $row1[10]='Driver Cell';
                    $row1[11]='Stn No.';
                    $row1[12]='SKU Code';
                    $row1[13]='Description';
                    $row1[14]='Qty';
                    $row1[15]='Weight';
                    $row1[16]='Total Weight';
                    return $row1;
                }
                function get_data($data) {
                    $final_data=[];
                    foreach($data as $row) {
                            $new_data[0]=$row['sr_no'];
                            $new_data[1]=$row['voucher_id'];
                            $new_data[2]=$row['date'];
                            $new_data[3]=$row['source_code'];
                            $new_data[4]=$row['source_loc'];
                            $new_data[5]=$row['destination_code'];
                            $new_data[6]=$row['destination_loc'];
                            $new_data[7]=$row['vehicle_no'];
                            $new_data[8]=$row['owner'];
                            $new_data[9]=$row['driver_name'];
                            $new_data[10]=$row['driver_cell'];
                            $new_data[11]=$row['stn_no'];
                            $new_data[12]=$row['sku_code'];
                            $new_data[13]=$row['description'];
                            $new_data[14]=$row['qty'];
                            $new_data[15]=$row['weight'];
                            $new_data[16]=$row['total_weight'];
                            $final_data[]=$new_data;
                            $new_data=[];
                    }
                    return $final_data;
                }
                    $col_names=get_column_names();
                    $col_data=get_data($data);
                    $final_data=[];
                    $final_data[]=$col_names;
                    foreach($col_data as $row) {
                        $final_data[]=$row;
                    }
                
                $filename = 'csv_files/builty_detail.csv';
                
                // open csv file for writing
                $f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');
                
                if ($f === false) {
                    die('Error opening the file ' . $filename);
                }
                
                // write each row at a time to a file
                foreach ($final_data as $row) {
                    fputcsv($f, $row);
                }
                
                // close the file
                fclose($f);
            
            
            ?>
        </tbody>








      </table>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>



    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>
    <div style="margin-top:30px;">
        <a href="../csv_files/builty_detail.csv" download="builty_detail.csv" style="text-decoration:none;">
            <button class="btn" style="background-color: black; color:white; margin-bottom: 10px; margin-top: -15px;padding:10px;cursor:pointer;"><b>Download Builty Detail</b></button>
        </a>
    </div>
    <?php
    
            } else {
                echo "No Data Found";
            }
        } else {
            
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE created_at>='$from' AND created_at<='$to'");
            $haulage_data=$db->query("SELECT * FROM haulage WHERE created_at>='$from' AND created_at<='$to'");
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE created_at>='$from' AND created_at<='$to'");
        if($indirect_data->num_rows>0 || $haulage_data->num_rows>0 || $direct_data->num_rows>0) {
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Sr No#</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Voucher No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Date</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Source Code</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Source Loc.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Destination Code</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Destination Loc.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle Category</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Driver Name</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Driver Cell</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Stn No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>SKU Code</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Description</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Qty</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Weight</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Total Weight</b></strong></div>
            </th>
            
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                $data=[];
                if($indirect_data->num_rows>0) {
                while($indirect_row=$indirect_data->fetch_assoc()) {
                    $outload_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect_row['id']."'");
                    if($outload_list->num_rows>0) {
                        while($outload_list_row=$outload_list->fetch_assoc()) {
                    ?>
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php $data1['sr_no']=$count;echo $count++; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                $data1['voucher_id']='IND-'.$indirect_row['id'];
                                echo 'IND-'.$indirect_row['id'];    
                             
                             ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php 
                               $data1['date']=$indirect_row['created_at'];
                               echo $indirect_row['created_at'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['source_code']=$indirect_row['source_code'];
                               echo $indirect_row['source_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect_row['source_code']."'")->fetch_assoc();
                                $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                                $data1['source_loc']=$s_l['sending_location'];
                                echo $s_l['sending_location'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['destination_code']=$indirect_row['destination_code'];
                               echo $indirect_row['destination_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$indirect_row['destination_code']."'")->fetch_assoc();
                                $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $data1['destination_loc']=$r_l['receiving_location'];
                                echo $r_l['receiving_location'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect_row['vehicle_no']."'")->fetch_assoc();
                                $data1['vehicle_no']=$v_r['coa_detail'];
                                echo $v_r['coa_detail'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                            $data1['owner']=$v_r['owner'];
                                echo $v_r['owner'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $tran_acc=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$indirect_row['driver_id']."'");
                                
                                if($tran_acc->num_rows>0) {
                                    $tran_acc_row=$tran_acc->fetch_assoc();
                                    $driver_name=$tran_acc_row['transactional_acc_name'];
                                } else {
                                    $driver_name=$indirect_row['driver_id'];
                                }
                                $data1['driver_name']=$driver_name;    
                                echo $driver_name;
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['driver_cell']=$indirect_row['driver_cell'];
                                echo $indirect_row['driver_cell'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['stn_no']=$indirect_row['stn_no']??$outload_list_row['stn_no'];
                                echo $indirect_row['stn_no']??$outload_list_row['stn_no'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $goods_row=$db->query("SELECT * FROM ".$outload_list_row['goods_table']." WHERE id='".$outload_list_row['goods_id']."'")->fetch_assoc();
                                $data1['sku_code']=$indirect_row['stn_no']??$outload_list_row['stn_no'];
                                echo $goods_row['article_number']??$goods_row['material_code'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                            $data1['description']=$goods_row['description']??$goods_row['material_name'];
                                echo $goods_row['description']??$goods_row['material_name'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['qty']=$outload_list_row['qty'];
                                echo $outload_list_row['qty'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['weight']=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                echo $goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           $qty=$outload_list_row['qty'];;
                                $weight=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                $data1['total_weight']=$qty*$weight;
                                echo $qty*$weight;
                           ?>
                            </b></strong></div>
                        </td>
                        
                    </tr>
                    
                    
                    <?php
                    $data[]=$data1;
                    $data1=[];
                        }
                    }
                }
        }
                if($haulage_data->num_rows>0) {
                while($haulage_row=$haulage_data->fetch_assoc()) {
                    $outload_list=$db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage_row['id']."'");
                    if($outload_list->num_rows>0) {
                        while($outload_list_row=$outload_list->fetch_assoc()) {
                    ?>
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php $data1['sr_no']=$count;echo $count++; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                $data1['voucher_id']='HO-'.$haulage_row['id'];
                                echo 'HO-'.$haulage_row['id'];    
                             
                             ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['date']=$haulage_row['created_at'];
                               echo $haulage_row['created_at'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['source_code']=$haulage_row['source_code'];
                               echo $haulage_row['source_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $h_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."'")->fetch_assoc();
                                $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$h_s_d['sending_location']."'")->fetch_assoc();
                                $data1['source_loc']=$s_l['sending_location'];
                                echo $s_l['sending_location'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['destination_code']=$haulage_row['destination_code'];
                               echo $haulage_row['destination_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $h_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                                $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$h_s_d['receiving_location']."'")->fetch_assoc();
                                $data1['destination_loc']=$r_l['receiving_location'];
                                echo $r_l['receiving_location'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage_row['vehicle_no']."'")->fetch_assoc();
                                $data1['vehicle_no']=$v_r['coa_detail'];
                                echo $v_r['coa_detail'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['owner']=$v_r['owner'];
                                echo $v_r['owner'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $tran_acc=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$haulage_row['driver_id']."'");
                                
                                if($tran_acc->num_rows>0) {
                                    $tran_acc_row=$tran_acc->fetch_assoc();
                                    $driver_name=$tran_acc_row['transactional_acc_name'];
                                } else {
                                    $driver_name=$haulage_row['driver_id'];
                                }
                                $data1['driver_name']=$driver_name;
                                echo $driver_name;
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['driver_cell']=$haulage_row['driver_cell'];
                                echo $haulage_row['driver_cell'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['stn_no']=$haulage_row['stn_no']??$outload_list_row['stn_no'];
                                echo $haulage_row['stn_no']??$outload_list_row['stn_no'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $goods_row=$db->query("SELECT * FROM ".$outload_list_row['goods_table']." WHERE id='".$outload_list_row['goods_id']."'")->fetch_assoc();
                                $data1['sku_code']=$goods_row['article_number']??$goods_row['material_code'];
                                echo $goods_row['article_number']??$goods_row['material_code'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['description']=$goods_row['description']??$goods_row['material_name'];
                                echo $goods_row['description']??$goods_row['material_name'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['qty']=$outload_list_row['qty'];
                                echo $outload_list_row['qty'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['weight']=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                echo $goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           $qty=$outload_list_row['qty'];;
                                $weight=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                $data1['total_weight']=$qty*$weight;
                                echo $qty*$weight;
                           ?>
                            </b></strong></div>
                        </td>
                        
                    </tr>
                    
                    
                    <?php
                    $data[]=$data1;
                    $data1=[];
                        }
                    }
                }
        }
                if($direct_data->num_rows>0) {
                while($direct_row=$direct_data->fetch_assoc()) {
                    $outload_list=$db->query("SELECT * FROM do_lists WHERE do_id='".$direct_row['id']."'");
                    if($outload_list->num_rows>0) {
                        while($outload_list_row=$outload_list->fetch_assoc()) {
                    ?>
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php $data1['sr_no']=$count;echo $count++; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                $data1['voucher_id']='DO-'.$direct_row['id'];
                                echo 'DO-'.$direct_row['id'];    
                             
                             ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['date']=$direct_row['created_at'];
                               echo $direct_row['created_at'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['source_code']=$direct_row['source_code'];
                               echo $direct_row['source_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['source_loc']="Coca Cola Gujranwala";
                                echo "Coca Cola Gujranwala";
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                               <?php
                               $data1['destination_code']=$direct_row['destination_code'];
                               echo $direct_row['destination_code'];?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['destination_code']='';
                                echo '';
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct_row['vehicle_no']."'")->fetch_assoc();
                                $data1['vehicle_no']=$v_r['coa_detail'];
                                echo $v_r['coa_detail'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['owner']=$v_r['owner'];
                                echo $v_r['owner'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $tran_acc=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$direct_row['driver_id']."'");
                                
                                if($tran_acc->num_rows>0) {
                                    $tran_acc_row=$tran_acc->fetch_assoc();
                                    $driver_name=$tran_acc_row['transactional_acc_name'];
                                } else {
                                    $driver_name=$direct_row['driver_id'];
                                }
                                $data1['driver_name']=$driver_name;
                                echo $driver_name;
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['driver_cell']=$direct_row['driver_cell'];
                                echo $direct_row['driver_cell'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['stn_no']=$direct_row['stn_no']??$outload_list_row['stn_no'];
                                echo $direct_row['stn_no']??$outload_list_row['stn_no'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $goods_row=$db->query("SELECT * FROM ".$outload_list_row['goods_table']." WHERE id='".$outload_list_row['goods_id']."'")->fetch_assoc();
                                $data1['sku_code']=$goods_row['article_number']??$goods_row['material_code'];
                                echo $goods_row['article_number']??$goods_row['material_code'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['description']=$goods_row['description']??$goods_row['material_name'];
                                echo $goods_row['description']??$goods_row['material_name'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['qty']=$outload_list_row['qty'];
                                echo $outload_list_row['qty'];
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                                $data1['weight']=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                echo $goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                           ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b>
                           <?php
                           $qty=$outload_list_row['qty'];;
                                $weight=$goods_row['weight_kg']??($goods_row['wtkg']??($goods_row['wt']??$goods_row['conversion']));
                                $data1['total_weight']=$qty*$weight;
                                echo $qty*$weight;
                           ?>
                            </b></strong></div>
                        </td>
                        
                    </tr>
                    
                    
                    <?php
                    $data[]=$data1;
                    $data1=[];
                        }
                    }
                }
        }
        
        function get_column_names()
        {
            $row1[0]='Sr No#';
            $row1[1]='Voucher No.';
            $row1[2]='Date';
            $row1[3]='Source Code';
            $row1[4]='Source Loc.';
            $row1[5]='Destination Code';
            $row1[6]='Destination Loc.';
            $row1[7]='Vehicle No.';
            $row1[8]='Vehicle Category';
            $row1[9]='Driver Name';
            $row1[10]='Driver Cell';
            $row1[11]='Stn No.';
            $row1[12]='SKU Code';
            $row1[13]='Description';
            $row1[14]='Qty';
            $row1[15]='Weight';
            $row1[16]='Total Weight';
            return $row1;
        }
        function get_data($data) {
            $final_data=[];
            foreach($data as $row) {
                    $new_data[0]=$row['sr_no'];
                    $new_data[1]=$row['voucher_id'];
                    $new_data[2]=$row['date'];
                    $new_data[3]=$row['source_code'];
                    $new_data[4]=$row['source_loc'];
                    $new_data[5]=$row['destination_code'];
                    $new_data[6]=$row['destination_loc'];
                    $new_data[7]=$row['vehicle_no'];
                    $new_data[8]=$row['owner'];
                    $new_data[9]=$row['driver_name'];
                    $new_data[10]=$row['driver_cell'];
                    $new_data[11]=$row['stn_no'];
                    $new_data[12]=$row['sku_code'];
                    $new_data[13]=$row['description'];
                    $new_data[14]=$row['qty'];
                    $new_data[15]=$row['weight'];
                    $new_data[16]=$row['total_weight'];
                    $final_data[]=$new_data;
                    $new_data=[];
            }
            return $final_data;
        }
            $col_names=get_column_names();
            $col_data=get_data($data);
            $final_data=[];
            $final_data[]=$col_names;
            foreach($col_data as $row) {
                $final_data[]=$row;
            }
        
        $filename = 'csv_files/builty_detail.csv';
        
        // open csv file for writing
        $f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');
        
        if ($f === false) {
            die('Error opening the file ' . $filename);
        }
        
        // write each row at a time to a file
        foreach ($final_data as $row) {
            fputcsv($f, $row);
        }
        
        // close the file
        fclose($f);
            
            
            ?>
        </tbody>








      </table>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>



    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>
    <div style="margin-top:30px;">
        <a href="../csv_files/builty_detail.csv" download="builty_detail.csv" style="text-decoration:none;">
            <button class="btn" style="background-color: black; color:white; margin-bottom: 10px; margin-top: -15px;padding:10px;cursor:pointer;"><b>Download Builty Detail</b></button>
        </a>
    </div>
    
    
    <?php
    
            } else {
                echo "No Data Found";
            }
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