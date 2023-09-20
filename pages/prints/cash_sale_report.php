<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
$to = $_POST['to'];
$from = $_POST['from'];
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Cash Sale Detail</title>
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
    td,
    th
    {
    border:0.1px
    solid
    rgba(0,
    0,
    0,
    0.5);
    }
    td
    {
    font-size:14px
     !important;
    }
    thead
    th
    {
    border-radius:0
     !important;
    }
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
      <div align="center" style="font-size:22px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Cash Sale'; ?></div>
      <ul style="display:flex;justify-content:space-between;margin:0px 10px;">
        <li><b>From: </b><?php echo $from; ?></li>
        <li><b>To: </b><?php echo $to; ?></li>
      </ul>

      <table width="200">

        <tr>

          <td bgcolor="white" style="color:black; border:none">
            <hr style="border:.5px solid black; margin-bottom: 5px">
          </td>

        </tr>
      </table>

      <br />

      <?php


      //$query = $db->query("SELECT * FROM sale_order_invoices WHERE id='" . $_POST['edit_id'] . "'");
      //$exe = $query->fetch_assoc();

      ?>
      <div style=" margin-bottom:10px;">
        <table style="border-collapse: collapse;">
          <thead>
            <tr>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black; " class="style12" valign="middle">
                <div align="center"><strong><b>Date</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>V No</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Customer</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Vehicle #</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Title</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Unit</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Qty</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Rate</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Amount</b></strong></div>
              </th>


            </tr>
          </thead>
          <tbody>

            <?php
            $total = 0;
            $counter = 1;
            $dis_tot = 0;
            $net_amount = 0;


            $data = $db->query("SELECT * FROM sale_invoices WHERE inv_date>='$from' AND inv_date<='$to' AND voucher_id LIKE '%CSI%'");
            if ($data->num_rows > 0) {
              while ($exe1 = $data->fetch_assoc()) {
                $data2 = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='" . $exe1['id'] . "'");
                $tot_amount = 0;
                if ($data2->num_rows > 0) {
                  while ($exe2 = $data2->fetch_assoc()) {


                    $pro =  $db->query("SELECT * FROM products WHERE id='" . $exe2['pro_id'] . "'")->fetch_assoc();
                    $pro_unit =  $db->query("SELECT * FROM product_unit WHERE id='" . $pro['product_unit'] . "'")->fetch_assoc();
                    $customer =  $db->query("SELECT * FROM customers WHERE code='" . $exe1['party_name'] . "'")->fetch_assoc();
                    $tot_amount += $exe2['pro_qty'] * $exe2['pro_rate'];

            ?>
                    <tr>
                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><strong><b><?php
                                                        echo $exe2['added_date'] ?></b></strong>
                        </div>
                      </td>
                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><strong><b><?php
                                                        echo $exe1['voucher_id']; ?></b></strong>
                        </div>
                      </td>



                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><strong><b><?php echo $customer['name']; ?></b></strong></div>
                      </td>
                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><strong><b><?php //$name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='".$rows['bank_account_num']."'")->fetch_assoc();
                                                        echo $exe1['vehicle_no']; ?></b></strong></div>
                      </td>

                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><strong><b><?php echo $pro['product_detail']; ?></b></strong></div>
                      </td>

                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center">
                          <?php
                          echo $pro_unit['product_unit'];
                          ?>
                        </div>
                      </td>

                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><?php echo $exe2['pro_qty']; ?></div>
                      </td>
                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><?php echo $exe2['pro_rate']; ?></div>
                      </td>
                      <td width="17%" align="center" style="font-size:16px;" valign="middle">
                        <div align="center"><?php echo $exe2['pro_qty'] * $exe2['pro_rate']; ?></div>
                      </td>


                    </tr>

                  <?php
                  }
                }

                if (isset($exe1['discount'])) {
                  ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong>
                      </div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong>
                      </div>
                    </td>



                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>

                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong></strong></div>
                    </td>
                    <th width="12%" align="center" style="font-size:18px;background-color:transparent; " class="style12" valign="middle">
                      <div align="center"><strong><b>Discount</b></strong></div>
                    </th>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><?php echo $exe1['discount']; ?></strong></div>
                    </td>


                  </tr>
                <?php
                }
                if (isset($exe1['tax_percentage'])) {
                ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong>
                      </div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong>
                      </div>
                    </td>



                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><b></b></strong></div>
                    </td>

                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong></strong></div>
                    </td>
                    <th width="12%" align="center" style="font-size:18px; background: transparent; " class="style12" valign="middle">
                      <div align="center"><strong><b>Tax in %</b></strong></div>
                    </th>
                    <td width="17%" align="center" style="font-size:16px;" valign="middle">
                      <div align="center"><strong><?php echo $exe1['tax_percentage']; ?></strong></div>
                    </td>


                  </tr>
                <?php
                }
                ?>
                <tr>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b></b></strong>
                    </div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b></b></strong>
                    </div>
                  </td>



                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><b></b></strong></div>
                  </td>

                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong></strong></div>
                  </td>
                  <th width="12%" align="center" style="font-size:18px; background: transparent;" class="style12" valign="middle">
                    <div align="center"><strong><b>Total</b></strong></div>
                  </th>
                  <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><?php
                                                $dis = $tot_amount - $exe1['discount'];
                                                $tax1 = $tot_amount * $exe1['tax_percentage'] / 100;
                                                $result = $dis + $tax1;
                                                echo $result;
                                                ?></strong></div>
                  </td>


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