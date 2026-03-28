<?php include("includes/header.php");

	require("includes/function.php");
	require("language/language.php");

	require_once("thumbnail_images.class.php");

  //All Category
	$cat_qry="SELECT * FROM tbl_category ORDER BY category_name";
  $cat_result=mysqli_query($mysqli,$cat_qry);  


  if(isset($_GET['job_id']))
  {
       
      $qry="SELECT * FROM tbl_jobs where id='".$_GET['job_id']."'";
      $result=mysqli_query($mysqli,$qry);
      $row=mysqli_fetch_assoc($result);
 
  }
	
	if(isset($_POST['submit']))
	{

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
 	    
		$_SESSION['msg']="11";
 
		header( "Location:edit_job.php?job_id=".$_POST['job_id']);
		exit;	

		
	}
	 

?>
 
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Edit Job</div>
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
            <form action="" name="addeditcategory" method="post" class="form form-horizontal" enctype="multipart/form-data">
              <input  type="hidden" name="job_id" value="<?php echo $_GET['job_id'];?>" />
              <div class="section">
                <div class="section-body">
                 
                  <div class="form-group">
                    <label class="col-md-3 control-label">Category :-</label>
                    <div class="col-md-6">
                      <select name="cat_id" id="cat_id" class="select2" required>
                        <option value="">--Select Category--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_result))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['cid'];?>" <?php if($cat_row['cid']==$row['cat_id']){?>selected<?php }?>><?php echo $cat_row['category_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Job Title :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_name" id="job_name" value="<?php echo stripslashes($row['job_name']);?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Designation :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_designation" id="job_designation" value="<?php echo stripslashes($row['job_designation']);?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Description :-</label>
                    <div class="col-md-6">
                 
                      <textarea name="job_desc" id="job_desc" class="form-control"><?php echo $row['job_desc'];?></textarea>

                      <script>CKEDITOR.replace( 'job_desc' );</script>
                    </div>
                  </div>
                  <div class="form-group">&nbsp;</div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Salary :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_salary" id="job_salary" value="<?php echo $row['job_salary'];?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Company Name :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_company_name" id="job_company_name" value="<?php echo $row['job_company_name'];?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Website :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_company_website" id="job_company_website" value="<?php echo $row['job_company_website'];?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Phone :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_phone_number" id="job_phone_number" value="<?php echo $row['job_phone_number'];?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Email :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_mail" id="job_mail" value="<?php echo $row['job_mail'];?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Vacancy :-</label>
                    <div class="col-md-6">                 
                      <textarea name="job_vacancy" id="job_vacancy" class="form-control"><?php echo $row['job_vacancy'];?></textarea> 
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Address :-</label>
                    <div class="col-md-6">                 
                      <textarea name="job_address" id="job_address" class="form-control"><?php echo $row['job_address'];?></textarea> 
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Qualification :-</label>
                    <div class="col-md-6">                 
                      <textarea name="job_qualification" id="job_qualification" class="form-control"><?php echo $row['job_qualification'];?></textarea> 
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Skill :-</label>
                    <div class="col-md-6">                 
                      <textarea name="job_skill" id="job_skill" class="form-control"><?php echo $row['job_skill'];?></textarea> 
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Featured Image :-</label>
                    <div class="col-md-6">
                      <div class="fileupload_block">
                        <input type="file" name="job_image" value="" id="fileupload">
                             
                             
                            <div class="fileupload_img"><img type="image" src="assets/images/add-image.png" alt="Featured image" /></div>
                           
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">&nbsp; </label>
                    <div class="col-md-6">
                      <?php if($row['job_image']!="") {?>
                            <div class="block_wallpaper"><img src="images/<?php echo $row['job_image'];?>" alt="category image" /></div>
                          <?php } ?>
                    </div>
                  </div><br> 
                   
                  <div class="form-group">
                    <label class="col-md-3 control-label">Date :-</label>
                    <div class="col-md-6">
                      <input type="text" name="job_date" id="job_date" value="<?php echo date('m/d/Y',$row['job_date']);?>" class="form-control datepicker" required>
                    </div>
                  </div>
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
        
<?php include("includes/footer.php");?>       
