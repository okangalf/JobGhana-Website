<?php include("includes/connection.php");
 
	include('includes/function.php');
 
	 if($_FILES['job_image']['name']!="")
     {

       $job_image=rand(0,99999)."_".$_FILES['job_image']['name'];
       
       //Main Image
       $tpath1='images/'.$job_image;       
       $pic1=compress_image($_FILES["job_image"]["tmp_name"], $tpath1, 80);
     
       //Thumb Image 
       $thumbpath='images/thumbs/'.$job_image;    
       $thumb_pic1=create_thumb_image($tpath1,$thumbpath,'200','200');   
       
       $data = array(
           'user_id'  =>  $_POST['user_id'], 
           'cat_id'  =>  $_POST['cat_id'],
           'job_name'  =>  addslashes($_POST['job_name']),
           'job_designation'  =>  addslashes($_POST['job_designation']),
           'job_desc'  =>  addslashes($_POST['job_desc']),
           'job_salary'  =>  $_POST['job_salary'],
           'job_company_name'  =>  $_POST['job_company_name'],
           'job_company_website'  =>  $_POST['job_company_website'],
           'job_phone_number'  =>  $_POST['job_phone_number'],
           'job_mail'  =>  $_POST['job_mail'],
           'job_vacancy'  =>  $_POST['job_vacancy'],
           'job_address'  =>  addslashes($_POST['job_address']),
           'job_qualification'  =>  addslashes($_POST['job_qualification']),
           'job_skill'  =>  addslashes($_POST['job_skill']),
           'job_image'  =>  $job_image,
           'job_date'  =>  strtotime($_POST['job_date'])
            ); 

      }
      else
      {
          $data = array( 
           'user_id'  =>  $_POST['user_id'],
           'cat_id'  =>  $_POST['cat_id'],
           'job_name'  =>  addslashes($_POST['job_name']),
           'job_designation'  =>  addslashes($_POST['job_designation']),
           'job_desc'  =>  addslashes($_POST['job_desc']),
           'job_salary'  =>  $_POST['job_salary'],
           'job_company_name'  =>  $_POST['job_company_name'],
           'job_company_website'  =>  $_POST['job_company_website'],
           'job_phone_number'  =>  $_POST['job_phone_number'],
           'job_mail'  =>  $_POST['job_mail'],
           'job_vacancy'  =>  $_POST['job_vacancy'],
           'job_address'  =>  addslashes($_POST['job_address']),
           'job_qualification'  =>  addslashes($_POST['job_qualification']),
           'job_skill'  =>  addslashes($_POST['job_skill']),
           'job_date'  =>  strtotime($_POST['job_date'])
            ); 
      }

 
    $job_edit=Update('tbl_jobs', $data, "WHERE id = '".$_POST['job_id']."'");
			  
	$set['JOBS_APP'][]=array('msg' => 'Job has been updated','success'=>'1');	 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	 exit;
	 
?>