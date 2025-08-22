<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
?>

<script>
    $("#dashboard").addClass('active');
</script>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title" style="text-transform: capitalize;">Welcome <?= ($_SESSION['log_role'] == '1') ? 'Admin' : $_SESSION['log_username']; ?>!</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
            <?php 
                $productsCount = ($_SESSION['log_userid'] == 1) ? $this->db->get('productmaster')->num_rows() : $this->db->WHERE('status', 1)->WHERE('domainid', $_SESSION['log_userid'])->get('domaindata')->num_rows();

                $leadsCount = ($_SESSION['log_userid'] == 1) ? $this->db->WHERE('isplaced', 1)->get('token_order_master')->num_rows() : $this->db->WHERE(['domainid' => $_SESSION['log_userid'], 'isplaced' => 1])->get('token_order_master')->num_rows();

                $productsWidth = ($productsCount > 100) ? 100: $productsCount;
                $leadsWidth = ($leadsCount > 100) ? 100: $leadsCount;
            ?>
            <div class="col-xl-3 col-sm-6 col-12" style="cursor: pointer" onclick="location.href = '<?= base_url() ?>master/products';">
                <div class="card">
                    <div class="card-body">
                        <div class="dash-widget-header">
                            <span class="dash-widget-icon text-danger border-danger">
                                <i class="fa fa-folder"></i>
                            </span>
                            <div class="dash-count">
                                <h3><?= $productsCount; ?></h3>
                            </div>
                        </div>
                        <div class="dash-widget-info">
                            <h6 class="text-muted">Products</h6>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-danger" style="width: <?= $productsWidth; ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12" style="cursor: pointer" onclick="location.href = '<?= base_url() ?>master/orders';">
                <div class="card">
                    <div class="card-body">
                        <div class="dash-widget-header">
                            <span class="dash-widget-icon text-warning border-warning">
                                <i class="fa fa-money"></i>
                            </span>
                            <div class="dash-count">
                                <h3><?= $leadsCount; ?></h3>
                            </div>
                        </div>
                        <div class="dash-widget-info">
                            <h6 class="text-muted">Orders</h6>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-warning" style="width: <?= $leadsWidth; ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card card-table">
                    <div class="card-header">
                        <h4 class="card-title">New Enquiry List</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="overflow-x: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <td>Order Id</td>
                                        <td>First Name</td>
                                        <td>Last Name</td>
                                        <td>Email</td>
                                        <td>Contact No.</td>
                                        <td>Products</td>
                                        <td>Comment</td>
                                        <?php if($_SESSION['log_role'] == '1') { ?>
                                        <td>Domain</td>
                                        <?php } ?>
                                        <td>Total Price</td>
                                        <td>Date</td>
                                        <td>Completion Status</td>
                                        <td>Action</td>
                                    </tr>
                                </thead>
                                <?php if(!empty($enquiryList)) { ?>
                                <tbody>
                                    <?php 
                                        foreach($enquiryList as $enquiry) { 
                                            $domainName = strtolower(trim($enquiry->domainname));
                                            $domainName = ($domainName == strtolower(trim($_SESSION['log_domainname']))) ? 'you' : $domainName;
                                    ?>  
                                    <tr>
                                        <td><?= $enquiry->id; ?></td>
                                        <td><?= $enquiry->fname; ?></td>
                                        <td><?= $enquiry->lname; ?></td>
                                        <td><?= openssl_decrypt($enquiry->email, CIPHER_ALGORITHM, ALGORITHM_KEY); ?></td>
                                        <td><?= openssl_decrypt($enquiry->contactno, CIPHER_ALGORITHM, ALGORITHM_KEY); ?></td>
                                        <td>
                                            <?php
                                                echo $this->db->WHERE('orderid', $enquiry->id)->WHERE('status', 1)->get('cartmaster')->num_rows();
                                            ?>
                                        </td>
                                        <td><?= $enquiry->comment; ?></td>
                                        <?php if($_SESSION['log_role'] == '1') { ?>
                                        <td><?= $domainName; ?></td>
                                        <?php } ?>
                                        <td><?= $enquiry->totalprice; ?></td>
                                        <td><?= $enquiry->placed_at; ?></td>
                                        <td><i class="fa fa-circle <?= $enquiry->iscompleted == '0' ? 'danger' : 'success'; ?>"></i></td>
                                        <td><a href="<?= base_url('master/orderproducts/' . $enquiry->id . '/' . $enquiry->domainid); ?>"><i class="fa fa-eye"></i></a></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

</div>

<script>
    $("#main-searching-form").remove();
</script>
<?php
$this->load->view('master/common/footer');
?>