<?php include("includes/connection.php");
 
	include('includes/function.php');
    
    $file_path = 'http://'.$_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']).'/';

  
    $jsonObj= array();  
 

    $query="SELECT * FROM tbl_users
             LEFT JOIN tbl_apply ON tbl_users.id= tbl_apply.user_id 
             WHERE tbl_apply.job_id=".$_GET['job_id']." ORDER BY tbl_users.id DESC";

    $sql = mysqli_query($mysqli,$query)or die(mysqli_error());

    while($data = mysqli_fetch_assoc($sql))
    {
      $row['user_id'] = $data['id'];
      $row['name'] = $data['name'];
      $row['email'] = $data['email'];
      $row['phone'] = $data['phone'];
      $row['city'] = $data['city'];

      if($data['user_image'])
      {
        $user_image=$file_path.'images/'.$data['user_image'];
      } 
      else
      {
        $user_image='';
      }

      $row['user_image'] = $user_image;

      if($data['user_resume'])
      {
        $user_resume=$file_path.'uploads/'.$data['user_resume'];
      } 
      else
      {
        $user_resume='';
      }
  
      $row['user_resume'] = $user_resume;
       
      array_push($jsonObj,$row);
    
    }
 

    $set['JOBS_APP'] = $jsonObj;
    
    header( 'Content-Type: application/json; charset=utf-8' );
      echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die();  

	 
?>