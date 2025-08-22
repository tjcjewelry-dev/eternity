<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-10">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Metal Colors</li>
                    </ul>
                </div>
                <div class="col-sm-2">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a data-bs-toggle="modal" href="#add-color" class="btn btn-sm bg-success-light me-2">
                                <i class="fa fa-pencil"></i>New
                            </a>
                        </li>
                    </ul>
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
                                                <td>Name</td>
                                                <td>Color Block</td>
                                                <td>Sequence</td>
                                                <td>Status</td>
                                                <td>Action</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!empty($metalColors)) {
                                                $i = 0;
                                                foreach ($metalColors as $color) {
                                                    $i++;
                                            ?>
                                                    <tr>
                                                        <td><?= $i; ?></td>
                                                        <td><?= $color->colorname; ?></td>
                                                        <td>
                                                            <div style="width: 50px; height: 50px; border-radius: 50%; background-color: <?= $color->circlecolor; ?>;"></div>
                                                        </td>
                                                        <td><?= $color->sequence; ?></td>
                                                        <td>
                                                            <?php
                                                            if ($color->status == '1') {
                                                                echo "<span class='badge rounded-pill bg-success inv-badge'>Active</span>";
                                                            } else {
                                                                echo "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <a href="#edit-color" data-bs-toggle="modal" class="sp-edit-btn" data-name="<?= $color->colorname; ?>" data-id="<?= $color->id; ?>">
                                                                <i class="fa fa-edit"></i> &nbsp;
                                                            </a>
                                                            <?php if ($color->status == '1') { ?>
                                                                <a href="#" data-id="<?= $color->id; ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'metalcolor', 'id', 'status');">
                                                                    <i class="fa fa-ban" data-id="<?= $color->id; ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="#" data-id="<?= $color->id; ?>" title="un-block" onclick="unBlockStatus(event, 'metalcolor', 'id', 'status');">
                                                                    <i class="fa fa-ban" data-id="<?= $color->id; ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } ?> &nbsp;
                                                            <a href="#" data-id="<?= $color->id; ?>" title="Delete Permanently - <?= $color->colorname; ?>" style="color: red;" onclick="handlePermanentDeletion(event, 'metalcolor', 'id');">
                                                                <i class="fa fa-trash" data-id="<?= $color->id; ?>" aria-hidden="true"></i>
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
        </div>
    </div>
</div>

<div class="modal fade" id="add-color" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Metal Color </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" class="add-color-form">
                    <div class="row form-row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Color</label>
                                <input type="text" name="color" class="form-control" required />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 color-div" style="display: flex; align-items: center; gap: 15px;">
                            <label for="color-inp">Select Color:</label>
                            <input class="form-control" style="width: 80px;" type="color" id="color-inp" />
                            <button type="button" class="btn btn-outline-secondary" id="select-metal-color">Select</button>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Sequence</label>
                                <input type="text" name="sequence" class="form-control" placeholder="Enter a positive number.." required />
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-color" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Metal Color </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" class="edit-color-form">
                    <div class="row form-row">
                        <input type="hidden" name="id" id="edit-id-holder" />
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Color</label>
                                <input type="text" name="color" class="form-control" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 color-div" style="display: flex; align-items: center; gap: 15px;">
                            <label for="edit-color-inp">Select Color:</label>
                            <input class="form-control" style="width: 80px;" type="color" id="edit-color-inp" />
                            <button type="button" class="btn btn-outline-secondary" id="select-edit-metal-color">Select</button>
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

<?php
$this->load->view('master/common/footer');
?>

<script>
    $(document).ready(() => {
        $("#metal-colors-tab").addClass('active');
    });
</script>

<script>
    $("#select-metal-color").click(() => {
        const colorVal = $("#color-inp").val();
        $(".add-color-form [name='color']").val(colorVal);
    });

    $("#select-edit-metal-color").click(() => {
        const colorVal = $("#edit-color-inp").val();
        $(".edit-color-form [name='color']").val(colorVal);
    });

    $(".sp-edit-btn").click(function(e) {
        e.preventDefault();

        const id = $(this).attr('data-id');
        const name = $(this).attr('data-name');
        const idHolderField = $("#edit-id-holder");

        idHolderField.val(id);
        $(".edit-color-form [name='name']").val(name);
    });

    const ajaxSettings = {
        processData: false,
        cache: false,
        contentType: false
    }

    $(".add-color-form").submit((e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        $.ajax({
            type: 'POST',
            data: formData,
            url: '<?= base_url(); ?>master/addMetalColor/',
            ...ajaxSettings,
            success: (res) => {
                if (res == 'success') location.reload();
                showAlert('danger', res);
            }
        });
    });

    $(".edit-color-form").submit((e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        $.ajax({
            type: 'POST',
            data: formData,
            url: '<?= base_url(); ?>master/edit_metal_color',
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
</script>