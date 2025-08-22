<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
?>

<script>
    $("#products-tab").addClass('active');
</script>

<div class="page-wrapper">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row">
                <div class="col-sm-10">
                    <ul class="breadcrumb" style="margin: 0;">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url("master/products"); ?>">Products</a></li>
                        <li class="breadcrumb-item">Product Manager</li>
                    </ul>
                </div>
            </div>

            <?php if (empty($productDetails)) { ?>
                <div class="row my-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 style="margin: 0;">Add Product</h4>
                            </div>
                            <div class="card-body">
                                <form id="add-product" class="px-3 py-3" action="#">
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="ring-type">Ring Type: </label>
                                            <select class="form-control" name="ringtype" id="ring-type">
                                                <option value="Wedding Band">Wedding Band</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-shape">Diamond Shape: </label>
                                            <select class="form-control" name="diamondshape" id="diamond-shape">
                                                <?php foreach ($diamondShapes as $shape) { ?>
                                                    <option value="<?= $shape->shapetype; ?>"><?= $shape->shapetype; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-spread">Diamond Spread: </label>
                                            <select class="form-control" name="diamondspread" id="diamond-spread">
                                                <?php foreach ($diamondSpreads as $spread) { ?>
                                                    <option value="<?= $spread->diamondspreadname; ?>"><?= $spread->diamondspreadname; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-type">Diamond Type: </label>
                                            <select class="form-control" name="diamondtype" id="diamond-type">
                                                <option value="Mined">Mined</option>
                                                <option value="Lab Created">Lab Created</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-quality">Diamond Quality: </label>
                                            <select class="form-control" name="diamondquality" id="diamond-quality">
                                                <?php foreach ($diamondQualities as $quality) { ?>
                                                    <option value="<?= $quality->diamondqt; ?>"><?= $quality->diamondqt; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="style-number">Style Number: </label>
                                            <input class="form-control" type="text" name="stylenumber" id="style-number" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="customer-sku">Customer SKU: </label>
                                            <input class="form-control" type="text" name="customerSKU" id="customer-sku" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="weight-in-fraction">Per Stone Weight in Fraction: </label>
                                            <input class="form-control" type="text" name="Perstonewtinfraction" id="weight-in-fraction" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="ring-size">Ring Size: </label>
                                            <select class="form-control" name="size" id="ring-size" required>
                                                <?php foreach ($ringSizes as $size) { ?>
                                                    <option value="<?= $size->ringsize; ?>"><?= $size->ringsize; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="lead-time">Lead Time: </label>
                                            <textarea class="form-control" type="text" name="LeadTime" id="lead-time" style="max-width: 100%; min-width: 100%; min-height: 150px; max-height: 250px;" placeholder="..." required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal">Metal: </label>
                                            <select class="form-control" name="metal" id="metal" required>
                                                <?php foreach ($metals as $metal) { ?>
                                                    <option value="<?= $metal->karat; ?>"><?= $metal->karat; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal-weight">Metal Weight: </label>
                                            <input class="form-control" type="text" name="metalwt" id="metal-weight" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="stones-number">Number of Stones: </label>
                                            <input class="form-control" type="text" name="noofstones" id="stones-number" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="per-stone-weight">Per Stone Weight: </label>
                                            <input class="form-control" type="text" name="perstonewt" id="per-stone-weight" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="carat-weight">Carat Weight: </label>
                                            <input class="form-control" type="text" name="caratwt" id="carat-weight" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal-rate">Metal Rate: </label>
                                            <input class="form-control" type="text" name="metalrate" id="metal-rate" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal-cost">Metal Cost: </label>
                                            <input class="form-control" type="text" name="metalcost" id="metal-cost" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="alloy">Alloy: </label>
                                            <input class="form-control" type="text" name="alloy" id="alloy" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="total-metal">Total Metal: </label>
                                            <input class="form-control" type="text" name="totalmetal" id="total-metal" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-rate">Diamond Rate: </label>
                                            <input class="form-control" type="text" name="diamondrate" id="diamond-rate" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-cost">Diamond Cost: </label>
                                            <input class="form-control" type="text" name="diamondcost" id="diamond-cost" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="cfp">CFP: </label>
                                            <input class="form-control" type="text" name="CFP" id="cfp" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="setting">Setting: </label>
                                            <input class="form-control" type="text" name="setting" id="setting" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="rhodium">Rhodium: </label>
                                            <input class="form-control" type="text" name="rhodium" id="rhodium" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="mod-charges">Mod Charges: </label>
                                            <input class="form-control" type="text" name="MODcharges" id="mod-charges" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="total-labour">Total Labour: </label>
                                            <input class="form-control" type="text" name="totallabour" id="total-labour" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="cost">Cost: </label>
                                            <input class="form-control" type="text" name="cost" id="cost" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="duty">Duty: </label>
                                            <input class="form-control" type="text" name="duty" id="duty" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="unit-cost">Unit Cost: </label>
                                            <input class="form-control" type="text" name="unitcost" id="unit-cost" placeholder="add dollar sign first.." required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <input class="btn btn-primary" type="submit" value="Add" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <div class="row my-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 style="margin: 0;">Edit Product - <?= $productDetails->id; ?></h4>
                            </div>
                            <div class="card-body">
                                <form id="edit-product-form" class="px-3 py-3" action="#">
                                    <input type="hidden" name="id" value="<?= $productDetails->id; ?>" />
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="ring-type">Ring Type: </label>
                                            <select class="form-control" name="ringtype" id="ring-type">
                                                <option value="Wedding Band">Wedding Band</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-shape">Diamond Shape: </label>
                                            <select class="form-control" name="diamondshape" id="diamond-shape">
                                                <?php foreach ($diamondShapes as $shape) { ?>
                                                    <option value="<?= $shape->shapetype; ?>" <?= strtolower(trim($productDetails->diamondshape)) == strtolower(trim($shape->shapetype)) ? 'selected' : ''; ?>><?= $shape->shapetype; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-spread">Diamond Spread: </label>
                                            <select class="form-control" name="diamondspread" id="diamond-spread">
                                                <?php foreach ($diamondSpreads as $spread) { ?>
                                                    <option value="<?= $spread->diamondspreadname; ?>" <?= strtolower(trim($productDetails->diamondspread)) == strtolower(trim($spread->diamondspreadname)) ? 'selected' : ''; ?>><?= $spread->diamondspreadname; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-type">Diamond Type: </label>
                                            <select class="form-control" name="diamondtype" id="diamond-type">
                                                <option value="Mined" <?php if(strtolower(trim($productDetails->diamondtype)) == 'mined') echo 'selected'; ?>>Mined</option>
                                                <option value="Lab Created" <?php if(strtolower(trim($productDetails->diamondtype)) == 'lab created') echo 'selected'; ?>>Lab Created</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-quality">Diamond Quality: </label>
                                            <select class="form-control" name="diamondquality" id="diamond-quality">
                                                <?php foreach ($diamondQualities as $quality) { ?>
                                                    <option value="<?= $quality->diamondqt; ?>" <?= strtolower(trim($productDetails->diamondquality)) == strtolower(trim($quality->diamondqt)) ? 'selected' : ''; ?>><?= $quality->diamondqt; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="style-number">Style Number: </label>
                                            <input class="form-control" type="text" name="stylenumber" id="style-number" value="<?= $productDetails->stylenumber; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="customer-sku">Customer SKU: </label>
                                            <input class="form-control" type="text" name="customerSKU" id="customer-sku" value="<?= $productDetails->customerSKU; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="weight-in-fraction">Per Stone Weight in Fraction: </label>
                                            <input class="form-control" type="text" name="Perstonewtinfraction" id="weight-in-fraction" value="<?= $productDetails->Perstonewtinfraction; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="ring-size">Ring Size: </label>
                                            <select class="form-control" name="size" id="ring-size" required>
                                                <?php foreach ($ringSizes as $size) { ?>
                                                    <option value="<?= $size->ringsize; ?>" <?= strtolower(trim($productDetails->size)) == strtolower(trim($size->ringsize)) ? 'selected' : ''; ?>><?= $size->ringsize; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="lead-time">Lead Time: </label>
                                            <textarea class="form-control" type="text" name="LeadTime" id="lead-time" style="max-width: 100%; min-width: 100%; min-height: 150px; max-height: 250px;" placeholder="..."><?= $productDetails->LeadTime; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal">Metal: </label>
                                            <select class="form-control" name="metal" id="metal" required>
                                                <?php foreach ($metals as $metal) { ?>
                                                    <option value="<?= $metal->karat; ?>" <?= strtolower(trim($productDetails->metal)) == strtolower(trim($metal->karat)) ? 'selected' : ''; ?>><?= $metal->karat; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal-weight">Metal Weight: </label>
                                            <input class="form-control" type="text" name="metalwt" id="metal-weight" value="<?= $productDetails->metalwt; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="stones-number">Number of Stones: </label>
                                            <input class="form-control" type="text" name="noofstones" id="stones-number" value="<?= $productDetails->noofstones; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="per-stone-weight">Per Stone Weight: </label>
                                            <input class="form-control" type="text" name="perstonewt" id="per-stone-weight" value="<?= $productDetails->perstonewt; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="carat-weight">Carat Weight: </label>
                                            <input class="form-control" type="text" name="caratwt" id="carat-weight" value="<?= $productDetails->caratwt; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal-rate">Metal Rate: </label>
                                            <input class="form-control" type="text" name="metalrate" id="metal-rate" value="<?= $productDetails->metalrate; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="metal-cost">Metal Cost: </label>
                                            <input class="form-control" type="text" name="metalcost" id="metal-cost" value="<?= $productDetails->metalcost; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="alloy">Alloy: </label>
                                            <input class="form-control" type="text" name="alloy" value="<?= $productDetails->alloy; ?>" id="alloy" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="total-metal">Total Metal: </label>
                                            <input class="form-control" type="text" name="totalmetal" id="total-metal" value="<?= $productDetails->totalmetal; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-rate">Diamond Rate: </label>
                                            <input class="form-control" type="text" name="diamondrate" id="diamond-rate" value="<?= $productDetails->diamondrate; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="diamond-cost">Diamond Cost: </label>
                                            <input class="form-control" type="text" name="diamondcost" id="diamond-cost" value="<?= $productDetails->diamondcost; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="cfp">CFP: </label>
                                            <input class="form-control" type="text" name="CFP" id="cfp" value="<?= $productDetails->CFP; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="setting">Setting: </label>
                                            <input class="form-control" type="text" name="setting" id="setting" value="<?= $productDetails->setting; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="rhodium">Rhodium: </label>
                                            <input class="form-control" type="text" name="rhodium" id="rhodium" value="<?= $productDetails->rhodium; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="mod-charges">Mod Charges: </label>
                                            <input class="form-control" type="text" name="MODcharges" id="mod-charges" value="<?= $productDetails->MODcharges; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="total-labour">Total Labour: </label>
                                            <input class="form-control" type="text" name="totallabour" id="total-labour" value="<?= $productDetails->totallabour; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="cost">Cost: </label>
                                            <input class="form-control" type="text" name="cost" id="cost"  value="<?= $productDetails->cost; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="duty">Duty: </label>
                                            <input class="form-control" type="text" name="duty" id="duty" value="<?= $productDetails->duty; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="unit-cost">Unit Cost: </label>
                                            <input class="form-control" type="text" name="unitcost" value="<?= $productDetails->unitcost; ?>" id="unit-cost" placeholder="add dollar sign first.." required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <input class="btn btn-primary" type="submit" value="Edit" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    $("#add-product").submit((e) => {
        e.preventDefault();

        if (confirm("Are you sure? Wan't to add this product??")) {
            const formData = new FormData(e.target);
            $.ajax({
                method: 'POST',
                processData: false,
                contentType: false,
                url: '<?= base_url(); ?>master/add_new_product',
                data: formData,
                success: (res) => {
                    if (res == 'success') {
                        e.target.reset();
                        showAlert('success', 'Successfully added this product!');
                        setTimeout(() => location.href = '<?= base_url() ?>master/products', 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    });
</script>

<?php if(!empty($productDetails)) { ?>
<script>
    $("#edit-product-form").submit((e) => {
        e.preventDefault();

        if (confirm("Are you sure? Wan't to edit this product details??")) {
            const formData = new FormData(e.target);
            $.ajax({
                method: 'POST',
                processData: false,
                contentType: false,
                url: '<?= base_url(); ?>master/edit_product_details',
                data: formData,
                success: (res) => {
                    if (res == 'success') {
                        showAlert('success', 'Successfully edited this product details..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }
                    showAlert('danger', res);
                }
            });
        }
    });
</script>
<?php } ?>

<?php
$this->load->view('master/common/footer');
?>