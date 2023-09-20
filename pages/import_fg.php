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
	           $sql = "INSERT INTO pack(pack,created_at,created_by) VALUES('$emapData[2]','$created_at','$created_by')";
			   mysqli_query( $db, $sql );
              
               $sql_brand = "INSERT INTO brand (brand,created_at,created_by) VALUES('$emapData[3]','$created_at','$created_by')";
	           mysqli_query($db, $sql_brand);
    
        	   $last_id_pack = $db->query("SELECT id FROM pack WHERE pack='$emapData[2]'")->fetch_assoc();
        	   $last_id_pack1 = $last_id_pack['id'];
    		   $last_id_brand = $db->query("SELECT id FROM brand WHERE brand='$emapData[3]'");
    		   if($last_id_brand->num_rows>0){
    		       $brand = $last_id_brand->fetch_assoc();
        	   $last_id_brand1 = $brand['id'];
    		   }
        	   $sql_fg = "INSERT INTO finished_good (description,pack,brand,weight_kg,created_by,article_number) 
	           VALUES('$emapData[1]','$last_id_pack1','$last_id_brand1','$emapData[4]','$created_by','$emapData[0]')";
	           mysqli_query( $db, $sql_fg );
}
$num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Finished Good(s) File has been successfully Imported.\");
						window.location = \"upload_finished_good_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 