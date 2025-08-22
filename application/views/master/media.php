<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
?>

<script>
    $("#media-tab").addClass('active');
</script>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-8" style="display: flex; align-items: center; gap: 15px;">
                    <ul class="breadcrumb" style="margin: 0;">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Media</li>
                    </ul>
                    <div>
                        <label for="selection">Select All: </label>
                        <input type="checkbox" id="selection" name="selection" value="1" />
                    </div>
                </div>

                <?php
                if ($_SESSION['log_role'] == '1') {
                ?>
                    <div class="col-sm-4" style="display: flex; align-items: center; justify-content: flex-end; ;gap: 15px;">
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?= base_url('master/media_upload'); ?>" class="btn btn-sm bg-success-light me-2">
                                        <i class="fa fa-upload"></i> Upload
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a id="delete-media-btn" class="btn btn-sm bg-success-light" onclick="handleMultipleDeletion('product_gallery');">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="row my-4 filters-wrapper">
                <form id="filters-form" action="#">
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="metalcolor">
                            <option value="0">All METAL COLORS</option>
                            <?php
                            foreach ($metal_colors as $color) {
                                $color_name = $color->colorname;
                            ?>
                                <option value="<?= $color_name; ?>" <?= strtolower(trim($_GET['metalcolor'])) == strtolower($color_name) ? 'selected' : ''; ?>><?= $color_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="mediatype">
                            <option value="0">All MEDIA TYPES</option>
                            <option value="IMAGE" <?= strtolower(trim($_GET['mediatype'])) == 'image' ? 'selected' : ''; ?>>IMAGE</option>
                            <option value="VIDEO" <?= strtolower(trim($_GET['mediatype'])) == 'video' ? 'selected' : ''; ?>>VIDEO</option>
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
                                        <tr>
                                            <th width="50" class="tabletitle">Sr</th>
                                            <th width="50" class="tabletitle">Image / Video</th>
                                            <th width="50" class="tabletitle">Style Number</th>
                                            <th width="50" class="tabletitle">Shape</th>
                                            <th width="50" class="tabletitle">Spread</th>
                                            <th width="50" class="tabletitle">Carat Weight</th>
                                            <th width="50" class="tabletitle">Metal Color</th>
                                            <th width="50" class="tabletitle">Media Type</th>
                                            <th width="50" class="tabletitle">Sequence</th>
                                            <th width="50" class="tabletitle">Status</th>
                                            <th width="50" class="tabletitle">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($media_arr)) {
                                            $currentOffset = trim($this->uri->segment(3));
                                            $i = empty($currentOffset) ? 0 : $currentOffset;
                                            foreach ($media_arr as $media) {
                                                $i++;
                                                $media_id = $media->id;
                                                $parent_element_id = "product-media-{$media_id}";
                                                $style_number = $media->style_number;
                                                $diamond_shape = $media->diamond_shape;
                                                $diamond_spread = $media->diamond_spread;
                                                $carat_weight = $media->carat_weight;
                                                $metal_color = $media->metal_color;
                                                $media_type = $media->media_type;
                                                $sequence = $media->sequence;
                                                $file_name = $media->file;
                                                $is_active = $media->status == '1';
                                        ?>
                                                <tr id="<?= $parent_element_id; ?>">
                                                    <td>
                                                        <?= $i; ?>
                                                        <input type="checkbox" name="product-selection" class="select-products elements-selector" value="<?= $media_id; ?>" data-id="<?= $media_id; ?>" />
                                                    </td>
                                                    <td>
                                                        <?php if ($media->media_type == 'Image') { ?>
                                                            <img width=" 100" src="<?= base_url(); ?>assets/demo/images/products/images/<?= $file_name; ?>" title="<?= $file_name; ?>" alt="<?= $file_name; ?>" />
                                                        <?php } else { ?>
                                                            <video width="100" src="<?= base_url(); ?>assets/demo/images/products/videos/<?= $file_name; ?>" autoplay loop muted>Video not supported</video>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".style-number"><?= $style_number; ?></span>
                                                        <input type="text" name="style-number" data-colname="style_number" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control style-number editable-input d-none" value="<?= $style_number; ?>" data-value="<?= $style_number; ?>" />
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".diamond-shape"><?= $diamond_shape; ?></span>
                                                        <input type="text" name="diamond-shape" data-colname="diamond_shape" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control diamond-shape editable-input d-none" value="<?= $diamond_shape; ?>" data-value="<?= $diamond_shape; ?>" />
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".diamond-spread"><?= $diamond_spread; ?></span>
                                                        <input type="text" name="diamond-spread" data-colname="diamond_spread" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control diamond-spread editable-input d-none" value="<?= $diamond_spread; ?>" data-value="<?= $diamond_spread; ?>" />
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".carat-weight"><?= $carat_weight; ?></span>
                                                        <input type="text" name="carat-weight" data-colname="carat_weight" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control carat-weight editable-input d-none" value="<?= $carat_weight; ?>" data-value="<?= $carat_weight; ?>" />
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".metal-color"><?= $metal_color; ?></span>
                                                        <input type="text" name="metal-color" data-colname="metal_color" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control metal-color editable-input d-none" value="<?= $metal_color; ?>" data-value="<?= $metal_color; ?>" />
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".media-type"><?= $media_type; ?></span>
                                                        <input type="text" name="media-type" data-colname="media_type" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control media-type editable-input d-none" value="<?= $media_type; ?>" data-value="<?= $media_type; ?>" />
                                                    </td>
                                                    <td>
                                                        <span class="editable-content" data-target=".media-sequence"><?= $sequence; ?></span>
                                                        <input type="text" name="media-sequence" data-colname="sequence" data-tablename="product_gallery" data-id="<?= $media_id; ?>" class="form-control media-sequence editable-input d-none" value="<?= $sequence; ?>" data-value="<?= $sequence; ?>" />
                                                    </td>
                                                    <td>
                                                        <select name="status" class="form-control" onchange="handleChangeStatus(event, 'product_gallery', <?= $media_id; ?>)">
                                                            <option value="active" <?= $is_active ? 'selected' : ''; ?>>Active</option>
                                                            <option value="block" <?= !$is_active ? 'selected' : ''; ?>>Block</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <a class="cursor-pointer" data-id="<?= $media->id; ?>" style="color: red;" onclick="handleDataPermanentDeletion(event, 'product_gallery', '<?= $media_id; ?>', '<?= $parent_element_id; ?>');">
                                                            <i class="fa fa-trash" data-id="<?= $media->id; ?>" aria-hidden="true"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php }
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!empty($media_arr)) { ?>
            <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 15px; margin-bottom: 20px;">
                <?php echo $this->pagination->create_links(); ?>
            </div>
        <?php } ?>
    </div>
</div>

<style>
    .error-div,
    .reload-btn {
        display: none;
    }
</style>
<script>
    const baseUrl = '<?= base_url(); ?>';
    const currentOffsetValue = '<?= $this->uri->segment(3); ?>';
    const redirectPath = 'media';
</script>
<script src="<?= base_url('assets/master/js/common-filter-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script>
    let media_arr = [];

    const editableContent = $(".editable-content"),
        editableInputs = $(".editable-input");

    editableContent.on('dblclick', handleEditableContent);
    editableInputs.on('blur', handleEditableContentChange);

    $("[name='selection']").change(function() {
        const selected = $(this).prop('checked');
        $("input[name='product-selection']").prop('checked', selected);
    });

    $("#main-searching-form").on('submit', function(e) {
        handleMainSearch(e, $(this), 'media');
    });
</script>

<?php
$this->load->view('master/common/footer');
?>