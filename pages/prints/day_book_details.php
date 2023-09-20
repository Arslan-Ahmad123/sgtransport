<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>DayBook Details</title>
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
      $date_from = $_POST['from'];
      $date_to = $_POST['to'];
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'DayBook Report';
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
          <div class="style12" style="font-size:16px;">

            <b>From Date: </b><?php echo $date_from; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">
          <div class="style12" style="font-size:16px; float:right">

            <b>To Date: </b><u><?php echo $date_to; ?></u>

          </div>
        </td>
      </tr>
    </table>
    <!-- Cash Received Table -->
     <table width="200">
      
      <tr>
        
        <th bgcolor="white" class="style12" style="color:white;font-size:18px; background: black; border:none">
         <div align="center"><strong><b style="font-weight: bold">Cash Received</b></strong></div>
        </th>
        <td bgcolor="white" style="color:black; border:none">
      
        </td>
        <td bgcolor="white" style="color:black; border:none">
          
        </td>
       
      </tr>
    </table>
    <div style=" margin-bottom:10px; margin-top: 10px">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Debit</b></strong></div>
            </th>
                        <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Credit</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $cash_rec = 0;
         
          $query = "SELECT * FROM cash_received_voucher WHERE voucher_date>='$date_from' AND voucher_date<='$date_to'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              
            $data = $db->query("SELECT acc_title_id,description,voucher_payment FROM cash_received_voucher_data WHERE payment_voucher_id='".$rows['id']."'");
                   if($data->num_rows>0){
                        while($exe1 = $data->fetch_assoc()){
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b>
                    <?php  
                    

                  $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$exe1['acc_title_id']."'")->fetch_assoc();
                        echo ucfirst(strtolower($name['transactional_acc_name']));
                      
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $exe1['description']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo number_format($exe1['voucher_payment']);
                                                    $cash_rec = $cash_rec + $exe1['voucher_payment'];
                                                  ?></b></strong></div>
                </td>
                               <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo '-';
                                                  ?></b></strong></div>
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
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; font-weight: bold; border:2px solid black" valign="middle">
                                    <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>

                </td>
               
                
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($cash_rec);
                                                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo '-';
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>
      </table>

      <!--<span>Cash Payement Table</span> -->
     <table width="200" style="margin-top: 10px">
      
      <tr>
        
        <th bgcolor="white" class="style12" style="color:white;font-size:18px; background: black; border:none">
         <div align="center"><strong><b style="font-weight: bold">Cash Payment</b></strong></div>
        </th>
        <td bgcolor="white" style="color:black; border:none">
      
        </td>
        <td bgcolor="white" style="color:black; border:none">
          
        </td>
       
      </tr>
    </table>
    <div style=" margin-bottom:10px; margin-top: 10px">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Debit</b></strong></div>
            </th>
                        <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Credit</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $cash_paid = 0;
         
          $query = "SELECT * FROM cash_payment_voucher WHERE voucher_date>='$date_from' AND voucher_date<='$date_to'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              
            $data = $db->query("SELECT acc_title_id,description,voucher_payment FROM cash_payment_voucher_data WHERE payment_voucher_id='".$rows['id']."'");
                   if($data->num_rows>0){
                        while($exe1 = $data->fetch_assoc()){
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b>
                    <?php  
                    

                  $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$exe1['acc_title_id']."'")->fetch_assoc();
                        echo ucfirst(strtolower($name['transactional_acc_name']));
                      
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $exe1['description']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo '-';
                                                  ?></b></strong></div>
                </td>
                               <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo number_format($exe1['voucher_payment']);
                                                    $cash_paid = $cash_paid + $exe1['voucher_payment'];
                                                  ?></b></strong></div>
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
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; font-weight: bold; border:2px solid black" valign="middle">
                                    <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>

                </td>
               
                
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo '-';
                                                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($cash_paid);
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>
      </table>
      <!-- Journal Voucher -->
           <table width="200" style="margin-top: 10px">
      
      <tr>
        
        <th bgcolor="white" class="style12" style="color:white;font-size:18px; background: black; border:none">
         <div align="center"><strong><b style="font-weight: bold">Journal Voucher</b></strong></div>
        </th>
        <td bgcolor="white" style="color:black; border:none">
      
        </td>
        <td bgcolor="white" style="color:black; border:none">
          
        </td>
       
      </tr>
    </table>
    <div style=" margin-bottom:10px; margin-top: 10px">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Debit</b></strong></div>
            </th>
                        <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Credit</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $credit_payment = 0;
          $debit_payment = 0;
         
          $query = "SELECT * FROM journal_entry_voucher WHERE voucher_date>='$date_from' AND voucher_date<='$date_to'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              
            $data = $db->query("SELECT acc_title_id,description,voucher_payment_debit, voucher_payment_credit FROM journal_entry_voucher_data WHERE payment_voucher_id='".$rows['id']."'");
                   if($data->num_rows>0){
                        while($exe1 = $data->fetch_assoc()){
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b>
                    <?php  
                    

                  $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$exe1['acc_title_id']."'")->fetch_assoc();
                        echo ucfirst(strtolower($name['transactional_acc_name']));
                      
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $exe1['description']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo number_format($exe1['voucher_payment_debit']);
                                                    $debit_payment = $debit_payment + $exe1['voucher_payment_debit'];
                                                  ?></b></strong></div>
                </td>
                               <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo number_format($exe1['voucher_payment_credit']);
                                                    $credit_payment = $credit_payment + $exe1['voucher_payment_credit'];
                                                  ?></b></strong></div>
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
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; font-weight: bold; border:2px solid black" valign="middle">
                                    <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>

                </td>
               
                
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($debit_payment);
                                                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($credit_payment);
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>
      </table>
      <!--- Bank Payment -->
          <table width="200" style="margin-top: 10px">
      
      <tr>
        
        <th bgcolor="white" class="style12" style="color:white;font-size:18px; background: black; border:none">
         <div align="center"><strong><b style="font-weight: bold">Bank Payment</b></strong></div>
        </th>
        <td bgcolor="white" style="color:black; border:none">
      
        </td>
        <td bgcolor="white" style="color:black; border:none">
          
        </td>
       
      </tr>
    </table>
    <div style=" margin-bottom:10px; margin-top: 10px">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Debit</b></strong></div>
            </th>
                        <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Credit</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $cash_paid_bank = 0;
         
          $query = "SELECT * FROM bank_payment_voucher WHERE voucher_date>='$date_from' AND voucher_date<='$date_to'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              
            $data = $db->query("SELECT acc_title_id,description,voucher_payment FROM bank_payment_voucher_data WHERE payment_voucher_id='".$rows['id']."'");
                   if($data->num_rows>0){
                        while($exe1 = $data->fetch_assoc()){
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b>
                    <?php  
                    

                  $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$rows['bank_account_num']."'")->fetch_assoc();
                        echo ucfirst(strtolower($name['transactional_acc_name']));
                      
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $exe1['description']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo '-';
                                                  ?></b></strong></div>
                </td>
                               <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo number_format($exe1['voucher_payment']);
                                                    $cash_paid_bank = $cash_paid_bank + $exe1['voucher_payment'];
                                                  ?></b></strong></div>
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
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; font-weight: bold; border:2px solid black" valign="middle">
                                    <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>

                </td>
               
                
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo '-';
                                                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($cash_paid_bank);
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>
      </table>
            <!--- Bank Received -->
          <table width="200" style="margin-top: 10px">
      
      <tr>
        
        <th bgcolor="white" class="style12" style="color:white;font-size:18px; background: black; border:none">
         <div align="center"><strong><b style="font-weight: bold">Bank Received</b></strong></div>
        </th>
        <td bgcolor="white" style="color:black; border:none">
      
        </td>
        <td bgcolor="white" style="color:black; border:none">
          
        </td>
       
      </tr>
    </table>
    <div style=" margin-bottom:10px; margin-top: 10px">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Debit</b></strong></div>
            </th>
                        <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Credit</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $cash_rec_bank = 0;
         
          $query = "SELECT * FROM bank_received_voucher WHERE voucher_date>='$date_from' AND voucher_date<='$date_to'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              
            $data = $db->query("SELECT acc_title_id,description,voucher_payment FROM bank_received_voucher_data WHERE payment_voucher_id='".$rows['id']."'");
                   if($data->num_rows>0){
                        while($exe1 = $data->fetch_assoc()){
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b>
                    <?php  
                    

                  $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$rows['bank_account_num']."'")->fetch_assoc();
                        echo ucfirst(strtolower($name['transactional_acc_name']));
                      
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $exe1['description']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo number_format($exe1['voucher_payment']);
                                                    $cash_rec_bank = $cash_rec_bank + $exe1['voucher_payment'];
                                                  ?></b></strong></div>
                </td>
                               <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo '-';
                                                  ?></b></strong></div>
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
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; font-weight: bold; border:2px solid black" valign="middle">
                                    <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>

                </td>
               
                
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                   echo number_format($cash_rec_bank);
                                                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 echo '-';
                                                    
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>
      </table>
    </div>

        
<?php
}
?>

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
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