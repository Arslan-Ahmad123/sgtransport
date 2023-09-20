<?php
require_once("dbcontroller.php");
$db_handle = new DBController();
if(!empty($_POST["keyword"])) {
$query ="SELECT * FROM products WHERE pro_code like '" . $_POST["keyword"] . "%' ORDER BY id DESC LIMIT 0,6";
$result = $db_handle->runQuery($query);
if(!empty($result)) {
?>

<ul id="country-list" tabindex="0">
<?php
foreach($result as $country) {
	if($country['pro_name'] == null)
	{
		$country['pro_name'] = "<b style='color:white;'>No Name</b>";
	}
?>
<li tabindex="-1" style="margin-top: 0px; border:1px solid black" onClick="add_product_in_list_return('<?php echo $country["id"]; ?>');"><img src="<?php echo $country['item_pic']; ?> " style="border-radius: 10px;" width=50 height=50 style="margin-right: 20px" /><?php echo '<p style=" font-weight: bold; color:black; margin-top:-45px; margin-left:60px; font-size:13px">'.($country['pro_code']).'</p>'; ?>
<?php echo '<p style="color:black; margin-top:-20px; margin-left:60px; font-size:13px">'.$country['pro_name'].'</p>'; ?></li>
<?php } ?>
</ul>
<?php }

else{
	?>
	<ul id="country-list">

<li style="margin-top: 0px; border:1px solid black"><center><h6 style="color:black; font-weight: bold">No Product Found</h6></center></li>

</ul>
<?php
} } ?>