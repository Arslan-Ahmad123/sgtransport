<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Journal Entry Voucher</title>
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


    <br>
    <table width="200" border="1" style="margin-top:-25px">
      <?php
            $ciphering = "AES-128-CTR";
if(isset($_GET['v_id']))
$encryption = $_GET['v_id'];
else
$encryption = '';
$decryption_iv = '1234567891011121';
$decryption_key = "my name is shahzaib";
$options = 0;
$decryption=openssl_decrypt ($encryption, $ciphering,
    $decryption_key, $options, $decryption_iv);
      $exec = $db->query("SELECT * FROM journal_entry_voucher WHERE id='" . $decryption . "'")->fetch_assoc();

      ?>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Jounral Entry Voucher';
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

      <?php
      $exec = $db->query("SELECT * FROM journal_entry_voucher WHERE id='" . $decryption . "'")->fetch_assoc();

      ?>
      <br />


    <table width="200" border="1" style="margin-top:-30px">
      <?php
      $exec = $db->query("SELECT * FROM journal_entry_voucher WHERE id='" . $decryption . "'")->fetch_assoc();

      ?>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:16px;">

            <b>Voucher No.: </b><?php echo $exec['voucher_no']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">
          <div class="style12" style="font-size:16px; float:right">

            <b>Vocuher Date: </b><u><?php echo $exec['voucher_date']; ?></u>

          </div>
        </td>
      </tr>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:16px;">

            <b>Prepared By: </b><?php $adder_id = $db->query("SELECT * FROM users WHERE id='".$exec['prepared_by']."'")->fetch_assoc();
                 echo $adder_id['first_name'].' '.$adder_id['last_name']; ?>

          </div>
        </td>

       </tr>

    </table>
    <br>




    <div style=" margin-bottom:10px;">

      <table class="table table-bordered table-striped" style=" margin-top:15px;border-collapse: collapse;">
        <thead>

          <tr>
            <th width="17%" align="center" style="font-size:18px; border: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Sr. #</b></strong></div>
            </th>


            <th width="17%" align="center" style="font-size:18px; border: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Code</b></strong></div>
            </th>
         
            <th width="17%" align="center" style="font-size:18px; border: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="17%" align="center" style="font-size:18px; border: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="17%" align="center" style="font-size:18px; border: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Debit</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; border: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Credit</b></strong></div>
            </th>

          </tr>
        </thead>
        <tbody>

          <?php
          $total = 0;
          $dis_per = 0;
          $dis_rs = 0;
          $query = "SELECT * FROM journal_entry_voucher_data WHERE payment_voucher_id='" . $exec['id'] . "'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          $debit = 0;
          $credit = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              
            
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $counter; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['acc_title_id']; ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$rows['acc_title_id']."'")->fetch_assoc();
                        echo ucfirst(strtolower($name['transactional_acc_name']));
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['description']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    if($rows['voucher_payment_debit']==0){
                                                      echo '-';
                                                    }else{
                                                      echo number_format($rows['voucher_payment_debit']);
                                                      $debit = $debit + $rows['voucher_payment_debit'];
                                                    }
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    if($rows['voucher_payment_credit']==0){
                                                      echo '-';
                                                    }else{
                                                      echo number_format($rows['voucher_payment_credit']);
                                                      $credit = $credit + $rows['voucher_payment_credit'];
                                                    }
                                                  ?></b></strong></div>
                </td>

              </tr>

          <?php
          
              $counter++;
            }
          }

          ?>
           <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php echo "Total" ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($debit);
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                                 
                                                    echo number_format($credit);
                                                  ?></b></strong></div>
                </td>


              </tr>


        </tbody>








      </table>

    </div>
        

    <div style=" margin-bottom:0px; width: 300px; float: right; ">

     
      <div align="right" style="font-size:16px" class="style12"><strong><b><br><br><br><br>Checked By: __________________</b></strong></div>
    </div>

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