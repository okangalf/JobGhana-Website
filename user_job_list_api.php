<?php include("includes/connection.php");
 
	include('includes/function.php');
    
    $file_path = 'http://'.$_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']).'/';


    function get_apply_count($job_id)
    {
      global $mysqli;

      $qry_apply="SELECT COUNT(*) as num FROM tbl_apply WHERE job_id='".$job_id."'";
      $total_apply= mysqli_fetch_array(mysqli_query($mysqli,$qry_apply));
      $total_apply = $total_apply['num'];

      if($total_apply)
      {
        return $total_apply;
      }
      else
      {
        return 0;
      }
      

    }


	  $user_id=$_GET['user_id'];  

    $jsonObj= array();  
  
      $query="SELECT * FROM tbl_jobs
    LEFT JOIN tbl_category ON tbl_jobs.cat_id= tbl_category.cid 
    where tbl_jobs.user_id='".$user_id."' AND tbl_jobs.status='1' ORDER BY tbl_jobs.id DESC";

    $sql = mysqli_query($mysqli,$query)or die(mysqli_error());

    while($data = mysqli_fetch_assoc($sql))
    {
      $row['id'] = $data['id'];
      $row['cat_id'] = $data['cat_id'];
      $row['job_name'] = $data['job_name'];       
      $row['job_mail'] = $data['job_mail']; 
      $row['job_designation'] = $data['job_designation'];
      $row['job_company_name'] = $data['job_company_name'];
      $row['job_address'] = $data['job_address'];      
      $row['job_image'] = $file_path.'images/'.$data['job_image'];
      $row['job_image_thumb'] = $file_path.'images/thumbs/'.$data['job_image'];
      $row['job_date'] = date('m/d/Y',$data['job_date']);

      $row['job_apply_total'] = get_apply_count($data['id']);
 
 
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

	 
?>