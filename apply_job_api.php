<?php include("includes/connection.php");
 
	include('includes/function.php');

	$qry = "SELECT * FROM tbl_apply WHERE user_id = '".$_GET['user_id']."' AND job_id = '".$_GET['job_id']."'"; 
	$result = mysqli_query($mysqli,$qry);
	$num_rows = mysqli_num_rows($result);
	$row = mysqli_fetch_assoc($result);	 

	if($num_rows==0)
	{
			//Inser data
			$data_apply = array( 
					    'user_id'  =>  $_GET['user_id'],
					    'job_id'  =>  $_GET['job_id']
					    );		

		 	$qry_apply = Insert('tbl_apply',$data_apply);
		 
					  
			$set['JOBS_APP'][]=array('msg' => "JobGhanalication has been sent!",'success'=>'1');
		 

	}
	else
	{
		$set['JOBS_APP'][]=array('msg' => "Already applied...",'success'=>'0');
	}
	
	  
 	 header( 'Content-Type: application/json; charset=utf-8');
     $json = json_encode($set);
				
	 echo $json;
	 exit;
	 
?>