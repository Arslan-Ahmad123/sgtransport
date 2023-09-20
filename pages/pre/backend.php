<?php
include '../includes/connection.php';
session_start();
extract($_POST);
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
}
if (isset($_POST['pro_cat_m'])) {
	$pro_cat_m = $_POST['pro_cat_m'];
	$query = "INSERT INTO product_categories(category_name) VALUES('$pro_cat_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_unit_m'])) {
	$pro_cat_m = $_POST['pro_unit_m'];
	$query = "INSERT INTO product_unit(product_unit) VALUES('$pro_unit_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['add_type'])) {
	$add_type = $_POST['add_type'];
	$query = "INSERT INTO customer_type(cust_type) VALUES('$add_type')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['add_type1'])) {
	$add_type = $_POST['add_type1'];
	$query = "INSERT INTO vendor_type(cust_type) VALUES('$add_type')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['add_area'])) {
	$add_area = $_POST['add_area'];
	$query = "INSERT INTO customer_area(cust_area) VALUES('$add_area')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['add_area1'])) {
	$add_area = $_POST['add_area1'];
	$query = "INSERT INTO vendor_area(cust_area) VALUES('$add_area')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_dep_m'])) {
	$pro_dep_m = $_POST['pro_dep_m'];
	$query = "INSERT INTO product_deparment(product_deparment) VALUES('$pro_dep_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['cate_m'])) {
	$cate_m = $_POST['cate_m'];
	$query = "INSERT INTO customer_category(cust_cat) VALUES('$cate_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['cate_m1'])) {
	$cate_m = $_POST['cate_m1'];
	$query = "INSERT INTO vendor_category(cust_cat) VALUES('$cate_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_class_m'])) {
	$pro_class_m = $_POST['pro_class_m'];
	$query = "INSERT INTO product_item_class(item_class) VALUES('$pro_class_m')";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['load_cat'])) {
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
}
if (isset($_POST['load_category'])) {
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
}
if (isset($_POST['load_category1'])) {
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
}
if (isset($_POST['load_unit'])) {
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
}
if (isset($_POST['load_type'])) {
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
}
if (isset($_POST['load_type1'])) {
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
}
if (isset($_POST['load_area'])) {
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
}
if (isset($_POST['load_area1'])) {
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
}
if (isset($_POST['load_dep'])) {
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
}
if (isset($_POST['load_class'])) {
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
}
if (isset($_POST['pro_cat_name']) && isset($_POST['pro_cat_id'])) {
	$pro_cat_name = $_POST['pro_cat_name'];
	$pro_cat_id = $_POST['pro_cat_id'];
	$query = "UPDATE product_categories SET category_name = '$pro_cat_name' WHERE id='$pro_cat_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_unit_name']) && isset($_POST['pro_unit_id'])) {
	$pro_unit_name = $_POST['pro_unit_name'];
	$pro_unit_id = $_POST['pro_unit_id'];
	$query = "UPDATE product_unit SET product_unit = '$pro_unit_name' WHERE id='$pro_unit_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['edit_type']) && isset($_POST['edit_type_name'])) {
	$edit_type = $_POST['edit_type'];
	$edit_type_name = $_POST['edit_type_name'];
	$query = "UPDATE customer_type SET cust_type = '$edit_type_name' WHERE id='$edit_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['read_pro_records_sale_1'])) {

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
}
if (isset($_POST['edit_type1']) && isset($_POST['edit_type_name1'])) {
	$edit_type = $_POST['edit_type1'];
	$edit_type_name = $_POST['edit_type_name1'];
	$query = "UPDATE vendor_type SET cust_type = '$edit_type_name' WHERE id='$edit_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_dep_name']) && isset($_POST['pro_dep_id'])) {
	$pro_dep_name = $_POST['pro_dep_name'];
	$pro_dep_id = $_POST['pro_dep_id'];
	$query = "UPDATE product_deparment SET product_deparment = '$pro_dep_name' WHERE id='$pro_dep_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_class_name']) && isset($_POST['pro_class_id'])) {
	$pro_class_name = $_POST['pro_class_name'];
	$pro_class_id = $_POST['pro_class_id'];
	$query = "UPDATE product_item_class SET item_class = '$pro_class_name' WHERE id='$pro_class_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['m_edit_cate']) && isset($_POST['e_name_cate'])) {
	$m_edit_cate = $_POST['m_edit_cate'];
	$e_cate_name = $_POST['e_name_cate'];
	$query = "UPDATE customer_category SET cust_cat = '$e_cate_name' WHERE id='$m_edit_cate'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['m_edit_cate1']) && isset($_POST['e_name_cate1'])) {
	$m_edit_cate = $_POST['m_edit_cate1'];
	$e_cate_name = $_POST['e_name_cate1'];
	$query = "UPDATE vendor_category SET cust_cat = '$e_cate_name' WHERE id='$m_edit_cate'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['m_edit_area']) && isset($_POST['e_name_area'])) {
	$m_edit_area = $_POST['m_edit_area'];
	$e_name_area = $_POST['e_name_area'];
	$query = "UPDATE customer_area SET cust_area = '$e_name_area' WHERE id='$m_edit_area'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['m_edit_area1']) && isset($_POST['e_name_area1'])) {
	$m_edit_area = $_POST['m_edit_area1'];
	$e_name_area = $_POST['e_name_area1'];
	$query = "UPDATE vendor_area SET cust_area = '$e_name_area' WHERE id='$m_edit_area'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_unit_m_d'])) {
	$pro_unit_m_d = $_POST['pro_unit_m_d'];
	$query = "DELETE FROM product_unit WHERE id = '$pro_unit_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['cate_m_d'])) {
	$cate_m_d = $_POST['cate_m_d'];
	$query = "DELETE FROM customer_category WHERE id = '$cate_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['cate_m_d1'])) {
	$cate_m_d = $_POST['cate_m_d1'];
	$query = "DELETE FROM vendor_category WHERE id = '$cate_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['del_type'])) {
	$del_type = $_POST['del_type'];
	$query = "DELETE FROM customer_type WHERE id = '$del_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['del_type1'])) {
	$del_type = $_POST['del_type1'];
	$query = "DELETE FROM vendor_type WHERE id = '$del_type'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['add_area_del'])) {
	$add_area_del = $_POST['add_area_del'];
	$query = "DELETE FROM customer_area WHERE id = '$add_area_del'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['add_area_del1'])) {
	$add_area_del = $_POST['add_area_del1'];
	$query = "DELETE FROM vendor_area WHERE id = '$add_area_del'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_cat_m_d'])) {
	$pro_cat_m_d = $_POST['pro_cat_m_d'];
	$query = "DELETE FROM product_categories WHERE id = '$pro_cat_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_dep_m_d'])) {
	$pro_dep_m_d = $_POST['pro_dep_m_d'];
	$query = "DELETE FROM product_deparment WHERE id = '$pro_dep_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {
		echo 0;
	}
}
if (isset($_POST['pro_class_m_d'])) {
	$pro_class_m_d = $_POST['pro_class_m_d'];
	$query = "DELETE FROM product_item_class WHERE id = '$pro_class_m_d'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	} else {

		echo 0;
	}
}
if (isset($_POST['del_p_id'])) {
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
}
if (isset($_POST['del_c_id'])) {
	$p_id = $_POST['del_c_id'];

	$q = "DELETE FROM customer_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['del_c_id1'])) {
	$p_id = $_POST['del_c_id1'];

	$q = "DELETE FROM vendor_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['del_misc_id'])) {
	$p_id = $_POST['del_misc_id'];

	$q = "DELETE FROM misc_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['del_vendor_id'])) {
	$p_id = $_POST['del_vendor_id'];

	$q = "DELETE FROM vendor_account WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['del_whole_id'])) {
	$p_id = $_POST['del_whole_id'];

	$q = "DELETE FROM employee_aacount WHERE id='$p_id'";
	$db->query($q);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['inactive_p_id'])) {
	$p_id = $_POST['inactive_p_id'];
	$query = "UPDATE products SET status = 0 WHERE id= '$p_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	}
}
if (isset($_POST['active_p_id'])) {
	$p_id = $_POST['active_p_id'];
	$query = "UPDATE products SET status = 1 WHERE id= '$p_id'";
	if ($db->query($query)) {
		mysqli_close($db);
		echo 1;
	}
}
if (isset($_POST['value_cat'])) {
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


}
if (isset($_POST['vendor_id'])) {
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
if (isset($_POST['cust_id'])) {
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
}
if (isset($_POST['loader_id_info'])) {
	$data = array();
	$loader_id = $_POST['loader_id_info'];
	$query = "SELECT * FROM loader WHERE id = '$loader_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	$data[0] = $result['l_code'];
	$data[1] = ucfirst($result['f_name']).' '.ucfirst($result['l_name']);
    mysqli_close($db);
	echo json_encode($data);
}
if (isset($_POST['misc_id'])) {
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
}
if (isset($_POST['whole_id'])) {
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
}
if (isset($_POST['readrecord'])) {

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
}
if (isset($_POST['readrecord_loader'])) {

	$data = '';
	$q = "select * from loader";
	$exe = $db->query($q);

	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result['l_code'] . '</td>
					<td style="text-align:center; color:black">' . ucfirst($result['f_name']) .' '.ucfirst($result['l_name']). '</td>
					<td style="text-align:center; color:black">' . $result['cnic']. '</td>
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
}
if (isset($_POST['readrecord1'])) {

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
					<td style="text-align:center; color:black">' . $result['acc_mobile']. '</td>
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
}
if (isset($_POST['read_pro_records'])) {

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
}
if (isset($_POST['read_cat_records'])) {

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
}
if (isset($_POST['read_pro_records_sale'])) {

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
}
if (isset($_POST['add_product_id_return']) && isset($_POST['adder_id_pro_return'])) {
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

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1('.$result['id'].')" onclick="func1('.$result['id'].')" onchange="func1('.$result['id'].')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' .$result['id'].')" onclick="func_price(' .$result['id'].')" onchange="func_price(' .$result['id'].')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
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

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1('.$result['id'].')" onclick="func1('.$result['id'].')" onchange="func1('.$result['id'].')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' .$result['id'].')" onchange="func_price(' .$result['id'].')" onclick="func_price(' .$result['id'].')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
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
}
if (isset($_POST['add_product_id_sale']) && isset($_POST['adder_id'])) {
	$id = $_POST['add_product_id_sale'];
	$adder_id = $_POST['adder_id'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$pro_pur_amount = $pro_result['pro_sale_rate'];
	$checking = $db->query("SELECT * FROM sale_invoice_pro_list WHERE pro_id='$id' AND adder_id='$adder_id'");
	if($checking->num_rows==0){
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

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1('.$result['id'].')" onclick="func1('.$result['id'].')" onchange="func1('.$result['id'].')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' .$result['id'].')" onclick="func_price(' .$result['id'].')" onchange="func_price(' .$result['id'].')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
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

					'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1('.$result['id'].')" onclick="func1('.$result['id'].')" onchange="func1('.$result['id'].')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' .$result['id'].')" onchange="func_price(' .$result['id'].')" onclick="func_price(' .$result['id'].')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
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
}
if (isset($_POST['add_product_id'])) {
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
}
if (isset($_POST['add_category_id'])) {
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
}

if (isset($_POST['read_purchase_pro_records'])) {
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
								
								
								<td style="text-align:center; border:1px solid black" id="p_amount' . $result['id'] . '">' . ($result['pro_pur_amount'] * $val_qty) . '</td>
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
}
if (isset($_POST['read_return_pro_records']) && isset($_POST['adder_id_return'])) {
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
				$total = $total + ($val_qty *1* $result['pro_sale_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] *1* $result['pro_sale_amount']);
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

				'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1('.$result['id'].')" onchange="func1('.$result['id'].')" onclick="func1('.$result['id'].')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' .$result['id'].')" onclick="func_price(' .$result['id'].')" onchange="func_price(' .$result['id'].')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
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
}
if (isset($_POST['read_sale_pro_records']) && isset($_POST['adder_id_read'])) {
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
				$total = $total + ($val_qty *1* $result['pro_sale_amount']);
			} else {
				$val_qty = $result['pro_qty'];
				$total = $total + ($result['pro_qty'] *1* $result['pro_sale_amount']);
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

				'" style="width:50px; border-radius:5px; border:2px solid black" onfocus="func1('.$result['id'].')" onchange="func1('.$result['id'].')" onclick="func1('.$result['id'].')" /></td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_price' . $result['id'] . '" value="' . $pro_sale_amount . '" onfocus="func_price(' .$result['id'].')" onclick="func_price(' .$result['id'].')" onchange="func_price(' .$result['id'].')" style="width:50px;  background-color:#f8f9fc; text-align:center; border-radius:5px; border:2px solid black"  /></td>
								
								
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
}
if (isset($_POST['list_pro_id'])) {
	$del_p_id = $_POST['list_pro_id'];
	$query = "DELETE FROM purchase_invoice_pro_list WHERE pro_id = '$del_p_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['list_pro_id_sale']) && isset($_POST['adder_id_del'])) {
	$del_p_id = $_POST['list_pro_id_sale'];
	$adder_id = $_POST['adder_id_del'];
	$query = "DELETE FROM sale_invoice_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['list_pro_id_return']) && isset($_POST['adder_id_del_return'])) {
	$del_p_id = $_POST['list_pro_id_return'];
	$adder_id = $_POST['adder_id_del_return'];
	$query = "DELETE FROM return_invoice_pro_list WHERE pro_id = '$del_p_id' AND adder_id = '$adder_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['val_price']) && isset($_POST['val_id'])) {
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
}
if (isset($_POST['val_price_sale']) && isset($_POST['val_id_sale']) && isset($_POST['adder_id_qty'])) {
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
			$mul = ($result['pro_qty'] *1)*($result['pro_sale_amount']*1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
}
if (isset($_POST['val_price_return']) && isset($_POST['val_id_return']) && isset($_POST['adder_id_return_qty'])) {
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
			$mul = ($result['pro_qty'] *1)*($result['pro_sale_amount']*1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
}
if (isset($_POST['val_price_per']) && isset($_POST['val_id_per'])) {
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
}
if (isset($_POST['val_price_rs']) && isset($_POST['val_id_rs'])) {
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
}
if (isset($_POST['val_price_change']) && isset($_POST['val_id_price_change']) && isset($_POST['adder_id_price'])) {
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
			$mul = ($result['pro_qty'] *1)* ($result['pro_sale_amount']*1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
}
if (isset($_POST['val_price_change_return']) && isset($_POST['val_id_price_change_return']) && isset($_POST['adder_id_return_price'])) {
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
			$mul = ($result['pro_qty'] *1)* ($result['pro_sale_amount']*1);
			$total = $total + $mul;
		}
	}
	mysqli_close($db);
	echo $total;
}
if (isset($_POST['val_price_change_pur']) && isset($_POST['val_id_price_change_pur'])) {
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
}
if (isset($_POST['code_p']) && isset($_POST['name_p']) && isset($_POST['amount_p']) && isset($_POST['reason_p']) && isset($_POST['p_date'])) {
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
if (isset($_POST['code_r']) && isset($_POST['name_r']) && isset($_POST['amount_r']) && isset($_POST['reason_r']) && isset($_POST['r_date'])) {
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
}
if (isset($_POST['pro_id'])) {
	$arr = array();
	$id = $_POST['pro_id'];
	$query_fetch_pro = "SELECT * FROM products WHERE id = '$id'";
	$exe = $db->query($query_fetch_pro);
	$res = $exe->fetch_assoc();
	$arr[0] = $res['pro_code'];
	$arr[1] = $res['pro_name'];
	mysqli_close($db);
	echo json_encode($arr);
}
if (isset($_POST['set_opening_balance'])) {
	$query = "SELECT * FROM opening_balance";
	$exe = $db->query($query);
	$result = $exe->fetch_assoc();
	mysqli_close($db);
	echo $result['opening_balance'];
}

if (isset($_POST['edit_opening_balance'])) {
	$arr = array();


	$edit_opening_balance = $_POST['edit_opening_balance'];
	$query = "UPDATE opening_balance SET opening_balance = '$edit_opening_balance',closing_balance = '$edit_opening_balance'";
	$t_date = date("Y-m-d");
	$day_query = $db->query("SELECT * FROM day_book WHERE e_date='$t_date' AND list_hint='Opening Balance'");
	if($day_query->num_rows > 0)
	{
	    $db->query("UPDATE day_book SET amount='$edit_opening_balance' WHERE e_date='$t_date' AND list_hint='Opening Balance'");
	}
	else
	{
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
}
if (isset($_POST['del_pur_id'])) {
	$pur_id = $_POST['del_pur_id'];
	$query_exe = $db->query("DELETE FROM purchase_invoices_products WHERE pur_list_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM purchase_invoices WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
}
if (isset($_POST['del_user_id_cci'])) {
	$_SESSION['user_id_cci'] = $_POST['del_user_id_cci'];
	echo 1;
}

if (isset($_POST['del_user_record_cci'])) {
	$db->query("DELETE FROM users WHERE id='" . $_POST['del_user_record_cci'] . "'");
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['loader_rec_id'])) {
	$db->query("UPDATE loader_rec SET  l_status='1' WHERE id='" . $_POST['loader_rec_id'] . "'");
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['del_loader_rec_id'])) {
	$db->query("DELETE FROM loader_rec WHERE id='" . $_POST['del_loader_rec_id'] . "'");
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['list_pro_id_stk'])) {
	$del_p_id = $_POST['list_pro_id_stk'];
	$query = "DELETE FROM stk_pro_list WHERE pro_id = '$del_p_id'";
	$db->query($query);
	mysqli_close($db);
	echo 1;
}
if (isset($_POST['val_price_stk']) && isset($_POST['val_id_stk'])) {
	$val_price = $_POST['val_price_stk'];
	$val_id = $_POST['val_id_stk'];
	$query = "UPDATE stk_pro_list SET pro_qty = '$val_price' WHERE id='$val_id'";
	$db->query($query);
	mysqli_close($db);
	echo $total;
}
if (isset($_POST['read_stk_pro_records'])) {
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
		

			$data .= '
					  <tr id="my_id' . $result2['id'] . '">
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
							
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
				. $val_qty .

				'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" /></td>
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
}
if (isset($_POST['del_stk_id'])) {
	$pur_id = $_POST['del_stk_id'];
	$query_exe = $db->query("DELETE FROM stk_invoices_products WHERE stk_inv_id='$pur_id'");
	if ($query_exe) {
		$query_exe_main_purchase = $db->query("DELETE FROM stk_invoices WHERE id='$pur_id'");
		if ($query_exe_main_purchase) {
			mysqli_close($db);
			echo 1;
		}
	}
}
if (isset($_POST['add_product_id_stk'])) {

	$id = $_POST['add_product_id_stk'];
	$pro_q = "SELECT * FROM products WHERE id = '$id'";
	$execute = $db->query($pro_q);
	$pro_result = $execute->fetch_assoc();
	$query = "INSERT INTO stk_pro_list(pro_id,pro_qty) VALUES('$id','0')";
	$data = '';
	$total = 0;
	$val_qty = 0;

	if ($exe = $db->query($query)) {
		$query1 = "SELECT * FROM stk_pro_list";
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
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .
					'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" /></td>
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
		$total = 0;
		$query1 = "SELECT * FROM stk_pro_list";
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
						     <td style="text-align:center; border:1px solid black">' . $result2['pro_code'] . '</td>
								<td style="text-align:center; border:1px solid black">' . $result2['pro_name'] . '</td>
								<td style="text-align:center; border:1px solid black"><input type="number" id="p_qty' . $result['id'] . '" value="'
					. $val_qty .

					'" style="width:50px; border-radius:5px; border:2px solid black" onclick="func1(' . $result['id'] . ')" /></td>
								<td style="text-align:center; border:1px solid black">
									<a style="text-decoration:none" onclick="del_product_from_list(' . $result2['id'] . ')"><i class="fa fa-trash"></i></a>
								</td>
								</tr>';
			}

			$arr[0] = "N";
			$arr[1] = $data;

			mysqli_close($db);
			echo json_encode($arr);
		}
	}
}
if (isset($_POST['add_category_id_stk'])) {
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
}
if (isset($_POST['del_openinig_bal_id'])) {
	$sale_id = $_POST['del_openinig_bal_id'];
	$query_exe = $db->query("DELETE FROM opening_bal_acc WHERE id='$sale_id'");
	if ($query_exe) {
		
			mysqli_close($db);
			echo 1;
		
	}
}
if (isset($_POST['add_product_id_sale_1'])) {
	$pro_id = $_POST['add_product_id_sale_1'];
	$query = $db->query("SELECT * FROM products WHERE id = '$pro_id'")->fetch_assoc();
		mysqli_close($db);
	echo $query['pro_code'];
}




