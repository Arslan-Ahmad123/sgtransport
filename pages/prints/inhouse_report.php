<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
    $mechanic_id=$_POST['mechanic_id'];
    $vehicle_code=$_POST['vehicle_code'];
}
if($mechanic_id!='' && $vehicle_code!='') {
    $maintenance=$db->query("SELECT * FROM inhouse_maintenance WHERE delete_status=0 AND mechanic_id='$mechanic_id' AND vehicle_code='$vehicle_code' AND created_at>='$from' AND created_at<='$to'");
} else if($mechanic_id!='') {
    $maintenance=$db->query("SELECT * FROM inhouse_maintenance WHERE delete_status=0 AND mechanic_id='$mechanic_id' AND created_at>='$from' AND created_at<='$to'");
} else if($vehicle_code!='') {
    $maintenance=$db->query("SELECT * FROM inhouse_maintenance WHERE delete_status=0 AND vehicle_code='$vehicle_code' AND created_at>='$from' AND created_at<='$to'");
} else {
    $maintenance=$db->query("SELECT * FROM inhouse_maintenance WHERE delete_status=0 AND created_at>='$from' AND created_at<='$to'");
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Inhouse Report</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Inhouse Report';
      ?></div>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo $department['department'];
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

            <!--<b>As On: </b><?php echo $date_from; ?>-->

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
        
        <?php
            if($maintenance->num_rows>0) {
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Vehicle #</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Description</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:12px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Mechanic</b></strong></div>
            </th> 
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                $data=[];
                $data2=['Date','Vehicle #','Description','Mechanic'];
                $data[]=$data2;
                while($m_row=$maintenance->fetch_assoc()) {
                    $data1=[];
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['created_at'];$data1[0]=$m_row['created_at']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$m_row['vehicle_code']."' AND v_status='1'")->fetch_assoc();
                            echo $v_r['coa_detail'];$data1[1]=$v_r['coa_detail'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $m_row['description'];$data1[2]=$m_row['description']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            $mechanic=$db->query("SELECT * FROM inhouse_mechanics WHERE id='".$m_row['mechanic_id']."'")->fetch_assoc();
                            echo $mechanic['name'];$data1[3]=$mechanic['name'];
                            ?></b></strong></div>
                        </td>
                    </tr>
                    <?php
                    $data[]=$data1;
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
    $filename = 'csv_files/inhouse.csv';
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
        <a href="./csv_files/inhouse.csv" download="inhouse.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Inhouse Data</b></button>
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