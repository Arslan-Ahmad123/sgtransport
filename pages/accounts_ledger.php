<?php

include '../includes/connection.php';
include '../includes/sidebar.php';

?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  <!--<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />-->
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <!--<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css" />-->


  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    @media only screen and (max-width: 767px) {
      #right {
        text-align: left !important;
      }

      #right1 {
        margin-top: 10px !important;
      }

      #right2 {
        margin-top: 20px !important;
      }

    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }

    .row {
      margin-top: 40px;
      padding: 0 10px;
    }

    .clickable {
      cursor: pointer;
    }

    .panel-heading span {
      margin-top: -20px;
      font-size: 15px;
    }
  
  </style>

</head>


<body class="">
  <div class="wrapper ">
    <div class="content">
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Account Ledger</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px; background-color: white;">
          <form action="" method="POST">
            <?php
            if (!isset($_POST['done'])) {
            ?>

              <div class="row" style="margin-top:10px">
                <div class="col-lg-1 col-md-1" style="margin-bottom: 10px;">

                </div>
                <div class="col-lg-5">
                  <b>A/c No. :</b>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="Account Code" name="v_id" id="v_id" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="" required="">
                    <div class="input-group-append">
                      <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search"></i></span>
                    </div>
                  </div>

                </div>
                <div class="col-lg-5">
                  <b>Account Name :</b>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="Account Name" name="v_name" id="v_name" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="" required="">

                  </div>


                </div>
                <div class="col-lg-1 col-md-1" style="margin-bottom: 10px;">
                  <input type="hidden" name="address" id="address">
                </div>
              </div>
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-1 col-md-1">
                </div>
                <div class="col-lg-5 col-md-5" style="margin-bottom: 10px;">
                  <b>From Date :</b>
                  <input id="date_from" name="date_form" value="<?php echo date('Y-m-d'); ?>" class="form-control" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
                </div>
                <div class="col-lg-5 col-md-5" style="margin-bottom: 10px;">
                  <b>To Date :</b>
                  <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
                </div>

                <div class="col-lg-1 col-md-1">
                </div>

              </div>
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-12 col-md-12">
                  <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Show Report</b></button>
                </div>


              </div>
            <?php
            }

            ?>
            <?php
            if (isset($_POST['done'])) {
            ?>

              <table width="100%">
                       <tr>
                  <td style="border: none">
                    <center>
                      <h5 style="color:black"><b>Imran Trading Company</b></h5>
                    </center>
                  </td>
                </tr>
                <tr>
                  <td style="border: none">
                    <center>
                      <h5 style="color:blue"><u><b>Account Ledger</b></u></h5>
                    </center>
                  </td>
                </tr>
              </table>
    
              
              <table width="100%">
                <tr>
                  <td style="border:none; float: left">
                    <center>
                      <b  style="margin-right:30px;">A/c No. :</b> <u><?php echo $_POST['v_id']; ?></u>
                    </center>
                  </td>
                  </tr>
                  <tr>
                  <td style="border:none; float: left">
                    <center>
                      <b style="margin-right:40px;">A/c of :</b> <u><?php echo $_POST['v_name']; ?></u>
                    </center>
                  </td>
               <!--    <td style="border:none">
                    <center>
                      <h6><b>Address:</b> <u><?php //echo $_POST['address']; ?></u> </h6>
                    </center>
                  </td> -->
                </tr>
              </table>
          <table width="100%">
                <tr>
                  <td style="border:none; float: left">
                    <center>
                      Period From: <?php echo $_POST['date_form']; ?>
                    </center>
                  </td>
                  <td style="border:none; float: left; margin-left:20px;">
                    <center>
                       Till: <?php echo $_POST['date_to']; ?>
                    </center>
                  </td>
                </tr>
              </table>

              <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;">
                <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
                <thead>
                  <tr style="border: 1px solid black;">
                    <th style="border: 1px solid black; width:20%">Date</th>
                     
                    <th style="border: 1px solid black;  width:20%">Ref.</th>
                   <th style="border: 1px solid black; width:20%">Description</th>
                    <th style="border: 1px solid black; width:20%">Qty.</th>
                    
                    <th style="border: 1px solid black; width:20%">Rate</th>
                    <th style="border: 1px solid black; width:20%">Debit</th>
                    <th style="border: 1px solid black; width:20%">Credit</th>
                    <th style="border: 1px solid black; width:20%">Balance</th>
                  </tr>
                </thead>
                <tbody style="">
                  <?php
                  $credit = 0;
                  $debit = 0;
                  $acc_id_1  = $_POST['v_id'];
                  $exe_db_op = $db->query("SELECT * FROM opening_bal_acc WHERE cust_id ='$acc_id_1'");
                  if ($exe_db_op->num_rows > 0) {

                    while ($row_op = $exe_db_op->fetch_assoc()) {
                      if ($row_op['amount_type'] == 'Pay') {
                        $credit = $credit + $row_op['amount'];
                      } else {
                        $debit = $debit + $row_op['amount'];
                      }
                    }
                  }
                  $exe_db_1 = $db->query("SELECT * FROM day_book WHERE code ='$acc_id_1' AND e_date < '" . $_POST['date_form'] . "'");
                  if ($exe_db_1->num_rows > 0) {

                    while ($row_1 = $exe_db_1->fetch_assoc()) {
                      if ($row_1['list_hint'] == 'credit') {
                        $credit = $credit + $row_1['amount'];
                      } else {
                        $debit = $debit + $row_1['amount'];
                      }
                    }
                  }
                  $exe_pi_1 = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id_1' AND status=1 AND pur_date < '" . $_POST['date_form'] . "'");
                  if ($exe_pi_1->num_rows > 0) {
                    while ($row_pi_1 = $exe_pi_1->fetch_assoc()) {
                      $id_pi_1 = $row_pi_1['id'];
                      $exe_pi_pro_1 = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi_1'");
                      while ($row_pi_pro_1 = $exe_pi_pro_1->fetch_assoc()) {
                      $credit = $credit + $row_pi_pro_1['pro_pur_amount'] * $row_pi_pro_1['pro_qty'];
                      }
                      if($row_pi_1['carrier']*1 > 0)
                      {
                      	$credit = $credit+$row_pi_1['carrier']*1;
                      }
                       if($row_pi_1['discount']*1 > 0)
                      {
                      	$credit = $credit-$row_pi_1['discount']*1;
                      }
                    }
                  }

                  $exe_si_1 = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id_1' AND inv_status=1 AND status=1 AND s_date < '" . $_POST['date_form'] . "'");
                  if ($exe_si_1->num_rows > 0) {
                    while ($row_si_1 = $exe_si_1->fetch_assoc()) {
                      $id_si_1 = $row_si_1['id'];
                      $exe_si_pro_1 = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si_1'");
                      while ($row_si_pro_1 = $exe_si_pro_1->fetch_assoc()) {
                      			$val = $row_si_pro_1['pro_sale_amount'] ;
                      			$dis_percentage = $val  * $row_si_pro_1['p_dis_per']/100;


                        $debit = $debit +  ($val - $dis_percentage - $row_si_pro_1['p_dis_Rs'])* $row_si_pro_1['pro_qty'];
                      }
                        if($row_si_1['carrier']*1 > 0)
                      {
                      	$debit = $debit+$row_si_1['carrier']*1;
                      }
                       if($row_si_1['discount']*1 > 0)
                      {
                      	$debit = $debit-$row_si_1['discount']*1;
                      }
                      if($row_si_1['advance_tot']*1 > 0)
                      {
                        $debit = $debit-$row_si_1['advance_tot']*1;
                      }
                    }
                  }
                  //         $exe_si_1 = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id_1' AND inv_status=0 AND status=1 AND s_date < '" . $_POST['date_form'] . "'");
                  // if ($exe_si_1->num_rows > 0) {
                  //   while ($row_si_1 = $exe_si_1->fetch_assoc()) {
                  //     $id_si_1 = $row_si_1['id'];
                  //     $exe_si_pro_1 = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si_1'");
                  //     while ($row_si_pro_1 = $exe_si_pro_1->fetch_assoc()) {
                  //           $val = $row_si_pro_1['pro_sale_amount'] ;
                  //           $dis_percentage = $val  * $row_si_pro_1['p_dis_per']/100;


                  //       //$credit = $credit +  ($val - $dis_percentage - $row_si_pro_1['p_dis_Rs'])* $row_si_pro_1['pro_qty'];
                  //     }
                  //       if($row_si_1['carrier']*1 > 0)
                  //     {
                  //       $credit = $credit+$row_si_1['carrier']*1;
                  //     }
                  //      if($row_si_1['discount']*1 > 0)
                  //     {
                  //       $debit= $debit+$row_si_1['discount']*1;
                  //     }
                      
                  //   }
                  // }
                $exe_ri_1 = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id_1' AND status=1 AND s_date < '" . $_POST['date_form'] . "'");
                  if ($exe_ri_1->num_rows > 0) {
                    while ($row_ri_1 = $exe_ri_1->fetch_assoc()) {
                      $id_ri_1 = $row_ri_1['id'];
                      $exe_ri_pro_1 = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri_1'");
                      while ($row_ri_pro_1 = $exe_ri_pro_1->fetch_assoc()) {
                      			$val = $row_ri_pro_1['pro_sale_amount'] ;
                      			$dis_percentage = $val  * $row_ri_pro_1['p_dis_per']/100;


                        $credit = $credit +  ($val - $dis_percentage - $row_ri_pro_1['p_dis_Rs'])* $row_ri_pro_1['pro_qty'];
                      }
                        if($row_ri_1['carrier']*1 > 0)
                      {
                      	$credit = $credit+$row_ri_1['carrier']*1;
                      }
                       if($row_ri_1['discount']*1 > 0)
                      {
                      	$credit = $credit-$row_ri_1['discount']*1;
                      }
                    }
                  }
                  ?>
                  <tr style="border: 1px solid black;">
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"><b>Balance B/f.</b></td>
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"></td>
                    
                    <td style="border: 1px solid black;">

                    </td>
                    <td style="border: 1px solid black;">
                    </td>
                    <td style="border: 1px solid black;">
                      <?php

                      $total =  $credit - $debit;
                      if($total == 0)
                      {
                          echo '<b>' . $total . '</b><b> Nill</b>';
                      }
                      else if ($total < 0) {
                        echo '<b>' . $total * (-1) . '</b><b> Dr</b>';
                      } else {
                        echo '<b>' . $total . '</b><b> Cr</b>';
                      }
                      ?>
                    </td>
                  </tr>
                  <?php

                  $acc_id  = $_POST['v_id'];
                  $exe_db = $db->query("SELECT * FROM day_book WHERE code ='$acc_id' AND e_date >= '" . $_POST['date_form'] . "' AND e_date <= '" . $_POST['date_to'] . "'");
                  if ($exe_db->num_rows > 0) {
                    while ($row = $exe_db->fetch_assoc()) {
                  ?>
                      <tr style="border: 1px solid black;">
                        <td style="border: 1px solid black;"><?php echo $row['e_date']; ?></td>
                        <td style="border: 1px solid black;"><?php echo $row['id'] . '-DB'; ?></td>
                        <td style="border: 1px solid black;"><?php echo $row['reason']; ?></td>
                        <td style="border: 1px solid black;"></td>
                       
                        <td style="border: 1px solid black;"></td>
                        <td style="border: 1px solid black;">
                          <?php if ($row['list_hint'] == 'debit') {
                            echo $row['amount'];
                            $debit = $debit + $row['amount'] * 1;
                          } else {
                            echo "";
                          } ?>

                        </td>
                        <td style="border: 1px solid black;">
                          <?php if ($row['list_hint'] == 'credit') {
                            echo $row['amount'];
                            $credit = $credit + $row['amount'] * 1;
                          } else {
                            echo "";
                          } ?></td>
                        <td style="border: 1px solid black;">
                          <?php $tot = $credit - $debit;
                          if ($tot == 0) {
                            echo $tot . ' <b><u>Nill</u></b>';
                          } else if ($tot > 0) {
                            echo $tot . ' <b><u>Cr</u></b>';
                          } else {
                            echo ($tot * -1) . ' <b><u>Dr</u></b>';
                          }

                          ?></td>
                      </tr>
                      <?php
                    }
                  }
                  $exe_pi = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id' AND status=1 AND pur_date>='" . $_POST['date_form'] . "' AND pur_date<= '" . $_POST['date_to'] . "'");
                  if ($exe_pi->num_rows > 0) {
                    while ($row_pi = $exe_pi->fetch_assoc()) {
                      $id_pi = $row_pi['id'];
                      $exe_pi_pro = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi'");
                      while ($row_pi_pro = $exe_pi_pro->fetch_assoc()) {
                      ?>
                        <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_pi['pur_date']; ?></td>
                          <td style="border: 1px solid black;"><?php echo $row_pi['id'] . '-PI'; ?></td>
                          <td style="border: 1px solid black;"><?php $pro_id_pur = $row_pi_pro['pro_id'];
                                                                $name_pro = $db->query("SELECT * FROM products WHERE id='$pro_id_pur'")->fetch_assoc();
                                                                echo $name_pro['pro_name'];
                                                                ?></td>
                          
                          <td style="border: 1px solid black;"><?php 
                                                                  echo $row_pi_pro['pro_qty'];
                                                                
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                echo $row_pi_pro['pro_pur_amount'];
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                                echo "";
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                                echo $tot_pro = $row_pi_pro['pro_qty'] * $row_pi_pro['pro_pur_amount'];
                                                                $credit = $credit + $tot_pro * 1;

                                                                ?></td>
                          <td style="border: 1px solid black;"><?php $tot_pi = $credit - $debit;
                                                                if ($tot_pi == 0) {
                                                                  echo $tot_pi . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_pi > 0) {
                                                                  echo $tot_pi . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_pi * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      <?php
                      }
                      if(($row_pi['carrier']*1)>0)
                      {
                      	?>
                      	                 <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_pi['pur_date']; ?></td>
                          <td style="border: 1px solid black;"><?php echo $row_pi['id'] . '-PI'; ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Rent Against This Invoice</b>';
                                                                ?></td>
                          
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                echo '-';
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                                echo "";
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                                echo $row_pi['carrier'];
                                                                $credit = $credit+$row_pi['carrier'];

                                                                ?></td>
                          <td style="border: 1px solid black;"><?php $tot_pi = $credit - $debit;
                                                                if ($tot_pi == 0) {
                                                                  echo $tot_pi . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_pi > 0) {
                                                                  echo $tot_pi . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_pi * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      	<?php 


                      }
                                        if(($row_pi['discount']*1)>0)
                      {
                      	?>
                      	                 <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_pi['pur_date']; ?></td>
                          <td style="border: 1px solid black;"><?php echo $row_pi['id'] . '-PI'; ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Discount Against This Invoice</b>';
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php echo '-';
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                echo '-';
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                                echo "";
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                                echo $row_pi['discount'];
                                                                $credit = $credit-$row_pi['discount'];

                                                                ?></td>
                          <td style="border: 1px solid black;"><?php $tot_pi = $credit - $debit;
                                                                if ($tot_pi == 0) {
                                                                  echo $tot_pi . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_pi > 0) {
                                                                  echo $tot_pi . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_pi * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      	<?php 


                      }
                    }
                  }

                  $exe_si = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id' AND status=1  AND s_date>='" . $_POST['date_form'] . "' AND s_date<='" . $_POST['date_to'] . "'");
                  if ($exe_si->num_rows > 0) {
                    while ($row_si = $exe_si->fetch_assoc()) {
                      $id_si = $row_si['id'];
                      $exe_si_pro = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si'");
                      while ($row_si_pro = $exe_si_pro->fetch_assoc()) {
                      ?>
                        <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_si['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php if($row_si['inv_status']==0) {
                            echo $row_si['s_ref_num'] . '-SI (Cash Sale)';
                            }else{
                            echo $row_si['s_ref_num'] . '-SI (Credit Sale)';
                            } ?></td>
                          <td style="border: 1px solid black;"><?php $pro_id_sale = $row_si_pro['pro_id'];
                                                                $name_pro_s = $db->query("SELECT * FROM products WHERE id='$pro_id_sale'")->fetch_assoc();
                                                                echo $name_pro_s['pro_name'];
                                                                ?></td>
                         
                          <td style="border: 1px solid black;"><?php 
                                                                  echo $row_si_pro['pro_qty'];
                                                                
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                if ($row_si_pro['p_dis_per'] == 0) {
                                                                  echo $tot_pro_s = $row_si_pro['pro_sale_amount'] - $row_si_pro['p_dis_Rs'];
                                                                 
                                                                } else {
                                                                  $per_dis_spro = ($row_si_pro['pro_sale_amount'] * $row_si_pro['p_dis_per']) / 100;
                                                                  echo $tot_pro_s = $row_si_pro['pro_sale_amount'] - $per_dis_spro;
                                                                  
                                                                }
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                          if($row_si['inv_status']==1){
                                                                if ($row_si_pro['p_dis_per'] == 0) {
                                                                  echo $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $row_si_pro['p_dis_Rs']);
                                                                  $debit = $debit + $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_si_pro['pro_sale_amount'] * $row_si_pro['p_dis_per'] / 100) ;
                                                                  echo $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $per_dis_spro);
                                                                  $debit = $debit + $tot_pro_s * 1;
                                                                }
                                                        }
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;">
                            <?php
                                        if($row_si['inv_status']==0){
                                                                if ($row_si_pro['p_dis_per'] == 0) {
                                                                  echo $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $row_si_pro['p_dis_Rs']);
                                                                  //$credit= $credit+ $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_si_pro['pro_sale_amount'] * $row_si_pro['p_dis_per'] / 100) ;
                                                                  echo $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $per_dis_spro);
                                                                 // $credit = $credit + $tot_pro_s * 1;
                                                                }
                                                        }
                                                        ?>
                          </td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                <?php
                      }
                      if(($row_si['carrier']*1)>0)
                      {
                      	?>
                      	                 <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_si['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php if($row_si['inv_status']==0) {
                            echo $row_si['s_ref_num'] . '-SI (Cash Sale)';
                            }else{
                            echo $row_si['s_ref_num'] . '-SI (Credit Sale)';
                            } ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Rent Against This Invoice</b>';
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php echo '-';
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                       
                          </td>
                          <td style="border: 1px solid black;">
                              <?php
                         										 echo $row_si['carrier'];
                                                                $debit = $debit+$row_si['carrier'];
                                                                
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"></td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      	<?php 


                      }
                                        if(($row_si['discount']*1)>0)
                      {
                      	?>
                      	                 <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_si['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php if($row_si['inv_status']==0) {
                            echo $row_si['s_ref_num'] . '-SI (Cash Sale)';
                            }else{
                            echo $row_si['s_ref_num'] . '-SI (Credit Sale)';
                            } ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Discount Against This Invoice</b>';
                                                                ?></td>
                    
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                echo '-';
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                          echo $row_si['discount'];
                          if($row_si['inv_status']==1){
                            
                                                                $debit = $debit-$row_si['discount'];
                          }
                           										
                                                                
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                               
                          											echo "";
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      	<?php 


                      }
                                                              if(($row_si['advance_tot']*1)>0)
                      {
                        ?>
                                         <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_si['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php if($row_si['inv_status']==0) {
                            echo $row_si['s_ref_num'] . '-SI (Cash Sale)';
                            }else{
                            echo $row_si['s_ref_num'] . '-SI (Credit Sale)';
                            } ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Advance Against This Invoice</b>';
                                                                ?></td>
                    
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                echo '-';
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;">
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                               
                                                
                                              echo $row_si['advance_tot'];
                                              if($row_si['inv_status']!=0){
                                                                $credit = $credit+$row_si['advance_tot'];
                                              }
                                                                
                                                              
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                        <?php 


                      }
                    }
                  }
                   $exe_ri = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id' AND status=1 AND s_date>='" . $_POST['date_form'] . "' AND s_date<='" . $_POST['date_to'] . "'");
                  if ($exe_ri->num_rows > 0) {
                    while ($row_ri = $exe_ri->fetch_assoc()) {
                      $id_ri = $row_ri['id'];
                      $exe_ri_pro = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri'");
                      while ($row_ri_pro = $exe_ri_pro->fetch_assoc()) {
                      ?>
                        <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_ri['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php echo $row_ri['s_ref_num'] . '-RI'; ?></td>
                          <td style="border: 1px solid black;"><?php $pro_id_sale = $row_ri_pro['pro_id'];
                                                                $name_pro_s = $db->query("SELECT * FROM products WHERE id='$pro_id_sale'")->fetch_assoc();
                                                                echo $name_pro_s['pro_name'];
                                                                ?></td>
                         
                          <td style="border: 1px solid black;"><?php 
                                                                  echo $row_ri_pro['pro_qty'];
                                                                
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                if ($row_ri_pro['p_dis_per'] == 0) {
                                                                  echo $tot_pro_s = $row_ri_pro['pro_sale_amount'] - $row_ri_pro['p_dis_Rs'];
                                                                 
                                                                } else {
                                                                  $per_dis_spro = ($row_ri_pro['pro_sale_amount'] * $row_ri_pro['p_dis_per']) / 100;
                                                                  echo $tot_pro_s = $row_ri_pro['pro_sale_amount'] - $per_dis_spro;
                                                                  
                                                                }
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;">
                          </td>
                          <td style="border: 1px solid black;">
                              <?php
                                                                if ($row_ri_pro['p_dis_per'] == 0) {
                                                                  echo $tot_pro_s = $row_ri_pro['pro_qty'] * ($row_ri_pro['pro_sale_amount'] - $row_ri_pro['p_dis_Rs']);
                                                                  $credit = $credit + $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_ri_pro['pro_sale_amount'] * $row_ri_pro['p_dis_per'] / 100) ;
                                                                  echo $tot_pro_s = $row_ri_pro['pro_qty'] * ($row_ri_pro['pro_sale_amount'] - $per_dis_spro);
                                                                  $credit = $credit + $tot_pro_s * 1;
                                                                }

                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                <?php
                      }
                      if(($row_ri['carrier']*1)>0)
                      {
                      	?>
                      	                 <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_ri['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php echo $row_ri['s_ref_num'] . '-RI'; ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Cash Paid. Against This Invoice</b>';
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php echo '-';
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                       
                          </td>
                          <td style="border: 1px solid black;">
                              <?php
                         										 echo $row_ri['carrier'];
                                                                $credit = $credit+$row_ri['carrier'];
                                                                
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"></td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      	<?php 


                      }
                                        if(($row_ri['discount']*1)>0)
                      {
                      	?>
                      	                 <tr style="border: 1px solid black;">
                          <td style="border: 1px solid black;"><?php echo $row_ri['s_date']; ?></td>
                          <td style="border: 1px solid black;"><?php echo $row_ri['s_ref_num'] . '-RI'; ?></td>
                          <td style="border: 1px solid black;"><?php echo '<b>Discount Against This Invoice</b>';
                                                                ?></td>
                    
                          <td style="border: 1px solid black;"><?php echo '-';                                                                ?></td>
                          <td style="border: 1px solid black;"><?php
                                                                echo '-';
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                           										echo $row_ri['discount'];
                                                                $credit = $credit-$row_ri['discount'];
                                                                
                                                                ?>
                          </td>
                          <td style="border: 1px solid black;"><?php
                                                               
                          											echo "";
                                                                ?></td>
                          <td style="border: 1px solid black;"><?php $tot_si = $credit - $debit;
                                                                if ($tot_si == 0) {
                                                                  echo $tot_si . ' <b><u>Nill</u></b>';
                                                                } else if ($tot_si > 0) {
                                                                  echo $tot_si . ' <b><u>Cr</u></b>';
                                                                } else {
                                                                  echo ($tot_si * -1) . ' <b><u>Dr</u></b>';
                                                                }

                                                                ?></td>
                        </tr>
                      	<?php 


                      }
                    }
                  }
                }
                ?>



              </table>

              </tbody>

          </form>

        </div>
      </div>
    </div>


  </div>
  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black">Search Vendor</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Vendors ...." autofocus><br />
            <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                  <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Contact</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="records" style=" height:400px;overflow-y: scroll;">
                  <?php 
                  $data = '';
                  	$q = "SELECT * FROM customer_account ORDER BY id DESC";
	$exe = $db->query($q);
	$q1 = "SELECT * FROM vendor_account ORDER BY id DESC";
	$exe1 = $db->query($q1);
	$q2 = "SELECT * FROM misc_account WHERE acc_code!='40002' ORDER BY id DESC";
	$exe2 = $db->query($q2);
		$q3 = "SELECT * FROM employee_aacount ORDER BY id DESC";
	$exe3 = $db->query($q3);
	$num = 1;
	if ($exe->num_rows > 0 || $exe1->num_rows || $exe2->num_rows) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result['acc_code'] . '</td>
						
					<td style="text-align:center; color:black">' . $result['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddCustDetails(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		while ($result1 = $exe1->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result1['acc_code'] . '</td>
					
					<td style="text-align:center; color:black">' . $result1['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result1['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddVendorDetails(' . $result1['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		if ($_SESSION['acc_level'] == '1') {
			while ($result2 = $exe2->fetch_assoc()) {
				$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result2['acc_code'] . '</td>
					<td style="text-align:center; color:black">' . $result2['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result2['acc_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddMiscDetails(' . $result2['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
				$num++;
			}
		}
		
			while ($result3 = $exe3->fetch_assoc()) {
				$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result3['cust_id'] . '</td>
					<td style="text-align:center; color:black">' . $result3['cust_name'] . '</td>
					<td style="text-align:center; color:black">' . $result3['cust_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddWholeDetails(' . $result3['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
				$num++;
			}
		


	
		echo $data;
	} else {
		$data = 'No Data Found ...';
		
		echo $data;
	}
	?>
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>

  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->


  <!--  Google Maps Plugin    -->
  <!--<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>-->
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <!--<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>-->
  <!--<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>-->


  <script type="text/javascript">
    $(document).ready(function() {
    //  readRecords();




      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
      $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#pro_records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
    });

    // function readRecords() {
    //   var read = "readrecord";
    //   $.ajax({
    //     url: "backend.php",
    //     type: 'post',
    //     data: {
    //       readrecord: read
    //     },
    //     success: function(data, status) {
    //       $('#records').html(data);
    //     }

    //   });
    // }

    function AddVendorDetails(user_id) {
      var vendor_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          vendor_id: vendor_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val(data[2]);

        }

      });
    }

    function AddCustDetails(user_id) {
      var cust_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val(data[2]);



        }

      });
    }

    function AddMiscDetails(user_id) {
      var misc_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          misc_id: misc_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val('');



        }

      });
    }
     function AddWholeDetails(user_id) {
      var whole_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          whole_id: whole_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val('');



        }

      });
    }
    cal_noti();
    function cal_noti()
        {
    var cal_noti = "cal_noti";
        $.ajax({
          url: 'backend2.php',
          type: 'post',
          data: {
            cal_noti : cal_noti
          },
          success: function(data) {
              
                //  document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>

  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Search Vendor</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Code Here ...." autofocus><br />
            <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>

                <th style="text-align:center; color: black">Code</th>
                <th style="text-align:center; color: black">Name</th>
                <th style="text-align:center; color: black">Contact</th>
                <th style="text-align:center; color: black">Actions</th>
              </tr>
              <tbody id="records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>

</body>

</html>