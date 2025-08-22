<?php
$this->load->view('master/common/header');
$this->load->view('master/common/loader');
?>

<div class="page-wrapper" style="margin-left: 0;">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">Profile</li>
                    </ul>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-sm-12">
                    <div class="card card-table">
                        <div class="card-header" style="display: flex; align-items: center; justify-content: space-between;">
                            <h2 style="margin: 0;">Vendor Profile</h2>
                            <a href="<?= base_url('master/save_file/' . $_SESSION['log_scriptfile']); ?>" class="btn btn-primary">Download your script file</a>
                        </div>
                        <div class="card-body px-3 py-3">
                            <form id="change-vendor-details" class="row" action="#" style="width: 100%; max-width: 400px;">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="text" name="username" id="username" class="form-control" value="<?= $_SESSION['log_username']; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="domain-name">Domain Name</label>
                                        <input type="text" name="domainname" id="domain-name" class="form-control" value="<?= $_SESSION['log_domainname']; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="domain-key">Domain Key</label>
                                        <input type="text" name="key" id="domain-key" class="form-control" value="<?= $_SESSION['log_domainkey']; ?>" required />
                                    </div>
                                </div>
                                <?php if($_SESSION['log_role'] != '1') { 
                                    $provider = '';
                                    $providerId = $_SESSION['log_provider'];
                                    $providerId = ($providerId == 0) ? 1 : $providerId;
                                    $provider = $this->db->WHERE('id', $providerId)->get('domainmaster')->row()->domainname;
                                ?>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Provider</label>
                                        <input type="text" class="form-control" value="<?= $provider; ?>" disabled />
                                    </div>
                                </div>
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#change-vendor-details").submit((e) => {
        e.preventDefault();
    });
</script>

<?php
$this->load->view('master/common/footer');
?>