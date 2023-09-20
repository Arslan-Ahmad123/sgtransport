<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Top Product Sale</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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

      $date_from = $_POST['date_from'];
      $date_to = $_POST['date_to'];



      ?>
      <tr>
       
        <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'].' Sale Person Report';
                  $id = 1;
                  ?></b>
            </center>
          </div>
        </td>
   
      </tr>
    </table>

    <br />
    <table width="200" border="1" style="margin-top:-20px">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $q = $db->query("SELECT * FROM users WHERE id='".$_POST['user_id']."'")->fetch_assoc(); ?> 
              <?php echo ucfirst($q['first_name']).' '.ucfirst($q['last_name']).' '; ?>Sale Report</b>
            </center>
          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
    
    <br>

    <table width="200" border="1">
      <tr>
        <hr style="border:1px solid black">
        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:20px;">
            <b>Date From: </b><?php echo $_POST['date_from']; ?>
          </div>
        </td>
        <td bgcolor="" style="border:none">
        </td>
        <td bgcolor="" style="border:none">
          <div class="style12" align="right" style="font-size:20px;">
            <b>Date To: </b><?php echo $_POST['date_to']; ?>
          </div>
        </td>
      </tr>
    </table>
    <br>
    <div style=" margin-bottom:10px;">
      <table class="table table-bordered table-striped">
        <tr>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Sr #.</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Cust. Name</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. #</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. Rent</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. Discount</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. Total</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Net Amount</b></strong></div>
          </th>
          
        </tr>
        <?php
        $d_f = $_POST['date_from'];
        $d_to = $_POST['date_to'];
        $query1 = $db->query("SELECT * FROM sale_invoices WHERE s_date >= '$d_f' AND s_date <= '$d_to' AND adder_id='".$_POST['user_id']."'");
        $net_amt_total = 0;
        $net_rent_total = 0;
        $net_disc_total = 0;
        $net_total = 0;
        $count = 1;
        while ($row = $query1->fetch_assoc()) {
        ?>
          <tr>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
            </td>

            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                             echo $row['cust_name'].' ('.$row['cust_id'].')'; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row['s_ref_num'].'-SI'; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row['carrier'];
                                              $net_rent_total = $net_rent_total + $row['carrier'];
                                              ?></b></strong></div>
            </td>

      
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row['discount'];
                                              $net_disc_total = $net_disc_total + $row['discount'];
                                              ?></b></strong></div>
            </td>
             <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row['total'];
                                              $net_total = $net_total + $row['total'];
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px;" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row['net_amt'];
                                              $net_amt_total = $net_amt_total + $row['net_amt'];
                                              ?></b></strong></div>
            </td>

          </tr>
        <?php
          $count++;
        }

        ?>
        <tr>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" ><strong><b><?php  ?></b></strong></div>
            </td>

            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center"><strong><b><?php
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo 'Total: '; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo $net_rent_total.' Rs/-';
                                              ?></b></strong></div>
            </td>

      
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo $net_disc_total.' Rs/-';
                                              ?></b></strong></div>
            </td>
             <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo $net_total.' Rs/-';
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px;border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                           
                                             echo $net_amt_total.' Rs/-';
                                              ?></b></strong></div>
            </td>

          </tr>














      </table>
      <br>
          <br />
    <table width="200" border="1" style="margin-top:-20px">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:25px;">
            <center>
              <b>Return Invoice(s)</b>
            </center>
          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
    
    <br>
      <table class="table table-bordered table-striped">
        <tr>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Sr #.</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Cust. Name</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. #</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. Rent</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. Discount</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Inv. Total</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Net Amount</b></strong></div>
          </th>
          
        </tr>
        <?php
        
        $query2 = $db->query("SELECT * FROM return_invoices WHERE s_date >= '$d_f' AND s_date <= '$d_to' AND adder_id='".$_POST['user_id']."'");
        $net_amt_total_r = 0;
        $net_rent_total_r = 0;
        $net_disc_total_r = 0;
        $net_total_r = 0;
        $count_r = 1;
        while ($row_r = $query2->fetch_assoc()) {
        ?>
          <tr>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php echo $count_r; ?></b></strong></div>
            </td>

            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                             echo $row_r['cust_name'].' ('.$row_r['cust_id'].')'; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row_r['s_ref_num'].'-RI'; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row_r['carrier'];
                                              //$net_rent_total = $net_rent_total + $row['carrier'];
                                              ?></b></strong></div>
            </td>

      
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row_r['discount'];
                                              //$net_disc_total = $net_disc_total + $row['discount'];
                                              ?></b></strong></div>
            </td>
             <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row_r['total'];
                                              $net_total_r = $net_total_r + $row_r['total'];
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px;" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $row_r['net_amt'];
                                              $net_amt_total_r = $net_amt_total_r + $row_r['net_amt'];
                                              ?></b></strong></div>
            </td>

          </tr>
        <?php
          $count_r++;
        }

        ?>
        <tr>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" ><strong><b><?php  ?></b></strong></div>
            </td>

            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center"><strong><b><?php
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo 'Total: '; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo $net_rent_total_r.' Rs/-';
                                              ?></b></strong></div>
            </td>

      
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo $net_disc_total_r.' Rs/-';
                                              ?></b></strong></div>
            </td>
             <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo $net_total_r.' Rs/-';
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px;border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                           
                                             echo $net_amt_total_r.' Rs/-';
                                              ?></b></strong></div>
            </td>

          </tr>










      </table>
                <br /><br />
    <table width="200" border="1" style="margin-top:-20px">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:20px;">
            <center>
              <b>Total Sale Excluding Return</b>
            </center>
          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
    
    <br>


<tr>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" ><strong><b><?php  ?></b></strong></div>
            </td>

            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center"><strong><b><?php
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                              echo 'Total Sale : '.$net_amt_total.' Rs/-'; ?></b></strong></div>
            </td>
           

      
           
            
            <td width="17%" align="center" style="font-size:16px;border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                           
                                             echo 'Total Return : '.$net_amt_total_r.' Rs/-';
                                              ?></b></strong></div>
            </td>
              <td width="17%" align="center" style="font-size:16px;border:2px solid black" valign="middle">
              <div align="center" style="font-weight:bold"><strong><b><?php
                                           
                                             echo 'Net Total : '.($net_amt_total*1 - $net_amt_total_r).' Rs/-';
                                              ?></b></strong></div>
            </td>

          </tr>




    </div>
    <div style=" margin-bottom:10px; width: 300px; float: left">









    </div>
    <div style=" margin-bottom:10px; width: 300px; float: right">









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