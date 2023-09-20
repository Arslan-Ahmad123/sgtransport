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
    $query = $db->query("SELECT DISTINCT receiving_code FROM source_destination WHERE shipping_code='$source_code' && receiving_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
    $query1 = $db->query("SELECT DISTINCT receiving_location,id FROM receiving_location WHERE receiving_location LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
$skillData = array(); 
if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){
        $s_d=$db->query("SELECT * FROM source_destination WHERE shipping_code='$source_code' AND receiving_code='".$row['receiving_code']."'")->fetch_assoc();
        $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
        $data['id'] = $row['id']; 
        $data['value'] = $row['receiving_code'].'('.$r_l['receiving_location'].')';
        $data['value1'] = $row['receiving_code'];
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
else if($query1->num_rows > 0){
    while($row1 = $query1->fetch_assoc()){ 
        $s_d=$db->query("SELECT * FROM source_destination WHERE receiving_location='".$row1['id']."' AND shipping_code='$source_code'");
        if($s_d->num_rows>0) {
            $s_d1=$s_d->fetch_assoc();
            $data['id'] = $row1['id'];
            $data['value'] = $s_d1['receiving_code'].'('.$row1['receiving_location'].')';
            $data['value1'] = $s_d1['receiving_code'];
            array_push($skillData, $data); 
        } 
        // else {
        //     $skillData = array(); 
        //     $data['id'] = 0; 
        //     $data['value'] = "No Record Found"; 
        //     array_push($skillData, $data); 
        // }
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