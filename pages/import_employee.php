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

	           $bank_account_detail = trim($emapData[0]);
	           $emp_count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='2' && group_acc_number='1' && main_acc_number='1'");
	           $bank_account_num    = "2-1-1-".$emp_count->num_rows + 1;
	           $counting_number = $emp_count->num_rows + 1;
	           $db->query("INSERT INTO transactional_account(parent_acc_id, main_acc_number, group_acc_number, transactional_acc_code, transactional_acc_name, counting_number) VALUES('2','1','1','$bank_account_num','$bank_account_detail','$counting_number')");
	          
              
              
              $name                = trim($emapData[0]);
              if(trim($emapData[1])=="Male"){
              $gender              = 1;
              }else if(trim($emapData[1])=="Female"){
              $gender              = 2;                  
              }else if(trim($emapData[1])=="Other"){
              $gender              = 3;                  
              }else{
              $gender              = trim($emapData[1]); 
              }
              $father_husband      = trim($emapData[2]);
              $address             = trim($emapData[3]);
              if(trim($emapData[4])!=''){
              $dob                 = date("Y-m-d", strtotime(trim($emapData[4])));
              }
              if(trim($emapData[5])!=""){
                $city_name = trim($emapData[5]);
                $created_date = date("Y-m-d");
              $count_city = $db->query("SELECT * FROM city WHERE city_name='$city_name'");
                  if($count_city->num_rows==0){
                      
                  $db->query("INSERT INTO city(city_name,created_date) VALUES('$city_name','$created_date')");
                  $idc = $db->query("SELECT id FROM city WHERE city_name='$emapData[5]'")->fetch_assoc();
                  $city                = $idc['id'];
                  }else{
                  $idc = $db->query("SELECT id FROM city WHERE city_name='$emapData[5]'")->fetch_assoc();
                  $city                = $idc['id'];                      
                  }
              }else{
                  $city = "N/A";
                  $created_date = date("Y-m-d");
              $count_city = $db->query("SELECT * FROM city WHERE city_name='$city'");
                  if($count_city->num_rows==0){
                      
                  $db->query("INSERT INTO city(city_name,created_date) VALUES('$city','$created_date')");

                  }
                  $idd = $db->query("SELECT id FROM city WHERE city_name='N/A'")->fetch_assoc();
                  $city                = $idd['id'];
              }
              $mobile              = trim($emapData[6]);
              $nic                 = trim($emapData[7]);
              $blood_group         = trim($emapData[8]);
              $qualification       = trim($emapData[9]);
              $bank                = trim($emapData[10]);
              if(trim($emapData[11])!=""){
                $department = trim($emapData[11]);
              $count_dep = $db->query("SELECT * FROM department WHERE department='$department'");
                  if($count_dep->num_rows==0){
                      
                  $db->query("INSERT INTO department(department) VALUES('$department')");
                  $idd = $db->query("SELECT id FROM department WHERE department='$emapData[11]'")->fetch_assoc();
                  $department                = $idd['id'];
                  }else{
                  $idd = $db->query("SELECT id FROM department WHERE department='$emapData[11]'")->fetch_assoc();
                  $department                = $idd['id'];                      
                  }
              }
              
              if(trim($emapData[12])!=""){
                $designation = trim($emapData[12]);
              $count_desig = $db->query("SELECT * FROM designation WHERE designation='$designation'");
                  if($count_desig->num_rows==0){
                      
                  $db->query("INSERT INTO designation(designation) VALUES('$designation')");
                  $idd = $db->query("SELECT id FROM designation WHERE designation='$emapData[12]'")->fetch_assoc();
                  $designation                = $idd['id'];
                  }else{
                  $idd = $db->query("SELECT id FROM designation WHERE designation='$emapData[12]'")->fetch_assoc();
                  $designation                = $idd['id'];                      
                  }
              }else{
                  $designation = "N/A";
              $count_desig = $db->query("SELECT * FROM designation WHERE designation='$designation'");
                  if($count_desig->num_rows==0){
                      
                  $db->query("INSERT INTO designation(designation) VALUES('$designation')");

                  }
                  $idd = $db->query("SELECT id FROM designation WHERE designation='N/A'")->fetch_assoc();
                  $designation                = $idd['id'];
              }
              if(trim($emapData[13])!=''){
              $joining             = date("Y-m-d", strtotime(trim($emapData[13])));
              }
              $leaving             = 1;
              if(trim($emapData[15])==""){
              $religion            = 1;
              }else if(trim($emapData[15])=="Muslim"){
               $religion            = 1;   
              }else if(trim($emapData[15])=="Christian")
              {
                  $religion = 2;
              }else if(trim($emapData[15])=="Hindu"){
                  $religion = 3;
              }
              $salary              = trim($emapData[16]);
              if(trim($emapData[17])=="Unmarried")
              $marital_status      = 1;
              else if(trim($emapData[17])=="Married")
              $marital_status      = 2;
              else
              $marital_status      = 1;
              $created_by          = trim($_SESSION['MEMBER_ID']);
              $created_date        = date("Y-m-d");
              $d_c_q             = trim($emapData[20]);
              $institute_q       = trim($emapData[21]);
              $py_q              = trim($emapData[22]);
              $p_g_q             = trim($emapData[23]);
              $company_exp         = trim($emapData[33]);
              $designation_exp     = trim($emapData[34]);
              $period_exp          = trim($emapData[35]);
              $reference_name      = trim($emapData[36]);
              $reference_number    = trim($emapData[37]);
              $fc_number           = trim($emapData[38]);
              $bank_name           = trim($emapData[39]);
              //   driver variables
              $name_dl             = trim($emapData[24]);
              $so_dl               = trim($emapData[25]);
              $lt_dl               = trim($emapData[26]);
              $license_dl          = trim($emapData[27]);
              if(trim($emapData[28])!=''){
              $issue_dl            = date("Y-m-d", strtotime(trim($emapData[28])));
              }
              if(trim($emapData[29])!=''){
              $expire_dl           = date("Y-m-d", strtotime(trim($emapData[29])));
              }
              $bg_dl               = trim($emapData[30]);
              if(trim($emapData[31])!=''){
              $dob_dl              = date("Y-m-d", strtotime(trim($emapData[31])));
              }
              $medc_dl             = trim($emapData[32]);
              $file_dl             = '';
$db->query("INSERT INTO employee(coa_num,coa_detail, name, gender, father_husband, address, dob, city, mobile, nic, blood_group,qualification,bank,department,designation,joining,leaving,religion,salary,marital_status, created_by, created_date, name_dl, so_dl, lt_dl, license_dl, issue_dl, expire_dl, bg_dl, dob_dl, medc_dl, file_dl, d_c_q, institute_q, py_q, p_g_q, company_exp, designation_exp, period_exp,reference_name,reference_number,fc_number,bank_name) VALUES('$bank_account_num','$bank_account_detail', '$name', '$gender', '$father_husband', '$address', '$dob', '$city', '$mobile', '$nic', '$blood_group','$qualification','$bank','$department','$designation','$joining','$leaving','$religion','$salary','$marital_status', '$created_by', '$created_date', '$name_dl', '$so_dl', '$lt_dl', '$license_dl', '$issue_dl', '$expire_dl', '$bg_dl', '$dob_dl', '$medc_dl', '$file_dl', '$d_c_q', '$institute_q', '$py_q', '$p_g_q', '$company_exp', '$designation_exp', '$period_exp','$reference_name','$reference_number','$fc_number','$bank_name')");


	         }
	         $num++;
	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"Employee File has been successfully Imported.\");
						window.location = \"upload_employee_csv.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
	}	 
?>		 