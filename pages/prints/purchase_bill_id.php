<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php'; 
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Purchase Inovice</title>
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
    <table width="200" border="1" style="margin-top:-20px">
      <?php
      $exec = $db->query("SELECT * FROM purchase_invoices WHERE id='".$_GET['post_id']."'")->fetch_assoc();

      ?>
      <tr>
        
        <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?> Purchase Bill Details</b>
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
      $exec = $db->query("SELECT * FROM purchase_invoices WHERE id='".$_GET['post_id']."'")->fetch_assoc();

      ?>
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Generated Date: </b><?php echo $exec['pur_date']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      
    
        
      </tr>
    </table>
    <table width="200" border="1">
      <?php
      $exec = $db->query("SELECT * FROM purchase_invoices WHERE id='".$_GET['post_id']."'")->fetch_assoc();

      ?>
            <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="style12" style="font-size:18px;">

            <b>Reffernce #: </b><?php echo $exec['pur_ref_no']; ?>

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

            <b>Name : <?php echo $exec['cust_name']. ' ('.$exec['cust_id'].')'; ?></b>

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
              <div align="center"><strong><b>Category</b></strong></div>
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
          $query = "SELECT * FROM purchase_invoices_products WHERE pur_list_id='" . $exec['id'] . "'";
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
                 <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['pro_pur_amount']; ?></b></strong></div>
                </td>
                                 <td width="17%" align="center" style="font-size:16px" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['pro_qty']*$rows['pro_pur_amount']; ?></b></strong></div>
                </td>
          


              </tr>

          <?php
              $total = $total + ($rows['pro_pur_amount'] * $rows['pro_qty']);
              $counter++;
            }
          }

          ?>


        </tbody>








      </table>

    </div>
    <div style=" margin-bottom:10px; width: 300px; float: right">

      <div align="right" style="font-size:18px; margin-bottom: 5px" class="style12"><strong><b>Total: <?php echo $total; ?></b></strong></div>

      <div align="right" style="font-size:18px; margin-bottom: 5px" class="style12"><strong><b>Carriage.: <?php echo $exec['carrier']; ?></b></strong></div>
      <hr>
      <div align="right" style="font-size:18px; margin-bottom: 5px" class="style12"><strong><b>Discount: <?php echo $exec['discount']; ?></b></strong></div>
      <hr style="border:1px solid black; margin-bottom: 5px">
      <div align="right" style="font-size:18px" class="style12"><strong><b>Estimated Total: <?php echo $total + $exec['carrier'] - $exec['discount']; ?></b> </strong></div>
     







    </div>

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>



    <div id="non-printable">
       
      <div class="add" onclick="myFunction()"> Print this page</div>
    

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
            
            if(data==2)
            {
          disable();
              function disable()
{
 document.onkeydown = function (e) 
 {
  return false;
 }
}
}
        }
      });
    }
       
  
       
      </script>
    </div>

    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
</body>
<?php mysqli_close($db); ?>

</html>