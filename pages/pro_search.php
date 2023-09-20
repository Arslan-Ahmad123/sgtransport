<?php
// Database configuration 
$dbHost     = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName     = "imraovee_imrantrader"; 
 
// Create database connection 
$db = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName); 
 
// Check connection 
if ($db->connect_error) { 
    die("Connection failed: " . $db->connect_error); 
} 
 
// Get search term 
$searchTerm = $_GET['term']; 
 
// Fetch matched data from the database 
$query = $db->query("SELECT * FROM products WHERE product_code LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
 
// Generate array with skills data 
$skillData = array(); 
if($query->num_rows > 0){ 
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = ucfirst($row['product_detail']).' ('.$row['product_code'].')'; 
      
        array_push($skillData, $data); 
    } 
}else if($query->num_rows==0){
	$query = $db->query("SELECT * FROM products WHERE product_detail LIKE '%".$searchTerm."%' ORDER BY id DESC LIMIT 10"); 
 
// Generate array with skills data 
$skillData = array(); 
if($query->num_rows > 0){ 
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['id']; 
        $data['value'] = ucfirst($row['product_detail']).' ('.$row['product_code'].')'; 
        array_push($skillData, $data); 
    } 
}else{
	$skillData = array(); 

        $data['id'] = 0; 
        $data['value'] = "No Record Found"; 
        array_push($skillData, $data); 
    

}

}
 
// Return results as json encoded array 
echo json_encode($skillData);
