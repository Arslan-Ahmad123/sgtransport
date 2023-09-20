<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
    $vehicle_code=$_POST['vehicle_code'];
}
$manual_q="SELECT * FROM vehicle_registration WHERE rp_delete_status=0 AND created_at>='$from' AND created_at<='$to'";
if($vehicle_code!='') {
    $manual_q="SELECT * FROM vehicle_route_permit WHERE delete_status=0 AND created_at>='$from' AND created_at<='$to' AND v_coa='$vehicle_code'";
}
$tt_data=$db->query($manual_q);
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Route Permit Report</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Route Permit Report';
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
            if($tt_data->num_rows>0) {
                $data1=[];
                $ndata=[];
                $ndata[]=['Vehicle','Route Permit','Expiry Date Previous','Expiry Date New','Amount'];
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Route Permit</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Expiry Date Previous</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Expiry Date New</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Amount</b></strong></div>
            </th> 
          </tr>
        </thead>
        <tbody>
            <?php
            if($vehicle_code) {
                while($trow=$tt_data->fetch_assoc()) {
                    $v_reg=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$trow['v_coa']."'")->fetch_assoc();
            $route_permit=explode(',',$trow["route_permit"]);
                $new_ids=[];
                for($i=0;$i<count($route_permit);$i++) {
                    
                    $route_permit_data=explode("--",$route_permit[$i]);
                    $new_ids[]=$route_permit_data[0];
                    $route_row=$db->query("SELECT * FROM vehicle_route WHERE id='".$route_permit_data[0]."'")->fetch_assoc();
                    $date1 = $route_permit_data[2];
                    $new_date1 = date('Y-m-d', strtotime($date1. ' -1 months'));
                    // echo $new_date1."<br>";
                    $c_date=date('Y-m-d');
                    
            ?>
            <tr style="<?php
            if($c_date>=$new_date1) {
                echo "background-color:Red;color:white;";
            }
            ?>;">
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $v_reg['coa_detail'];$ndata1[0]=$v_reg['coa_detail'];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_row['v_route'];$ndata1[1]=$route_row['v_route'];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_permit_data[1];$ndata1[2]=$route_permit_data[1];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_permit_data[2];$ndata1[3]=$route_permit_data[2];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_permit_data[3];$ndata1[4]=$route_permit_data[3];
                    ?></b></strong></div>
                </td>
                
            </tr>
            <?php
                    $ndata[]=$ndata1;
                    $ndata1=[];
                        }
            $ndata[]=$ndata1;
            $ndata1=[];
                }
            } else {
                while($trow=$tt_data->fetch_assoc()) {
                if($trow['route_permit']) {
                $route_permit=explode(',',$trow["route_permit"]);
                $new_ids=[];
                for($i=0;$i<count($route_permit);$i++) {
                    $route_permit_data=explode("--",$route_permit[$i]);
                    $new_ids[]=$route_permit_data[0];
                    $route_row=$db->query("SELECT * FROM vehicle_route WHERE id='".$route_permit_data[0]."'")->fetch_assoc();
                    $date1 = $route_permit_data[2];
                    $new_date1 = date('Y-m-d', strtotime($date1. ' -1 months'));
                    // echo $new_date1."<br>";
                    $c_date=date('Y-m-d');
            ?>
            <tr style="<?php
            if($c_date>=$new_date1) {
                echo "background-color:Red;color:white;";
            }
            ?>;">
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $trow['coa_detail'];$ndata1[0]=$trow['coa_detail'];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_row['v_route'];$ndata1[1]=$route_row['v_route'];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_permit_data[1];$ndata1[2]=$route_permit_data[1];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_permit_data[2];$ndata1[3]=$route_permit_data[2];
                    ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                    <div align="center"><strong style="word-wrap:break-word;"><b><?php
                    echo $route_permit_data[3];$ndata1[4]=$route_permit_data[3];
                    ?></b></strong></div>
                </td>
                
            </tr>
            <?php
                    $ndata[]=$ndata1;
                    $ndata1=[];
                        }
                    }
                }
            }
            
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
    $filename = 'csv_files/route_permit_report.csv';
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
        <a href="./csv_files/route_permit_report.csv" download="route_permit_report.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Route Permit Report</b></button>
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