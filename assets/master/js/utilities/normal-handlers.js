function handleUpdatePriceTabs(e) {
    e.preventDefault();

    $(".upd-tab-btn.active").removeClass('active');
    $(this).addClass('active');

    const thisTab = $(this).attr('href');
    if(!thisTab) return;

    $(".upd-price-tabs.active").removeClass('active');
    $(thisTab).addClass('active');
}

function chunkArray(array, chunkSize=500) {
    const result = [];
    for (let i = 0; i < array.length; i += chunkSize) {
        const chunk = array.slice(i, i + chunkSize);
        result.push(chunk);
    }
    return result;
}

async function handleChangeStatus(e, tableName, elementId, colName='status') {
	const status = e.target.value?.trim()?.toLowerCase();

	if(!status) return;

	const response = await $.ajax({
		type: 'POST',
		url: `${SITE_URL}master/update_status`,
		data: { tableName, elementId, status, colName },
	});

	return response;
}

async function handleDataPermanentDeletion(_, tableName, elementId, parentElement) {
	if(!confirm('Are you sure? Delete this?')) return;

	const response = await $.ajax({
		type: 'POST',
		url: `${SITE_URL}master/delete_tag`,
		data: { tableName, elementId },
	});

	if(response == 'success') {
		$(`#${parentElement}`).remove();
		return;
	}

	showAlert('danger', response);
	return;
}

function handleEditableContent() {
	const target = $(this).attr('data-target')?.trim();
	if(!target) return;
	const inputElement = $(this)?.siblings(target);
	$(this).addClass('d-none');
	inputElement?.removeClass('d-none');
	inputElement.trigger('focus');
}

async function handleEditableContentChange() {
	const currentValue = $(this)?.val()?.trim();
	const oldValue = $(this)?.attr('data-value')?.trim();
	
	const siblingEditableContent = $(this)?.siblings('.editable-content');
	
	$(this).addClass('d-none');
	siblingEditableContent?.removeClass('d-none');

	if(!currentValue || !oldValue || currentValue == oldValue) {
		siblingEditableContent?.text(oldValue);
		$(this).val(oldValue);
		return;
	};

	const elementId = $(this)?.attr('data-id')?.trim(),
		  tableName = $(this)?.attr('data-tablename')?.trim(),
		  colName = $(this)?.attr('data-colname')?.trim();

	if(!elementId || !tableName || !colName) return;

	const response = await $.ajax({
		type: 'POST',
		url: `${SITE_URL}master/update_element`,
		data: { elementId, tableName, colName, value: currentValue },
	});

	if(response != 'success') {
		showAlert('danger', response);
		siblingEditableContent?.text(oldValue);
		$(this).val(oldValue);
		return;
	}
	
	$(this).val(currentValue);
	$(this)?.attr('data-value', currentValue);
	siblingEditableContent?.text(currentValue);
	return;
}

async function handleMultipleDeletion(tableName, selectionItems='.elements-selector') {
	if(!tableName || !selectionItems) return;

	const selectedElements = $(selectionItems.concat(':checked'));
	
	if(!selectedElements || selectedElements?.length === 0) {
		showAlert('danger', 'No selected items found!');
		return;
	}

	if(!confirm('Are you sure want to delete all?')) return;
	const elementIds = [];

	for(const el of selectedElements) {
		const elId = el?.value?.trim();
		if(elId && elId !== '') elementIds.push(elId);
	}

	if(!elementIds || elementIds.length === 0) {
		showAlert('danger', 'No selected items found!');
		return;
	}

	const response = await $.ajax({
		type: 'POST',
		url: `${SITE_URL}master/delete_multiple`,
		data: { elementIds: JSON.stringify(elementIds), tableName },
	});

	if(response == 'success') {
		location.reload();
		return;
	}

	showAlert('danger', response);
	return;
}