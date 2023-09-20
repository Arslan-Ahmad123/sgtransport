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
$query = $db->query("SELECT * FROM per_unit_cost WHERE vehicle_num LIKE '%".$searchTerm."%' OR vehicle_no LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['vehicle_num']; 
        $data['value'] = $row['vehicle_num']."(".$row['vehicle_no'].")";
        array_push($skillData, $data); 
    }
    
} else {
	
        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

} 
echo json_encode($skillData); 
?>