<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Hamara Digital Card</title>

    <meta name="keywords" content="hamaradigitalcard.com/" />
    <meta name="description" content="hamaradigitalcard.com/">
    <meta name="author" content="hamaradigitalcard.com/">
        
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?=base_url();?>assets/images/icons/favicon.ico">
    
 
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/bootstrap.min.css">

    <!-- Main CSS File -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/style.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url();?>assets/css/all.min.css"> 
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div class="page-wrapper">
        <header class="header">
            <div class="header-top">
                <div class="container">
                    <div class="header-left header-dropdowns">
                     
                     
                       
                    </div><!-- End .header-left -->

                    <div class="header-center">
					 <div class="row">
				    <div class="col-sm-12 col-md-12">
					<center><img src="<?=base_url();?>assets/images/collection/<?=$editcollectionarr_arr->logo;?>"/>
                        <p style="font-size: 34px; font-weight: bold; text-transform: uppercase"><?=$editcollectionarr_arr->shopname;?></p></center>
							</div>
				   
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-top -->

           

         
        </header><!-- End .header -->
		
		
		<?php 
$userid=$this->uri->segment(2);
$shopname=$this->uri->segment(3);
			if (isset($_POST['submit']))
			{
				$sharemobile=$_POST['sharemobile'];
				
				echo"<script>window.location.href='https://api.whatsapp.com/send?phone=+91$sharemobile&text=http://hamaradigitalcard.com/ecolink/$userid/$shopname'</script>";
			}	
			
			?>
		<div class="info-boxes-container">
                <div class="container">
                    <div class="info-box">
                       <i class="fa fa-phone"></i>
                        <div class="info-box-content">
                            <h4> <?=$editcollectionarr_arr->mobile;?></h4>
                           <!-- <p>Free shipping on all orders over $99.</p>-->
                        </div><!-- End .info-box-content -->
						
						  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;<i class="fa fa-whatsapp" style="color:green;"></i>
						  
						    <div class="info-box-content">
                            <h4> <?=$editcollectionarr_arr->whatsapp;?></h4>
                           <!-- <p>Free shipping on all orders over $99.</p>-->
                        </div>
                    </div><!-- End .info-box -->

                    <div class="info-box">
                      <i class="fa fa-envelope"></i>
                        <div class="info-box-content">
                            <h4><?=$editcollectionarr_arr->email;?></h4>
                           <!-- <p>100% money back guarantee</p>-->
                        </div><!-- End .info-box-content -->
                    </div><!-- End .info-box -->

                    <div class="info-box">
                        <i class="fa fa-share"></i>

                        <div class="info-box-content">
                          <form action="" method="POST" style="margin-bottom:0px;">
			<div class="row">
			<div class="col-sm-12 col-md-8">	
				<input type="text" class="form-control" placeholder="Enter Mobile to Share" name="sharemobile" required/> 
			</div>
<div class="col-sm-12 col-md-4">				
				<center><button type="submit" id="add" name="submit" style="padding:7px; color:white; background-color:green; border:0px;">Share</button></center>
				</div>
				</div>
			 </form>
                        </div><!-- End .info-box-content -->
                    </div><!-- End .info-box -->
                </div><!-- End .container -->
            </div><!-- End .info-boxes-container -->
			