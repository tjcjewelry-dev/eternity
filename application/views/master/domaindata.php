<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
$this->load->view('master/common/loader');
?>

<script>
    $("#domainmaster-tab").addClass('active');
</script>

<?php
$domainId = $this->uri->segment(3);
$is_super_admin = $_SESSION['log_role'] == '1';
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-8">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/master/domainmaster">Domain Master</a></li>
                        <li class="breadcrumb-item">Domain Data : <span class="text-capitalize"><?= $vendorDetails->username; ?></span></li>
                    </ul>
                    <div class="form-group">
                        <label for="select-all">Select all</label>
                        <input type="checkbox" name="selectAll" id="select-all" value="1" />
                    </div>
                </div>

                <div class="col-sm-4">
                    <ul class="breadcrumb" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                        <?php if ($is_super_admin) { ?>
                            <li>
                                <a id="round-off-price" class="btn btn-sm bg-success-light">
                                    <i class="fa fa-money"></i> Round Off
                                </a>
                            </li>
                            <li>
                                <a id="update-price" class="btn btn-sm bg-success-light">
                                    <i class="fa fa-pencil"></i> Price
                                </a>
                            </li>
                            <li>
                                <button id="extract-domain-data" class="btn btn-sm bg-success-light">
                                    <i class="fa fa-upload" aria-hidden="true"></i> Extract
                                </button>
                            </li>
                            <li>
                                <a class="btn btn-sm bg-success-light" href="<?= base_url('assets/master/sp-files/domain_upd_data.xlsx'); ?>" download="domaindata-upd-format">
                                    <i class="fa fa-file-excel-o" aria-hidden="true"></i> Price Update Format
                                </a>
                            </li>
                            <li>
                                <button id="import-domain-upd-price-data" class="btn btn-sm bg-success-light">
                                    <i class="fa fa-download" aria-hidden="true"></i> Import
                                </button>
                            </li>
                            <li>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm bg-success-light prd-base-prices-upd" data-opr="gold">Update Prices(Gold)</button>
                                    <button type="button" class="btn btn-sm bg-success-light prd-base-prices-upd" data-opr="platinum">Update Prices(Platinum)</button>
                                </div>
                            </li>
                            <div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a id="delete-domain-data-btn" class="btn btn-sm bg-success-light">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <div class="row my-4 filters-wrapper">
                <form id="filters-form" action="#">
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
                                <table class="datatable table table-bordered">
                                    <thead>
                                        <?php 
                                            $table_headers = ["Product ID", "Ring type", "Diamond Shape", "Diamond Spread", "Diamond type", "Diamond quality", "Style Number", "Per Stone Weight in Fraction", "Size", "Metal", "metalwt", "noofstones", "caratwt", "metalrate", "metalcost", "alloy", "diamondrate", "diamondcost", "CFP", "setting", "rhodium", "MODcharges", "totallabour", "cost", "duty", "unit cost", "forex", "price", "Markup", "Margin", "Operation", "Selling Price", "Status", "Action"];
                                        ?>
                                        <tr>
                                            <th width="50" class="tabletitle">Sr</th>
                                        <?php foreach($table_headers as $tbh) { ?>
                                            <th class="tabletitle" width="100"><?= $tbh; ?></th>
                                        <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($domain_products)) {
                                            $currentOffset = trim($this->uri->segment(4));
                                            $i = empty($currentOffset) ? 0 : $currentOffset;
                                            foreach ($domain_products as $product) {
                                                $i++;
                                        ?>
                                                <tr>
                                                    <td><?= $i; ?></td>
                                                    <td>
                                                        <?= $product->id; ?>
                                                        <input type="checkbox" name="domainprice" class="sp-domain-data" value="<?= $product->id; ?>" data-product="<?= $product->id; ?>" data-price="<?= $product->price; ?>" />
                                                    </td>
                                                    <td><?= $product->ringtype; ?></td>
                                                    <td><?= $product->diamondshape; ?></td>
                                                    <td><?= $product->diamondspread; ?></td>
                                                    <td><?= $product->diamondtype; ?></td>
                                                    <td><?= $product->diamondquality; ?></td>
                                                    <td><?= $product->stylenumber; ?></td>
                                                    <td><?= $product->Perstonewtinfraction; ?></td>
                                                    <td><?= $product->size; ?></td>
                                                    <td><?= $product->metal; ?></td>
                                                    <td><?= $product->metalwt; ?></td>
                                                    <td><?= $product->noofstones; ?></td>
                                                    <td><?= $product->caratwt; ?></td>
                                                    <td><?= $product->metalrate; ?></td>
                                                    <td><?= $product->metalcost; ?></td>
                                                    <td><?= $product->alloy; ?></td>
                                                    <td><?= $product->diamondrate; ?></td>
                                                    <td><?= $product->diamondcost; ?></td>
                                                    <td><?= $product->CFP; ?></td>
                                                    <td><?= $product->setting; ?></td>
                                                    <td><?= $product->rhodium; ?></td>
                                                    <td><?= $product->MODcharges; ?></td>
                                                    <td><?= $product->totallabour; ?></td>
                                                    <td><?= $product->cost; ?></td>
                                                    <td><?= $product->duty; ?></td>
                                                    <td><?= $product->unitcost; ?></td>
                                                    <td><?= $product->forex; ?></td>
                                                    <td><?= $product->price; ?></td>
                                                    <td><?= $product->markup; ?></td>
                                                    <td><?= $product->margin; ?></td>
                                                    <td><?= $product->operation; ?></td>
                                                    <td><?= $product->sellingprice; ?></td>
                                                    <td>
                                                        <?php
                                                            echo ($product->status == '1') ? "<span class='badge rounded-pill bg-success inv-badge'>Active</span>" : "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url(); ?>master/product_gallery/<?= $product->productid; ?>"><i class="fa fa-eye"></i></a> &nbsp;
                                                        <?php if ($product->status == '1') { ?>
                                                            <a href="#" data-id="<?= $product->dataid; ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'domaindata', 'dataid', 'status');">
                                                                <i class="fa fa-ban" data-id="<?= $product->dataid; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="#" data-id="<?= $product->dataid; ?>" title="un-block" onclick="unBlockStatus(event, 'domaindata', 'dataid', 'status');">
                                                                <i class="fa fa-ban" data-id="<?= $product->dataid; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } ?> &nbsp;
                                                        <a href="#" data-id="<?= $product->dataid; ?>" title="Delete Permanently - <?= $product->id; ?>" style="color: red;" onclick="handlePermanentDeletion(event, 'domaindata', 'dataid');">
                                                            <i class="fa fa-trash" data-id="<?= $product->dataid; ?>" aria-hidden="true"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php if (!empty($domain_products)) { ?>
                <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 10px;">
                    <?php echo $this->pagination->create_links(); ?>
                </div>
            <?php } ?>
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
</div>
<?php if ($is_super_admin) { ?>
    <div class="modal fade" id="domain-data-form-modal" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Products Unit Price</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="domain-prices-upd-form">
                        <div class="row form-row">
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label for="data-file-field">Select Excel/CSV File: </label>
                                    <input type="file" name="domain-data-file" id="data-file-field" class="form-control" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required />
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary">Update Prices</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script>
    const baseUrl = '<?= base_url(); ?>';
    const currentOffsetValue = '<?= $this->uri->segment(3); ?>';
    const redirectPath = `domaindata`;
    const domainId = '<?= trim($domainId); ?>';
    const SELECTION_HANDLER = 'domainprice';
    const isSuperAdmin = '<?= $is_super_admin; ?>' == 1;
    const totalProductsCount = '<?= $total_products_count ?>';
    const pageParams = '<?= json_encode($this->input->get()); ?>';
    let products_arr = [];
</script>
<script src="<?= base_url('assets/master/js/common-filter-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/utilities/normal-handlers.js') ?>"></script>
<script src="<?= base_url('assets/master/js/utilities/price-update-handlers.js') ?>"></script>
<script src="<?= base_url('assets/master/js/utilities/normal-fetch.js') ?>"></script>
<script src=" https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js "></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.15.3/xlsx.full.min.js"></script>
<script src="<?= base_url('assets/master/js/utilities/csv-functions.js') ?>"></script>
<script src="<?= base_url('assets/master/js/pages/domain-data.js?v=798221') ?>"></script>
<?php
$this->load->view('master/common/footer');
?>