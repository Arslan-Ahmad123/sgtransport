<?php
include ('../includes/connection.php');
extract($_POST);
if(isset($_POST['cal_noti']))
{
     $query = "SELECT * FROM products ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            
            $count= 0;
                      
            while($row = $exe->fetch_assoc())
          {
            $pur_qty = 0;
            $sale_qty = 0;
            $return_qty = 0;
            $stk_qty=0;
            $tot_qty = 0;
            $pro_id = $row['id'];
                 $stk_count_query = $db->query("SELECT * FROM stk_invoices_products WHERE pro_id='$pro_id'");
            if($stk_count_query->num_rows > 0)
            {
                
              while($rowop = $stk_count_query->fetch_assoc())
              {
                  
                       $stk_qty = $stk_qty + $rowop['pro_qty'];
                       //$total_qty = $total_qty + $rowop['pro_qty'];
                  
              }

            }
            $purchase_count_query = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id='$pro_id'");
            if($purchase_count_query->num_rows > 0)
            {
                
              while($row1 = $purchase_count_query->fetch_assoc())
              {
                  //$pur_query = $db->query("SELECT * FROM purchase_invoices WHERE id= '".$row1['pur_list_id']."'")->fetch_assoc();
                  //if($pur_query['status'] == 1 )
                  //{
                       $pur_qty = $pur_qty + $row1['pro_qty']*1;
                       
                  //}
              }
            }
            $sale_count_query = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if($sale_count_query->num_rows > 0)
            {
              while($row2 = $sale_count_query->fetch_assoc())
              {
                  // $sale_query = $db->query("SELECT * FROM sale_invoices WHERE id= '".$row2['sale_inv_id']."'")->fetch_assoc();
                  // if($sale_query['status'] == 1)
                  // {
                      $sale_qty = $sale_qty + $row2['pro_qty']*1;
                    
                 //  }
              }

            }
            $return_count_query = $db->query("SELECT * FROM return_invoices_products WHERE pro_id='$pro_id'");
            if($return_count_query->num_rows > 0)
            {
              while($row3 = $return_count_query->fetch_assoc())
              {
                   //$return_query = $db->query("SELECT * FROM return_invoices WHERE id= '".$row3['sale_inv_id']."'")->fetch_assoc();
                   //if($return_query['status'] == 1)
                   //{
                      $return_qty = $return_qty + $row3['pro_qty']*1;
                     
                  // }
              }

            }
    
           $tot_qty = $stk_qty + $pur_qty - $sale_qty + $return_qty; 
          
            if($row['pro_min_stk']*1 > $tot_qty*1)
            {
                $count++;
            }
          }
        
        }
              mysqli_close($db);            
            echo $count; 
            
}
if(isset($_POST['entry_id']))
{
   $arr = [];
   $query =  $db->query("SELECT * FROM day_book WHERE id='".$_POST['entry_id']."'")->fetch_assoc();
   $arr[0] = $query['e_date'];
   $arr[1] = $query['amount'];
   $arr[2] = $query['reason'];
   mysqli_close($db);
   echo json_encode($arr);
   
}
if (isset($_POST['del_ent_id'])) {
 $query = $db->query("SELECT * FROM day_book WHERE id='" . $_POST['del_ent_id'] . "'")->fetch_assoc();
 if($query['e_date'] == date("Y-m-d"))
 {
     if ($query['list_hint'] == 'credit') {
      $query_ob = $db->query("SELECT * FROM opening_balance ORDER BY id DESC LIMIT 1")->fetch_assoc();
      $u_closing = $query_ob['closing_balance'] - $query['amount'];
      $db->query("UPDATE opening_balance SET closing_balance='$u_closing' WHERE id='" . $query_ob['id'] . "'");
     } else {
      $query_ob = $db->query("SELECT * FROM opening_balance ORDER BY id DESC LIMIT 1")->fetch_assoc();
      $u_closing = $query_ob['closing_balance'] + $query['amount'];
      $db->query("UPDATE opening_balance SET closing_balance='$u_closing' WHERE id='" . $query_ob['id'] . "'");
     }
 }
 $db->query("DELETE FROM day_book WHERE id='" . $_POST['del_ent_id'] . "'");
 mysqli_close($db);
}
if(isset($_POST['u_entry_id']) && isset($_POST['u_entry_date']) && isset($_POST['u_entry_amount']) && isset($_POST['u_entry_reason']))
{
   $query = $db->query("SELECT * FROM day_book WHERE id='".$_POST['u_entry_id']."'")->fetch_assoc();
   if($_POST['u_entry_amount'] > $query['amount'])
   {
       $tot = $_POST['u_entry_amount'] - $query['amount'];
       $closing_tot = $db->query("SELECT * FROM opening_balance ORDER BY id DESC")->fetch_assoc();
       $closing_tot_bal = $closing_tot['closing_balance'] + $tot;
       $db->query("UPDATE opening_balance SET closing_balance='$closing_tot_bal' WHERE id='".$closing_tot['id']."'");
       
   }
      if($_POST['u_entry_amount'] < $query['amount'])
   {
       $tot = $query['amount'] - $_POST['u_entry_amount'];
       $closing_tot = $db->query("SELECT * FROM opening_balance ORDER BY id DESC")->fetch_assoc();
       $closing_tot_bal = $closing_tot['closing_balance'] - $tot;
       $db->query("UPDATE opening_balance SET closing_balance='$closing_tot_bal' WHERE id='".$closing_tot['id']."'");
       
   }
   $db->query("UPDATE day_book SET e_date='".$_POST['u_entry_date']."', amount='".$_POST['u_entry_amount']."', reason='".$_POST['u_entry_reason']."'  WHERE id='".$_POST['u_entry_id']."'");
   mysqli_close($db);
   
   
}
            ?>