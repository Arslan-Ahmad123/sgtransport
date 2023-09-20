<?php
include '../includes/connection.php';
extract($_POST);
if(isset($_POST['check_balance']))
{
                  
                  $num=0;
                  $exe_cust = $db->query("SELECT * FROM  customer_account");
                       $exe_emp = $db->query("SELECT * FROM employee_aacount");
                  while($row_cust = $exe_cust->fetch_assoc())
                  {
                      $credit = 0;
                  $debit = 0;
                  $acc_id  = $row_cust['acc_code'];
                  $exe_db = $db->query("SELECT * FROM day_book WHERE code ='$acc_id'");
                  if ($exe_db->num_rows > 0) {
                    while ($row = $exe_db->fetch_assoc()) {
                 
                     
                       
                       
                        
                           if ($row['list_hint'] == 'debit') {
                            
                            $debit = $debit + $row['amount'] * 1;
                          } 

                           if ($row['list_hint'] == 'credit') {
                            
                            $credit = $credit + $row['amount'] * 1;
                          }
                        
                        
                      
                    }
                  }
                //   $exe_pi = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id' AND status=1");
                //   if ($exe_pi->num_rows > 0) {
                //     while ($row_pi = $exe_pi->fetch_assoc()) {
                //       $id_pi = $row_pi['id'];
                //       $exe_pi_pro = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi'");
                //       while ($row_pi_pro = $exe_pi_pro->fetch_assoc()) {
                     
                        
                        
                        
                          
                //                                                 $tot_pro = $row_pi_pro['pro_qty'] * $row_pi_pro['pro_pur_amount'];
                //                                                 $credit = $credit + $tot_pro * 1;

                                                        
                         
                                                                
                    
                      
                //       }
                //       if(($row_pi['carrier']*1)>0)
                //       {
                      
                      	   
                          
                          
                                                                
                //                                                 $credit = $credit+$row_pi['carrier'];

                                                            
                          
                      
                      	


                //       }
                //                         if(($row_pi['discount']*1)>0)
                //       {
                      
                      	  
                          
                                                                
                //                                                 $credit = $credit-$row_pi['discount'];

                                                            
                      
                      	 


                //       }
                //     }
                //   }

                  $exe_si = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id' AND status=1");
                  if ($exe_si->num_rows > 0) {
                    while ($row_si = $exe_si->fetch_assoc()) {
                      $id_si = $row_si['id'];
                      $exe_si_pro = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si'");
                      while ($row_si_pro = $exe_si_pro->fetch_assoc()) {
                     
                        
                         
                         
                          
                          
                                                               
                                                                
                          
                        
                                                                if ($row_si_pro['p_dis_per'] == 0) {
                                                                  $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $row_si_pro['p_dis_Rs']);
                                                                  $debit = $debit + $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_si_pro['pro_sale_amount'] * $row_si_pro['p_dis_per'] / 100) ;
                                                                  $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $per_dis_spro);
                                                                  $debit = $debit + $tot_pro_s * 1;
                                                                }

                                                            
                          
                      
                
                      }
                      if(($row_si['carrier']*1)>0)
                      {
                      	
                      	 
                              
                         										
                                                                $debit = $debit+$row_si['carrier'];
                                                                
                                                            
                        
                      	


                      }
                                        if(($row_si['discount']*1)>0)
                      {
                      
                      	          
                           									
                                                                $debit = $debit-$row_si['discount'];
                                                                
                                                            
                        
                      	


                      }
                    }
                  }
                   $exe_ri = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id' AND status=1");
                  if ($exe_ri->num_rows > 0) {
                    while ($row_ri = $exe_ri->fetch_assoc()) {
                      $id_ri = $row_ri['id'];
                      $exe_ri_pro = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri'");
                      while ($row_ri_pro = $exe_ri_pro->fetch_assoc()) {
                      
                         
                                                               
                                                                
                          
                              
                                                                if ($row_ri_pro['p_dis_per'] == 0) {
                                                                  $tot_pro_s = $row_ri_pro['pro_qty'] * ($row_ri_pro['pro_sale_amount'] - $row_ri_pro['p_dis_Rs']);
                                                                  $credit = $credit + $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_ri_pro['pro_sale_amount'] * $row_ri_pro['p_dis_per'] / 100) ;
                                                                  $tot_pro_s = $row_ri_pro['pro_qty'] * ($row_ri_pro['pro_sale_amount'] - $per_dis_spro);
                                                                  $credit = $credit + $tot_pro_s * 1;
                                                                }

                                                                

                                                                
                        
                
                      }
                      if(($row_ri['carrier']*1)>0)
                      {
                      
                      	   
                              
                         										
                                                                $credit = $credit+$row_ri['carrier'];
                                                                
                                                            
                          
                      	


                      }
                                        if(($row_ri['discount']*1)>0)
                      {
                      	
                      	      
                           									 
                                                                $credit = $credit-$row_ri['discount'];
                                                                
                                                               
                          
                                                               
                          											
                                                                
                        

                                                                
                        
                      	


                      }
                    }
                  }
                   $tot_si = $credit - $debit;
                         if ($tot_si < 0) {
                                                                  $num++;
                                                                } 
}
 while($row_emp = $exe_emp->fetch_assoc())
                  {
                      $credit = 0;
                  $debit = 0;
                  $acc_id_e  = $row_emp['cust_id'];
                  $exe_db_e = $db->query("SELECT * FROM day_book WHERE code ='$acc_id_e'");
                  if ($exe_db_e->num_rows > 0) {
                    while ($row_e = $exe_db_e->fetch_assoc()) {
                 
                     
                       
                       
                        
                           if ($row_e['list_hint'] == 'debit') {
                            
                            $debit = $debit + $row_e['amount'] * 1;
                          } 

                           if ($row_e['list_hint'] == 'credit') {
                            
                            $credit = $credit + $row_e['amount'] * 1;
                          }
                        
                        
                      
                    }
                  }
                //   $exe_pi = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id' AND status=1");
                //   if ($exe_pi->num_rows > 0) {
                //     while ($row_pi = $exe_pi->fetch_assoc()) {
                //       $id_pi = $row_pi['id'];
                //       $exe_pi_pro = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi'");
                //       while ($row_pi_pro = $exe_pi_pro->fetch_assoc()) {
                     
                        
                        
                        
                          
                //                                                 $tot_pro = $row_pi_pro['pro_qty'] * $row_pi_pro['pro_pur_amount'];
                //                                                 $credit = $credit + $tot_pro * 1;

                                                        
                         
                                                                
                    
                      
                //       }
                //       if(($row_pi['carrier']*1)>0)
                //       {
                      
                      	   
                          
                          
                                                                
                //                                                 $credit = $credit+$row_pi['carrier'];

                                                            
                          
                      
                      	


                //       }
                //                         if(($row_pi['discount']*1)>0)
                //       {
                      
                      	  
                          
                                                                
                //                                                 $credit = $credit-$row_pi['discount'];

                                                            
                      
                      	 


                //       }
                //     }
                //   }

                  $exe_si_e = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id_e' AND status=1");
                  if ($exe_si_e->num_rows > 0) {
                    while ($row_si_e = $exe_si_e->fetch_assoc()) {
                      $id_si_e = $row_si_e['id'];
                      $exe_si_pro_e = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si_e'");
                      while ($row_si_pro_e = $exe_si_pro_e->fetch_assoc()) {
                     
                        
                         
                         
                          
                          
                                                               
                                                                
                          
                        
                                                                if ($row_si_pro_e['p_dis_per'] == 0) {
                                                                  $tot_pro_s_e = $row_si_pro_e['pro_qty'] * ($row_si_pro_e['pro_sale_amount'] - $row_si_pro_e['p_dis_Rs']);
                                                                  $debit = $debit + $tot_pro_s_e * 1;
                                                                } else {
                                                                  $per_dis_spro_e = ($row_si_pro_e['pro_sale_amount'] * $row_si_pro_e['p_dis_per'] / 100) ;
                                                                  $tot_pro_s = $row_si_pro_e['pro_qty'] * ($row_si_pro_e['pro_sale_amount'] - $per_dis_spro_e);
                                                                  $debit = $debit + $tot_pro_s_e * 1;
                                                                }

                                                            
                          
                      
                
                      }
                      if(($row_si_e['carrier']*1)>0)
                      {
                      	
                      	 
                              
                         										
                                                                $debit = $debit + $row_si_e['carrier'];
                                                                
                                                            
                        
                      	


                      }
                                        if(($row_si_e['discount']*1)>0)
                      {
                      
                      	          
                           									
                                                                $debit = $debit-$row_si_e['discount'];
                                                                
                                                            
                        
                      	


                      }
                    }
                  }
                   $exe_ri_e = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id_e' AND status=1");
                  if ($exe_ri_e->num_rows > 0) {
                    while ($row_ri_e = $exe_ri_e->fetch_assoc()) {
                      $id_ri_e = $row_ri_e['id'];
                      $exe_ri_pro_e = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri_e'");
                      while ($row_ri_pro_e = $exe_ri_pro_e->fetch_assoc()) {
                      
                         
                                                               
                                                                
                          
                              
                                                                if ($row_ri_pro_e['p_dis_per'] == 0) {
                                                                  $tot_pro_s_e = $row_ri_pro_e['pro_qty'] * ($row_ri_pro_e['pro_sale_amount'] - $row_ri_pro_e['p_dis_Rs']);
                                                                  $credit = $credit + $tot_pro_s_e * 1;
                                                                } else {
                                                                  $per_dis_spro_e = ($row_ri_pro_e['pro_sale_amount'] * $row_ri_pro_e['p_dis_per'] / 100) ;
                                                                  $tot_pro_s_e = $row_ri_pro_e['pro_qty'] * ($row_ri_pro_e['pro_sale_amount'] - $per_dis_spro_e);
                                                                  $credit = $credit + $tot_pro_s_e * 1;
                                                                }

                                                                

                                                                
                        
                
                      }
                      if(($row_ri_e['carrier']*1)>0)
                      {
                      
                      	   
                              
                         										
                                                                $credit = $credit+$row_ri_e['carrier'];
                                                                
                                                            
                          
                      	


                      }
                                        if(($row_ri_e['discount']*1)>0)
                      {
                      	
                      	      
                           									 
                                                                $credit = $credit-$row_ri_e['discount'];
                                                                
                                                               
                          
                                                               
                          											
                                                                
                        

                                                                
                        
                      	


                      }
                    }
                  }
                   $tot_si = $credit - $debit;
                         if ($tot_si < 0) {
                                                                  $num++;
                                                                } 
}
	mysqli_close($db);
echo $num;

}
                ?>

