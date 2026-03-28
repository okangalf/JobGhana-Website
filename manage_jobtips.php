<?php include('includes/header.php'); 

    include('includes/function.php');
	include('language/language.php');  


	if(isset($_POST['jobtip_search']))
	 {
		 
		
		$video_qry="SELECT * FROM tbl_jobtips
                  WHERE jobtip_name like '%".addslashes($_POST['search_value'])."%' ORDER BY id DESC";  
							 
		$job_result=mysqli_query($mysqli,$video_qry);
		
		 
	 }
	 else
	 {
	 
							$tableName="tbl_jobtips";		
							$targetpage = "manage_jobtips.php"; 	
							$limit = 10; 
							
							$query ="SELECT COUNT(*) as num FROM tbl_jobtips";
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
							
							
						 $video_qry="SELECT * FROM tbl_jobtips 
                  ORDER BY id DESC LIMIT $start, $limit";
							 
							$job_result=mysqli_query($mysqli,$video_qry);
							
	 }
	if(isset($_GET['jobtip_id']))
	{
 		 
		Delete('tbl_jobtips','id='.$_GET['jobtip_id'].'');
		
		$_SESSION['msg']="12";
		header( "Location:manage_jobtips.php");
		exit;
	}
	
	//Active and Deactive status
	if(isset($_GET['status_deactive_id']))
	{
		$data = array('status'  =>  '0');
		
		$edit_status=Update('tbl_jobtips', $data, "WHERE id = '".$_GET['status_deactive_id']."'");
		
		 $_SESSION['msg']="14";
		 header( "Location:manage_jobtips.php");
		 exit;
	}
	if(isset($_GET['status_active_id']))
	{
		$data = array('status'  =>  '1');
		
		$edit_status=Update('tbl_jobtips', $data, "WHERE id = '".$_GET['status_active_id']."'");
		
		$_SESSION['msg']="13";
		 header( "Location:manage_jobtips.php");
		 exit;
	}
	
	
?>


 <div class="row">
      <div class="col-xs-12">
        <div class="card mrg_bottom">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Manage Job Tips</div>
            </div>
            <div class="col-md-7 col-xs-12">              
                  <div class="search_list">
                    <div class="search_block">
                      <form  method="post" action="">
                        <input class="form-control input-sm" placeholder="Search..." aria-controls="DataTables_Table_0" type="search" name="search_value" required>
                        <button type="submit" name="jobtip_search" class="btn-search"><i class="fa fa-search"></i></button>
                      </form>  
                    </div>
                    <div class="add_btn_primary"> <a href="add_jobtips.php">Add Job Tips</a> </div>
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
				  <th>Tip Title</th>
				  
				  <th>Status</th>	 
                  <th class="cat_action_list">Action</th>
                </tr>
              </thead>
              <tbody>
              	<?php
						$i=0;
						while($job_row=mysqli_fetch_array($job_result))
						{
						 
				?>
                <tr>
                   <td><?php echo stripslashes($job_row['jobtip_name']);?></td>   
 		           <td>
		          		<?php if($job_row['status']!="0"){?>
		              <a href="manage_jobtips.php?status_deactive_id=<?php echo $job_row['id'];?>" title="Change Status"><span class="badge badge-success badge-icon"><i class="fa fa-check" aria-hidden="true"></i><span>Enable</span></span></a>

		              <?php }else{?>
		              <a href="manage_jobtips.php?status_active_id=<?php echo $job_row['id'];?>" title="Change Status"><span class="badge badge-danger badge-icon"><i class="fa fa-check" aria-hidden="true"></i><span>Disable </span></span></a>
		              <?php }?>
              		</td>
                   <td><a href="edit_jobtips.php?jobtip_id=<?php echo $job_row['id'];?>" class="btn btn-primary">Edit</a>
                    <a href="manage_jobtips.php?jobtip_id=<?php echo $job_row['id'];?>" onclick="return confirm('Are you sure you want to delete this jobs?');" class="btn btn-default">Delete</a></td>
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

              	<?php if(!isset($_POST["news_search"])){ include("pagination.php");}?>                 
              </nav>
            </div>
          </div>
          <div class="clearfix"></div>
        </div>
      </div>
    </div>     



<?php include('includes/footer.php');?>                  