<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
$to = $_POST['to'];
$from = $_POST['from'];
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Sale Order Status</title>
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
      <div align="center" style="font-size:22px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Sale Order Status';
                                                                                                        ?></div>

      <table width="200">

        <tr>

          <td bgcolor="white" style="color:black; border:none">
            <hr style="border:2px solid black; margin-bottom: 5px">
          </td>

        </tr>
      </table>

      <br />

      <?php


      // $query = $db->query("SELECT * FROM sale_order_invoices WHERE id='".$_POST['edit_id']."'");
      // $exe = $query->fetch_assoc();

      ?>
      <div style=" margin-bottom:10px;">
        <table style="border-collapse: collapse;">
          <thead>
            <tr>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
                <div align="center"><strong><b>Order #</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Order Date</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Party</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Item</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Order</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Delivered</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Status</b></strong></div>
              </th>


            </tr>
          </thead>
          <tbody>

            <?php
            $total = 0;
            $counter = 1;
            $dis_tot = 0;
            $net_amount = 0;


            $data = $db->query("SELECT * FROM sale_order_invoices WHERE (created_date>='$from' AND created_date<='$to')");
            if ($data->num_rows > 0) {
              while ($exe1 = $data->fetch_assoc()) {
                $data2 = $db->query("SELECT * FROM sale_order_invoices_products WHERE sale_order_inv_id='" . $exe1['id'] . "'");
                if ($data2->num_rows > 0) {
                  while ($exe2 = $data2->fetch_assoc()) {


                    $pro =  $db->query("SELECT product_code, product_detail FROM products WHERE id='" . $exe2['pro_id'] . "'")->fetch_assoc();

            ?>
                    <tr>
                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center"><strong><b><?php
                                                        echo $exe1['id'] ?></b></strong>
                        </div>
                      </td>
                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center"><strong><b><?php
                                                        echo $exe1['created_date']; ?></b></strong>
                        </div>
                      </td>



                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center"><strong><b><?php echo $exe1['company_details']; ?></b></strong></div>
                      </td>
                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center"><strong><b><?php //$name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$rows['bank_account_num']."'")->fetch_assoc();
                                                        echo $pro['product_detail']; ?></b></strong></div>
                      </td>

                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center"><strong><b><?php echo $exe2['pro_qty']; ?></b></strong></div>
                      </td>

                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center">
                          <?php
                          $sell = 0;
                          $pro_id = $exe2['pro_id'];
                          $sale_invoices = $db->query("SELECT * FROM sale_invoices WHERE sale_no='" . $exe1['id'] . "'");
                          if ($sale_invoices->num_rows > 0) {
                            while ($si = $sale_invoices->fetch_assoc()) {
                              $sale_invoices_products = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='" . $si['id'] . "' AND pro_id='" . $pro_id . "'");
                              while ($sip = $sale_invoices_products->fetch_assoc()) {
                                $sell += $sip['pro_qty'];
                              }
                            }
                          }
                          echo $sell;
                          ?>
                        </div>
                      </td>

                      <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                        <div align="center"><strong><b></b></strong></div>
                      </td>


                    </tr>

                <?php
                  }
                }


                ?>
                <tr>
                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b></b></strong>
                    </div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b></b></strong>
                    </div>
                  </td>



                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>

                  <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
                    <div align="center"><strong><b>Status</b></strong></div>
                  </th>

                  <th width="12%" align="center" style="padding-top:10px;" class="style12" valign="middle">
                    <div align="center"><strong><b><?php
                                                    if ($exe1['status'] == 0) {
                                                      echo "Pending";
                                                    } else if ($exe1['status'] == 1) {
                                                      echo "Semi-complete";
                                                    } else if ($exe1['status'] == 2) {
                                                      echo "Completed";
                                                    }
                                                    ?></b></strong></div>
                  </th>


                </tr>
            <?php
              }
            }



            ?>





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