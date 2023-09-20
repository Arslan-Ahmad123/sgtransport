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
$source_code = $_GET['extraParams']; 
$query = $db->query("SELECT DISTINCT customer_code FROM direct_source_destination WHERE supply_point='$source_code' AND (customer_code LIKE '%".$searchTerm."%' OR customer_name LIKE '%".$searchTerm."%') ORDER BY id DESC LIMIT 10");
// $query1 = $db->query("SELECT DISTINCT shipping_code FROM source_destination WHERE shipping_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){
        $s_d=$db->query("SELECT * FROM direct_source_destination WHERE supply_point='$source_code' AND customer_code='".$row['customer_code']."'")->fetch_assoc();
        $data['id'] = $row['id']; 
        $data['value'] = $row['customer_code'].'('.$s_d['customer_name'].')';
        $data['value1'] = $row['customer_code'];
        array_push($skillData, $data); 
    }
    
    // if($query1->num_rows > 0){
    //     while($row1 = $query1->fetch_assoc()){ 
    //         $data['id'] = $row1['id']; 
    //         $data['value'] = $row1['shipping_code'];
    //         array_push($skillData, $data); 
    //     }
    // }   
    
}
// else if($query1->num_rows > 0){
//     while($row1 = $query1->fetch_assoc()){ 
//         $data['id'] = $row1['id']; 
//         $data['value'] = $row1['shipping_code'];
//         array_push($skillData, $data); 
//     }
// }
else {
	    $skillData = array(); 
        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

} 
echo json_encode($skillData); 
?>