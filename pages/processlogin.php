<?php

require('../includes/connection.php');
require('session.php');
if (isset($_POST['btnlogin'])) {


  $users = $db->real_escape_string(trim($_POST['user']));
  $upass = $db->real_escape_string(trim($_POST['password']));
  $acc_level = $db->real_escape_string(trim($_POST['acc_level']));

  
//create some sql statement            
        $result = $db->query("SELECT * FROM users WHERE username='$users' AND password='$upass' AND active_status='1'");

        
            
            if ($result->num_rows>0) {
              $row = $result->fetch_assoc();

              $_SESSION['MEMBER_ID']  = $row['id'];
              $_SESSION['acc_level'] = $row['account_type']; 
              header('location:index.php');
            } 
            else {
            //IF theres no result
              ?>
                <script type="text/javascript">
                
               window.location = "login.php?msg=0";
                </script>
              <?php

            }

         
        
    
} 
 $db->close();
?>