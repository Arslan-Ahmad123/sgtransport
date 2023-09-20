<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();

?>


<head>
 <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
 <title>Sale Book</title>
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
  <div align="center" style="font-size:22px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'List of Product(s)'; ?></div>


  <table width="200">

   <tr>

    <td bgcolor="white" style="color:black; border:none">
     <hr style="border:.5px solid black; margin-bottom: 5px">
    </td>

   </tr>
  </table>

  <br />

  <?php


  ////  $query = $db->query("SELECT * FROM sale_order_invoices WHERE id='".$_POST['edit_id']."'");
  //  $exe = $query->fetch_assoc();

  ?>
  <div style=" margin-bottom:10px;">
   <table style="border-collapse: collapse;">
    <thead>
     <tr>
      <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black; " class="style12" valign="middle">
       <div align="center"><strong><b>Sr No.</b></strong></div>
      </th>
      <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
       <div align="center"><strong><b>Type</b></strong></div>
      </th>
      <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
       <div align="center"><strong><b>Code</b></strong></div>
      </th>
      <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
       <div align="center"><strong><b>Detail</b></strong></div>
      </th>
      <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
       <div align="center"><strong><b>Unit</b></strong></div>
      </th>
      <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
       <div align="center"><strong><b>Purchase Rate</b></strong></div>
      </th>
      <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
       <div align="center"><strong><b>Sale Rate</b></strong></div>
      </th>
     </tr>
    </thead>
    <tbody>

     <?php



     $data = $db->query("SELECT * FROM products");
     $serial = 0;
     if ($data->num_rows > 0) {
      while ($exe1 = $data->fetch_assoc()) {
       $serial++;
     ?>
       <tr>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        echo $serial; ?></b></strong>
         </div>
        </td>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        $p_t = $db->query("SELECT product_type FROM product_type WHERE id='" . $exe1['product_type'] . "'")->fetch_assoc();
                                        echo $p_t['product_type']; ?></b></strong>
         </div>
        </td>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        echo $exe1['product_code']; ?></b></strong>
         </div>
        </td>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        echo $exe1['product_detail']; ?></b></strong>
         </div>
        </td>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        $p_u = $db->query("SELECT product_unit FROM product_unit WHERE id='" . $exe1['product_unit'] . "'")->fetch_assoc();
                                        echo $p_u['product_unit']; ?></b></strong>
         </div>
        </td>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        echo $exe1['product_pur_rate']; ?></b></strong>
         </div>
        </td>
        <td width="17%" align="center" style="font-size:16px;" valign="middle">
         <div align="center"><strong><b><?php
                                        echo $exe1['product_sale_rate']; ?></b></strong>
         </div>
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