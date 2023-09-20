<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['department']) {
    $department_id=$_POST['department'];
    $from=$_POST['from'];
    $to=$_POST['to'];
    $department=$db->query("SELECT * FROM department WHERE id='$department_id'")->fetch_assoc();
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Attendance Details</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Attendance Details';
      ?></div>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo $department['department'];
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
            <b style="font-weight:bold;">From Date : </b><?= $from ?> 
        </div>
        <div>
            <b style="font-weight:bold;">To Date : </b><?= $to ?> 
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
        $attendance=$db->query("SELECT * FROM attendance WHERE department='$department_id' AND (created_at>='$from' AND created_at<='$to')");
            if($attendance->num_rows>0) {
        
        ?>
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:10px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Sr No.</b></strong></div>
            </th>
            <th width="35%" align="center" style="font-size:10px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Name</b></strong></div>
            </th>
            <?php
            $from1=$from;
            $to1=$to;
            while (strtotime($from1) <= strtotime($to1)) {
                $timestamp = strtotime($from1);
                $day = date('D', $timestamp);
                $from1 = date ("Y-m-d", strtotime("+1 days", strtotime($from1)));
                ?>
                <th width="12%" align="center" style="font-size:10px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                    <div align="center"><strong><b><?php echo $day; ?></b></strong></div>
                </th>
                <?php
            }
            ?>


            
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                $employee_data=$db->query("SELECT * FROM employee WHERE department='$department_id' AND emp_status='1'");
                if($employee_data->num_rows>0) {
                    while($employee=$employee_data->fetch_assoc()) {
                        
                    
                ?>
                            
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?php echo $count++; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;font-weight:bold;" valign="middle">
                            <div align="center"><strong><b><?php echo $employee['coa_detail'].'<br>'; ?> (<?php echo $employee['coa_num']; ?>)</b></strong></div>
                        </td>
                        <?php
                        $from2=$from;
                        $to2=$to;
                        while (strtotime($from2) <= strtotime($to2)) {
                            $timestamp = strtotime($from2);
                            $day = date('D', $timestamp);
                            
                            $attendance_data1=$db->query("SELECT * FROM attendance WHERE department='$department_id' AND created_at='$from2'");
                            if($attendance_data1->num_rows>0) {
                                $attendance1=$attendance_data1->fetch_assoc();
                                    $attendance_list1=$db->query("SELECT * FROM attendance_list WHERE attendance_id='".$attendance1['id']."' AND emp_id='".$employee['coa_num']."'")->fetch_assoc();
                                    if($attendance_list1['status']==1) {
                                        $result='P';
                                    } else if($attendance_list1['status']==2) {
                                        $result='A';
                                    } else if($attendance_list1['status']==3) {
                                        $result='L';
                                    } else if($attendance_list1['status']==4) {
                                        $result='OFF';
                                    } else if($attendance_list1['status']==null){
                                        $result='-';
                                    }
                                
                        ?>
                        <td width="17%" align="center" style="font-size:10px; border:2px solid black;font-weight:bold;<?php echo $result=='A'?'color:red;':($result=='L'?'background-color:green;color:white;':($result=='OFF'?'background-color:lightblue;':''));echo $day=='Sun'?'background-color:red;border:none;':'';?>" valign="middle">
                            <div align="center">
                                <strong>
                                    <b><?php echo $result; ?></b>
                                </strong>
                            </div>
                        </td>
                            <?php
                            } else {
                                ?>
                                <td width="17%" align="center" style="font-size:10px; border:2px solid black;<?php echo $day=='Sun'?'background-color:red;border:none;':'';?>" valign="middle">
                                    <div align="center">
                                        <strong>
                                            <b><?php echo $day=='Sun'?'':'-'; ?></b>
                                        </strong>
                                    </div>
                                </td>
                                <?php
                            }
                            $from2 = date ("Y-m-d", strtotime("+1 days", strtotime($from2)));
                        }
                        ?>
                    </tr>
                    
                    
                <?php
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