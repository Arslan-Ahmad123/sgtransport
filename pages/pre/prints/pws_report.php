<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Product Wise Sale</title>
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
      $pro_id_from =  $_POST['pro_id_from'];
   
      $exec = $db->query("SELECT * FROM products WHERE pro_code='$pro_id_from'");
      if ($exec->num_rows > 0) {
        while ($row = $exec->fetch_assoc()) {
          $id[] = $row['id'];
        }
      }
      ?>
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
    <table width="200" border="1" style="margin-top:-15px">

      <tr>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="white" style="color:black; border:none">
          <div class="style12" style="font-size:22px;">
            <center>
              <b>Product Wise Sale</b>
            </center>
          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
       <div align="center" style="font-size:14px; margin-top:12px" class="style12">Print Date : <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?></div>
    <br>
    <table width="200" border="1">
      <tr>
        <hr style="border:1px solid black">
      
          <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">
            <b>Date From: </b><?php echo $_POST['date_from']; ?>
          </div>
        </td>
        
        <td bgcolor="" style="border:none">
          <div class="style12" align="right" style="font-size:18px;">
            <b>Date To: </b><?php echo $_POST['date_to']; ?>
          </div>
        </td>
   
      </tr>
    </table>
    <table width="200" border="1">
      <tr>
        <hr style="border:1px solid black">
      
      </tr>
    </table>
    <br>
    <div style=" margin-bottom:10px;">
      <?php
      if (sizeof($id) > 0) {
        $i = 0;

        while ($i < sizeof($id)) {
           $val = $id[$i];
      ?>

          <?php
          $date_from = $_POST['date_from'];
          $date_to = $_POST['date_to']; 
          $query = $db->query("SELECT * FROM sale_invoices WHERE s_date>='$date_from' AND s_date<='$date_to'");
          if ($query->num_rows > 0) {
          ?>
            <?php if ($i == 0) { ?>
              <table width="200" border="1">
                <tr>

                  <td bgcolor="white" style="color:black; border:1px solid white">
                    <div class="style12" style="font-size:16px;">
                      <b>Product Code: </b><?php
                                            $query_code = $db->query("SELECT * FROM products WHERE id='$val'")->fetch_assoc();
                                            echo $query_code['pro_code']; ?>
                    </div>
                  </td>
                  <td bgcolor="" style="border:none">
                  </td>
                  <td bgcolor="" style="border:none">
                    <div class="style12" align="right" style="font-size:16px;">
                      <b>Product Name: </b><?php
                                            $query_code = $db->query("SELECT * FROM products WHERE id='$val'")->fetch_assoc();
                                            echo $query_code['pro_name']; ?>
                    </div>
                  </td>

                </tr>
              </table>
            <?php  } else {
            ?>
              <table width="200" border="1">
                <tr>

                  <td bgcolor="white" style="color:black; border:1px solid white">
                    <div class="style12" style="font-size:16px;margin-top:20px">
                      <b>Product Code: </b><?php
                                            $query_code = $db->query("SELECT * FROM products WHERE id='$val'")->fetch_assoc();
                                            echo $query_code['pro_code']; ?>
                    </div>
                  </td>
                  <td bgcolor="" style="border:none">
                  </td>
                  <td bgcolor="" style="border:none">
                    <div class="style12" align="right" style="font-size:16px;margin-top:20px">
                      <b>Product Name: </b><?php
                                            $query_code = $db->query("SELECT * FROM products WHERE id='$val'")->fetch_assoc();
                                            echo $query_code['pro_name']; ?>
                    </div>
                  </td>

                </tr>
              </table>
            <?php

            } ?>

            <table class="table table-bordered table-striped">
              <tr>
                <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
                  <div align="center"><strong><b>Date</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
                  <div align="center"><strong><b>Sale Inv. #</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
                  <div align="center"><strong><b>Customer</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
                  <div align="center"><strong><b>Qty</b></strong></div>
                </th>
               
                <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
                  <div align="center"><strong><b>Rate</b></strong></div>
                </th>
                <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
                  <div align="center"><strong><b>Amount</b></strong></div>
                </th>
              </tr>
              <?php

              $pro_qty_n = 0;
              $amount_tot = 0;
              while ($row = $query->fetch_assoc()) {
                     $query_pro = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id = '".$row['id']."' AND pro_id='$val'");
                     while($row_2 = $query_pro->fetch_assoc()){
              ?>
                <tr>
                  <td width="17%" align="center" style="font-size:16px" valign="middle">
                    <div align="center"><strong><b><?php echo $row['s_date']; ?></b></strong></div>
                  </td>

                  <td width="17%" align="center" style="font-size:16px" valign="middle">
                    <div align="center"><strong><b><?php echo $row['s_ref_num'] . '-SI'; ?></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px" valign="middle">
                    <div align="center"><strong><b><?php
                                                   
                                                    echo $row['cust_name'] . ' (' . $row['cust_id'] . ')'; ?></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px" valign="middle">
                    <div align="center"><strong><b><?php
                                                    echo $row_2['pro_qty'];
                                                    $pro_qty_n = $pro_qty_n + $row_2['pro_qty'];
                                                    ?></b></strong></div>
                  </td>



                  <td width="17%" align="center" style="font-size:16px" valign="middle">
                    <div align="center"><strong><b><?php
                                               
                                                      echo  $row_2['pro_sale_amount'];
                                                    
                                                    ?></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b><?php
                                                   
                                                      echo  $row_2['pro_sale_amount'] * $row_2['pro_qty'];
                                                      $amount_tot = $amount_tot + $row_2['pro_sale_amount'] * $row_2['pro_qty'];
                                                    
                                                    ?></b></strong></div>
                  </td>

                </tr>






              <?php
              
              }
            

          $i++;
        }
      }

        ?>
             
              <tr>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo "<p style='font-weight:bold'>Total :</p>" ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . $pro_qty_n . '</p>';
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php

                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center"><strong><b><?php
                                                  echo '<p style="font-weight:bold">' . $amount_tot . '</p>';
                                                  ?></b></strong></div>
                </td>

              </tr>

            <?php
          }
      }
            ?>

      










            </table>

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