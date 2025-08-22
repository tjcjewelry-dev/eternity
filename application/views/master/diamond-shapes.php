<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row mb-3">
                <div class="col-sm-10">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Diamond Shapes</li>
                    </ul>
                </div>

                <div class="col-sm-2">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a data-bs-toggle="modal" href="#add-shapes" class="btn btn-sm bg-success-light me-2">
                                <i class="fa fa-pencil"></i> New
                            </a>
                        </li>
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
                                            <td>Sr</td>
                                            <td>Image</td>
                                            <td>Type</td>
                                            <td>Sequence</td>
                                            <td>Status</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($diamondShapes)) {
                                            $currentOffset = trim($this->uri->segment(3));
                                            $i = empty($currentOffset) ? 0 : $currentOffset;
                                            foreach ($diamondShapes as $shape) {
                                                $i++;
                                        ?>
                                                <tr>
                                                    <td><?= $i; ?></td>
                                                    <td><img width="100" style="object-fit: cover;" src="<?= base_url(); ?>assets/demo/images/shapes/<?= $shape->image; ?>" alt="<?= $shape->shapetype; ?>" /></td>
                                                    <td><?= $shape->shapetype; ?></td>
                                                    <td><?= $shape->sequence; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($shape->status == '1') {
                                                            echo "<span class='badge rounded-pill bg-success inv-badge'>Active</span>";
                                                        } else {
                                                            echo "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="#edit-shapes" data-bs-toggle="modal" class="sp-edit-btn" data-name="<?= $shape->shapetype; ?>" data-id="<?= $shape->id; ?>">
                                                            <i class="fa fa-edit"></i> &nbsp;
                                                        </a>
                                                        <?php if ($shape->status == '1') { ?>
                                                            <a href="#" data-id="<?= $shape->id; ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'diamondshape', 'id', 'status');">
                                                                <i class="fa fa-ban" data-id="<?= $shape->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="#" data-id="<?= $shape->id; ?>" title="un-block" onclick="unBlockStatus(event, 'diamondshape', 'id', 'status');">
                                                                <i class="fa fa-ban" data-id="<?= $shape->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } ?> &nbsp;
                                                        <a href="#" data-id="<?= $shape->id; ?>" title="Delete Permanently - <?= $shape->shapetype; ?>" style="color: red;" onclick="handlePermanentDeletion(event, 'diamondshape', 'id');">
                                                                <i class="fa fa-trash" data-id="<?= $shape->id; ?>" aria-hidden="true"></i>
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
                    <?php if (!empty($diamondShapes)) { ?>
                        <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 10px;">
                            <?php echo $this->pagination->create_links(); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-shapes" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Shape</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" class="add-shape-form">
                    <div class="row form-row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Type</label>
                                <input type="text" name="type" class="form-control" required />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Sequence</label>
                                <input type="text" name="sequence" class="form-control" placeholder="Enter a positive number.." required />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="file" class="form-control" required />
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-shapes" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Shape</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" class="edit-shape-form">
                    <div class="row form-row">
                        <input type="hidden" name="id" id="edit-id-holder" />
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Type</label>
                                <input type="text" name="type" class="form-control" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Sequence</label>
                                <input type="text" name="sequence" class="form-control" placeholder="Enter a positive number.." />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="file" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Edit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$this->load->view('master/common/footer');
?>

<script>
    $(document).ready(() => {
        $("#diamond-shapes-tab").addClass('active');
    });
</script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script>
    const ajaxSettings = {
        processData: false,
        cache: false,
        contentType: false
    }

    const baseUrl = '<?= base_url(); ?>';

    $(".sp-edit-btn").click(function(e) {
        e.preventDefault();

        const id = $(this).attr('data-id');
        const name = $(this).attr('data-name');
        const idHolderField = $("#edit-id-holder");

        idHolderField.val(id);
        $(".edit-shape-form [name='type']").val(name);
    });

    $(".add-shape-form").submit((e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        $.ajax({
            type: 'POST',
            data: formData,
            url: '<?= base_url(); ?>master/addDiamond_ShapeAndSpread/diamondshape/shapetype/shapes',
            ...ajaxSettings,
            success: (res) => {
                if (res == 'success') location.reload();
                showAlert('danger', res);
            }
        });
    });

    $(".edit-shape-form").submit((e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        $.ajax({
            type: 'POST',
            data: formData,
            url: '<?= base_url(); ?>master/edit_diamond_shapes',
            ...ajaxSettings,
            success: (res) => {
                if (res == 'success') {
                    location.reload();
                    return;
                }
                showAlert('danger', res);
            }
        });
    });

    $("#main-searching-form").on('submit', function(e) {
        handleMainSearch(e, $(this), 'diamondshapes');
    });
</script>