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
$query1 = $db->query("SELECT DISTINCT receiving_code FROM source_destination WHERE receiving_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
$query2 = $db->query("SELECT DISTINCT receiving_code FROM haulage_source_destination WHERE receiving_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
$query3 = $db->query("SELECT DISTINCT customer_code FROM direct_source_destination WHERE customer_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
$skillData = array(); 
if($query1->num_rows > 0){
    while($row = $query1->fetch_assoc()){
        $data['id'] = $row['id']; 
        $data['value'] = $row['receiving_code'];
        array_push($skillData, $data); 
    }
} else if($query2->num_rows > 0) {
    while($row = $query2->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = $row['receiving_code'];
        array_push($skillData, $data); 
    }
} else if($query3->num_rows > 0) {
    while($row = $query3->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = $row['customer_code'];
        array_push($skillData, $data); 
    }
}
else {
	    $skillData = array(); 
        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
} 
echo json_encode($skillData); 
?>