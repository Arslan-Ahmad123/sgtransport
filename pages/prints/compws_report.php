<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Stock Report</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style type="text/css">
    .style12 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14px;
      font-weight: bold;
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
    <table width="200" border="1" style="margin-top:-20px">

      <tr>
       
        <td bgcolor="black" style="color:white;">
          <div class="style12" style="font-size:25px; ">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'] .' (Company Wise Stock Position)';
                  ?></b>
            </center>
          </div>
        </td>
  
      </tr>
    </table>
     <div align="center" style="font-size:14px; margin-top:12px" class="style12">Print Date: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                    echo ' ('.date("h:i:sa").')' ;
      ?></div>
            

    <br />
    <hr style="border:1px solid white">
    <table width="200" border="1">

      <tr>
         <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:20px;">
            <center>
              <b><?php
                              $cat_name1 = $db->query("SELECT * FROM product_categories WHERE id='" .$_POST['cat']."'")->fetch_assoc();

              $cat_name_p1 = $db->query("SELECT * FROM product_sub_cat WHERE id='" .$_POST['comp_cat']."'")->fetch_assoc();
                  echo strtoupper($cat_name_p1['product_sub_cat']).' ('.strtoupper($cat_name1['product_category']).')';
                  ?></b>
            </center>
          </div>
        </td>
       
    <td bgcolor="white" style="color:white; border:none">
          <div class="style12" style="font-size:25px;">
           
          </div>
        </td>
      </tr>
    </table>



    <div style=" margin-bottom:10px;">
    

        <table class="table table-bordered table-striped">
          <tr>
              <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Sr #.</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Code</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Name</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Total Stock</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Out</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Remaining</b></strong></div>
            </th>
          </tr>
          <?php
          
                $cat_name = $db->query("SELECT * FROM product_categories WHERE id='" .$_POST['cat']."'")->fetch_assoc();
                $query = "SELECT * FROM products WHERE i_cat='".$cat_name['id']."' ORDER BY id DESC";
                $exe = $db->query($query);
                if($exe->num_rows > 0)
                { 
                    
                     $total_qty_in= 0;
                     $total_qty_out= 0;
                     $count= 1;
                      
                    while($row = $exe->fetch_assoc())
                    {
                    $comp_name_db = trim(strtolower($row['pro_comp_name']));
                    $cat_name_p = $db->query("SELECT * FROM product_sub_cat WHERE id='" .$_POST['comp_cat']."'")->fetch_assoc();
                    $comp_name_form = trim(strtolower($cat_name_p['product_sub_cat']));
                        if($comp_name_db == $comp_name_form)
                        {
            $pur_qty = 0;
            $stk_qty = 0;
            $sale_qty = 0;
            $return_qty = 0;
            $pro_id = $row['id'];
            $stk_count_query = $db->query("SELECT * FROM stk_invoices_products WHERE pro_id='$pro_id'");
            if($stk_count_query->num_rows > 0)
            {
                
              while($rowop = $stk_count_query->fetch_assoc())
              {
                  
                       $stk_qty = $stk_qty + $rowop['pro_qty'];
                       $total_qty_in = $total_qty_in + $rowop['pro_qty'];
                  
              }

            }
            $purchase_count_query = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id='$pro_id'");
            if($purchase_count_query->num_rows > 0)
            {
                
              while($row1 = $purchase_count_query->fetch_assoc())
              {
                  
                       $pur_qty = $pur_qty + $row1['pro_qty'];
                       $total_qty_in = $total_qty_in + $row1['pro_qty'];
                 
              }

            }
            $sale_count_query = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if($sale_count_query->num_rows > 0)
            {
              while($row2 = $sale_count_query->fetch_assoc())
              {
                  
                      $sale_qty = $sale_qty + $row2['pro_qty'];
                      $total_qty_out = $total_qty_out + $row2['pro_qty'];
                 
              }

            }
            $return_count_query = $db->query("SELECT * FROM return_invoices_products WHERE pro_id='$pro_id'");
            if($return_count_query->num_rows > 0)
            {
              while($row3 = $return_count_query->fetch_assoc())
              {
                   
                      $return_qty = $return_qty + $row3['pro_qty'];
                      $total_qty_in = $total_qty_in + $row3['pro_qty'];
                   
              }

            }




          ?>
            <tr>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row['pro_code']; ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row['pro_name']; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $stk_qty+$pur_qty+$return_qty; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php  echo $sale_qty; ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo ($stk_qty + $pur_qty - $sale_qty + $return_qty); ?></b></strong></div>
              </td>
           

            </tr>





        <?php
         $count++;
                        }
                       
                    }
          ?>
                     <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px;  border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php  ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px;  border:2px solid black" valign="middle">
                <div align="center" style="font-weight:bold"><strong><b><?php echo "Total :"; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px;  border:2px solid black" valign="middle">
                <div align="center" style="font-weight:bold"><strong><b><?php echo $total_qty_in; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px;  border:2px solid black" valign="middle">
                <div align="center" style="font-weight:bold"><strong><b><?php  echo $total_qty_out; ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px;  border:2px solid black" valign="middle">
                <div align="center" style="font-weight:bold"><strong><b><?php echo ($total_qty_in-$total_qty_out); ?></b></strong></div>
              </td>
           

            </tr>
           
 
          <?php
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

   
    </script>


    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
</body>
<?php mysqli_close($db); ?>

</html>