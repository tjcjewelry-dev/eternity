<div class="app-header header-shadow">
                    <a href="<?=base_url();?>dashboard"> <div class="app-header__logo">
                      <div class="logo-src"></div>
                     <div class="header__pane ml-auto">
                      <!--   <div>
                           <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                           <span class="hamburger-box">
                           <span class="hamburger-inner"></span>
                           </span>
                           </button>
                        </div> -->
                     </div> 
                  </div></a>
                  <div class="app-header__mobile-menu">
                     <div>
                        <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                        <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                        </span>
                        </button>
                     </div>
                  </div>
                  <div class="app-header__menu">
                     <span>
                     <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                     <span class="btn-icon-wrapper">
                     <i class="fa fa-ellipsis-v fa-w-6"></i>
                     </span>
                     </button>
                     </span>
                  </div>
                  <div class="app-header__content">
                     <div class="app-header-left">
                        <div class="search-wrapper">
							<p id="time" style="font-weight:bold;"></p>
</body>

<script type="text/javascript">
var timestamp = '<?=time();?>';
function updateTime(){
  $('#time').html(Date(timestamp));
  timestamp++;
}
$(function(){
  setInterval(updateTime, 1000);
});
</script> 
                           <button class="close"></button>
                        </div>
                     </div>
                     <div class="app-header-right">
                      
                        <div class="header-btn-lg pr-0">
                           <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                 <div class="widget-content-left">
                                    <div class="btn-group">
                                       <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">

  <?php 

if($this->session->userdata("image")==''){
$image='admin.png';	
}
else{
$image=$this->session->userdata("image");		
}

?>
                                       <img class="rounded-circle" src="<?=base_url();?>assets/images/user/<?=$image;?>" alt="" width="42">
									   
                                       <i class="fa fa-angle-down ml-2 opacity-8"></i>
									   <?php 
									 echo "<b>Welcome: ". $this->session->userdata("name")."</b>";
									   ?>
									   </a>
									   
                                       <div tabindex="-1" role="menu" aria-hidden="true" class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right padding-00">
                                          <div class="dropdown-menu-header">

                                             <div class="dropdown-menu-header-inner bg-info">
                                                <div class="menu-header-image opacity-2" style="background-image: url('<?=base_url();?>assets/images/dropdown-header/city3.jpg');"></div>
                                                <div class="menu-header-content text-left">
                                                   <div class="widget-content p-0">
                                                      <div class="widget-content-wrapper">
                                                        
                                                         <div class="widget-content-left">
                                                            <div class="widget-heading" id="user_email">                                                            </div>
                                                            <div class="widget-subheading opacity-8"><?=$this->session->userdata("name");?>
                                                            </div>
                                                                                                                                                        
                                                         </div>
                                                       

                                                      </div>

                                                   </div>

                                                </div>
                                             </div>
                                               <div class="row">
                                                <div class="col-md-12">
                                                  <ul class="admin-drop">

                                                     
    
 <?php
$userid=$this->session->userdata("id")
 ?>                                                                                                        <li> <a href="<?=base_url();?>add/editprofile/<?=$userid;?>" ><i class="fa fa-caret-right"></i> Edit Profile </a></li> 
 <li><a href="<?= base_url('docs');?> " ><i class="fa fa-external-link" aria-hidden="true"></i> API Docs</a></li>
                                                    <li><a href="<?=base_url();?>add/logout"><i class="fa fa-caret-right"></i> Logout</a></li>
                                                  </ul>
                                                </div>
                                               </div>
                                              </div>                                                                                                                  
                                       </div>
                                    </div>
                                 </div>
                                 <div class="widget-content-left  ml-3 header-user-info">
                                    <div class="widget-heading">
                                                                           </div>
                                  <!--   <div class="widget-subheading">
                                       VP People Manager
                                    </div> -->
                                 </div>
                                
                              </div>
                           </div>
                        </div>
                       
                     </div>
                  </div>
               </div>