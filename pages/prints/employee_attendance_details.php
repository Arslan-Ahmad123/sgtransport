<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['employee_id']) {
    $employee_id=$_POST['employee_id'];
    $date_from=$_POST['date_from'];
    $date_to=$_POST['date_to'];
    $employee=$db->query("SELECT * FROM employee WHERE coa_num='$employee_id'")->fetch_assoc();
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Employee Attendance Details</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Employee Attendance Details';
      ?></div>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo $employee['coa_detail'];
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
            <b style="font-weight:bold;font-size:14px;">From Date : </b><span style="font-size:14px;"><?= $date_from ?> 
        </div>
        <div>
            <b style="font-weight:bold;font-size:14px;font-size:14px;">To Date : </b><?= $date_to ?> 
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
        $attendance=$db->query("SELECT * FROM attendance WHERE created_at>='$date_from' AND created_at<='$date_to'");
            if($attendance->num_rows>0) {
        
        ?>
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:15px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Employee</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:15px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Date</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:15px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Time In</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:15px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Time Out</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:15px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Total Hours</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:15px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Status</b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
                $presents=0;
                $absents=0;
                $leaves=0;
                $off_days=0;
            
                while($attendance_row=$attendance->fetch_assoc()) {
                    $attendance_list=$db->query("SELECT * FROM attendance_list WHERE attendance_id='".$attendance_row['id']."' AND emp_id='$employee_id'");
                    if($attendance_list->num_rows>0) {
                        while($attendance_list_row=$attendance_list->fetch_assoc()) {
                            if($attendance_list_row['status']==1) {
                                $presents++;
                            } else if($attendance_list_row['status']==2) {
                                $absents++;
                            } else if($attendance_list_row['status']==3) {
                                $leaves++;
                            } else if($attendance_list_row['status']==4) {
                                $off_days++;
                            }
                            // $employee=$db->query("SELECT * FROM employee WHERE id='".$attendance_list_row['emp_id']."'")->fetch_assoc();
                            ?>
                            
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:15px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $employee['coa_detail'].'<br>'; ?> (<?php echo $employee['coa_num']; ?>)</b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:15px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b>
                               <?php
                                    echo $attendance_row['created_at'];
                                ?>
                            </b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:15px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php
                            echo $attendance_list_row['time_in']!=''?$attendance_list_row['time_in']:'-';
                            
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:15px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $attendance_list_row['time_out']!=''?$attendance_list_row['time_out']:'-'; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:15px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php 
                            
                            // calculate hour
                            // $time_in=$attendance_list_row['time_in'];
                            // $time_out=$attendance_list_row['time_out'];
                            // $htime_in=explode(":",$time_in)[0];
                            // $htime_out=explode(":",$time_out)[0];
                            // if($htime_in!='' && $htime_out!='') {
                            //     if($htime_in>=12 && ($htime_out<12 || $htime_out<$htime_in)) {
                            //         $htime_out+=24;
                                    // print_r("Condition 1");
                                // }
                                // else if($htime_out==0) {
                                //     $htime_out=12;
                                    // print_r("Condition 2");
                                // }
                                // else if($htime_in<12 && $htime_out<$htime_in) {
                                //     $htime_out+=24;
                                    // print_r("Condition 3");
                                // } else {
                                    // print_r("Time in : "+$htime_in);
                                    // print_r("Time out : "+$htime_out);
                                    // print_r("No Condition run");
                                    
                            //     }
                            // }
                            
                            // if($htime_in!='' && $htime_out!='') {
                            // $calc_hour=$htime_out-$htime_in;
                            // } else {
                            //     $calc_hour=0;
                            // }
                            // echo $calc_hour;
                            echo $attendance_list_row['t_hours']??8;
                            
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:15px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b>
                               <?php 
                                if($attendance_list_row['status']==1) {
                                    echo "Present";
                                } else if($attendance_list_row['status']==2) {
                                    echo "Absent";
                                } else if($attendance_list_row['status']==3) {
                                    echo "Leave";
                                } else if($attendance_list_row['status']==4) {
                                    echo "Off Days";
                                }
                        
                            ?> 
                            </b></strong></div>
                        </td>
                    </tr>
                    
                    
                    <?php
                        } 
                    }
                }
            
            
            ?>
        </tbody>








      </table>
      <div style="width:25%;margin-top:30px;margin-bottom:15px !important;">
          <h3 style="text-align:left;font-weight:800;padding:10px 10px 10px 0px;font-size:16;">Summary of Attendance</h3>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:600;">Presents</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php
              if($presents==0 || $presents==1) {
                  echo $presents.' day';
              } else {
                  echo $presents.' days';
              }
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:bold;">Absents</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php
              if($absents==0 || $absents==1) {
                  echo $absents.' day';
              } else {
                  echo $absents.' days';
              }
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:bold;">Leaves</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php
              if($leaves==0 || $leaves==1) {
                  echo $leaves.' day';
              } else {
                  echo $leaves.' days';
              }
              ?></div>
          </div>
          <div style="display:flex;">
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;font-weight:bold;">Off Days</div>
              <div style="width:50%;padding:10px 10px 5px 0px;font-size:14px;"><?php 
              if($off_days==0 || $off_days==1) {
                  echo $off_days.' day';
              } else {
                  echo $off_days.' days';
              }
              ?></div>
          </div>
      </div>

    </div>
        

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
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