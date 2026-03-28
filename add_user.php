<?php include('includes/header.php');

    include('includes/function.php');
	include('language/language.php'); 

 	require_once("thumbnail_images.class.php");
	 
	 
	if(isset($_POST['submit']) and isset($_GET['add']))
	{		
			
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
      $user_resume='';
     }

    if($_FILES['user_image']['name']!="")
    {
       $user_image=rand(0,99999)."_".$_FILES['user_image']['name'];
         
         //Main Image
       $tpath1='images/'.$user_image;        
       $pic1=compress_image($_FILES["user_image"]["tmp_name"], $tpath1, 80);

       $data = array(
        'user_type'=>$_POST['user_type'],
        'name'  =>  $_POST['name'],
        'email'  =>  $_POST['email'],
        'password'  =>  $_POST['password'],
        'phone'  =>  $_POST['phone'],
        'city'  =>  $_GET['city'],
        'address'  =>  $_GET['address'],
        'user_image' => $user_image,
        'user_resume' => $user_resume
        );
       
    }
    else
    {
        $data = array(
        'user_type'=>$_POST['user_type'],
        'name'  =>  $_POST['name'],
        'email'  =>  $_POST['email'],
        'password'  =>  $_POST['password'],
        'phone'  =>  $_POST['phone'],
        'city'  =>  $_GET['city'],
        'address'  =>  $_GET['address'],
        'user_resume' => $user_resume
        );
    } 
 

			$qry = Insert('tbl_users',$data);

		
			$_SESSION['msg']="10";
			header("location:manage_users.php");	 
			exit;
		
	}
	
	if(isset($_GET['user_id']))
	{
			 
			$user_qry="SELECT * FROM tbl_users where id='".$_GET['user_id']."'";
			$user_result=mysqli_query($mysqli,$user_qry);
			$user_row=mysqli_fetch_assoc($user_result);
		
	}
	
	if(isset($_POST['submit']) and isset($_POST['user_id']))
	{
		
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
      $user_resume=$_POST['old_user_resume'];
     }


    if($_FILES['user_image']['name']!="")
    {
       $user_image=rand(0,99999)."_".$_FILES['user_image']['name'];
         
         //Main Image
       $tpath1='images/'.$user_image;        
       $pic1=compress_image($_FILES["user_image"]["tmp_name"], $tpath1, 80);

    }
    else
    {
      $user_image=$_POST['old_user_image'];
    }  


		if($_POST['password']!="")
		{
			$data = array(
      'user_type'=>$_POST['user_type'],  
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
      'user_type'=>$_POST['user_type'],  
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
		 
			if ($user_edit > 0){
				
				$_SESSION['msg']="11";
				header("Location:add_user.php?user_id=".$_POST['user_id']);
				exit;
			} 	
		
	 
	}
	
	
?>
 	

 <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title"><?php if(isset($_GET['cat_id'])){?>Edit<?php }else{?>Add<?php }?> User</div>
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
          <div class="card-body mrg_bottom"> 
            <form action="" name="addedituser" method="post" class="form form-horizontal" enctype="multipart/form-data" >
            	<input  type="hidden" name="user_id" value="<?php echo $_GET['user_id'];?>" />

              <div class="section">
                <div class="section-body">
                  
                  <div class="form-group">
                    <label class="col-md-3 control-label">User Type :-</label>
                    <div class="col-md-6">
                      <select name="user_type" id="user_type" class="select2" required>
                        <option value="1" <?php if(isset($_GET['user_id']) && $user_row['user_type']=="1"){?>selected<?php }?>>Job Seeker</option>
                        <option value="2" <?php if(isset($_GET['user_id']) && $user_row['user_type']=="2"){?>selected<?php }?>>Job Provider</option>                        
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Name :-</label>
                    <div class="col-md-6">
                      <input type="text" name="name" id="name" value="<?php if(isset($_GET['user_id'])){echo $user_row['name'];}?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Email :-</label>
                    <div class="col-md-6">
                      <input type="email" name="email" id="email" value="<?php if(isset($_GET['user_id'])){echo $user_row['email'];}?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Password :-</label>
                    <div class="col-md-6">
                      <input type="password" name="password" id="password" value="" class="form-control" <?php if(!isset($_GET['user_id'])){?>required<?php }?>>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Phone :-</label>
                    <div class="col-md-6">
                      <input type="text" name="phone" id="phone" value="<?php if(isset($_GET['user_id'])){echo $user_row['phone'];}?>" class="form-control">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">City :-</label>
                    <div class="col-md-6">
                      <input type="text" name="city" id="city" value="<?php if(isset($_GET['user_id'])){echo $user_row['city'];}?>" class="form-control">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Address :-</label>
                    <div class="col-md-6">
                      <input type="text" name="address" id="address" value="<?php if(isset($_GET['user_id'])){echo $user_row['address'];}?>" class="form-control">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">User Image :-</label>
                    <div class="col-md-6">
                      <div class="fileupload_block">
                        <input type="file" name="user_image" value="" id="fileupload">
                            <?php if(isset($_GET['user_id']) and $user_row['user_image']!="") {?>
                            <input type="hidden" name="old_user_image" value="<?php echo $user_row['user_image'];?>" id="fileupload">
                            <div class="fileupload_img"><img type="image" src="images/<?php echo $user_row['user_image'];?>" alt=" image" /></div>
                          <?php } else {?>
                            <div class="fileupload_img"><img type="image" src="assets/images/add-image.png" alt="category image" /></div>
                          <?php }?>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">User Resume :-</label>
                    <div class="col-md-6">
                      <div class="fileupload_block">
                        <input type="file" name="user_resume" value="" id="fileupload">
                            <?php if(isset($_GET['user_id']) and $user_row['user_resume']!="") {?>
                            <input type="hidden" name="old_user_resume" value="<?php echo $user_row['user_resume'];?>" id="fileupload">
                             <div class="fileupload_img"><img type="image" src="assets/images/add-image.png" alt="category image" /></div>
                          <?php } else {?>
                            <div class="fileupload_img"><img type="image" src="assets/images/add-image.png" alt="category image" /></div>
                          <?php }?>
                      </div>
                    </div>
                  </div>
                  <?php if(isset($_GET['user_id']) and $user_row['user_resume']!="") {?>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Resume :-</label>
                    <div class="col-md-6">
 
                      <a href="uploads/<?php echo $user_row['user_resume'];?>" class="btn btn-success btn-sm" target="_blank"><i class="icon fa fa-cloud-download" aria-hidden="true"></i></a>
                    </div>
                  </div> <br>
                  <?php }?> 
                  <div class="form-group">
                    <div class="col-md-9 col-md-offset-3">
                      <button type="submit" name="submit" class="btn btn-primary">Save</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
   

<?php include('includes/footer.php');?>                  