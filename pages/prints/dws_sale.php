<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Date Wise Sale</title>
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
    <table width="200" border="1">
      <tr>
        
        <td bgcolor="black" style="color:white">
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
    <br />
    <table width="200" border="1">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:25px;">
            <center>
              <b>Date Wise Sale</b>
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
        <table width="200" border="1">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:20px;">
            <center>
              <b>(Cash Sale)</b>
            </center>
          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
            <table class="table table-bordered table-striped">
              <tr>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Date</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Sale Inv. #</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Customer</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Description</b></strong></div>
                </th>
                <!--<th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">-->
                <!--  <div align="center"><strong><b>-</b></strong></div>-->
                <!--</th>-->
              
                <!--<th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">-->
                <!--  <div align="center"><strong><b>-</b></strong></div>-->
                <!--</th>-->
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Amount</b></strong></div>
                </th>
              </tr>

              <?php
      $date_from =  $_POST['date_from'];
      $date_to = $_POST['date_to'];
      

     $query_sale_inv  = $db->query("SELECT id,discount,s_date,s_ref_num,cust_name,cust_id FROM sale_invoices WHERE s_date>='$date_from' AND s_date<='$date_to' AND inv_status=0");
     
     if($query_sale_inv->num_rows > 0)
     {
         $pro_qty_n = 0;
              $amount_tot = 0;
         while($sale_inv = $query_sale_inv->fetch_assoc())
         {
          $query = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='".$sale_inv['id']."'");
          if ($query->num_rows > 0) {
         
            $pro_qty = 0;
            $pro_total = 0;
             
              while ($row = $query->fetch_assoc()) {
                  
              ?>
              
                <!--<tr>-->
                
                <!--  <td width="17%" align="center" style="font-size:16px" valign="middle">-->
                <!--    <div align="center"><strong><b>-->
                        <?php //echo $sale_inv['s_date']; ?>
                    <!--</b></strong></div>-->
                  <!--</td>-->

                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                        <?php //echo $sale_inv['s_ref_num'] . '-SI (Cash)'; ?>
                    <!--</b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                
                                                    //echo $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')'; ?>
                                                    <!--</b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                //$pro_query = $db->query("SELECT pro_code,pro_name FROM products WHERE id ='".$row['pro_id']."'")->fetch_assoc();
                                                //echo $pro_query['pro_name'].' ('.$pro_query['pro_code'].') ';
                                                    ?>
                                                    <!--</b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                    //echo $row['pro_qty'];
                                                    $pro_qty_n = $pro_qty_n + $row['pro_qty'];
                                                    $pro_qty  = $pro_qty  + $row['pro_qty'];
                                                    ?>
                  <!--                                  </b></strong></div>-->
                  <!--</td>-->

                

                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                   
                                                    //   echo  $row['pro_sale_amount'];
                                                    
                                                    ?>
                                                    <!--</b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                    
                                                      ///echo  $row['pro_sale_amount'] * $row['pro_qty'];
                                                      $amount_tot = $amount_tot + $row['pro_sale_amount'] * $row['pro_qty'];
                                                      $pro_total = $pro_total +  $row['pro_sale_amount'] * $row['pro_qty'];
                                                    
                                                    ?>
                <!--                                    </b></strong></div>-->
                <!--  </td>-->

                <!--</tr>-->






              <?php
              }
              if($sale_inv['discount'] != 0)
              {
              ?>
             <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  echo $sale_inv['s_date']; ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_ref_num'] . '-SI (Cash)';  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                   echo $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')';
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                   echo "<p style='font-weight:bold'>(Discount) :</p>"
                                                  ?></b></strong></div>
                </td>

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b><?php
                 

                                  ?></b></strong></div>-->
                <!--</td>-->

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b><?php

                                             ?></b></strong></div>-->
                <!--</td>-->
                <td width="17%" align="center" style="font-size:16px; margin-bottom:40px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . $sale_inv['discount'] . ' Rs/-</p>';
                                                  ?></b></strong></div>
                                                  
                </td>
                

              </tr>
              <?php 
              }
              else{
                  $sale_inv['discount']=0;
              }
              ?>
              
               <tr>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_date']; ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_ref_num'] . '-SI (Cash)'; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                      echo $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')';
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo "<p style=''><i>Inv. Total</i></p>"; 
                                                  ?></b></strong></div>
                </td>

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b><?php
                // echo '<p style="font-weight:bold">' . $pro_qty . '</p>';-->

                                              ?></b></strong></div>-->
                <!--</td>-->

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->
                <td width="17%" align="center" style="font-size:16px; margin-bottom:40px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . ($pro_total*1 - $sale_inv['discount']*1)  . ' Rs/-</p>';
                                                  ?></b></strong></div>
                                                  
                </td>
                

              </tr>
              <?php
              $amount_tot = $amount_tot - $sale_inv['discount']*1;
          }
          }
          ?>

           <div style="margin-bottom:10px">
          <tr>
             
                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                  
                                                  ?></b></strong></div>
                </td>
                <!--<td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->

                <!--<td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->

                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                    echo "<p style='font-weight:bold'>Total Amount  :</p>";
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . $amount_tot . ' Rs/-</p>';
                                                  ?></b></strong></div>
                </td>

              </tr>
              </div>
              <?php 
     }
     $cash_sale = $amount_tot;
            ?>

    










            </table>
            <!--// credit sale portion-->
             <table width="200" border="1">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:20px;">
            <center>
              <b>(Credit Sale)</b>
            </center>
          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
            <table class="table table-bordered table-striped">
              <tr>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Date</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Sale Inv. #</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Customer</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Description</b></strong></div>
                </th>
                <!--<th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">-->
                <!--  <div align="center"><strong><b>Qty</b></strong></div>-->
                <!--</th>-->
              
                <!--<th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">-->
                <!--  <div align="center"><strong><b>Rate</b></strong></div>-->
                <!--</th>-->
                <th width="17%" align="center" style="font-size:18px; border:2px solid black" class="style12" valign="middle">
                  <div align="center"><strong><b>Amount</b></strong></div>
                </th>
              </tr>

              <?php
      $date_from =  $_POST['date_from'];
      $date_to = $_POST['date_to'];
      

     $query_sale_inv  = $db->query("SELECT id,discount,s_date,s_ref_num,cust_name,cust_id,advance_tot FROM sale_invoices WHERE s_date>='$date_from' AND s_date<='$date_to' AND inv_status=1");
     
     if($query_sale_inv->num_rows > 0)
     {
         $pro_qty_n = 0;
              $amount_tot_c = 0;
              $adv_amount_tot = 0;
         while($sale_inv = $query_sale_inv->fetch_assoc())
         {
          $query = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='".$sale_inv['id']."'");
          if ($query->num_rows > 0) {
         
            $pro_qty = 0;
            $pro_total = 0;
             
              while ($row = $query->fetch_assoc()) {
                  
              ?>
              
                <tr>
                
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                        <?php //echo $sale_inv['s_date']; ?>
                  <!--      </b></strong></div>-->
                  <!--</td>-->

                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                     $sale_inv['s_ref_num'] . '-SI (Credit)'; 
                    ?>
                  <!--  </b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                
                                                    $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')'; ?>
                  <!--                                  </b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                $pro_query = $db->query("SELECT pro_code,pro_name FROM products WHERE id ='".$row['pro_id']."'")->fetch_assoc();
                                                 $pro_query['pro_name'].' ('.$pro_query['pro_code'].') ';
                                                    ?>
                  <!--                                  </b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                     $row['pro_qty'];
                                                    $pro_qty_n = $pro_qty_n + $row['pro_qty'];
                                                    $pro_qty  = $pro_qty  + $row['pro_qty'];
                                                    ?>
                  <!--                                  </b></strong></div>-->
                  <!--</td>-->

                

                  <!--<td width="17%" align="center" style="font-size:16px" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                   
                                                       $row['pro_sale_amount'];
                                                    
                                                    ?>
                  <!--                                  </b></strong></div>-->
                  <!--</td>-->
                  <!--<td width="17%" align="center" style="font-size:16px;" valign="middle">-->
                  <!--  <div align="center"><strong><b>-->
                    <?php
                                                    
                                                        $row['pro_sale_amount'] * $row['pro_qty'];
                                                      $amount_tot_c = $amount_tot_c + $row['pro_sale_amount'] * $row['pro_qty'];
                                                      $pro_total = $pro_total +  $row['pro_sale_amount'] * $row['pro_qty'];
                                                    
                                                    ?>
                <!--                                    </b></strong></div>-->
                <!--  </td>-->

                <!--</tr>-->






              <?php
              }
              if($sale_inv['discount'] != 0)
              {
              ?>
              
             <tr>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_date']; ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_ref_num'] . '-SI (Credit)'; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                  echo $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')';
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                   echo "<p style='font-weight:bold'>Inv. Discount :</p>";
                                                  ?></b></strong></div>
                </td>

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->
                <td width="17%" align="center" style="font-size:16px; margin-bottom:40px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . $sale_inv['discount'] . ' Rs/-</p>';
                                                  ?></b></strong></div>
                                                  
                </td>
                

              </tr>
              <?php 
              }
              else{
                  $sale_inv['discount']=0;
              }
              if($sale_inv['advance_tot']!=0){
              ?>
              
                       <tr>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php  echo $sale_inv['s_date']; ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_ref_num'] . '-SI (Credit)'; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                   echo $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')';
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                   echo "<p style='font-weight:bold;'>Inv. Adv. Recieved :</p>";
                                                  ?></b></strong></div>
                </td>

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->
                <td width="17%" align="center" style="font-size:16px; margin-bottom:40px; border:1px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . ( $sale_inv['advance_tot']*1)  . ' Rs/-</p>';
                                                  $adv_amount_tot = $adv_amount_tot + $sale_inv['advance_tot']*1;
                                                  ?></b></strong></div>
                                                  
                </td>
                

              </tr>
              <?php
              }
              ?>
               <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  echo $sale_inv['s_date']; ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $sale_inv['s_ref_num'] . '-SI (Credit)'; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                   echo $sale_inv['cust_name'] . ' (' . $sale_inv['cust_id'] . ')';
                                                   ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo "<p style='font-weight:bold'>Inv. Total</p>";
                                                  ?></b></strong></div>
                </td>

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b>-->
                  <?php
                 //echo '<p style="font-weight:bold">' . $pro_qty . '</p>';

                                                  ?>
                <!--                                  </b></strong></div>-->
                <!--</td>-->

                <!--<td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b>-->
                  <?php

                                                  ?>
                <!--                                  </b></strong></div>-->
                <!--</td>-->
                <td width="17%" align="center" style="font-size:16px; margin-bottom:40px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . ($pro_total*1 - $sale_inv['discount']*1)  . ' Rs/-</p>';
                                                  ?></b></strong></div>
                                                  
                </td>
                

              </tr>
              <?php
              $amount_tot_c = $amount_tot_c - $sale_inv['discount']*1;
          }
          }
          ?>

           <div style="margin-bottom:10px">
          <tr>
             
                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php //echo "<p style='font-weight:bold'>Total Qty  :</p>";  ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php //echo $pro_qty_n; ?></b></strong></div>
                </td>
                <!--<td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->
                <!--<td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">-->
                <!--  <div align="center"><strong><b></b></strong></div>-->
                <!--</td>-->

                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                   

                                                  ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                    echo "<p style='font-weight:bold'>Total Amount  :</p>";
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; margin-bottom:10px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . $amount_tot_c . ' Rs/-</p>';
                                                  ?></b></strong></div>
                </td>

              </tr>
              
              </div>
              <?php 
              
     }
     $credit_sale = $amount_tot_c;

            ?>

    










            </table>

    </div>
        <div style=" margin-bottom:10px; width: 450px; float: right">
