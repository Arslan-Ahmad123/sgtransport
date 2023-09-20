<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Day Book Report</title>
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
    <table width="200" border="1">

      <tr>
       
        <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'] .' Day Book';
                  ?></b>
            </center>
          </div>
        </td>
  
      </tr>
    </table>
     <div align="center" style="font-size:14px; margin-top:12px" class="">Print Date: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                    echo ' ('.date("h:i:sa").')' ;
      ?></div>
    <br />


    <table width="200" border="1">

      <tr>
        <hr style="border:1px solid black">
        <td bgcolor="white" style="color:black; border:1px solid white">
          <div class="" style="font-size:18px; font-family:acme">

            <b>Date From: </b><?php echo $_POST['date_from']; ?>

          </div>
        </td>
        <td bgcolor="" style="border:none">

        </td>
        <td bgcolor="" style="border:none">
          <div class="" align="right" style="font-size:18px; font-family:acme">

            <b>Date To: </b><?php echo $_POST['date_to']; ?>

          </div>
        </td>
      </tr>




    </table>
    <br>




    <div style=" margin-bottom:10px;">
      <?php
      $query = $db->query("SELECT * FROM day_book WHERE e_date>='" . $_POST['date_from'] . "' AND e_date<='" . $_POST['date_to'] . "'");
      if ($query->num_rows > 0) {

      ?>

        <table class="table table-bordered table-striped">
          <tr>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Entry #</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>A/C Id</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Account Name</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Reciepts</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Payments</b></strong></div>
            </th>
             <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Balance</b></strong></div>
            </th>

          </tr>
          <?php
          $credit = 0;
          $debit = 0;
          $total = 0;
          while ($row_1 = $query->fetch_assoc()) {
            if($row_1['list_hint'] == 'Opening Balance')
            {
                ?>
                 <tr>
              <td width="17%" colspan="6" align="center" style="font-size:16px" valign="middle">
                <div align="center" style="font-weight:bold;"><strong><b><?php echo 'Opening Balance ('.$row_1['amount'].')';
                        //$credit = $credit + $row_1['amount'];
                ?></b></strong></div>
              </td>

              
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php  
                                                 
                      $total =  $credit - $debit;
                      if ($total < 0) {
                        echo  $total * (-1) . '<b style="font-weight:bold; font-size:15px;"> (Dr)</b>';
                      } else {
                        echo $total . '<b style="font-weight:bold; font-size:15px;"> (Cr)</b>';
                      }
                                                ?></b></strong></div>
              </td>


            </tr>
<?php
            }
            else
            {
          ?>
            
            <tr>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row_1['id']; ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row_1['code']; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row_1['name']; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php  echo $row_1['reason']; ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php if ($row_1['list_hint'] == 'credit') {
                                                  echo $row_1['amount'];
                                                  $credit = $credit + $row_1['amount'];
                                                } ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php if ($row_1['list_hint'] == 'debit') {
                                                  echo $row_1['amount'];
                                                  $debit = $debit + $row_1['amount'];
                                                } ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php  
                                                 
                      $total =  $credit - $debit;
                      if ($total < 0) {
                        echo  $total * (-1) . '<b style="font-weight:bold; font-size:15px;"> (Dr)</b>';
                      } else {
                        echo $total . '<b style="font-weight:bold; font-size:15px;"> (Cr)</b>';
                      }
                                                ?></b></strong></div>
              </td>


            </tr>





        <?php
          }
          }
          ?>
           <tr>
              <td bgcolor="" style="border:1px solid black; ">
               
              </td>
              <td bgcolor="" style="border:1px solid black; ">
              </td>
            
              <td bgcolor="" style="border:1px solid black; ">
              </td>
              <td bgcolor="" style="border:1px solid black; ">
              	  <center><b style="font-size:15px; font-weight:bold">Total : </b></center>
              </td>
              <td bgcolor="" style="border:1px solid black; ">
              	  <center><b style="font-size:15px; font-weight:bold"><?php echo $credit; ?></b></center>
              </td>
              <td bgcolor="" style="border:1px solid black; ">
                  <center><b style="font-size:15px; font-weight:bold"><?php echo $debit; ?></b></center>
              </td>
              <td bgcolor="" style="border:1px solid black">
               <center> <b style="font-size:15px; font-weight:bold;"><?php  
                                                 
                      $total =  $credit - $debit;
                      if ($total < 0) {
                        echo  $total * (-1) . '<b style="font-weight:bold; font-size:15px;"> (Dr)</b>';
                      } else {
                        echo $total . '<b style="font-weight:bold; font-size:15px;"> (Cr)</b>';
                      }
                                                ?></b> </center>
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