<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
$this->load->view('master/common/loader');

$is_logged_user_currency_usd = strtolower(trim($_SESSION['log_currency'])) == 'usd';
?>

<script>
    $("#products-tab").addClass('active');
</script>

<div class="page-wrapper">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row">
                <div class="col-sm-6" style="display: flex; align-items: center; gap: 15px;">
                    <ul class="breadcrumb" style="margin: 0;">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>master/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item">Products</li>
                    </ul>
                    <div>
                        <label for="selection">Select All (This page): </label>
                        <input type="checkbox" id="selection" name="selection" value="1" />
                    </div>
                    <?php if (!empty($total_products_count)) { ?>
                        <div>
                            <label for="selection-ev">Select All (Total Products - <b><?= $total_products_count; ?></b>): </label>
                            <input type="checkbox" id="selection-ev" name="selection-ev" value="1" />
                        </div>
                    <?php } ?>
                </div>

                <div class="col-sm-6" style="display: flex; align-items: center; justify-content: flex-end; ;gap: 15px;">
                    <?php
                    if ($_SESSION['log_role'] == '1') {
                    ?>
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="btn btn-sm bg-success-light" href="<?= base_url('master/productmanager'); ?>">
                                        <i class="fa fa-pencil"></i>New
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <button class="btn btn-sm bg-success-light extract-prod-data-btn">
                                        <i class="fa fa-download"></i> Extract
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <button class="btn btn-sm bg-success-light bulk-prod-data-opr-btn" data-bs-toggle="modal" data-bs-target="#bulk-data-operations-modal">
                                        <i class="fa fa-add"></i> Bulk Upload/Update
                                    </button>
                                </li>
                            </ul>
                        </div>
                    <?php } else { ?>
                        <?php if($vendor_details->is_base_activation_permitted == 1) { ?>
                            <div>
                                <ul class="breadcrumb">
                                    <li>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm bg-success-light prd-base-prices-upd" data-opr="gold">Update Prices(Gold)</button>
                                            <button type="button" class="btn btn-sm bg-success-light prd-base-prices-upd" data-opr="platinum">Update Prices(Platinum)</button>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                    <?php }} ?>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a id="give-products" class="btn btn-sm bg-success-light">
                                    <i class="fa fa-pencil"></i> Send
                                </a>
                            </li>
                        </ul>
                    </div>

                    <?php
                    if ($_SESSION['log_role'] == '1') {
                    ?>
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a id="delete-media-btn" class="btn btn-sm bg-success-light">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php } else { ?>
                        <div>
                            <ul class="breadcrumb" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                                <li>
                                    <a id="update-price" class="btn btn-sm bg-success-light">
                                        <i class="fa fa-pencil"></i> Price
                                    </a>
                                </li>
                                <li>
                                    <a id="round-off-price" class="btn btn-sm bg-success-light">
                                        <i class="fa fa-money"></i> Round Off
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="row my-4 filters-wrapper">
                <form id="filters-form" action="#">
                    <!--
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="ringtype">
                            <option value="0">All Ring Types</option>
                            <?php if (!empty($ringTypes)) {
                                foreach ($ringTypes as $ring) {
                            ?>
                                    <option value="<?= $ring->ringtype; ?>" <?= strtolower(trim($_GET['ringtype'])) == strtolower(trim($ring->ringtype)) ? 'selected' : ''; ?>><?= $ring->ringtype; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                        -->
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="shape">
                            <option value="0">All Diamond Shapes</option>
                            <?php if (!empty($diamondShapes)) {
                                foreach ($diamondShapes as $shape) {
                            ?>
                                    <option value="<?= $shape->shapetype; ?>" <?= strtolower(trim($_GET['shape'])) == strtolower($shape->shapetype) ? 'selected' : ''; ?>><?= $shape->shapetype; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="spread">
                            <option value="0">All Diamond Spreads</option>
                            <?php if (!empty($diamondSpreads)) {
                                foreach ($diamondSpreads as $spread) {
                            ?>
                                    <option value="<?= $spread->diamondspreadname; ?>" <?= strtolower(trim($_GET['spread'])) == strtolower($spread->diamondspreadname) ? 'selected' : ''; ?>><?= $spread->diamondspreadname; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="type">
                            <option value="0">All Diamond Types</option>
                            <option value="Mined" <?php if (strtolower(trim($_GET['type'])) == 'mined') echo 'selected'; ?>>Mined</option>
                            <option value="Lab Created" <?php if (strtolower(trim($_GET['type'])) == 'lab created') echo 'selected'; ?>>Lab Created</option>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="quality">
                            <option value="0">All Diamond Qualities</option>
                            <?php if (!empty($diamondQualities)) {
                                foreach ($diamondQualities as $quality) {
                                    $urlQt = strtolower(trim($_GET['quality']));
                                    if (!empty($urlQt)) $urlQt = str_replace('-', '/', $urlQt);
                            ?>
                                    <option value="<?= $quality->diamondqt; ?>" <?php if ($urlQt == strtolower($quality->diamondqt)) echo 'selected'; ?>><?= $quality->diamondqt; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="weight">
                            <option value="0">All Weights</option>
                            <?php if (!empty($allFractionWeights)) {
                                foreach ($allFractionWeights as $weight) {
                            ?>
                                    <option value="<?= $weight->weight; ?>" <?= str_replace('-', '/', trim($_GET['weight'])) == trim($weight->weight) ? 'selected' : ''; ?>><?= $weight->weight; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="size">
                            <option value="0">All Sizes</option>
                            <?php if (!empty($sizes)) {
                                foreach ($sizes as $size) {
                            ?>
                                    <option value="<?= $size->ringsize; ?>" <?= strtolower(trim($_GET['size'])) == strtolower($size->ringsize) ? 'selected' : ''; ?>><?= $size->ringsize; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="metal">
                            <option value="0">All Metals</option>
                            <?php if (!empty($metals)) {
                                foreach ($metals as $metal) {
                            ?>
                                    <option value="<?= $metal->karat; ?>" <?= strtolower(trim($_GET['metal'])) == strtolower(trim($metal->karat)) ? 'selected' : ''; ?>><?= $metal->karat; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="responsive-sp-table">
                                <?php
                                if (!empty($products_arr)) {
                                    $forkey_arr = $products_arr[0];
                                    unset($forkey_arr->id);
                                    unset($forkey_arr->insertdatetime);
                                    unset($forkey_arr->updatedatetime);
                                    unset($forkey_arr->deletedatetime);
                                    if ($_SESSION['log_role'] == '1') {
                                ?>
                                        <table class="datatable table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th width="50" class="tabletitle">Sr</th>
                                                    <th width="50" class="tabletitle">Product ID</th>
                                                    <?php
                                                    foreach ($forkey_arr as $key => $value) {
                                                    ?>
                                                        <th class="tabletitle" width="100"><?= $key; ?></th>
                                                    <?php } ?>
                                                    <th class="tabletitle" width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $currentOffset = trim($this->uri->segment(3));
                                                $counter = empty($currentOffset) ? 0 : $currentOffset;

                                                for ($i = 0; $i < sizeof($products_arr); $i++) {
                                                    $counter++;
                                                    $productId = ($i == 0) ? $firstId : $products_arr[$i]->id;
                                                ?>
                                                    <tr>
                                                        <td><?= $counter; ?></td>
                                                        <td>
                                                            <span><?= $productId ?></span>
                                                            <input type="checkbox" name="product-selection" class="select-products" data-id="<?= $productId ?>" value="<?= $productId ?>" data-price="<?= $products_arr[$i]->unitcost; ?>" />
                                                        </td>
                                                        <td><?= $products_arr[$i]->ringtype; ?></td>
                                                        <td><?= $products_arr[$i]->diamondshape; ?></td>
                                                        <td><?= $products_arr[$i]->diamondspread; ?></td>
                                                        <td><?= $products_arr[$i]->diamondtype; ?></td>
                                                        <td><?= $products_arr[$i]->diamondquality; ?></td>
                                                        <td><?= $products_arr[$i]->stylenumber; ?></td>
                                                        <td><?= $products_arr[$i]->customerSKU; ?></td>
                                                        <td><?= $products_arr[$i]->Perstonewtinfraction; ?></td>
                                                        <td><?= $products_arr[$i]->size; ?></td>
                                                        <td><?= $products_arr[$i]->LeadTime; ?></td>
                                                        <td><?= $products_arr[$i]->metal; ?></td>
                                                        <td><?= $products_arr[$i]->metalwt; ?></td>
                                                        <td><?= $products_arr[$i]->noofstones; ?></td>
                                                        <td><?= $products_arr[$i]->perstonewt; ?></td>
                                                        <td><?= $products_arr[$i]->caratwt; ?></td>
                                                        <td><?= $products_arr[$i]->metalrate; ?></td>
                                                        <td><?= $products_arr[$i]->metalcost; ?></td>
                                                        <td><?= $products_arr[$i]->alloy; ?></td>
                                                        <td><?= $products_arr[$i]->totalmetal; ?></td>
                                                        <td><?= $products_arr[$i]->diamondrate; ?></td>
                                                        <td><?= $products_arr[$i]->diamondcost; ?></td>
                                                        <td><?= $products_arr[$i]->CFP; ?></td>
                                                        <td><?= $products_arr[$i]->setting; ?></td>
                                                        <td><?= $products_arr[$i]->rhodium; ?></td>
                                                        <td><?= $products_arr[$i]->MODcharges; ?></td>
                                                        <td><?= $products_arr[$i]->totallabour; ?></td>
                                                        <td><?= $products_arr[$i]->cost; ?></td>
                                                        <td><?= $products_arr[$i]->duty; ?></td>
                                                        <td><?= $products_arr[$i]->unitcost; ?></td>
                                                        <td>
                                                            <?= ($products_arr[$i]->status == '1') ? "<span class='badge rounded-pill bg-success inv-badge'>Active</span>" : "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?= base_url(); ?>master/product_gallery/<?= $productId; ?>" title="product-gallary"><i class="fa fa-eye action-btn"></i></a> &nbsp;
                                                            <a href="<?= base_url(); ?>master/edit_product/<?= $productId; ?>">
                                                                <i class="fa fa-edit"></i> &nbsp;
                                                            </a>
                                                            <?php if ($products_arr[$i]->status == '1') { ?>
                                                                <a href="#" data-id="<?= $productId ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'productmaster', 'id', 'status');">
                                                                    <i class="fa fa-ban" data-id="<?= $productId ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="#" data-id="<?= $productId ?>" title="un-block" onclick="unBlockStatus(event, 'productmaster', 'id', 'status');">
                                                                    <i class="fa fa-ban" data-id="<?= $productId ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } ?> &nbsp;
                                                            <a href="<?= base_url(); ?>master/edit_product/<?= $productId; ?>" data-id="<?= $productId ?>" title="Delete Permanently - Product Id( <?= $productId; ?> )" style="color: red;" onclick="handlePermanentDeletion(event, 'productmaster', 'id');">
                                                                <i class="fa fa-trash" data-id="<?= $productId ?>" aria-hidden="true"></i>
                                                            </a>
                                                        </td>
                                                        </td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php
                                    } else {
                                        $gold_base = $vendor_details->gold_base;
                                        $platinum_base = $vendor_details->platinum_base;
                                    ?>
                                        <table class="datatable table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th width="50" class="tabletitle">Sr</th>
                                                    <th width="50" class="tabletitle">Product ID</th>
                                                    <?php
                                                    unset($forkey_arr->unitcost);
                                                    unset($forkey_arr->status);
                                                    foreach ($forkey_arr as $key => $value) {
                                                    ?>
                                                        <th class="tabletitle" width="100"><?= $key; ?></th>
                                                    <?php } ?>
                                                    <th class="tabletitle" width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $currentOffset = trim($this->uri->segment(3));
                                                $counter = empty($currentOffset) ? 0 : $currentOffset;
                                                $i = 0;
                                                foreach ($products_arr as $product) {
                                                    $productId = ($i == 0) ? $firstId : $product->id;
                                                    $product_duty = $is_logged_user_currency_usd ? $prd->duty : 0;
                                                    $prd_metal = trim($product->metal);
                                                    if($prd_metal == '14K' || $prd_metal == '18K') {
                                                        $mt_cls = $prd_metal == '14K' ? 14 : 18;
                                                        $metal_rate = ($gold_base / 31.1034) * ($mt_cls / 24);
                                                        $metal_rate = ($metal_rate + ($metal_rate * (12 / 100)));
                                                    } else {
                                                        $metal_rate = ((($platinum_base + ($platinum_base * 0.1)) / 31.1034) * 0.950) / 0.999;
                                                        $metal_rate = ($metal_rate + ($metal_rate * (22 / 100)));
                                                    }
                                                    $total_metal = $metal_rate * trim($product->metalwt);
                                                    $prd_cost = $total_metal + $product->diamondcost + $product->totallabour;
                                                    $i++;
                                                    $counter++;
                                                ?>
                                                    <tr>
                                                        <td><?= $counter; ?></td>
                                                        <td>
                                                            <?= $productId; ?>
                                                            <input type="checkbox" name="product-selection" class="select-products" value="<?= $productId; ?>" data-price="<?= $product->sellingprice; ?>" />
                                                        </td>
                                                        <td><?= $product->ringtype; ?></td>
                                                        <td><?= $product->diamondshape; ?></td>
                                                        <td><?= $product->diamondspread; ?></td>
                                                        <td><?= $product->diamondtype; ?></td>
                                                        <td><?= $product->diamondquality; ?></td>
                                                        <td><?= $product->stylenumber; ?></td>
                                                        <td><?= $product->customerSKU; ?></td>
                                                        <td><?= $product->Perstonewtinfraction; ?></td>
                                                        <td><?= $product->size; ?></td>
                                                        <td><?= $product->LeadTime; ?></td>
                                                        <td><?= $prd_metal; ?></td>
                                                        <td><?= $product->metalwt; ?></td>
                                                        <td><?= $product->noofstones; ?></td>
                                                        <td><?= $product->perstonewt; ?></td>
                                                        <td><?= $product->caratwt; ?></td>
                                                        <td><?= round($metal_rate, 2); ?></td>
                                                        <td><?= round($total_metal, 2); ?></td>
                                                        <td><?= $product->alloy; ?></td>
                                                        <td><?= round($total_metal, 2); ?></td>
                                                        <td><?= $product->diamondrate; ?></td>
                                                        <td><?= $product->diamondcost; ?></td>
                                                        <td><?= $product->CFP; ?></td>
                                                        <td><?= $product->setting; ?></td>
                                                        <td><?= $product->rhodium; ?></td>
                                                        <td><?= $product->MODcharges; ?></td>
                                                        <td><?= $product->totallabour; ?></td>
                                                        <td><?= round($prd_cost, 2); ?></td>
                                                        <td><?= $product_duty; ?></td>
                                                        <td><?= $product->price; ?></td>
                                                        <td><?= $product->operation; ?></td>
                                                        <td><?= $product->markup; ?></td>
                                                        <td><?= $product->margin; ?></td>
                                                        <td><?= $product->sellingprice; ?></td>
                                                        <td>
                                                            <a href="<?= base_url(); ?>master/product_gallery/<?= $productId; ?>" title="product-gallary"><i class="fa fa-eye action-btn"></i></a> &nbsp;
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (!empty($products_arr)) { ?>
                    <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 10px;">
                        <?php echo $this->pagination->create_links(); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="send-products" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="add-products-to-domain">
                    <div class="row form-row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label for="domain-select">Available Vendors</label>
                                <select class="form-control" id="domain-select" name="domain" required>
                                    <option value="">Select vendors</option>
                                    <?php
                                    if (!empty($domains)) {
                                        foreach ($domains as $domain) {
                                    ?>
                                            <option value="<?= $domain->id; ?>"><?= $domain->domainname; ?> (<?= $domain->username; ?>)</option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="update-price-modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Price</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link active upd-tab-btn" aria-current="page" href="#markup">Markup</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link upd-tab-btn" href="#margin">Margin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link upd-tab-btn" href="#precise">Precise</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link upd-tab-btn" href="#calculations">Calculations</a>
                    </li>
                </ul>
                <div class="mt-3 upd-tab-content">
                    <div id="markup" class="upd-price-tabs active">
                        <form action="#" class="price-update-form">
                            <div class="row form-row">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="domain-select">Update Markup</label>
                                        <input class="form-control" type="text" name="upd_price" id="upd-price" placeholder="Enter only positive or negative percentage number" />
                                        <input type="hidden" name="price-upd-method" value="markup" hidden />
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="margin" class="upd-price-tabs">
                        <form action="#" class="price-update-form">
                            <div class="row form-row">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="domain-select">Update Margin</label>
                                        <input class="form-control" type="text" name="upd_price" id="upd-price" placeholder="Enter only positive or negative percentage number" />
                                        <input type="hidden" name="price-upd-method" value="margin" hidden />
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="precise" class="upd-price-tabs">
                        <form action="#" class="price-update-form">
                            <div class="row form-row">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="domain-select">Update your price</label>
                                        <input class="form-control" type="text" name="upd_price" id="upd-price" placeholder="Enter precise price to update without any symbols or characters.." />
                                        <input type="hidden" name="price-upd-method" value="precise" hidden />
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="calculations" class="upd-price-tabs">
                        <form action="#" class="price-update-form">
                            <div class="row form-row">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="domain-select">Add Numerical</label>
                                        <input class="form-control" type="text" name="upd_price" id="upd-price" placeholder="Enter numerical.." />
                                        <input type="hidden" name="price-upd-method" value="price-clc" hidden />
                                    </div>
                                    <div class="d-flex align-items-center justify-content-start gap-3">
                                        <button type="submit" class="btn btn-primary w-100 clc-price-btns" name="opr" value="add" title="add"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                        <button type="submit" class="btn btn-primary w-100 clc-price-btns" name="opr" value="sub" title="subtraction"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                        <button type="submit" class="btn btn-primary w-100 clc-price-btns" name="opr" value="mul" title="multiply"><i class="fa fa-times" aria-hidden="true"></i></button>
                                        <button type="submit" class="btn btn-primary w-100 clc-price-btns" name="opr" value="div" title="divide">/</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="bulk-data-operations-modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fs-5">Bulk Data Operations</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-3 upd-tab-content">
                    <form class="bulk-data-operations" enctype="multipart/form-data">
                        <div class="row form-row">
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label class="form-label" for="method-selection">Select a Method: </label>
                                    <select name="data-method" class="form-control" id="method-selection" required>
                                        <option value="">...</option>
                                        <option value="insert">Insert</option>
                                        <option value="update">Update</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="data-file">Select Excel/CSV File: </label>
                                    <input type="file" name="data-file" class="form-control" id="data-file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const baseUrl = '<?= base_url(); ?>';
    const currentOffsetValue = '<?= $this->uri->segment(3); ?>';
    const redirectPath = 'products';
    const domainId = '<?= trim($_SESSION['log_userid']); ?>';
    const SELECTION_HANDLER = 'product-selection';
    const isSuperAdmin = '<?= $_SESSION['log_role'] == '1'; ?>';
    const allIds = JSON.parse('<?= $all_ids; ?>');
</script>
<script src="<?= base_url('assets/master/js/common-filter-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/utilities/normal-handlers.js') ?>"></script>
<script src="<?= base_url('assets/master/js/utilities/normal-fetch.js') ?>"></script>
<script src=" https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js "></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.15.3/xlsx.full.min.js"></script>
<script src="<?= base_url('assets/master/js/utilities/csv-functions.js') ?>"></script>
<script src="<?= base_url('assets/master/js/pages/products.js?v=8709131') ?>"></script>
<script src="<?= base_url('assets/master/js/utilities/price-update-handlers.js?v=781002') ?>"></script>

<?php
$this->load->view('master/common/footer');
?>