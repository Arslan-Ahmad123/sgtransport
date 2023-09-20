<?php
include '../includes/connection.php';
require('session.php');
if(isset($_POST["Import"])){
		

		$filename=$_FILES["file"]["tmp_name"];
		

		 if($_FILES["file"]["size"] > 0)
		 {
		 		$num=0;
		 		
		  	$file = fopen($filename, "r");
	         while (($emapData = fgetcsv($file, 100000, ",")) !== FALSE)
	         {
	    if($num!=0){
	           $created_at = date("Y-m-d");
	           $created_by = $_SESSION['MEMBER_ID'];
	           $sql = "INSERT INTO sending_location (sending_location,created_at,created_by) VALUES('$emapData[1]','$created_at','$created_by')";
	           $s_l_q = $db->query("SELECT * FROM sending_location WHERE sending_location='$emapData[1]'");
	           if($s_l_q->num_rows==0)
			   mysqli_query($db, $sql);
               $emapData[3] = str_replace( array( '\'' ), '', $emapData[3]);
               $sql_rec = "INSERT INTO receiving_location (receiving_location,created_at,created_by) VALUES('$emapData[3]','$created_at','$created_by')";
               $r_l_q = $db->query("SELECT * FROM receiving_location WHERE receiving_location='$emapData[3]'");
	           if($r_l_q->num_rows==0){
	           mysqli_query( $db, $sql_rec );
	           }
	           
    		   $sql_city = "INSERT INTO city_om (city,created_at,created_by) VALUES('$emapData[4]','$created_at','$created_by')";
               $city_q = $db->query("SELECT * FROM city_om WHERE city='$emapData[4]'");
	           if($city_q->num_rows==0)
	           mysqli_query( $db, $sql_city);
        	   $last_id_sending = $db->query("SELECT id FROM sending_location WHERE sending_location='$emapData[1]'")->fetch_assoc();
        	   $last_id_sending1 = $last_id_sending['id'];
    		   $last_id_rec = $db->query("SELECT id FROM receiving_location WHERE receiving_location='$emapData[3]'");
    		   if($last_id_rec->num_rows>0){
    		       $rec = $last_id_rec->fetch_assoc();
        	       $last_id_rec1 = $rec['id'];
    		   }
    		   if($emapData[7]=='#N/A' || $emapData[7]=='') {
    		      $emapData[7]=0; 
    		   }
    		   if($emapData[8]=='#N/A' || $emapData[8]=='') {
    		      $emapData[8]=0; 
    		   }
    		   $emapData[7]= str_replace(",","",$emapData[7]);
    		   $emapData[8]= str_replace(",","",$emapData[8]);
    		   $emapData[9]= str_replace(",","",$emapData[9]);
    		   $emapData[10]= str_replace(",","",$emapData[10]);
        	   $last_id_city = $db->query("SELECT id FROM city_om WHERE city='$emapData[4]'")->fetch_assoc();
        	   $last_id_city1 = $last_id_city['id'];
        	   $query_check = $db->query("SELECT * FROM source_destination WHERE shipping_code='$emapData[0]' AND receiving_code='$emapData[2]'");
        	   if($query_check->num_rows>0){
        	       $id_u = $query_check->fetch_assoc();
        	         	   $sql_sd = "UPDATE source_destination SET remarks='Distribution',shipping_code='$emapData[0]',receiving_code='$emapData[2]',sending_location='$last_id_sending1',receiving_location='$last_id_rec1',city='$last_id_city1',km='$emapData[5]',expense_20ft='$emapData[7]',expense_40ft='$emapData[8]',freight_inward='$emapData[9]',freight_outward='$emapData[10]' WHERE id='".$id_u['id']."'"; 
        	   }else{
        	   $sql_sd = "INSERT INTO source_destination (remarks,shipping_code,receiving_code,sending_location,receiving_location,city,km,expense_20ft,expense_40ft,freight_inward,freight_outward) 
	           VALUES('Distribution','$emapData[0]','$emapData[2]','$last_id_sending1','$last_id_rec1','$last_id_city1','$emapData[5]','$emapData[7]','$emapData[8]','$emapData[9]','$emapData[10]')";
        	   }
	           mysqli_query( $db, $sql_sd );
        	   
}
$num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Source and Destination File has been successfully Imported.\");
						window.location = \"upload_source_destination_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 