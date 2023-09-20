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
	           $emapData[2] = str_replace( array( '\'' ), '', $emapData[2]);
	           $emapData[3] = str_replace( array( '\'' ), '', $emapData[3]);
	           $expense_20ft=str_replace(",","",$emapData[4]);
	           $expense_40ft=str_replace(",","",$emapData[5]);
	           $freight_inward=str_replace(",","",$emapData[6]);
	           $freight_outward=str_replace(",","",$emapData[7]);
        	   $last_id_city1 = $last_id_city['id'];
        	   $query_check = $db->query("SELECT * FROM direct_source_destination WHERE supply_point='$emapData[0]' AND customer_code='$emapData[2]'");
        	   if($query_check->num_rows>0){
        	       $id_u = $query_check->fetch_assoc();
        	   $sql_dg = "UPDATE direct_source_destination SET supply_point='$emapData[0]',customer_code='$emapData[2]',customer_name='$emapData[3]',expense_20ft='$expense_20ft',expense_40ft='$expense_40ft',freight_inward='$freight_inward',freight_outward='$freight_outward' WHERE id='".$id_u['id']."'";
        	       
        	   }else{
        	   $sql_dg = "INSERT INTO direct_source_destination (supply_point,customer_code,customer_name,expense_20ft,expense_40ft,freight_inward,freight_outward) 
	           VALUES('$emapData[0]','$emapData[2]','$emapData[3]','$expense_20ft','$expense_40ft','$freight_inward','$freight_outward')";
        	   }
	           mysqli_query( $db, $sql_dg );
}
$num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Direct Source & Destination File has been successfully Imported.\");
						window.location = \"upload_direct_source_destination_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 