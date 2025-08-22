$("#filters-form").submit((e) => e.preventDefault());

$(".filter").change(() => {
	const filterData = new FormData($("#filters-form")[0]);
	let currentUrl = `${baseUrl}master/${redirectPath}`;
	const offsetVal = currentOffsetValue;
	if (offsetVal.length > 0) currentUrl += `/${offsetVal}`;
	let filterStr = "";
	const filteredArr = Array.from(filterData.entries()).filter((data) => {
		if (data[1] !== "0") return data;
	});
	
	if (filteredArr.length > 0) {
		filteredArr.forEach((filter, ind) => {
			if (ind === 0) filterStr = "?";
			filter[1] = filter[1].replace("/", "-");
			filterStr += `${filter[0]}=${encodeURIComponent(filter[1])}`;
			if (ind !== filteredArr.length - 1) filterStr += "&";
		});
	}

	location.href = currentUrl + filterStr;
});