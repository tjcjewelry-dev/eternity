$("input[name='product-selection']").click(() => {
    $("#select-all").prop('checked', false);
    $("#deselect-all").prop('checked', false);
    $("#selection").prop('checked', false);
    $("#selection-ev")?.prop('checked', false);
    products_arr = [];
});

$("[name='selection']").change(function () {
    const selected = $(this).prop('checked');
    $("#selection-ev")?.prop('checked', false);
    $("input[name='product-selection']").prop('checked', selected);
    products_arr = [];
});

$("#give-products").click(function () {
    products_arr = [];
    
    if($("input[name='selection-ev']:checked").length !== 0) {
        products_arr = allIds;
        $("#send-products").modal('show');
    } else {
        if ($("input[name='product-selection']:checked").length === 0) {
            showAlert('danger', 'Please select products to send!');
            return;
        }
    
        $("input[name='product-selection']:checked").each((i, e) => {
            const productid = e.value;
            const price = e.dataset.price;
            products_arr.push({
                productid,
                price
            });
        });
        
        $("#send-products").modal('show');
    }

});

$("#main-searching-form").on('submit', function (e) {
    handleMainSearch(e, $(this), 'products');
});

$("#add-products-to-domain").submit(async function (e) {
    e.preventDefault();
    
    const chunkedArr = convertIntoChunks(products_arr, 15000);
    let successCounter = 0, errorRes = '';
    showLoader(); 
    for(const chkArr of chunkedArr) {
        const formData = new FormData($(this)[0]);
        formData.append('products', JSON.stringify(chkArr));
        const res = await $.ajax({
            method: 'POST',
            url: `${baseUrl}master/add_to_domain`,
            processData: false,
            contentType: false,
            data: formData
        });   
        if(res === 'success') successCounter++;
        else errorRes = res;
    }
    removeLoader();
    
    if (successCounter > 0) {
        showAlert('success', 'Successfully added the products to the domain..');
        setTimeout(() => { location.reload(); }, 1200);
    } else {
        showAlert('danger', res);
    }
});

/**
 * The below operations are only available for super-admin
 */
if (isSuperAdmin == '1') {
    let products_arr = [];
    let productsData = null, csvHeaders = [], headerKeys = [];
    
    const insertProductLabelsMap = [
        'ringtype',
        'diamondshape',
        'diamondspread',
        'diamondtype',
        'diamondquality',
        'stylenumber',
        'customerSKU',
        'Perstonewtinfraction',
        'size',
        'LeadTime',
        'metal',
        'metal_type',
        'metalwt',
        'noofstones',
        'perstonewt',
        'caratwt',
        'metalrate',
        'metalcost',
        'alloy',
        'totalmetal',
        'diamondrate',
        'diamondcost',
        'CFP',
        'setting',
        'rhodium',
        'MODcharges',
        'totallabour',
        'cost',
        'duty',
        'unitcost',
    ];

    $("#delete-media-btn").click(function () {
        let media_arr = [];
        
        if($("input[name='selection-ev']:checked").length !== 0) {
            media_arr = allIds;
        } else {
            if ($("input[name='product-selection']:checked").length === 0) {
                showAlert('danger', 'Please select product(s) to delete!');
                return;
            }
            
             $("input[name='product-selection']:checked").each((i, e) => {
                const mediaId = e.dataset.id.trim();
                media_arr.push(mediaId);
            });
        }

        const formData = new FormData();
        formData.append('products', JSON.stringify(media_arr));

        if (confirm('Are you sure? This will permanently delete the selected product(s)!!')) {
            $.ajax({
                method: 'POST',
                url: `${baseUrl}master/delete_multiple_products/`,
                processData: false,
                data: formData,
                contentType: false,
                success: (res) => {
                    if (res === 'success') {
                        showAlert('success', 'Successfully deleted the selected media(s)..');
                        location.reload();
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    });

    $(".extract-prod-data-btn").on('click', async function() {
        // if (!productsData) {
            let limit = 500, offset = 0, fetch = true, allProductsData = [];
            while(fetch) {
                if(offset >= totalProductsCount) break;
                const response = await dataFetch(`${baseUrl}master/fetch_entire_products_data`, 'POST', { limit, offset, pageParams });
                try {
                    const parsedData = JSON.parse(response);
                    if (!parsedData) break;
                    allProductsData = [...allProductsData, ...parsedData.products];
                    offset += limit;
                } catch (e) { break; }
            }
        // }
    
        if (!allProductsData || allProductsData.length === 0) return;

        if (csvHeaders.length === 0) {
            headerKeys = Object.keys(allProductsData[0]);
            for (const key of headerKeys) {
                csvHeaders.push({ header: key, key });
            }
        }

        await exportAsCSV(csvHeaders, allProductsData, 'Products', 'all-main-eternity-products');
    });

    $(".bulk-data-operations").on('submit', async function (e) {
        e.preventDefault();

        if(!confirm("Are you sure? Wan't to perform this operation??")) return;

        const operationMethod = $("#method-selection")?.val()?.trim()?.toLowerCase();
        if (!operationMethod) {
            showAlert('danger', 'Please select a data operation method');
            removeLoader();
            return;
        }

        const dataFile = $("#data-file")?.[0]?.files?.[0];
        if (!dataFile) {
            showAlert('danger', 'Please provide a file!');
            removeLoader();
            return;
        }

        const dataConversion = await convertExcelToJson(dataFile);
        if (!dataConversion) return;

        if (dataConversion.status === 'error') {
            showAlert('danger', dataConversion.message);
            removeLoader();
            return;
        }

        let { jsonResponse } = dataConversion;

        if (!jsonResponse) {
            showAlert('danger', 'JSON conversion failed!');
            removeLoader();
            return;
        }
        
        jsonResponse = chunkArray(jsonResponse);
        removeLoader();

        let isAllKeysPresent = true;
        const dataKeys = Object.keys(jsonResponse[0][0]);

        if(operationMethod === 'insert') {
            for(const key of insertProductLabelsMap) {
                if(dataKeys?.indexOf(key?.trim()) === -1) {
                    showAlert('danger', `Your file doesn't contain '${key}' column!`);
                    isAllKeysPresent = false;
                    break;
                }
            }
        } else if(operationMethod === 'update') {
            if(dataKeys?.indexOf('id') === -1) {
                showAlert('danger', `Your file doesn't contain 'id' column!`);
                isAllKeysPresent = false;
            }
        } else {
            removeLoader();
            showAlert('danger', 'Invalid operation method!');
            return;
        }

        if(!isAllKeysPresent) {
            removeLoader();
            return;
        };

        showLoader();
        try {
            e.target.reset();
            $("#bulk-data-operations-modal").modal('hide');
            
            let operationResponse = '';
            for(const jr of jsonResponse) {
                operationResponse = await $.ajax({
                    type: 'POST',
                    url: `${baseUrl}master/bulk_main_data_operations`,
                    data: { operationMethod, products: JSON.stringify(jr) },
                })
                .fail(() => { throw new Error('Request Failed!!'); });
            }
            
            if(operationResponse === 'success') {
                e.target.reset();
                showAlert('success', `Successfully ${operationMethod === 'insert' ? 'inserted' : 'updated'} data..`);
                setTimeout(() => location.reload(), 1500);
                return;
            }
    
            showAlert('danger', operationResponse);
        } catch(e) {
            showAlert('danger', `Something went wrong! ${(operationMethod === 'insert') ? 'Check if you have added an id which is already present in the db, it should be unique!!' : 'Check if the column names are same as in the db!!'}`);
        }

        removeLoader();
    });
    
} else {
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