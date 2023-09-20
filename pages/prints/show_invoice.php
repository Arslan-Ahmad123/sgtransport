<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Sale Inovice</title>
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
      $exec = $db->query("SELECT * FROM sale_invoices WHERE id='" . $_GET['inv_id'] . "'")->fetch_assoc();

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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'SALE INVOICE';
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
      $exec = $db->query("SELECT * FROM sale_invoices WHERE id='" . $_GET['inv_id'] . "'")->fetch_assoc();

      ?>
      <br />


    <table width="200" border="1" style="margin-top:-30px">
      <?php
      $exec = $db->query("SELECT * FROM sale_invoices WHERE id='" . $_GET['inv_id'] . "'")->fetch_assoc();

      ?>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:16px;">

            <b>Customer Code: </b><?php echo $exec['cust_id']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">
          <div class="style12" style="font-size:16px; float:right">

            <b>Generated Date: </b><u><?php echo $exec['s_date']; ?></u>

          </div>
        </td>
      </tr>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:16px;">

            <b>Customer Name: </b><?php echo ucfirst($exec['cust_name']); ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">
 <div class="style12" style="font-size:16px; float:right">

            <b>Invoice #.: </b><?php echo ucfirst($exec['id']); ?>

          </div>
        </td>
      </tr>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:16px;">

            <b>Address : <?php echo $exec['cust_add']; ?></b>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
              <td bgcolor="" style="border:none">
 <div class="style12" style="font-size:16px; float:right">

            <b>Invoice Ref #.: </b><?php echo ucfirst($exec['s_ref_num']); ?>

          </div>
        </td>
      </tr>
    </table>
    <br>




    <div style=" margin-bottom:10px;">

      <table class="table table-bordered table-striped">
        <thead>

          <tr>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Sr. #</b></strong></div>
            </th>


            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
         
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Quantity</b></strong></div>
            </th>

            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Rate</b></strong></div>
            </th>
         

            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Amount</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $total = 0;
          $dis_per = 0;
          $dis_rs = 0;
          $query = "SELECT * FROM sale_invoices_products WHERE sale_inv_id='" . $exec['id'] . "'";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              $query_pro = $db->query("SELECT * FROM products WHERE id ='" . $rows['pro_id'] . "'")->fetch_assoc();
            
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $counter; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $query_pro['pro_name']; ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['pro_qty']; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['pro_sale_amount']; ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php 
                                                    echo $rows['pro_sale_amount'] * $rows['pro_qty'];
                                                    $dis_tot = $dis_tot + $rows['pro_sale_amount'] * $rows['pro_qty'];
                                                  ?></b></strong></div>
                </td>


              </tr>

          <?php
              $total = $total + ($rows['pro_sale_amount'] * $rows['pro_qty']);
              $counter++;
            }
          }

          ?>


        </tbody>








      </table>

    </div>
     <?php
                  $credit = 0;
                  $debit = 0;
                  $credit1 = 0;
                  $debit1 = 0;
                  $acc_id_1  = $exec['cust_id'];
                  $exe_db_1 = $db->query("SELECT * FROM day_book WHERE code ='$acc_id_1' AND e_date<='".$exec['s_date']."'");
                  if ($exe_db_1->num_rows > 0) {

                    while ($row_1 = $exe_db_1->fetch_assoc()) {
                      if ($row_1['list_hint'] == 'credit') {
                        $credit = $credit + $row_1['amount'];
                      } else {
                        $debit = $debit + $row_1['amount'];
                      }
                    }
                  }
                  
                  $exe_pi_1 = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id_1' AND status=1 AND pur_date<='".$exec['s_date']."'");
                  if ($exe_pi_1->num_rows > 0) {
                    while ($row_pi_1 = $exe_pi_1->fetch_assoc()) {
                      $id_pi_1 = $row_pi_1['id'];
                      $exe_pi_pro_1 = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi_1'");
                      while ($row_pi_pro_1 = $exe_pi_pro_1->fetch_assoc()) {
                      $credit = $credit + $row_pi_pro_1['pro_pur_amount'] * $row_pi_pro_1['pro_qty'];
                      }
                      if($row_pi_1['carrier']*1 > 0)
                      {
                      	$credit = $credit-$row_pi_1['carrier']*1;
                      }
                       if($row_pi_1['discount']*1 > 0)
                      {
                      	$credit = $credit-$row_pi_1['discount']*1;
                      }
                    }
                  }
                  
                  $exe_si_1 = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id_1' AND id!='".$exec['id']."' AND s_date<='".$exec['s_date']."' AND status=1");
                  if ($exe_si_1->num_rows > 0) {
                    while ($row_si_1 = $exe_si_1->fetch_assoc()) {
                      $id_si_1 = $row_si_1['id'];
                      $exe_si_pro_1 = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si_1'");
                      while ($row_si_pro_1 = $exe_si_pro_1->fetch_assoc()) {
                      			$val = $row_si_pro_1['pro_sale_amount'] ;
                      	


                        $debit = $debit +  $val* $row_si_pro_1['pro_qty'];
                      }
                        if($row_si_1['carrier']*1 > 0)
                      {
                      	$debit = $debit+$row_si_1['carrier']*1;
                      }
                       if($row_si_1['discount']*1 > 0)
                      {
                      	$debit = $debit-$row_si_1['discount']*1;
                      }
                    }
                  }
                  
                $exe_ri_1 = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id_1' AND status=1 AND s_date <='" . $exec['s_date'] . "'");
                  if ($exe_ri_1->num_rows > 0) {
                    while ($row_ri_1 = $exe_ri_1->fetch_assoc()) {
                      $id_ri_1 = $row_ri_1['id'];
                      $exe_ri_pro_1 = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri_1'");
                      while ($row_ri_pro_1 = $exe_ri_pro_1->fetch_assoc()) {
                      			$val = $row_ri_pro_1['pro_sale_amount'] ;
                      		


                        $credit = $credit +  $val* $row_ri_pro_1['pro_qty'];
                      }
                        if($row_ri_1['carrier']*1 > 0)
                      {
                          
                      	$credit = $credit+$row_ri_1['carrier']*1;
                      }
                       if($row_si_1['discount']*1 > 0)
                      {
                      	$credit = $credit-$row_ri_1['discount']*1;
                      }
                    }
                  } 
               
                  $hint_var='';
                  ?>
    <div style=" margin-bottom:10px; width: 300px; float: left">

      <div align="left" style="font-size:16px; margin-bottom: 5px;" class="style12"><strong><b style="margin-right:91px;"><br>Prev. Balance: </b><?php     $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b style="font-size:15px;">(Nill)</b>';
                                                                  
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b style="font-size:15px;">(Cr)</b>';
                                                                  $hint_var = 'c';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b style="font-size:15px;">Dr</b>';
                                                                  $hint_var = 'd';
                                                                } ?></strong></div>
      <div align="left" style="font-size:16px; margin-bottom: 5px;" class="style12"><strong><b style="margin-right:100px;">Inv. Balance: </b><?php echo $total1 = $dis_tot + $exec['carrier'] - $exec['discount']; ?></strong></div>

      <div align="left" style="font-size:16px; margin-bottom: 5px; " class="style12"><strong><b style="margin-right:70px;">Current Balance: </b><?php 
      
      if($hint_var == '')
      {
          echo $total1;
      }
      else if($hint_var == 'c')
      {
          echo $total1 - $tot_si;
      }
       else if($hint_var == 'd')
      {
          echo $total1 + ($tot_si * -1);
      }
       ?></strong></div>
       
      
