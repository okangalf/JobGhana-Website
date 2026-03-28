<?php include("includes/connection.php");
 	  include("includes/function.php"); 	
	
	$file_path = 'http://'.$_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']).'/';
 	 
	if(isset($_GET['cat_list']))
 	{
 		$jsonObj= array();
		
		$cat_order=API_CAT_ORDER_BY;


		$query="SELECT cid,category_name,category_image FROM tbl_category WHERE status='1' ORDER BY tbl_category.".$cat_order."";
		$sql = mysqli_query($mysqli,$query)or die(mysql_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			 

			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path.'images/'.$data['category_image'];
			$row['category_image_thumb'] = $file_path.'images/thumbs/'.$data['category_image'];
 
			array_push($jsonObj,$row);
		
		}

		$set['JOBS_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
	else if(isset($_GET['cat_id']))
	{
		$post_order_by=API_CAT_POST_ORDER_BY;

		$cat_id=$_GET['cat_id'];	

		$jsonObj= array();	
	
	    $query="SELECT * FROM tbl_jobs
		LEFT JOIN tbl_category ON tbl_jobs.cat_id= tbl_category.cid 
		where tbl_jobs.cat_id='".$cat_id."' AND tbl_jobs.status='1' ORDER BY tbl_jobs.id ".$post_order_by."";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['job_name'] = $data['job_name'];
			$row['job_designation'] = $data['job_designation'];
			$row['job_desc'] = $data['job_desc'];
			$row['job_salary'] = $data['job_salary'];
			$row['job_company_name'] = $data['job_company_name'];
			$row['job_company_website'] = $data['job_company_website'];
			$row['job_phone_number'] = $data['job_phone_number'];
			$row['job_mail'] = $data['job_mail'];
			$row['job_vacancy'] = $data['job_vacancy'];
			$row['job_address'] = $data['job_address'];
			$row['job_qualification'] = $data['job_qualification'];
			$row['job_skill'] = $data['job_skill'];
			$row['job_image'] = $data['job_image'];
			$row['job_image'] = $file_path.'images/'.$data['job_image'];
			$row['job_image_thumb'] = $file_path.'images/thumbs/'.$data['job_image'];
			$row['job_date'] = date('m/d/Y',$data['job_date']);
 

			 

			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path.'images/'.$data['category_image'];
			$row['category_image_thumb'] = $file_path.'images/thumbs/'.$data['category_image'];
			 

			array_push($jsonObj,$row);
		
		}

		$set['JOBS_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();

		
	}	 
	else if(isset($_GET['latest']))
	{
		//$limit=$_GET['latest'];	 

		$limit=API_LATEST_LIMIT;

		$jsonObj= array();	
 
		$query="SELECT * FROM tbl_jobs
		LEFT JOIN tbl_category ON tbl_jobs.cat_id= tbl_category.cid 
		WHERE tbl_jobs.status='1' ORDER BY tbl_jobs.id DESC LIMIT $limit";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['job_name'] = $data['job_name'];
			$row['job_designation'] = $data['job_designation'];
			$row['job_desc'] = $data['job_desc'];
			$row['job_salary'] = $data['job_salary'];
			$row['job_company_name'] = $data['job_company_name'];
			$row['job_company_website'] = $data['job_company_website'];
			$row['job_phone_number'] = $data['job_phone_number'];
			$row['job_mail'] = $data['job_mail'];
			$row['job_vacancy'] = $data['job_vacancy'];
			$row['job_address'] = $data['job_address'];
			$row['job_qualification'] = $data['job_qualification'];
			$row['job_skill'] = $data['job_skill'];
			$row['job_image'] = $data['job_image'];
			$row['job_image'] = $file_path.'images/'.$data['job_image'];
			$row['job_image_thumb'] = $file_path.'images/thumbs/'.$data['job_image'];
			$row['job_date'] = date('m/d/Y',$data['job_date']);

			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path.'images/'.$data['category_image'];
			$row['category_image_thumb'] = $file_path.'images/thumbs/'.$data['category_image'];
			 

			array_push($jsonObj,$row);
		
		}

		$set['JOBS_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();

	}
	else if(isset($_GET['job_search']))
	{
 
		$job_search=$_GET['job_search'];	

		$jsonObj= array();	
	
	    $query="SELECT * FROM tbl_jobs
		LEFT JOIN tbl_category ON tbl_jobs.cat_id= tbl_category.cid 
		where tbl_jobs.job_name LIKE '%".$job_search."%' AND tbl_jobs.status='1' ORDER BY tbl_jobs.job_name";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['job_name'] = $data['job_name'];
			$row['job_designation'] = $data['job_designation'];
			$row['job_desc'] = $data['job_desc'];
			$row['job_salary'] = $data['job_salary'];
			$row['job_company_name'] = $data['job_company_name'];
			$row['job_company_website'] = $data['job_company_website'];
			$row['job_phone_number'] = $data['job_phone_number'];
			$row['job_mail'] = $data['job_mail'];
			$row['job_vacancy'] = $data['job_vacancy'];
			$row['job_address'] = $data['job_address'];
			$row['job_qualification'] = $data['job_qualification'];
			$row['job_skill'] = $data['job_skill'];
			$row['job_image'] = $data['job_image'];
			$row['job_image'] = $file_path.'images/'.$data['job_image'];
			$row['job_image_thumb'] = $file_path.'images/thumbs/'.$data['job_image'];
			$row['job_date'] = date('m/d/Y',$data['job_date']);
 

			 

			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path.'images/'.$data['category_image'];
			$row['category_image_thumb'] = $file_path.'images/thumbs/'.$data['category_image'];
			 

			array_push($jsonObj,$row);
		
		}

		$set['JOBS_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();

		
	}	  
	else if(isset($_GET['job_id']))
	{
		  
				 
		$jsonObj= array();	

		$query="SELECT * FROM tbl_jobs
		LEFT JOIN tbl_category ON tbl_jobs.cat_id= tbl_category.cid
		WHERE tbl_jobs.id='".$_GET['job_id']."'";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['job_name'] = $data['job_name'];
			$row['job_designation'] = $data['job_designation'];
			$row['job_desc'] = $data['job_desc'];
			$row['job_salary'] = $data['job_salary'];
			$row['job_company_name'] = $data['job_company_name'];
			$row['job_company_website'] = $data['job_company_website'];
			$row['job_phone_number'] = $data['job_phone_number'];
			$row['job_mail'] = $data['job_mail'];
			$row['job_vacancy'] = $data['job_vacancy'];
			$row['job_address'] = $data['job_address'];
			$row['job_qualification'] = $data['job_qualification'];
			$row['job_skill'] = $data['job_skill'];
			$row['job_image'] = $data['job_image'];
			$row['job_image'] = $file_path.'images/'.$data['job_image'];
			$row['job_image_thumb'] = $file_path.'images/thumbs/'.$data['job_image'];
			$row['job_date'] = date('m/d/Y',$data['job_date']);

			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path.'images/'.$data['category_image'];
			$row['category_image_thumb'] = $file_path.'images/thumbs/'.$data['category_image'];
			 
   
			array_push($jsonObj,$row);
		
		}
 

		$set['JOBS_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();	
 

	}	  	 
	else 
	{
		$jsonObj= array();	

		$query="SELECT * FROM tbl_settings WHERE id='1'";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			 
			$row['app_name'] = $data['app_name'];
			$row['app_logo'] = $data['app_logo'];
			$row['app_version'] = $data['app_version'];
			$row['app_author'] = $data['app_author'];
			$row['app_contact'] = $data['app_contact'];
			$row['app_email'] = $data['app_email'];
			$row['app_website'] = $data['app_website'];
			$row['app_description'] = $data['app_description'];
 			$row['app_developed_by'] = $data['app_developed_by'];

 			$row['app_privacy_policy'] = stripslashes($data['app_privacy_policy']);
 
			$row['publisher_id'] = $data['publisher_id'];
			$row['interstital_ad'] = $data['interstital_ad'];
			$row['interstital_ad_id'] = $data['interstital_ad_id'];
			$row['interstital_ad_click'] = $data['interstital_ad_click'];
 			$row['banner_ad'] = $data['banner_ad'];
 			$row['banner_ad_id'] = $data['banner_ad_id'];
            
            $row['publisher_id_ios'] = $data['publisher_id_ios'];
 			$row['app_id_ios'] = $data['app_id_ios'];
			$row['interstital_ad_ios'] = $data['interstital_ad_ios'];
			$row['interstital_ad_id_ios'] = $data['interstital_ad_id_ios'];
			$row['interstital_ad_click_ios'] = $data['interstital_ad_click_ios'];
 			$row['banner_ad_ios'] = $data['banner_ad_ios'];
 			$row['banner_ad_id_ios'] = $data['banner_ad_id_ios'];

			array_push($jsonObj,$row);
		
		}

		$set['JOBS_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();	
	}		
	 
	 
?>