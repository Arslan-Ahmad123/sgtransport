<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
}
if(isset($_POST['vehicle_code'])) {
    $vehicle_code=$_POST['vehicle_code'];
}
// $q1="SELECT * FROM product_reg";
// $products_data=$db->query($q1);
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Vehicle Avg. Report</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Vehicle Avg. Report';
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
        $sale=$db->query("SELECT * FROM odo_meter_sale WHERE delete_status=0 AND date>='$from' AND date<='$to'");
        $diesel=$db->query("SELECT * FROM diesel_expense WHERE delete_status=0 AND slip_date>='$from' AND slip_date<='$to'");
            if($sale->num_rows>0 || $diesel->num_rows>0) {
                $data[]=['Item','Opening','P.Q','S.Q',"KM's",'Stock'];
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle No#</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Distance Travelled</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Fuel</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>MTD</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>YTD</b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
                    if($vehicle_code!='') {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE delete_status=0 AND coa_num='$vehicle_code'");
                    } else {
                        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE delete_status=0");
                    }
                    $status=0;
                    $status2=0;
                    if($v_r->num_rows>0) {
                        while($v_row=$v_r->fetch_assoc()) {
                            $kms=0;
                            $qtys=0;
                            $nkms=0;
                            $nqtys=0;
                            $sale1=$db->query("SELECT * FROM odo_meter_sale WHERE delete_status=0 AND vehicle_coa='".$v_row['coa_num']."' AND date>='$from' AND date<='$to'");
                            if($sale1->num_rows>0) {
                                while($s_row=$sale1->fetch_assoc()) {
                                    $status=1;
                                    $kms+=$s_row['km'];
                                    $qtys+=$s_row['qty'];
                                    $parts = explode('-', $from);
                                    $year_date=$parts['0'].'-1-1';
                                    $sale2=$db->query("SELECT * FROM odo_meter_sale WHERE delete_status=0 AND vehicle_coa='".$v_row['coa_num']."' AND date>='$year_date'");
                                    if($sale2->num_rows>0) {
                                        while($s_row2=$sale2->fetch_assoc()) {
                                            $nkms+=$s_row2['km'];
                                            $nqtys+=$s_row2['qty'];
                                            $status2=1;
                                        }
                                    }
                                }
                            }
                            $sale1=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND vehicle_coa='".$v_row['coa_num']."' AND date>='$from' AND date<='$to'");
                            if($sale1->num_rows>0) {
                                while($s_row=$sale1->fetch_assoc()) {
                                    $kms+=$s_row['m_km'];
                                    $qtys+=$s_row['qty'];
                                    $list=$db->query("SELECT * FROM manual_diesel1_LIST WHERE md_id='".$s_row['id']."'");
                                    if($list->num_rows>0) {
                                        while($row=$list->fetch_assoc()) {
                                            if($row['table_name']=='Indirect') {
                                                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                                $kms+=$s_d['km'];
                                            } else if($row['table_name']=='Haulage') {
                                                $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$row['source']."' AND receiving_code='".$row['destination']."'")->fetch_assoc();
                                                $kms+=$s_d['km'];
                                            } else if($row['table_name']=='Direct') {
                                                $row=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$source' AND customer_code='$destination'")->fetch_assoc();
                                            }
                                        }
                                    }
                                    $status=1;
                        
                                }
                            }
                            $parts = explode('-', $from);
                                    $year_date=$parts['0'].'-1-1';
                                    $sale2=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND vehicle_coa='".$v_row['coa_num']."' AND date>='$year_date'");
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
                                            } else if($row['table_name']=='Direct') {
                                                $row=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$source' AND customer_code='$destination'")->fetch_assoc();
                                            }
                                        }
                                    }
                                }
                            }
                            if($status==1) {
                    ?>
                            <tr>
                            <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                                    
                                    echo $v_row['coa_detail'];
                                    ?></b></strong></div>
                                </td>
                                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                    <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $kms;  ?></b></strong></div>
                                </td>
                                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                    <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $qtys;  ?></b></strong></div>
                                </td>
                                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                    <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                                    echo number_format($kms/$qtys,2);
                                    ?></b></strong></div>
                                </td>
                                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                                    <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                                    echo number_format($nkms/$nqtys,2);
                                    ?></b></strong></div>
                                </td>
                            </tr>
                    <?php   
                    $status=0;
                    $status2=0;
                                }
                            }
                        }
                    // if($vehicle_code!='') {
                    //     $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='$vehicle_code'");
                    // } else {
                    //     $v_r=$db->query("SELECT * FROM vehicle_registration");
                    // }
                    // $status=0;
                    // $status2=0;
                    // if($v_r->num_rows>0) {
                    //     while($v_row=$v_r->fetch_assoc()) {
                            
                    //         $sale1=$db->query("SELECT * FROM diesel_expense WHERE v_no='".$v_row['coa_num']."' AND slip_date>='$from' AND slip_date<='$to'");
                    //         // $diesel=$db->query("SELECT * FROM diesel_expense WHERE slip_date>='$from' AND slip_date<='$to'");
                    //         if($sale1->num_rows>0) {
                    //             $kms=0;
                    //             $qtys=0;
                    //             while($s_row=$sale1->fetch_assoc()) {
                    //                 // $km1=0;
                    //                 $qtys+=$s_row['qty'];
                    //                 $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='".$from."' AND created_at<='".$to."' AND vehicle_no='".$v_row['coa_num']."'");
                    //                 if($pl3->num_rows>0) {
                    //                     while($pl3_row=$pl3->fetch_assoc()) {
                    //                         $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                    //                         $kms+=$s_d['km'];
                    //                     }
                    //                 }
                    //                 $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='".$from."' AND created_at<='$to' AND vehicle_no='".$v_row['coa_num']."'");
                    //                 if($haulage1->num_rows>0) {
                    //                 while($haulage_row=$haulage1->fetch_assoc()) {
                    //                 $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                    //                 $kms+=$s_d['km'];
                    //                     }   
                    //                 }
                                    
                                    
                                    
                                    
                    //                 $status=1;
                    //                 // $kms+=$s_row['km'];
                    //                 // $qtys+=$s_row['qty'];
                    //                 $parts = explode('-', $from);
                    //                 $year_date=$parts['0'].'-1-1';
                    //                 // $sale2=$db->query("SELECT * FROM diesel_expense WHERE vehicle_coa='".$v_row['coa_num']."' AND date>='$year_date'");
                    //                 $sale2=$db->query("SELECT * FROM diesel_expense WHERE v_no='".$v_row['coa_num']."' AND slip_date>='$year_date'");
                    //                 if($sale2->num_rows>0) {
                    //                     $nkms=0;
                    //                     $nqtys=0;
                    //                     while($s_row2=$sale2->fetch_assoc()) {
                    //                         $nqtys+=$s_row['qty'];
                    //                 $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='$year_date' AND vehicle_no='".$v_row['coa_num']."'");
                                    
                    //                 if($pl3->num_rows>0) {
                    //                     while($pl3_row=$pl3->fetch_assoc()) {
                    //                         $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                    //                         $nkms+=$s_d['km'];
                    //                     }
                    //                 }
                    //                 $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='$year_date' AND vehicle_no='".$v_row['coa_num']."'");
                    //                 if($haulage1->num_rows>0) {
                    //                 while($haulage_row=$haulage1->fetch_assoc()) {
                    //                 $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                    //                 $nkms+=$s_d['km'];
                    //                     }   
                    //                 }
                    //                 $status2=1;
                    //                     }
                    //                 }
                    //             }
                    //         }
                    //         if($status==1) {
                    ?>
                            <!--<tr>-->
                            <!--<td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">-->
                            <!--        <div align="center"><strong style="word-wrap:break-word;"><b>-->
                                    <?php
                                    
                                    // echo $v_row['coa_detail'];
                                    ?>
                            <!--        </b></strong></div>-->
                            <!--    </td>-->
                            <!--<td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">-->
                            <!--        <div align="center"><strong style="word-wrap:break-word;"><b>-->
                                    <?php
                                    
                                    // echo "Manual";
                                    ?>
                                <!--    </b></strong></div>-->
                                <!--</td>-->
                                <!--<td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">-->
                                <!--    <div align="center"><strong style="word-wrap:break-word;"><b>-->
                                        <?php
                                        // echo $kms;
                                        ?>
                                <!--        </b></strong></div>-->
                                <!--</td>-->
                                <!--<td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">-->
                                <!--    <div align="center"><strong style="word-wrap:break-word;"><b>-->
                                    <?php
                                    // echo $qtys;
                                    ?>
                                <!--    </b></strong></div>-->
                                <!--</td>-->
                                <!--<td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">-->
                                <!--    <div align="center"><strong style="word-wrap:break-word;"><b>-->
                                    <?php 
                                    // echo number_format($kms/$qtys,2);
                                    ?>
                                <!--    </b></strong></div>-->
                                <!--</td>-->
                                <!--<td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">-->
                                <!--    <div align="center"><strong style="word-wrap:break-word;"><b>-->
                                    <?php 
                                    // echo number_format($nkms/$nqtys,2);
                                    ?>
                            <!--        </b></strong></div>-->
                            <!--    </td>-->
                            <!--</tr>-->
                    <?php   
                    // $status=0;
                    // $status2=0;
                    //             }
                    //         }
                    //     }
                    
                    ?>
                    
        </tbody>
        <?php
        ?>








      </table>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>

    <?php
    // $filename = 'csv_files/odo_meter_stock.csv';
    // // open csv file for writing
    // $f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/prints/$filename", 'w');
    
    // if ($f === false) {
    //     die('Error opening the file ' . $filename);
    // }
    // // write each row at a time to a file
    // foreach ($data as $row) {
    //     fputcsv($f, $row);
    // }
    // // close the file
    // fclose($f);
    ?>



    <!--<div style="margin-bottom:40px;">-->
    <!--    <a href="./csv_files/odo_meter_stock.csv" download="odo_meter_stock.csv" style="text-decoration:none;">-->
    <!--<button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Odo Meter Stock Data</b></button>-->
    <!--</a>-->
    <!--</div>-->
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