<?php include("includes/connection.php");
 
	include('includes/function.php');

	$file_path = 'http://'.$_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']).'/';
 
	$qry = "SELECT * FROM tbl_users WHERE id = '".$_GET['id']."'"; 
	$result = mysqli_query($mysqli,$qry);
	 
	$row = mysqli_fetch_assoc($result);

	if($row['user_image'])
	{
		$user_image=$file_path.'images/'.$row['user_image'];
	} 
	else
	{
		$user_image='';
	}
	
	if($row['user_resume'])
	{
		$user_resume=$file_path.'uploads/'.$row['user_resume'];
	} 
	else
	{
		$user_resume='';
	}
  				 
    $set['JOBS_APP'][]=array('user_id' => $row['id'],'user_type' => $row['user_type'],'name'=>$row['name'],'email'=>$row['email'],'phone'=>$row['phone'],'city'=>$row['city'],'address'=>$row['address'],'user_image'=>$user_image,'user_resume'=>$user_resume,'success'=>'1');
			  
		 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	 exit;
	 
?>