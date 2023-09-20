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
	           $owner=trim($emapData[1]);
	            if($owner=='Contracted' || $owner=='contracted') {
                    $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='3' && group_acc_number='2' && main_acc_number='2'");
                	$bank_account_num    = "3-2-2-".$emp_count->num_rows + 1;
                	$counting_number = $emp_count->num_rows + 1; 
                } else if($owner=='Sami Goods' || $owner=='samigoods') {
                    $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='3' && group_acc_number='1' && main_acc_number='2'");
                	$bank_account_num    = "3-2-1-".$emp_count->num_rows + 1;
                	$counting_number = $emp_count->num_rows + 1; 
                } else if($owner=='Spot on time' || $owner=='Spot Hiring' || $owner=='spot on time' || $owner=='spot hiring') {
                    $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='3' && group_acc_number='4' && main_acc_number='2'");
                	$bank_account_num    = "3-2-4-".$emp_count->num_rows + 1;
                	$counting_number = $emp_count->num_rows + 1;
                }
                
                $bank_account_detail=$emapData[0];
                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_detail='$bank_account_detail'")->num_rows;
                if($v_r>0) {
                    // echo "vehicle already present <br>";
                } else {
                    
                if($owner=='Contracted') {
                  $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('3','2','2','$bank_account_num','$bank_account_detail','$counting_number')");
                } else if($owner=='Sami Goods') {
                  $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('3','2','1','$bank_account_num','$bank_account_detail','$counting_number')");
                } else if($owner=='Spot on time') {
                  $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('3','2','4','$bank_account_num','$bank_account_detail','$counting_number')");
                }
                
                
                if(trim($emapData[2])!=""){
                    $v_c = trim($emapData[2]);
                    $created_date = date("Y-m-d");
                    $count_city = $db->query("SELECT * FROM vehicle_company WHERE v_c='$v_c'");
                    if($count_city->num_rows==0){
                        $db->query("INSERT INTO vehicle_company(v_c,created_at,created_by) VALUES('$v_c','$created_at','$created_by')");
                        $idc = $db->query("SELECT id FROM vehicle_company WHERE v_c='$emapData[2]'")->fetch_assoc();
                        $v_c                = $idc['id'];
                    }else{
                        $idc = $db->query("SELECT id FROM vehicle_company WHERE v_c='$emapData[2]'")->fetch_assoc();
                        $v_c                = $idc['id'];                      
                    }
                }else{
                    $v_c = "N/A";
                    $created_date = date("Y-m-d");
                    $count_city = $db->query("SELECT * FROM vehicle_company WHERE v_c='$v_c'");
                    if($count_city->num_rows==0){
                      
                        $db->query("INSERT INTO vehicle_company(v_c,created_at,created_by) VALUES('$v_c','$created_at','$created_by')");

                    }
                    $idd = $db->query("SELECT id FROM vehicle_company WHERE v_c='N/A'")->fetch_assoc();
                    $v_c                = $idd['id'];
                }
                if(trim($emapData[3])!=""){
                    $v_s = trim($emapData[3]);
                    $created_date = date("Y-m-d");
                    $count_city = $db->query("SELECT * FROM vehicle_size WHERE v_size='$v_s'");
                    if($count_city->num_rows==0){
                        $db->query("INSERT INTO vehicle_size(v_size,created_at,created_by) VALUES('$v_s','$created_at','$created_by')");
                        $idc = $db->query("SELECT id FROM vehicle_size WHERE v_size='$emapData[3]'")->fetch_assoc();
                        $v_s                = $idc['id'];
                    }else{
                        $idc = $db->query("SELECT id FROM vehicle_size WHERE v_size='$emapData[3]'")->fetch_assoc();
                        $v_s                = $idc['id'];                      
                    }
                }else{
                    $v_s = "N/A";
                    $created_date = date("Y-m-d");
                    $count_city = $db->query("SELECT * FROM vehicle_size WHERE v_size='$v_s'");
                    if($count_city->num_rows==0){
                      
                        $db->query("INSERT INTO vehicle_size(v_size,created_at,created_by) VALUES('$v_s','$created_at','$created_by')");

                    }
                    $idd = $db->query("SELECT id FROM vehicle_size WHERE v_size='N/A'")->fetch_assoc();
                    $v_s                = $idd['id'];
                }
                
	           //$bank_account_detail=$emapData[0];
	           //$owner=$emapData[1];
	           //$model=$emapData[4];
	           //$engine_no=$emapData[5];
	           //$chassis_no=$emapData[6];
	           //$token_tax=$emapData[7];
	           //$token_tax_date=$emapData[8];
	           //$route_permit=$emapData[9];
	           //$fitness_c=$emapData[10];
	           //$fitness_c_exp_date=$emapData[12];
	           //$emission_test=$emapData[13];
	           //$emission_test_exp_date=$emapData[15];
	           //$driver_name=$emapData[17];
	           
	           
	           
	           
	           $bank_account_detail=$emapData[0];
	           $owner=$emapData[1];
	           $model=$emapData[4];
	           $engine_no=$emapData[5];
	           $chassis_no=$emapData[6];
	           $token_tax='';
	           $token_tax_date='';
	           $route_permit='';
	           $fitness_c='';
	           $fitness_c_exp_date='';
	           $emission_test='';
	           $emission_test_exp_date='';
	           $driver_name='';
	           
	           echo $bank_account_num."<br>";
	           echo $bank_account_detail."<br>";
	           echo $owner."<br>";
	           echo $v_c."<br>";
	           echo $v_s."<br>";
	           echo $model."<br>";
	           echo $engine_no."<br>";
	           echo $chassis_no."<br>";
	           
	           
	           
	           
        	   $sql_eg = "INSERT INTO vehicle_registration (coa_num,coa_detail,owner,v_company,v_size,model,engine_no,chassis_no,token_tax,token_tax_date,route_permit,fitness_c,fitness_c_exp_date,emission_test,emission_test_exp_date,created_at,created_by,driver_name) 
	           VALUES('$bank_account_num','$bank_account_detail','$owner','$v_c','$v_s','$model','$engine_no','$chassis_no','$token_tax','$token_tax_date','$route_permit','$fitness_c','$fitness_c_exp_date','$emission_test','$emission_test_exp_date','$created_at','$created_by','$driver_name')";
	           mysqli_query( $db, $sql_eg );
                }
	         } else {
	           //  echo "less than 2<br>";
	         }
                $num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Vehicle(s) File has been successfully Imported.\");
						window.location = \"upload_vehicle_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 