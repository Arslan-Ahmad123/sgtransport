<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
if($_POST['date_from']) {
    $from=$_POST['date_from'];
    $to=$_POST['date_to'];
}
$q1="SELECT * FROM product_reg";
$products_data=$db->query($q1);
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Stock Report</title>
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
  </style>

<body>
  <style type="text/css" media="print">
    .hideMeInPrint {
      display: none;
    }
  </style>
  <div style=" margin-bottom:10px;">
<?php
    if(isset($_POST['done'])){
    //   $date_from = $_POST['from'];
      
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Stock Report';
      ?></div>
      
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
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

     


    <table width="200" border="1" style="margin-top:-30px">
     
      <tr>

        <td bgcolor="white" style="color:black; border:1px solid white">
         
        </td>
        <td bgcolor=""  style="border:none">
            <div class="style12" align="center" style="font-size:16px;">

            <!--<b>As On: </b><?php echo $from; ?>-->

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
      </tr>
 

    </table>
    




    <div style=" margin-bottom:10px;">
        
        <?php
            if($products_data->num_rows>0) {
        
        ?>
        
      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Item</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>P.Q</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>S.Q</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Stock</b></strong></div>
            </th>
            <th width="12%" align="center" style="font-size:12px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong style="word-break:break-all"><b>Name</b></b></strong></div>
            </th>
          </tr>
        </thead>
        <tbody>
            <?php
            
                $count=1;
                $t_qty=0;
                while($p_row=$products_data->fetch_assoc()) {
                    $purchase_qty=0;
                    $sale_qty=0;
                    $os_qty=0;
                    $stock_qty=0;
                    // opening stock
                    $opening_stock=$db->query("SELECT * from pro_opening_balance WHERE created_at>='$from' AND created_at<='$to'");
                    if($opening_stock->num_rows>0) {
                        while($o_s_row=$opening_stock->fetch_assoc()) {
                            $o_s_l=$db->query("SELECT * FROM pro_opening_balance_lists WHERE ob_id='".$o_s_row['id']."' AND item_id='".$p_row['id']."'");
                            if($o_s_l->num_rows>0) {
                                while($o_s_l_row=$o_s_l->fetch_assoc()) {
                                    $os_qty+=$o_s_l_row['qty'];
                                }
                            }
                        }
                    }
                    // purchase
                    $purchase1=$db->query("SELECT * from purchase_reg WHERE created_at>='$from' AND created_at<='$to'");
                    if($purchase1->num_rows>0) {
                        while($p1_row=$purchase1->fetch_assoc()) {
                            $p1_l=$db->query("SELECT * FROM pr_lists WHERE pr_id='".$p1_row['id']."' AND item_id='".$p_row['id']."'");
                            if($p1_l->num_rows>0) {
                                while($p1_l_row=$p1_l->fetch_assoc()) {
                                    $purchase_qty+=$p1_l_row['qty'];
                                }
                            }
                        }
                    }
                    // sale
                    $sale1=$db->query("SELECT * from issue_reg WHERE created_at>='$from' AND  created_at<='$to'");
                    if($sale1->num_rows>0) {
                        while($s1_row=$sale1->fetch_assoc()) {
                            $s1_l=$db->query("SELECT * FROM ir_lists WHERE ir_id='".$s1_row['id']."' AND item_id='".$p_row['id']."'");
                            if($s1_l->num_rows>0) {
                                while($s1_l_row=$s1_l->fetch_assoc()) {
                                    $sale_qty+=$s1_l_row['qty'];
                                }
                            }
                        }
                    }
                    //$stock_qty+=$os_qty;
                    $stock_qty+=$purchase_qty;
                    $stock_qty-=$sale_qty;
                    ?>
                    <tr>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $p_row['code']; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php echo $purchase_qty; ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $sale_qty;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $stock_qty;
                            ?></b></strong></div>
                        </td>
                        <td width="17%" align="center" style="font-size:12px; border:2px solid black" valign="middle">
                            <div align="center"><strong style="word-wrap:break-word;"><b><?php 
                            echo $p_row['code'];
                            ?></b></strong></div>
                        </td>
                    </tr>
                    <?php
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
    
    
    <?php
    
            } else {
                echo "No Data Found";
            }
    }
    
    ?>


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