<?php
include '../includes/connection.php';

extract($_POST);
if(isset($_POST['cat_name']))
{
	$cat_name = trim($_POST['cat_name'], " ");
	$hint = 0;
	$query = "SELECT * FROM product_categories";
	$exe = $db->query($query);
	if($exe->num_rows > 0)
	{
		while($result = $exe->fetch_assoc())
		    {
		   		if(strcasecmp($result['product_category'], $cat_name) == 0)
		   		{
		   			$hint = 1;
		   		}
		    }
	}
	if($hint == 0)
	{
	
		$query = "INSERT INTO product_categories(product_category) VALUES('$cat_name')";
		if($db->query($query))
		{
			mkdir("img/".$cat_name);
			mysqli_close($db);
			echo 1;
		}
	}
	else
	{
		echo 0;
	}
}
if(isset($_POST['cat']) && isset($_POST['sub_cat']))
{
	$cat_id = $_POST['cat'];
	$query = "SELECT product_category FROM product_categories WHERE id = '$cat_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_object();
	$name=$result->product_category;	
	$sub_cat = trim($_POST['sub_cat']);
	$hint = 0;
	$query = "SELECT * FROM product_sub_cat";
	$exe = $db->query($query);
	if($exe->num_rows > 0)
	{
		while($result = $exe->fetch_assoc())
		    {
		   		if(strcasecmp($result['product_sub_cat'], $sub_cat) == 0 && $result['product_cat_id'] == $cat_id)
		   		{
		   			$hint = 1;
		   		}
		    }
	}
	if($hint == 0)
	{
		$query = "INSERT INTO product_sub_cat(product_sub_cat, product_cat_id) VALUES('$sub_cat','$cat_id')";
		if($db->query($query))
		{
			//mkdir("img/".$name.'/'.$sub_cat);
			mysqli_close($db);
			echo 1;
		}
	}
	else
	{
		echo 0;
	}
}
if(isset($_POST['load_cat']))
{
	$query = "SELECT * FROM product_categories";
	$exe = $db->query($query);
	$id = "<option value ='' style='color:black'> Select Category</option>";
	if($exe->num_rows > 0)
	{
		while($result = $exe->fetch_assoc())
		    {
		   		$id .= '<option style="color:black" value ='.$result['id'].'>'.ucfirst(strtolower($result['product_category'])).'</option>';
		    }
	}
	mysqli_close($db);
	echo $id;
}
if(isset($_POST['cat_id']))
{
	$cat_id = $_POST['cat_id'];
	$query = "SELECT * FROM product_sub_cat WHERE product_cat_id ='$cat_id'";
	$exe = $db->query($query);
	$id = "<option value ='' style='color:black'>Select Company</option>";
	if($exe->num_rows > 0)
	{
		while($result = $exe->fetch_assoc())
		    {
		   		$id .= '<option style="color:black" value ='.$result['id'].'>'.ucfirst(strtolower($result['product_sub_cat'])).'</option>';
		    }
	}
	else
	{
		$id = "<option value =''> Select Company</option>";
	}
	mysqli_close($db);
	echo $id;
}
if(isset($_POST['cat_id_new']))
{
	$cat_id = $_POST['cat_id_new'];
	$query = "SELECT * FROM c_w_codes WHERE i_cat ='$cat_id'";
	$exe = $db->query($query);
	$id = "<option value ='' style='color:black'>Select Product Name</option>";
	if($exe->num_rows > 0)
	{
		while($result = $exe->fetch_assoc())
		    {
		   		$id .= '<option style="color:black" value ='.$result['id'].'>'.ucfirst(strtolower($result['pro_name'])).'</option>';
		    }
	}
	else
	{
		$id = "<option value =''> Select Product Name</option>";
	}
	mysqli_close($db);
	echo $id;
}
if(isset($_POST['cat_pro_name_id']))
{
	$cat_id = $_POST['cat_pro_name_id'];
	$query = "SELECT * FROM c_w_codes WHERE id ='$cat_id'";
	$exe = $db->query($query);
	$exe1 = $exe->fetch_assoc();
	$id = $exe1['pro_name_s_code'];
	mysqli_close($db);
	echo $id;
}
if(isset($_POST['cat_id_for_name'])){
    	$cat_id = $_POST['cat_id_for_name'];
	$query = "SELECT * FROM c_w_codes WHERE i_cat ='$cat_id'";
	$exe = $db->query($query);
	$id = "<option value ='' style='color:black'>Select Product Code</option>";
	if($exe->num_rows > 0)
	{
		while($result = $exe->fetch_assoc())
		    {
		   		$id .= '<option style="color:black" value ='.$result['pro_name_s_code'].'>'.ucfirst(strtolower($result['pro_name_s_code'])).'</option>';
		    }
	}
	else
	{
		$id = "<option value =''> Select Product Code</option>";
	}
	mysqli_close($db);
	echo $id;
}
if(isset($_POST['del_cat_name']))
{
	$cat_id = $_POST['del_cat_name'];
	$query = "SELECT * FROM product_sub_cat WHERE product_cat_id = '$cat_id'";
	$exe = $db->query($query);
	if($exe->num_rows > 0)
	{
		mysqli_close($db);
		echo 0;
	}
	else
	{
	$query = "SELECT product_category FROM product_categories WHERE id = '$cat_id'";

	$exe = $db->query($query);
	$result = $exe->fetch_object();
	$name=$result->product_category;
	$folder_path = "img/".$name; 
	$files = glob($folder_path.'/*');  
   
    foreach($files as $file) { 
    if(is_file($file))  
        unlink($file);  
    } 
    $qq = "SELECT * FROM products WHERE i_cat = '$cat_id'";
    $execution = $db->query($qq);
 
	$query = "DELETE FROM products WHERE i_cat = '$cat_id'";
	if($db->query($query))
	{
		$query = "DELETE FROM product_sub_cat WHERE product_cat_id = '$cat_id'";
		$db->query($query);
		
			
				
		$query = "DELETE FROM product_categories WHERE id = '$cat_id'";
		if($db->query($query))
		{
				rmdir("img/".$name);
				mysqli_close($db);
				echo 1;
		}
    	
    }
}
}
if(isset($_POST['main_cat']) && isset($_POST['del_sub_cat_name']))
{
	$cat_id = $_POST['main_cat'];
	$query = "SELECT product_category FROM product_categories WHERE id = '$cat_id'";
	$exe = $db->query($query);
	$result = $exe->fetch_object();
	$cat_name=$result->product_category;
	$sub_cat_id = $_POST['del_sub_cat_name'];
	 $qq = "SELECT * FROM products WHERE i_cat = '$cat_id' AND i_sub_cat='$sub_cat_id'";
    $execution = $db->query($qq);

	$query = "DELETE FROM products WHERE i_cat = '$cat_id' AND i_sub_cat = '$sub_cat_id'";
	if($db->query($query))
	{
		$query = "SELECT product_sub_cat FROM product_sub_cat WHERE id = '$sub_cat_id' AND product_cat_id='$cat_id'";
	            $exe = $db->query($query);
	            $result = $exe->fetch_object();
	            $name=$result->product_sub_cat;
	            $folder_path = "img/".$cat_name.'/'.$name; 
				$files = glob($folder_path.'/*');  
   
    			foreach($files as $file) { 
    				if(is_file($file))  
        			unlink($file);  
    			} 
				rmdir("img/".$cat_name.'/'.$name);
		$query = "DELETE FROM product_sub_cat WHERE product_cat_id = '$cat_id' AND id='$sub_cat_id'";
		if($db->query($query))
		{
			mysqli_close($db);
				echo 1;
			
    	}
    }
    	mysqli_close($db);
}
if(isset($_POST['cat_name11']) && isset($_POST['e_name_cat']))
{
	$cat_name = $_POST['cat_name11'];
	$e_name_cat = $_POST['e_name_cat'];
    $query="SELECT * FROM product_categories WHERE id='$cat_name'";
    $exe= $db->query($query);
    $result = $exe->fetch_assoc();



$old_name = $result['product_category'];  
$new_name = $e_name_cat;   
   if(rename('img/'.$old_name, 'img/'.$new_name)) 
     {  
     	$qq = "SELECT * FROM products WHERE i_cat = '$cat_name'";
     	$exec1 = $db->query($qq);
     	if($exec1->num_rows > 0)
     	{
     		while($res1 = $exec1->fetch_assoc())
     		{
     			$id = $res1['id'];
     			if($res1['i_sub_cat'] == '0')
     			{
     				$pic = $res1['item_pic'];
     				$pic_arr=explode("/",$pic);
     				$len = count($pic_arr);
     				$path_pic = 'img/'.$new_name.'/'.$pic_arr[$len-1];
     				$update = "UPDATE products SET item_pic='$path_pic' WHERE id='$id'";
     				$db->query($update);
     					mysqli_close($db);
     			}
     			else 
     			{
     				$pic = $res1['item_pic'];
     				$pic_arr=explode("/",$pic);
     				$len = count($pic_arr);
     				$path_pic = 'img/'.$new_name.'/'.$pic_arr[$len-2].'/'.$pic_arr[$len-1];
     				$update = "UPDATE products SET item_pic='$path_pic' WHERE id='$id'";
     				$db->query($update);
     					mysqli_close($db);
     			}
     		}
     	}

     	$q = "UPDATE product_categories SET product_category ='$e_name_cat' WHERE id='$cat_name'";
     	$db->query($q);
     		mysqli_close($db);
        echo 1 ; 
     } 
     else
     { 
        echo 0 ; 
     } 
 }
  if(isset($_POST['cat_name1']) && isset($_POST['m_edit_sub_cat']) && isset($_POST['e_name_sub_cat']))
{
	$cat_id = $_POST['cat_name1'];
	$sub_cat_id = $_POST['m_edit_sub_cat'];
	$e_name_sub_cat = $_POST['e_name_sub_cat'];
    $query="SELECT * FROM product_sub_cat WHERE id='$sub_cat_id'";
    $exe= $db->query($query);
    $result = $exe->fetch_assoc();
    $main_cat = $result['product_cat_id'];
    $q = "SELECT * FROM product_categories WHERE id ='$main_cat'";
    $exec= $db->query($q);
    $res = $exec->fetch_assoc(); 



$old_name = $result['product_sub_cat'];  
$new_name = $e_name_sub_cat;   
   if(rename( 'img/'.$res['product_category'].'/'.$old_name, 'img/'.$res['product_category'].'/'.$new_name)) 
     {  
     	$qq = "SELECT * FROM products WHERE i_cat = '$cat_id' AND i_sub_cat='$sub_cat_id'";
     	$exec1 = $db->query($qq);
     	if($exec1->num_rows > 0)
     	{
     		while($res1 = $exec1->fetch_assoc())
     		{
     			$id = $res1['id'];
     			
     			
     				$pic = $res1['item_pic'];
     				$pic_arr=explode("/",$pic);
     				$len = count($pic_arr);
     				$path_pic = 'img/'.$res['product_category'].'/'.$new_name.'/'.$pic_arr[$len-1];
     				$update = "UPDATE products SET item_pic='$path_pic' WHERE id='$id'";
     				$db->query($update);
     			
     		}
     	}
     	$q = "UPDATE product_sub_cat SET product_sub_cat ='$e_name_sub_cat' WHERE id='$sub_cat_id'";
     	$db->query($q);
        echo 1 ; 
     } 
     else
     { 
        echo 0 ; 
     } 
 }
 if (isset($_POST['del_p_id'])) {
 	session_start();
	//$_SESSION['del_p_id'] = $_POST['del_p_id'];

	echo $_POST['del_p_id'];
}
if (isset($_POST['del_product_record'])) {
	$p_id = $_POST['del_product_record'];
 	$query="SELECT * FROM products WHERE id= '$p_id'";
 	$exe = $db->query($query);
 	$res = $exe->fetch_assoc();
    if(!file_exists($res['item_pic']))
    {
    	$q = "DELETE FROM products WHERE id='$p_id'";
 		$db->query($q);
 			mysqli_close($db);
 		echo 1;
    }
 	else if(unlink($res['item_pic']))
 	{
 		$q = "DELETE FROM products WHERE id='$p_id'";
 		$db->query($q);
 			mysqli_close($db);
 		echo 1;
 	}
	
}
if(isset($_POST['del_inv_id']))
{
	if($db->query("DELETE FROM purchase_invoices_products WHERE pur_list_id='".$_POST['del_inv_id']."'"))
	{
	    if($db->query("DELETE FROM purchase_invoices WHERE id='".$_POST['del_inv_id']."'"))
	    {
	    		mysqli_close($db);
		echo 1;
	    }
	}
}
if(isset($_POST['del_voucher_inv_id_rec']))
{
	if($db->query("DELETE FROM cash_received_voucher_data WHERE payment_voucher_id='".$_POST['del_voucher_inv_id_rec']."'"))
	{
	    if($db->query("DELETE FROM cash_received_voucher WHERE id='".$_POST['del_voucher_inv_id_rec']."'"))
	    {
	    		mysqli_close($db);
		echo 1;
	    }
	}
}
if(isset($_POST['del_voucher_inv_id']))
{
	if($db->query("DELETE FROM cash_payment_voucher_data WHERE payment_voucher_id='".$_POST['del_voucher_inv_id']."'"))
	{
	    if($db->query("DELETE FROM cash_payment_voucher WHERE id='".$_POST['del_voucher_inv_id']."'"))
	    {
	    		mysqli_close($db);
		echo 1;
	    }
	}
}
if(isset($_POST['del_sale_inv_id']))
{
	if($db->query("DELETE FROM sale_invoices_products WHERE sale_inv_id='".$_POST['del_sale_inv_id']."'"))
	{
	    if($db->query("DELETE FROM sale_invoices WHERE id='".$_POST['del_sale_inv_id']."'"))
	    {
	    		mysqli_close($db);
		echo 1;
	    }
	}
}
if(isset($_POST['del_return_inv_id']))
{
	if($db->query("DELETE FROM return_invoices_products WHERE sale_inv_id='".$_POST['del_return_inv_id']."'"))
	{
	    if($db->query("DELETE FROM return_invoices WHERE id='".$_POST['del_return_inv_id']."'"))
	    {
	    		mysqli_close($db);
		echo 1;
	    }
	}
}
if(isset($_POST['post_purchase_invoice']))
{
	if($db->query("UPDATE purchase_invoices SET status='1', pur_status='Post' WHERE id ='".$_POST['post_purchase_invoice']."'"))
	{
			mysqli_close($db);
		echo 1;
	}
}
if(isset($_POST['crediter_inv_id']))
{
    $row = $db->query("SELECT net_amt from sale_invoices WHERE id='".$_POST['crediter_inv_id']."'")->fetch_assoc();
    echo $row['net_amt'];

}
if(isset($_POST['sale_inv_id']) && isset($_POST['inv_bill']) && isset($_POST['rec_amount']) && isset($_POST['t_date']))
{
    $sale_inv_id = $_POST['sale_inv_id'];
    $rec_amount = $_POST['rec_amount'];
    $t_date = $_POST['t_date'];
    $hint = 0;
 $entry_check = $db->query("SELECT * FROM adjusment_entery ORDER BY id DESC LIMIT 1")->fetch_assoc();
 if($entry_check['sale_inv_id'] == $sale_inv_id && $entry_check['amount']==$rec_amount && $entry_check['amt_date']==$t_date){
     $hint=1;
 }
 if($hint==0){
    if($db->query("INSERT INTO adjusment_entery(sale_inv_id,amount,amt_date) VALUES('$sale_inv_id','$rec_amount','$t_date')")){
    $row = $db->query("SELECT net_amt,total,advance_tot FROM sale_invoices WHERE id='".$_POST['sale_inv_id']."'")->fetch_assoc();
    $net_amt = $row['net_amt']*1-$_POST['rec_amount']*1;
    $advance_tot = $row['advance_tot']*1 + $_POST['rec_amount']*1;
    
    if($db->query("UPDATE sale_invoices SET net_amt='$net_amt', advance_tot='$advance_tot' WHERE id ='".$_POST['sale_inv_id']."'")){
        $rows = $db->query("SELECT net_amt from sale_invoices WHERE id='".$_POST['sale_inv_id']."'")->fetch_assoc();
        if($rows['net_amt']==0){
            $db->query("UPDATE sale_invoices SET inv_status=0 WHERE id ='".$_POST['sale_inv_id']."'");
        }
    }
    }
    echo 1;
 }

}
 ?>
