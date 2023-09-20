<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Single Employee Advance Details</title>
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
      $date_from = $_POST['date_from'];
      $date_to = $_POST['date_to'];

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
      <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Single Employee Advance Detail';
                                                                                                        ?></div>
      <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");
                                                                                      date_default_timezone_set("Asia/Karachi");
                                                                                      echo ' (' . date("h:i:sa") . ')';
                                                                                      ?>

      </div>
      <table width="200">

        <tr>

          <td bgcolor="white" style="color:black; border:none">
            <hr style="border:2px solid black; margin-bottom: 5px">
          </td>

        </tr>
      </table>
      <div align="center" class="style12" style="font-size:18px;">
        <b>For Employee: </b><?php
                            // $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='" . $_POST['employee'] . "'")->fetch_assoc();
                            echo ucfirst(strtolower($_POST['employee_name'])) . ' (' . $_POST['employee_id'] . ')';
                            ?>


      </div>
      <table width="200" border="1">
        <tr>
          <td bgcolor="white" style="color:black; border:1px solid white">
            <div class="style12" style="font-size:18px;">
              <b>From Date: </b><?php echo $date_from; ?>
            </div>
          </td>
          <td bgcolor="white" style="color:black; border:1px solid white">
          </td>
          <td bgcolor="" style="border:none">
            <div class="style12" style="font-size:18px; float:right">
              <b>To Date: </b><u><?php echo $date_to; ?></u>
            </div>
          </td>
        </tr>
      </table>


      <div style=" margin-bottom:10px;">
        <table style="border-collapse: collapse;">
          <thead>
            <tr>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black; " class="style12" valign="middle">
                <div align="center"><strong><b>Date</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px;background: black; color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>V. No</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Description</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Debit</b></strong></div>
              </th>
              <th width="25%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Credit</b></strong></div>
              </th>
              <th width="12%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b>Balance</b></strong></div>
              </th>
              <th width="6%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
                <div align="center"><strong><b></b></strong></div>
              </th>
            </tr>
          </thead>
          <tbody>
            <?php
            $debit_amt = 0;
            $credit_amt = 0;
            // employee Advance
            $advance=$db->query("SELECT * FROM advance WHERE active_status='1' AND created_at<'$date_from'");
            if($advance->num_rows>0) {
                while($advance_row=$advance->fetch_assoc()) {
                    $advance_list=$db->query("SELECT * FROM advance_lists WHERE adv_id='".$advance_row['id']."' AND title='".$_POST['employee_id']."'");
                    if($advance_list->num_rows>0) {
                        while($advance_list_row=$advance_list->fetch_assoc()) {
                            $debit_amt+=$advance_list_row['amount'];
                        }
                    }
                }
            }
            $advance_return=$db->query("SELECT * FROM advance_return WHERE active_status='1' AND created_at<'$date_from'");
            if($advance_return->num_rows>0) {
                while($advance_return_row=$advance_return->fetch_assoc()) {
                    $advance_return_list=$db->query("SELECT * FROM advance_return_lists WHERE ar_id='".$advance_return_row['id']."' AND title='".$_POST['employee_id']."'");
                    if($advance_return_list->num_rows>0) {
                        while($advance_return_list_row=$advance_return_list->fetch_assoc()) {
                            $credit_amt+=$advance_return_list_row['amount'];
                        }
                    }
                }
            }        
 
       


           
            ?>
            <tr>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php echo "Opening Balance"; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b>
                      <?php
                    //   if ($opening_bal_acc) {
                    //     if ($opening_bal_acc['voucher_payment_debit'] != 0) {
                    //       // echo number_format($opening_bal_acc['voucher_payment_debit']);
                    //       $debit_amt = $debit_amt + $opening_bal_acc['voucher_payment_debit'];
                    //     }
                    //   }
                      ?></b></strong></div>

              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php
                                                // if ($opening_bal_acc) {
                                                //   if ($opening_bal_acc['voucher_payment_credit'] != 0) {
                                                //     // echo number_format($opening_bal_acc['voucher_payment_credit']);
                                                //     $credit_amt = $credit_amt + $opening_bal_acc['voucher_payment_credit'];
                                                //   }
                                                // }
                                                ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php
                                                echo number_format(abs($credit_amt - $debit_amt));
                                                ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php
                                                if (($credit_amt - $debit_amt) == 0) {
                                                  echo "Nill.";
                                                } else if (($credit_amt - $debit_amt) < 0) {
                                                  echo "Dr.";
                                                } else {
                                                  echo "Cr.";
                                                }
                                                ?></b></strong></div>
              </td>

            </tr>
            <?php
            function dateDiffInDays($date1, $date2)
            {
              $diff = strtotime($date2) - strtotime($date1);
              return abs(round($diff / 86400));
            }
            $dateDiff = dateDiffInDays($date_from, $date_to);
            $num = 0;
            $date = $date_from;
            while ($num <= $dateDiff) {
              // Cash Payment Main Query
            $advance=$db->query("SELECT * FROM advance WHERE active_status='1' AND created_at= '$date'");
            if($advance->num_rows>0) {
                while($advance_row=$advance->fetch_assoc()) {
                    $advance_list=$db->query("SELECT * FROM advance_lists WHERE adv_id='".$advance_row['id']."' AND title='".$_POST['employee_id']."'");
                    if($advance_list->num_rows>0) {
                        while($advance_list_row=$advance_list->fetch_assoc()) {
            ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $advance_row['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $advance_row['id'] . '-ADV';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $advance_list_row['description'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                                    echo number_format($advance_list_row['amount']);
                                    $debit_amt+=$advance_list_row['amount'];

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                    //   echo number_format($count_tot_m);
                                                    //   $credit_amt = $credit_amt + $count_tot_m; ?></b></strong></div>
                    </td>

                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      echo number_format(abs($credit_amt - $debit_amt));
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      if (($credit_amt - $debit_amt) == 0) {
                                                        echo "Nill.";
                                                      } else if (($credit_amt - $debit_amt) < 0) {
                                                        echo "Dr.";
                                                      } else {
                                                        echo "Cr.";
                                                      }
                                                      ?></b></strong></div>
                    </td>

                  </tr>

                <?php
                }
              }
                }
            }

            $advance_r=$db->query("SELECT * FROM advance_return WHERE active_status='1' AND created_at= '$date'");
            if($advance_r->num_rows>0) {
                while($advance_r_row=$advance_r->fetch_assoc()) {
                    $advance_list_r=$db->query("SELECT * FROM advance_return_lists WHERE ar_id='".$advance_r_row['id']."' AND title='".$_POST['employee_id']."'");
                    if($advance_list_r->num_rows>0) {
                        while($advance_list_row_r=$advance_list_r->fetch_assoc()) {
            ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $advance_r_row['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $advance_r_row['id'] . '-AD';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $advance_list_row_r['description'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                                 

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                       echo number_format($advance_list_row_r['amount']);
                                    $credit_amt+=$advance_list_row_r['amount'];
                                    ?></b></strong></div>
                    </td>

                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      echo number_format(abs($credit_amt - $debit_amt));
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      if (($credit_amt - $debit_amt) == 0) {
                                                        echo "Nill.";
                                                      } else if (($credit_amt - $debit_amt) < 0) {
                                                        echo "Dr.";
                                                      } else {
                                                        echo "Cr.";
                                                      }
                                                      ?></b></strong></div>
                    </td>

                  </tr>

                <?php
                }
              }
                }
            }
              $newdate = date("Y-m-d", strtotime('+1 day', strtotime($date)));
              $date = $newdate;
              $num++;
            }
            ?>
            <tr>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php ?></b></strong></div>
              </td>



              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php  ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php echo "<b style='font-weight:bold'>Total</b>";  ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php
                                                echo "<b style='font-weight:bold'>" . number_format($debit_amt) . "</b>";
                                                ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                <div align="center"><strong><b><?php echo "<b style='font-weight:bold'>" . number_format($credit_amt) . "</b>";  ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight: bold" valign="middle">
                <div align="center"><strong><b><?php

                                                echo number_format(abs($credit_amt - $debit_amt));
                                                ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php
                                                if (($credit_amt - $debit_amt) == 0) {
                                                  echo "<b style='font-weight:bold'>Nill.</b>";
                                                } else if (($credit_amt - $debit_amt) < 0) {
                                                  echo "<b style='font-weight:bold'>Dr.</b>";
                                                } else {
                                                  echo "<b style='font-weight:bold'>Cr.</b>";
                                                }
                                                ?></b></strong></div>
              </td>
            </tr>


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