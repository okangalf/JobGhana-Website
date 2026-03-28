<?php include("includes/connection.php");
 
	include('includes/function.php');
 
	
    Delete('tbl_jobs','id='.$_GET['job_id'].''); 

    Delete('tbl_apply','job_id='.$_GET['job_id'].''); 
	 
  				 
    $set['JOBS_APP'][]=array('msg' => 'Job has been deleted','success'=>'1');
			  
		 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	 exit;
	 
?>