<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Stock Register Report</title>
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
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Stock Register Report';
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
    




    <div style=" margin-bottom:10px;">

      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
         
            <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Item</b></strong></div>
            </th>
            
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Name</b></strong></div>
            </th>

            <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>P Qty</b></strong></div>
            </th>
         

            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>I Qty</b></strong></div>
            </th>
            
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Opening Balance</b></strong></div>
            </th>
            
            <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Total</b></strong></div>
            </th>
            


          </tr>
        </thead>
        <tbody>

          <?php
          $total = 0;
         
          $query = "SELECT * FROM product_reg";
          $exe = $db->query($query);
          $counter = 1;
          $dis_tot = 0;
          if ($exe->num_rows > 0) {
            while ($rows = $exe->fetch_assoc()) {
                $obs=$db->query("SELECT * FROM pro_opening_balance_lists WHERE item_id='".$rows['id']."'");
                $stock=0;
                $pur_s=0;
                $issue_s=0;
                if($obs->num_rows>0) {
                    while($row=$obs->fetch_assoc()) {
                        $stock+=$row['qty'];
                    }
                }
                $p_s=$db->query("SELECT * FROM pr_lists WHERE item_id='".$rows['id']."'");
                if($p_s->num_rows>0) {
                    while($row=$p_s->fetch_assoc()) {
                        $pur_s+=$row['qty'];
                    }
                }
                $i_s=$db->query("SELECT * FROM ir_lists WHERE item_id='".$rows['id']."'");
                if($i_s->num_rows>0) {
                    while($row=$i_s->fetch_assoc()) {
                        $issue_s+=$row['qty'];
                    }
                }
          ?>
              <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['code']; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $rows['parts']; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $pur_s; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $issue_s; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $stock; ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $stock+$pur_s-$issue_s; ?></b></strong></div>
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