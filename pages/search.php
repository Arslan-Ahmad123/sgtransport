<?php 
// Database configuration 
$dbHost     = "localhost"; 
$dbUsername = "sgtransport_user"; 
$dbPassword = "pms@sec786"; 
$dbName     = "sgtransport_db"; 
$db = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName); 
if ($db->connect_error) { 
    die("Connection failed: " . $db->connect_error); 
} 

$searchTerm = $_GET['term']; 
$query = $db->query("SELECT * FROM transactional_account WHERE transactional_acc_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
$skillData = array(); 
if($query->num_rows > 0){ 
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = ucfirst($row['transactional_acc_name']).' ('.$row['transactional_acc_code'].')'; 
      
        array_push($skillData, $data); 
    } 
}else if($query->num_rows==0){
	$query = $db->query("SELECT * FROM transactional_account WHERE transactional_acc_name LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
 
// Generate array with skills data 
$skillData = array(); 
if($query->num_rows > 0){ 
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = ucfirst($row['transactional_acc_name']).' ('.$row['transactional_acc_code'].')'; 
        array_push($skillData, $data); 
    } 
}else{
	$skillData = array(); 

        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

}

}
echo json_encode($skillData); 
?>