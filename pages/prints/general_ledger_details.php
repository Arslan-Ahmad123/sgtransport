<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>General Ledger Details</title>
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
      $date_from = $_POST['from'];
      $date_to = $_POST['to'];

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
      <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'General Ledger Report';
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
        <b>For Account: </b><?php
                            $name = $db->query("SELECT transactional_acc_name FROM transactional_account WHERE transactional_acc_code='" . $_POST['bank_account_num'] . "'")->fetch_assoc();
                            echo ucfirst(strtolower($name['transactional_acc_name'])) . ' (' . $_POST['bank_account_num'] . ')';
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
            // Cash Payment Main Query Checking Opening

            $cash_payment_m_o = $db->query("SELECT * FROM cash_payment_voucher WHERE voucher_date < '$date_from' AND cash_account_num = '" . $_POST['bank_account_num'] . "'");
            if ($cash_payment_m_o->num_rows > 0) {
              while ($cash_p_row_m_o = $cash_payment_m_o->fetch_assoc()) {
                $count_tot_m = 0;
                $cash_payment_desc_m = '';

                foreach ($db->query("SELECT SUM(voucher_payment) FROM cash_payment_voucher_data WHERE payment_voucher_id='" . $cash_p_row_m_o['id'] . "'") as $row) {
                  $count_tot_m = $count_tot_m + $row['SUM(voucher_payment)'];
                }
                $credit_amt = $credit_amt + $count_tot_m;
              }
            }
            // Cash Payment Query Opening
            $cash_payment_o = $db->query("SELECT * FROM cash_payment_voucher_data WHERE added_date <'$date_from' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
            if ($cash_payment_o->num_rows > 0) {
              while ($cash_p_row = $cash_payment_o->fetch_assoc()) {
                $debit_amt = $debit_amt + $cash_p_row['voucher_payment'];
              }
            }
            // Cash Received Main Query Opening

            $cash_payment_m_r_o = $db->query("SELECT * FROM cash_received_voucher WHERE voucher_date < '$date_from' AND cash_account_num = '" . $_POST['bank_account_num'] . "'");
            if ($cash_payment_m_r_o->num_rows > 0) {
              while ($cash_p_row_m_r = $cash_payment_m_r_o->fetch_assoc()) {
                $count_tot_m_r = 0;
                $cash_payment_desc_m_r = '';
                foreach ($db->query("SELECT SUM(voucher_payment) FROM cash_received_voucher_data WHERE payment_voucher_id='" . $cash_p_row_m_r['id'] . "'") as $row) {
                  $count_tot_m_r = $count_tot_m_r + $row['SUM(voucher_payment)'];
                }
                $debit_amt = $debit_amt + $count_tot_m_r;
              }
            }

            // Cash Received Query Opening Balance
            $cash_rec_o = $db->query("SELECT * FROM cash_received_voucher_data WHERE added_date < '$date_from' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
            if ($cash_rec_o->num_rows > 0) {
              while ($cash_r_row = $cash_rec_o->fetch_assoc()) {

                $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
              }
            }

            // Bank Received Main Query Opening Balance

            $bank_payment_m_r_o = $db->query("SELECT * FROM bank_received_voucher WHERE voucher_date < '$date_from' AND bank_account_num = '" . $_POST['bank_account_num'] . "'");
            if ($bank_payment_m_r_o->num_rows > 0) {
              while ($bank_p_row_m_r = $bank_payment_m_r_o->fetch_assoc()) {
                $count_tot_m_r = 0;
                $bank_payment_desc_m_r = '';
                foreach ($db->query("SELECT SUM(voucher_payment) FROM bank_received_voucher_data WHERE payment_voucher_id='" . $bank_p_row_m_r['id'] . "'") as $row) {
                  $count_tot_m_r = $count_tot_m_r + $row['SUM(voucher_payment)'];
                }
                $debit_amt = $debit_amt + $count_tot_m_r;
              }
            }
            // Bank Received Query Opening
            $bank_rec_o = $db->query("SELECT * FROM bank_received_voucher_data WHERE added_date < '$date_from' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
            if ($bank_rec_o->num_rows > 0) {
              while ($bank_r_row = $bank_rec_o->fetch_assoc()) {

                $credit_amt = $credit_amt + $bank_r_row['voucher_payment'];
              }
            }
            // Bank Payment Main Query Opening Balance

            $bank_payment_m_o = $db->query("SELECT * FROM bank_payment_voucher WHERE voucher_date < '$date_from' AND bank_account_num = '" . $_POST['bank_account_num'] . "'");
            if ($bank_payment_m_o->num_rows > 0) {
              while ($bank_p_row_m = $bank_payment_m_o->fetch_assoc()) {
                $count_tot_m = 0;
                $bank_payment_desc_m = '';

                foreach ($db->query("SELECT SUM(voucher_payment) FROM bank_payment_voucher_data WHERE payment_voucher_id='" . $bank_p_row_m['id'] . "'") as $row) {
                  $count_tot_m = $count_tot_m + $row['SUM(voucher_payment)'];
                }

                $credit_amt = $credit_amt + $count_tot_m;
              }
            }
            // Bank Payment Query Opening
            $bank_payment_o = $db->query("SELECT * FROM bank_payment_voucher_data WHERE added_date <'$date_from' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
            if ($bank_payment_o->num_rows > 0) {
              while ($bank_p_row = $bank_payment_o->fetch_assoc()) {

                $debit_amt = $debit_amt + $bank_p_row['voucher_payment'];
              }
            }
            // Journal Voucher Query Opening
            $journal_rec_o = $db->query("SELECT * FROM journal_entry_voucher_data WHERE added_date < '$date_from' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
            if ($journal_rec_o->num_rows > 0) {
              while ($journal_r_row = $journal_rec_o->fetch_assoc()) {

                if ($journal_r_row['voucher_payment_debit'] != 0) {

                  $debit_amt = $debit_amt + $journal_r_row['voucher_payment_debit'];
                }
                if ($journal_r_row['voucher_payment_credit']) {

                  $credit_amt = $credit_amt + $journal_r_row['voucher_payment_credit'];
                }
              }
            }
            //Credit Purchase Query Opening
            $purhcase_invoice_o = $db->query("SELECT * FROM purchase_invoices WHERE pur_status=1 AND inv_date <'$date_from' AND party_name = '" . $_POST['bank_account_num'] . "'");
            if ($purhcase_invoice_o->num_rows > 0) {

              while ($purhcase_invoice_o_row = $purhcase_invoice_o->fetch_assoc()) {
                $p_i_total = 0;
                $p_i_p = $db->query("SELECT * FROM purchase_invoices_products WHERE purchase_inv_id='" . $purhcase_invoice_o_row['id'] . "'");
                if ($p_i_p->num_rows > 0) {
                  while ($row = $p_i_p->fetch_assoc()) {
                    $p_i_total = $p_i_total + ($row['pro_qty'] * $row['pro_rate']);
                  }
                }

                if ($purhcase_invoice_o_row['tax_percentage'] > 0) {
                  $tax_amt =  $p_i_total * $purhcase_invoice_o_row['tax_percentage'] / 100;
                  $p_i_total = $p_i_total + $tax_amt;
                }
                $final_disc_amount = $p_i_total - $purhcase_invoice_o_row['discount'];
                $credit_amt = $credit_amt + $p_i_total;
              }
            }
            $purhcase_invoice_o_c = $db->query("SELECT * FROM purchase_invoices WHERE inv_date <'$date_from' AND purchase_ac='" . $_POST['bank_account_num'] . "'");
            if ($purhcase_invoice_o_c->num_rows > 0) {


              while ($purhcase_invoice_o_row_c = $purhcase_invoice_o_c->fetch_assoc()) {
                $p_i_total_c = 0;
                $p_i_p_c = $db->query("SELECT * FROM purchase_invoices_products WHERE purchase_inv_id='" . $purhcase_invoice_o_row_c['id'] . "'");
                if ($p_i_p_c->num_rows > 0) {
                  while ($row_c = $p_i_p_c->fetch_assoc()) {
                    $p_i_total_c = $p_i_total_c + ($row_c['pro_qty'] * $row_c['pro_rate']);
                  }
                }

                if ($purhcase_invoice_o_row_c['tax_percentage'] > 0) {
                  $tax_amt_c =  $p_i_total_c * $purhcase_invoice_o_row_c['tax_percentage'] / 100;
                  $p_i_total_c = $p_i_total_c + $tax_amt_c;
                }
                $final_disc_amount_c = $p_i_total_c - $purhcase_invoice_o_row_c['discount'];
                $debit_amt = $debit_amt + $final_disc_amount_c;
              }
            }
            // Cash Purchase Query Opening
            $c_purchase_invoice_o = $db->query("SELECT * FROM purchase_invoices WHERE pur_status=2 AND inv_date <'$date_from' AND party_name = '" . $_POST['bank_account_num'] . "'");
            if ($c_purchase_invoice_o->num_rows > 0) {

              while ($c_purchase_invoice_o_row = $c_purchase_invoice_o->fetch_assoc()) {
                $c_p_i_total = 0;
                $c_p_i_p = $db->query("SELECT * FROM purchase_invoices_products WHERE purchase_inv_id='" . $c_purchase_invoice_o_row['id'] . "'");
                if ($c_p_i_p->num_rows > 0) {
                  while ($c_row = $c_p_i_p->fetch_assoc()) {
                    $c_p_i_total = $c_p_i_total + ($c_row['pro_qty'] * $c_row['pro_rate']);
                  }
                }

                if ($c_purchase_invoice_o_row['tax_percentage'] > 0) {
                  $tax_amt =  $c_p_i_total * $c_purchase_invoice_o_row['tax_percentage'] / 100;
                  $c_p_i_total = $c_p_i_total + $tax_amt;
                }
                $final_disc_amount = $c_p_i_total - $c_purchase_invoice_o_row['discount'];
                $debit_amt = $debit_amt + $c_p_i_total;
              }
            }

            // Credit Sale Query Opening
            $sale_invoice_o = $db->query("SELECT * FROM sale_invoices WHERE pur_status=1 AND inv_date <'$date_from' AND party_name = '" . $_POST['bank_account_num'] . "'");
            if ($sale_invoice_o->num_rows > 0) {

              while ($sale_invoice_o_row = $sale_invoice_o->fetch_assoc()) {
                $s_i_total = 0;
                $s_i_p = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='" . $sale_invoice_o_row['id'] . "'");
                if ($s_i_p->num_rows > 0) {
                  while ($row = $s_i_p->fetch_assoc()) {
                    $s_i_total = $s_i_total + ($row['pro_qty'] * $row['pro_rate']);
                  }
                }

                if ($sale_invoice_o_row['tax_percentage'] > 0) {
                  $tax_amt =  $s_i_total * $sale_invoice_o_row['tax_percentage'] / 100;
                  $s_i_total = $s_i_total + $tax_amt;
                }
                $final_disc_amount = $s_i_total - $sale_invoice_o_row['discount'];
                $debit_amt = $debit_amt + $s_i_total;
              }
            }
            //  Cash Sale Query Opening
            $c_sale_invoice_o = $db->query("SELECT * FROM sale_invoices WHERE pur_status=2 AND inv_date <'$date_from' AND party_name = '" . $_POST['bank_account_num'] . "'");
            if ($c_sale_invoice_o->num_rows > 0) {

              while ($c_sale_invoice_o_row = $c_sale_invoice_o->fetch_assoc()) {
                $c_s_i_total = 0;
                $c_s_i_p = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='" . $c_sale_invoice_o_row['id'] . "'");
                if ($c_s_i_p->num_rows > 0) {
                  while ($c_row = $c_s_i_p->fetch_assoc()) {
                    $c_s_i_total = $c_s_i_total + ($c_row['pro_qty'] * $c_row['pro_rate']);
                  }
                }

                if ($c_sale_invoice_o_row['tax_percentage'] > 0) {
                  $tax_amt =  $c_s_i_total * $c_sale_invoice_o_row['tax_percentage'] / 100;
                  $c_s_i_total = $c_s_i_total + $tax_amt;
                }
                $final_disc_amount = $c_s_i_total - $c_sale_invoice_o_row['discount'];
                //$credit_amt = $credit_amt + $c_s_i_total;
              }
            }
            
            //Freight Inward Query Opening
            if($_POST['bank_account_num']=='4-1-1-1'){
                
                $tot_amt2=0;
             $pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at<'$date_from'");
            if($indirect_data->num_rows>0) {
                while($indirect=$indirect_data->fetch_assoc()) {
                    $tot_amt1=0;
                    $sub_list = $db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
                    if($sub_list->num_rows>0){
                        while($row_sub_list = $sub_list->fetch_assoc()){
                            
                                $goods_table = $row_sub_list['goods_table'];
                                $goods_id    = $row_sub_list['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result=='') {
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$row_sub_list['qty'])/1000;
                                }
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$row_sub_list['qty'];
                                $freight_inward=$indirect['freight_inward'];;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                $tot_amt1+=$amount1;
                        }
                    }
                }
               $tot_amt2 = $tot_amt2 + $tot_amt1;
            }
            }
            $debit_amt = $debit_amt + $tot_amt2;
            
            $tot_amt2 = 0;
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at<'$date_from'");
            if($haulage_data->num_rows>0) {
                while($haulage=$haulage_data->fetch_assoc()) {
                   
                    $tot_amt1=0;
                    $sub_list = $db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage['id']."'");
                    if($sub_list->num_rows>0){
                        while($row_sub_list = $sub_list->fetch_assoc()){
                            
                                $goods_table = $row_sub_list['goods_table'];
                                $goods_id    = $row_sub_list['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result=='') {
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$row_sub_list['qty'])/1000;
                                }
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$row_sub_list['qty'];
                                $freight_inward=$haulage['freight_inward'];;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                               $tot_amt1+=$amount1;
                        }
                    }
                }
              $tot_amt2 = $tot_amt2 + $tot_amt1;
            }
            }
            $debit_amt = $debit_amt + $tot_amt2;
            
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at<'$date_from'");
            $tot_amt2 = 0;
            if($direct_data->num_rows>0) {
                while($direct=$direct_data->fetch_assoc()) {
                   
                    $tot_amt1=0;
                    $sub_list = $db->query("SELECT * FROM do_lists WHERE do_id='".$direct['id']."'");
                    if($sub_list->num_rows>0){
                        while($row_sub_list = $sub_list->fetch_assoc()){
                                $goods_table=$row_sub_list['goods_table'];
                                $goods_id=$row_sub_list['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result=='') {
                                
                                
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                                $qty=$row_sub_list['qty'];
                                $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                                $freight_inward=28.75;
                                    $amount1=$freight_inward*$wt*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                        }
                    }
                }
              $tot_amt2 = $tot_amt2 + $tot_amt1;
            }
            }
            $debit_amt = $debit_amt + $tot_amt2;
            $return_data=$db->query("SELECT * FROM return_outload WHERE  inload !='' AND created_at<'$date_from'");
            $tot_amt3 = 0;
            if($return_data->num_rows>0){
                while($return = $return_data->fetch_assoc()){
                    $tot_amt1=0;
                
                        $ind_list=$db->query("SELECT * FROM ro_lists WHERE ro_id='".$return['id']."'");
                        if($ind_list->num_rows>0) {
                            
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $freight_inward=$return['freight_inward']??0;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                    $discount1=($amount1*30)/100;
                                    $amount1=$amount1-$discount1;
                                    $tot_amt1+=$amount1;
                }
                $tot_amt3 = $tot_amt3 + $tot_amt1;
            }
            }
            }
            $debit_amt = $debit_amt + $tot_amt3;
            }
            //Freight By Market Opening Query
            if($_POST['bank_account_num']=='4-1-1-2'){
            $freight_by_market=$db->query("SELECT * FROM freight_market WHERE date<'$date_from'");
            if($freight_by_market->num_rows>0){
                while($freight_market = $freight_by_market->fetch_assoc()){
                    $debit_amt = $debit_amt + $freight_market['freight'];
                }
            }
                
            }
            //Freight Outward Opening Query
            if($_POST['bank_account_num']=="2-2-1-1"){
            $pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at<'$date_from'");
            if($indirect_data->num_rows>0) {
                while($indirect=$indirect_data->fetch_assoc()) {
                   
                        $ind_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
                            $tot_amt1=0;
                            $pallet_qty1=0;
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                    
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='3pl' AND outload_id='".$indirect["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                                $freight_outward=$indirect['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                } else {
                                }
                        }
                    }
                    $credit_amt = $credit_amt + $tot_amt1;
                }
            }
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at<'$date_from'");
            if($haulage_data->num_rows>0) {
                while($haulage=$haulage_data->fetch_assoc()) {
                    
                        $ind_list=$db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage['id']."'");
                        
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                    if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='haulage' AND outload_id='".$haulage["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                                $freight_outward=$haulage['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                } else {
                                
                                }
                        }
                        }
                    $credit_amt = $credit_amt + $tot_amt1;
                }
            }
            
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at<'$date_from'");
            if($direct_data->num_rows>0) {
                while($direct=$direct_data->fetch_assoc()) {
                  
                       $ind_list=$db->query("SELECT * FROM do_lists WHERE do_id='".$direct['id']."'");
                        $tot_amt1=0;
                        $pallet_qty1=0;
                        
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                             
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                                $freight_outward=$direct['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;  
                                }
                        }
                        }
                    $credit_amt = $credit_amt + $tot_amt1;
                }
            }
            
            
            }
            $opening_bal_acc = $db->query("SELECT * FROM opening_balances_voucher_data WHERE acc_title_id = '" . $_POST['bank_account_num'] . "'")->fetch_assoc();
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
                      if ($opening_bal_acc) {
                        if ($opening_bal_acc['voucher_payment_debit'] != 0) {
                          // echo number_format($opening_bal_acc['voucher_payment_debit']);
                          $debit_amt = $debit_amt + $opening_bal_acc['voucher_payment_debit'];
                        }
                      }
                      ?></b></strong></div>

              </td>
              <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                <div align="center"><strong><b><?php
                                                if ($opening_bal_acc) {
                                                  if ($opening_bal_acc['voucher_payment_credit'] != 0) {
                                                    // echo number_format($opening_bal_acc['voucher_payment_credit']);
                                                    $credit_amt = $credit_amt + $opening_bal_acc['voucher_payment_credit'];
                                                  }
                                                }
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

              $cash_payment_m = $db->query("SELECT * FROM cash_payment_voucher WHERE voucher_date = '$date' AND cash_account_num = '" . $_POST['bank_account_num'] . "'");
              if ($cash_payment_m->num_rows > 0) {
                while ($cash_p_row_m = $cash_payment_m->fetch_assoc()) {
                  $count_tot_m = 0;
                  $cash_payment_desc_m = '';

                  foreach ($db->query("SELECT SUM(voucher_payment) FROM cash_payment_voucher_data WHERE payment_voucher_id='" . $cash_p_row_m['id'] . "'") as $row) {
                    $count_tot_m = $count_tot_m + $row['SUM(voucher_payment)'];
                  }
                  $desc_m = $db->query("SELECT description FROM cash_payment_voucher_data WHERE payment_voucher_id='" . $cash_p_row_m['id'] . "'");
                  while ($row_desc_m = $desc_m->fetch_assoc()) {
                    $cash_payment_desc_m = $cash_payment_desc_m . $row_desc_m['description'] . ', ';
                  }
            ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row_m['voucher_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row_m['id'] . '-PV';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_payment_desc_m  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php


                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      echo number_format($count_tot_m);
                                                      $credit_amt = $credit_amt + $count_tot_m; ?></b></strong></div>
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
              // Cash Payment Query
              $cash_payment = $db->query("SELECT * FROM cash_payment_voucher_data WHERE added_date = '$date' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
              if ($cash_payment->num_rows > 0) {
                while ($cash_p_row = $cash_payment->fetch_assoc()) {
                ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row['added_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row['payment_voucher_id'] . '-PV';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row['description']  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            echo number_format($cash_p_row['voucher_payment']);
                            $debit_amt = $debit_amt + $cash_p_row['voucher_payment'];

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php ?></b></strong></div>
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
              ?>
              <?php
              // Bank Payment Main Query

              $bank_payment_m = $db->query("SELECT * FROM bank_payment_voucher WHERE voucher_date = '$date' AND bank_account_num = '" . $_POST['bank_account_num'] . "'");
              if ($bank_payment_m->num_rows > 0) {
                while ($bank_p_row_m = $bank_payment_m->fetch_assoc()) {
                  $count_tot_m = 0;
                  $bank_payment_desc_m = '';

                  foreach ($db->query("SELECT SUM(voucher_payment) FROM bank_payment_voucher_data WHERE payment_voucher_id='" . $bank_p_row_m['id'] . "'") as $row) {
                    $count_tot_m = $count_tot_m + $row['SUM(voucher_payment)'];
                  }
                  $desc_m = $db->query("SELECT description FROM bank_payment_voucher_data WHERE payment_voucher_id='" . $bank_p_row_m['id'] . "'");
                  while ($row_desc_m = $desc_m->fetch_assoc()) {
                    $bank_payment_desc_m = $bank_payment_desc_m . $row_desc_m['description'] . ', ';
                  }
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row_m['voucher_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row_m['id'] . '-BP';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_payment_desc_m  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php


                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      echo number_format($count_tot_m);
                                                      $credit_amt = $credit_amt + $count_tot_m; ?></b></strong></div>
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
              // Bank Payment Query
              $bank_payment = $db->query("SELECT * FROM bank_payment_voucher_data WHERE added_date = '$date' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
              if ($bank_payment->num_rows > 0) {
                while ($bank_p_row = $bank_payment->fetch_assoc()) {
                ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row['added_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row['payment_voucher_id'] . '-BP';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row['description']  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            echo number_format($bank_p_row['voucher_payment']);
                            $debit_amt = $debit_amt + $bank_p_row['voucher_payment'];

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php ?></b></strong></div>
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
              ?>
              <?php
              // Bank Received Main Query

              $bank_payment_m_r = $db->query("SELECT * FROM bank_received_voucher WHERE voucher_date = '$date' AND bank_account_num = '" . $_POST['bank_account_num'] . "'");
              if ($bank_payment_m_r->num_rows > 0) {
                while ($bank_p_row_m_r = $bank_payment_m_r->fetch_assoc()) {
                  $count_tot_m_r = 0;
                  $bank_payment_desc_m_r = '';
                  foreach ($db->query("SELECT SUM(voucher_payment) FROM bank_received_voucher_data WHERE payment_voucher_id='" . $bank_p_row_m_r['id'] . "'") as $row) {
                    $count_tot_m_r = $count_tot_m_r + $row['SUM(voucher_payment)'];
                  }
                  $desc_m_r = $db->query("SELECT description FROM bank_received_voucher_data WHERE payment_voucher_id='" . $bank_p_row_m_r['id'] . "'");
                  while ($row_desc_m_r = $desc_m_r->fetch_assoc()) {
                    $bank_payment_desc_m_r = $bank_payment_desc_m_r . $row_desc_m_r['description'] . ', ';
                  }
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row_m_r['voucher_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_p_row_m_r['id'] . '-BR';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_payment_desc_m_r  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            echo number_format($count_tot_m_r);
                            $debit_amt = $debit_amt + $count_tot_m_r;

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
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
              ?>
              <?php
              // Bank Received Query
              $bank_rec = $db->query("SELECT * FROM bank_received_voucher_data WHERE added_date = '$date' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
              if ($bank_rec->num_rows > 0) {
                while ($bank_r_row = $bank_rec->fetch_assoc()) {
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_r_row['added_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_r_row['payment_voucher_id'] . '-BR';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $bank_r_row['description']  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php


                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      echo number_format($bank_r_row['voucher_payment']);
                                                      $credit_amt = $credit_amt + $bank_r_row['voucher_payment'];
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
              ?>
              <?php
              // Journal Voucher Query
              $journal_rec = $db->query("SELECT * FROM journal_entry_voucher_data WHERE added_date = '$date' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
              if ($journal_rec->num_rows > 0) {
                while ($journal_r_row = $journal_rec->fetch_assoc()) {
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $journal_r_row['added_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $journal_r_row['payment_voucher_id'] . '-JV';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $journal_r_row['description']  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            if ($journal_r_row['voucher_payment_debit'] != 0) {
                              echo number_format($journal_r_row['voucher_payment_debit']);
                              $debit_amt = $debit_amt + $journal_r_row['voucher_payment_debit'];
                            }
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      if ($journal_r_row['voucher_payment_credit']) {
                                                        echo number_format($journal_r_row['voucher_payment_credit']);
                                                        $credit_amt = $credit_amt + $journal_r_row['voucher_payment_credit'];
                                                      }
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
              ?>
              <?php
              // Cash Received Main Query

              $cash_payment_m_r = $db->query("SELECT * FROM cash_received_voucher WHERE voucher_date = '$date' AND cash_account_num = '" . $_POST['bank_account_num'] . "'");
              if ($cash_payment_m_r->num_rows > 0) {
                while ($cash_p_row_m_r = $cash_payment_m_r->fetch_assoc()) {
                  $count_tot_m_r = 0;
                  $cash_payment_desc_m_r = '';
                  foreach ($db->query("SELECT SUM(voucher_payment) FROM cash_received_voucher_data WHERE payment_voucher_id='" . $cash_p_row_m_r['id'] . "'") as $row) {
                    $count_tot_m_r = $count_tot_m_r + $row['SUM(voucher_payment)'];
                  }
                  $desc_m_r = $db->query("SELECT description FROM cash_received_voucher_data WHERE payment_voucher_id='" . $cash_p_row_m_r['id'] . "'");
                  while ($row_desc_m_r = $desc_m_r->fetch_assoc()) {
                    $cash_payment_desc_m_r = $cash_payment_desc_m_r . $row_desc_m_r['description'] . ', ';
                  }
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row_m_r['voucher_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_p_row_m_r['id'] . '-RV';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_payment_desc_m_r  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            echo number_format($count_tot_m_r);
                            $debit_amt = $debit_amt + $count_tot_m_r;

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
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
              ?>

              <?php
              // Cash Received Query
              $cash_rec = $db->query("SELECT * FROM cash_received_voucher_data WHERE added_date = '$date' AND acc_title_id = '" . $_POST['bank_account_num'] . "'");
              if ($cash_rec->num_rows > 0) {
                while ($cash_r_row = $cash_rec->fetch_assoc()) {
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_r_row['added_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_r_row['payment_voucher_id'] . '-RV';  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $cash_r_row['description']  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php


                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      echo number_format($cash_r_row['voucher_payment']);
                                                      $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
              ?>
              <?php
              // Purchase Main Query
              $purchase_main_query = $db->query("SELECT * FROM purchase_invoices WHERE inv_date = '$date' AND purchase_ac = '" . $_POST['bank_account_num'] . "'");
              if ($purchase_main_query->num_rows > 0) {
                while ($purchase_main_q = $purchase_main_query->fetch_assoc()) {
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $purchase_main_q['inv_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $purchase_main_q['voucher_id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      $desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo ucfirst($desc['detail']);
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            $p_i_total_c = 0;
                            $p_i_p_c = $db->query("SELECT * FROM purchase_invoices_products WHERE purchase_inv_id='" . $purchase_main_q['id'] . "'");
                            if ($p_i_p_c->num_rows > 0) {
                              while ($row_c = $p_i_p_c->fetch_assoc()) {
                                $p_i_total_c = $p_i_total_c + ($row_c['pro_qty'] * $row_c['pro_rate']);
                              }
                            }

                            if ($purchase_main_q['tax_percentage'] > 0) {
                              $tax_amt_c =  $p_i_total_c * $purchase_main_q['tax_percentage'] / 100;
                              $p_i_total_c = $p_i_total_c + $tax_amt_c;
                            }
                            $final_disc_amount_c = $p_i_total_c - $purchase_main_q['discount'];
                            $debit_amt = $debit_amt + $final_disc_amount_c;
                            echo number_format($final_disc_amount_c);
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      // echo number_format($cash_r_row['voucher_payment']);
                                                      // $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
              ?>
              <?php
              //Freight By Market
              if($_POST['bank_account_num']=='4-1-1-2'){
                $freight_by_market=$db->query("SELECT * FROM freight_market WHERE date='$date'");
                if($freight_by_market->num_rows>0){
                    while($freight_market = $freight_by_market->fetch_assoc()){
                        ?>
                    <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $freight_market['date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'FM-'.$freight_market['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                 $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$freight_market['vehicle_num']."'")->fetch_assoc(); 
                 
                                                      echo "Frieght By Market Through Vehicle ".$v_r1["coa_detail"];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                            echo number_format($freight_market['freight']);
                     $debit_amt = $debit_amt + $freight_market['freight'];
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      // echo number_format($cash_r_row['voucher_payment']);
                                                      // $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
              ?>
              <?php
                //Freight Outward  Query
                if($_POST['bank_account_num']=="2-2-1-1"){
            $pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
            //Indirect Outward
            $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at='$date'");
            if($indirect_data->num_rows>0) {
                while($indirect=$indirect_data->fetch_assoc()) {
                    ?>
                    <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $indirect['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'IND-'.$indirect['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Indirect Outload With Builty Number ".'IND-'.$indirect['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                         $ind_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
                            $tot_amt1=0;
                            $pallet_qty1=0;
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                    
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='3pl' AND outload_id='".$indirect["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                                $freight_outward=$indirect['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                } else {
                                }
                        }
                    }
                    echo number_format($tot_amt1);
                    $credit_amt = $credit_amt + $tot_amt1;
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
            //Haluage Outward
             $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at='$date'");
            if($haulage_data->num_rows>0) {
                while($haulage=$haulage_data->fetch_assoc()) {
                    ?>
<tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $haulage['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'HO-'.$haulage['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Haulage Outload With Builty Number ".'HO-'.$haulage['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                    $ind_list=$db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage['id']."'");
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                                    if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='haulage' AND outload_id='".$haulage["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                                $freight_outward=$haulage['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                                } else {
                                
                                }
                        }
                        }
                        echo number_format($tot_amt1);
                        $credit_amt = $credit_amt + $tot_amt1;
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
            //Direct Oulloads Query
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at='$date'");
            if($direct_data->num_rows>0) {
                while($direct=$direct_data->fetch_assoc()) {
                    ?>
                    <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $direct['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'DO-'.$direct['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Haulage Outload With Builty Number ".'DO-'.$direct['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
  $ind_list=$db->query("SELECT * FROM do_lists WHERE do_id='".$direct['id']."'");
                        $tot_amt1=0;
                        $pallet_qty1=0;
                        
                        if($ind_list->num_rows>0) {
                            $tot_amt1=0;
                            $pallet_qty1=0;
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result!='') {
                                    $pallet_qty1+=$list1['qty'];
                             
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                                $freight_outward=$direct['freight_outward']??0;
                                $amount1=$freight_outward*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;  
                                }
                        }
                        }
                        echo number_format($tot_amt1);
                    $credit_amt = $credit_amt + $tot_amt1;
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
              ?>
              
              
              
              
              <?php
              // Freight Inward Query
              if($_POST['bank_account_num']=='4-1-1-1'){
                 $tot_amt2=0;
                 $pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
                 //Indirect
                 $indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at='$date'");
                 if($indirect_data->num_rows>0) {
                     while($indirect=$indirect_data->fetch_assoc()) {
                    ?>
                    <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $indirect['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'IND-'.$indirect['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Indirect Outload With Builty Number ".'IND-'.$indirect['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    $tot_amt1=0;
                    $sub_list = $db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
                    if($sub_list->num_rows>0){
                        while($row_sub_list = $sub_list->fetch_assoc()){
                            
                                $goods_table = $row_sub_list['goods_table'];
                                $goods_id    = $row_sub_list['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result=='') {
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$row_sub_list['qty'])/1000;
                                }
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$row_sub_list['qty'];
                                $freight_inward=$indirect['freight_inward'];;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                $tot_amt1+=$amount1;
                        }
                    }
                }
                echo number_format($tot_amt1);
                //$tot_amt2 = $tot_amt2 + $tot_amt1;
                $debit_amt = $debit_amt +  $tot_amt1;
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      // echo number_format($cash_r_row['voucher_payment']);
                                                      // $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
            //Haulage
            $tot_amt2 = 0;
            $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at='$date'");
            if($haulage_data->num_rows>0) {
                while($haulage=$haulage_data->fetch_assoc()) {
                    ?>
   <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $haulage['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'HO-'.$haulage['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Haulage Outload With Builty Number ".'HO-'.$haulage['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    $tot_amt1=0;
                    $sub_list = $db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage['id']."'");
                    if($sub_list->num_rows>0){
                        while($row_sub_list = $sub_list->fetch_assoc()){
                            
                                $goods_table = $row_sub_list['goods_table'];
                                $goods_id    = $row_sub_list['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result=='') {
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$row_sub_list['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$row_sub_list['qty'])/1000;
                                }
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$row_sub_list['qty'];
                                $freight_inward=$haulage['freight_inward'];;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                               $tot_amt1+=$amount1;
                        }
                    }
                }
                echo number_format($tot_amt1);
               // $tot_amt2 = $tot_amt2 + $tot_amt1;
                $debit_amt = $debit_amt +  $tot_amt1;
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      // echo number_format($cash_r_row['voucher_payment']);
                                                      // $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
                //Direct Outload
            $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at='$date'");
            $tot_amt2 = 0;
            if($direct_data->num_rows>0) {
                while($direct=$direct_data->fetch_assoc()) {
                            ?>
   <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $direct['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'DO-'.$direct['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Direct Outload With Builty Number ".'DO-'.$direct['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    $tot_amt1=0;
                    $sub_list = $db->query("SELECT * FROM do_lists WHERE do_id='".$direct['id']."'");
                    if($sub_list->num_rows>0){
                        while($row_sub_list = $sub_list->fetch_assoc()){
                                $goods_table=$row_sub_list['goods_table'];
                                $goods_id=$row_sub_list['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                if($pallet_result=='') {
                                
                                
                                
                                if(isset($goods_data['weight_kg'])) {
                                    $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wtkg'])) {
                                    $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                                } else if(isset($goods_data['wt'])) {
                                    $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                                }
                                $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                                $qty=$row_sub_list['qty'];
                                $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                                $freight_inward=28.75;
                                    $amount1=$freight_inward*$wt*$qty;
                                $amount1=number_format($amount1, 2, '.', "");
                                $tot_amt1+=$amount1;
                        }
                    }
                }
              //$tot_amt2 = $tot_amt2 + $tot_amt1;
                echo number_format($tot_amt1);
                //$tot_amt2 = $tot_amt2 + $tot_amt1;
                $debit_amt = $debit_amt +  $tot_amt1;
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      // echo number_format($cash_r_row['voucher_payment']);
                                                      // $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
            //Return Outload
        $return_data=$db->query("SELECT * FROM return_outload WHERE  inload !='' AND created_at='$date'");
            $tot_amt3 = 0;
            if($return_data->num_rows>0){
                while($return = $return_data->fetch_assoc()){
                    ?>
             <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $return['created_at'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo 'RO-'.$return['id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      //$desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo "Return Outload With Builty Number ".'RO-'.$return['id'];
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php
                    $tot_amt1=0;
                
                        $ind_list=$db->query("SELECT * FROM ro_lists WHERE ro_id='".$return['id']."'");
                        if($ind_list->num_rows>0) {
                            
                            while($list1=$ind_list->fetch_assoc()) {
                                $goods_table=$list1['goods_table'];
                                $goods_id=$list1['goods_id'];
                                $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                                $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                                $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                                $qty=$list1['qty'];
                                $freight_inward=$return['freight_inward']??0;
                                    $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                                    $discount1=($amount1*30)/100;
                                    $amount1=$amount1-$discount1;
                                    $tot_amt1+=$amount1;
                }
                
            }
              //$tot_amt2 = $tot_amt2 + $tot_amt1;
                echo number_format($tot_amt1);
                //$tot_amt3 = $tot_amt3 + $tot_amt1;
                $debit_amt = $debit_amt +  $tot_amt1;
                            
                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      // echo number_format($cash_r_row['voucher_payment']);
                                                      // $credit_amt = $credit_amt + $cash_r_row['voucher_payment'];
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
           // $debit_amt = $debit_amt + $tot_amt3;

              }
              ?>
              <?php
              // Cash Purchase Query
              $purchase_main_query = $db->query("SELECT * FROM purchase_invoices WHERE inv_date = '$date' AND party_name = '" . $_POST['bank_account_num'] . "'");
              if ($purchase_main_query->num_rows > 0) {
                while ($purchase_main_q = $purchase_main_query->fetch_assoc()) {
              ?>
                  <tr>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $purchase_main_q['inv_date'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php echo $purchase_main_q['voucher_id'];  ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      $desc = $db->query("SELECT detail,name FROM suppliers WHERE code='" . $purchase_main_q['party_name'] . "'")->fetch_assoc();
                                                      echo ucfirst($desc['detail']);
                                                      ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b>
                            <?php

                            ?></b></strong></div>
                    </td>
                    <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                      <div align="center"><strong><b><?php
                                                      $p_i_total_c = 0;
                                                      $p_i_p_c = $db->query("SELECT * FROM purchase_invoices_products WHERE purchase_inv_id='" . $purchase_main_q['id'] . "'");
                                                      if ($p_i_p_c->num_rows > 0) {
                                                        while ($row_c = $p_i_p_c->fetch_assoc()) {
                                                          $p_i_total_c = $p_i_total_c + ($row_c['pro_qty'] * $row_c['pro_rate']);
                                                        }
                                                      }

                                                      if ($purchase_main_q['tax_percentage'] > 0) {
                                                        $tax_amt_c =  $p_i_total_c * $purchase_main_q['tax_percentage'] / 100;
                                                        $p_i_total_c = $p_i_total_c + $tax_amt_c;
                                                      }
                                                      $final_disc_amount_c = $p_i_total_c - $purchase_main_q['discount'];
                                                      $credit_amt = $credit_amt + $final_disc_amount_c;
                                                      echo number_format($final_disc_amount_c);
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