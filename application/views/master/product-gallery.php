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
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url("master/products"); ?>">Products</a></li>
                        <li class="breadcrumb-item">Product Gallery</li>
                    </ul>
                </div>
                <?php
                if ($_SESSION['log_role'] == '1') {
                ?>
                    <div class="col-sm-2">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a data-bs-toggle="modal" href="#add-product" class="btn btn-sm bg-success-light me-2">
                                    <i class="fa fa-pencil"></i> New
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php } ?>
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
                                            <th class="tabletitle" width="100">Media</th>
                                            <th class="tabletitle" width="100">Metal Color</th>
                                            <th class="tabletitle" width="100">Source Type</th>
                                            <th class="tabletitle" width="100">Sequence</th>
                                            <th class="tabletitle" width="100">Status</th>
                                            <?php if ($_SESSION['log_role'] == '1') { ?>
                                                <th class="tabletitle" width="100">Action</th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        foreach ($products as $product) {
                                            $i++;
                                        ?>
                                            <tr>
                                                <td><?= $i; ?></td>
                                                <td>
                                                    <?php
                                                    if (strtolower($product->sourcetype) == 'image') {
                                                    ?>
                                                        <img src="<?= base_url(); ?>assets/demo/images/products/images/<?= $product->image; ?>" width="100" height="100" alt="<?= $product->image; ?>" />
                                                    <?php } else { ?>
                                                        <video src="<?= base_url(); ?>assets/demo/images/products/videos/<?= $product->image; ?>" width="150" height="200" autoplay muted loop>Your browser doesn't support video element</video>
                                                    <?php } ?>
                                                </td>
                                                <td><?= $product->metalcolor; ?></td>
                                                <td><?= $product->sourcetype; ?></td>
                                                <td><?= $product->sequence; ?></td>
                                                <td>
                                                    <?php
                                                    if ($product->status == '1') {
                                                        echo "<span class='badge rounded-pill bg-success inv-badge'>Active</span>";
                                                    } else {
                                                        echo "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                    }
                                                    ?>
                                                </td>
                                                <?php if ($_SESSION['log_role'] == '1') { ?>
                                                    <td>
                                                        <a href="#edit-gallery-sequence" data-bs-toggle="modal" class="edit-btn" data-color-name="<?= $product->metalcolor; ?>" data-sequence="<?= $product->sequence; ?>" data-id="<?= $product->id; ?>"><i class="fa fa-edit"></i></a> &nbsp;
                                                        <?php if ($product->status == '1') { ?>
                                                            <a href="#" data-id="<?= $product->id; ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'productgallary', 'id', 'status');">
                                                                <i class="fa fa-ban" data-id="<?= $product->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="#" data-id="<?= $product->id; ?>" title="un-block" onclick="unBlockStatus(event, 'productgallary', 'id', 'status');">
                                                                <i class="fa fa-ban" data-id="<?= $product->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } ?> &nbsp;
                                                        <a href="#" data-id="<?= $product->id; ?>" title="Delete Permanently - <?= $product->image; ?>" style="color: red;" onclick="handlePermanentDeletion(event, 'productgallary', 'id');">
                                                            <i class="fa fa-trash" data-id="<?= $product->id; ?>" aria-hidden="true"></i>
                                                        </a>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($_SESSION['log_role'] == '1') { ?>

    <div class="modal fade" id="edit-gallery-sequence" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Metal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" id="edit-gallery-form">
                        <div class="row form-row">
                            <input type="hidden" name="id" id="edit-id-holder" />
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label>Metal Color</label>
                                    <input type="text" name="metalcolor" class="form-control" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label>Sequence</label>
                                    <input type="text" name="sequence" class="form-control" placeholder="Enter a positive number.." />
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="add-product" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" class="add-domain-form">
                        <div class="row form-row">

                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label>Username Name</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label>Domain Name</label>
                                    <input type="text" name="domainname" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label>Want to Activate?</label>
                                    <select class="form-control" name="activate">
                                        <option value="0">Deactive it</option>
                                        <option value="1">Active it</option>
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

    <script>
        $(".edit-btn").click(function(e) {
            e.preventDefault();

            const id = $(this).attr('data-id');
            const color = $(this).attr('data-color-name');
            const sequence = $(this).attr('data-sequence');
            
            $("#edit-gallery-form #edit-id-holder").val(id);
            $("#edit-gallery-form [name='metalcolor']").val(color.trim());
            $("#edit-gallery-form [name='sequence']").val(sequence.trim());
        });

        $("#edit-gallery-form").submit((e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            $.ajax({
                method: 'POST',
                url: '<?= base_url(); ?>master/edit_gallery_details/',
                processData: false,
                data: formData,
                contentType: false,
                success: (res) => {
                    if(res === 'success') {
                        showAlert('success', 'Successfully updated details...');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        });
    </script>
<?php } ?>

<script>
    const baseUrl = '<?= base_url(); ?>';
</script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script>
    $("#main-searching-form").on('submit', function(e) {
        handleMainSearch(e, $(this), 'product_gallery/<?= $this->uri->segment(3); ?>');
    });
</script>
<?php
$this->load->view('master/common/footer');
?>