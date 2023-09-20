<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Accounts Receivable Details</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Accounts Receivable Report';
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

            <b>As On: </b><?php echo $date_from; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Code</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th> 
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Amount</b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>

          <?php
          $acc_payable = $db->query("SELECT transactional_acc_code, transactional_acc_name FROM transactional_account WHERE parent_acc_id='2' or parent_acc_id='3'");
          if($acc_payable->num_rows >0){
            while($payable_row = $acc_payable->fetch_assoc()){
                $_POST['bank_account_num'] = $payable_row['transactional_acc_code'];
          $debit_amt = 0;
          $credit_amt = 0;
          // Cash Payment Main Query 
    
      $cash_payment_m_o = $db->query("SELECT * FROM cash_payment_voucher WHERE voucher_date <='$date_from' AND cash_account_num = '".$_POST['bank_account_num']."'");
      if($cash_payment_m_o->num_rows > 0){
        while($cash_p_row_m_o = $cash_payment_m_o->fetch_assoc()){
          $count_tot_m = 0;
    $cash_payment_desc_m = '';
        
         foreach($db->query("SELECT SUM(voucher_payment) FROM cash_payment_voucher_data WHERE payment_voucher_id='".$cash_p_row_m_o['id']."'")as $row)  {
   $count_tot_m = $count_tot_m +$row['SUM(voucher_payment)'];
}
                    $credit_amt = $credit_amt + $count_tot_m;
        }
      }
       // Cash Payment Query
      $cash_payment_o = $db->query("SELECT * FROM cash_payment_voucher_data WHERE added_date <='$date_from' AND acc_title_id = '".$_POST['bank_account_num']."'");
      if($cash_payment_o->num_rows > 0){
        while($cash_p_row = $cash_payment_o->fetch_assoc()){
                    $debit_amt = $debit_amt + $cash_p_row['voucher_payment']; 
              
        }
      }
            // Cash Received Main Query 
   
      $cash_payment_m_r_o = $db->query("SELECT * FROM cash_received_voucher WHERE voucher_date <='$date_from' AND cash_account_num = '".$_POST['bank_account_num']."'");
      if($cash_payment_m_r_o->num_rows > 0){
        while($cash_p_row_m_r = $cash_payment_m_r_o->fetch_assoc()){
         $count_tot_m_r = 0;
    $cash_payment_desc_m_r = '';
         foreach($db->query("SELECT SUM(voucher_payment) FROM cash_received_voucher_data WHERE payment_voucher_id='".$cash_p_row_m_r['id']."'")as $row)  {
   $count_tot_m_r = $count_tot_m_r +$row['SUM(voucher_payment)'];
}
                    $debit_amt = $debit_amt + $count_tot_m_r;
 
        
        }
      }

 // Cash Received Query 
      $cash_rec_o = $db->query("SELECT * FROM cash_received_voucher_data WHERE added_date <='$date_from' AND acc_title_id = '".$_POST['bank_account_num']."'");
      if($cash_rec_o->num_rows > 0){
        while($cash_r_row = $cash_rec_o->fetch_assoc()){

                    $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];        
        }
      }

      // Bank Received Main Query 
   
      $bank_payment_m_r_o = $db->query("SELECT * FROM bank_received_voucher WHERE voucher_date <='$date_from' AND bank_account_num = '".$_POST['bank_account_num']."'");
      if($bank_payment_m_r_o->num_rows > 0){
        while($bank_p_row_m_r = $bank_payment_m_r_o->fetch_assoc()){
         $count_tot_m_r = 0;
    $bank_payment_desc_m_r = '';
         foreach($db->query("SELECT SUM(voucher_payment) FROM bank_received_voucher_data WHERE payment_voucher_id='".$bank_p_row_m_r['id']."'")as $row)  {
   $count_tot_m_r = $count_tot_m_r +$row['SUM(voucher_payment)'];
}
                    $debit_amt = $debit_amt + $count_tot_m_r;
        }
      }
 // Bank Received Query 
      $bank_rec_o = $db->query("SELECT * FROM bank_received_voucher_data WHERE added_date <='$date_from' AND acc_title_id = '".$_POST['bank_account_num']."'");
      if($bank_rec_o->num_rows > 0){
        while($bank_r_row = $bank_rec_o->fetch_assoc()){

                    $credit_amt = $credit_amt + $bank_r_row['voucher_payment'];      
        }
      }
      // Bank Payment Main Query 
    
      $bank_payment_m_o = $db->query("SELECT * FROM bank_payment_voucher WHERE voucher_date <='$date_from' AND bank_account_num = '".$_POST['bank_account_num']."'");
      if($bank_payment_m_o->num_rows > 0){
        while($bank_p_row_m = $bank_payment_m_o->fetch_assoc()){
          $count_tot_m = 0;
    $bank_payment_desc_m = '';
        
         foreach($db->query("SELECT SUM(voucher_payment) FROM bank_payment_voucher_data WHERE payment_voucher_id='".$bank_p_row_m['id']."'")as $row)  {
   $count_tot_m = $count_tot_m +$row['SUM(voucher_payment)'];
}

                    $credit_amt = $credit_amt + $count_tot_m; 
        }
      }
        // Bank Payment Query 
      $bank_payment_o = $db->query("SELECT * FROM bank_payment_voucher_data WHERE added_date <='$date_from' AND acc_title_id = '".$_POST['bank_account_num']."'");
      if($bank_payment_o->num_rows > 0){
        while($bank_p_row = $bank_payment_o->fetch_assoc()){

                    $debit_amt = $debit_amt + $bank_p_row['voucher_payment']; 
        }
      }
      // Journal Voucher Query 
      $journal_rec_o = $db->query("SELECT * FROM journal_entry_voucher_data WHERE added_date <='$date_from' AND acc_title_id = '".$_POST['bank_account_num']."'");
      if($journal_rec_o->num_rows > 0){
        while($journal_r_row = $journal_rec_o->fetch_assoc()){

                    if($journal_r_row['voucher_payment_debit']!=0){
                 
                    $debit_amt = $debit_amt + $journal_r_row['voucher_payment_debit'];
                      }
                  if($journal_r_row['voucher_payment_credit']){
               
                    $credit_amt = $credit_amt + $journal_r_row['voucher_payment_credit'];
                  }

        }
      }
          $opening_bal_acc = $db->query("SELECT * FROM opening_balances_voucher_data WHERE acc_title_id = '".$_POST['bank_account_num']."'")->fetch_assoc();
           if($opening_bal_acc['voucher_payment_debit']!=0)
                    {
                        // echo number_format($opening_bal_acc['voucher_payment_debit']);
                          $debit_amt = $debit_amt + $opening_bal_acc['voucher_payment_debit']; 
                    } 
                          if($opening_bal_acc['voucher_payment_credit']!=0)
                    {
                         // echo number_format($opening_bal_acc['voucher_payment_credit']);
                          $credit_amt = $credit_amt + $opening_bal_acc['voucher_payment_credit']; 
                    } 
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $payable_row['transactional_acc_code'];  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $payable_row['transactional_acc_name'];  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php if(($credit_amt-$debit_amt)<0){
                    echo number_format(abs($credit_amt-$debit_amt));
                  } else{
                    echo "";
                  } ?></b></strong></div>
                </td>
              </tr>

          <?php
         }
       }
          ?>
           <tr>
              
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    //echo number_format($total);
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