<div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b>(Cash Recievable = Credit Sale - Adv. Recieved)<br>(Cash Recieved = Cash Sale + Adv. Recieved) </b></strong></div>
      <div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b style="margin-right:172px"><br>Cash Sale: </b><?php echo $cash_sale .' Rs/-'; ?></strong></div>
      <div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b style="margin-right:163px">Credit Sale: </b><?php echo $credit_sale.' Rs/-'; ?></strong></div>
      <hr>
      <div align="left" style="font-size:16px; margin-bottom: 5px" class="style12"><strong><b style="margin-right:143px">Adv. Recieved: </b><?php echo $adv_amount_tot.' Rs/-'; ?></strong></div>
      <hr style="border:1px solid black; margin-bottom: 5px">
      <div align="left" style="font-size:15px" class="style12"><strong><b style="margin-right:147px">Cash Recieved: </b><?php echo ($cash_sale*1+$adv_amount_tot*1).' Rs/-'; ?></strong></div>
      <div align="left" style="font-size:15px" class="style12"><strong><b style="margin-right:135px">Cash Recievable: </b><?php echo ($credit_sale*1-$adv_amount_tot*1).' Rs/-'; ?></strong></div>
       <div align="right" style="font-size:16px" class="style12"><strong><b><br><br><br><br>Checked By: __________________</b></strong></div>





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