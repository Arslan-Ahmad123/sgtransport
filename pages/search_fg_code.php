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
$extraParams = $_GET['extraParams'];
if($extraParams==1){
$query = $db->query("SELECT * FROM finished_good WHERE article_number LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = $row['article_number'].' ('.$row['description'].')';
        array_push($skillData, $data); 
    }
    
} else {
	    $skillData = array(); 
        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

} 
echo json_encode($skillData); 
} else if($extraParams==2){
$query = $db->query("SELECT * FROM empty WHERE material_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = $row['material_code'].' ('.$row['description'].')';
        array_push($skillData, $data); 
    }
    
} else {
	    $skillData = array(); 
        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

} 
echo json_encode($skillData); 
}
?>