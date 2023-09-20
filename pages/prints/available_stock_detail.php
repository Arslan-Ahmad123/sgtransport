<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
$to=$_POST['to'];
$from=$_POST['from'];
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Available Stock Detail</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="icon" href="<?php
                          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo '../'.$exe['site_logo'];

                          ?>">
  <style type="text/css">
    <!--
    .style12 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14px;
      font-weight: bold;
    }
    -->
    td,th {
        border:0.1px solid rgba(0,0,0,0.5);
    }
    td {
        font-size:14px !important;
    }
    thead th {
        border-radius:0 !important;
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
    <div align="center" style="font-size:22px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Available Stock Detail'; ?></div>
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

         
        
          
     ?>
    <div style=" margin-bottom:10px;">
      <table  style="border-collapse: collapse;">
        <thead>
          <tr>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black; " class="style12" valign="middle">
              <div align="center"><strong><b>Product Title</b></b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>OP</b></strong></div>
            </th>
             <th width="12%" align="center" style="font-size:18px; background: black;color:white;border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Purchase</b></strong></div>
            </th>     
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>P. Return</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Sale</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>S. Return</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Consumption</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Adjustment</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: .5px solid black; border-top: 2px solid black; border-bottom: .5px solid black; border-right: .5px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Balance</b></strong></div>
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
            
            $products_data=$db->query("SELECT * FROM products");
            if($products_data->num_rows>0) {
                while($products=$products_data->fetch_assoc()) {
                    $balance=0;
            ?>
            
            <tr>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center"><strong><?php echo $products['product_detail'];?></strong>
                    </div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                    <div align="center">
                        <strong>
                        <?php
                            $op_inv_data=$db->query("SELECT * FROM stk_invoices WHERE gen_date>='$from' AND gen_date<='$to'");
                            $op_qty=0;
                            if($op_inv_data->num_rows>0) {
                                while($op_inv=$op_inv_data->fetch_assoc()) {
                                    $op_data=$db->query("SELECT * FROM stk_invoices_products WHERE pro_id='".$products['id']."' AND stk_inv_id='".$op_inv['id']."'");
                                    if($op_data->num_rows>0) {
                                        while($op=$op_data->fetch_assoc()) {
                                            $pro_qty=(int)$op['pro_qty'];
                                            $op_qty+=$pro_qty;
                                        }
                                    }
                                }
                            }
                            $balance+=$op_qty;
                            echo number_format($op_qty);   
                        ?>
                        </strong>
                    </div>
                </td>



                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center"><strong>
                    <?php
                        $pur_inv_data=$db->query("SELECT * FROM purchase_invoices WHERE inv_date>='$from' AND inv_date<='$to'");
                        $pur_qty=0;
                        if($pur_inv_data->num_rows>0) {
                            while($pur_inv=$pur_inv_data->fetch_assoc()) {
                                $pur_data=$db->query("SELECT * FROM purchase_invoices_products WHERE pro_id='".$products['id']."' AND purchase_inv_id='".$pur_inv['id']."'");
                                if($pur_data->num_rows>0) {
                                    while($pur=$pur_data->fetch_assoc()) {
                                        $pro_qty=(int)$pur['pro_qty'];
                                        $pur_qty+=$pro_qty;
                                    }
                                }
                            }
                        }
                        $balance+=$pur_qty;
                        echo number_format($pur_qty);   
                    ?>
                  </strong></div>
                </td>
 
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center"><strong>
                    <?php
                        $pur_ret_inv_data=$db->query("SELECT * FROM purchase_return_invoices WHERE inv_date>='$from' AND inv_date<='$to'");
                        $pur_ret_qty=0;
                        if($pur_ret_inv_data->num_rows>0) {
                            while($pur_ret_inv=$pur_ret_inv_data->fetch_assoc()) {
                                $pur_ret_data=$db->query("SELECT * FROM purchase_return_products WHERE pro_id='".$products['id']."' AND purchase_return_id='".$pur_ret_inv['id']."'");
                                if($pur_ret_data->num_rows>0) {
                                    while($pur_ret=$pur_ret_data->fetch_assoc()) {
                                        $pro_qty=(int)$pur_ret['pro_qty'];
                                        $pur_ret_qty+=$pro_qty;
                                    }
                                }
                            }
                        }
                        $balance-=$pur_ret_qty;
                        echo number_format($pur_ret_qty);   
                    ?>
                  </strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center">
                    <?php
                        $sale_inv_data=$db->query("SELECT * FROM sale_invoices WHERE inv_date>='$from' AND inv_date<='$to'");
                        $sale_qty=0;
                        if($sale_inv_data->num_rows>0) {
                            while($sale_inv=$sale_inv_data->fetch_assoc()) {
                                $sale_data=$db->query("SELECT * FROM sale_invoices_products WHERE pro_id='".$products['id']."' AND sale_inv_id='".$sale_inv['id']."'");
                                if($sale_data->num_rows>0) {
                                    while($sale=$sale_data->fetch_assoc()) {
                                        $pro_qty=(int)$sale['pro_qty'];
                                        $sale_qty+=$pro_qty;
                                    }
                                }
                            }
                        }
                        $balance-=$sale_qty;
                        echo number_format($sale_qty);   
                    ?>
                  </div>
                </td>
                
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center">
                    <?php
                        $sale_ret_inv_data=$db->query("SELECT * FROM sale_return_invoices WHERE inv_date>='$from' AND inv_date<='$to'");
                        $sale_ret_qty=0;
                        if($sale_ret_inv_data->num_rows>0) {
                            while($sale_ret_inv=$sale_ret_inv_data->fetch_assoc()) {
                                $sale_ret_data=$db->query("SELECT * FROM sale_return_products WHERE pro_id='".$products['id']."' AND sale_return_id='".$sale_ret_inv['id']."'");
                                if($sale_ret_data->num_rows>0) {
                                    while($sale_ret=$sale_ret_data->fetch_assoc()) {
                                        $pro_qty=(int)$sale_ret['pro_qty'];
                                        $sale_ret_qty+=$pro_qty;
                                    }
                                }
                            }
                        }
                        $balance+=$sale_ret_qty;
                        echo number_format($sale_ret_qty);   
                    ?>
                  </div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center">
                    <?php
                        $con_inv_data=$db->query("SELECT * FROM stk_invoices_con WHERE gen_date>='$from' AND gen_date<='$to'");
                        $con_qty=0;
                        if($con_inv_data->num_rows>0) {
                            while($con_inv=$con_inv_data->fetch_assoc()) {
                                $con_data=$db->query("SELECT * FROM stk_invoices_products_con WHERE pro_id='".$products['id']."' AND stk_inv_id='".$con_inv['id']."'");
                                if($con_data->num_rows>0) {
                                    while($con=$con_data->fetch_assoc()) {
                                        $pro_qty=(int)$con['pro_qty'];
                                        $con_qty+=$pro_qty;
                                    }
                                }
                            }
                        }
                        $balance-=$con_qty;
                        echo number_format($con_qty);   
                    ?>
                  </div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center">
                    <?php
                        $adj_inv_data=$db->query("SELECT * FROM stk_invoices_adj WHERE gen_date>='$from' AND gen_date<='$to'");
                        $adj_qty=0;
                        $add_less_value=0;
                        if($adj_inv_data->num_rows>0) {
                            while($adj_inv=$adj_inv_data->fetch_assoc()) {
                                $adj_data=$db->query("SELECT * FROM stk_invoices_products_adj WHERE pro_id='".$products['id']."' AND stk_inv_id='".$adj_inv['id']."'");
                                if($adj_data->num_rows>0) {
                                    while($adj=$adj_data->fetch_assoc()) {
                                        $pro_qty=(int)$adj['pro_qty'];
                                        $adj_qty+=$pro_qty;
                                        if($adj['add_less']==1) {
                                            $add_less_value+=$adj['pro_qty'];
                                        } else if($adj['add_less']==2) {
                                            $add_less_value-=$adj['pro_qty'];
                                        }
                                    }
                                }
                            }
                        }
                        $balance+=$add_less_value;
                        echo number_format($add_less_value);   
                    ?>
                  </div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center"><?php echo number_format($balance);?></div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center">
                      <?php echo number_format($products['product_pur_rate']);?>
                  </div>
                </td>
                <td width="17%" align="center" style="font-size:16px;" valign="middle">
                  <div align="center"><?php echo number_format($balance*$products['product_pur_rate']); ?></div>
                </td>


            </tr>
            <?php
                }
            }
            
            ?>

          
         
           
           
           


        </tbody>








      </table>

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