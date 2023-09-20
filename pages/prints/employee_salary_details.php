<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['employee_id']) {
    $employee_id=$_POST['employee_id'];
    $from_date=$_POST['date_from'];
    $to_date=$_POST['date_to'];
    $employee=$db->query("SELECT * FROM employee WHERE id='$employee_id'")->fetch_assoc();
}
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Single Employee Salary</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Single Employee Salary';
      ?></div>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo $employee['coa_detail'];
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <div style="display:flex;justify-content:space-between;margin:10px;">
        <div>
            <b style="font-weight:bold;">From Date : </b><?= $from_date ?> 
        </div>
        <div>
            <b style="font-weight:bold;">To Date : </b><?= $to_date ?> 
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
            
    
        
        
        
        
        
    
        
        ?>
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Employee Name</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Total Days</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Present Days</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Leave Days</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Absent Days</b></strong></div>
            </th>
            <!--<th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">-->
            <!--  <div align="center"><strong><b>Advance To Employee</b></strong></div>-->
            <!--</th>-->
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Advance Deduction</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Other Incentive</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Basic Salary</b></strong></div>
            </th>
            <!--<th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">-->
            <!--  <div align="center"><strong><b>Gross Salary</b></strong></div>-->
            <!--</th>-->
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Per Day Wage</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Total Salary</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Net Salary</b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php   
            
            $emp_id=$employee['id'];
            $emp_code=$employee['coa_num'];
            // total days to absent days
            function dateDiff($date1, $date2)  //days find function
        { 
            $diff = strtotime($date2) - strtotime($date1); 
            return abs(round($diff / 86400)); 
        } 
            // $tot_days=dateDiff($from_date,$to_date)+1;
            $tot_days=30;
            // $tot_days+=1;
            // days variables
            $present_days=0;
            $absent_days=0;
            $leave_days=0;
            $attendance=$db->query("SELECT * FROM attendance WHERE created_at>='$from_date' AND created_at<='$to_date'");
            if($attendance->num_rows>0) {
                while($attendance_row=$attendance->fetch_assoc()) {
                    
                    $att_id=$attendance_row['id'];
                    $att_list=$db->query("SELECT * FROM attendance_list WHERE emp_id='$emp_code' AND attendance_id='$att_id'");
                    if($att_list->num_rows>0) {
                        while($att_list_row=$att_list->fetch_assoc()) {
                            //present days
                            if($att_list_row['status']==1) {
                                $present_days+=1;
                            }
                            // absent days
                            else if($att_list_row['status']==2) {
                                $absent_days+=1;
                            }
                            // leave days
                            else if($att_list_row['status']==3) {
                                $leave_days+=1;
                            }
                        }
                    }
                }
            }
            // employee advance
            $advance_data=0;
            $advance=$db->query("SELECT * FROM advance WHERE active_status='1' AND created_at>='$from_date' AND created_at<='$to_date'");
            if($advance->num_rows>0) {
                while($advance_row=$advance->fetch_assoc()) {
                    $adv_id=$advance_row['id'];
                    $advance_list=$db->query("SELECT * FROM advance_lists WHERE title='$emp_code' AND adv_id='$adv_id'");
                    if($advance_list->num_rows>0) {
                        while($adv_list_row=$advance_list->fetch_assoc()) {
                            $advance_data+=$adv_list_row['amount'];
                        }
                    }
                }
            }
            // advance return
            $advance_return_data=0;
            $advance_return=$db->query("SELECT * FROM advance_return WHERE active_status='1' AND created_at>='$from_date' AND created_at<='$to_date'");
            if($advance_return->num_rows>0) {
                while($advance_return_row=$advance_return->fetch_assoc()) {
                    $adv_return_id=$advance_return_row['id'];
                    $advance_return_list=$db->query("SELECT * FROM advance_return_lists WHERE title='$emp_code' AND ar_id='$adv_return_id'");
                    if($advance_return_list->num_rows>0) {
                        while($adv_return_list_row=$advance_return_list->fetch_assoc()) {
                            $advance_return_data+=$adv_return_list_row['amount'];
                        }
                    }
                }
            }
            // other incentives
            $incentive_data=0;
            $incentive=$db->query("SELECT * FROM overtime WHERE active_status='1' AND created_at>='$from_date' AND created_at<='$to_date'");
            if($incentive->num_rows>0) {
                while($incentive_row=$incentive->fetch_assoc()) {
                    $incentive_id=$incentive_row['id'];
                    $incentive_list=$db->query("SELECT * FROM overtime_list WHERE emp_name='$emp_code' AND ot_id='$incentive_id'");
                    if($incentive_list->num_rows>0) {
                        while($incentive_list_row=$incentive_list->fetch_assoc()) {
                            $incentive_data+=$incentive_list_row['amt'];
                        }
                    }
                }
            }
            
            // per day wage
            $per_d_wage=0;
            if($employee['salary']!='') {
                $per_d_wage=round($employee['salary']/$tot_days);
            }
            // net salary
            $net_salary=0;
            $basic=0;
            if($employee['salary']) {
                $gross_salary=$employee['salary'];
                $new_per_day_wage=round($gross_salary/$tot_days);
                $basic=($present_days+$leave_days)*$new_per_day_wage     -$absent_days*$new_per_day_wage;
                // $basic=($present_days+$leave_days)*$per_d_wage-$absent_days*$per_d_wage;
                // $net_salary=
                $net_salary=round($basic+$incentive_data-$advance_return_data);
            }
            
            
            
            
            
            
            
            
            // $data.="<tr>
            // <td>".$employee['name']." (".$employee['bank_account_num'].")</td>
            // <td>".$tot_days."</td>
            // <td>".$present_days."</td>
            // <td>".$leave_days."</td>
            // <td>".$absent_days."</td>
            // <td>".$advance_data."</td>
            // <td>".$advance_return_data."</td>
            // <td>".$incentive_data."</td>
            // <td>".$employee['salary']."</td>
            // <td>".$per_d_wage."</td>
            // <td>".$net_salary."</td>
            // </tr>";
            
            ?>
                            
                    
                    
                    <tr>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $employee['name'].'<br>';  ?>(<?php echo $employee['coa_num']; ?>)</b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $tot_days ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $present_days ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $leave_days ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $absent_days ?></b></strong></div>
                        </td>
                        
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $advance_return_data ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $incentive_data ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $employee['salary'] ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $new_per_day_wage ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $basic ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                            <div align="center"><strong><b><?= $net_salary ?></b></strong></div>
                        </td>
                    </tr>
                    
                    
                    <?php
                        
            
            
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
            
    
    // } else {
    //     echo "No Data Found";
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