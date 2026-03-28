<?php include("includes/header.php");

$file_path = 'http://'.$_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']).'/';
?>
<div class="row">
      <div class="col-sm-12 col-xs-12">
     	 	<div class="card">
		        <div class="card-header">
		          Example API urls
		        </div>
       			    <div class="card-body no-padding">
         		
         			 <pre><code class="html"><b>Latest Job</b><br><?php echo $file_path."api.php?latest"?><br><br><b>Category List</b><br><?php echo $file_path."api.php?cat_list"?><br><br><b>Jobs by Cat ID</b><br><?php echo $file_path."api.php?cat_id=1"?><br><br><b>Jobs Search</b><br><?php echo $file_path."api.php?job_search=Information"?><br><br><b>Single Job</b><br><?php echo $file_path."api.php?job_id=2"?><br><br><b>App Details</b><br><?php echo $file_path."api.php"?><br><br><b>User Register</b><br><?php echo $file_path."user_register_api.php?user_type=1&name=john&email=john@gmail.com&password=123456&phone=1234567891"?><br><br><b>User Login</b><br><?php echo $file_path."user_login_api.php?email=john@gmail.com&password=123456"?><br><br><b>User Profile</b><br><?php echo $file_path."user_profile_api.php?id=2"?><br><br><b>User Profile Update</b>(Post Method-user_id,name,email,password,phone,city,address,user_image,user_resume)<br><?php echo $file_path."user_profile_update_api.php"?><br><br><b>Forgot Password</b><br><?php echo $file_path."user_forgot_pass_api.php?email=john@gmail.com"?><br><br><b>Job Add</b>(Post Method: user_id,cat_id,job_name,job_designation,job_desc,job_salary,job_company_name,job_company_website,job_phone_number,job_mail,job_vacancy,job_address,job_qualification,job_skill,job_image,job_date)<br><?php echo $file_path."user_job_add_api.php"?><br><br><b>Job Edit</b>(Post Method: job_id,user_id,cat_id,job_name,job_designation,job_desc,job_salary,job_company_name,job_company_website,job_phone_number,job_mail,job_vacancy,job_address,job_qualification,job_skill,job_image,job_date)<br><?php echo $file_path."user_job_edit_api.php"?><br><br><b>Job Delete</b><br><?php echo $file_path."user_job_delete_api.php?job_id=25"?><br><br><b>Job List</b><br><?php echo $file_path."user_job_list_api.php?user_id=1"?><br><br><b>Apply Job</b><br><?php echo $file_path."apply_job_api.php?user_id=1&job_id=2"?><br><br><b>Apply Job User List</b><br><?php echo $file_path."user_job_apply_list_api.php?job_id=25"?></code></pre>
       		
       				</div>
          	</div>
        </div>
</div>
    <br/>
    <div class="clearfix"></div>
        
<?php include("includes/footer.php");?>       
