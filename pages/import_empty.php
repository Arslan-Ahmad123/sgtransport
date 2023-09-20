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
        	   $sql_eg = "INSERT INTO empty (material_code,description,wtkg,created_by) 
	           VALUES('$emapData[0]','$emapData[2]','$emapData[3]','$created_by')";
	           mysqli_query( $db, $sql_eg );
}
$num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Empty Good(s) File has been successfully Imported.\");
						window.location = \"upload_empty_good_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 