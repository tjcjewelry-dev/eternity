const dataFetch = async (url, type='POST', data={}) => {
    const response = await $.ajax({
        type,
        url,
        data,
    });

    return response;
}

const convertIntoChunks = (arr, chunkSize=20000) => {
    const resultArray = [], arrLength = arr.length;
    let addedDataCount = 0;
    if(arrLength === 0) return;
    
    for(let i=0; i < arrLength; i+=chunkSize) {
        resultArray.push(arr.slice(i, i+chunkSize));
    }
    return resultArray;
}