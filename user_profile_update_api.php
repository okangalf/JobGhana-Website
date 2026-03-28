<?php include("includes/connection.php");
 
	include('includes/function.php');

		$qry = "SELECT * FROM tbl_users WHERE email = '".$_POST['email']."'"; 
		$result = mysqli_query($mysqli,$qry);
		$row = mysqli_fetch_assoc($result);
 	 	

 	 	if($_FILES['user_image']['name']!='')
         {

         	     $user_image=rand(0,99999)."_".$_FILES['user_image']['name'];
	 	 
			     //Main Image
				 $tpath1='images/'.$user_image; 			 
			     $pic1=compress_image($_FILES["user_image"]["tmp_name"], $tpath1, 80);

		 }
		 else
		 {
		 	$user_image=$row['user_image'];
		 }

		 if($_FILES['user_resume']['name']!='')
         {

         	     $user_resume=rand(0,99999)."_".$_FILES['user_resume']['name'];
	 	 
			     //Main Image
				 $tpath1='uploads/'.$user_resume; 			 
 				 move_uploaded_file($_FILES["user_resume"]["tmp_name"],
      "uploads/" . $user_resume);
	
		 }
		 else
		 {
		 	$user_resume=$row['user_resume'];
		 } 

 	 	if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) 
		{
			$set['JOBS_APP'][]=array('msg' => "Invalid email format!",'success'=>'0');

			header( 'Content-Type: application/json; charset=utf-8' );
			$json = json_encode($set);
			echo $json;
			 exit;
		}
		else if($row['email']==$_POST['email'] AND $row['id']!=$_POST['user_id'])
		{
			$set['JOBS_APP'][]=array('msg' => "Email address already used!",'success'=>'0');

			header( 'Content-Type: application/json; charset=utf-8' );
			$json = json_encode($set);
			echo $json;
			 exit;
		}
 	 	else if($_POST['password']!="")
		{
			$data = array(
 			'name'  =>  $_POST['name'],
			'email'  =>  $_POST['email'],
			'password'  =>  $_POST['password'],
			'phone'  =>  $_POST['phone'],
			'city'  =>  $_POST['city'],
			'address'  =>  $_POST['address'],
			'user_image' => $user_image,
			'user_resume' => $user_resume
			);
		}
		else
		{
			$data = array(
 			'name'  =>  $_POST['name'],
			'email'  =>  $_POST['email'],			 
			'phone'  =>  $_POST['phone'],
			'city'  =>  $_POST['city'],
			'address'  =>  $_POST['address'],
			'user_image' => $user_image,
			'user_resume' => $user_resume
			);
		}
 
		
	$user_edit=Update('tbl_users', $data, "WHERE id = '".$_POST['user_id']."'");
 		 
	  				 
	$set['JOBS_APP'][]=array('msg'=>'Updated','success'=>'1');		 
		 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	 exit;
	 
?>