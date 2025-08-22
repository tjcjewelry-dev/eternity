<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-8">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Domain Master</li>
                    </ul>
                </div>

                <div class="col-sm-4">
                    <ul style="list-style: none; display: flex; align-items: center; justify-content: flex-end;">
                        <li>
                            <a data-bs-toggle="modal" href="#edit_invoice_report" class="btn btn-sm bg-success-light me-2">
                                <i class="fa fa-pencil"></i> New
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="row my-4 filters-wrapper">
                <form id="filters-form" action="#">
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="vendor">
                            <option value="0">All VENDORS</option>
                            <option value="1" <?= trim($_GET['vendor']) == 1 ? 'selected' : ''; ?>>super admin</option>
                            <?php if (!empty($domains)) {
                                foreach ($domains as $domain) {
                            ?>
                                    <option value="<?= $domain->id; ?>" <?= trim($_GET['vendor']) == trim($domain->id) ? 'selected' : ''; ?>><?= $domain->domainname; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="currency">
                            <option value="0">All CURRENCIES</option>
                            <option value="USD" <?= strtolower(trim($_GET['currency'])) == 'usd' ? 'selected' : ''; ?>>USD</option>
                            <option value="EUR" <?= strtolower(trim($_GET['currency'])) == 'eur' ? 'selected' : ''; ?>>EUR</option>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="status">
                            <option value="0">All STATUS</option>
                            <option value="activated" <?= strtolower(trim($_GET['status'])) == 'activated' ? 'selected' : ''; ?>>Activated</option>
                            <option value="deactivated" <?= strtolower(trim($_GET['status'])) == 'deactivated' ? 'selected' : ''; ?>>Deactivated</option>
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
                                            <th class="tabletitle">Username</th>
                                            <th class="tabletitle">Password</th>
                                            <th class="tabletitle" width="300">Domain Name</th>
                                            <?php
                                            if ($_SESSION['log_role'] == '1') {
                                                echo '<th class="tabletitle" width="300">Vendor</th>';
                                            }
                                            ?>
                                            <th class="tabletitle" width="300">Products</th>
                                            <th class="tabletitle" width="300">Currency</th>
                                            <th class="tabletitle" width="300">Domain Key</th>
                                            <th class="tabletitle" width="100">Status</th>
                                            <th class="tabletitle" width="100">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $currentOffset = trim($this->uri->segment(3));
                                        $i = empty($currentOffset) ? 0 : $currentOffset;
                                        if ($_SESSION['log_role'] == '1') {
                                            foreach ($domain_master as $rowa) {
                                                $i++;
                                                $cateloguename = strtolower(str_replace(' ', '-', $rowa->cateloguename));
                                        ?>
                                                <tr>
                                                    <td><?= $i; ?></td>
                                                    <td><?= $rowa->username; ?></td>
                                                    <td><?= $rowa->password; ?></td>
                                                    <td><?= $rowa->domainname; ?></td>
                                                    <?php
                                                    if ($_SESSION['log_role'] == '1') {
                                                    ?>
                                                        <td>
                                                            <?php
                                                            if (empty($rowa->vendorid)) {
                                                                echo 'you';
                                                            } else {
                                                                $this->db->SELECT('domainname');
                                                                $this->db->WHERE('id', $rowa->vendorid);
                                                                $domain_data = $this->db->get('domainmaster')->row();
                                                                echo $domain_data->domainname;
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $this->db->SELECT('COUNT(*) AS count');
                                                            $this->db->FROM('domaindata');
                                                            $this->db->WHERE('domainid', $rowa->id);
                                                            $count = $this->db->get()->row();
                                                            echo $count->count;
                                                            ?>
                                                        </td>
                                                        <td><?= $rowa->currency; ?></td>
                                                    <?php } ?>
                                                    <td><?= $rowa->domainkey; ?></td>
                                                    <td>
                                                        <?php
                                                            echo ($rowa->isactivated == '1') ? "<span class='badge rounded-pill bg-success inv-badge'>Active</span>" : "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url(); ?>master/domaindata/<?= $rowa->id; ?>"><i class="fa fa-eye"></i></a> &nbsp;
                                                        <?php
                                                        if ($rowa->scriptfile != '') {
                                                            echo '<a href="' . base_url() . 'master/save_file/' . $rowa->scriptfile . '"><i class="fa fa-cloud-download"></i></a>';
                                                        }
                                                        ?>
                                                        &nbsp;
                                                        <a href="<?= base_url("master/edit_settings/{$rowa->id}"); ?>" data-id="<?= $rowa->id; ?>" title="Settings">
                                                            <i class="fa fa-cog" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                        </a>
                                                        &nbsp;
                                                        <?php if ($rowa->isactivated == '1') { ?>
                                                            <a href="#" data-id="<?= $rowa->id; ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'domainmaster', 'id', 'isactivated');">
                                                                <i class="fa fa-ban" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="#" data-id="<?= $rowa->id; ?>" title="un-block" onclick="unBlockStatus(event, 'domainmaster', 'id', 'isactivated');">
                                                                <i class="fa fa-ban" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        <?php } ?> &nbsp;
                                                        <a href="#" data-id="<?= $rowa->id; ?>" title="Delete Permanently - <?= $rowa->domainname; ?>" style="color: red;" onclick="allProductDeletion(event, '<?= $rowa->id ?>');">
                                                            <i class="fa fa-trash" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            $current_vendor = $_SESSION['log_userid'];
                                            foreach ($domain_master as $rowa) {
                                                if ($rowa->vendorid == $current_vendor) {
                                                    $i++;
                                                    $cateloguename = strtolower(str_replace(' ', '-', $rowa->cateloguename));
                                                ?>
                                                    <tr>
                                                        <td><?= $i; ?></td>
                                                        <td><?= $rowa->username; ?></td>
                                                        <td><?= $rowa->password; ?></td>
                                                        <td><?= $rowa->domainname; ?></td>
                                                        <?php
                                                        if ($_SESSION['log_role'] == '0') {
                                                        ?>
                                                            <td>
                                                                <?php
                                                                $this->db->SELECT('COUNT(*) AS count');
                                                                $this->db->FROM('domaindata');
                                                                $this->db->WHERE('domainid', $rowa->id);
                                                                $count = $this->db->get()->row();
                                                                echo $count->count;
                                                                ?>
                                                            </td>
                                                        <?php } ?>
                                                        <td><?= $rowa->currency; ?></td>
                                                        <td><?= $rowa->domainkey; ?></td>
                                                        <td>
                                                            <?php
                                                            echo ($rowa->isactivated == '1') ? "<span class='badge rounded-pill bg-success inv-badge'>Active</span>" : "<span class='badge rounded-pill bg-danger inv-badge'>Block</span>";
                                                            ?>

                                                        </td>
                                                        <td>
                                                            <a href="<?= base_url(); ?>master/domaindata/<?= $rowa->id; ?>"><i class="fa fa-eye"></i></a> &nbsp;
                                                            <?php
                                                            if ($rowa->scriptfile != '') {
                                                                echo '<a href="' . base_url() . 'master/save_file/' . $rowa->scriptfile . '"><i class="fa fa-cloud-download"></i></a>';
                                                            }
                                                            ?>
                                                            &nbsp;
                                                            <a href="<?= base_url("master/edit_settings/{$rowa->id}"); ?>" data-id="<?= $rowa->id; ?>" title="Settings">
                                                                <i class="fa fa-cog" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                            &nbsp;
                                                            <?php if ($rowa->isactivated == '1') { ?>
                                                                <a href="#" data-id="<?= $rowa->id; ?>" title="block" style="color: tomato;" onclick="blockStatus(event, 'domainmaster', 'id', 'isactivated');">
                                                                    <i class="fa fa-ban" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="#" data-id="<?= $rowa->id; ?>" title="un-block" onclick="unBlockStatus(event, 'domainmaster', 'id', 'isactivated');">
                                                                    <i class="fa fa-ban" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } ?> &nbsp;
                                                            <a href="#" data-id="<?= $rowa->id; ?>" title="Delete Permanently - <?= $rowa->domainname; ?>" style="color: red;" onclick="allProductDeletion(event, '<?= $rowa->id ?>');">
                                                                <i class="fa fa-trash" data-id="<?= $rowa->id; ?>" aria-hidden="true"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                        <?php
                                                }
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($domain_master)) { ?>
                        <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 10px;">
                            <?php echo $this->pagination->create_links(); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit_invoice_report" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Domain</h5>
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
                                <label>Sender Mail</label>
                                <input type="email" name="sendermail" class="form-control" required />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Receiver Mail</label>
                                <input type="email" name="receivermail" class="form-control" required />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Currency?</label>
                                <select class="form-control" name="currency">
                                    <option value="USD">US Doller (USD)</option>
                                    <option value="EUR">EURO (EUR)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Languages</label>
                                <select type="text" name="language" class="form-control" multiple required>
                                    <option value="fr">French</option>
                                    <option value="it">Italian</option>
                                    <option value="es">Spanish</option>
                                    <option value="de">German</option>
                                    <option value="nl">Dutch</option>
                                    <option value="pl">Polish</option>
                                    <option value="ru">Russian</option>
                                </select>
                                <input type="text" id="languages-hub" class="form-control mt-2" placeholder="Selected Languages.." disabled />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Website Color</label>
                                <input type="text" name="webcolor" class="form-control" required placeholder="type or generate from below.." />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Generate Color</label>
                                <input type="color" id="generate-color" class="form-control" data-default-color="#0c6efd40" />
                                <button type="button" id="color-generator-btn" class="btn btn-outline-success mt-2">Generate</button>
                                <button type="button" id="default-color-generator-btn" class="btn btn-outline-secondary mt-2" style="margin-left: 10px;">Select Default</button>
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

<?php
$this->load->view('master/common/footer');
?>

<script>
    const baseUrl = '<?= base_url(); ?>';
    const currentOffsetValue = '<?= $this->uri->segment(3); ?>';
    const redirectPath = 'domainmaster';
</script>
<script src="<?= base_url('assets/master/js/common-filter-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script>
    $("#domainmaster-tab").addClass('active');

    $("#main-searching-form").on('submit', function(e) {
        handleMainSearch(e, $(this), 'domainmaster');
    });
</script>
<script>
    const webColorField = $("[name='webcolor']");
    let selectedLanguagesCode = [];

    $("[name='language']").change(function() {
        const languagesHub = $("#languages-hub");
        const languagesArr = [];
        const selectedLanguages = $(this).val();

        selectedLanguagesCode = []
        languagesHub.val('');

        selectedLanguages.forEach(languageCode => {
            const option = $(`option[value='${languageCode}']`);
            if (option) {
                selectedLanguagesCode.push(languageCode);
                languagesArr.push(option.text());
            }
        });
        if (languagesArr.length > 0) languagesHub.val(languagesArr.join(", "));
    });

    $(".add-domain-form").submit(function(e) {
        e.preventDefault();

        const formData = new FormData(e.target);

        const domainname = formData.get('domainname').trim().toLowerCase();
        const currency = formData.get('currency').trim();
        const webcolor = formData.get('webcolor').trim();
        const sendermail = formData.get('sendermail').trim();
        const receivermail = formData.get('receivermail').trim();
        const languages = selectedLanguagesCode.join(',');

        const newDate = new Date();
        const month = newDate.getMonth() + 1;
        const date = newDate.getDate();
        const currentDate_str = newDate.getFullYear() + "-" + ((month < 10) ? `0${month}` : month) + '-' + ((date < 10) ? `0${date}` : date);

        const combination = domainname + '|' + currentDate_str;

        let domainkey = CryptoJS.SHA256(combination);
        domainkey = domainkey.toString(CryptoJS.enc.Base64);

        const data = {
            data: {
                username: formData.get('username').trim(),
                password: formData.get('password').trim(),
                domainname,
                domainkey,
                sendermail,
                receivermail,
                currency,
                webcolor,
                languages,
                isactivated: formData.get('activate').trim()
            }
        }

        $.post("<?= base_url(); ?>master/adddomian", data).then(res => {
            if (res == 'success') {
                location.reload();
            } else {
                showAlert('danger', res);
            }
        });
    });

    $("#color-generator-btn").click(() => {
        const colorVal = $("#generate-color").val().trim();
        webColorField.val(colorVal);
    });

    $("#default-color-generator-btn").click(() => {
        const defaultColorVal = $("#generate-color").attr('data-default-color').trim();
        webColorField.val(defaultColorVal);
    });

    function allProductDeletion(e, id) {
        e.preventDefault();

        if (confirm('Are you sure? Wan\'t to permanently delete this domain??')) {
            const formData = new FormData();
            formData.append('domainId', id.trim());

            $.ajax({
                method: 'POST',
                processData: false,
                url: '<?= base_url(); ?>master/delete_domain/',
                data: formData,
                contentType: false,
                success: (res) => {
                    if (res === 'success') {
                        showAlert('success', 'Successfully deleted!');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    }
</script>