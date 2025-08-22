// let products_arr = [];

$("[name='selectAll']").change(function () {
    const isChecked = $(this).prop('checked');
    $(`[name='${SELECTION_HANDLER}']`).prop('checked', isChecked);
});

$("#update-price").click(function () {
    if ($(`[name='${SELECTION_HANDLER}']:checked`).length === 0 && $("[name='selection-ev']:checked")?.length === 0) {
        showAlert('danger', 'Please select products to update!');
        return;
    }

    if ($("[name='selection-ev']:checked")?.length > 0) products_arr = allIds;
    else {
        $(`[name='${SELECTION_HANDLER}']:checked`).each((i, elem) => {
            products_arr.push({ id: elem.value });
        });
    }

    $("#update-price-modal").modal('show');
});

$("#round-off-price").click(function () {
    if (($(`[name='${SELECTION_HANDLER}']:checked`)?.length === 0) && ($("[name='selection-ev']:checked")?.length === 0)) {
        showAlert('danger', 'Please select products to round off their price!');
        return;
    }

    if (confirm('Are you sure? Want to round of the price??')) {
        let updProducts = [];
        if($("[name='selection-ev']:checked")?.length >= 1) {
            updProducts = allIds;
        } else {
            $(`[name='${SELECTION_HANDLER}']:checked`).each((i, elem) => {
                updProducts?.push({ id: elem.value.trim() })
            });
        }
        
        showLoader();
        $.ajax({
            method: 'POST',
            url: `${baseUrl}master/round_of_price`,
            data: { data: JSON.stringify({ domainId, products: updProducts }) },
            success: (res) => {
                removeLoader();
                if (res == 'success') {
                    showAlert('success', 'Successfully Round off the prices!');
                    setTimeout(() => location.reload(), 1500);
                    return;
                }

                showAlert('danger', res);
            }
        });
    }

});

$("#selection-ev")?.on('change', function () {
    $("#selection")?.prop('checked', false);
    $(`[name='${SELECTION_HANDLER}']`)?.prop('checked', false);
});

const clcOptions = ['add', 'sub', 'mul', 'div'];

$(".price-update-form").submit(async function (e) {
    e.preventDefault();

    $("body").css('pointer-events', 'none');
    const formData = new FormData(e.target);
    let percentageVal = formData.get('upd_price').trim();
    const updMethod = formData.get('price-upd-method').trim().toLowerCase();
    
    const insData = { upd_price: percentageVal, 'price-upd-method': updMethod, products: products_arr };

    if (percentageVal === '') {
        showAlert('danger', 'Field should not be empty!');
        return;
    }

    if (!Number(percentageVal)) {
        showAlert('danger', 'Please only add numbers greater than 0!');
        return;
    }

    if (updMethod == 'price-clc') {
        const rgNum = /^-?\d+(\.\d+)?$/;
        if (!rgNum.test(percentageVal)) {
            showAlert('danger', 'Please enter only a numeric value!');
            return;
        }
        const clcOpr = e?.originalEvent?.submitter?.value?.trim()?.toLowerCase();
        if (!clcOpr || !clcOptions.includes(clcOpr)) {
            showAlert('danger', 'Please select a valid operation method!');
            return;
        }

        if (percentageVal == 0) {
            showAlert('danger', "Operations can't be achievable with numeric '0'!");
            return;
        }

        insData['clcopr'] = clcOpr;
    } else {
        if (percentageVal <= 0) {
            showAlert('danger', 'Value should be greater than 0!');
            return;
        }
    }

    if (updMethod == 'margin' && percentageVal >= 100) {
        showAlert('danger', 'Margin percent value should be less than 100!');
        return;
    }
    /*
    for (let i = 0; i < products_arr.length; i++) {
        formData.append('products[]', products_arr[i]);
    }
    */

    if(!confirm('Confirm the pricing update!!')) return;

    showLoader();
    await $.ajax({
        method: 'POST',
        url: `${baseUrl}master/update_price/${domainId}`,
        data: { data: JSON.stringify(insData) },
        success: res => {
            products_arr = [];
            $("#update-price-modal").modal('hide');

            if (res == 'success') {
                $("#update-price-modal").modal('hide');
                showAlert('success', 'Price updated successfully');

                setTimeout(() => location.reload(), 1000);
                return;
            }

            showAlert('danger', res);
        }
    });

    removeLoader(); 

    $("body").css('pointer-events', 'all');
});

$(".upd-tab-btn").on('click', handleUpdatePriceTabs);