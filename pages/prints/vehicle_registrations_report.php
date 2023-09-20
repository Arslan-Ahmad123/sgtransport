<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
// if($_POST['department']) {
//     $department_id=$_POST['department'];
//     $department=$db->query("SELECT * FROM department WHERE id='$department_id'")->fetch_assoc();
// }
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>List of Vehicles</title>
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
  </style>

<body>
  <style type="text/css" media="print">
    .hideMeInPrint {
      display: none;
    }
    #table1 {
        position:relative;
    }
    #table1 thead{
        position:sticky;
        top:0px;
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'List of Vehicles';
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

            <!--<b>As On: </b><?php echo $date_from; ?>-->

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
        
      <table  style="position: relative;border-collapse:collapse;" id="table1">
        <thead style="position: sticky;
  top: 0;">

          <tr >
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center" ><strong><b>Vehicle #</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Make</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Size</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Model</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Engine No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Chassis No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Driver Name</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Driver No.</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Token Tax</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Token Tax Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Route Permit</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Route Permit Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Fitness Certificate</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Fitness Certificate Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Emission Test</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:13px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Emission Test Date</b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
            $vehicles=$db->query("SELECT * FROM vehicle_registration");
            $count=1;
            if($vehicles->num_rows>0) {
                $data[]=['COA','Vehicle Name','Make','Size','Model','Engine No.','Chassis No.','Driver Name','Driver No.','Token Tax','Token Tax Date','Route Permit','Route Permit Date','Fitness Certificate','Fitness Certificate Date','Emission Test','Emission Test Date'];
                while($vehicles_row=$vehicles->fetch_assoc()) {
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $vehicles_row['coa_detail'].'<br>' ?>(<?php echo  $vehicles_row['coa_num'];
                                $data1[0]=$vehicles_row['coa_num'];
                                $data1[1]=$vehicles_row['coa_detail'];
                            ?>)</b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            
                            $v_company=$db->query("SELECT * FROM vehicle_company WHERE id='".$vehicles_row['v_company']."'")->fetch_assoc();
                            echo $v_company['v_c'];
                            $data1[2]=$v_company['v_c'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            
                            $v_size=$db->query("SELECT * FROM vehicle_size WHERE id='".$vehicles_row['v_size']."'")->fetch_assoc();
                            echo $v_size['v_size'];
                            $data1[3]=$v_size['v_size'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $vehicles_row['model'];
                            $data1[4]=$vehicles_row['model'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $vehicles_row['engine_no'];
                            $data1[5]=$vehicles_row['engine_no'];
                            
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $vehicles_row['chassis_no'];
                            $data1[6]=$vehicles_row['chassis_no'];
                            ?></b></strong></div>
                        </td>
                        <?php
                        $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$vehicles_row['driver_name']."'")->fetch_assoc();
                        ?>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $driver_data['transactional_acc_name']??$vehicles_row['driver_name'];
                            $data1[7]=$driver_data['transactional_acc_name']??$vehicles_row['driver_name'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $vehicles_row['driver_no'];
                            $data1[8]=$vehicles_row['driver_no'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $vehicles_row['token_tax'];
                            $data1[9]=$vehicles_row['token_tax'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            echo $vehicles_row['token_tax_date'];
                            $data1[10]=$vehicles_row['token_tax_date'];
                            ?></b></strong></div>
                        </td>
                        <td width="30%" align="center" style="font-size:11px; border:2px solid black;" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            
                            $route_permit=explode(',',$vehicles_row["route_permit"]);
                            // $new_ids=[];
                            $route1='';
                            if(isset($route_permit)) {
                                
                            for($i=0;$i<count($route_permit);$i++) {
                                $route_permit_data=explode("--",$route_permit[$i]);
                                $new_ids[]=$route_permit_data[0];
                                $route_row=$db->query("SELECT * FROM vehicle_route WHERE id='".$route_permit_data[0]."'")->fetch_assoc();
                                echo $route_row['v_route']."<br><br>";
                                $route1.=$route_row['v_route'].' ';
                            }
                            $data1[11]=$route1;
                            }
                            
                            ?></b></strong></div>
                        </td>
                        <td width="30%" align="center" style="font-size:11px; border:2px solid black;" valign="middle">
                            <div align="center"><strong><b style="word-wrap: break-word;"><?php
                            
                            $route_permit=explode(',',$vehicles_row["route_permit"]);
                            // $new_ids=[];
                            $route2='';
                            if(isset($route_permit)) {
                                
                            for($i=0;$i<count($route_permit);$i++) {
                                $route_permit_data=explode("--",$route_permit[$i]);
                                $new_ids[]=$route_permit_data[0];
                                $route_row=$db->query("SELECT * FROM vehicle_route WHERE id='".$route_permit_data[0]."'")->fetch_assoc();
                                echo $route_permit_data[1]."<br><br>";
                                $route2.=$route_permit_data[1].' ';
                            }
                            $data1[12]=$route2;
                            }
                            
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($vehicles_row['fitness_c']==1) {
                                echo "Fit";
                                $data1[13]="Fit";
                            } else if($vehicles_row['fitness_c']==2) {
                                echo "Unfit";
                                $data1[13]="Unfit";
                            }
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            
                            echo $vehicles_row['fitness_c_exp_date'];
                            $data1[14]=$vehicles_row['fitness_c_exp_date'];
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            if($vehicles_row['emission_test']==1) {
                                echo "Fit";
                                $data1[15]="Fit";
                            } else if($vehicles_row['emission_test']==2) {
                                echo "Unfit";
                                $data1[15]="Unfit";
                            }
                            echo "<br><br>";
                             ?> </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:11px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                                echo $vehicles_row['emission_test_exp_date'];
                                $data1[16]=$vehicles_row['emission_test_exp_date'];
                             ?> </b></strong></div>
                        </td>
                    </tr>
                    <?php
                    $data[]=$data1;
                    $data1=[];
                }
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
    $filename = 'csv_files/list_of_vehicles.csv';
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
        <a href="./csv_files/list_of_vehicles.csv" download="list_of_vehicles.csv" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;padding:4px 10px;border-radius:8px;background-color:black;cursor:pointer;"><b>Download Vehicle Data</b></button>
    </a>
    </div>
    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>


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