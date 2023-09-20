<?php
include('../includes/connection.php');
extract($_POST);
if (isset($_POST['cal_noti'])) {
    $count = 0;
    $query = "SELECT id,pro_min_stk FROM products ORDER BY id DESC";
    $exe = $db->query($query);
    if ($exe->num_rows > 0) {



        while ($row = $exe->fetch_assoc()) {
            $pur_qty = 0;
            $sale_qty = 0;
            $return_qty = 0;
            $stk_qty = 0;
            $tot_qty = 0;
            $pro_id = $row['id'];
            $stk_count_query = $db->query("SELECT pro_qty FROM stk_invoices_products WHERE pro_id='$pro_id'");
            if ($stk_count_query->num_rows > 0) {

                while ($rowop = $stk_count_query->fetch_assoc()) {

                    $stk_qty = $stk_qty + $rowop['pro_qty'];
                    //$total_qty = $total_qty + $rowop['pro_qty'];

                }
            }
            $purchase_count_query = $db->query("SELECT pro_qty FROM purchase_invoices_products WHERE pro_id='$pro_id'");
            if ($purchase_count_query->num_rows > 0) {

                while ($row1 = $purchase_count_query->fetch_assoc()) {
                    //$pur_query = $db->query("SELECT * FROM purchase_invoices WHERE id= '".$row1['pur_list_id']."'")->fetch_assoc();
                    //if($pur_query['status'] == 1 )
                    //{
                    $pur_qty = $pur_qty + $row1['pro_qty'] * 1;

                    //}
                }
            }
            $sale_count_query = $db->query("SELECT pro_qty FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if ($sale_count_query->num_rows > 0) {
                while ($row2 = $sale_count_query->fetch_assoc()) {
                    // $sale_query = $db->query("SELECT * FROM sale_invoices WHERE id= '".$row2['sale_inv_id']."'")->fetch_assoc();
                    // if($sale_query['status'] == 1)
                    // {
                    $sale_qty = $sale_qty + $row2['pro_qty'] * 1;

                    //  }
                }
            }
            $return_count_query = $db->query("SELECT pro_qty FROM return_invoices_products WHERE pro_id='$pro_id'");
            if ($return_count_query->num_rows > 0) {
                while ($row3 = $return_count_query->fetch_assoc()) {
                    //$return_query = $db->query("SELECT * FROM return_invoices WHERE id= '".$row3['sale_inv_id']."'")->fetch_assoc();
                    //if($return_query['status'] == 1)
                    //{
                    $return_qty = $return_qty + $row3['pro_qty'] * 1;

                    // }
                }
            }

            $tot_qty = $stk_qty + $pur_qty - $sale_qty + $return_qty;

            if ($row['pro_min_stk'] * 1 > $tot_qty * 1) {
                $count++;
            }
        }
    }
    mysqli_close($db);
    echo $count;
} else if (isset($_POST['entry_id'])) {
    $arr = [];
    $query =  $db->query("SELECT * FROM day_book WHERE id='" . $_POST['entry_id'] . "'")->fetch_assoc();
    $arr[0] = $query['e_date'];
    $arr[1] = $query['amount'];
    $arr[2] = $query['reason'];
    mysqli_close($db);
    echo json_encode($arr);
} else if (isset($_POST['del_ent_id'])) {
    $query = $db->query("SELECT * FROM day_book WHERE id='" . $_POST['del_ent_id'] . "'")->fetch_assoc();
    if ($query['e_date'] == date("Y-m-d")) {
        if ($query['list_hint'] == 'credit') {
            $query_ob = $db->query("SELECT * FROM opening_balance ORDER BY id DESC LIMIT 1")->fetch_assoc();
            $u_closing = $query_ob['closing_balance'] - $query['amount'];
            $db->query("UPDATE opening_balance SET closing_balance='$u_closing' WHERE id='" . $query_ob['id'] . "'");
        } else {
            $query_ob = $db->query("SELECT * FROM opening_balance ORDER BY id DESC LIMIT 1")->fetch_assoc();
            $u_closing = $query_ob['closing_balance'] + $query['amount'];
            $db->query("UPDATE opening_balance SET closing_balance='$u_closing' WHERE id='" . $query_ob['id'] . "'");
        }
    }
    $db->query("DELETE FROM day_book WHERE id='" . $_POST['del_ent_id'] . "'");
    mysqli_close($db);
} else if (isset($_POST['u_entry_id']) && isset($_POST['u_entry_date']) && isset($_POST['u_entry_amount']) && isset($_POST['u_entry_reason'])) {
    $query = $db->query("SELECT * FROM day_book WHERE id='" . $_POST['u_entry_id'] . "'")->fetch_assoc();
    if ($_POST['u_entry_amount'] > $query['amount']) {
        $tot = $_POST['u_entry_amount'] - $query['amount'];
        $closing_tot = $db->query("SELECT * FROM opening_balance ORDER BY id DESC")->fetch_assoc();
        $closing_tot_bal = $closing_tot['closing_balance'] + $tot;
        $db->query("UPDATE opening_balance SET closing_balance='$closing_tot_bal' WHERE id='" . $closing_tot['id'] . "'");
    }
    if ($_POST['u_entry_amount'] < $query['amount']) {
        $tot = $query['amount'] - $_POST['u_entry_amount'];
        $closing_tot = $db->query("SELECT * FROM opening_balance ORDER BY id DESC")->fetch_assoc();
        $closing_tot_bal = $closing_tot['closing_balance'] - $tot;
        $db->query("UPDATE opening_balance SET closing_balance='$closing_tot_bal' WHERE id='" . $closing_tot['id'] . "'");
    }
    $db->query("UPDATE day_book SET e_date='" . $_POST['u_entry_date'] . "', amount='" . $_POST['u_entry_amount'] . "', reason='" . $_POST['u_entry_reason'] . "'  WHERE id='" . $_POST['u_entry_id'] . "'");
    mysqli_close($db);
} else if (isset($_POST['cat_id'])) {
    $query = $db->query("SELECT * FROM products WHERE product_type='" . $_POST['cat_id'] . "'");
    echo ($query->num_rows + 1);
}
else if (isset($_POST['confirm_outload_status1']) && isset($_POST['id']) && isset($_POST['table_name'])) {
    $data=array();
	$id1 = $_POST['id'];
	$table_name=$_POST['table_name'];
	if($table_name=='3pl') {
        if($db->query("UPDATE 3pl SET confirmation_status='1' WHERE id=$id1")) {
            $data[0]="Confirmation status change";
        } else {
            $data[0]="Confirmation status not change";
        }   
	} else if($table_name=='haulage') {
        if($db->query("UPDATE haulage SET confirmation_status='1' WHERE id=$id1")) {
            $data[0]="Confirmation status change";
        } else {
            $data[0]="Confirmation status not change";
        }   
	} else if($table_name=='direct_outload') {
        if($db->query("UPDATE direct_outload SET confirmation_status='1' WHERE id=$id1")) {
            $data[0]="Confirmation status change";
        } else {
            $data[0]="Confirmation status not change";
        }   
	}
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['order_no_1']) && isset($_POST['adder_id'])) {
    $arr = [];
    $arr_id = [];
    $data = '';
    $adder_id = $_POST['adder_id'];
    $count = 0;
    $db->query("DELETE FROM purchase_invoices_pro_list WHERE adder_id='" . $_POST['adder_id'] . "'");
    $query = $db->query("SELECT company_details,company_name,p_tax FROM purchase_order_invoices WHERE id='" . $_POST['order_no_1'] . "'")->fetch_assoc();

    $query1 = "SELECT * FROM purchase_order_invoices_products WHERE purchase_order_inv_id='" . $_POST['order_no_1'] . "'";
    $exe1 = $db->query($query1);
    if ($exe1->num_rows > 0) {
        while ($result = $exe1->fetch_assoc()) {
            $p_id = $result['pro_id'];
            $query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
            $exe2 = $db->query($query_fetch_pro);
            $result2 = $exe2->fetch_assoc();

            // purchase invoice 
            $pur_inv_query = "SELECT * FROM purchase_invoices WHERE inv_with_order=1 AND order_no='" . $_POST['order_no_1'] . "'";
            $pur_inv_data = $db->query($pur_inv_query);
            $new_qty = 0;
            $new_qty = $result['pro_qty'];
            if ($pur_inv_data->num_rows > 0) {
                while ($pur_inv_result = $pur_inv_data->fetch_assoc()) {
                    $pur_inv_id = $pur_inv_result['id'];
                    $pur_inv_pro_query = "SELECT * FROM purchase_invoices_products WHERE purchase_inv_id ='" . $pur_inv_id . "'";
                    $pur_inv_pro_data = $db->query($pur_inv_pro_query);
                    if ($pur_inv_pro_data->num_rows > 0) {
                        while ($pur_inv_pro_result = $pur_inv_pro_data->fetch_assoc()) {
                            if ($result['pro_id'] == $pur_inv_pro_result['pro_id']) {
                                global $new_qty;
                                $new_qty -= $pur_inv_pro_result['pro_qty'];
                            }
                        }
                    }
                }

                if ($new_qty <= 0) {
                } else {

                    $check = $db->query("SELECT * FROM purchase_invoices_pro_list WHERE pro_id='$p_id' AND adder_id='$adder_id'");
                    if ($check->num_rows == 0) {
                        $query_in = $db->query("INSERT INTO purchase_invoices_pro_list(pro_id,adder_id) VALUES('$p_id','$adder_id')");
                        $id = $db->query("SELECT id FROM purchase_invoices_pro_list WHERE adder_id ='$adder_id' ORDER BY id DESC LIMIT 1")->fetch_assoc();



                        $data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" onkeyup="check_qty_value(' . $count . ')" class="p_qty" name="p_qty' . $id['id'] . '" id="p_qty' . $id['id'] . '" value="'
                            . $new_qty .

                            '" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $id['id'] . ')" onclick="func1(' . $id['id'] . ')" onchange="func1(' . $id['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $id['id'] . '">' . $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $id['id'] . '">' . $new_qty * $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

                        array_push($arr_id, $id['id']);
                        $count++;
                    }
                }
            } else {

                $check = $db->query("SELECT * FROM purchase_invoices_pro_list WHERE pro_id='$p_id' AND adder_id='$adder_id'");
                if ($check->num_rows == 0) {
                    $query_in = $db->query("INSERT INTO purchase_invoices_pro_list(pro_id,adder_id) VALUES('$p_id','$adder_id')");
                    $id = $db->query("SELECT id FROM purchase_invoices_pro_list WHERE adder_id ='$adder_id' ORDER BY id DESC LIMIT 1")->fetch_assoc();



                    $data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" onkeyup="check_qty_value(' . $count . ')" class="p_qty" name="p_qty' . $id['id'] . '" id="p_qty' . $id['id'] . '" value="'
                        . $result['pro_qty'] .

                        '" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $id['id'] . ')" onclick="func1(' . $id['id'] . ')" onchange="func1(' . $id['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $id['id'] . '">' . $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $id['id'] . '">' . $result['pro_qty'] * $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

                    array_push($arr_id, $id['id']);
                    $count++;
                }
            }
        }
    }

    $arr[0] = $query['company_name'];
    $arr[1] = $query['company_details'];
    $arr[4] = $query['p_tax'];
    $arr[2] = $data;
    $arr[3] = $arr_id;

    mysqli_close($db);
    echo json_encode($arr);
} else if (isset($_POST['purchase_inv_type'])) {
    $pur_status = $_POST['purchase_inv_type'];
    $data = $db->query("SELECT * FROM purchase_invoices WHERE pur_status='" . $pur_status . "'")->num_rows;
    mysqli_close($db);
    echo json_encode($data);
} else if (isset($_POST['sale_inv_type'])) {
    $pur_status = $_POST['sale_inv_type'];
    $data = $db->query("SELECT * FROM sale_invoices WHERE pur_status='" . $pur_status . "'")->num_rows;
    mysqli_close($db);
    echo json_encode($data);
} else if (isset($_POST['order_no_2']) && isset($_POST['adder_id'])) {
    $arr = [];
    $arr_id = [];
    $data = '';
    $adder_id = $_POST['adder_id'];
    $count = 0;
    $db->query("DELETE FROM sale_invoices_pro_list WHERE adder_id='" . $_POST['adder_id'] . "'");
    $query = $db->query("SELECT company_details,company_name,p_tax FROM sale_order_invoices WHERE id='" . $_POST['order_no_2'] . "'")->fetch_assoc();

    $query1 = "SELECT * FROM sale_order_invoices_products WHERE sale_order_inv_id='" . $_POST['order_no_2'] . "'";
    $exe1 = $db->query($query1);
    if ($exe1->num_rows > 0) {
        while ($result = $exe1->fetch_assoc()) {
            $p_id = $result['pro_id'];
            $query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
            $exe2 = $db->query($query_fetch_pro);
            $result2 = $exe2->fetch_assoc();

            // purchase invoice 
            $pur_inv_query = "SELECT * FROM sale_invoices WHERE inv_with_sale=1 AND sale_no='" . $_POST['order_no_2'] . "'";
            $pur_inv_data = $db->query($pur_inv_query);
            $new_qty = 0;
            $new_qty = $result['pro_qty'];
            if ($pur_inv_data->num_rows > 0) {
                while ($pur_inv_result = $pur_inv_data->fetch_assoc()) {
                    $pur_inv_id = $pur_inv_result['id'];
                    $pur_inv_pro_query = "SELECT * FROM sale_invoices_products WHERE sale_inv_id ='" . $pur_inv_id . "'";
                    $pur_inv_pro_data = $db->query($pur_inv_pro_query);
                    if ($pur_inv_pro_data->num_rows > 0) {
                        while ($pur_inv_pro_result = $pur_inv_pro_data->fetch_assoc()) {
                            if ($result['pro_id'] == $pur_inv_pro_result['pro_id']) {
                                global $new_qty;
                                $new_qty -= $pur_inv_pro_result['pro_qty'];
                            }
                        }
                    }
                }

                if ($new_qty <= 0) {
                } else {

                    $check = $db->query("SELECT * FROM sale_invoices_pro_list WHERE pro_id='$p_id' AND adder_id='$adder_id'");
                    if ($check->num_rows == 0) {
                        $query_in = $db->query("INSERT INTO sale_invoices_pro_list(pro_id,adder_id) VALUES('$p_id','$adder_id')");
                        $id = $db->query("SELECT id FROM sale_invoices_pro_list WHERE adder_id ='$adder_id' ORDER BY id DESC LIMIT 1")->fetch_assoc();



                        $data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" onkeyup="check_qty_value(' . $count . ')" class="p_qty" name="p_qty' . $id['id'] . '" id="p_qty' . $id['id'] . '" value="'
                            . $new_qty .

                            '" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $id['id'] . ')" onclick="func1(' . $id['id'] . ')" onchange="func1(' . $id['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $id['id'] . '">' . $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $id['id'] . '">' . $new_qty * $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

                        array_push($arr_id, $id['id']);
                        $count++;
                    }
                }
            } else {

                $check = $db->query("SELECT * FROM sale_invoices_pro_list WHERE pro_id='$p_id' AND adder_id='$adder_id'");
                if ($check->num_rows == 0) {
                    $query_in = $db->query("INSERT INTO sale_invoices_pro_list(pro_id,adder_id) VALUES('$p_id','$adder_id')");
                    $id = $db->query("SELECT id FROM sale_invoices_pro_list WHERE adder_id ='$adder_id' ORDER BY id DESC LIMIT 1")->fetch_assoc();



                    $data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" onkeyup="check_qty_value(' . $count . ')" class="p_qty" name="p_qty' . $id['id'] . '" id="p_qty' . $id['id'] . '" value="'
                        . $result['pro_qty'] .

                        '" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $id['id'] . ')" onclick="func1(' . $id['id'] . ')" onchange="func1(' . $id['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $id['id'] . '">' . $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $id['id'] . '">' . $result['pro_qty'] * $result['pro_rate'] . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

                    array_push($arr_id, $id['id']);
                    $count++;
                }
            }
        }
    }

    $arr[0] = $query['company_name'];
    $arr[1] = $query['company_details'];
    $arr[4] = $query['p_tax'];
    $arr[2] = $data;
    $arr[3] = $arr_id;

    mysqli_close($db);
    echo json_encode($arr);
}




if (isset($_POST['purchase_inv_table']) && isset($_POST['adder_id'])) {
    $db->query("DELETE FROM purchase_invoices_pro_list WHERE adder_id='" . $_POST['adder_id'] . "'");
    echo 1;
}
