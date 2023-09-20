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
// $query = $db->query("SELECT * FROM direct WHERE material_code LIKE '%".$searchTerm."%' OR material_name LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
// $skillData = array(); 
// if($query->num_rows > 0){ 
//     while($row = $query->fetch_assoc()){ 
//         $data['id'] = $row['id']; 
//         $data['value'] = $row['material_name'].' ('.$row['material_code'].')';
//         $data['table']='direct';
      
//         array_push($skillData, $data); 
//     }
    
    
//     $query1 = $db->query("SELECT * FROM empty WHERE material_code LIKE '%".$searchTerm."%' OR description LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
 
//     // Generate array with skills data 
   
//     if($query1->num_rows > 0){ 
//         while($row = $query1->fetch_assoc()){ 
//             $data['id'] = $row['id']; 
//             $data['value'] = $row['description'].' ('.$row['material_code'].')';
//             $data['table']='empty';
//             array_push($skillData, $data); 
//         } 
//     }
    
    
//     $query2 = $db->query("SELECT * FROM finished_good WHERE description LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
//     // Generate array with skills data 
    
//     if($query2->num_rows > 0){ 
//         while($row = $query2->fetch_assoc()){ 
//             $data['id'] = $row['id']; 
//             $data['value'] = $row['description'];
//             $data['table']='finished_good';
//             array_push($skillData, $data); 
//         } 
//     }
    
    
    
    
    
    
// }else if($query->num_rows==0){
// 	$query = $db->query("SELECT * FROM empty WHERE material_code LIKE '%".$searchTerm."%' OR description LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
 
//     // Generate array with skills data 
//     $skillData = array(); 
//     if($query->num_rows > 0){ 
//         while($row = $query->fetch_assoc()){ 
//             $data['id'] = $row['id']; 
//             $data['value'] = $row['description'].' ('.$row['material_code'].')';
//             $data['table']='empty';
//             array_push($skillData, $data); 
//         } 
        
        
//         $query1 = $db->query("SELECT * FROM finished_good WHERE description LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
//         // Generate array with skills data 
        
//         if($query1->num_rows > 0){ 
//             while($row = $query1->fetch_assoc()){ 
//                 $data['id'] = $row['id']; 
//                 $data['value'] = $row['description']; 
//                 $data['table']='finished_good';
//                 array_push($skillData, $data); 
//             } 
//         }
        
        
//     } else {
//     $query1 = $db->query("SELECT * FROM finished_good WHERE description LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
//     // Generate array with skills data 
//     $skillData = array(); 
//     if($query1->num_rows > 0){ 
//         while($row = $query1->fetch_assoc()){ 
//             $data['id'] = $row['id']; 
//             $data['value'] = $row['description'];
//             $data['table']='finished_good';
//             array_push($skillData, $data); 
//         } 
//     }   else{
// 	    $skillData = array(); 
//         $data['id'] = 0; 
//         $data['value'] = "No Record Found"; 
//         array_push($skillData, $data); 
    

//         } 
//     }
// }
$query1 = $db->query("SELECT * FROM finished_good WHERE description LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10");
// Generate array with skills data 
$skillData = array(); 
if($query1->num_rows > 0){ 
    while($row = $query1->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = $row['description'];
        $data['table']='finished_good';
        array_push($skillData, $data); 
    } 
}   else{
    $skillData = array(); 
    $data['id'] = 0; 
    $data['value'] = "No Record Found"; 
    array_push($skillData, $data); 
} 


echo json_encode($skillData); 
?>