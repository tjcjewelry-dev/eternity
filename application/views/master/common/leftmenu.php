<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Main</span>
                </li>
                <li id="dashboard">
                    <a href="<?= base_url('master/dashboard'); ?>"><i class="fa fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li id="domainmaster-tab">
                    <a href="<?= base_url('master/domainmaster'); ?>"><i class="fa fa-cog"></i> <span>Domain Master</span></a>
                </li>
                <li id="products-tab">
                    <a href="<?= base_url('master/products'); ?>">
                        <i class="fa fa-product-hunt fa-brands fa-product-hunt" aria-hidden="true"></i>
                        <span>Products</span>
                    </a>
                </li>
                <?php if($_SESSION['log_role'] == '1') { ?>
                <li id="media-tab">
                    <a href="<?= base_url('master/media'); ?>">
                        <i class="fa fa-film" aria-hidden="true"></i>
                        <span>Media</span>
                    </a>
                </li>
                <li id="diamond-shapes-tab">
                    <a href="<?= base_url('master/diamondshapes'); ?>">
                        <i class="fa fa-diamond" aria-hidden="true"></i>
                        <span>Diamond Shapes</span>
                    </a>
                </li>
                <li id="diamond-spreads-tab">
                    <a href="<?= base_url('master/diamondspreads'); ?>">
                        <i class="fa fa-diamond" aria-hidden="true"></i>
                        <span>Diamond Spreads</span>
                    </a>
                </li>
                <li id="diamond-quality-tab">
                    <a href="<?= base_url('master/diamondqualities'); ?>">
                        <i class="fa fa-diamond" aria-hidden="true"></i>
                        <span>Diamond Qualities</span>
                    </a>
                </li>
                <li id="metal-tab">
                    <a href="<?= base_url('master/metals'); ?>">
                        <i class="fa fa-map-signs" aria-hidden="true"></i>
                        <span>Metals</span>
                    </a>
                </li>
                <!--
                <li id="metal-colors-tab">
                    <a href="<?= base_url(); ?>master/metalcolors">
                        <i class="fa fa-shopping-basket" aria-hidden="true"></i>
                        <span>Metal Colors</span>
                    </a>
                </li>
                -->
                <?php } ?>
                <li id="orders-tab">
                    <a href="<?= base_url('master/orders'); ?>">
                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                        <span>Orders</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>