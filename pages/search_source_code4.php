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
$destination_code = $_GET['extraParams']; 
$query = $db->query("SELECT DISTINCT shipping_code FROM source_destination WHERE shipping_code LIKE '%".$searchTerm."%' AND receiving_code LIKE '".$destination_code."' ORDER BY id DESC LIMIT 10");
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = $row['shipping_code'];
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