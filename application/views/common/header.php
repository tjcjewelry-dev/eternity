<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
	<?php 
	
	if ($this->uri->segment(1)=='')
{
	$query = $this->db->query("SELECT * FROM seomaster where pagename='home' limit 1");
	foreach ($query->result() as $rowac)
	{
?>
	<title><?=$rowac->title;?></title>
	<meta name="keywords" content="<?=$rowac->keywords;?>">
	<meta name="description" content="<?=$rowac->metadescription;?>" />
<meta property="og:title" content="<?=$rowac->title;?>"/>
<meta property="og:description" content="<?=$rowac->metadescription;?>" />
<meta property="og:type"               content="article" />
<meta property="og:url" content="https://propertycloud.in"/>
<meta property="og:type"               content="article" />
<meta property="og:image" content="https://propertycloud.in/assets/images/logo.png" />
<?php 
}
}

	else if ($this->uri->segment(1)=='blogs' && $this->uri->segment(2)!='')
{
	$pagename=$this->uri->segment(3);
	$query = $this->db->query("SELECT * FROM seomaster where pagename='$pagename' limit 1");
	foreach ($query->result() as $rowac)
	{
?>
	<title><?=$rowac->title;?></title>
	<meta name="keywords" content="<?=$rowac->keywords;?>">
	<meta name="description" content="<?=$rowac->metadescription;?>" />
<meta property="og:title" content="<?=$rowac->title;?>"/>
<meta property="og:description" content="<?=$rowac->metadescription;?>" />
<meta property="og:type"               content="article" />
<meta property="og:url" content="https://propertycloud.in"/>
<meta property="og:image" content="https://propertycloud.in/assets/images/logo.png" />
<?php 
}
}

else{
	$page=$this->uri->segment(1);
$query = $this->db->query("SELECT * FROM seomaster where pagename='$page' limit 1");
	foreach ($query->result() as $rowac)
	{
?>
	<title><?=$rowac->title;?></title>
	<meta name="keywords" content="<?=$rowac->keywords;?>">
	<meta name="description" content="<?=$rowac->metadescription;?>" />
	<meta property="og:title" content="<?=$rowac->title;?>"/>
<meta property="og:description" content="<?=$rowac->metadescription;?>" />
<meta property="og:type"               content="article" />
<meta property="og:url" content="https://propertycloud.in"/>
<meta property="og:image" content="https://propertycloud.in/assets/images/logo.png" />
	
<?php 	
}	
}
?>
	
	<meta name="google-site-verification" content="S5WGLI6fF7vFc7RdRlttrNHR0hJCqY6goptcV8rcQ7M" />
  
    <meta name="viewport" content="width=device-width, initial-scale=1" />
	
	
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-HERGZ34MLY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-HERGZ34MLY');
</script>
	
	
<link rel="canonical" href="https://propertycloud.in/">	
	
    <!-- Favicon Start Here -->
<link rel="shortcut icon" href="<?=base_url();?>assets/images/favicon.png" type="image/x-icon"/>
<link rel="icon" href="<?=base_url();?>assets/images/favicon.png" type="image/x-icon"/>
    
    <!-- Swiper Css Start Here -->

    
    <link rel="stylesheet" href="<?=base_url();?>assets/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?=base_url();?>assets/css/jquery-ui.css"/>
    <link rel="stylesheet" href="<?=base_url();?>assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="<?=base_url();?>assets/css/animate.min.css"/>
    <link rel="stylesheet" href="<?=base_url();?>assets/css/owl.carousel.min.css"/>
    <link rel="stylesheet" href="<?=base_url();?>assets/css/owl.theme.default.min.css"/>
    <!-- Flaticon Css Start Here -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/flaticon.css" />
    <!-- Select Css Start Here -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/nice-select.css" />
    <!-- Animate Css Start Here -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/animates.min.css" />
    <!-- Pop Up Css Start Here -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/magnific-popup.css" />
    <!-- All min Css Start Here -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/all.min.css" />
    <!-- Pannellum -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/pannellum.css" />
    <!-- noUIrangle slider -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/nouislider.min.css" />
    <!-- Style Css Start Here -->
    <link rel="stylesheet" href="<?=base_url();?>assets/css/style.css" />
    
     
    
    <!-- Google Font Start Here -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@600&display=swap" rel="stylesheet"> 
	
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />

 <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />
  
 <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MQDXWMC');</script>
<!-- End Google Tag Manager -->
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQDXWMC"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
  
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
$(document).ready(function(){
  $("#close").click(function(){
    $(".modal-backdrop").hide();
	$("body").addClass("removeblock");
  });
 
});
</script>	
<?php 
//echo $actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>
    
  </head>




