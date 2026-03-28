<?php include("includes/header.php");

	require("includes/function.php");
	require("language/language.php");

	require_once("thumbnail_images.class.php");

  	
	if(isset($_POST['submit']))
	{
	   
 
          
       $data = array( 
         'jobtip_name'  =>  addslashes($_POST['jobtip_name']),
         'jobtip_desc'  =>  addslashes($_POST['jobtip_desc']),
         'jobtip_date'  =>  strtotime($_POST['jobtip_date'])
			    );		

 		$qry = Insert('tbl_jobtips',$data);	

     
 	    
		$_SESSION['msg']="10";
 
		header( "Location:manage_jobtips.php");
		exit;	

		
	}
	 

?>
 
 
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Add Job Tip</div>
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
 
              <div class="section">
                <div class="section-body">
                 
                  <div class="form-group">
                    <label class="col-md-3 control-label">Tip Title :-</label>
                    <div class="col-md-6">
                      <input type="text" name="jobtip_name" id="jobtip_name" value="" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Description :-</label>
                    <div class="col-md-6">
                 
                      <textarea name="jobtip_desc" id="jobtip_desc" class="form-control"></textarea>

                      <script>CKEDITOR.replace( 'jobtip_desc' );</script>
                    </div>
                  </div>
                  <div class="form-group">&nbsp;</div>

                  <div class="form-group">
                    <label class="col-md-3 control-label">Date :-</label>
                    <div class="col-md-6">
                      <input type="text" name="jobtip_date" id="jobtip_date" value="" class="form-control datepicker" required>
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
