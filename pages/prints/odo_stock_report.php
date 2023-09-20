<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_to']) {
    // $from=$_POST['date_from'];
    $to=$_POST['date_to'];
}
// $q1="SELECT * FROM product_reg";
// $products_data=$db->query($q1);
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Fuel Ledger Report</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Fuel Ledger Report';
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
         <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
        <!--    <b style="font-weight:bold;">From Date : </b>
        <?php
        // echo $from
        ?>
        -->
        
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

            <!--<b>As On: </b><?php
            // echo $from;
            ?>-->

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
        
        <?php
        $pur=$db->query("SELECT * FROM odo_meter_pur WHERE delete_status=0 AND date<='$to'");
        $sale=$db->query("SELECT * FROM odo_meter_sale WHERE delete_status=0 AND date<='$to' AND status='inhouse'");
        $opening=$db->query("SELECT * FROM odo_meter_opening WHERE delete_status=0 AND created_at<='$to'");
            if($pur->num_rows>0 || $sale->num_rows>0 || $opening->num_rows>0) {
                $data[]=['Item','Opening','P.Q','S.Q',"KM's",'Stock'];
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Item</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Opening</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>P.Q</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>S.Q</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>KM'S Q</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Stock</b></b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                $o_qty=0;
                $p_qty=0;
                $s_qty=0;
                $m_qty=0;
                $stock_qty=0;
                if($opening->num_rows>0) {
                    while($o_row=$opening->fetch_assoc()) {
                        $o_qty+=$o_row['qty'];
                    }
                }
                $o_p=$db->query("SELECT * FROM odo_meter_pur WHERE delete_status=0");
                // if($o_p->num_rows>0) {
                //     while($row=$o_p->fetch_assoc()) {
                //         $o_qty+=$row['qty'];
                //     }
                // }
                if($pur->num_rows>0) {
                    while($p_row=$pur->fetch_assoc()) {
                        $p_qty+=$p_row['qty'];
                    }
                }
                if($sale->num_rows>0) {
                    while($s_row=$sale->fetch_assoc()) {
                        $s_qty+=$s_row['qty'];
                    }
                }
                $manual=$db->query("SELECT * FROM manual_diesel1 WHERE delete_status=0 AND created_at<='$to'  AND status='inhouse'");
                if($manual->num_rows>0) {
                    while($row=$manual->fetch_assoc()) {
                        $m_qty+=$row['qty'];
                    }
                }
                $stock_qty+=$o_qty;
                $stock_qty+=$p_qty;
                $stock_qty-=$s_qty;
                $stock_qty-=$m_qty;
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php
                            // echo $p_row['parts'];
                            echo "Diesel";$data1[0]="Diesel";
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $o_qty;$data1[1]=$o_qty; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $p_qty;$data1[2]=$p_qty; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $s_qty;$data1[3]=$s_qty;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $m_qty;$data1[4]=$m_qty;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $stock_qty;$data1[5]=$stock_qty;
                            ?></b></strong></div>
                        </td>
                    </tr>
                    
        </tbody>
        <?php
        $data[]=$data1;
        $data1=[];
        $data[]=['Total Purchase',$p_qty];
        $data[]=['Total Sale',$s_qty];
        $data[]=['Total Stock',$stock_qty];
        ?>








      </table>
      <div style="width:25%;margin-top:30px;margin-bottom:15px !important;">
          <h3 style="text-align:left;font-weight:800;padding:10px 10px 10px 0px;font-size:16;">Summary</h3>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:600;">Total Purchase</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php
              echo $p_qty;
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:bold;">Total Sale</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php
              echo $s_qty;
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:bold;">Total Stock</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php
              echo $stock_qty;
              ?></div>
          </div>
      </div>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>

    <?php
    $filename = 'csv_files/odo_meter_stock.csv';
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
        <a href="./csv_files/odo_meter_stock.csv" download="fuel_ledger.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Fuel Ledger Data</b></button>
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