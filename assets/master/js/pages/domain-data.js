const updDomainModalBtn = $("#import-domain-upd-price-data");
let domainData = null, csvHeaders = [], headerKeys = [];

$("#main-searching-form").on('submit', function (e) {
    handleMainSearch(e, $(this), `domaindata/${currentOffsetValue}`);
});

if (isSuperAdmin) {
    $("#extract-domain-data").on('click', async function () {
        // if (!domainData) {
        let limit = 500, offset = 0, fetch = true, allProductsData = [];
        while(fetch) {
            if(offset >= totalProductsCount) break;
            const response = await dataFetch(`${baseUrl}master/fetch_entire_domain_data`, "POST", { limit, offset, domainId, pageParams });
            try {
                const parsedData = JSON.parse(response);
                if (!parsedData) break;
                allProductsData = [...allProductsData, ...parsedData.products];
                offset += limit;
            } catch (e) { break; }
        }
        // }

        if (!allProductsData || allProductsData?.length === 0) return;

        if (csvHeaders.length === 0) {
            headerKeys = Object.keys(allProductsData[0]);
            for (const key of headerKeys) {
                csvHeaders.push({ header: key, key });
            }
        }

        await exportAsCSV(csvHeaders, allProductsData, 'Domain Data', 'domain-data');
    });

    if (updDomainModalBtn.length > 0) {
        updDomainModalBtn.on('click', function () {
            $("#domain-data-form-modal").modal('show');
        });

        $(".domain-prices-upd-form").on('submit', async function (e) {
            e.preventDefault();

            const domainDataFile = $("[name='domain-data-file']")[0].files[0];

            if (!domainDataFile) {
                showAlert('danger', 'Please provide a file!');
                return;
            }

            const dataConversion = await convertExcelToJson(domainDataFile);
            if (!dataConversion) return;

            if (dataConversion.status === 'error') {
                showAlert('danger', dataConversion.message);
                removeLoader();
                return;
            }

            const { jsonResponse } = dataConversion;

            if (!jsonResponse) {
                showAlert('danger', 'Something went wrong!');
                removeLoader();
                return;
            }

            const uploadResponse = await $.ajax({
                url: `${baseUrl}master/update_domain_data_prices`,
                type: 'POST',
                data: {
                    domainId,
                    domainData: JSON.stringify(jsonResponse)
                }
            });

            removeLoader();

            if (uploadResponse == 'success') {
                showAlert('success', 'Successfully updated prices!');
                setTimeout(() => {
                    location.reload();
                }, 1000);
                return;
            }

            showAlert('danger', uploadResponse);
            return;
        });
    }

    $("#delete-domain-data-btn").click(function () {
        let domainProducts = [];
        const productSelections = $("input[name='domainprice']:checked");
        if (productSelections.length === 0) {
            showAlert('danger', 'Please select product(s) to delete!');
            return;
        }

        productSelections.each((i, e) => {
            const productId = e.dataset.product.trim();
            domainProducts.push(productId);
        });

        if (confirm('Are you sure? This will permanently delete the selected product(s)!!')) {
            $.ajax({
                method: 'POST',
                url: `${baseUrl}master/delete_domain_products/`,
                data: { products: JSON.stringify(domainProducts), domainId },
                success: (res) => {
                    if (res === 'success') {
                        showAlert('success', 'Successfully deleted the selected products(s)..');
                        location.reload();
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    });
    
    let prdBaseUpdTimeout = null;
    $(".prd-base-prices-upd").on('click', function() {
        clearTimeout(prdBaseUpdTimeout);
        const basePrdOperation = $(this)?.attr('data-opr')?.trim()?.toLowerCase();
        prdBaseUpdTimeout = setTimeout(async function() {
            showLoader();
            if (confirm('Are you sure? You want to update the prices??')) {
                try {
                    const resp = await $.ajax({
                        method: 'POST',
                        url: `${baseUrl}master/upd_prd_base_prices/`,
                        data: { domainId, opr: basePrdOperation },
                    });

                    if (resp === 'success') {
                        showAlert('success', 'Successfully updated..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', resp);
                } catch (e) { console.log(e); }
            }
            removeLoader();
        }, 300);
    });
}