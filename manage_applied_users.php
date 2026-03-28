<?php include('includes/header.php'); 

    include('includes/function.php');
	include('language/language.php');  


	if(isset($_POST['user_search']))
	 {
		 
		
		$user_qry="SELECT * FROM tbl_apply LEFT JOIN tbl_users ON tbl_users.id= tbl_apply.user_id
				WHERE tbl_users.name like '%".addslashes($_POST['search_value'])."%' or tbl_users.email like '%".addslashes($_POST['search_value'])."%' ORDER BY tbl_users.id DESC";  
							 
		$users_result=mysqli_query($mysqli,$user_qry);
		
		 
	 }
	 else
	 {
	 
							$tableName="tbl_users";		
							$targetpage = "manage_applied_users.php"; 	
							$limit = 15; 
							
							$query = "SELECT COUNT(*) as num FROM $tableName";
							$total_pages = mysqli_fetch_array(mysqli_query($mysqli,$query));
							$total_pages = $total_pages['num'];
							
							$stages = 3;
							$page=0;
							if(isset($_GET['page'])){
							$page = mysqli_real_escape_string($mysqli,$_GET['page']);
							}
							if($page){
								$start = ($page - 1) * $limit; 
							}else{
								$start = 0;	
								}	
							
							
						 $users_qry="SELECT * FROM tbl_apply
						 LEFT JOIN tbl_users ON tbl_users.id= tbl_apply.user_id
						 ORDER BY tbl_apply.ap_id DESC LIMIT $start, $limit";  
							 
							$users_result=mysqli_query($mysqli,$users_qry);
							
	 }
	if(isset($_GET['apply_id']))
	{
		  
		 
		Delete('tbl_apply','ap_id='.$_GET['apply_id'].'');
		
		$_SESSION['msg']="12";
		header( "Location:manage_applied_users.php");
		exit;
	}
	
 	
 	function get_job_info($job_id)
    {
      global $mysqli;

      $qry_job="SELECT * FROM tbl_jobs WHERE id='".$job_id."'";
      $res_job= mysqli_fetch_array(mysqli_query($mysqli,$qry_job));
       
      return  $res_job['job_name']; 

    }
	
	
?>


 <div class="row">
      <div class="col-xs-12">
        <div class="card mrg_bottom">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Manage Applied Users</div>
            </div>
            <div class="col-md-7 col-xs-12">              
                  <div class="search_list">
                    <div class="search_block">
                      <form  method="post" action="">
                        <input class="form-control input-sm" placeholder="Search..." aria-controls="DataTables_Table_0" type="search" name="search_value" required>
                        <button type="submit" name="user_search" class="btn-search"><i class="fa fa-search"></i></button>
                      </form>  
                    </div>
                    
                  </div>
                  
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="row mrg-top">
            <div class="col-md-12">
               
              <div class="col-md-12 col-sm-12">
                <?php if(isset($_SESSION['msg'])){?> 
               	 <div class="alert alert-success alert-dismissible" role="alert"> <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                	<?php echo $client_lang[$_SESSION['msg']] ; ?></a> </div>
                <?php unset($_SESSION['msg']);}?>	
              </div>
            </div>
          </div>
          <div class="col-md-12 mrg-top">
            <table class="table table-striped table-bordered table-hover">
              <thead>
                <tr>
                  <th>Job ID</th>
                  <th>Job Title</th>
                  <th>Name</th>						 
				  <th>Email</th>
				  <th>Phone</th>
				  <th>Resume</th>
                   <th class="cat_action_list">Action</th>
                </tr>
              </thead>
              <tbody>
              	<?php
						$i=0;
						while($users_row=mysqli_fetch_array($users_result))
						{
						 
				?>
                <tr>
                   <td><?php echo $users_row['job_id'];?></td>
                   <td><?php echo get_job_info($users_row['job_id']);?></td> 
                   <td><?php echo $users_row['name'];?></td>
		           <td><?php echo $users_row['email'];?></td>   
		           <td><?php echo $users_row['phone'];?></td>
		           <td><?php if(isset($users_row['user_resume'])){?><a href="<?php echo 'uploads/'.$users_row['user_resume'];?>" class="btn btn-success btn-xs" target="_blank" style="padding: 5px 10px;">Resume</a><?php }?></td> 
                   <td> 
                    <a href="manage_applied_users.php?apply_id=<?php echo $users_row['ap_id'];?>" onclick="return confirm('Are you sure you want to delete this user?');" class="btn btn-default">Delete</a></td>
                </tr>
               <?php
						
						$i++;
						}
			   ?>
              </tbody>
            </table>
          </div>
          <div class="col-md-12 col-xs-12">
            <div class="pagination_item_block">
              <nav>
              	<?php if(!isset($_POST["user_search"])){ include("pagination.php");}?>                 
              </nav>
            </div>
          </div>
          <div class="clearfix"></div>
        </div>
      </div>
    </div>     



<?php include('includes/footer.php');?>                  