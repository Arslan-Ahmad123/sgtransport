<?php
include '../includes/connection.php';
require('session.php');
if(isset($_POST["Import"])){
		

		$filename=$_FILES["file"]["tmp_name"];

		 if($_FILES["file"]["size"] > 0)
		 {
		 		$num=0;
		 		
		  	$file = fopen($filename, "r");
	         while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
	         {
        	    if($num>1){
        	        $created_at = date("Y-m-d");
     	            $created_by = $_SESSION['MEMBER_ID'];
	                $code=$emapData[0];
	                $name=$emapData[1];
	                $bank_account_detail=$name;
	                $check_code=$db->query("SELECT * FROM outsource_vendor WHERE code='$code'");
	                if($check_code->num_rows>0) {
	                    $code_row=$check_code->fetch_assoc();
	                    $id1=$code_row['id'];
	                    $db->query("UPDATE outsource_vendor SET name='$name' WHERE id='$id1'");
	                } else {
    	                $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='2' && group_acc_number='2' && main_acc_number='1'");
                    	$bank_account_num    = "2-1-2-".$emp_count->num_rows + 1;
                    	$counting_number = $emp_count->num_rows + 1;
                    	$db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('2','1','2','$bank_account_num','$bank_account_detail','$counting_number')");
                    	$db->query("INSERT INTO outsource_vendor(coa_num,code,name,created_at,created_by) VALUES('$bank_account_num','$code','$name','$created_at','$created_by')");
	                }
                }
                $num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Vehicle(s) File has been successfully Imported.\");
						window.location = \"./upload_outsource_v_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 