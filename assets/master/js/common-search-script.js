function handleMainSearch(e, thisElem, path) {
    e.preventDefault();
    console.log(thisElem);
    let searchedValue = thisElem.children('.search-input').val().trim();
    const redirectUrl = baseUrl + 'master/' + path;
    if(searchedValue.length <= 0) {
        if(redirectUrl != location.href) {
            location.href = redirectUrl;
            return;
        }
        return;
    }

    searchedValue = searchedValue.replace(' ', '+');
    searchedValue = searchedValue.replace('/', '*-');
    location.href = redirectUrl + '?s=' + searchedValue;
}