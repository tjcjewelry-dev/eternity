const dataFetch = async (url, type='POST', data={}) => {
    const response = await $.ajax({
        type,
        url,
        data,
    });

    return response;
}