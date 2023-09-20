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
$query = $db->query("SELECT * FROM vehicle_registration WHERE owner='Sami Goods' AND v_status='1' AND (coa_num LIKE '%".$searchTerm."%' OR coa_detail LIKE '%".$searchTerm."%') ORDER BY id DESC LIMIT 10"); 
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['coa_num']; 
        $data['value'] = $row['coa_detail'];
        array_push($skillData, $data); 
    }
    
} else {
	    $skillData = array(); 
        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

} 
echo json_encode($skillData); 
?>