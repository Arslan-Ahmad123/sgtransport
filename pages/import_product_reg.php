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
	                $category=$emapData[0];
	                $code=$emapData[1];
	                $parts=$emapData[2];
	                $category1=$db->query("SELECT * FROM product_category WHERE category='$category'");
	                if($category1->num_rows>0) {
	                    $cat=$category1->fetch_assoc();
	                    $category=$cat['id'];
	                } else {
	                    $db->query("INSERT INTO product_category(category) VALUES('$category')");
	                    $cat=$db->query("SELECT * FROM product_category WHERE category='$category'")->fetch_assoc();
	                    $category=$cat['id'];
	                }
	                $check_code=$db->query("SELECT * FROM product_reg WHERE category='$category' AND code='$code'");
	                if($check_code->num_rows>0) {
	                    $code_row=$check_code->fetch_assoc();
	                    $id1=$code_row['id'];
	                    $db->query("UPDATE product_reg SET parts='$parts' WHERE id='$id1'");
	                } else {
    	                $db->query("INSERT INTO product_reg(category,code,parts,created_at,created_by) VALUES('$category','$code','$parts','$created_at','$created_by')");
	                }
                }
                $num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Vehicle(s) File has been successfully Imported.\");
						window.location = \"./upload_product_reg_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 