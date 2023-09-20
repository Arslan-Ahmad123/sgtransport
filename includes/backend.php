<?php
include '../includes/connection.php';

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
            $tot_qty = 0;
            $pro_id = $row['id'];
            $purchase_count_query = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id='$pro_id'");
            if($purchase_count_query->num_rows > 0)
            {
                
              while($row1 = $purchase_count_query->fetch_assoc())
              {
                  $pur_query = $db->query("SELECT * FROM purchase_invoices WHERE id= '".$row1['pur_list_id']."'")->fetch_assoc();
                  if($pur_query['status'] == 1)
                  {
                       $pur_qty = $pur_qty + $row1['pro_qty']*1;
                       
                  }
              }
            }
            $sale_count_query = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if($sale_count_query->num_rows > 0)
            {
              while($row2 = $sale_count_query->fetch_assoc())
              {
                   $sale_query = $db->query("SELECT * FROM sale_invoices WHERE id= '".$row2['sale_inv_id']."'")->fetch_assoc();
                   if($sale_query['status'] == 1)
                   {
                      $sale_qty = $sale_qty + $row2['pro_qty']*1;
                    
                   }
              }

            }
            $return_count_query = $db->query("SELECT * FROM return_invoices_products WHERE pro_id='$pro_id'");
            if($return_count_query->num_rows > 0)
            {
              while($row3 = $return_count_query->fetch_assoc())
              {
                   $return_query = $db->query("SELECT * FROM return_invoices WHERE id= '".$row3['sale_inv_id']."'")->fetch_assoc();
                   if($return_query['status'] == 1)
                   {
                      $return_qty = $return_qty + $row3['pro_qty']*1;
                     
                   }
              }

            }
    
           $tot_qty = $pur_qty - $sale_qty + $return_qty; 
          
            if($row['pro_min_stk']*1 > $tot_qty*1)
            {
                $count++;
            }
          }
          echo $count;  
        }
                          
                
}
?>