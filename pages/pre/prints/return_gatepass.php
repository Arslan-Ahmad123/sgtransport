<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php'; ?>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Return Inovice Gatepass</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">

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
      $exec = $db->query("SELECT * FROM return_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();

      ?>
      <tr>
        
        <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:25px;">
            <center>
              <b>GATE PASS RETURN</b>
            </center>
          </div>
        </td>
       
      </tr>
    </table>
        <div align="center" style="font-size:14px; margin-top:12px" class="style12">Print Date : <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?></div>
    <br />
    <table width="200" border="1">
      <?php
      $exec = $db->query("SELECT * FROM return_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();

      ?>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Generated Date: </b><?php echo $exec['s_date']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
    </table>
    <table width="200" border="1">
      <?php
      $exec = $db->query("SELECT * FROM return_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();

      ?>
            
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Refference #: </b><?php echo $exec['s_ref_num']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>

      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Name : <?php echo $exec['cust_name']; ?></b>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Address: </b><?php echo $exec['cust_add']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Contact: </b><?php echo $exec['cust_city']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">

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
              <div align="center"><strong><b>Sub Category</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Code</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Quantity</b></strong></div>
            </th>


          </tr>
        </thead>
        <tbody>

          <?php
          $query = "SELECT * FROM return_invoices_products WHERE sale_inv_id='" . $exec['id'] . "'";
          $exe = $db->query($query);
          $counter = 1;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
              $query_pro = $db->query("SELECT * FROM products WHERE id ='" . $rows['pro_id'] . "'")->fetch_assoc();
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $counter; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php $pro_cat = $db->query("SELECT * FROM product_categories WHERE id ='" . $query_pro['i_cat'] . "'")->fetch_assoc();
                                                  echo $pro_cat['product_category']; ?></b></strong></div>
                </td>

                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $query_pro['pro_code']; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $query_pro['pro_name']; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['pro_qty']; ?></b></strong></div>
                </td>


              </tr>

          <?php
              $counter++;
            }
          }

          ?>
        </tbody>


        <div style=" margin-bottom:10px; width: 500px; float: right">


        </div>





      </table>

    </div>

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>



    <div id="non-printable">
      <div class="add" onclick="myFunction()"> Print this page</div>

      <script>
        function myFunction() {
          window.print();
        }
      </script>
    </div>

    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
</body>

</html>