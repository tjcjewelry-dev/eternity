<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
$this->load->view('master/common/loader');
?>

<link rel="stylesheet" href="<?= base_url('assets/master/css/pages/media-upload.css'); ?>" />

<div class="page-wrapper">
    <div class="container">
        <div id="drag-area" class="mx-auto rounded-2 my-5">
            <div class="mb-2"><i class="fa fa-upload fs-1" aria-hidden="true"></i></div>
            <label for="upload-files-inp" class="fw-bold select-files-label">Select files</label> or drag them here..
            <input type="file" name="media" class="d-none" id="upload-files-inp" accept=".jpg,.jpeg,.png,.mp4,.webp,.gif" multiple hidden />
        </div>
        <ul class="list-group list-group-flush results-wrapper"></ul>
    </div>
</div>

<script>
    const BASE_URL = '<?= base_url() ?>';
    $("#media-tab").addClass('active');
</script>
<script src="<?= base_url('assets/master/js/pages/upload-media.js'); ?>"></script>
<?php
$this->load->view('master/common/footer');
?>