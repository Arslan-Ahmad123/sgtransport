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
	    if($num!=0){
	           $created_at = date("Y-m-d");
	           $created_by = $_SESSION['MEMBER_ID'];
        	   $sql_dg = "INSERT INTO direct (material_code,material_name,conversion,created_by) 
	           VALUES('$emapData[0]','$emapData[1]','$emapData[2]','$created_by')";
	           mysqli_query( $db, $sql_dg );
}
$num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Direct Good(s) File has been successfully Imported.\");
						window.location = \"upload_direct_good_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 