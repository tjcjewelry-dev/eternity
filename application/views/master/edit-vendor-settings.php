<?php
$this->load->view('master/common/header');
$this->load->view('master/common/loader');

$conversion_options = ['yes' => 1, 'no' => 0];

?>

<div class="page-wrapper" style="margin-left: 0;">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('master/domainmaster'); ?>">Domain Master</a></li>
                        <li class="breadcrumb-item active">Settings : <span class="text-capitalize"><?= $vendor_details->username; ?></span></li>
                    </ul>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-sm-12">
                    <div class="card card-table">
                        <div class="card-header">
                            <h2>Vendor Settings</h2>
                        </div>
                        <div class="card-body px-3 py-3">
                            <form id="change-color-form" class="row" action="<?= base_url("master/edit_settings_operations/{$vendor_details->id}"); ?>" style="width: 100%; max-width: 400px;" method="post">
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="sender-mail">Sender Mail</label>
                                        <input type="email" name="sender-mail" id="sender-mail" class="form-control" value="<?= $vendor_details->sendermail; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="receiver-mail">Receiver Mail</label>
                                        <input type="email" name="receiver-mail" id="receiver-mail" class="form-control" value="<?= $vendor_details->receivermail; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="gold-base">Gold Base</label>
                                        <input type="text" name="gold-base" id="gold-base" class="form-control" value="<?= $vendor_details->gold_base; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="gold-base">Platinum Base</label>
                                        <input type="text" name="platinum-base" id="platinum-base" class="form-control" value="<?= $vendor_details->platinum_base; ?>" required />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="fix-conversion-rates">Fix Conversion Rates</label>
                                        <select type="radio" name="fix-conversion-rates" id="fix-conversion-rates" class="form-control" required>
                                            <?php foreach ($conversion_options as $option => $opt_value) { ?>
                                                <option class="text-capitalize" value="<?= $option; ?>" <?= ($opt_value == $vendor_details->isfixed_conversion) ? 'selected' : ''; ?>><?= $option; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="base-permission-selection">Gold/Platinum Base Update Permission</label>
                                        <select name="base-permission" id="base-permission-selection" class="form-control" required>
                                            <option value="no" <?= $vendor_details->is_base_activation_permitted == 0 ? 'selected' : ''; ?>>Denied</option>
                                            <option value="yes" <?= $vendor_details->is_base_activation_permitted == 1 ? 'selected' : ''; ?>>Approved</option>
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
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    const fixedRatesFieldsWrapper = $(".fixed-rates-fields-wrapper");

    const startConversionSelection = '<?= $vendor_details->isfixed_conversion; ?>' == 1,
        usdToEuro = '<?= $vendor_details->usd_to_euro; ?>',
        euroToUsd = '<?= $vendor_details->euro_to_usd; ?>';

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