<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row mb-3">
                <div class="col-sm-10">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url("master/orders"); ?>">Orders</a></li>
                        <li class="breadcrumb-item">Order Products</li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="responsive-sp-table">
                                <table class="datatable table table-bordered">
                                    <thead>
                                        <tr>
                                            <th width="50" class="tabletitle">Sr</th>
                                            <th class="tabletitle" width="100">Product ID</th>
                                            <th class="tabletitle" width="100">Ring Type</th>
                                            <th class="tabletitle" width="100">Diamond Shape</th>
                                            <th class="tabletitle" width="100">Diamond Spread</th>
                                            <th class="tabletitle" width="100">Diamond type</th>
                                            <th class="tabletitle" width="100">Diamond quality</th>
                                            <th class="tabletitle" width="100">Style Number</th>
                                            <th class="tabletitle" width="150">Per Stone Weight in Fraction</th>
                                            <th class="tabletitle" width="100">Size</th>
                                            <th class="tabletitle" width="100">Metal</th>
                                            <th class="tabletitle" width="100">Metal Color</th>
                                            <th class="tabletitle" width="100">Unit Cost</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($productsArr)) { 
                                            $currentOffset = trim($this->uri->segment(5));
                                            $i = empty($currentOffset) ? 0 : $currentOffset;
                                            foreach($productsArr as $product) { 
                                                $i++;                                            
                                            ?>
                                            <tr>
                                                <td><?= $i; ?></td>
                                                <td><?= $product->id; ?></td>
                                                <td><?= $product->ringtype; ?></td>
                                                <td><?= $product->diamondshape; ?></td>
                                                <td><?= $product->diamondspread; ?></td>
                                                <td><?= $product->diamondtype; ?></td>
                                                <td><?= $product->diamondquality; ?></td>
                                                <td><?= $product->stylenumber; ?></td>
                                                <td><?= $product->Perstonewtinfraction; ?></td>
                                                <td><?= $product->size; ?></td>
                                                <td><?= $product->metal; ?></td>
                                                <td><?= $product->metalcolor; ?></td>
                                                <td><?= $product->price; ?></td>
                                            </tr>
                                        <?php }} ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!empty($productsArr)) { ?>
                <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 10px;">
                    <?php echo $this->pagination->create_links(); ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php
$this->load->view('master/common/footer');
?>
<script>
    const baseUrl = '<?= base_url(); ?>';
</script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script>
    $("#orders-tab").addClass('active');

    $("#main-searching-form").on('submit', function(e) {
        handleMainSearch(e, $(this), "orderproducts/<?= $this->uri->segment(3); ?>/<?= $this->uri->segment(4); ?>");
    });
</script>