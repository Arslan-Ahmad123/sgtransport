<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['employee_id']) {
    $employee_id=$_POST['employee_id'];
    $date_from=$_POST['date_from'];
    $date_to=$_POST['date_to'];
    
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Single Employee Other Incentives</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Single Employee Other Incentives';
      ?></div>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo $department['department'];
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
            <b style="font-weight:bold;">From Date : </b><?= $date_from ?> 
        </div>
        <div>
            <b style="font-weight:bold;">To Date : </b><?= $date_to ?> 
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
        $employee=$db->query("SELECT * FROM employee WHERE coa_num='$employee_id'");
        if($employee->num_rows>0) {
            
                
            
        
                
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Voucher ID</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Other Incentives Date</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Employee</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Other Incentives</b></strong></div>
            </th> 
          </tr>
        </thead>
        <tbody>
            <?php
            while($employee_row=$employee->fetch_assoc()) {
            
            $tot_amount=0;
            $other_incentives=$db->query("SELECT * FROM overtime WHERE active_status='1' AND (created_at>='$date_from' AND created_at<='$date_to')");
            if($other_incentives->num_rows>0) {
            
            while($other_incentives_row=$other_incentives->fetch_assoc()) {
                    $other_incentives_list=$db->query("SELECT * FROM overtime_list WHERE ot_id='".$other_incentives_row['id']."' AND emp_name='".$employee_row['coa_num']."'");
                    if($other_incentives_list->num_rows>0) {
                        while($other_incentives_list_row=$other_incentives_list->fetch_assoc()) {
                                $tot_amount+=$other_incentives_list_row['amt'];
                        
                
                    ?>
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $other_incentives_row['id'].'-OI' ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $other_incentives_row['created_at'] ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $employee_row['coa_detail'] ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $other_incentives_list_row['description'] ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $other_incentives_list_row['amt'] ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    
                    <?php
                        }
                    }
                            
                    }
                }
                ?>
                <tr>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b style="font-weight:bold;">Total Other Incentives</b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $tot_amount ?></b></strong></div>
                        </td>
                    </tr>
                    <?php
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
        }
                        
         else {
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