<hr style="border:1px solid black; margin-bottom: 5px"> 
      <div align="left" style="font-size:16px; margin-bottom: 5px; " class="style12"><strong><b style="margin-right:16px;">Account Ledger Balance: </b><?php 
      if($hint_var == '')
      {
          echo $total1.' Rs/-';
      }
      else if($hint_var == 'c')
      {
          echo $total1 - $tot_si.' Rs/-';
      }
       else if($hint_var == 'd')
      {
          echo $total1 + ($tot_si * -1).' Rs/-';
      }
       ?></strong>
       </div>
      <div align="left" style="font-size:16px" class="style12"><strong><b><br><br><br><br>Receiver Signatures: __________________</b></strong></div>







    </div>
    <div style=" margin-bottom:10px; width: 300px; float: right">

      <div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b style="margin-right:160px"><br>Total: </b><?php echo $total; ?></strong></div>
      <div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b style="margin-right:163px">Rent: </b><?php echo $exec['carrier']; ?></strong></div>
      <hr>
      <div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b style="margin-right:135px">Discount: </b><?php echo $exec['discount']; ?></strong></div>
      <hr style="border:1px solid black; margin-bottom: 5px">
      <div align="left" style="font-size:16px" class="style12"><strong><b style="margin-right:133px">Net Total: </b><?php echo $dis_tot + $exec['carrier'] - $exec['discount'].' Rs/-'; ?></strong></div>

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