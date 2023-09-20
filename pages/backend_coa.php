<?php
include ('../includes/connection.php');
extract($_POST);

if(isset($_POST['parent_id']))
{
  $count = $db->query("SELECT * FROM main_account WHERE parent_acc_id = '".$_POST['parent_id']."'");
  $code = $_POST['parent_id'].'-'.($count->num_rows+1).'-'.'0'.'-'.'0';
  echo $code;
}
else if(isset($_POST['parent_id_2'])) {
  if($_POST['parent_id_2']!=0){
    $query = $db->query("SELECT * FROM main_account WHERE parent_acc_id = '".$_POST['parent_id_2']."'");
    $id = "<option value =''> Select Main A/C</option>";
  if ($query->num_rows > 0) {
    while ($result = $query->fetch_assoc()) {
      $id .= '<option value =' . $result['counting_number'] . '>' . ucfirst(strtolower($result['main_acc_name'])) . '</option>';
    }
  }
  mysqli_close($db);
}
  else{
       $id = "<option value =''> Select Main A/C</option>";

  }

  echo $id;
}
else if(isset($_POST['parent_id_hint_1']) && isset($_POST['main_acc_id_1'])) {
  
     $count = $db->query("SELECT * FROM group_account WHERE parent_acc_id ='".$_POST['parent_id_hint_1']."' AND main_account_id = '".$_POST['main_acc_id_1']."'");
  $code = $_POST['parent_id_hint_1'].'-'.$_POST['main_acc_id_1'].'-'.($count->num_rows+1).'-'.'0';
  echo $code;
}
else if(isset($_POST['parent_id_3'])) {
  $arr = [];
  if($_POST['parent_id_3']!=0){
    $query = $db->query("SELECT * FROM main_account WHERE parent_acc_id = '".$_POST['parent_id_3']."'");
    $id = "<option value =''> Select Main A/C</option>";
  if ($query->num_rows > 0) {
    while ($result = $query->fetch_assoc()) {
      $id .= '<option value =' . $result['counting_number'] . '>' . ucfirst(strtolower($result['main_acc_name'])) . '</option>';
    }
  }
  $id1 = "<option value =''> Select Group A/C</option>";
  mysqli_close($db);
}
  else{
       $id = "<option value =''> Select Main A/C</option>";
       $id1 = "<option value =''> Select Group A/C</option>";
  }
  $arr[0] = $id;
  $arr[1] = $id1;

  echo json_encode($arr);
}
else if(isset($_POST['parent_id_3_hint']) && isset($_POST['main_id_3_hint'])) {
  
     $query = $db->query("SELECT * FROM group_account WHERE parent_acc_id ='".$_POST['parent_id_3_hint']."' AND main_account_id = '".$_POST['main_id_3_hint']."'");
        $id = "<option value =''> Select Group A/C</option>";
  if ($query->num_rows > 0) {
    while ($result = $query->fetch_assoc()) {
      $id .= '<option value =' . $result['counting_number'] . '>' . ucfirst(strtolower($result['group_acc_name'])) . '</option>';
    }
  }
  else{
       $id = "<option value =''> Select Group A/C</option>";
       //$id1 = "<option value =''> Select Group A/C</option>";
  }
  //$id1 = "<option value =''> Select Group A/C</option>";
  mysqli_close($db);
  echo $id;
}
else if(isset($_POST['parent_id_t']) && isset($_POST['main_acc_id_t']) && isset($_POST['group_acc_id_t'])) {
  
     $count = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id ='".$_POST['parent_id_t']."' AND main_acc_number = '".$_POST['main_acc_id_t']."' AND group_acc_number='".$_POST['group_acc_id_t']."'");
  $code = $_POST['parent_id_t'].'-'.$_POST['main_acc_id_t'].'-'.$_POST['group_acc_id_t'].'-'.($count->num_rows+1);
  echo $code;
}

            ?>