<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>sale Invoice Voucher</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="icon" href="<?php
                          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo '../' . $exe['site_logo'];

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
    if (isset($_POST['done'])) {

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
      <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Sale Invoice';
                                                                                                        ?></div>
      <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");
                                                                                      date_default_timezone_set("Asia/Karachi");
                                                                                      echo ' (' . date("h:i:sa") . ')';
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

      $query = $db->query("SELECT * FROM sale_invoices WHERE id='" . $_POST['edit_id'] . "'");
      $exe = $query->fetch_assoc();

      ?>
      <table width="200" border="1">

        <tr>

          <td bgcolor="white" style="color:black; border:1px solid white">
            <div class="style12" style="font-size:16px;">

              <b>Company Name: </b><?php $c_p = $db->query("SELECT code,detail FROM customers WHERE code='" . $exe['party_name'] . "'")->fetch_assoc();
                                    echo ucfirst($c_p['detail']);
                                    ?>

            </div>
          </td>
          <td bgcolor="" style="border:none">

          </td>
          <td bgcolor="" style="border:none">
            <div class="style12" style="font-size:16px; float:right">

              <b>Prepared By: </b><u><?php $name = $db->query("SELECT first_name, last_name FROM users WHERE id='" . $exe['prepared_by'] . "'")->fetch_assoc();
                                      echo ucfirst($name['first_name']) . ' ' . ucfirst($name['last_name']);

                                      ?></u>

            </div>
          </td>
        </tr>


      </table>

      <table width="200" border="1">

        <tr>

          <td bgcolor="white" style="color:black; border:1px solid white">
            <div class="style12" style="font-size:16px;">

              <b>Invoice No: </b><?php echo $exe['id'] . '-SI'; ?>

            </div>
          </td>
          <td bgcolor="" style="border:none">

          </td>
          <td bgcolor="" style="border:none">
            <div class="style12" style="font-size:16px; float:right">

              <b>Invoice Date: </b><u><?php echo $exe['inv_date']; ?></u>

            </div>
          </td>

        </tr>


      </table>
      <!--<table width="200" border="1" >-->

      <!--  <tr>-->


      <!--    <td bgcolor="" style="border:none">-->

      <!--    </td>-->

      <!--  </tr>-->


      <!--</table>-->
      <div style=" margin-bottom:10px;">
        <table style="border-collapse: collapse;">
          <thead>
            <tr>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
                <div align="center"><strong><b>Product Code</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Product Name</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Qty.</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Price</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Amount in PKR</b></strong></div>
              </th>


            </tr>
          </thead>
          <tbody>

            <?php
            $total = 0;
            $counter = 1;
            $dis_tot = 0;
            $net_amount = 0;
            $sales_tax = 0;
            $discount = 0;
            $data = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='" . $exe['id'] . "'");
            if ($data->num_rows > 0) {
              while ($exe1 = $data->fetch_assoc()) {
                $pro =  $db->query("SELECT product_code, product_detail FROM products WHERE id='" . $exe1['pro_id'] . "'")->fetch_assoc();
            ?>
                <tr>
                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b><?php
                                                    echo $pro['product_code']; ?></b></strong></div>
                  </td>



                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b><?php echo ucfirst($pro['product_detail']); ?></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b><?php //$name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$rows['bank_account_num']."'")->fetch_assoc();
                                                    echo number_format($exe1['pro_qty']); ?></b></strong></div>
                  </td>

                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b><?php echo $exe1['pro_rate']; ?></b></strong></div>
                  </td>

                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b><?php
                                                    echo number_format($exe1['pro_rate'] * $exe1['pro_qty']);
                                                    $total = $total + $exe1['pro_rate'] * $exe1['pro_qty'];
                                                    ?></b></strong></div>
                  </td>


                </tr>

            <?php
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
                <div align="center"><strong><b><?php  ?></b></strong></div>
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
            <?php
            if ($exe['discount'] > 0) {
            ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b>Discount</b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php

                                                  echo $discount = $exe['discount'];
                                                  ?></b></strong></div>
                </td>


              </tr>
            <?php }
            if ($exe['tax_percentage'] > 0) {
            ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b>Sales Tax in %</b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                  <div align="center"><strong><b><?php

                                                  echo $exe['tax_percentage'];
                                                  ?></b></strong></div>
                </td>


              </tr>
            <?php } ?>
            <tr>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php ?></b></strong></div>
              </td>



              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php  ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php  ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                <div align="center"><strong><b>Net Amount</b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                <div align="center"><strong><b><?php

                                                // $sales_tax += $total * $exe['tax_percentage'] / 100;
                                                // $net_amount = $total + $sales_tax;
                                                // $net_amount -= $exe['discount'];
                                                // echo number_format($net_amount);
                                                $sales_tax += ($total - $discount) * $exe['tax_percentage'] / 100;
                                                $net_amount = ($total - $discount)  + $sales_tax;
                                                echo number_format($net_amount);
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