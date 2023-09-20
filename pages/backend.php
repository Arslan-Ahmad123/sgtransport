<?php
include '../includes/connection.php';
session_start();
extract($_POST);
$val_qty = 0;
if (isset($_POST['pro_cat']) && isset($_POST['pro_code']) && isset($_POST['pro_name']) && isset($_POST['pro_unit']) && isset($_POST['pro_pur_rate']) && isset($_POST['pro_sale_rate']) && isset($_POST['pro_depart']) && isset($_POST['pro_item_class']) && isset($_POST['pro_min_stk'])) {


	$pro_cat = $_POST['pro_cat'];
	$pro_code = $_POST['pro_code'];
	$pro_name = $_POST['pro_name'];
	$pro_unit = $_POST['pro_unit'];
	$pro_pur_rate = $_POST['pro_pur_rate'];
	$pro_sale_rate = $_POST['pro_sale_rate'];
	$pro_depart = $_POST['pro_depart'];
	$pro_item_class = $_POST['pro_item_class'];
	$pro_min_stk = $_POST['pro_min_stk'];
	$query = "INSERT INTO products(pro_cat,pro_code,pro_name,pro_unit,pro_pur_rate,pro_sale_rate,pro_depart,pro_item_class,pro_min_stk) VALUES('$pro_cat','$pro_code','$pro_name','$pro_unit','$pro_pur_rate','$pro_sale_rate','$pro_depart','$pro_item_class','$pro_min_stk')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_cat_m'])) {
	$pro_cat_m = $_POST['pro_cat_m'];
	$query = "INSERT INTO product_categories(category_name) VALUES('$pro_cat_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_unit_m'])) {
	$pro_cat_m = $_POST['pro_unit_m'];
	$query = "INSERT INTO product_unit(product_unit) VALUES('$pro_unit_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['add_type'])) {
	$add_type = $_POST['add_type'];
	$query = "INSERT INTO customer_type(cust_type) VALUES('$add_type')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['add_type1'])) {
	$add_type = $_POST['add_type1'];
	$query = "INSERT INTO vendor_type(cust_type) VALUES('$add_type')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['add_area'])) {
	$add_area = $_POST['add_area'];
	$query = "INSERT INTO customer_area(cust_area) VALUES('$add_area')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['add_area1'])) {
	$add_area = $_POST['add_area1'];
	$query = "INSERT INTO vendor_area(cust_area) VALUES('$add_area')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_dep_m'])) {
	$pro_dep_m = $_POST['pro_dep_m'];
	$query = "INSERT INTO product_deparment(product_deparment) VALUES('$pro_dep_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
else if (isset($_POST['delete_item']) && isset($_POST['id']) && isset($_POST['table_name'])) {
	$id = $_POST['id'];
	$table_name = $_POST['table_name'];
	$db->query("UPDATE $table_name SET delete_status='1' WHERE id='$id'");
	$msg="item deleted";
	json_encode($msg);
}
else if (isset($_POST['delete_item']) && isset($_POST['id']) && isset($_POST['token_table_name'])) {
	$id = $_POST['id'];
	$table_name = $_POST['token_table_name'];
	$db->query("UPDATE $table_name SET token_delete_status='1' WHERE id='$id'");
	$v_r=$db->query("SELECT * FROM $table_name where id='$id'")->fetch_assoc();
	$v_coa=$v_r['coa_num'];
	$db->query("UPDATE vehicle_token_tax SET delete_status='1' WHERE v_coa='$v_coa'");
	$msg="item deleted";
	json_encode($msg);
}
else if (isset($_POST['delete_item']) && isset($_POST['id']) && isset($_POST['fitness_table_name'])) {
	$id = $_POST['id'];
	$table_name = $_POST['fitness_table_name'];
	$db->query("UPDATE $table_name SET fitness_delete_status='1' WHERE id='$id'");
	$v_r=$db->query("SELECT * FROM $table_name where id='$id'")->fetch_assoc();
	$v_coa=$v_r['coa_num'];
	$db->query("UPDATE vehicle_fitness_c SET delete_status='1' WHERE v_coa='$v_coa'");
	$msg="item deleted";
	json_encode($msg);
}
else if (isset($_POST['delete_item']) && isset($_POST['id']) && isset($_POST['rp_table_name'])) {
	$id = $_POST['id'];
	$table_name = $_POST['rp_table_name'];
	$db->query("UPDATE $table_name SET rp_delete_status='1' WHERE id='$id'");
	$v_r=$db->query("SELECT * FROM $table_name where id='$id'")->fetch_assoc();
	$v_coa=$v_r['coa_num'];
	$db->query("UPDATE vehicle_route_permit SET delete_status='1' WHERE v_coa='$v_coa'");
	$msg="item deleted";
	json_encode($msg);
}
else if (isset($_POST['delete_item']) && isset($_POST['id']) && isset($_POST['et_table_name'])) {
	$id = $_POST['id'];
	$table_name = $_POST['et_table_name'];
	$db->query("UPDATE $table_name SET et_delete_status='1' WHERE id='$id'");
	$v_r=$db->query("SELECT * FROM $table_name where id='$id'")->fetch_assoc();
	$v_coa=$v_r['coa_num'];
	$db->query("UPDATE vehicle_emission_test SET delete_status='1' WHERE v_coa='$v_coa'");
	$msg="item deleted";
	json_encode($msg);
}
else if (isset($_POST['emp_id']) && isset($_POST['change_emp_status'])) {
	$id = $_POST['emp_id'];
	$emp_data=$db->query("SELECT emp_status FROM employee WHERE id='$id'")->fetch_assoc();
	if($emp_data['emp_status']==1) {
	    $db->query("UPDATE employee SET emp_status=2 WHERE id='$id'");
	} else if($emp_data['emp_status']==2) {
	    $db->query("UPDATE employee SET emp_status=1 WHERE id='$id'");
	}
	$msg="status change";
	json_encode($msg);
}
else if (isset($_POST['delete_oi']) && isset($_POST['oi_id1'])) {
	$id = $_POST['oi_id1'];
    $db->query("UPDATE overtime set active_status='2' WHERE id='$id'");
    // $db->query("DELETE from overtime_list WHERE ot_id='$id'");
	$msg="delete other incentive";
	echo json_encode($msg);
}
else if (isset($_POST['delete_advances']) && isset($_POST['advances_id1'])) {
	$id = $_POST['advances_id1'];
    $db->query("UPDATE advance SET active_status='2' WHERE id='$id'");
    // $db->query("DELETE from advance_lists WHERE adv_id='$id'");
	$msg="delete Advances";
	echo json_encode($msg);
}
else if (isset($_POST['delete_adv_deduction']) && isset($_POST['adv_deduction_id1'])) {
	$id = $_POST['adv_deduction_id1'];
    $db->query("UPDATE advance_return SET active_status='2' WHERE id='$id'");
    // $db->query("DELETE from advance_return_lists WHERE ar_id='$id'");
	$msg="delete Advance Deduction";
	echo json_encode($msg);
}
else if (isset($_POST['change_v_r_status']) && isset($_POST['id'])) {
	$id = $_POST['id'];
    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE id='$id'")->fetch_assoc();
    if($v_r['v_status']==1) {
    $db->query("UPDATE vehicle_registration SET v_status='2' WHERE id='$id'");
    } else {
    $db->query("UPDATE vehicle_registration SET v_status='1' WHERE id='$id'");
    }
    // $db->query("DELETE from advance_return_lists WHERE ar_id='$id'");
	$msg="status change of vehicle id. ".$id;
	echo json_encode($msg);
}
else if (isset($_POST['checkmobilenumber']) && isset($_POST['value1'])) {
	$mobile = $_POST['value1'];
    $employee=$db->query("SELECT * FROM employee WHERE mobile='$mobile'");
    // $db->query("DELETE from advance_lists WHERE adv_id='$id'");
    if($employee->num_rows>0) {
        $data['value']='1';
	    echo $data['value'];
    } else {
        $data['value']='2';
	    echo $data['value'];
    }
}
else if (isset($_POST['check_vehicle_reading']) && isset($_POST['v_coa'])) {
	$v_coa = $_POST['v_coa'];
    $rows=$db->query("SELECT * FROM vehicle_opening_reading WHERE vehicle_coa='$v_coa'")->num_rows;
    // $db->query("DELETE from advance_lists WHERE adv_id='$id'");
    if($rows>0) {
        $data['value']='1';
    } else {
        $data['value']='2';
    }
    echo json_encode($data);
}
else if (isset($_POST['check_vehicle']) && isset($_POST['station_id'])) {
    $id=$_POST['station_id'];
    $station=$db->query("SELECT * FROM odo_meter_pur WHERE station='$id'");
    $vehicles=[];
    $options='';
    if($station->num_rows>0) {
        while($row=$station->fetch_assoc()) {
            // array_push($vehicles,$row['vehicle']);
            $vehicles[]=$row['vehicle'];
            $options.='<option>'.$row['vehicle'].'</option>';
        }
    }
    $data['vehicles']=$vehicles;
    $data['options']=$options;
	echo json_encode($data);
}
else if (isset($_POST['cate_m'])) {
	$cate_m = $_POST['cate_m'];
	$query = "INSERT INTO customer_category(cust_cat) VALUES('$cate_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['cate_m1'])) {
	$cate_m = $_POST['cate_m1'];
	$query = "INSERT INTO vendor_category(cust_cat) VALUES('$cate_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_class_m'])) {
	$pro_class_m = $_POST['pro_class_m'];
	$query = "INSERT INTO product_item_class(item_class) VALUES('$pro_class_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['load_cat'])) {
	$query = "SELECT * FROM product_categories";
	$exe = $db->query($query);
	$id = "<option value =''> Select Category</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['category_name'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_category'])) {
	$query = "SELECT * FROM customer_category";
	$exe = $db->query($query);
	$id = "<option value =''> Select Category</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['cust_cat'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_category1'])) {
	$query = "SELECT * FROM vendor_category";
	$exe = $db->query($query);
	$id = "<option value =''> Select Category</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['cust_cat'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_unit'])) {
	$query = "SELECT * FROM product_unit";
	$exe = $db->query($query);
	$id = "<option value =''> Select Unit</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['product_unit'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_type'])) {
	$query = "SELECT * FROM customer_type";
	$exe = $db->query($query);
	$id = "<option value =''> Select Type</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['cust_type'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_type1'])) {
	$query = "SELECT * FROM vendor_type";
	$exe = $db->query($query);
	$id = "<option value =''> Select Type</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['cust_type'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_area'])) {
	$query = "SELECT * FROM customer_area";
	$exe = $db->query($query);
	$id = "<option value =''> Select Area</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['cust_area'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_area1'])) {
	$query = "SELECT * FROM vendor_area";
	$exe = $db->query($query);
	$id = "<option value =''> Select Area</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['cust_area'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_dep'])) {
	$query = "SELECT * FROM product_deparment";
	$exe = $db->query($query);
	$id = "<option value =''> Select Department</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['product_deparment'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['load_class'])) {
	$query = "SELECT * FROM product_item_class";
	$exe = $db->query($query);
	$id = "<option value =''> Select Item Class</option>";
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$id .= '<option value =' . $result['id'] . '>' . ucfirst(strtolower($result['item_class'])) . '</option>';
		}
	}
	mysqli_close($db);
	echo $id;
} else if (isset($_POST['pro_cat_name']) && isset($_POST['pro_cat_id'])) {
	$pro_cat_name = $_POST['pro_cat_name'];
	$pro_cat_id = $_POST['pro_cat_id'];
	$query = "UPDATE product_categories SET category_name = '$pro_cat_name' WHERE id='$pro_cat_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_unit_name']) && isset($_POST['pro_unit_id'])) {
	$pro_unit_name = $_POST['pro_unit_name'];
	$pro_unit_id = $_POST['pro_unit_id'];
	$query = "UPDATE product_unit SET product_unit = '$pro_unit_name' WHERE id='$pro_unit_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['edit_type']) && isset($_POST['edit_type_name'])) {
	$edit_type = $_POST['edit_type'];
	$edit_type_name = $_POST['edit_type_name'];
	$query = "UPDATE customer_type SET cust_type = '$edit_type_name' WHERE id='$edit_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['read_pro_records_sale_1'])) {

	$data = '';
	$q = "select * from products";
	$exe = $db->query($q);
	$num = 1;
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
					<td style="text-align:center; color:black">' . $result['pro_code'] . '</td>
				
					<td style="text-align:center; color:black">' . $result['pro_name'] . '</td>
					<td style="text-align:center">
						<button onclick="add_product_in_list_sale_1(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}



		mysqli_close($db);
		echo $data;
	} else {
		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['edit_type1']) && isset($_POST['edit_type_name1'])) {
	$edit_type = $_POST['edit_type1'];
	$edit_type_name = $_POST['edit_type_name1'];
	$query = "UPDATE vendor_type SET cust_type = '$edit_type_name' WHERE id='$edit_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_dep_name']) && isset($_POST['pro_dep_id'])) {
	$pro_dep_name = $_POST['pro_dep_name'];
	$pro_dep_id = $_POST['pro_dep_id'];
	$query = "UPDATE product_deparment SET product_deparment = '$pro_dep_name' WHERE id='$pro_dep_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_class_name']) && isset($_POST['pro_class_id'])) {
	$pro_class_name = $_POST['pro_class_name'];
	$pro_class_id = $_POST['pro_class_id'];
	$query = "UPDATE product_item_class SET item_class = '$pro_class_name' WHERE id='$pro_class_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['m_edit_cate']) && isset($_POST['e_name_cate'])) {
	$m_edit_cate = $_POST['m_edit_cate'];
	$e_cate_name = $_POST['e_name_cate'];
	$query = "UPDATE customer_category SET cust_cat = '$e_cate_name' WHERE id='$m_edit_cate'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['m_edit_cate1']) && isset($_POST['e_name_cate1'])) {
	$m_edit_cate = $_POST['m_edit_cate1'];
	$e_cate_name = $_POST['e_name_cate1'];
	$query = "UPDATE vendor_category SET cust_cat = '$e_cate_name' WHERE id='$m_edit_cate'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['m_edit_area']) && isset($_POST['e_name_area'])) {
	$m_edit_area = $_POST['m_edit_area'];
	$e_name_area = $_POST['e_name_area'];
	$query = "UPDATE customer_area SET cust_area = '$e_name_area' WHERE id='$m_edit_area'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['m_edit_area1']) && isset($_POST['e_name_area1'])) {
	$m_edit_area = $_POST['m_edit_area1'];
	$e_name_area = $_POST['e_name_area1'];
	$query = "UPDATE vendor_area SET cust_area = '$e_name_area' WHERE id='$m_edit_area'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_unit_m_d'])) {
	$pro_unit_m_d = $_POST['pro_unit_m_d'];
	$query = "DELETE FROM product_unit WHERE id = '$pro_unit_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['cate_m_d'])) {
	$cate_m_d = $_POST['cate_m_d'];
	$query = "DELETE FROM customer_category WHERE id = '$cate_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['cate_m_d1'])) {
	$cate_m_d = $_POST['cate_m_d1'];
	$query = "DELETE FROM vendor_category WHERE id = '$cate_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['del_type'])) {
	$del_type = $_POST['del_type'];
	$query = "DELETE FROM customer_type WHERE id = '$del_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['del_type1'])) {
	$del_type = $_POST['del_type1'];
	$query = "DELETE FROM vendor_type WHERE id = '$del_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['add_area_del'])) {
	$add_area_del = $_POST['add_area_del'];
	$query = "DELETE FROM customer_area WHERE id = '$add_area_del'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['add_area_del1'])) {
	$add_area_del = $_POST['add_area_del1'];
	$query = "DELETE FROM vendor_area WHERE id = '$add_area_del'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_cat_m_d'])) {
	$pro_cat_m_d = $_POST['pro_cat_m_d'];
	$query = "DELETE FROM product_categories WHERE id = '$pro_cat_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_dep_m_d'])) {
	$pro_dep_m_d = $_POST['pro_dep_m_d'];
	$query = "DELETE FROM product_deparment WHERE id = '$pro_dep_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
} else if (isset($_POST['pro_class_m_d'])) {
	$pro_class_m_d = $_POST['pro_class_m_d'];
	$query = "DELETE FROM product_item_class WHERE id = '$pro_class_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {

		echo 0;
	}
} else if (isset($_POST['del_p_id'])) {
	$p_id = $_POST['del_p_id'];
	$query = "SELECT * FROM products WHERE id= '$p_id'";
	$exe = $db->query($query);
	$res = $exe->fetch_assoc();
	$res['pro_img'];
	if (unlink($res['pro_img'])) {
		$q = "DELETE FROM products WHERE id='$p_id'";
		$db->query($q);
		mysqli_close($db);
		echo 1;
	}
} else if (isset($_POST['del_c_id'])) {
	$p_id = $_POST['del_c_id'];

	$q = "DELETE FROM customer_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['del_c_id1'])) {
	$p_id = $_POST['del_c_id1'];

	$q = "DELETE FROM vendor_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['del_misc_id'])) {
	$p_id = $_POST['del_misc_id'];

	$q = "DELETE FROM misc_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['del_vendor_id'])) {
	$p_id = $_POST['del_vendor_id'];

	$q = "DELETE FROM vendor_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['del_whole_id'])) {
	$p_id = $_POST['del_whole_id'];

	$q = "DELETE FROM employee_aacount WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['inactive_p_id'])) {
	$p_id = $_POST['inactive_p_id'];
	$query = "UPDATE products SET status = 0 WHERE id= '$p_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	}
} else if (isset($_POST['active_p_id'])) {
	$p_id = $_POST['active_p_id'];
	$query = "UPDATE products SET status = 1 WHERE id= '$p_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	}
} else if (isset($_POST['value_cat'])) {
	$cat_val = $_POST['value_cat'];
	//$query="SELECT * FROM products ORDER BY id DESC LIMIT 1";
	//$exe = $db->query($query);
	// if($exe->num_rows > 0)
	// {

	//$result = $exe->fetch_assoc();
	//$id = $result['id'] * 1;
	if ($cat_val == 'Raw Material') {
		$query = "SELECT * FROM products WHERE pro_cat='$cat_val'";
		$exe = $db->query($query);
		$num_rows = $exe->num_rows;

		$id = $num_rows + 1;
		echo  'R-' . $id;
	} else if ($cat_val == 'Semi Finish') {

		$query = "SELECT * FROM products WHERE pro_cat='$cat_val'";
		$exe = $db->query($query);
		$num_rows = $exe->num_rows;

		$id = $num_rows + 1;
		echo  'S-' . $id;
	} else if ($cat_val == 'Finished Goods') {
		$query = "SELECT * FROM products WHERE pro_cat='$cat_val'";
		$exe = $db->query($query);
		$num_rows = $exe->num_rows;

		$id = $num_rows + 1;
		echo  'F-' . $id;
	}
	//}
	//      else 
	// {


	// 	if($cat_val == 'Raw Material')
	// 	{

	// 		echo  'R-1';
	// 	}
	// 	else if ($cat_val == 'Semi Finish') {

	// 		echo  'S-1';
	// 	}
	// 	else if ($cat_val == 'Finished Goods')
	// 	{

	// 		echo  'F-1';
	// 	}
	// }


} else if (isset($_POST['vendor_id'])) {
	$data = array();
	$vendor_id = $_POST['vendor_id'];
	$query = "SELECT * FROM vendor_account WHERE id = '$vendor_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	$data[0] = $result['acc_code'];
	$data[1] = $result['acc_name'];
	$data[2] = $result['acc_description'];
	$data[3] = $result['acc_mobile'];
	// $data[4] = $result['acc_description'];
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['print_status_ind1']) && isset($_POST['ind_id'])) {
    $data=array();
	$id1 = $_POST['ind_id'];
	if($db->query("UPDATE 3pl SET print_status='1' WHERE id=$id1")) {
	    $data[0]="Print status change";
	} else {
	    $data[0]="Print status not change";
	}
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['print_status_d1']) && isset($_POST['d_id'])) {
    $data=array();
	$id1 = $_POST['d_id'];
	if($db->query("UPDATE direct_outload SET print_status='1' WHERE id=$id1")) {
	    $data[0]="Print status change";
	} else {
	    $data[0]="Print status not change";
	}
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['print_status_h1']) && isset($_POST['haulage_id'])) {
    $data=array();
	$id1 = $_POST['haulage_id'];
	if($db->query("UPDATE haulage SET print_status='1' WHERE id=$id1")) {
	    $data[0]="Print status change";
	} else {
	    $data[0]="Print status not change";
	}
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['confirm_outload_status1']) && isset($_POST['id']) && isset($_POST['table_name'])) {
    $data=array();
	$id1 = $_POST['id'];
	$table_name=$_POST['table_name'];
	if($table_name=='3pl') {
        if($db->query("UPDATE 3pl SET confirmation_status='1' WHERE id='$id1'")) {
            $data[0]="Confirmation status change";
        } else {
            $data[0]="Confirmation status not change";
        }   
	}
	else if($table_name=='haulage') {
        if($db->query("UPDATE haulage SET confirmation_status='1' WHERE id='$id1'")) {
            $data[0]="Confirmation status change";
        } else {
            $data[0]="Confirmation status not change";
        }   
	} else if($table_name=='direct_outload') {
        if($db->query("UPDATE direct_outload SET confirmation_status='1' WHERE id='$id1'")) {
            $data[0]="Confirmation status change";
        } else {
            $data[0]="Confirmation status not change";
        }   
	}
    $data[1]=$id1;
    $data[2]=$table_name;
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['received_outload_status1']) && isset($_POST['id']) && isset($_POST['table_name'])) {
    $data=array();
	$id1 = $_POST['id'];
	$table_name=$_POST['table_name'];
	if($table_name=='3pl') {
        if($db->query("UPDATE 3pl SET received_status='1' WHERE id='$id1'")) {
            $data[0]="Received status change";
        } else {
            $data[0]="Received status not change";
        }   
	}
	else if($table_name=='haulage') {
        if($db->query("UPDATE haulage SET received_status='1' WHERE id='$id1'")) {
            $data[0]="Received status change";
        } else {
            $data[0]="Received status not change";
        }   
	} else if($table_name=='direct_outload') {
        if($db->query("UPDATE direct_outload SET received_status='1' WHERE id='$id1'")) {
            $data[0]="Received status change";
        } else {
            $data[0]="Received status not change";
        }   
	}
    $data[1]=$id1;
    $data[2]=$table_name;
	mysqli_close($db);
	echo json_encode($data);
}
else if (isset($_POST['cust_id'])) {
	$data = array();
	$vendor_id = $_POST['cust_id'];
	$query = "SELECT * FROM customer_account WHERE id = '$vendor_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	$data[0] = $result['acc_code'];
	$data[1] = $result['acc_name'];
	$data[2] = $result['acc_description'];
	$data[3] = $result['acc_mobile'];

	mysqli_close($db);
	echo json_encode($data);
} else if (isset($_POST['loader_id_info'])) {
	$data = array();
	$loader_id = $_POST['loader_id_info'];
	$query = "SELECT * FROM loader WHERE id = '$loader_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	$data[0] = $result['l_code'];
	$data[1] = ucfirst($result['f_name']) . ' ' . ucfirst($result['l_name']);
	mysqli_close($db);
	echo json_encode($data);
} else if (isset($_POST['misc_id'])) {
	$data = array();
	$vendor_id = $_POST['misc_id'];
	$query = "SELECT * FROM misc_account WHERE id = '$vendor_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	$data[0] = $result['acc_code'];
	$data[1] = $result['acc_name'];
	$data[2] = $result['acc_address'];
	$data[3] = $result['acc_contact'];
	//$data[2] = $result['acc_description'];
	mysqli_close($db);
	echo json_encode($data);
} else if (isset($_POST['whole_id'])) {
	$data = array();
	$whole_id = $_POST['whole_id'];
	$query = "SELECT * FROM employee_aacount WHERE id = '$whole_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	$data[0] = $result['cust_id'];
	$data[1] = $result['cust_name'];
	$data[2] = $result['cust_add'];
	$data[3] = $result['cust_contact'];
	//$data[2] = $result['acc_description'];
	mysqli_close($db);
	echo json_encode($data);
} else if (isset($_POST['search_employee_c_d'])) {
	$data = array();
	$search1 = $_POST['search_employee_c_d'];
	$query = "SELECT * FROM employee WHERE id= '$search1'";
	$exe = $db->query($query);
	if($exe->num_rows>0) {
    	$result = $exe->fetch_assoc();
    	$data[0] = 'Y';
    	$data[1] = $result['coa_num'];
    	$data[2] = $result['coa_detail'];
    	$data[3] = $result['id'];
	} else {
	    $data[0] = 'N';
	}
	mysqli_close($db);
	echo json_encode($data);
} else if (isset($_POST['readrecord'])) {

	$data = '';
	$q = "SELECT * FROM customer_account ORDER BY id DESC";
	$exe = $db->query($q);
	$q1 = "SELECT * FROM vendor_account ORDER BY id DESC";
	$exe1 = $db->query($q1);
	$q2 = "SELECT * FROM misc_account ORDER BY id DESC";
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


		mysqli_close($db);
		echo $data;
	} else {
		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['readrecord_loader'])) {

	$data = '';
	$q = "select * from loader";
	$exe = $db->query($q);

	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result['l_code'] . '</td>
					<td style="text-align:center; color:black">' . ucfirst($result['f_name']) . ' ' . ucfirst($result['l_name']) . '</td>
					<td style="text-align:center; color:black">' . $result['cnic'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="Addloader(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
		}




		mysqli_close($db);
		echo $data;
	} else {

		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['readrecord1'])) {

	$data = '';
	$q = "SELECT * FROM customer_account ORDER BY id DESC";
	$exe = $db->query($q);
	$q1 = "SELECT * FROM vendor_account ORDER BY id DESC";
	$exe1 = $db->query($q1);
	$q2 = "SELECT * FROM misc_account ORDER BY id DESC";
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
						<button style="color: white; widht:50px;" onclick="AddCustDetails1(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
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
						<button  style="color: white; widht:50px;" onclick="AddVendorDetails1(' . $result1['id'] . ')" class="btn btn-dark" data-dismiss="modal" ><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		while ($result3 = $exe3->fetch_assoc()) {
			$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result3['cust_id'] . '</td>
					<td style="text-align:center; color:black">' . $result3['cust_name'] . '</td>
					<td style="text-align:center; color:black">' . $result3['cust_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button  style="color: white; widht:50px;" onclick="AddWholeDetails1(' . $result3['id'] . ')" class="btn btn-dark" data-dismiss="modal" ><b>Add</b></button>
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
						<button style="color: white; widht:50px;" onclick="AddMiscDetails1(' . $result2['id'] . ')" class="btn btn-dark" data-dismiss="modal" ><b>Add</b></button>
					</td>
					</tr>';
				$num++;
			}
		}


		mysqli_close($db);
		echo $data;
	} else {

		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['read_pro_records'])) {

	$data = '';
	$q = "select * from products";
	$exe = $db->query($q);

	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
					<td style="text-align:center; color:black">' . $result['pro_code'] . '</td>
					<td style="text-align:center; color:black">' . $result['pro_name'] . '</td>
					<td style="text-align:center">
						<button style="color: white; widht:50px;" onclick="add_product_in_list(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
		}



		mysqli_close($db);
		echo $data;
	} else {
		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['read_cat_records'])) {

	$data = '';
	$q = "select * from product_categories";
	$exe = $db->query($q);

	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$count = $db->query("SELECT * FROM products WHERE i_cat='" . $result['id'] . "'");
			$data .= '<tr>
					<td style="text-align:center; color:black">' . $result['product_category'] . '</td>
					<td style="text-align:center; color:black">' . $count->num_rows . '</td>
					<td style="text-align:center">
						<button style="color: white; widht:50px;" onclick="add_cat_in_list(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
		}



		mysqli_close($db);
		echo $data;
	} else {
		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['read_pro_records_sale'])) {

	$data = '';
	$q = "select * from products";
	$exe = $db->query($q);

	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
					<td style="text-align:center; color:black">' . $result['pro_code'] . '</td>
					<td style="text-align:center; color:black">' . $result['pro_name'] . '</td>
					<td style="text-align:center">
						<button style="color: white; widht:50px;" onclick="add_product_in_list_sale(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
		}



		mysqli_close($db);
		echo $data;
	} else {
		$data = 'No Data Found ...';
		mysqli_close($db);
		echo $data;
	}
} else if (isset($_POST['add_product_id_return']) && isset($_POST['adder_id_pro_return'])) {
	$id = $_POST['add_product_id_return'];
	$adder_id = $_POST['adder_id_pro_return'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_pur_amount = $pro_result['pro_sale_rate'];
	$query = "INSERT INTO return_invoice_pro_list(pro_id,pro_qty,p_dis_per,p_dis_Rs,pro_sale_amount,adder_id) VALUES('$id','1','0','0','$pro_pur_amount','$adder_id')";
	$data = '';
	$total = 0;
	$arr = array();
	if ($exe = $db->query($query)) {
		$query1 = "SELECT * FROM return_invoice_pro_list WHERE adder_id ='$adder_id'";
		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {
			while ($result = $exe1->fetch_assoc()) {
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();

				if ($result['pro_qty'] == 0) {
					$val_qty = 1;
					$total = $total + ($val_qty * $result['pro_sale_amount']);
				} else {
					$val_qty = $result['pro_qty'];
					$total = $total + ($result['pro_qty'] * $result['pro_sale_amount']);
				}
				if ($result['pro_sale_amount'] == 0) {
					$pro_sale_amount = 0;
				} else {
					$pro_sale_amount = $result['pro_sale_amount'];
				}
				if ($result['p_dis_Rs'] == 0) {
					$val_dis_rs = '';
				} else {
					$val_dis_rs = $result['p_dis_Rs'];
				}
				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_return(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}


			$arr[0] = "Y";
			$arr[3] = $result2['pro_code'];
			$arr[1] = $data;
			$arr[2] = $total;
			mysqli_close($db);
			echo json_encode($arr);
		}
	} else {
		$query1 = "SELECT * FROM return_invoice_pro_list WHERE adder_id='$adder_id'";
		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {
			while ($result = $exe1->fetch_assoc()) {
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();
				//$query_unit = "SELECT * FROM product_unit WHERE id='" . $result2['pro_unit'] . "'";
				//$exe3 = $db->query($query_unit);
				//$result3 = $exe3->fetch_assoc();
				if ($result['pro_qty'] == 0) {
					$val_qty = 1;
					$total = $total + ($val_qty * $result['pro_sale_amount']);
				} else {
					$val_qty = $result['pro_qty'];
					$total = $total + ($result['pro_qty'] * $result['pro_sale_amount']);
				}
				if ($result['pro_sale_amount'] == 0) {
					$pro_sale_amount = 0;
				} else {
					$pro_sale_amount = $result['pro_sale_amount'];
				}
				if ($result['p_dis_Rs'] == 0) {
					$val_dis_rs = '';
				} else {
					$val_dis_rs = $result['p_dis_Rs'];
				}
				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_return(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}

			$arr[0] = "N";
			$arr[3] = $result2['pro_code'];
			$arr[1] = $data;
			$arr[2] = $total;
			mysqli_close($db);
			echo json_encode($arr);
		}
	}
} else if (isset($_POST['add_product_id_sale_e']) && isset($_POST['adder_id_e'])) {
	$id = $_POST['add_product_id_sale_e'];
	$adder_id = $_POST['adder_id_e'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_pur_amount = $pro_result['pro_sale_rate'];
	$checking = $db->query("SELECT * FROM sale_invoice_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO sale_invoice_pro_list(pro_id,pro_qty,p_dis_per,p_dis_Rs,pro_sale_amount,adder_id) VALUES('$id','1','0','0','$pro_pur_amount','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM sale_invoice_pro_list WHERE adder_id='$adder_id'";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				while ($result = $exe1->fetch_assoc()) {
					$p_id = $result['pro_id'];
					$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
					$exe2 = $db->query($query_fetch_pro);
					$result2 = $exe2->fetch_assoc();

					if ($result['pro_qty'] == 0) {
						$val_qty = 1;
						$total = $total + ($val_qty * $result['pro_sale_amount']);
					} else {
						$val_qty = $result['pro_qty'];
						$total = $total + ($result['pro_qty'] * $result['pro_sale_amount']);
					}
					if ($result['pro_sale_amount'] == 0) {
						$pro_sale_amount = 0;
					} else {
						$pro_sale_amount = $result['pro_sale_amount'];
					}
					if ($result['p_dis_Rs'] == 0) {
						$val_dis_rs = '';
					} else {
						$val_dis_rs = $result['p_dis_Rs'];
					}
					$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
						. $val_qty .

						'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_sale(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
				}


				$arr[0] = "Y";
				$arr[3] = $result2['pro_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {
		$query1 = "SELECT * FROM sale_invoice_pro_list WHERE adder_id = '$adder_id'";
		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {
			while ($result = $exe1->fetch_assoc()) {
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();
				//$query_unit = "SELECT * FROM product_unit WHERE id='" . $result2['pro_unit'] . "'";
				//$exe3 = $db->query($query_unit);
				//$result3 = $exe3->fetch_assoc();
				if ($result['pro_qty'] == 0) {
					$val_qty = 1;
					$total = $total + ($val_qty * $result['pro_sale_amount']);
				} else {
					$val_qty = $result['pro_qty'];
					$total = $total + ($result['pro_qty'] * $result['pro_sale_amount']);
				}
				if ($result['pro_sale_amount'] == 0) {
					$pro_sale_amount = 0;
				} else {
					$pro_sale_amount = $result['pro_sale_amount'];
				}
				if ($result['p_dis_Rs'] == 0) {
					$val_dis_rs = '';
				} else {
					$val_dis_rs = $result['p_dis_Rs'];
				}
				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_sale(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}

			$arr[0] = "N";
			$arr[3] = $result2['pro_code'];
			$arr[1] = $data;
			$arr[2] = $total;
			mysqli_close($db);
			echo json_encode($arr);
		}
	}
} else if (isset($_POST['account_id_opening_balacnes']) && isset($_POST['added_by'])) {
	$id = $_POST['account_id_opening_balacnes'];
	$adder_id = $_POST['added_by'];
	$acc_q = "SELECT id, transactional_acc_name, transactional_acc_code FROM transactional_account WHERE id = '$id'";
	$execute = $db->query($acc_q);
	$acc_result = $execute->fetch_assoc();
	$acc_name = $acc_result['transactional_acc_name'];
	$acc_code = $acc_result['transactional_acc_code'];
	$checking = $db->query("SELECT * FROM opening_balances_voucher_list WHERE account_title_id='$acc_code' AND added_by='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO opening_balances_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM opening_balances_voucher_list WHERE added_by='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$data .= '
							  <tr id="my_id' . $result['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $acc_code . '</td>
								<td style="text-align:center; border:1px solid black">' . $acc_name . '</td>
								<td style="text-align:center; border:1px solid black"><input type="text" name="description' . $result['id'] . '" id="description' . $result['id'] . '" style="border-radius:5px; border:1px solid black" required/></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment_debit' . $result['id'] . '" id="voucher_payment_debit' . $result['id'] . '" value="0" onfocus="func_price_d(' . $result['id'] . ')" onclick="func_price_d(' . $result['id'] . ')" onchange="func_price_d(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment_credit' . $result['id'] . '" id="voucher_payment_credit' . $result['id'] . '" value="0" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_data_from_list_vouchers(' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[1] = $data;
				$arr[2] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		//$arr[3] = $result2['pro_code'];
		//$arr[1] = $data;
		//$arr[2] = $total;
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['account_id_journal_voucher']) && isset($_POST['added_by'])) {
	$id = $_POST['account_id_journal_voucher'];
	$adder_id = $_POST['added_by'];
	$acc_q = "SELECT id, transactional_acc_name, transactional_acc_code FROM transactional_account WHERE id = '$id'";
	$execute = $db->query($acc_q);
	$acc_result = $execute->fetch_assoc();
	$acc_name = $acc_result['transactional_acc_name'];
	$acc_code = $acc_result['transactional_acc_code'];
	$checking = $db->query("SELECT * FROM journal_entry_voucher_list WHERE account_title_id='$acc_code' AND added_by='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO journal_entry_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM journal_entry_voucher_list WHERE added_by='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$data .= '
							  <tr id="my_id' . $result['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $acc_code . '</td>
								<td style="text-align:center; border:1px solid black">' . $acc_name . '</td>
								<td style="text-align:center; border:1px solid black"><input type="text" name="description' . $result['id'] . '" id="description' . $result['id'] . '" style="border-radius:5px; border:1px solid black" required/></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment_debit' . $result['id'] . '" id="voucher_payment_debit' . $result['id'] . '" value="0" onfocus="func_price_d(' . $result['id'] . ')" onclick="func_price_d(' . $result['id'] . ')" onchange="func_price_d(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment_credit' . $result['id'] . '" id="voucher_payment_credit' . $result['id'] . '" value="0" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_data_from_list_vouchers(' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[1] = $data;
				$arr[2] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		//$arr[3] = $result2['pro_code'];
		//$arr[1] = $data;
		//$arr[2] = $total;
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['account_id_payment_voucher']) && isset($_POST['added_by'])) {
	$id = $_POST['account_id_payment_voucher'];
	$adder_id = $_POST['added_by'];
	$acc_q = "SELECT id, transactional_acc_name, transactional_acc_code FROM transactional_account WHERE id = '$id'";
	$execute = $db->query($acc_q);
	$acc_result = $execute->fetch_assoc();
	$acc_name = $acc_result['transactional_acc_name'];
	$acc_code = $acc_result['transactional_acc_code'];
	$checking = $db->query("SELECT * FROM cash_payment_voucher_list WHERE account_title_id='$acc_code' AND added_by='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO cash_payment_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM cash_payment_voucher_list WHERE added_by='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();

				$data .= '
							  <tr id="my_id' . $result['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $acc_code . '</td>
								<td style="text-align:center; border:1px solid black">' . $acc_name . '</td>
								<td style="text-align:center; border:1px solid black"><input type="text" name="description' . $result['id'] . '" id="description' . $result['id'] . '" style="border-radius:5px; border:1px solid black" required/></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment' . $result['id'] . '" id="voucher_payment' . $result['id'] . '" value="0" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_data_from_list_vouchers(' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[1] = $data;
				$arr[2] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		//$arr[3] = $result2['pro_code'];
		//$arr[1] = $data;
		//$arr[2] = $total;
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['account_id_received_voucher']) && isset($_POST['added_by'])) {
	$id = $_POST['account_id_received_voucher'];
	$adder_id = $_POST['added_by'];
	$acc_q = "SELECT id, transactional_acc_name, transactional_acc_code FROM transactional_account WHERE id = '$id'";
	$execute = $db->query($acc_q);
	$acc_result = $execute->fetch_assoc();
	$acc_name = $acc_result['transactional_acc_name'];
	$acc_code = $acc_result['transactional_acc_code'];
	$checking = $db->query("SELECT * FROM cash_received_voucher_list WHERE added_by='$adder_id'");
	if ($checking->num_rows <= 0) {
		$query = "INSERT INTO cash_received_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM cash_received_voucher_list WHERE added_by='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();

				$data .= '
							  <tr id="my_id' . $result['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $acc_code . '</td>
								<td style="text-align:center; border:1px solid black">' . $acc_name . '</td>
								<td style="text-align:center; border:1px solid black"><input type="text" name="description' . $result['id'] . '" id="description' . $result['id'] . '" style="border-radius:5px; border:1px solid black" required/></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment' . $result['id'] . '" id="voucher_payment' . $result['id'] . '" value="0" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_data_from_list_vouchers_rec(' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[1] = $data;
				$arr[2] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['bank_payment_voucher']) && isset($_POST['added_by'])) {
	$id = $_POST['bank_payment_voucher'];
	$adder_id = $_POST['added_by'];
	$acc_q = "SELECT id, transactional_acc_name, transactional_acc_code FROM transactional_account WHERE id = '$id'";
	$execute = $db->query($acc_q);
	$acc_result = $execute->fetch_assoc();
	$acc_name = $acc_result['transactional_acc_name'];
	$acc_code = $acc_result['transactional_acc_code'];
	$checking = $db->query("SELECT * FROM bank_payment_voucher_list WHERE added_by='$adder_id'");
	if ($checking->num_rows <= 0) {
		$query = "INSERT INTO bank_payment_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM bank_payment_voucher_list WHERE added_by='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();

				$data .= '
							  <tr id="my_id' . $result['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $acc_code . '</td>
								<td style="text-align:center; border:1px solid black">' . $acc_name . '</td>
								<td style="text-align:center; border:1px solid black"><input type="text" name="description' . $result['id'] . '" id="description' . $result['id'] . '" style="border-radius:5px; border:1px solid black" required/></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment' . $result['id'] . '" id="voucher_payment' . $result['id'] . '" value="0" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_data_from_list_vouchers_bank(' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[1] = $data;
				$arr[2] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['bank_received_voucher']) && isset($_POST['added_by'])) {
	$id = $_POST['bank_received_voucher'];
	$adder_id = $_POST['added_by'];
	$acc_q = "SELECT id, transactional_acc_name, transactional_acc_code FROM transactional_account WHERE id = '$id'";
	$execute = $db->query($acc_q);
	$acc_result = $execute->fetch_assoc();
	$acc_name = $acc_result['transactional_acc_name'];
	$acc_code = $acc_result['transactional_acc_code'];
	$checking = $db->query("SELECT * FROM bank_received_voucher_list WHERE added_by='$adder_id'");
	if ($checking->num_rows <= 0) {
		$query = "INSERT INTO bank_received_voucher_list(account_title_id, added_by) VALUES('$acc_code','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM bank_received_voucher_list WHERE added_by='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();

				$data .= '
							  <tr id="my_id' . $result['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $acc_code . '</td>
								<td style="text-align:center; border:1px solid black">' . $acc_name . '</td>
								<td style="text-align:center; border:1px solid black"><input type="text" name="description' . $result['id'] . '" id="description' . $result['id'] . '" style="border-radius:5px; border:1px solid black" required/></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="voucher_payment' . $result['id'] . '" id="voucher_payment' . $result['id'] . '" value="0" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_data_from_list_vouchers_bank_rec(' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[1] = $data;
				$arr[2] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_sale']) && isset($_POST['adder_id'])) {
	$id = $_POST['add_product_id_sale'];
	$adder_id = $_POST['adder_id'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_pur_amount = $pro_result['pro_sale_rate'];
	$checking = $db->query("SELECT * FROM sale_invoice_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO sale_invoice_pro_list(pro_id,pro_qty,p_dis_per,p_dis_Rs,pro_sale_amount,adder_id) VALUES('$id','1','0','0','$pro_pur_amount','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM sale_invoice_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();

				if ($result['pro_qty'] == 0) {
					$val_qty = 1;
					$total = $total + ($val_qty * $result['pro_sale_amount']);
				} else {
					$val_qty = $result['pro_qty'];
					$total = $total + ($result['pro_qty'] * $result['pro_sale_amount']);
				}
				if ($result['pro_sale_amount'] == 0) {
					$pro_sale_amount = 0;
				} else {
					$pro_sale_amount = $result['pro_sale_amount'];
				}
				if ($result['p_dis_Rs'] == 0) {
					$val_dis_rs = '';
				} else {
					$val_dis_rs = $result['p_dis_Rs'];
				}
				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_price' . $result['id'] . '" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_sale(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[3] = $result2['pro_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		//$arr[3] = $result2['pro_code'];
		//$arr[1] = $data;
		//$arr[2] = $total;
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id'])) {
	$id = $_POST['add_product_id'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_pur_amount = $pro_result['pro_pur_rate'];
	$query = "INSERT INTO purchase_invoice_pro_list(pro_id,pro_qty,pro_pur_amount) VALUES('$id','0','$pro_pur_amount')";
	$data = '';
	$total = 0;
	$arr = array();
	if ($exe = $db->query($query)) {
		$query1 = "SELECT * FROM purchase_invoice_pro_list";

		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {
			while ($result = $exe1->fetch_assoc()) {
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();
				//$query_unit = "SELECT * FROM product_unit WHERE id='" . $result2['pro_unit'] . "'";
				//	$exe3 = $db->query($query_unit);
				//$result3 = $exe3->fetch_assoc();
				if ($result['pro_qty'] == 0) {
					$val_qty = 0;
					$total = $total + ($val_qty * $result['pro_pur_amount']);
				} else {
					$val_qty = $result['pro_qty'];
					$total = $total + ($result['pro_qty'] * $result['pro_pur_amount']);
				}


				$data .= '
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="' . $val_qty . '" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="text" id="p_price' . $result['id'] . '" value="' . $result['pro_pur_amount'] . '" style="width:100px; background-color:white; text-align:center; "  onfocus="func_price(' . $result['id'] . ')"  /></td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($result['pro_pur_amount'] * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}


			$arr[0] = "Y";
			$arr[1] = $data;
			$arr[2] = $total;
			mysqli_close($db);
			echo json_encode($arr);
		}
	} else {
		$total = 0;
		$query1 = "SELECT * FROM purchase_invoice_pro_list";
		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {
			while ($result = $exe1->fetch_assoc()) {
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();
				if ($result['pro_qty'] == 0) {
					$val_qty = 0;
					$total = $total + ($val_qty * $result['pro_pur_amount']);
				} else {
					$val_qty = $result['pro_qty'];
					$total = $total + ($result['pro_qty'] * $result['pro_pur_amount']);
				}

				$data .= '
					  <tr>
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="' . $val_qty . '" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="text" id="p_price' . $result['id'] . '" value="' . $result['pro_pur_amount'] . '" style="width:100px; background-color:white; text-align:center; "  onfocus="func_price(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($result['pro_pur_amount'] * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}

			$arr[0] = "N";
			$arr[1] = $data;
			$arr[2] = $total;
			mysqli_close($db);
			echo json_encode($arr);
		}
	}
} else if (isset($_POST['add_category_id'])) {
	$id = $_POST['add_category_id'];
	//$db->query("DELETE FROM purchase_invoice_pro_list");
	$pro_q = "SELECT * FROM products WHERE i_cat = '$id'";
	$execute = $db->query($pro_q);
	while ($pro_result = $execute->fetch_assoc()) {
		$pro_iden = $pro_result['id'];
		$pro_pur_amount = $pro_result['pro_pur_rate'];
		$query = "INSERT INTO purchase_invoice_pro_list(pro_id,pro_qty,pro_pur_amount) VALUES('$pro_iden','0','$pro_pur_amount')";

		$db->query($query);
	}
	$data = '';
	$total = 0;
	$arr = array();
	$query1 = "SELECT * FROM purchase_invoice_pro_list";

	$exe1 = $db->query($query1);
	if ($exe1->num_rows > 0) {
		while ($result = $exe1->fetch_assoc()) {
			$p_id = $result['pro_id'];
			$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
			$exe2 = $db->query($query_fetch_pro);
			$result2 = $exe2->fetch_assoc();
			//$query_unit = "SELECT * FROM product_unit WHERE id='" . $result2['pro_unit'] . "'";
			//	$exe3 = $db->query($query_unit);
			//$result3 = $exe3->fetch_assoc();
			if ($result['pro_qty'] == 0) {
				$val_qty = 0;
				$total = $total + ($val_qty * $result['pro_pur_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] * $result['pro_pur_amount']);
			}


			$data .= '
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="' . $val_qty . '" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="text" id="p_price' . $result['id'] . '" value="' . $result['pro_pur_amount'] . '" style="width:100px; text-decoration:none; background-color:white; text-align:center;"  onclick="func_price(' . $result['id'] . ')"  /></td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($result['pro_pur_amount'] * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
		}
	}
	$arr[0] = "Y";
	$arr[1] = $data;
	$arr[2] = $total;
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['read_purchase_pro_records'])) {
	$data = '';
	$val_qty = 0;
	$val_dis_per = 0;
	$val_dis_rs = 0;
	$total = 0;
	$arr = array();
	$query1 = "SELECT * FROM purchase_invoice_pro_list";
	$exe1 = $db->query($query1);
	if ($exe1->num_rows > 0) {
		while ($result = $exe1->fetch_assoc()) {
			$p_id = $result['pro_id'];
			$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
			$exe2 = $db->query($query_fetch_pro);
			$result2 = $exe2->fetch_assoc();
			//$query_unit = "SELECT * FROM product_unit WHERE id='" . $result2['pro_unit'] . "'";
			//$exe3 = $db->query($query_unit);
			//	$result3 = $exe3->fetch_assoc();
			if ($result['pro_qty'] == 0) {
				$val_qty = 0;
				$total = $total + ($val_qty * $result['pro_pur_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] * $result['pro_pur_amount']);
			}

			$data .= '
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
				. $val_qty .

				'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="text" id="p_price' . $result['id'] . '" value="' . $result['pro_pur_amount'] . '" style="width:100px; text-decoration:none; background-color:#f8f9fc; text-align:center;  border:none" readonly /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . number_format($result['pro_pur_amount'] * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
		}
	}

	$arr[0] = $data;
	$arr[1] = $total;
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['read_return_pro_records']) && isset($_POST['adder_id_return'])) {
	$data = '';
	$val_qty = 0;
	$val_dis_per = 0;
	$val_dis_rs = 0;
	$total = 0;
	$adder_id = $_POST['adder_id_return'];
	//	$query_up = "UPDATE sale_invoice_pro_list SET p_dis_per='0',p_dis_Rs='0'";
	//$db->query($query_up);
	$query1 = "SELECT * FROM return_invoice_pro_list WHERE adder_id='$adder_id'";
	$exe1 = $db->query($query1);
	if ($exe1->num_rows > 0) {
		while ($result = $exe1->fetch_assoc()) {
			$p_id = $result['pro_id'];
			$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
			$exe2 = $db->query($query_fetch_pro);
			$result2 = $exe2->fetch_assoc();
			if ($result['pro_qty'] == 0) {
				$val_qty = 1;
				$total = $total + ($val_qty * 1 * $result['pro_sale_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] * 1 * $result['pro_sale_amount']);
			}
			if ($result['pro_sale_amount'] == 0) {
				$pro_sale_amount = 0;
			} else {
				$pro_sale_amount = $result['pro_sale_amount'];
			}
			if ($result['p_dis_Rs'] == 0) {
				$val_dis_rs = '';
			} else {
				$val_dis_rs = $result['p_dis_Rs'];
			}
			$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
				. $val_qty .

				'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_return(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
		}
	}
	$arr[0] = $data;
	$arr[1] = $total;
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['read_sale_pro_records']) && isset($_POST['adder_id_read'])) {
	$data = '';
	$val_qty = 0;
	$val_dis_per = 0;
	$val_dis_rs = 0;
	$total = 0;
	$adder_id = $_POST['adder_id_read'];
	//	$query_up = "UPDATE sale_invoice_pro_list SET p_dis_per='0',p_dis_Rs='0'";
	//$db->query($query_up);
	$query1 = "SELECT * FROM sale_invoice_pro_list WHERE adder_id = '$adder_id'";
	$exe1 = $db->query($query1);
	if ($exe1->num_rows > 0) {
		while ($result = $exe1->fetch_assoc()) {
			$p_id = $result['pro_id'];
			$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
			$exe2 = $db->query($query_fetch_pro);
			$result2 = $exe2->fetch_assoc();
			//$query_unit = "SELECT * FROM product_unit WHERE id='" . $result2['pro_unit'] . "'";
			//$exe3 = $db->query($query_unit);
			//$result3 = $exe3->fetch_assoc();
			if ($result['pro_qty'] == 0) {
				$val_qty = 1;
				$total = $total + ($val_qty * 1 * $result['pro_sale_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] * 1 * $result['pro_sale_amount']);
			}
			if ($result['pro_sale_amount'] == 0) {
				$pro_sale_amount = 0;
			} else {
				$pro_sale_amount = $result['pro_sale_amount'];
			}
			if ($result['p_dis_Rs'] == 0) {
				$val_dis_rs = '';
			} else {
				$val_dis_rs = $result['p_dis_Rs'];
			}
			$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
				. $val_qty .

				'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' . $result['id'] . ')" onclick="func_price(' . $result['id'] . ')" onchange="func_price(' . $result['id'] . ')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($pro_sale_amount * $val_qty) . '</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_sale(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
		}
	}

	$arr[0] = $data;
	$arr[1] = $total;
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['list_pro_id'])) {
	$del_p_id = $_POST['list_pro_id'];
	$query = "DELETE FROM purchase_invoice_pro_list WHERE pro_id = '$del_p_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_sale']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['list_pro_id_sale'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM sale_invoice_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_stock']) && isset($_POST['adder_id'])) {
	$del_p_id = $_POST['list_pro_id_stock'];
	$adder_id = $_POST['adder_id'];
	$query = "DELETE FROM stk_pro_list WHERE pro_id = '$del_p_id' AND adder_id='$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_stock_con']) && isset($_POST['adder_id'])) {
	$del_p_id = $_POST['list_pro_id_stock_con'];
	$adder_id = $_POST['adder_id'];
	$query = "DELETE FROM stk_pro_list_con WHERE pro_id = '$del_p_id' AND adder_id='$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_pro_rec'])) {
	$del_p_id = $_POST['list_pro_id_pro_rec'];

	$query = "DELETE FROM pro_rec_pro_list WHERE pro_id = '$del_p_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_stock_adj']) && isset($_POST['adder_id'])) {
	$del_p_id = $_POST['list_pro_id_stock_adj'];
	$adder_id = $_POST['adder_id'];

	$query = "DELETE FROM stk_pro_adj_list WHERE pro_id = '$del_p_id' AND adder_id='$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_pro_adj'])) {
	$del_p_id = $_POST['list_pro_id_pro_adj'];
	$adder_id = $_SESSION['MEMBER_ID'];

	$query = "DELETE FROM pro_adj_pro_list WHERE pro_id = '$del_p_id' AND adder_id='$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_stock_issue']) && isset($_POST['adder_id'])) {
	$del_p_id = $_POST['list_pro_id_stock_issue'];
	$adder_id = $_POST['adder_id'];

	$query = "DELETE FROM stk_pro_list_issue WHERE pro_id = '$del_p_id' AND adder_id='$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_po']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['list_pro_id_po'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM purchase_order_invoices_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
} else if (isset($_POST['return_list_pro_id_po']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['return_list_pro_id_po'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM purchase_return_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
} else if (isset($_POST['return_list_pro_id_sr']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['return_list_pro_id_sr'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM sale_return_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
} else if (isset($_POST['list_pro_id_so']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['list_pro_id_so'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM sale_order_invoices_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
} else if (isset($_POST['list_pro_id_pi']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['list_pro_id_pi'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM purchase_invoices_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_sale1']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['list_pro_id_sale1'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM sale_invoices_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['voucher_id_opening_balances']) && isset($_POST['added_by_del'])) {
	$del_p_id = $_POST['voucher_id_opening_balances'];
	$adder_id = $_POST['added_by_del'];
	$query = "DELETE FROM opening_balances_voucher_list WHERE id = '$del_p_id' AND added_by = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['voucher_id_jv']) && isset($_POST['added_by_del'])) {
	$del_p_id = $_POST['voucher_id_jv'];
	$adder_id = $_POST['added_by_del'];
	$query = "DELETE FROM journal_entry_voucher_list WHERE id = '$del_p_id' AND added_by = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['voucher_id']) && isset($_POST['added_by_del'])) {
	$del_p_id = $_POST['voucher_id'];
	$adder_id = $_POST['added_by_del'];
	$query = "DELETE FROM cash_payment_voucher_list WHERE id = '$del_p_id' AND added_by = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['voucher_id_rec']) && isset($_POST['added_by_del_rec'])) {
	$del_p_id = $_POST['voucher_id_rec'];
	$adder_id = $_POST['added_by_del_rec'];
	$query = "DELETE FROM cash_received_voucher_list WHERE id = '$del_p_id' AND added_by = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['voucher_id_bank']) && isset($_POST['added_by_del_bank'])) {
	$del_p_id = $_POST['voucher_id_bank'];
	$adder_id = $_POST['added_by_del_bank'];
	$query = "DELETE FROM bank_payment_voucher_list WHERE id = '$del_p_id' AND added_by = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['voucher_id_bank_rec']) && isset($_POST['added_by_del_bank_rec'])) {
	$del_p_id = $_POST['voucher_id_bank_rec'];
	$adder_id = $_POST['added_by_del_bank_rec'];
	$query = "DELETE FROM bank_received_voucher_list WHERE id = '$del_p_id' AND added_by = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_return']) && isset($_POST['adder_id_del_return'])) {
	$del_p_id = $_POST['list_pro_id_return'];
	$adder_id = $_POST['adder_id_del_return'];
	$query = "DELETE FROM return_invoice_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['val_price']) && isset($_POST['val_id'])) {
	$val_price = $_POST['val_price'];
	$val_id = $_POST['val_id'];
	$query = "UPDATE purchase_invoice_pro_list SET pro_qty = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM purchase_invoice_pro_list";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = $result['pro_qty'] * $result['pro_pur_amount'];
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_sale']) && isset($_POST['val_id_sale']) && isset($_POST['adder_id_qty'])) {
	$val_price = $_POST['val_price_sale'];
	$val_id = $_POST['val_id_sale'];
	$adder_id = $_POST['adder_id_qty'];
	$query = "UPDATE sale_invoice_pro_list SET pro_qty = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM sale_invoice_pro_list WHERE adder_id='$adder_id'";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * 1) * ($result['pro_sale_amount'] * 1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_return']) && isset($_POST['val_id_return']) && isset($_POST['adder_id_return_qty'])) {
	$val_price = $_POST['val_price_return'];
	$val_id = $_POST['val_id_return'];
	$adder_id = $_POST['adder_id_return_qty'];
	$query = "UPDATE return_invoice_pro_list SET pro_qty = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM return_invoice_pro_list WHERE adder_id='$adder_id'";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * 1) * ($result['pro_sale_amount'] * 1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_per']) && isset($_POST['val_id_per'])) {
	$val_price = $_POST['val_price_per'];
	$val_id = $_POST['val_id_per'];
	$query = "UPDATE sale_invoice_pro_list SET p_dis_per = '$val_price', p_dis_Rs='0' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM sale_invoice_pro_list";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * $result['pro_sale_amount']) - (($result['pro_sale_amount'] * $result['pro_qty']) * $result['p_dis_per'] / 100) - $result['p_dis_Rs'];
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_rs']) && isset($_POST['val_id_rs'])) {
	$val_price = $_POST['val_price_rs'];
	$val_id = $_POST['val_id_rs'];
	$query = "UPDATE sale_invoice_pro_list SET p_dis_Rs = '$val_price', p_dis_per='0' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM sale_invoice_pro_list";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * $result['pro_sale_amount']) - (($result['pro_sale_amount'] * $result['pro_qty']) * $result['p_dis_per'] / 100) - $result['p_dis_Rs'];
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_change']) && isset($_POST['val_id_price_change']) && isset($_POST['adder_id_price'])) {
	$val_price = $_POST['val_price_change'];
	$val_id = $_POST['val_id_price_change'];
	$adder_id = $_POST['adder_id_price'];
	$query = "UPDATE sale_invoice_pro_list SET pro_sale_amount = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM sale_invoice_pro_list WHERE adder_id = '$adder_id'";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * 1) * ($result['pro_sale_amount'] * 1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_change_return']) && isset($_POST['val_id_price_change_return']) && isset($_POST['adder_id_return_price'])) {
	$val_price = $_POST['val_price_change_return'];
	$val_id = $_POST['val_id_price_change_return'];
	$adder_id = $_POST['adder_id_return_price'];
	$query = "UPDATE return_invoice_pro_list SET pro_sale_amount = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM return_invoice_pro_list WHERE adder_id = '$adder_id'";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * 1) * ($result['pro_sale_amount'] * 1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['val_price_change_pur']) && isset($_POST['val_id_price_change_pur'])) {
	$val_price = $_POST['val_price_change_pur'];
	$val_id = $_POST['val_id_price_change_pur'];
	$query = "UPDATE purchase_invoice_pro_list SET pro_pur_amount = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$total = 0;
	$q = "SELECT * FROM purchase_invoice_pro_list";
	$exec = $db->query($q);
	if ($exec->num_rows > 0) {
		while ($result = $exec->fetch_assoc()) {
			$mul = ($result['pro_qty'] * $result['pro_pur_amount']);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['code_p']) && isset($_POST['name_p']) && isset($_POST['amount_p']) && isset($_POST['reason_p']) && isset($_POST['p_date'])) {
	$code_p = $_POST['code_p'];
	$name_p = $_POST['name_p'];
	$amount_p = $_POST['amount_p'];
	$reason_p = $_POST['reason_p'];
	$p_date = $_POST['p_date'];
	$arr = array();
	if ($p_date == '') {
		$p_date = date('Y-m-d');
	}
	$query = "INSERT INTO day_book(code,amount,list_hint,e_date,name,reason) VALUE('$code_p','$amount_p','debit','$p_date','$name_p','$reason_p')";
	$db->query($query);
	$query_count = "SELECT * FROM day_book";
	$exe = $db->query($query_count);
	$arr[0] = $exe->num_rows + 1;
	$curr_date = date("Y-m-d");
	$credit = 0;
	$debit = 0;
	$total = 0;
	$query = $db->query("SELECT * FROM day_book WHERE e_date='$curr_date'");
	if ($query->num_rows > 0) {

		while ($row_1 = $query->fetch_assoc()) {
			if ($row_1['list_hint'] == 'credit') {

				$credit = $credit + $row_1['amount'];
			}
			if ($row_1['list_hint'] == 'debit') {

				$debit = $debit + $row_1['amount'];
			}
		}
	}
	$total =  $credit - $debit;

	$arr[1] = $total;


	mysqli_close($db);
	echo json_encode($arr);
}
else if (isset($_POST['department_name1']) && isset($_POST['selected_month1']) && isset($_POST['month1']) && isset($_POST['year1']) && !isset($_POST['search_employee_salary1'])) {
    $department_id=$_POST['department_name1'];
    $selected_month=$_POST['selected_month1'];
    $month1=$_POST['month1'];
    $year1=$_POST['year1'];
    $from_date=1;
    $to_date=cal_days_in_month(CAL_GREGORIAN,$month1,$year1);
    
    $employees_query=$db->query("SELECT * FROM employee WHERE department='$department_id' AND emp_status='1'");
    if($employees_query->num_rows>0) {
        while($employee=$employees_query->fetch_assoc()) {
            $emp_id=$employee['id'];
            $emp_code=$employee['coa_num'];
            // total days to absent days
            // $tot_days=$to_date-$from_date;
            // $tot_days+=1;
            $tot_days=30;
            // days variables
            $present_days=0;
            $absent_days=0;
            $leave_days=0;
            $attendance=$db->query("SELECT * FROM attendance WHERE department='$department_id' AND MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($attendance->num_rows>0) {
                while($attendance_row=$attendance->fetch_assoc()) {
                    
                    $att_id=$attendance_row['id'];
                    $att_list=$db->query("SELECT * FROM attendance_list WHERE emp_id='$emp_code' AND attendance_id='$att_id'");
                    if($att_list->num_rows>0) {
                        while($att_list_row=$att_list->fetch_assoc()) {
                            //present days
                            if($att_list_row['status']==1) {
                                $present_days+=1;
                            }
                            // absent days
                            else if($att_list_row['status']==2) {
                                $absent_days+=1;
                            }
                            // leave days
                            else if($att_list_row['status']==3) {
                                $leave_days+=1;
                            }
                        }
                    }
                }
            }
            // employee advance
            $advance_data=0;
            $advance=$db->query("SELECT * FROM advance WHERE active_status='1' AND MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($advance->num_rows>0) {
                while($advance_row=$advance->fetch_assoc()) {
                    $adv_id=$advance_row['id'];
                    $advance_list=$db->query("SELECT * FROM advance_lists WHERE title='$emp_code' AND adv_id='$adv_id'");
                    if($advance_list->num_rows>0) {
                        while($adv_list_row=$advance_list->fetch_assoc()) {
                            $advance_data+=$adv_list_row['amount'];
                        }
                    }
                }
            }
            // advance deduction
            $advance_return_data=0;
            $advance_return=$db->query("SELECT * FROM advance_return WHERE active_status='1' AND MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($advance_return->num_rows>0) {
                while($advance_return_row=$advance_return->fetch_assoc()) {
                    $adv_return_id=$advance_return_row['id'];
                    $advance_return_list=$db->query("SELECT * FROM advance_return_lists WHERE title='$emp_code' AND ar_id='$adv_return_id'");
                    if($advance_return_list->num_rows>0) {
                        while($adv_return_list_row=$advance_return_list->fetch_assoc()) {
                            $advance_return_data+=$adv_return_list_row['amount'];
                        }
                    }
                }
            }
            // other incentives
            $incentive_data=0;
            $incentive=$db->query("SELECT * FROM overtime WHERE active_status='1' AND MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($incentive->num_rows>0) {
                while($incentive_row=$incentive->fetch_assoc()) {
                    $incentive_id=$incentive_row['id'];
                    $incentive_list=$db->query("SELECT * FROM overtime_list WHERE emp_name='$emp_code' AND ot_id='$incentive_id'");
                    if($incentive_list->num_rows>0) {
                        while($incentive_list_row=$incentive_list->fetch_assoc()) {
                            $incentive_data+=$incentive_list_row['amt'];
                        }
                    }
                }
            }
            
            // per day wage
            $per_d_wage=0;
            if($employee['salary']!='') {
                $per_d_wage=round($employee['salary']/$tot_days);
            }
            // net salary
            $net_salary=0;
            $basic=0;
            if($employee['salary']) {
                $gross_salary=$employee['salary'];
                $new_per_day_wage=round($gross_salary/$tot_days);
                $basic=($present_days+$leave_days)*$new_per_day_wage;
                // $basic=($present_days+$leave_days)*$new_per_day_wage-$absent_days*$new_per_day_wage;
                // $basic=($present_days+$leave_days)*$per_d_wage-$absent_days*$per_d_wage;
                // $net_salary=
                $net_salary=round($basic+$incentive_data-$advance_return_data);
            }
            
            
            
            
            
            
            
            
            $data.="<tr>
            <td class='emp_name1'>".$employee['name']." (".$employee['coa_num'].")</td>
            <td class='t_days1'>".$tot_days."</td>
            <td class='p_days1'>".$present_days."</td>
            <td class='l_days1'>".$leave_days."</td>
            <td class='a_days1'>".$absent_days."</td>
            <td class='adv_deduction1'>".$advance_return_data."</td>
            <td class='o_incentive1'>".$incentive_data."</td>
            <td class='basic_salary1'>".$employee['salary']."</td>
            <td class='per_day_wage1'>".$new_per_day_wage."</td>
            <td class='tot_salary1'>".$basic."</td>
            <td class='net_salary1'>".$net_salary."</td>
            </tr>";
        }
        $arr[0]="Y";
        $arr[1]=$data;
        mysqli_close($db);
	    echo json_encode($arr);
    } else {
        $data="No employee data found";
        $arr[0]="N";
        $arr[1]=$data;
        mysqli_close($db);
	    echo json_encode($arr);
    }
}
else if (isset($_POST['department1']) && isset($_POST['selected_month1']) && isset($_POST['emp_name1']) && isset($_POST['t_days1']) && isset($_POST['p_days1']) && isset($_POST['l_days1']) && isset($_POST['a_days1'])  && isset($_POST['adv_deduction1']) && isset($_POST['o_incentive1']) && isset($_POST['basic_salary1']) && isset($_POST['per_day_wage1']) && isset($_POST['tot_salary1']) && isset($_POST['net_salary1'])) {
    $department_id=$_POST['department1'];
    $selected_month=$_POST['selected_month1'];
    $emp_name=$_POST['emp_name1'];
    $t_days=$_POST['t_days1'];
    $p_days=$_POST['p_days1'];
    $l_days=$_POST['l_days1'];
    $a_days=$_POST['a_days1'];
    $adv_deduction=$_POST['adv_deduction1'];
    $o_incentive=$_POST['o_incentive1'];
    $basic_salary=$_POST['basic_salary1'];
    $per_day_wage=$_POST['per_day_wage1'];
    $tot_salary=$_POST['tot_salary1'];
    $net_salary=$_POST['net_salary1'];
    $created_at=date('Y-m-d');
    $created_by=$_SESSION['MEMBER_ID'];
    $salary_row=$db->query("SELECT * FROM salary_data WHERE d_id='$department_id' AND month='$selected_month'");
    if($salary_row->num_rows>0) {
        $salary_data=$salary_row->fetch_assoc();
        $salary_id=$salary_data['id'];
        $db->query("DELETE FROM salary_data_lists WHERE sd_id='$salary_id'");
        $db->query("DELETE FROM salary_data WHERE d_id='$department_id' AND month='$selected_month'");
    }
    $db->query("INSERT INTO salary_data(d_id,month,created_at,created_by) VALUES('$department_id','$selected_month','$created_at','$created_by')");
    $salary_data1=$db->query("SELECT * FROM salary_data ORDER BY id DESC LIMIT 1")->fetch_assoc();
    $salary_id1=$salary_data1['id'];
    for($i=0;$i<count($emp_name);$i++) {
        $emp_name1=$emp_name[$i];
        $t_days1=$t_days[$i];
        $p_days1=$p_days[$i];
        $l_days1=$l_days[$i];
        $a_days1=$a_days[$i];
        $adv_deduction1=$adv_deduction[$i];
        $o_incentive1=$o_incentive[$i];
        $basic_salary1=$basic_salary[$i];
        $per_day_wage1=$per_day_wage[$i];
        $tot_salary1=$tot_salary[$i];
        $net_salary1=$net_salary[$i];
        $db->query("INSERT INTO salary_data_lists(sd_id,emp_name,t_days,p_days,l_days,a_days,adv_deduction,o_incentive,basic_salary,per_day_wage,tot_salary,net_salary) VALUES('$salary_id1','$emp_name1','$t_days1','$p_days1','$l_days1','$a_days1','$adv_deduction1','$o_incentive1','$basic_salary1','$per_day_wage1','$tot_salary1','$net_salary1')");
    }
    echo json_encode("Working");
}
else if (isset($_POST['department_name1']) && isset($_POST['selected_month1']) && isset($_POST['month1']) && isset($_POST['year1']) && isset($_POST['search_employee_salary1'])) {
    $department_id=$_POST['department_name1'];
    $selected_month=$_POST['selected_month1'];
    $month1=$_POST['month1'];
    $year1=$_POST['year1'];
    $employee_id1=$_POST['search_employee_salary1'];
    $from_date=1;
    $to_date=cal_days_in_month(CAL_GREGORIAN,$month1,$year1);
    
    $employees_query=$db->query("SELECT * FROM employee WHERE department='$department_id' AND id='$employee_id1'");
    if($employees_query->num_rows>0) {
        while($employee=$employees_query->fetch_assoc()) {
            $emp_id=$employee['id'];
            $emp_code=$employee['coa_num'];
            // total days to absent days
            // $tot_days=$to_date-$from_date;
            // $tot_days+=1;
            $tot_days=30;
            // days variables
            $present_days=0;
            $absent_days=0;
            $leave_days=0;
            $attendance=$db->query("SELECT * FROM attendance WHERE department='$department_id' AND MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($attendance->num_rows>0) {
                while($attendance_row=$attendance->fetch_assoc()) {
                    
                    $att_id=$attendance_row['id'];
                    $att_list=$db->query("SELECT * FROM attendance_list WHERE emp_id='$emp_code' AND attendance_id='$att_id'");
                    if($att_list->num_rows>0) {
                        while($att_list_row=$att_list->fetch_assoc()) {
                            //present days
                            if($att_list_row['status']==1) {
                                $present_days+=1;
                            }
                            // absent days
                            else if($att_list_row['status']==2) {
                                $absent_days+=1;
                            }
                            // leave days
                            else if($att_list_row['status']==3) {
                                $leave_days+=1;
                            }
                        }
                    }
                }
            }
            // employee advance
            $advance_data=0;
            $advance=$db->query("SELECT * FROM advance WHERE MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($advance->num_rows>0) {
                while($advance_row=$advance->fetch_assoc()) {
                    $adv_id=$advance_row['id'];
                    $advance_list=$db->query("SELECT * FROM advance_lists WHERE title='$emp_code' AND adv_id='$adv_id'");
                    if($advance_list->num_rows>0) {
                        while($adv_list_row=$advance_list->fetch_assoc()) {
                            $advance_data+=$adv_list_row['amount'];
                        }
                    }
                }
            }
            // advance deduction
            $advance_return_data=0;
            $advance_return=$db->query("SELECT * FROM advance_return WHERE MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($advance_return->num_rows>0) {
                while($advance_return_row=$advance_return->fetch_assoc()) {
                    $adv_return_id=$advance_return_row['id'];
                    $advance_return_list=$db->query("SELECT * FROM advance_return_lists WHERE title='$emp_code' AND ar_id='$adv_return_id'");
                    if($advance_return_list->num_rows>0) {
                        while($adv_return_list_row=$advance_return_list->fetch_assoc()) {
                            $advance_return_data+=$adv_return_list_row['amount'];
                        }
                    }
                }
            }
            // other incentives
            $incentive_data=0;
            $incentive=$db->query("SELECT * FROM overtime WHERE MONTH(created_at)='$selected_month' AND (DAY(created_at)>='$from_date' AND DAY(created_at)<='$to_date')");
            if($incentive->num_rows>0) {
                while($incentive_row=$incentive->fetch_assoc()) {
                    $incentive_id=$incentive_row['id'];
                    $incentive_list=$db->query("SELECT * FROM overtime_list WHERE emp_name='$emp_code' AND ot_id='$incentive_id'");
                    if($incentive_list->num_rows>0) {
                        while($incentive_list_row=$incentive_list->fetch_assoc()) {
                            $incentive_data+=$incentive_list_row['amt'];
                        }
                    }
                }
            }
            
            // per day wage
            $per_d_wage=0;
            if($employee['salary']!='') {
                $per_d_wage=round($employee['salary']/$tot_days);
            }
            // net salary
            $net_salary=0;
            $basic=0;
            if($employee['salary']) {
                $gross_salary=$employee['salary'];
                $new_per_day_wage=round($gross_salary/$tot_days);
                $basic=($present_days+$leave_days)*$new_per_day_wage;
                // $basic=($present_days+$leave_days)*$new_per_day_wage-$absent_days*$new_per_day_wage;
                // $basic=($present_days+$leave_days)*$per_d_wage-$absent_days*$per_d_wage;
                // $net_salary=
                $net_salary=round($basic+$incentive_data-$advance_return_data);
            }
            
            
            
            
            
            
            
            
            $data.="<tr>
            <td>".$employee['name']." (".$employee['coa_num'].")</td>
            <td>".$tot_days."</td>
            <td>".$present_days."</td>
            <td>".$leave_days."</td>
            <td>".$absent_days."</td>
            <td>".$advance_return_data."</td>
            <td>".$incentive_data."</td>
            <td>".$employee['salary']."</td>
            <td>".$new_per_day_wage."</td>
            <td>".$basic."</td>
            <td>".$net_salary."</td>
            </tr>";
        }
        $arr[0]="Y";
        $arr[1]=$data;
        mysqli_close($db);
	    echo json_encode($arr);
    } else {
        $data="No employee data found";
        $arr[0]="N";
        $arr[1]=$data;
        mysqli_close($db);
	    echo json_encode($arr);
    }
}

else if (isset($_POST['code_r']) && isset($_POST['name_r']) && isset($_POST['amount_r']) && isset($_POST['reason_r']) && isset($_POST['r_date'])) {
	$code_r = $_POST['code_r'];
	$name_r = $_POST['name_r'];
	$amount_r = $_POST['amount_r'];
	$reason_r = $_POST['reason_r'];
	$r_date = $_POST['r_date'];
	$arr = array();
	if ($r_date == '') {
		$r_date = date('Y-m-d');
	}
	$query = "INSERT INTO day_book(code,amount,list_hint,e_date,name,reason) VALUE('$code_r','$amount_r','credit','$r_date','$name_r','$reason_r')";
	$db->query($query);
	$query_count = "SELECT * FROM day_book";
	$exe = $db->query($query_count);
	$arr[0] = $exe->num_rows + 1;
	$curr_date = date("Y-m-d");
	$credit = 0;
	$debit = 0;
	$total = 0;
	$query = $db->query("SELECT * FROM day_book WHERE e_date='$curr_date'");
	if ($query->num_rows > 0) {

		while ($row_1 = $query->fetch_assoc()) {
			if ($row_1['list_hint'] == 'credit') {

				$credit = $credit + $row_1['amount'];
			}
			if ($row_1['list_hint'] == 'debit') {

				$debit = $debit + $row_1['amount'];
			}
		}
	}
	$total =  $credit - $debit;

	$arr[1] = $total;
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['pro_id'])) {
	$arr = array();
	$id = $_POST['pro_id'];
	$query_fetch_pro = "SELECT * FROM products WHERE id = '$id'";
	$exe = $db->query($query_fetch_pro);
	$res = $exe->fetch_assoc();
	$arr[0] = $res['pro_code'];
	$arr[1] = $res['pro_name'];
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['set_opening_balance'])) {
	$query = "SELECT * FROM opening_balance";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	mysqli_close($db);
	echo $result['opening_balance'];
} else if (isset($_POST['edit_opening_balance'])) {
	$arr = array();


	$edit_opening_balance = $_POST['edit_opening_balance'];
	$query = "UPDATE opening_balance SET opening_balance = '$edit_opening_balance',closing_balance = '$edit_opening_balance'";
	$t_date = date("Y-m-d");
	$day_query = $db->query("SELECT * FROM day_book WHERE e_date='$t_date' AND list_hint='Opening Balance'");
	if ($day_query->num_rows > 0) {
		$db->query("UPDATE day_book SET amount='$edit_opening_balance' WHERE e_date='$t_date' AND list_hint='Opening Balance'");
	} else {
		$db->query("INSERT INTO day_book(code,amount,list_hint,e_date,name,reason) VALUES('0','$edit_opening_balance','Opening Balance','$t_date','-','-')");
	}

	if ($db->query($query)) {
		$query = "SELECT * FROM opening_balance";
		$exe = $db->query($query);
		$result = $exe->fetch_assoc();
		$arr[0] =  $result['opening_balance'];
		$arr[2] =  $result['closing_balance'];
		$arr[1] = '1';
		mysqli_close($db);
		echo json_encode($arr);
	} else {
		$query = "SELECT * FROM opening_balance";
		$exe = $db->query($query);
		$result = $exe->fetch_assoc();
		$arr[0] =  $result['opening_balance'];
		$arr[2] =  $result['closing_balance'];
		$arr[1] = '0';
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['del_pur_id'])) {
	$pur_id = $_POST['del_pur_id'];
	$query_exe = $db->query("DELETE FROM purchase_invoices_products WHERE pur_list_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM purchase_invoices WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['del_user_id_cci'])) {
	$_SESSION['user_id_cci'] = $_POST['del_user_id_cci'];
	echo 1;
} else if (isset($_POST['del_user_record_cci'])) {
	$db->query("DELETE FROM users WHERE id='" . $_POST['del_user_record_cci'] . "'");
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['loader_rec_id'])) {
	$db->query("UPDATE loader_rec SET  l_status='1' WHERE id='" . $_POST['loader_rec_id'] . "'");
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['del_loader_rec_id'])) {
	$db->query("DELETE FROM loader_rec WHERE id='" . $_POST['del_loader_rec_id'] . "'");
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['list_pro_id_stk']) && isset($_POST['adder_id'])) {
	$del_p_id = $_POST['list_pro_id_stk'];
	$adder_id = $_POST['adder_id'];
	$query = "DELETE FROM stk_pro_list WHERE pro_id = '$del_p_id' AND adder_id='$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
} else if (isset($_POST['val_price_stk']) && isset($_POST['val_id_stk'])) {
	$val_price = $_POST['val_price_stk'];
	$val_id = $_POST['val_id_stk'];
	$query = "UPDATE stk_pro_list SET pro_qty = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	$q1 = $db->query("SELECT pro_qty, pro_rate FROM stk_pro_list WHERE id='$val_id'")->fetch_assoc();
	$total  = $q1['pro_qty'] * $q1['pro_rate'];
	mysqli_close($db);
	echo $total;
} else if (isset($_POST['read_stk_pro_records'])) {
	$data = '';
	$val_qty = 0;
	$val_dis_per = 0;
	$val_dis_rs = 0;
	$total = 0;
	$arr = array();
	$query1 = "SELECT * FROM stk_pro_list";
	$exe1 = $db->query($query1);
	if ($exe1->num_rows > 0) {
		while ($result = $exe1->fetch_assoc()) {
			$p_id = $result['pro_id'];
			$val_qty = $result['pro_qty'];
			$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
			$exe2 = $db->query($query_fetch_pro);
			$result2 = $exe2->fetch_assoc();

			// store info data
			$store_data = $db->query('SELECT * FROM store_info');
			$store_info = "<select name='store_info" . $result['id'] . "'>";
			while ($row = $store_data->fetch_assoc()) {
				$store_info .= "<option value='" . $row['id'] . "'>" . $row['store_information'] . "</option>";
			}
			$store_info .= "</select>";


			$data .= '
					 <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $store_info . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
				. $val_qty .
				'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" /></td>
							
	<td style="text-align:center; border:1px solid black" id="rate' . $result['id'] . '">' . $result['pro_rate'] . '</td>
		<td style="text-align:center; border:1px solid black" id="amount' . $result['id'] . '">' . $result['pro_qty'] * $result['pro_rate'] . '</td>
			<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
		}
	}

	$arr[0] = $data;
	$arr[1] = $total;
	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['del_stk_id'])) {
	$pur_id = $_POST['del_stk_id'];
	$query_exe = $db->query("DELETE FROM stk_invoices_products WHERE stk_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM stk_invoices WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['del_pro_rec_id'])) {
	$pur_id = $_POST['del_pro_rec_id'];
	$query_exe = $db->query("DELETE FROM pro_rec_invoices_products WHERE pro_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM pro_rec_invoices WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['del_stk_adj_id'])) {
	$pur_id = $_POST['del_stk_adj_id'];
	$query_exe = $db->query("DELETE FROM stk_invoices_products_adj WHERE stk_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM stk_invoices_adj WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['del_pro_adj_id'])) {
	$pur_id = $_POST['del_pro_adj_id'];
	$query_exe = $db->query("DELETE FROM pro_invoices_products_adj WHERE pro_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM pro_invoices_adj WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['del_stk_con_id'])) {
	$pur_id = $_POST['del_stk_con_id'];
	$query_exe = $db->query("DELETE FROM stk_invoices_products_con WHERE stk_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM stk_invoices_con WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['del_stk_issue_id'])) {
	$pur_id = $_POST['del_stk_issue_id'];
	$query_exe = $db->query("DELETE FROM stk_invoices_products_issue WHERE stk_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM stk_invoices_issue WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
} else if (isset($_POST['add_product_id_stk'])) {

	$id = $_POST['add_product_id_stk'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_rate = $pro_result['product_pur_rate'];
	$adder_id = $_SESSION['MEMBER_ID'];
	$query = "INSERT INTO stk_pro_list(pro_id,pro_qty,pro_rate,adder_id) VALUES('$id','0','$pro_rate','$adder_id')";
	$data = '';
	$total = 0;
	$val_qty = 0;





	if ($exe = $db->query($query)) {
		$query1 = "SELECT * FROM stk_pro_list ORDER BY id DESC LIMIT 1";
		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {

			while ($result = $exe1->fetch_assoc()) {
				$val_qty = $result['pro_qty'];
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();
				// store info data
				$store_data = $db->query('SELECT * FROM store_info');
				$store_info = "<select name='store_info" . $result['id'] . "'>";
				while ($row = $store_data->fetch_assoc()) {
					$store_info .= "<option value='" . $row['id'] . "'>" . $row['store_information'] . "</option>";
				}
				$store_info .= "</select>";
				$data .=
					'
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $store_info . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" name="p_qty' . $result['id'] . '" value="'
					. $val_qty .
					'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" /></td>
							
	<td style="text-align:center; border:1px solid black"><input type="number" id="rate' . $result['id'] . '" name="rate' . $result['id'] . '" value="'
					. $result['pro_rate'] .
					'" style="width:50px; border-radius:5px; border:2px solid black" readonly /></td>
		<td style="text-align:center; border:1px solid black" id="amount' . $result['id'] . '">' . $result['pro_qty'] * $result['pro_rate'] . '</td>
			<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}


			$arr[0] = "Y";
			$arr[1] = $data;
			mysqli_close($db);
			echo json_encode($arr);
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_pro_rec'])) {

	$id = $_POST['add_product_id_pro_rec'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_rate = $pro_result['product_pur_rate'];
	$adder_id = $_SESSION['MEMBER_ID'];
	$checking = $db->query("SELECT * FROM pro_rec_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO pro_rec_pro_list(pro_id,pro_qty,pro_rate,adder_id) VALUES('$id','0','$pro_rate','$adder_id')";
		$data = '';
		$total = 0;
		$val_qty = 0;





		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM pro_rec_pro_list ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {

				while ($result = $exe1->fetch_assoc()) {
					$val_qty = $result['pro_qty'];
					$p_id = $result['pro_id'];
					$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
					$exe2 = $db->query($query_fetch_pro);
					$result2 = $exe2->fetch_assoc();
					// store info data
					$store_data = $db->query('SELECT * FROM store_info');
					$store_info = "<select name='store_info" . $result['id'] . "'>";
					while ($row = $store_data->fetch_assoc()) {
						$store_info .= "<option value='" . $row['id'] . "'>" . $row['store_information'] . "</option>";
					}
					$store_info .= "</select>";
					$data .=
						'
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $store_info . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" name="p_qty' . $result['id'] . '" value="'
						. $val_qty .
						'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" /></td>
							
	<td style="text-align:center; border:1px solid black"><input type="number" id="rate' . $result['id'] . '" name="rate' . $result['id'] . '" value="'
						. $result['pro_rate'] .
						'" style="width:50px; border-radius:5px; border:2px solid black" readonly /></td>
		<td style="text-align:center; border:1px solid black" id="amount' . $result['id'] . '">' . $result['pro_qty'] * $result['pro_rate'] . '</td>
			<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
				}


				$arr[0] = "Y";
				$arr[1] = $data;
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_stk_con']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_stk_con'];
	$adder_id = $_POST['adder_id'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_rate = $pro_result['product_pur_rate'];
	$checking = $db->query("SELECT * FROM stk_pro_list_con WHERE pro_id='$id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO stk_pro_list_con(pro_id,pro_qty,adder_id) VALUES('$id','0','$adder_id')";
		$data = '';
		$total = 0;
		$val_qty = 0;





		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM stk_pro_list_con ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {

				while ($result = $exe1->fetch_assoc()) {
					$val_qty = $result['pro_qty'];
					$p_id = $result['pro_id'];
					$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
					$exe2 = $db->query($query_fetch_pro);
					$result2 = $exe2->fetch_assoc();
					// store info data
					$product_data = $db->query('SELECT * FROM product_unit');
					$product_info = "<select name='unit" . $result['id'] . "'>";
					while ($row = $product_data->fetch_assoc()) {
						$product_info .= "<option value='" . $row['id'] . "'>" . $row['product_unit'] . "</option>";
					}
					$product_info .= "</select>";
					$data .=
						'
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $product_info . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" onkeyup="func2()" class="p_qty" id="p_qty' . $result['id'] . '" name="p_qty' . $result['id'] . '" value="'
						. $val_qty .
						'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" /></td>
							
	<td style="text-align:center; border:1px solid black"><input type="number" class="p_rate" id="rate' . $result['id'] . '" name="rate' . $result['id'] . '" value="'
						. $pro_rate .
						'" style="width:50px; border-radius:5px; border:2px solid black" readonly /></td>
		<td style="text-align:center; border:1px solid black" class="p_amount" id="amount' . $result['id'] . '">' . $result['pro_qty'] * $result['pro_rate'] . '</td>
			<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
				}


				$arr[0] = "Y";
				$arr[1] = $data;
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_stk_issue']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_stk_issue'];
	$adder_id = $_POST['adder_id'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_rate = $pro_result['product_pur_rate'];
	$checking = $db->query("SELECT * FROM stk_pro_list_issue WHERE pro_id='$id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO stk_pro_list_issue(pro_id,pro_qty,adder_id) VALUES('$id','0','$adder_id')";
		$data = '';
		$total = 0;
		$val_qty = 0;





		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM stk_pro_list_issue ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {

				while ($result = $exe1->fetch_assoc()) {
					$val_qty = $result['pro_qty'];
					$p_id = $result['pro_id'];
					$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
					$exe2 = $db->query($query_fetch_pro);
					$result2 = $exe2->fetch_assoc();
					// store info data
					$product_data = $db->query('SELECT * FROM product_unit');
					$product_info = "<select name='unit" . $result['id'] . "'>";
					while ($row = $product_data->fetch_assoc()) {
						$product_info .= "<option value='" . $row['id'] . "'>" . $row['product_unit'] . "</option>";
					}
					$product_info .= "</select>";
					$data .=
						'
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $product_info . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" class="p_qty" onkeyup="func2()" id="p_qty' . $result['id'] . '" name="p_qty' . $result['id'] . '" value="'
						. $val_qty .
						'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" /></td>
							<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
	
								</tr>';
				}
				// 			<td style="text-align:center; border:1px solid black"><input type="number" id="rate' . $result['id'] . '" name="rate' . $result['id'] . '" value="'
				// 					. $pro_rate.
				// 					'" style="width:50px; border-radius:5px; border:2px solid black" readonly /></td>
				// 		<td style="text-align:center; border:1px solid black" id="amount'.$result['id'].'">' . $result['pro_qty']* $result['pro_rate'] . '</td>
				// 			


				$arr[0] = "Y";
				$arr[1] = $data;
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_stk_adj']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_stk_adj'];
	$adder_id = isset($_POST['adder_id']);
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_rate = $pro_result['product_pur_rate'];
	$adder_id = $_SESSION['MEMBER_ID'];
	$query = "INSERT INTO stk_pro_adj_list(pro_id,adder_id) VALUES('$id','$adder_id')";
	$data = '';
	$total = 0;
	$val_qty = 0;

	if ($exe = $db->query($query)) {
		$query1 = "SELECT * FROM stk_pro_adj_list ORDER BY id DESC LIMIT 1";
		$exe1 = $db->query($query1);
		if ($exe1->num_rows > 0) {

			while ($result = $exe1->fetch_assoc()) {
				$val_qty = $result['pro_qty'];
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();
				$data .=
					'
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" name="p_qty' . $result['id'] . '" value="'
					. $val_qty .
					'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" required/></td>
		<td style="text-align:center; border:1px solid black">
		<select class="form-control col-lg-6 col-md-6" name="add_less' . $result['id'] . '" id="add_less ' . $result['id'] . '" required>
                    <option value="1">Add</option>
                    <option value="2">Less</option>
        </select></td>
		<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}


			$arr[0] = "Y";
			$arr[1] = $data;
			mysqli_close($db);
			echo json_encode($arr);
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_pro_adj'])) {

	$id = $_POST['add_product_id_pro_adj'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_rate = $pro_result['product_pur_rate'];
	$adder_id = $_SESSION['MEMBER_ID'];
	$checking = $db->query("SELECT * FROM pro_adj_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO pro_adj_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$val_qty = 0;

		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM pro_adj_pro_list ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {

				while ($result = $exe1->fetch_assoc()) {
					$val_qty = $result['pro_qty'];
					$p_id = $result['pro_id'];
					$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
					$exe2 = $db->query($query_fetch_pro);
					$result2 = $exe2->fetch_assoc();
					$data .=
						'
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" name="p_qty' . $result['id'] . '" value="'
						. $val_qty .
						'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onfocus="func1(' . $result['id'] . ')" required/></td>
		<td style="text-align:center; border:1px solid black">
		<select class="form-control col-lg-6 col-md-6" name="add_less' . $result['id'] . '" id="add_less ' . $result['id'] . '" required>
                    <option value="1">Add</option>
                    <option value="2">Less</option>
        </select></td>
		<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
				}


				$arr[0] = "Y";
				$arr[1] = $data;
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";
		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_po']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_po'];
	$adder_id = $_POST['adder_id'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$checking = $db->query("SELECT * FROM purchase_order_invoices_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO purchase_order_invoices_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM purchase_order_invoices_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();


				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $result['id'] . '">' . $result2['product_pur_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" class="p_amount" id="p_amount' . $result['id'] . '">0</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

				// 	 onclick="calc1('.$result['id'].')"

				$arr[0] = "Y";
				$arr[3] = $result2['product_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_emp_id_af'])) {

	$id = $_POST['add_emp_id_af'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM employee WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='name[]' value='".$row['coa_detail']."' class='w-100' readonly />
	                <input type='hidden' name='emp_id[]' value='".$row['coa_num']."' class='w-100'/>
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100'/>
	            </td>
	            <td>
	                <input type='text' name='amt[]' class='w-100 amt' value='' onkeyup='calc_tot()' />
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item11'])) {

	$id = $_POST['add_purchase_item11'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='code[]' value='".$row['code']."' class='w-100' readonly />
	                <input type='hidden' name='item_id[]' value='".$row['id']."' class='w-100' readonly />
	                <input type='hidden' name='price[]' value='".$row['pur_price']."' class='w-100 price' readonly />
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100' value='".$row['parts']."' readonly/>
	            </td>
	            <td>
	                <input type='number' name='rate[]' class='w-100 rate' value='0' onkeyup='calc_tot()' step='any' />
	            </td>
	            <td>
	                <input type='number' name='qty[]' class='w-100 qty' value='' onkeyup='calc_tot()' step='any' />
	            </td>
	            <td>
	                <input type='text' name='amt[]' class='w-100 amt' value='0' readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		$arr[4] = $row['code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item1'])) {

	$id = $_POST['add_purchase_item1'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='code[]' value='".$row['code']."' class='w-100' readonly />
	                <input type='hidden' name='item_id[]' value='".$row['id']."' class='w-100' readonly />
	                <input type='hidden' name='price[]' value='".$row['pur_price']."' class='w-100 price' readonly />
	            </td>
	            <td>
	                <input type='number' name='qty[]' class='w-100 qty' value='' onkeyup='calc_tot()' step='any' />
	            </td>
	            <td>
	                <input type='number' name='rate[]' class='w-100 rate' value='0' onkeyup='calc_tot()' step='any' />
	            </td>
	            <td>
	                <input type='text' name='amt[]' class='w-100 amt' value='0' readonly/>
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100' value='".$row['parts']."' readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		$arr[4] = $row['code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item2'])) {

	$id = $_POST['add_purchase_item2'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $purchase=$db->query("SELECT * FROM pr_lists WHERE item_id='$id'");
	    $qty1=0;
	    $amt1=0;
	    if($purchase->num_rows>0) {
	        while($row1=$purchase->fetch_assoc()) {
	            $qty1+=$row1['qty'];
	            $amt1+=$row1['qty']*$row1['rate'];
	        }
    	    $sale_rate1=number_format($amt1/$qty1,2);
	    }
	    if(!isset($sale_rate1)) {
	        $sale_rate1=0;
	    }
	    $stock=0;
	    $ob=$db->query("SELECT * FROM pro_opening_balance_lists WHERE item_id='$id'");
	    if($ob->num_rows>0) {
	        while($row1=$ob->fetch_assoc()) {
    	        $stock+=$row1['qty'];
    	        $pr_rate=$row1['rate'];
	        }
	    }
	    $pr=$db->query("SELECT * FROM pr_lists WHERE item_id='$id'");
	    if($pr->num_rows>0) {
	        while($row1=$pr->fetch_assoc()) {
    	        $stock+=$row1['qty'];
    	        $pr_rate=$row1['rate'];
	        }
	    }
	    $ir=$db->query("SELECT * FROM ir_lists WHERE item_id='$id'");
	    if($ir->num_rows>0) {
	        while($row1=$ir->fetch_assoc()) {
    	        $stock-=$row1['qty'];
	        }
	    }
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='code[]' value='".$row['code']."' class='w-100' readonly />
	                <input type='hidden' name='item_id[]' value='".$row['id']."' class='w-100' readonly />
	                <input type='hidden' name='price[]' value='".$row['pur_price']."' class='w-100 price' readonly />
	            </td>
	            <td>
	                <input type='number' name='qty[]' min='0' class='w-100 qty' value='' onkeyup='calc_tot()' step='any'/>
	            </td>
	            <td>
	                <input type='hidden' name='p_rate[]' class='w-100 p_rate' value='".$pr_rate."'/ hidden>
	                <input type='number' step='any' name='amt[]' class='w-100 amt' value='0' onkeyup='calc_tot()' />
	            </td>
	            <td>
	                <input type='text' name='stock[]' class='w-100 stock' value='".$stock."' readonly/>
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100' value='".$row['parts']."' readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item21'])) {

	$id = $_POST['add_purchase_item21'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $purchase=$db->query("SELECT * FROM pr_lists WHERE item_id='$id'");
	    $qty1=0;
	    $amt1=0;
	    if($purchase->num_rows>0) {
	        while($row1=$purchase->fetch_assoc()) {
	            $qty1+=$row1['qty'];
	            $amt1+=$row1['qty']*$row1['rate'];
	        }
    	   // $sale_rate1=number_format($amt1/$qty1,2);
	    }
	    
	    $stock=0;
	    $ob=$db->query("SELECT * FROM pro_opening_balance_lists WHERE item_id='$id'");
	    if($ob->num_rows>0) {
	        while($row1=$ob->fetch_assoc()) {
    	        $stock+=$row1['qty'];
    	            $sale_rate1=$row1['rate'];
	        }
	    }
	    $pr=$db->query("SELECT * FROM pr_lists WHERE item_id='$id'");
	    if($pr->num_rows>0) {
	        while($row1=$pr->fetch_assoc()) {
    	        $stock+=$row1['qty'];
    	        $sale_rate1=$row1['rate'];
	        }
	    }
	    if(!isset($sale_rate1)) {
	        $sale_rate1=0;
	    }
	    $ir=$db->query("SELECT * FROM ir_lists WHERE item_id='$id'");
	    if($ir->num_rows>0) {
	        while($row1=$ir->fetch_assoc()) {
    	        $stock-=$row1['qty'];
	        }
	    }
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='code[]' value='".$row['code']."' class='w-100' readonly />
	                <input type='hidden' name='item_id[]' value='".$row['id']."' class='w-100' readonly />
	                <input type='hidden' name='price[]' value='".$row['pur_price']."' class='w-100 price' readonly />
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100' value='".$row['parts']."' readonly/>
	            </td>
	            <td>
	                <input type='hidden' name='stock[]' class='w-100 stock' value='".$stock."' readonly/>
	                <input type='number' name='qty[]' min='0' class='w-100 qty' value='' onkeyup='calc_tot()'/>
	            </td>
	            <td>
	                <input type='number' name='rate[]' class='w-100 rate' value='".$sale_rate1."' onkeyup='calc_tot()' min='0' readonly/>
	            </td>
	            <td>
	                <input type='text' name='amt[]' class='w-100 amt' value='0' readonly/>
	            </td>
	            
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item3'])) {

	$id = $_POST['add_purchase_item3'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$obs=$db->query("SELECT * FROM pro_opening_balance_lists WHERE item_id='$id'");
	$stock=0;
	if($obs->num_rows>0) {
	    while($row=$obs->fetch_assoc()) {
	        $stock+=$row['qty'];
	    }
	}
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='code[]' value='".$row['code']."' class='w-100' readonly />
	                <input type='hidden' name='item_id[]' value='".$row['id']."' class='w-100' readonly />
	                <input type='hidden' name='price[]' value='".$row['pur_price']."' class='w-100 price' readonly />
	            </td>
	            <td>
	                <input type='number' name='p_qty[]' min='0' class='w-100 p_qty' value='' onkeyup='tot_stock()' />
	            </td>
	            <td>
	                <input type='number' name='i_qty[]' class='w-100 i_qty' value='' min='0' onKeyUp='tot_stock()'/>
	            </td>
	            <td>
	                <input type='hidden' name='stock1[]' min='0' class='w-100 stock1' value='".$stock."' readonly/>
	                <input type='text' name='stock[]' min='0' class='w-100 stock' value='".$stock."' readonly/>
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100' value='".$row['parts']."' readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item4'])) {

	$id = $_POST['add_purchase_item4'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $arr[0] = "Y";
		$arr['item'] = $row['code'];
		$arr['item-id'] = $row['id'];
		$arr['rate'] = $row['pur_price'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item5'])) {

	$id = $_POST['add_purchase_item5'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='code[]' value='".$row['code']."' class='w-100' readonly />
	                <input type='hidden' name='item_id[]' value='".$row['id']."' class='w-100' readonly />
	                <input type='hidden' name='price[]' value='".$row['pur_price']."' class='w-100 price' readonly />
	            </td>
	            <td>
	                <input type='text' name='desc[]' class='w-100' value=''/>
	            </td>
	            <td>
	                <input type='number' name='amt[]' step='any' min='0' class='w-100 amt' value='' onkeyup='calc_tot()' />
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_purchase_item6'])) {

	$id = $_POST['add_purchase_item6'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM product_reg WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $arr[0] = "Y";
// 		$arr[3] = $row['code'];
		$arr[1] = $row['code'];
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['goods_table_name1'])) {

	$table_name = $_POST['goods_table_name1'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	if($table_name=='finished_good') {
    	$goods_table = $db->query("SELECT * FROM $table_name GROUP BY article_number");
	} else if($table_name=='empty') {
    	$goods_table = $db->query("SELECT * FROM $table_name GROUP BY material_code");
	} else if($table_name=='rm') {
    	$goods_table = $db->query("SELECT * FROM $table_name GROUP BY material_code");
	}
	$data='';
	$value1='';
	if($goods_table->num_rows>0) {
	    while($row=$goods_table->fetch_assoc()) {
        	if(isset($row['article_number'])) {
        	    $value1=$row['article_number'];
        	} else if(isset($row['material_code'])) {
        	    $value1=$row['material_code'];
        	} 
	    $data.="
	       <option value='".$value1.' ( '.$row['description']." )' data-value='".$row['id']."'>
	    ";
	    }
	    $arr[0] = "Y";
		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_goods_id']) && isset($_POST['table_name']) && !isset($_POST['qty1'])) {

	$id = $_POST['add_goods_id'];
	$table_name = $_POST['table_name'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM $table_name WHERE id='$id'");
	$data='';
	if($table_name=='direct') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['material_name']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' value='' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	} else if($table_name=='empty') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' value='' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	} else if($table_name=='finished_good') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['article_number']."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' value='' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	}
	
}
else if(isset($_POST['search_source']) && isset($_POST['cat'])) {
    $cat=$_POST['cat'];
    echo json_encode($cat);
}
else if (isset($_POST['manual_filling_data']) && isset($_POST['source']) && isset($_POST['destination']) && isset($_POST['table_name'])) {
    $source=$_POST['source'];
    $destination=$_POST['destination'];
    $table_name=$_POST['table_name'];
    if($table_name=='3pl') {
        $table1='Indirect';
        $table2='source_destination';
        $row=$db->query("SELECT * FROM source_destination WHERE shipping_code='$source' AND receiving_code='$destination'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$row['city']."'")->fetch_assoc();
        $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$row['sending_location']."'")->fetch_assoc();
        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$row['receiving_location']."'")->fetch_assoc();
        $source1=$source.'('.$s_l['sending_location'].')';
        $destination1=$destination.'('.$r_l['receiving_location'].')';
    } else if($table_name=='haulage') {
        $table1='Haulage';
        $table2='haulage_source_destination';
        $row=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='$source' AND receiving_code='$destination'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$row['city']."'")->fetch_assoc();
        $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$row['sending_location']."'")->fetch_assoc();
        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$row['receiving_location']."'")->fetch_assoc();
        $source1=$source.'('.$s_l['sending_location'].')';
        $destination1=$destination.'('.$r_l['receiving_location'].')';
    } else if($table_name=='direct_outload') {
        $table1='Direct';
        $table2='direct_source_destination';
        $row=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$source' AND customer_code='$destination'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$row['city']."'")->fetch_assoc();
        $source1=$source;
        $destination1=$destination.'('.$row['customer_name'].')';
    }
    $city1=$city['city']??'';
    $km1=$row['km']??0;
    $data="<tr>
	            <td>
	                <input type='text' name='table_name1[]' value='".$table1."' class='w-100' readonly />
	                <input type='hidden' name='table_name2[]' value='".$table2."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='source2[]' value='".$source1."' class='w-100' readonly />
	                <input type='hidden' name='source1[]' value='".$source."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='destination2[]' value='".$destination1."' class='w-100' readonly />
	                <input type='hidden' name='destination1[]' value='".$destination."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='city1[]' value='".$city1."' class='w-100' readonly />
	            </td>
	            
	            <td>
	                <input type='text' name='km1[]' value='".$km1."' class='w-100 km1' readonly />
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>";
    echo json_encode($data);
}
else if (isset($_POST['add_goods_id1']) && isset($_POST['table_name']) && isset($_POST['qty1']) && isset($_POST['stn_no']) && isset($_POST['destination_code'])) {

	$id = $_POST['add_goods_id1'];
	$table_name = $_POST['table_name'];
	$stn_no = $_POST['stn_no'];
	$destination_code = $_POST['destination_code'];
	$qty1 = $_POST['qty1'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM $table_name WHERE id='$id'");
	$data='';
	if($table_name=='direct') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='d_s_n[]' value='".$stn_no."' class='w-100' readonly />
	            </td>
	            
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['material_name']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['conversion'].")' value='".$qty1."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['conversion']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['conversion']*$qty1."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty1;
		$arr[6] = $row['material_code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	} else if($table_name=='empty') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='d_s_n[]' value='".$stn_no."' class='w-100' readonly />
	            </td>
	            
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['wtkg'].")' value='".$qty1."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['wtkg']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['wtkg']*$qty1."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty1;
		$arr[6] = $row['material_code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	} else if($table_name=='finished_good') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='d_s_n[]' value='".$stn_no."' class='w-100' readonly />
	            </td>
	            
	            <td>
	                <input type='text' name='sku[]' value='".$row['article_number']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['weight_kg'].")' value='".$qty1."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['weight_kg']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['weight_kg']*$qty1."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty1;
		$arr[6] = $row['article_number'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	}
	
}
else if (isset($_POST['add_goods_id']) && isset($_POST['table_name']) && isset($_POST['qty1'])) {

	$id = $_POST['add_goods_id'];
	$table_name = $_POST['table_name'];
	$qty_val = $_POST['qty1'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM $table_name WHERE id='$id'");
	$data='';
	if($table_name=='direct') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['material_name']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['conversion'].")' value='".$qty_val."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['conversion']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['conversion']*$qty_val."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty_val;
		$arr[6] = $row['material_code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	}else if($table_name=='rm') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['wt'].")' value='".$qty_val."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['wt']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['wt']*$qty_val."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty_val;
		$arr[6] = $row['material_code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	}
	else if($table_name=='empty') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['material_code']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['wtkg'].")' value='".$qty_val."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['wtkg']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['wtkg']*$qty_val."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty_val;
		$arr[6] = $row['material_code'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	} else if($table_name=='finished_good') {
	    
	    if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $id_name=$row['id'].''.$table_name;
	    $data.="
	       <tr id='".$id_name."'>
	            <td>
	                <input type='text' name='sku[]' value='".$row['article_number']."' class='w-100 sku' readonly />
	            </td>
	            <td>
	                <input type='text' name='description[]' value='".$row['description']."' class='w-100' readonly />
	                <input type='hidden' name='goods_id[]' value='".$row['id']."' class='w-100'/>
	                <input type='hidden' name='table_name[]' value='".$table_name."' class='w-100'/>
	            </td>
	            <td>
	                <input type='number' name='qty[]' onkeyup='cal_tot_wt(event,".$row['weight_kg'].")' value='".$qty_val."' class='w-100 qty1' required/>
	            </td>
	            <td>
	                <input type='text' name='wt[]' value='".$row['weight_kg']."' class='w-100' required readonly/>
	            </td>
	            <td>
	                <input type='text' name='tot_wt[]' value='".$row['weight_kg']*$qty_val."' class='w-100' required readonly/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
// 		$arr[3] = $row['bank_account_num'];
		$arr[1] = $data;
// 		$arr[2] = $table_name;
		$arr[3] = $row['id'];
		$arr[4] = $id_name;
		$arr[5] = $qty_val;
		$arr[6] = $row['article_number'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
	    
	}
	
}
else if(isset($_POST['v_r_coa_num'])) {
    $coa_num=$_POST['v_r_coa_num'];
    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='$coa_num' AND v_status='1'")->fetch_assoc();
    $data['coa_num']=$v_r['coa_num'];
    $data['coa_detail']=$v_r['coa_detail'];
    $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$v_r['driver_name']."'")->fetch_assoc();
    if(!isset($query1['transactional_acc_name'])) {
    $data['driver_name']=$v_r['driver_name'];
      $data['d_n']=$v_r['driver_name'];
    } else {
    $data['driver_name']=$query1['transactional_acc_name'];
      $data['d_n']=$v_r['driver_name'];
    }
    $ids=[];
    $indirect=$db->query("SELECT * FROM 3pl WHERE vehicle_no='$coa_num' AND received_status!=1 AND confirmation_status='1'");
    if($indirect->num_rows>0) {
        while($row=$indirect->fetch_assoc()) {
            $ids[]=$row['id'].'-IND';
        }
    }
    $haulage=$db->query("SELECT * FROM haulage WHERE vehicle_no='$coa_num' AND received_status!=1 AND confirmation_status='1'");
    if($haulage->num_rows>0) {
        while($row=$haulage->fetch_assoc()) {
            $ids[]=$row['id'].'-HO';
        }
    }
    $direct=$db->query("SELECT * FROM direct_outload WHERE vehicle_no='$coa_num' AND received_status!=1 AND confirmation_status='1'");
    if($direct->num_rows>0) {
        while($row=$direct->fetch_assoc()) {
            $ids[]=$row['id'].'-DO';
        }
    }
    $return=$db->query("SELECT * FROM return_outload WHERE vehicle_no='$coa_num'");
    if($return->num_rows>0) {
        while($row=$return->fetch_assoc()) {
            $ids[]=$row['id'].'-RO';
        }
    }
  
    // $data['owner']=$v_r['owner'];
    $driver_num=$v_r['driver_name'];
    $employee=$db->query("SELECT * FROM employee WHERE coa_num='$driver_num'")->fetch_assoc();
    $data['driver_mobile']=$employee['mobile'];
    $data['vehicle_owner']=$v_r['owner'];
    $data['ids']=$ids;
    echo json_encode($data);
}
else if(isset($_POST['v_r_coa_num_id'])) {
    $coa_num=$_POST['v_r_coa_num_id'];
    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_detail='$coa_num'")->fetch_assoc();
    $data['coa_num']=$v_r['coa_num'];
    $data['coa_detail']=$v_r['coa_detail'];
    $query1=$db->query("select * from transactional_account WHERE transactional_acc_code ='".$v_r['driver_name']."'")->fetch_assoc();
    if(!isset($query1['transactional_acc_name'])) {
    $data['driver_name']=$v_r['driver_name'];
      $data['d_n']=$v_r['driver_name'];
    } else {
    $data['driver_name']=$query1['transactional_acc_name'];
      $data['d_n']=$v_r['driver_name'];
    }
  
    // $data['owner']=$v_r['owner'];
    $driver_num=$v_r['driver_name'];
    $employee=$db->query("SELECT * FROM employee WHERE coa_num='$driver_num'")->fetch_assoc();
    $data['driver_mobile']=$employee['mobile'];
    $data['vehicle_owner']=$v_r['owner'];
    echo json_encode($data);
}
else if(isset($_POST['calc_prev_reading']) && isset($_POST['vehicle_coa'])) {
    $coa_num=$_POST['vehicle_coa'];
    $sale=$db->query("SELECT * FROM odo_meter_sale WHERE vehicle_coa='$coa_num' ORDER BY id DESC LIMIT 1");
    if($sale->num_rows>0) {
        $data1=$sale->fetch_assoc();
        $data['p_reading']=$data1['n_reading'];
    } else {
        $o_r=$db->query("SELECT * FROM vehicle_opening_reading WHERE vehicle_coa='$coa_num'");
        if($o_r->num_rows>0) {
            $data1=$o_r->fetch_assoc();
            $data['p_reading']=$data1['reading'];
        } else {
            $data['p_reading']=0;
        }
    }
    echo json_encode($data);
}
else if(isset($_POST['v_r_coa_num_check'])) {
    $coa_num=$_POST['v_r_coa_num_check'];
    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_detail='$coa_num'")->num_rows;
    $data[1]=$v_r;
    $data[2]=$coa_num;
    echo json_encode($data);
}
else if(isset($_POST['city1'])) {
    $coa_num=$_POST['city1'];
    $v_r=$db->query("SELECT * FROM city_om WHERE id='$coa_num'")->fetch_assoc();
    $data['city']=$v_r['city'];
    $data['id']=$v_r['id'];
    echo json_encode($data);
}
else if(isset($_POST['f_g_code1'])) {
    $code=$_POST['f_g_code1'];
    $f_g_row=$db->query("SELECT * FROM finished_good WHERE id='$code'")->fetch_assoc();
    $data['description']=$f_g_row['description'];
    $data['weight_kg']=$f_g_row['weight_kg'];
    $data['article_number']=$f_g_row['article_number'];
    echo json_encode($data);
}
else if(isset($_POST['empty_code1'])) {
    $code=$_POST['empty_code1'];
    $f_g_row=$db->query("SELECT * FROM empty WHERE id='$code'")->fetch_assoc();
    $data['description']=$f_g_row['description'];
    $data['weight_kg']=$f_g_row['wtkg'];
    $data['article_number']=$f_g_row['material_code'];
    echo json_encode($data);
}
else if(isset($_POST['source_code1'])) {
    $code=$_POST['source_code1'];
    $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='$code'")->fetch_assoc();
    $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    $data['s_l_value']=$sending_location['sending_location'];
    $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['source_code1_check'])) {
    $code=$_POST['source_code1_check'];
    $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='$code'")->num_rows;
    if(isset($s_d)) {
        $data[1]=$s_d;
        mysqli_close($db);
    	echo json_encode($data);
    } else {
        $data[1]="Not Found";
        mysqli_close($db);
    	echo json_encode($data);
    }
}
else if(isset($_POST['product_reg1_check'])) {
    $code=$_POST['product_reg1_check'];
    $s_d=$db->query("SELECT * FROM product_reg WHERE code='$code'")->num_rows;
    if(isset($s_d)) {
        $data[1]=$s_d;
        mysqli_close($db);
    	echo json_encode($data);
    } else {
        $data[1]="Not Found";
        mysqli_close($db);
    	echo json_encode($data);
    }
}
else if(isset($_POST['source_code3'])) {
    $code=$_POST['source_code3'];
    $s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$code'")->fetch_assoc();
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['source_code2'])) {
    $code=$_POST['source_code2'];
    $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='$code'")->fetch_assoc();
    $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    $data['s_l_value']=$sending_location['sending_location'];
    $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['source_code2_check'])) {
    $code=$_POST['source_code2_check'];
    $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='$code'")->num_rows;
    if(isset($s_d)) {
        $data[1]=$s_d;
        mysqli_close($db);
    	echo json_encode($data);
    } else {
        $data[1]="Not Found";
        mysqli_close($db);
    	echo json_encode($data);
    }
    
}
else if(isset($_POST['destination_code1']) && isset($_POST['d_source_code1'])) {
    $code=$_POST['destination_code1'];
    $s_code=$_POST['d_source_code1'];
    $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='$s_code' && receiving_code='$code'")->fetch_assoc();
    if(!isset($s_d)) {
        $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='$code'")->fetch_assoc();
        $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
    } else {
        $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
    }
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    $data['r_l_value']=$receiving_location['receiving_location'] ?? $sending_location['sending_location'];
    $data['r_l_id']=$receiving_location['id'] ?? $sending_location['id'];
    $data['city']=$city['city'];
    $data['expense_20ft']=$s_d['expense_20ft'];
    $data['expense_40ft']=$s_d['expense_40ft'];
    $data['freight_inward']=$s_d['freight_inward'];
    $data['freight_outward']=$s_d['freight_outward'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code1']) && isset($_POST['d_source_code4'])) {
    $code=$_POST['destination_code1'];
    $s_code=$_POST['d_source_code4'];
    $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='$s_code' && receiving_code='$code'")->fetch_assoc();
    if(isset($s_d)) {
        // $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='$code'")->fetch_assoc();
        $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
    }
    // else {
        // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        // $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
    // }
    $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    $data['s_l_value']=$sending_location['sending_location'];
    $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'] ?? $sending_location['sending_location'];
    // $data['r_l_id']=$receiving_location['id'] ?? $sending_location['id'];
    $data['city']=$city['city'];
    $data['expense_20ft']=$s_d['expense_20ft'];
    $data['expense_40ft']=$s_d['expense_40ft'];
    $data['freight_inward']=$s_d['freight_inward'];
    $data['freight_outward']=$s_d['freight_outward'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code1']) && !isset($_POST['d_source_code1'])) {
    $code=$_POST['destination_code1'];
    $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='$code'")->fetch_assoc();
    if(!isset($s_d)) {
        $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='$code'")->fetch_assoc();
        $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
    } else {
        $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
    }
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    $data['r_l_value']=$receiving_location['receiving_location'] ?? $sending_location['sending_location'];
    $data['r_l_id']=$receiving_location['id'] ?? $sending_location['id'];
    $data['city']=$city['city'];
    // $data['expense_20ft']=$s_d['expense_20ft'];
    // $data['expense_40ft']=$s_d['expense_40ft'];
    // $data['freight_inward']=$s_d['freight_inward'];
    // $data['freight_outward']=$s_d['freight_outward'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code1_check'])) {
    $code=$_POST['destination_code1_check'];
    $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='$code'")->num_rows;
    $data[1]=$s_d;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code3']) && isset($_POST['d_source_code3'])) {
    $code=$_POST['destination_code3'];
    $s_code=$_POST['d_source_code3'];
    $s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$s_code' && customer_code='$code'")->fetch_assoc();
    // if(!isset($s_d)) {
    //     $s_d1=$db->query("SELECT * FROM source_destination WHERE shipping_code='$code'")->fetch_assoc();
    //     $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
    //     $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
    // } else {
    //     $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    //     $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
    // }
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'] ?? $sending_location['sending_location'];
    // $data['r_l_id']=$receiving_location['id'] ?? $sending_location['id'];
    
    $data[1]=$s_d['customer_code'];
    $data[2]=$s_d['customer_name'];
    $data['expense_20ft']=$s_d['expense_20ft'];
    $data['expense_40ft']=$s_d['expense_40ft'];
    $data['freight_inward']=$s_d['freight_inward'];
    $data['freight_outward']=$s_d['freight_outward'];
    // $data['city']=$city['city'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code3_check'])) {
    $code=$_POST['destination_code3_check'];
    $s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='$code'")->num_rows;
    $data[1]=$s_d;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code2']) && isset($_POST['d_source_code2'])) {
    $code=$_POST['destination_code2'];
    $s_code=$_POST['d_source_code2'];
    $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='$s_code' && receiving_code='$code'")->fetch_assoc();
    if(!isset($s_d)) {
        $s_d1=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='$code'")->fetch_assoc();
        $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d1['sending_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d1['city']."'")->fetch_assoc();
    } else {
        $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
    }
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    $data['r_l_value']=$receiving_location['receiving_location'] ?? $sending_location['sending_location'];
    $data['r_l_id']=$receiving_location['id'] ?? $sending_location['id'];
    $data['city']=$city['city'];
    $data['expense_20ft']=$s_d['expense_20ft'];
    $data['expense_40ft']=$s_d['expense_40ft'];
    $data['freight_inward']=$s_d['freight_inward'];
    $data['freight_outward']=$s_d['freight_outward'];
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['destination_code2_check'])) {
    $code=$_POST['destination_code2_check'];
    $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='$code'")->num_rows;
    $data[1]=$s_d;
    mysqli_close($db);
	echo json_encode($data);
    
}
else if(isset($_POST['driver_name1'])) {
    $code=$_POST['driver_name1'];
    $employee=$db->query("SELECT * FROM employee WHERE id='$code'")->fetch_assoc();
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $data['name']=$employee['name'];
    $data['coa_num']=$employee['coa_num'];
    $data['coa_detail']=$employee['coa_detail'];
    $data['m_no']=$employee['mobile'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['mechanic_name1'])) {
    $code=$_POST['mechanic_name1'];
    $employee=$db->query("SELECT * FROM employee WHERE id='$code'")->fetch_assoc();
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $data['code']=$employee['coa_num'];
    $data['name']=$employee['coa_detail'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['mechanic_name2'])) {
    $code=$_POST['mechanic_name2'];
    $employee=$db->query("SELECT * FROM inhouse_mechanics WHERE id='$code'")->fetch_assoc();
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $data['code']=$employee['code'];
    $data['name']=$employee['name'];
    $data['id']=$employee['id'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['vendor_name2'])) {
    $code=$_POST['vendor_name2'];
    $employee=$db->query("SELECT * FROM outsource_vendor WHERE id='$code'")->fetch_assoc();
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $data['code']=$employee['code'];
    $data['name']=$employee['name'];
    $data['id']=$employee['id'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}
else if(isset($_POST['vendor_name3'])) {
    $code=$_POST['vendor_name3'];
    $employee=$db->query("SELECT * FROM purchase_vendor WHERE id='$code'")->fetch_assoc();
    // $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
    // $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
    // $data['s_l_value']=$sending_location['sending_location'];
    // $data['s_l_id']=$sending_location['id'];
    // $data['r_l_value']=$receiving_location['receiving_location'];
    // $data['r_l_id']=$receiving_location['id'];
    $data['code']=$employee['code'];
    $data['name']=$employee['name'];
    $data['id']=$employee['id'];
    $arr[1]=$data;
    mysqli_close($db);
	echo json_encode($data);
}




else if (isset($_POST['add_emp_id_ot'])) {

	$id = $_POST['add_emp_id_ot'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM employee WHERE id='$id'");
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='text' name='name[]' value='".$row['name']."' class='w-100' readonly />
	                <input type='hidden' name='emp_id[]' value='".$row['coa_num']."' class='w-100'/>
	            </td>
	            <td>
	                <input type='text' name='description[]' class='w-100'/>
	            </td>
	            <td>
	                <input type='text' name='amt[]' class='w-100' value='' />
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    $arr[0] = "Y";
		$arr[4] = $row['coa_num'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}
else if (isset($_POST['add_emp_id_fe1'])) {

	$id = $_POST['add_emp_id_fe1'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM employee WHERE id='$id'");
	
	$data='';
	if($emp1->num_rows>0) {
	    $row=$emp1->fetch_assoc();
	    $coa_num=$row['coa_num'];
    	$attendance=$db->query("SELECT * FROM attendance_list WHERE emp_id='$coa_num'");
    	if($attendance->num_rows>0) {
    	    $attendance=$attendance->fetch_assoc();
    	    $status=$attendance['status'];
    	} else {
    	    $status='';
    	}
	    $data.="
	       <tr id='".$row['id']."'>
	            <td>
	                <input type='date' name='date[]' value='".date('Y-m-d')."' class='w-100' readonly />
	            </td>
	            <td>
	                <input type='text' name='name[]' value='".$row['name']."' class='w-100' readonly />
	                <input type='hidden' name='emp_id[]' value='".$row['coa_num']."' class='w-100'/>
	            </td>
	            <td>
	                <input type='text' name='food_expense[]' class='w-100'/>
	            </td>
	            <td class='text-center'>
	                <a style='text-decoration:none;cursor:pointer;' onclick='removeItem(event)'><i class='fa fa-trash'></i></a>
	            </td>
	       </tr>
	    ";
	    
	    $arr[0] = "Y";
		$arr[4] = $row['coa_num'];
		$arr[5] = $row['coa_detail'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		$arr[6] = $status;
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}


else if (isset($_POST['dept_id']) && isset($_POST['date1'])) {
	$id = $_POST['dept_id'];
	$date1 = $_POST['date1'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$emp1 = $db->query("SELECT * FROM employee WHERE department='$id' AND created_date<='$date1' AND emp_status='1'");
	$data='';
	if($emp1->num_rows>0) {
	    while($row=$emp1->fetch_assoc()) {
	        
	    
	    $data.='
	    
	    <tr>
                      <td class="" style="border:1px solid black;">
                        <input type="text" name="emp-name[]" id="emp-name" value="'. $row['name'] .'" readonly>
                        <input type="hidden" name="emp-id[]" id="emp-id" value="'. $row['coa_num'] .'" readonly>
                      </td>
                      <td class="" style="border:1px solid black;">
                        <input type="time" name="time-in[]" id="time-in" value="" onchange="calc_amt1(event)">
                      </td>
                      <td class="" style="border:1px solid black;">
                        <input type="time" name="time-out[]" id="time-out" value="" onchange="calc_amt2(event)">
                      </td>
                      <td class="" style="border:1px solid black;">
                        <input type="number" name="t-hours[]" class="t-hours" id="t-hours" value="8">
                      </td>
                      <td class="" style="border:1px solid black;">
                        <select name="status[]" class="status" id="status" onchange="t_attendance()">
                            <option value="1" selected>Present</option>
                            <option value="2">Absent</option>
                            <option value="3">Leave</option>
                            <option value="4">Off Day</option>
                        </select>
                      </td>
                    </tr>
	    
	    
	    
	    ';
	
	    }
	    $arr[0] = "Y";
		$arr[3] = $row['coa_num'];
		$arr[1] = $data;
// 		$arr[2] = $total;
		$arr[3] = $row['id'];
		mysqli_close($db);
		echo json_encode($arr);
	}
	 else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
}



else if (isset($_POST['add_product_id_so']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_so'];
	$adder_id = $_POST['adder_id'];
	$checking = $db->query("SELECT * FROM sale_order_invoices_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO sale_order_invoices_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM sale_order_invoices_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();


				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onchange="calc1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $result['id'] . '">' . $result2['product_sale_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" class="p_amount" id="p_amount' . $result['id'] . '">0</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

				// 	 onclick="calc1('.$result['id'].')"

				$arr[0] = "Y";
				$arr[3] = $result2['product_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_pi']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_pi'];
	$adder_id = $_POST['adder_id'];
	$checking = $db->query("SELECT * FROM purchase_invoices_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO purchase_invoices_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM purchase_invoices_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();


				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $result['id'] . '">' . $result2['product_pur_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">0</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[3] = $result2['product_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_sale1']) && isset($_POST['adder_id'])) {
	$id = $_POST['add_product_id_sale1'];
	$adder_id = $_POST['adder_id'];
	$checking = $db->query("SELECT * FROM sale_invoices_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO sale_invoices_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM sale_invoices_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();


				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onclick="func1(' . $result['id'] . ')" onchange="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $result['id'] . '">' . $result2['product_sale_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">0</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';



				$arr[0] = "Y";
				$arr[3] = $result2['product_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_category_id_stk'])) {
	$id = $_POST['add_category_id_stk'];
	//$db->query("DELETE FROM purchase_invoice_pro_list");
	$pro_q = "SELECT * FROM products WHERE i_cat = '$id'";
	$execute = $db->query($pro_q);
	while ($pro_result = $execute->fetch_assoc()) {
		$pro_iden = $pro_result['id'];
		//$pro_pur_amount = $pro_result['pro_pur_rate'];
		$query = "INSERT INTO stk_pro_list(pro_id,pro_qty) VALUES('$pro_iden','0')";

		$db->query($query);
	}
	$data = '';
	$total = 0;
	$arr = array();
	$query1 = "SELECT * FROM stk_pro_list";

	$exe1 = $db->query($query1);
	if ($exe1->num_rows > 0) {
		while ($result = $exe1->fetch_assoc()) {
			$p_id = $result['pro_id'];
			$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
			$exe2 = $db->query($query_fetch_pro);
			$result2 = $exe2->fetch_assoc();

			if ($result['pro_qty'] == 0) {
				$val_qty = 0;
				$total = $total + ($val_qty * $result['pro_pur_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] * $result['pro_pur_amount']);
			}


			$data .= '
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="' . $val_qty . '" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" /></td>
								
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
		}
	}
	$arr[0] = "Y";
	$arr[1] = $data;

	mysqli_close($db);
	echo json_encode($arr);
} else if (isset($_POST['del_openinig_bal_id'])) {
	$sale_id = $_POST['del_openinig_bal_id'];
	$query_exe = $db->query("DELETE FROM opening_bal_acc WHERE id='$sale_id'");
	if ($query_exe) {

		mysqli_close($db);
		echo 1;
	}
} else if (isset($_POST['add_product_id_sale_1'])) {
	$pro_id = $_POST['add_product_id_sale_1'];
	$query = $db->query("SELECT * FROM products WHERE id = '$pro_id'")->fetch_assoc();
	mysqli_close($db);
	echo $query['pro_code'];
} else if (isset($_POST['bank_account_num'])) {
	$query = $db->query("SELECT transactional_acc_code, transactional_acc_name FROM transactional_account WHERE id='" . $_POST['bank_account_num'] . "'")->fetch_assoc();
	$arr = [];
	if ($query) {
		$arr[0] = "Y";
		$arr[1] = $query['transactional_acc_code'];
		$arr[2] =  $query['transactional_acc_name'];
	} else {
		$arr[0] = "N";
	}
	echo json_encode($arr);
} else if (isset($_POST['bank_account_nums_cus'])) {
	$query = $db->query("SELECT code, detail FROM customers WHERE id='" . $_POST['bank_account_nums_cus'] . "'")->fetch_assoc();
	$arr = [];
	if ($query) {
		$arr[0] = "Y";
		$arr[1] = $query['code'];
		$arr[2] =  $query['detail'];
	} else {
		$arr[0] = "N";
	}
	echo json_encode($arr);
} else if (isset($_POST['bank_account_nums'])) {
	$query = $db->query("SELECT code, detail FROM suppliers WHERE id='" . $_POST['bank_account_nums'] . "'")->fetch_assoc();
	$arr = [];
	if ($query) {
		$arr[0] = "Y";
		$arr[1] = $query['code'];
		$arr[2] =  $query['detail'];
	} else {
		$arr[0] = "N";
	}
	echo json_encode($arr);
} else if (isset($_POST['bank_account_nums_s'])) {
	$query = $db->query("SELECT code, detail FROM customers WHERE id='" . $_POST['bank_account_nums_s'] . "'")->fetch_assoc();
	$arr = [];
	if ($query) {
		$arr[0] = "Y";
		$arr[1] = $query['code'];
		$arr[2] =  $query['detail'];
	} else {
		$arr[0] = "N";
	}
	echo json_encode($arr);
} else if (isset($_POST['bank_account_numss'])) {
	$query = $db->query("SELECT id,transactional_acc_code, transactional_acc_name FROM transactional_account WHERE id='" . $_POST['bank_account_numss'] . "'")->fetch_assoc();
	$arr = [];
	if ($query) {
		$arr[0] = "Y";
		$arr[1] = $query['transactional_acc_code'];
		$arr[2] = $query['transactional_acc_name'];
		$arr[3] = $query['id'];
	} else {
		$arr[0] = "N";
	}
	echo json_encode($arr);
} else if (isset($_POST['add_product_id_pr']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_pr'];
	$adder_id = $_POST['adder_id'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$checking = $db->query("SELECT * FROM purchase_return_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO purchase_return_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM purchase_return_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();


				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onchange="calc1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $result['id'] . '">' . $result2['product_pur_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" class="p_amount" id="p_amount' . $result['id'] . '">0</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

				// 	 onclick="calc1('.$result['id'].')"

				$arr[0] = "Y";
				$arr[3] = $result2['product_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['add_product_id_sr']) && isset($_POST['adder_id'])) {

	$id = $_POST['add_product_id_sr'];
	$adder_id = $_POST['adder_id'];
	// 	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	// 	$execute = $db->query($pro_q);
	// 	$pro_result = $execute->fetch_assoc();
	//$pro_pur_amount = $pro_result['pro_sale_rate'];
	$checking = $db->query("SELECT * FROM sale_return_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if ($checking->num_rows == 0) {
		$query = "INSERT INTO sale_return_pro_list(pro_id,adder_id) VALUES('$id','$adder_id')";
		$data = '';
		$total = 0;
		$arr = array();
		if ($exe = $db->query($query)) {
			$query1 = "SELECT * FROM sale_return_pro_list WHERE adder_id='$adder_id' ORDER BY id DESC LIMIT 1";
			$exe1 = $db->query($query1);
			if ($exe1->num_rows > 0) {
				$result = $exe1->fetch_assoc();
				$p_id = $result['pro_id'];
				$query_fetch_pro = "SELECT * FROM products WHERE id = '$p_id'";
				$exe2 = $db->query($query_fetch_pro);
				$result2 = $exe2->fetch_assoc();


				$data .= '
							  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['product_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['product_detail'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" name="p_qty' . $result['id'] . '" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1(' . $result['id'] . ')" onchange="calc1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black" id="p_ratee' . $result['id'] . '">' . $result2['product_sale_rate'] . '</td>
								<td style="text-align:center; border:1px solid black" class="p_amount" id="p_amount' . $result['id'] . '">0</td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list_po(' . $result2['id'] . ',' . $result['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';

				// 	 onclick="calc1('.$result['id'].')"

				$arr[0] = "Y";
				$arr[3] = $result2['product_code'];
				$arr[1] = $data;
				$arr[2] = $total;
				$arr[3] = $result['id'];
				mysqli_close($db);
				echo json_encode($arr);
			}
		}
	} else {

		$arr[0] = "N";

		mysqli_close($db);
		echo json_encode($arr);
	}
} else if (isset($_POST['pur_status_value1'])) {
	$value = $_POST['pur_status_value1'];
	$query = $db->query("SELECT * FROM sale_return_invoices WHERE pur_status='$value'")->num_rows;
	echo $query;
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

} else if (isset($_POST['pur_status_value']) && isset($_POST['pur_status_full_value'])) {
	$value = $_POST['pur_status_full_value'];
	$value1 = $_POST['pur_status_value'];
	$query = $db->query("SELECT * FROM sale_return_invoices WHERE voucher_id='$value'")->num_rows;

	if ($query > 0) {
		$value1 += 1;
		echo $value1;
	} else {
		echo $value1;
	}
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

} 
else if (isset($_POST['per_unit_cost'])) {
	$value = $_POST['per_unit_cost'];

	$query = $db->query("SELECT * FROM per_unit_cost WHERE vehicle_num='$value'")->fetch_assoc();

	if ($query) {
		echo $query['per_unit_cost'];
	} else {
		echo 0;
	}


}
else if (isset($_POST['check_vehicle_no']) && isset($_POST['value1'])) {
	$value1=$_POST['value1'];
    $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_detail='$value1'")->num_rows;
    echo json_encode($v_r);
}
else if (isset($_POST['route_permit_id'])) {
	$rotue_permit_id = $_POST['route_permit_id'];
	$route_permit=$db->query("SELECT * FROM vehicle_route WHERE id='$route_permit_id'")->fetch_assoc();
	$data='<div class="row justify-content-between align-items-center p-0 m-0 mt-2" id="route-id">
	           <div class="col-5 p-0">
                    <b style="color:black;">Route: <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-5 p-0">
                    <input type="text" value="'.$route_permit['v_route'].'" class="form-control" name="route_permit_value[]" readonly>
                    <input type="hidden" name="route_permit_id[]" value="'.$route_permit['id'].'" class="form-control" readonly>
                </div>
                <div class="col-2 p-0" style="display:flex;justify-content:center;align-items:center;">
                    <i title="Remove Route" class="fa fa-remove" style="font-size:20px; color:red;cursor:pointer;" onClick="removeRoute(event,'.$route_permit['id'].')"></i>
                </div>
                <div class="col-5 p-0 mt-1">
                    <b style="color:black;">Expiry Date Previous <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-5 p-0 mt-1">
                    <input type="date" name="route_permit_date[]" class="form-control" required>
                </div>
                <div class="col-2 p-0 mt-1">
                    
                </div>
                <div class="col-5 p-0 mt-1">
                    <b style="color:black;">Expiry Date New <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-5 p-0 mt-1">
                    <input type="date" name="route_permit_date_new[]" class="form-control" required>
                </div>
                <div class="col-2 p-0 mt-1">
                    
                </div>
                <div class="col-5 p-0 mt-1">
                    <b style="color:black;">Amount <span style="color:red;">*</span>:</b>
                </div>
                <div class="col-5 p-0 mt-1">
                    <input type="number" name="route_permit_amt[]" class="form-control" required>
                </div>
                <div class="col-2 p-0 mt-1">
                    
                </div>
            </div>';
        $arr[0]=$data;
        echo json_encode($arr);
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

}
else if (isset($_POST['download_freight_inward']) && isset($_POST['date_from']) && isset($_POST['date_to'])) {
	$download_freight_inward = $_POST['download_freight_inward'];
	$date_from=$_POST['date_from'];
	$date_to=$_POST['date_to'];
	$data=[];
	$pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
	
	
	
	$indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
    $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
    $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
    $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to'");
    
    // indirect start
	if($indirect_data->num_rows>0) {
        while($indirect=$indirect_data->fetch_assoc()) {
            
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($indirect)) {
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
                        } else {
                        $status1=1;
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
                            $freight_inward=$indirect['freight_inward'];
                            $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                            $amount1=number_format($amount1, 2, '.', "");
                            $tot_amt1+=$amount1;
                            
                            
                            
                            
                            
                            
                            $data1['created_at']=$indirect['created_at'];
                            $data1['id']=$indirect['id'].'-IND';
                            $data1['source_code']=$indirect['source_code'];
                            $data1['destination_code']=$indirect['destination_code'];
                            if(isset($indirect)) {
                                $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                                if(isset($s_d)) {
                                    $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                    $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                                }
                                $data1['destination_location']=$receiving_location['receiving_location'];
                            }
                            
                            
                            $data1['stn_no']=$indirect['stn_no'];
                        	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                            $data1['vehicle_name']=$v_r['coa_detail'];
                            // $data1['vehicle_name']="Vehicle name";
                            $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                            $data1['qty']=$list1['qty'];
                            $data1['freight_inward']=$indirect['freight_inward']??'0';
                            $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                            $data1['net_weight']=$net_weight;
                            $data1['discount']="0%";
                            $data1['amount']=$amount1??0;
                            $total1+=$data1['amount'];
                            $data1['table']="indirect";
                            $data[]=$data1;
                            $data1=[];
                            
                            
                    
                    $count++;
                        }
                    
                    }
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
            $status1=0;
            $total1=0;
        }
	}
    // indirect end	
    // haulage start
	if($haulage_data->num_rows>0) {
        while($haulage=$haulage_data->fetch_assoc()) {
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($haulage)) {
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
                        } else {
                        $status1=1;
                        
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
                        $freight_inward=$haulage['freight_inward'];
                            $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                            $amount1=number_format($amount1, 2, '.', "");
                        $tot_amt1+=$amount1;
                    
                    
                    
                    
                    
                    
                        $data1['created_at']=$haulage['created_at'];
                        $data1['id']=$haulage['id'].'-HO';
                        $data1['source_code']=$haulage['source_code'];
                        $data1['destination_code']=$haulage['destination_code'];
                        if(isset($haulage)) {
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                            if(isset($s_d)) {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            $data1['destination_location']=$receiving_location['receiving_location'];
                        }
                        
                        
                        $data1['stn_no']=$haulage['stn_no'];
                    	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
                        $data1['vehicle_name']=$v_r['coa_detail'];
                        // $data1['vehicle_name']="Vehicle name";
                        $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                        $data1['qty']=$list1['qty'];
                        $data1['freight_inward']=$haulage['freight_inward']??'0';
                        $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                        $data1['net_weight']=$net_weight;
                        $data1['discount']="0%";
                        $data1['amount']=$amount1??0;
                        $total1+=$data1['amount'];
                        $data1['table']="haulage";
                        $data[]=$data1;
                        $data1=[];
                            
                            
                    
                        $count++;
                        }
                    }
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
            $status1=0;
            $total1=0;
        }
	}
    // haulage end
    // direct start
	if($direct_data->num_rows>0) {
        while($direct=$direct_data->fetch_assoc()) {
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($direct)) {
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
                        } else {
                        $status1=1;
                        if(isset($goods_data['weight_kg'])) {
                            $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                        } else if(isset($goods_data['wtkg'])) {
                            $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                        } else if(isset($goods_data['wt'])) {
                            $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                        }
                        $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='direct_outload' AND outload_id='".$direct["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                        $wt=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                        $qty=$list1['qty'];
                        $d_s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='".$direct['source_code']."' AND customer_code='".$direct['destination_code']."'")->fetch_assoc();
                        $freight_inward=28.75;
                            $amount1=$freight_inward*$wt*$qty;
                        $amount1=number_format($amount1, 2, '.', "");
                        $tot_amt1+=$amount1; 
                    
                    
                    
                    
                    
                    
                        $data1['created_at']=$direct['created_at'];
                        $data1['id']=$direct['id'].'-DO';
                        $data1['source_code']=$direct['source_code'];
                        $data1['destination_code']=$direct['destination_code'];
                        if(isset($direct)) {
                            $s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$list1['destination_code']."'")->fetch_assoc();
                            if(isset($s_d)) {
                                $data1['destination_location']=$s_d['customer_name'];
                            }
                        }
                        
                        
                        $data1['stn_no']=$list1['stn_no'];
                    	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
                        $data1['vehicle_name']=$v_r['coa_detail'];
                        // $data1['vehicle_name']="Vehicle name";
                        $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                        $data1['qty']=$list1['qty'];
                        $data1['freight_inward']=$freight_inward;
                        $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                        $data1['net_weight']=$net_weight;
                        $data1['discount']="0%";
                        $data1['amount']=$amount1??0;
                        $total1+=$data1['amount'];
                        $data1['table']="direct";
                        $data[]=$data1;
                        $data1=[];
                            
                            
                    
                        $count++;
                        }
                    }
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
            $status1=0;
            $total1=0;
        }
	}
    // direct end	
    // return start
	if($return_data->num_rows>0) {
            while($return=$return_data->fetch_assoc()) {
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($return)) {
                $ind_list=$db->query("SELECT * FROM ro_lists WHERE ro_id='".$return['id']."'");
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
                        } else {
                        $status1=1;
                        if(isset($goods_data['weight_kg'])) {
                            $net_weight=($goods_data['weight_kg']*$list1['qty'])/1000;
                        } else if(isset($goods_data['wtkg'])) {
                            $net_weight=($goods_data['wtkg']*$list1['qty'])/1000;
                        } else if(isset($goods_data['wt'])) {
                            $net_weight=($goods_data['wt']*$list1['qty'])/1000;
                        }
                        
                        $freight=$db->query("SELECT * FROM freight_inward WHERE outload_table='return_outload' AND outload_id='".$return["id"]."' AND list_id='".$list1["id"]."'")->fetch_assoc();
                        
                        $wt=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                        $qty=$list1['qty'];
                        $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['destination_code']."' AND receiving_code='".$return['source_code']."'")->fetch_assoc();

                        $freight_inward=$return['freight_inward']??0;
                        $amount1=((1-0)*$freight_inward*$wt*$qty)/1000;
                        $discount1=($amount1*30)/100;
                        $amount1=$amount1-$discount1;
                        $amount1=number_format($amount1, 2, '.', "");
                        $tot_amt1+=$amount1;
                    
                    
                    
                    
                    
                    
                        $data1['created_at']=$return['created_at'];
                        $data1['id']=$return['id'].'-RO';
                        $data1['source_code']=$return['source_code'];
                        $data1['destination_code']=$return['destination_code'];
                        if(isset($return)) {
                            $s_d = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$return['destination_code']."'")->fetch_assoc();
                            $sending_location=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
                            $data1['destination_location']=$sending_location['sending_location'];
                        }
                        
                        
                        $data1['stn_no']=$return['stn_no'];
                    	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$return['vehicle_no']."'")->fetch_assoc();
                        $data1['vehicle_name']=$v_r['coa_detail'];
                        // $data1['vehicle_name']="Vehicle name";
                        $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                        $data1['qty']=$list1['qty'];
                        $data1['freight_inward']=$freight_inward;
                        $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                        $data1['net_weight']=$net_weight;
                        $data1['discount']="0%";
                        $data1['amount']=$amount1??0;
                        $total1+=$data1['amount'];
                        $data1['table']="return";
                        $data[]=$data1;
                        $data1=[];
                            
                            
                    
                        $count++;
                        }
                    }
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
            $status1=0;
            $total1=0;
        }
	}
    // return end	
    
    

function get_column_names()
{
    $row1[0]='Date';
    $row1[1]='SUPPLY POINT';
    $row1[2]='Customer/Distributor/ Warehouse BASIS CODE';
    $row1[3]='Customer/Distributor/ Warehouse NAME';
    $row1[4]='Shipment Number';
    $row1[5]='Vehicle Reg.#';
    $row1[6]='Bill-T No';
    $row1[7]='Article Code';
    $row1[8]='Quantity PHC';
    $row1[9]='Rates/Ton';
    $row1[10]='SKU Weight Kg';
    $row1[11]='Net Weight Ton';
    $row1[12]='Discount Factor';
    $row1[13]='Amount';
    return $row1;
}
function get_data($data) {
    $final_data=[];
    foreach($data as $row) {
        if(isset($row['total1'])) {
            $new_data[0]='';
            $new_data[1]='';
            $new_data[2]='';
            $new_data[3]='';
            // $new_data[4]=$row['stn_no'];
            $new_data[4]='';
            $new_data[5]='';
            $new_data[6]='';
            $new_data[7]='';
            $new_data[8]='';
            $new_data[9]='';
            $new_data[10]='';
            $new_data[11]='';
            $new_data[12]='Total';
            $new_data[13]=$row['total1'];
            $final_data[]=$new_data;
            $new_data=[]; 
        } else {
            $new_data[0]=$row['created_at'];
            $new_data[1]=$row['source_code'];
            $new_data[2]=$row['destination_code'];
            $new_data[3]=$row['destination_location'];
            $new_data[4]=$row['stn_no'];
            $new_data[5]=$row['vehicle_name'];
            $new_data[6]=$row['id'];
            $new_data[7]=$row['article_code'];
            $new_data[8]=$row['qty'];
            $new_data[9]=$row['freight_inward'];
            $new_data[10]=$row['weight_kg'];
            $new_data[11]=$row['net_weight'];
            $new_data[12]=$row['discount'];
            $new_data[13]=$row['amount'];
            $final_data[]=$new_data;
            $new_data=[];
        }
    }
    return $final_data;
}
    $col_names=get_column_names();
    $col_data=get_data($data);
    $final_data=[];
    $final_data[]=$col_names;
    foreach($col_data as $row) {
        $final_data[]=$row;
    }

$filename = 'csv_files/freight_inward.csv';

// open csv file for writing
$f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');

if ($f === false) {
    die('Error opening the file ' . $filename);
}

// write each row at a time to a file
foreach ($final_data as $row) {
    fputcsv($f, $row);
}

// close the file
fclose($f);
    
	
        $arr[0]="ok";
        echo json_encode($arr);
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

}
else if (isset($_POST['download_route_expense']) && isset($_POST['date_from']) && isset($_POST['date_to'])) {
	$download_route_expense = $_POST['download_route_expense'];
	$date_from=$_POST['date_from'];
	$date_to=$_POST['date_to'];
	$data=[];
	$indirect_data=$db->query("SELECT * FROM 3pl WHERE created_at>='$date_from' AND created_at<='$date_to'");
	$haulage_data=$db->query("SELECT * FROM haulage WHERE created_at>='$date_from' AND created_at<='$date_to'");
	$direct_data=$db->query("SELECT * FROM direct_outload WHERE created_at>='$date_from' AND created_at<='$date_to'");
	if($indirect_data->num_rows>0) {
	    while($indirect=$indirect_data->fetch_assoc()) {
            $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$indirect['driver_id']."'")->fetch_assoc();
            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
            $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
            $ind_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$ind_s_d['receiving_location']."'")->fetch_assoc();
            
            $data1['date']=$indirect['created_at'];
            $data1['id']=$indirect['id'].'-IND';
            $data1['driver']=$driver_data['transactional_acc_name']??$indirect['driver_id'];
            $data1['vehicle_name']=$v_r['coa_detail'];
            if($v_r['v_size']==1) {
                $data1['size']=20;
                $data1['paishgee']=$indirect['expense_20ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$indirect['expense_20ft'];
            } else if($v_r['v_size']==2) {
                $data1['size']=40;
                $data1['paishgee']=$indirect['expense_40ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$indirect['expense_40ft'];
            }
            $data1['destination_code']=$indirect['destination_code'];
            $data1['destination_name']=$ind_r_l['receiving_location'];
            $data[]=$data1;
            $data1=[]; 
	    }
	}
	if($haulage_data->num_rows>0) {
	    while($haulage=$haulage_data->fetch_assoc()) {
	        $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$haulage['driver_id']."'")->fetch_assoc();
	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
	        $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
	        $haulage_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$haulage_s_d['receiving_location']."'")->fetch_assoc();
	        
	        $data1['date']=$haulage['created_at'];
	        $data1['id']=$haulage['id'].'-HO';
	        $data1['driver']=$driver_data['transactional_acc_name']??$haulage['driver_id'];
            $data1['vehicle_name']=$v_r['coa_detail'];
            if($v_r['v_size']==1) {
                $data1['size']=20;
                $data1['paishgee']=$haulage['expense_20ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$haulage['expense_20ft'];
            } else if($v_r['v_size']==2) {
                $data1['size']=40;
                $data1['paishgee']=$haulage['expense_40ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$haulage['expense_40ft'];
            }
            $data1['destination_code']=$haulage['destination_code'];
            $data1['destination_name']=$haulage_r_l['receiving_location'];
            $data[]=$data1;
            $data1=[];
	    }
	}
	if($direct_data->num_rows>0) {
	    while($direct=$direct_data->fetch_assoc()) {
            $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$direct['driver_id']."'")->fetch_assoc();
	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
	        $direct_s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
	        
	        $data1['date']=$direct['created_at'];
	        $data1['id']=$direct['id'].'-DO';
	        $data1['driver']=$driver_data['transactional_acc_name']??$direct['driver_id'];
            $data1['vehicle_name']=$v_r['coa_detail'];
            if($v_r['v_size']==1) {
                $data1['size']=20;
                $data1['paishgee']=$direct['expense_20ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$direct['expense_20ft'];
            } else if($v_r['v_size']==2) {
                $data1['size']=40;
                $data1['paishgee']=$direct['expense_40ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$direct['expense_40ft'];
            }
            $data1['destination_code']=$direct['destination_code'];
            $data1['destination_name']=$direct_s_d['customer_name'];
            $data[]=$data1;
            $data1=[];
	    }
	}
function get_column_names()
{
    $row1[0]='Date';
    $row1[1]='Bility #';
    $row1[2]='Driver';
    $row1[3]='Vehicle';
    $row1[4]='Size';
    $row1[5]='Dist. Code';
    $row1[6]='Distribution';
    $row1[7]='Paishgee';
    $row1[9]='Total';
    return $row1;
}
function get_data($data) {
    $final_data=[];
    foreach($data as $row) {
            $new_data[0]=$row['date'];
            $new_data[1]=$row['id'];
            $new_data[2]=$row['driver'];
            $new_data[3]=$row['vehicle_name'];
            $new_data[4]=$row['size'];
            $new_data[5]=$row['destination_code'];
            $new_data[6]=$row['destination_name'];
            $new_data[7]=$row['paishgee'];
            $new_data[9]=$row['total'];
            $final_data[]=$new_data;
            $new_data=[];
    }
    return $final_data;
}
    $col_names=get_column_names();
    $col_data=get_data($data);
    $final_data=[];
    $final_data[]=$col_names;
    foreach($col_data as $row) {
        $final_data[]=$row;
    }

$filename = 'csv_files/route_expense.csv';

// open csv file for writing
$f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');

if ($f === false) {
    die('Error opening the file ' . $filename);
}

// write each row at a time to a file
foreach ($final_data as $row) {
    fputcsv($f, $row);
}

// close the file
fclose($f);
    
	
        $arr[0]="ok";
        echo json_encode($arr);
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

}
else if (isset($_POST['download_transaction_history']) && isset($_POST['date_from']) && isset($_POST['date_to'])) {
	$download_transaction_history = $_POST['download_transaction_history'];
	$date_from=$_POST['date_from'];
	$date_to=$_POST['date_to'];
	$pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
	$data=[];
	$indirect_data=$db->query("SELECT * FROM 3pl WHERE created_at>='$date_from' AND created_at<='$date_to'");
	$haulage_data=$db->query("SELECT * FROM haulage WHERE created_at>='$date_from' AND created_at<='$date_to'");
	$direct_data=$db->query("SELECT * FROM direct_outload WHERE created_at>='$date_from' AND created_at<='$date_to'");
	if($indirect_data->num_rows>0) {
	    while($indirect=$indirect_data->fetch_assoc()) {
            $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$indirect['driver_id']."'")->fetch_assoc();
            $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
            $ind_s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
            $ind_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$ind_s_d['receiving_location']."'")->fetch_assoc();
            $ind_s_l=$db->query("SELECT * FROM sending_location WHERE id='".$ind_s_d['sending_location']."'")->fetch_assoc();
            $city=$db->query("SELECT * FROM city_om WHERE id='".$ind_s_d['city']."'")->fetch_assoc();
            $indirect_list=$db->query("SELECT * FROM 3pl_lists WHERE 3pl_id='".$indirect['id']."'");
            if($indirect_list->num_rows>0) {
                $pallet=0;
                $stock=0;
                while($row=$indirect_list->fetch_assoc()) {
                    $goods_table=$row['goods_table'];
                    $goods_id=$row['goods_id'];
                    $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                    $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                    if($pallet_result!='') {
                        $pallet+=$row['qty'];
                    } else {
                        $stock+=$row['qty'];
                    }
                }
            }
            
            $data1['date']=$indirect['created_at'];
            $data1['time']=$indirect['time'];
            $data1['id']=$indirect['id'].'-IND';
            $data1['driver']=$driver_data['transactional_acc_name']??$indirect['driver_id'];
            $data1['vehicle_name']=$v_r['coa_detail'];
            if($v_r['v_size']==1) {
                $data1['size']=20;
            } else if($v_r['v_size']==2) {
                $data1['size']=40;
            }
            $data1['source_name']=$ind_s_l['sending_location'];
            $data1['destination_code']=$indirect['destination_code'];
            $data1['destination_name']=$ind_r_l['receiving_location'];
            $data1['city']=$city['city'];
            $data1['stn_no']=$indirect['stn_no'];
            $data1['pallet']=$pallet;
            $data1['stock']=$stock;
            $data1['total']=$stock+$pallet;
            $data[]=$data1;
            $data1=[]; 
	    }
	}
	if($haulage_data->num_rows>0) {
	    while($haulage=$haulage_data->fetch_assoc()) {
	        $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$haulage['driver_id']."'")->fetch_assoc();
	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
	        $haulage_s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage['source_code']."' AND receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
	        $haulage_r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$haulage_s_d['receiving_location']."'")->fetch_assoc();
	        $haulage_s_l=$db->query("SELECT * FROM sending_location WHERE id='".$haulage_s_d['sending_location']."'")->fetch_assoc();
	        $city=$db->query("SELECT * FROM city_om WHERE id='".$haulage_s_d['city']."'")->fetch_assoc();
	        $haulage_list=$db->query("SELECT * FROM haulage_lists WHERE h_id='".$haulage['id']."'");
            if($haulage_list->num_rows>0) {
                $pallet=0;
                $stock=0;
                while($row=$haulage_list->fetch_assoc()) {
                    $goods_table=$row['goods_table'];
                    $goods_id=$row['goods_id'];
                    $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                    $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                    if($pallet_result!='') {
                        $pallet+=$row['qty'];
                    } else {
                        $stock+=$row['qty'];
                    }
                }
            }
	        
	        $data1['date']=$haulage['created_at'];
	        $data1['time']=$haulage['time'];
	        $data1['id']=$haulage['id'].'-HO';
	        $data1['driver']=$driver_data['transactional_acc_name']??$haulage['driver_id'];
            $data1['vehicle_name']=$v_r['coa_detail'];
            if($v_r['v_size']==1) {
                $data1['size']=20;
                $data1['paishgee']=$haulage['expense_20ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$haulage['expense_20ft'];
            } else if($v_r['v_size']==2) {
                $data1['size']=40;
                $data1['paishgee']=$haulage['expense_40ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$haulage['expense_40ft'];
            }
            $data1['source_name']=$haulage_s_l['sending_location'];
            $data1['destination_code']=$haulage['destination_code'];
            $data1['destination_name']=$haulage_r_l['receiving_location'];
            $data1['city']=$city['city'];
            $data1['stn_no']=$haulage['stn_no'];
            $data1['pallet']=$pallet;
            $data1['stock']=$stock;
            $data1['total']=$stock+$pallet;
            $data[]=$data1;
            $data1=[];
	    }
	}
	if($direct_data->num_rows>0) {
	    while($direct=$direct_data->fetch_assoc()) {
            $driver_data=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".$direct['driver_id']."'")->fetch_assoc();
	        $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
	        $direct_s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$direct['destination_code']."'")->fetch_assoc();
	        $city=$db->query("SELECT * FROM city_om WHERE id='".$direct_s_d['city']."'")->fetch_assoc();
	        $direct_list=$db->query("SELECT * FROM do_lists WHERE do_id='".$direct['id']."'");
            if($direct_list->num_rows>0) {
                $pallet=0;
                $stock=0;
                while($row=$direct_list->fetch_assoc()) {
                    $goods_table=$row['goods_table'];
                    $goods_id=$row['goods_id'];
                    $goods_data=$db->query("SELECT * FROM $goods_table WHERE id='$goods_id'")->fetch_assoc();
                    $pallet_result=(array_search($goods_data['article_number']??$goods_data['material_code'],$pallet_array,true));
                    if($pallet_result!='') {
                        $pallet+=$row['qty'];
                    } else {
                        $stock+=$row['qty'];
                    }
                }
            }
	        
	        $data1['date']=$direct['created_at'];
	        $data1['date']=$direct['time'];
	        $data1['id']=$direct['id'].'-DO';
	        $data1['driver']=$driver_data['transactional_acc_name']??$direct['driver_id'];
            $data1['vehicle_name']=$v_r['coa_detail'];
            if($v_r['v_size']==1) {
                $data1['size']=20;
                $data1['paishgee']=$direct['expense_20ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$direct['expense_20ft'];
            } else if($v_r['v_size']==2) {
                $data1['size']=40;
                $data1['paishgee']=$direct['expense_40ft'];
                // $data1['other']=$expense2['others'];
                $data1['total']=$direct['expense_40ft'];
            }
            $data1['source_name']='';
            $data1['destination_code']=$direct['destination_code'];
            $data1['destination_name']=$direct_s_d['customer_name'];
            $data1['city']=$city['city'];
            $data1['stn_no']=$direct['stn_no'];
            $data1['pallet']=$pallet;
            $data1['stock']=$stock;
            $data1['total']=$stock+$pallet;
            $data[]=$data1;
            $data1=[];
	    }
	}
function get_column_names()
{
    $row1[0]='Date';
    $row1[1]='Time';
    $row1[2]='Source Name';
    $row1[3]='Ship-To Party';
    $row1[4]='Distributor Name';
    $row1[5]='City';
    $row1[6]='Out-Load Number';
    $row1[7]='Plate Number';
    $row1[8]='Driver Name';
    $row1[9]='Bill-T No.';
    $row1[10]='Stock';
    $row1[11]='Total Pallets';
    $row1[12]='Extra Pallets';
    $row1[13]='Remarks';
    $row1[14]='Total Stock';
    return $row1;
}
function get_data($data) {
    $final_data=[];
    foreach($data as $row) {
            $new_data[0]=$row['date'];
            $new_data[1]=$row['time'];
            $new_data[2]=$row['source_name'];
            $new_data[3]=$row['destination_code'];
            $new_data[4]=$row['destination_name'];
            $new_data[5]=$row['city'];
            $new_data[6]=$row['stn_no'];
            $new_data[7]=$row['vehicle_name'];
            $new_data[8]=$row['driver'];
            $new_data[9]=$row['id'];
            $new_data[10]=$row['stock'];
            $new_data[11]=$row['pallet'];
            $new_data[12]='';
            $new_data[13]='';
            $new_data[14]=$row['total'];
            $final_data[]=$new_data;
            $new_data=[];
    }
    return $final_data;
}
    $col_names=get_column_names();
    $col_data=get_data($data);
    $final_data=[];
    $final_data[]=$col_names;
    foreach($col_data as $row) {
        $final_data[]=$row;
    }

$filename = 'csv_files/transaction_history.csv';

// open csv file for writing
$f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');

if ($f === false) {
    die('Error opening the file ' . $filename);
}

// write each row at a time to a file
foreach ($final_data as $row) {
    fputcsv($f, $row);
}

// close the file
fclose($f);
    
	
        $arr[0]="ok";
        echo json_encode($arr);
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

}
else if (isset($_POST['download_freight_outward']) && isset($_POST['date_from']) && isset($_POST['date_to'])) {
	$download_freight_outward = $_POST['download_freight_outward'];
	$date_from=$_POST['date_from'];
	$date_to=$_POST['date_to'];
	$data=[];
	$pallet_array=['p1'=>'800-000-525','p2'=>'800-000-508','p3'=>'RM-009'];
    $total_freight=0;
	
	
	
	$indirect_data=$db->query("SELECT * FROM 3pl WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
    $haulage_data=$db->query("SELECT * FROM haulage WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
    $direct_data=$db->query("SELECT * FROM direct_outload WHERE confirmation_status='1' AND created_at>='$date_from' AND created_at<='$date_to'");
    $return_data=$db->query("SELECT * FROM return_outload WHERE inload !='' AND created_at>='$date_from' AND created_at<='$date_to'");
    
    // indirect start
	if($indirect_data->num_rows>0) {
        while($indirect=$indirect_data->fetch_assoc()) {
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($indirect)) {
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
                            $status1=1;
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
                          
                            
                            
                            
                            
                            
                        $data1['created_at']=$indirect['created_at'];
                        $data1['id']=$indirect['id'].'-IND';
                        $data1['source_code']=$indirect['source_code'];
                        $data1['destination_code']=$indirect['destination_code'];
                        if(isset($indirect)) {
                            $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
                            if(isset($s_d)) {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            $data1['destination_location']=$receiving_location['receiving_location'];
                        }
                        
                        
                        $data1['stn_no']=$indirect['stn_no'];
                    	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
                        $data1['vehicle_name']=$v_r['coa_detail'];
                        // $data1['vehicle_name']="Vehicle name";
                        $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                        $data1['qty']=$list1['qty'];
                        $data1['freight_outward']=$indirect['freight_outward']??'0';
                        $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                        $data1['net_weight']=$net_weight;
                        $data1['discount']="0%";
                        $data1['amount']=$amount1??0;
                        $total1+=$data1['amount'];  
                        $data1['table']="indirect";
                        $data[]=$data1;
                        $data1=[];
                            
                            
                    
                        $count++;
                        } else {
                        
                        }
                    }   
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
                    $status1=0;
                    $total1=0;
        }
	}
    // indirect end	
    // haulage start
	if($haulage_data->num_rows>0) {
        while($haulage=$haulage_data->fetch_assoc()) {
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($haulage)) {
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
                            $status1=1;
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
                    
                    
                    
                    
                    
                    
                        $data1['created_at']=$haulage['created_at'];
                        $data1['id']=$haulage['id'].'-HO';
                        $data1['source_code']=$haulage['source_code'];
                        $data1['destination_code']=$haulage['destination_code'];
                        if(isset($haulage)) {
                            $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE receiving_code='".$haulage['destination_code']."'")->fetch_assoc();
                            if(isset($s_d)) {
                                $receiving_location=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
                                $city=$db->query("SELECT * FROM city_om WHERE id='".$s_d['city']."'")->fetch_assoc();
                            }
                            $data1['destination_location']=$receiving_location['receiving_location'];
                        }
                        
                        
                        $data1['stn_no']=$haulage['stn_no'];
                    	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$haulage['vehicle_no']."'")->fetch_assoc();
                        $data1['vehicle_name']=$v_r['coa_detail'];
                        // $data1['vehicle_name']="Vehicle name";
                        $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                        $data1['qty']=$list1['qty'];
                        $data1['freight_outward']=$haulage['freight_outward']??'0';
                        $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??$goods_data['wt']);
                        $data1['net_weight']=$net_weight;
                        $data1['discount']="0%";
                        $data1['amount']=$amount1??0;
                        $total1+=$data1['amount'];
                        $data1['table']="haulage";
                        $data[]=$data1;
                        $data1=[];
                            
                            
                    
                        $count++;
                        } else {
                            
                        }
                    }
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
            $status1=0;
            $total1=0;
        }
	}
    // haulage end
    // direct start
	if($direct_data->num_rows>0) {
        while($direct=$direct_data->fetch_assoc()) {
            $count=1;
            $total1=0;
            $status1=0;
            if(isset($direct)) {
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
                            $status1=1;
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
                    
                    
                    
                    
                    
                    
                        $data1['created_at']=$direct['created_at'];
                        $data1['id']=$direct['id'].'-DO';
                        $data1['source_code']=$direct['source_code'];
                        $data1['destination_code']=$direct['destination_code'];
                        if(isset($direct)) {
                            $s_d=$db->query("SELECT * FROM direct_source_destination WHERE customer_code='".$list1['destination_code']."'")->fetch_assoc();
                            if(isset($s_d)) {
                                $data1['destination_location']=$s_d['customer_name'];
                            }
                        }
                        
                        
                        $data1['stn_no']=$list1['stn_no'];
                    	$v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$direct['vehicle_no']."'")->fetch_assoc();
                        $data1['vehicle_name']=$v_r['coa_detail'];
                        // $data1['vehicle_name']="Vehicle name";
                        $data1['article_code']=$goods_data['article_number']??$goods_data['material_code'];
                        $data1['qty']=$list1['qty'];
                        $data1['freight_outward']=$freight_outward;
                        $data1['weight_kg']=$goods_data['weight_kg']??($goods_data['wtkg']??($goods_data['wt']??$goods_data['conversion']));
                        $data1['net_weight']=$net_weight;
                        $data1['discount']="0%";
                        $data1['amount']=$amount1??0;
                        $total1+=$data1['amount'];
                        $data1['table']="direct";
                        $data[]=$data1;
                        $data1=[];
                            
                            
                    
                        $count++;
                        } else {
                            
                        }
                    }
                    if($status1==1) {
                        $data2['total1']=number_format($total1, 2, '.', "");
                        $data[]=$data2;
                        $data2=[];
                    }
                }
            }
            $status1=0;
            $total1=0;
        }
	}
    // direct end	
    
    

function get_column_names()
{
    $row1[0]='Date';
    $row1[1]='SUPPLY POINT';
    $row1[2]='Customer/Distributor/ Warehouse BASIS CODE';
    $row1[3]='Customer/Distributor/ Warehouse NAME';
    // $row1[4]='Shipment Number';
    $row1[4]='Vehicle Reg.#';
    $row1[5]='Bill-T No';
    $row1[6]='Article Code';
    $row1[7]='Quantity PHC';
    $row1[8]='Rates/Ton';
    // $row1[10]='SKU Weight Kg';
    // $row1[11]='Net Weight Ton';
    // $row1[12]='Discount Factor';
    $row1[9]='Amount';
    return $row1;
}
function get_data($data) {
    $final_data=[];
    foreach($data as $row) {
        if(isset($row['total1'])) {
            $new_data[0]='';
            $new_data[1]='';
            $new_data[2]='';
            $new_data[3]='';
            // $new_data[4]=$row['stn_no'];
            $new_data[4]='';
            $new_data[5]='';
            $new_data[6]='';
            $new_data[7]='';
            $new_data[8]='Total';
            // $new_data[10]=$row['weight_kg'];
            // $new_data[11]=$row['net_weight'];
            // $new_data[12]=$row['discount'];
            $new_data[9]=$row['total1'];
            $final_data[]=$new_data;
            $new_data=[]; 
        } else {
            $new_data[0]=$row['created_at'];
            $new_data[1]=$row['source_code'];
            $new_data[2]=$row['destination_code'];
            $new_data[3]=$row['destination_location'];
            // $new_data[4]=$row['stn_no'];
            $new_data[4]=$row['vehicle_name'];
            $new_data[5]=$row['id'];
            $new_data[6]=$row['article_code'];
            $new_data[7]=$row['qty'];
            $new_data[8]=$row['freight_outward'];
            // $new_data[10]=$row['weight_kg'];
            // $new_data[11]=$row['net_weight'];
            // $new_data[12]=$row['discount'];
            $new_data[9]=$row['amount'];
            $final_data[]=$new_data;
            $new_data=[];
        }
        
    }
    return $final_data;
}
    $col_names=get_column_names();
    $col_data=get_data($data);
    $final_data=[];
    $final_data[]=$col_names;
    foreach($col_data as $row) {
        $final_data[]=$row;
    }

$filename = 'csv_files/freight_outward.csv';

// open csv file for writing
$f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');

if ($f === false) {
    die('Error opening the file ' . $filename);
}

// write each row at a time to a file
foreach ($final_data as $row) {
    fputcsv($f, $row);
}

// close the file
fclose($f);
    
	
        $arr[0]="ok";
        $arr[1]=$data;
        echo json_encode($arr);
	// 	$arr = [];
	// 	$arr[0]=$query;
	// 	echo json_encode($arr);

}
else if(isset($_POST['coa_num1']) && isset($_POST['slip1']) && isset($_POST['slip_date1']) && isset($_POST['qty1']) && isset($_POST['cost1']) && isset($_POST['status'])) {
    $coa_num=$_POST['coa_num1'];
    $slip=$_POST['slip1'];
    $slip_date=$_POST['slip_date1'];
    $qty=$_POST['qty1'];
    $cost=$_POST['cost1'];
    $status=$_POST['status'];
    $no_rows=0;
    $tot_kms=0;
    // $diesel_expense=$db->query("SELECT * FROM diesel_expense WHERE v_no='$coa_num'");
    $data1='';
    $data2='';
    // if($diesel_expense->num_rows>0) {
        // $row=$db->query("SELECT * FROM diesel_expense WHERE v_no='$coa_num' ORDER BY id DESC LIMIT 1")->fetch_assoc();
        $pl3=$db->query("SELECT * FROM 3pl WHERE created_at>='".$slip_date."' AND vehicle_no='$coa_num'");
        if($pl3->num_rows>0) {
            $no_rows+=$pl3->num_rows;
            $data2.='<div class="col-md-12 col-lg-8 border border-dark p-3 ml-2" style=" margin-left:-19px;margin-bottom: 10px">
                    <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                      <thead>
                        <tr>
                          <th class="" style="border:1px solid black;">
                            <center>Date</center>
                          </th>
                          <th class="" style="border:1px solid black;">
                            <center>vehicle No.</center>
                          </th>
                          <th class="" style="border:1px solid black;">
                            <center>Km</center>
                          </th>
                        </tr>
                      </thead>
                      <tbody id="purchase_order_table2">
                        ';
            while($pl3_row=$pl3->fetch_assoc()) {
                $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='".$pl3_row['source_code']."' AND receiving_code='".$pl3_row['destination_code']."'")->fetch_assoc();
                $tot_kms+=$s_d['km'];
                $data2.='<tr>
                            <td>
                                <input type="date" name="issue_date2" id="issue_date2" placeholder="" class="w-100" value="'.$pl3_row['created_at'].'" readonly>
                            </td>
                            <td>
                                <input type="text" name="vehicle_no2" id="vehicle_no2" placeholder="" class="w-100" value="'.$pl3_row['vehicle_no'].'" readonly>
                            </td>
                            <td>
                                <input type="text" name="km2" id="km2" placeholder="" class="w-100" value="'.$s_d['km'].'" ste="any" readonly>
                            </td>
                        </tr>';
            }
        }
        $haulage1=$db->query("SELECT * FROM haulage WHERE created_at>='".$slip_date."' AND vehicle_no='$coa_num'");
        if($haulage1->num_rows>0) {
            $no_rows+=$haulage1->num_rows;
            if($data2=='') {
                $data2.='<div class="col-md-12 col-lg-8 border border-dark p-3 ml-2" style=" margin-left:-19px;margin-bottom: 10px">
                    <table id="data-table" class="table table-bordered" style="color:black; border:1px solid black">
                      <thead>
                        <tr>
                          <th class="" style="border:1px solid black;">
                            <center>Date</center>
                          </th>
                          <th class="" style="border:1px solid black;">
                            <center>vehicle No.</center>
                          </th>
                          <th class="" style="border:1px solid black;">
                            <center>Km</center>
                          </th>
                        </tr>
                      </thead>
                      <tbody id="purchase_order_table2">
                        ';
            }
            while($haulage_row=$haulage1->fetch_assoc()) {
                $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$haulage_row['source_code']."' AND receiving_code='".$haulage_row['destination_code']."'")->fetch_assoc();
                $tot_kms+=$s_d['km'];
                $data2.='
                        <tr>
                            <td>
                                <input type="date" name="issue_date2" id="issue_date2" placeholder="" class="w-100" value="'.$haulage_row['created_at'].'" readonly>
                            </td>
                            <td>
                                <input type="text" name="vehicle_no2" id="vehicle_no2" placeholder="" class="w-100" value="'.$haulage_row['vehicle_no'].'" readonly>
                            </td>
                            <td>
                                <input type="text" name="km2" id="km2" placeholder="" class="w-100" value="'.$s_d['km'].'" step="any" readonly>
                            </td>
                        </tr>
                        
                          
                          
                          
                          
                      ';
            }
        }
        if($data2!='') {
            $data2.='</tbody>
                    </table>
                </div>';
        }
        $direct1=$db->query("SELECT * FROM direct_outload WHERE created_at>='".$row['created_at']."' AND vehicle_no='$coa_num'");
        if($direct1->num_rows>0) {
            $no_rows+=$direct1->num_rows;
        }
    // }
    $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$coa_num."'")->fetch_assoc();
    $data1.="<tr>
                        <td>
                            <input type='date' name='diesel_date' id='diesel_date' placeholder='' class='w-100' value='".$slip_date."'>
                        </td>
                        <td>
                            <input type='text' name='diesel_slip' id='diesel_slip' placeholder='' class='w-100' value='".$slip."'>
                        </td>
                        <td>
                            <input type='diesel_v_no' name='diesel_v_no' id=''placeholder='' class='w-100' value='".$v_r1['coa_detail']."' readonly>
                            <input type='hidden' name='diesel_v_code' id=''placeholder='' class='w-100' value='".$v_r1['coa_num']."' readonly>
                        </td>
                        <td>
                            <input type='number' name='diesel_qty' id='diesel_qty' placeholder='' class='w-100' onkeyup='add_item2()' step='any' value='".$qty."'>
                        </td>
                        <td>
                            <input type='text' name='diesel_average' id='diesel_average' placeholder='' class='w-100' value='".number_format($tot_kms/$qty,2)."' readonly>
                            <input type='hidden' name='diesel_kms' id='diesel_kms' placeholder='' class='w-100' value='".$tot_kms."' readonly>
                        </td>
                        <td>
                            <input type='text' name='diesel_trips' id='diesel_trips' placeholder='' class='w-100' value='".$no_rows."' step='any' readonly>
                        </td>
                        <td>
                            <input type='text' name='diesel_cost' id='diesel_cost' step='any' placeholder='' class='w-100' value='".$cost."'>
                        </td>
                        <td>
                            <input type='text' name='status1' id='status1' step='any' placeholder='' class='w-100' value='".$status."' readonly>
                        </td>
                        <td class='text-center'>
                            <a style='text-decoration:none;cursor:pointer;' onclick='removeItem1(event)'><i class='fa fa-trash'></i></a>
                        </td>
                    </tr>";
    $new_data['data1']=$data1;
    $new_data['data2']=$data2;
    echo json_encode($new_data);
}

























