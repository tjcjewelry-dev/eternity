<?php
$this->load->view('master/common/header');
$this->load->view('master/common/delete');
$this->load->view('master/common/loader');
$conversion_options = ['yes' => 1, 'no' => 0];
?>

<div class="page-wrapper" style="margin-left: 0;">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">Settings : <span class="text-capitalize"><?= $domainDetails->username; ?></span></li>
                    </ul>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-sm-12">
                    <div class="card card-table">
                        <div class="card-header">
                            <h2>Website Color</h2>
                        </div>
                        <div class="card-body px-3 py-3">
                            <form id="change-color-form" class="row" action="#" style="width: 100%; max-width: 400px;">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="web-color">Website Color</label>
                                        <input type="text" name="webcolor" id="web-color" class="form-control" value="<?= $domainDetails->webcolor; ?>" placeholder="type or generate from below.." required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="generate-color">Generate Color</label>
                                        <input type="color" id="generate-color" class="form-control" data-default-color="#0c6efd40" />
                                        <button type="button" id="color-generator-btn" class="btn btn-outline-success mt-2">Generate</button>
                                        <button type="button" id="default-color-generator-btn" class="btn btn-outline-secondary mt-2" style="margin-left: 10px;">Select Default</button>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Change Color" />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card card-table">
                        <div class="card-header">
                            <h2>Currency</h2>
                        </div>
                        <div class="card-body px-3 py-3">
                            <form id="change-currency" class="row" action="#" style="width: 100%; max-width: 400px;">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Currency</label>
                                        <input class="form-control" type="text" value="<?= $domainDetails->currency; ?>" disabled />
                                    </div>
                                </div>
                                <?php if ($_SESSION['log_role'] != '1') { ?>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="web-currency">Change to: </label>
                                            <select type="text" name="currency" id="web-currency" class="form-control" required>
                                                <option value="USD" <?php if ($domainDetails->currency == 'USD') echo 'disabled'; ?>>US Dollar (USD)</option>
                                                <option value="EUR" <?php if ($domainDetails->currency == 'EUR') echo 'disabled'; ?>>Euro (EUR)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <input type="submit" id="currency-upd-btn" class="btn btn-primary" value="Change Currency" />
                                        </div>
                                    </div>
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                    <div id="profile-settings" class="card card-table">
                        <div class="card-header">
                            <h2>Profile Settings</h2>
                        </div>
                        <div class="card-body px-3 py-3">
                            <form id="change-color-form" class="row" action="<?= base_url("master/edit_settings_operations/{$domainDetails->id}/settings"); ?>" style="width: 100%; max-width: 400px;" method="post">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="sender-mail">Sender Mail</label>
                                        <input type="email" name="sender-mail" id="sender-mail" class="form-control" value="<?= $domainDetails->sendermail; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="receiver-mail">Receiver Mail</label>
                                        <input type="email" name="receiver-mail" id="receiver-mail" class="form-control" value="<?= $domainDetails->receivermail; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="fix-conversion-rates">Fix Conversion Rates</label>
                                        <select type="radio" name="fix-conversion-rates" id="fix-conversion-rates" class="form-control" required>
                                            <?php foreach ($conversion_options as $option => $opt_value) { ?>
                                                <option class="text-capitalize" value="<?= $option; ?>" <?= ($opt_value == $domainDetails->isfixed_conversion) ? 'selected' : ''; ?>><?= $option; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="fixed-rates-fields-wrapper"></div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Edit" />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php if ($_SESSION['log_role'] != '1') { ?>
                        <div class="card card-table">
                            <div class="card-header">
                                <h2>Languages</h2>
                            </div>
                            <div class="card-body px-3 py-3">
                                <form id="update-languages" class="row" action="#" style="width: 100%; max-width: 400px;">
                                    <?php
                                    if ($_SESSION['log_role'] != '1') {
                                        $languagesCodes = array("fr" => "French", "it" => "Italian", "es" => "Spanish", "de" => "German", "nl" => "Dutch", "pl" => "Polish", "ru" => "Russian");
                                    ?>
                                        <div class="col-12 col-sm-12">
                                            <?php if (!empty($domainDetails->languages)) { ?>
                                                <ul class="selected-languages">
                                                    <?php
                                                    $languagesArr = explode(',', $domainDetails->languages);
                                                    if (!empty($languagesArr) && sizeof($languagesArr) > 0) {
                                                        foreach ($languagesArr as $langCode) {
                                                    ?>
                                                            <li><?= $languagesCodes[$langCode]; ?></li>
                                                    <?php }
                                                    } ?>
                                                </ul>
                                            <?php } ?>
                                            <div class="form-group">
                                                <label for="languages">Change to: </label>
                                                <select type="text" name="languages" id="languages" class="form-control" required multiple>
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
                                                <input type="submit" class="btn btn-primary" value="Change Languages" />
                                            </div>
                                        </div>
                                    <?php } ?>
                                </form>
                            </div>
                        </div>
                        <?php if($domainDetails->is_base_activation_permitted==1) { ?>
                        <div class="card card-table">
                            <div class="card-header">
                                <h2>Gold/Platinum Base</h2>
                            </div>
                            <div class="card-body px-3 py-3">
                                <form id="update-vnd-bases" class="row" action="<?= base_url('master/edit_vendor_gl_pl_bases') ?>" method="post" style="width: 100%; max-width: 400px;">
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Gold Base</label>
                                            <input class="form-control" name="gold-base" type="text" value="<?= $domainDetails->gold_base; ?>" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Platinum Base</label>
                                            <input class="form-control" name="platinum-base" type="text" value="<?= $domainDetails->platinum_base; ?>" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <input type="submit" id="upd-vnd-bases-btn" class="btn btn-primary" value="Update" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php } ?>
                    <?php } ?>
                    <!--
                    <div class="card card-table">
                        <div class="card-header">
                            <h2>Mail Script File Url</h2>
                        </div>
                        <div class="card-body px-3 py-3">
                            <form id="update-mail-file-url" class="row" action="#" style="width: 100%;">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label></label>
                                        <input class="form-control" type="text" value="<?= $domainDetails->mailfileurl; ?>" disabled />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Change Url</label>
                                        <input class="form-control" type="text" name="newurl" />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Change URL" />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    -->
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    const webColorField = $("[name='webcolor']");

    $("#color-generator-btn").click(() => {
        const colorVal = $("#generate-color").val().trim();
        webColorField.val(colorVal);
    });

    $("#default-color-generator-btn").click(() => {
        const defaultColorVal = $("#generate-color").attr('data-default-color').trim();
        webColorField.val(defaultColorVal);
    });

    $("#change-color-form").submit((e) => {
        e.preventDefault();

        const formData = new FormData(e.target);

        if (!CSS.supports('color', formData.get('webcolor'))) {
            showAlert('danger', 'Color is invalid!');
            return;
        }

        if (confirm("Are you sure? Wan't to change your website color??")) {
            $.ajax({
                type: 'POST',
                processData: false,
                contentType: false,
                url: '<?= base_url(); ?>master/editWebColor',
                data: formData,
                success: (res) => {
                    if (res == 'success') {
                        showAlert('success', 'Successfully updated the color..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    });

    $("#update-mail-file-url").submit((e) => {
            e.preventDefault();

            const formData = new FormData(e.target);

            $.ajax({
                method: 'POST',
                processData: false,
                url: '<?= base_url(); ?>master/update_mail_file_url',
                contentType: false,
                data: formData,
                success: (res) => {
                    if (res == 'success') {
                        showAlert('success', 'Successfully updated the url..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        });
</script>

<script>
    const fixedRatesFieldsWrapper = $(".fixed-rates-fields-wrapper");

    const startConversionSelection = '<?= $domainDetails->isfixed_conversion; ?>' == 1,
        usdToEuro = '<?= $domainDetails->usd_to_euro; ?>',
        euroToUsd = '<?= $domainDetails->euro_to_usd; ?>';

    const validateStringContainsOnlyNumbers = (value) => {
        const pattern1 = /[\'`\\^/£$%&*()!}{@\]#~?>\[<>,\"|=_+¬-]/;
        const pattern2 = /[a-zA-Z]/;
        return pattern1.test(value) || pattern2.test(value);
    };

    function conversionRatesInputRules(e) {

        const validKeys = ["Backspace", "Enter", "Tab"];
        if (validKeys.indexOf(e.key) >= 0) return;

        const rateValue =
            e.target.value.substring(0, e.target.selectionStart) +
            e.key +
            e.target.value.substring(e.target.selectionEnd).trim();

        if (rateValue.length > 10) e.preventDefault();
        e.which === 32 && e.preventDefault();

        const numFlag = validateStringContainsOnlyNumbers(rateValue);
        numFlag && e.preventDefault();

    }

    function addConversionField(fieldsData = [], isRequired = true) {
        if (!fieldsData || fieldsData.length == 0) return;
        let fieldsHtml = '';
        fieldsData?.map((field, ind) => {
            const {
                label,
                attributes,
                value
            } = field;
            fieldsHtml += `
                <div class="col-12 col-sm-12 fixed-conversion-rate-input-container">
                    <div class="form-group">
                        <label for="${attributes?.id ?? `conv-rate-${ind+1}`}">${label}</label>
                        <input type="text" name="${attributes?.name}" id="${attributes?.id ?? `conv-rate-${ind+1}`}" class="form-control" value="${value ?? ''}" ${isRequired ? 'required' : ''} />
                    </div>
                </div>
            `;
        });
        fixedRatesFieldsWrapper.append(fieldsHtml);

        $(".fixed-conversion-rate-input-container")?.off('keydown', conversionRatesInputRules);
        $(".fixed-conversion-rate-input-container")?.on('keydown', conversionRatesInputRules);
    }

    startConversionSelection && addConversionField([{
        label: 'Usd to Euro',
        value: usdToEuro,
        attributes: {
            id: 'usd-to-euro-inp',
            name: 'usd-to-euro'
        }
    }, {
        label: 'Euro to Usd',
        value: euroToUsd,
        attributes: {
            id: 'euro-to-usd-inp',
            name: 'euro-to-usd'
        }
    }]);

    $("#fix-conversion-rates").on('change', function(e) {
        const currentVal = $(this).val()?.trim()?.toLowerCase();
        if (currentVal == 'yes') {
            addConversionField([{
                label: 'Usd to Euro',
                value: usdToEuro,
                attributes: {
                    id: 'usd-to-euro-inp',
                    name: 'usd-to-euro'
                }
            }, {
                label: 'Euro to Usd',
                value: euroToUsd,
                attributes: {
                    id: 'euro-to-usd-inp',
                    name: 'euro-to-usd'
                }
            }]);
            return;
        }

        $(".fixed-conversion-rate-input-container")?.off('keydown', conversionRatesInputRules);
        $(".fixed-conversion-rate-input-container")?.remove();
    });
</script>

<?php if ($_SESSION['log_role'] != '1') { ?>
    <script>
        const updBtn = $("#currency-upd-btn");
        let selectedLanguagesCode = [];

        $("#change-currency").submit((e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            if (confirm("Are you sure? You wan't to change your currency??")) {
                updBtn.hide();
                showLoader();
                $.ajax({
                    method: 'POST',
                    processData: false,
                    url: '<?= base_url(); ?>master/changeUserCurrency',
                    contentType: false,
                    data: formData,
                    success: (res) => {
                        removeLoader();
                        updBtn.show();

                        if (res == 'success') {
                            showAlert('success', 'Successfully changed the currency..');
                            setTimeout(() => location.reload(), 1500);
                            return;
                        }

                        showAlert('danger', res);
                    }
                });
            }
        });

        $("[name='languages']").change(function() {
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

        $("#update-languages").submit((e) => {
            e.preventDefault();

            const formData = new FormData();
            formData.append('languages', selectedLanguagesCode.join(','));

            $.ajax({
                method: 'POST',
                processData: false,
                url: '<?= base_url(); ?>master/update_languages',
                contentType: false,
                data: formData,
                success: (res) => {
                    if (res == 'success') {
                        showAlert('success', 'Successfully updated the languages..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        });
    </script>
<?php } ?>

<?php
$this->load->view('master/common/footer');
?>