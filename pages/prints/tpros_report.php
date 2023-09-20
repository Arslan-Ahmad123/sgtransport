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
    <table width="200" border="1">
      <?php

      $date_from = $_POST['date_from'];
      $date_to = $_POST['date_to'];



      ?>
      <tr>
    
        <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'].' Top Product Sale';
                  $id = 1;
                  ?></b>
            </center>
          </div>
        </td>
      
      </tr>
    </table>
    <br />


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
      <?php
      $query = $db->query("SELECT * FROM sale_invoices_products WHERE s_date>='$date_from' AND s_date<='$date_to'");
      if ($query->num_rows > 0) {
        $pro_id = [];
        $pro_qty = [];
        $pro_amount = [];
        $hint = 0;
        while ($row_q = $query->fetch_assoc()) {

          $pro_id[$hint] = $row_q['pro_id'];
          $pro_qty[$hint] = $row_q['pro_qty'];
          $pro_amount[$hint] = ($row_q['pro_sale_amount'] - $row_q['pro_sale_amount'] * $row_q['p_dis_per'] / 100 - $row_q['p_dis_Rs']) * $row_q['pro_qty'];
          $hint++;
        }


        $pro_id_1 = [];
        $pro_qty_1 = [];
        $pro_amount_1 = [];
        $hint_1 = 0;
        while ($hint_1 < $hint) {
          $val = $pro_id[$hint_1];
          $hint_2 = 0;
          $prod_qty_1 = 0;
          $prod_amount_1 = 0;
          $prod_id_var = 0;
          while ($hint_2 < $hint) {
            if ($pro_id[$hint_2] == $val) {
              $prod_id_var = $pro_id[$hint_2];
              $prod_qty_1 = $prod_qty_1 + $pro_qty[$hint_2];
              $prod_amount_1 = $prod_amount_1 + $pro_amount[$hint_2];
            }
            $hint_2++;
          }
          $pro_id_1[$hint_1] = $prod_id_var;
          $pro_qty_1[$hint_1] = $prod_qty_1;
          $pro_amount_1[$hint_1] = $prod_amount_1;
          $hint_1++;
        }
      }
      $lat_id = [];
      $lat_id = array_unique($pro_id_1);
      $lat_qty = [];
      $lat_qty = array_unique($pro_qty_1);
      $lat_amount = [];
      $lat_amount = array_unique($pro_amount_1);

      ?>


      <table class="table table-bordered table-striped">
        <tr>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Sr #.</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Product Code</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Product Name</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Sales</b></strong></div>
          </th>
  
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Qty</b></strong></div>
          </th>
          <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
            <div align="center"><strong><b>Amount</b></strong></div>
          </th>
        </tr>
        <?php

        $count = 1;
        $num = 0;
        while ($num < sizeof($lat_qty)) {
          $maxVal = max($lat_qty);
          $maxKey = array_search($maxVal, $lat_qty);


        ?>
          <tr>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
            </td>

            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              $query_code = $db->query("SELECT * FROM products WHERE id='" . $lat_id[$maxKey] . "'")->fetch_assoc();
                                              echo $query_code['pro_code']; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              $query_code = $db->query("SELECT * FROM products WHERE id='" . $lat_id[$maxKey] . "'")->fetch_assoc();
                                              echo $query_code['pro_name']; ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $lat_amount[$maxKey];
                                              ?></b></strong></div>
            </td>

   

            <td width="17%" align="center" style="font-size:16px" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $lat_qty[$maxKey];
                                              ?></b></strong></div>
            </td>
            <td width="17%" align="center" style="font-size:16px;" valign="middle">
              <div align="center"><strong><b><?php
                                              echo $lat_amount[$maxKey];
                                              ?></b></strong></div>
            </td>

          </tr>
        <?php
          $lat_qty[$maxKey] = 0;
          $count++;
          $num++;
          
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