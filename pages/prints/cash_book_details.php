<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Cash Book Details</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />

  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

  <link href="assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />

  <link href="assets/demo/demo.css" rel="stylesheet" />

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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Cash Book Report';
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
    
<table width="200">
      
      <tr>
        <td bgcolor="white" style="color:black; border:none">


   <div style=" margin-bottom:10px;  display: inline-block;">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>V. Date</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>V. No</b></strong></div>
            </th>
         
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="15%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Amount</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $total = 0;
         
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
                  <div align="center"><strong><b><?php echo $rows['voucher_date']; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['voucher_no']; ?></b></strong></div>
                </td>
               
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
                                                    $total = $total + $exe1['voucher_payment'];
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
                                                 
                                                    echo number_format($total);
                                                  ?></b></strong></div>
                </td>


              </tr>


        </tbody>








      </table>

    </div>
  </td>
  <td bgcolor="white" style="color:black; border:none">
    <div style=" margin-bottom:10px; display: inline-block;">

      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>V. Date</b></strong></div>
            </th>


            <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>V. No</b></strong></div>
            </th>
         
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Acc. Title</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         

            <th width="15%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Amount</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $total = 0;
         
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
                  <div align="center"><strong><b><?php echo $rows['voucher_date']; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['voucher_no']; ?></b></strong></div>
                </td>
               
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
                                                    $total = $total + $exe1['voucher_payment'];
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
                                                 
                                                    echo number_format($total);
                                                  ?>
                                                  </b></strong></div>
                </td>
              </tr>
        </tbody>
      </table>
    </div>
  </td>
</tr>
</table>
 <table width="200">
      
      <tr>
        
               <td bgcolor="white" style="color:black; border:none">
          <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:2px solid black">
          <div><strong><b style="font-size:16px; font-weight: bold">Opening Balance (B/F)</b></strong></div>
        </td>
                <td bgcolor="white" style="color:black; border:2px solid black">
                  <?php 
                  $balance_pay_bf_tot = 0;
                  $balance_rec_bf_tot = 0;
                      $balance_pay_bf = "SELECT voucher_payment FROM cash_payment_voucher_data  WHERE added_date<'$date_from'";
                            $result_pay_bf = mysqli_query($db, $balance_pay_bf) or die(mysqli_error($db));
                            while ($row = mysqli_fetch_array($result_pay_bf)) {
                              $balance_pay_bf_tot = $balance_pay_bf_tot + $row['voucher_payment'];
                            }
                              $balance_rec_bf = "SELECT voucher_payment FROM cash_received_voucher_data  WHERE added_date<'$date_from'";
                            $result_rec_bf = mysqli_query($db, $balance_rec_bf) or die(mysqli_error($db));
                            while ($row_rec = mysqli_fetch_array($result_rec_bf)) {
                               $balance_rec_bf_tot = $balance_rec_bf_tot + $row_rec['voucher_payment'];
                            }
                            

                  ?>
                  <div align="center"><strong><b style="font-size:16px;"><?php echo number_format($balance_rec_bf_tot - $balance_pay_bf_tot); ?></b></strong></div>
        </td>
      </tr>
            <tr>
        
        <td bgcolor="white" style="color:black; border:2px solid black">
          <div><strong><b style="font-size:16px; font-weight: bold">Total Cash Received</b></strong></div>
        </td>
                <td bgcolor="white" style="color:black; border:2px solid black">
                  <?php 
                  $tot_balance_rec=0;
                    $balance_rec= "SELECT voucher_payment FROM cash_received_voucher_data  WHERE added_date>='$date_from' AND added_date<='$date_to'";
                            $result_rec_bf = mysqli_query($db, $balance_rec) or die(mysqli_error($db));
                            while ($row_rec = mysqli_fetch_array($result_rec_bf)) {
                               $tot_balance_rec = $tot_balance_rec + $row_rec['voucher_payment'];
                            }

                  ?>
                  <div align="center"><strong><b style="font-size:16px; "><?php echo number_format($tot_balance_rec); ?></b></strong></div>
        </td>
      </tr>
            <tr>
        
        <td bgcolor="white" style="color:black; border:2px solid black">
          <div><strong><b style="font-size:16px; font-weight: bold">Total Cash Paid</b></strong></div>
        </td>
                <td bgcolor="white" style="color:black; border:2px solid black">
                   <?php 
                  $tot_balance_pay=0;
                    $balance_pay= "SELECT voucher_payment FROM cash_payment_voucher_data  WHERE added_date>='$date_from' AND added_date<='$date_to'";
                            $result_rec_bf = mysqli_query($db, $balance_pay) or die(mysqli_error($db));
                            while ($row_pay = mysqli_fetch_array($result_rec_bf)) {
                               $tot_balance_pay = $tot_balance_pay + $row_pay['voucher_payment'];
                            }

                  ?>
                  <div align="center"><strong><b style="font-size:16px;"><?php echo number_format($tot_balance_pay); ?></b></strong></div>
        </td>
      </tr>
            <tr>
        
        <td bgcolor="white" style="color:black; border:2px solid black">
          <div><strong><b style="font-size:16px; font-weight: bold">Cash in Hand (C/F)</b></strong></div>
        </td>
                <td bgcolor="white" style="color:black; border:2px solid black">
               
               <div align="center"><strong><b style="font-size:16px;">  <?php
                 $tot_cash_in_hand = $balance_rec_bf_tot - $balance_pay_bf_tot*1 + $tot_balance_rec*1 - $tot_balance_pay*1;  
                 echo number_format($tot_cash_in_hand); ?>
               </b>
             </strong>
           </div>
        </td>
      </tr>

    </table>
        </td>
                <td bgcolor="white" style="color:black; border:none">
          <table width="200">
      
     
      
            <tr>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <td bgcolor="white" style="color:black; border:none">
          <div><strong><b style="font-size:16px; font-weight: bold">Checked By:  __________________</b></strong></div>
        </td>
                <td bgcolor="white" style="color:black; border:none">
                  <div><strong><b style="font-size:16px; font-weight: bold">Prepared By:  __________________</b></strong></div>
        </td>
      </tr>
          

    </table>
        </td>
      </tr>
    </table>
        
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