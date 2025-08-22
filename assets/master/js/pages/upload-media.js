const dropArea = $("#drag-area"),
    filesUploadInput = $("#upload-files-inp"),
    resultsWrapper = $(".results-wrapper");

const mediaFilesExt = [ '.jpg', '.jpeg', '.png', '.mp4', '.gif', '.webp' ];

function resultGenerator(fileName, type='success', msg='') {
    const iconType = type === 'success' ? 'fa-check-circle-o' : 'fa-times-circle-o';
    const resultContainer = `
        <li class="list-group-item d-flex align-items-center justify-content-between gap-3 text-${type}">
            <strong>${fileName} ${msg}</strong>
            <div><i class="fa ${iconType}" aria-hidden="true"></i></div>
        </li>
    `;
    resultsWrapper.append(resultContainer);
}

async function uploadData(data) {
    const result = await $.ajax({
        type: 'post',
        url: `${BASE_URL}master/upload_mass_media`,
        data,
        processData: false,
        contentType: false
    });
    return result;
}

async function uploadMediaFiles(mediaFiles) {
    showLoader();
    resultsWrapper.html('');
    for(const mediaFile of mediaFiles) {
        const { name:fileName } = mediaFile;
        const lastIndexOfDot = fileName?.lastIndexOf('.');
        const fileExtension = fileName?.slice(lastIndexOfDot)?.trim()?.toLowerCase();
        if(!fileExtension || mediaFilesExt.indexOf(fileExtension) < 0) {
            resultGenerator(fileName, 'danger', '- File is not an image or video!');
            continue;
        }
        const fileUploadData = new FormData();
        fileUploadData.append('media', mediaFile);
        fileUploadData.append('extension', fileExtension);
        fileUploadData.append('name-without-ext', fileName?.slice(0, lastIndexOfDot)?.trim());
        const updResponse = await uploadData(fileUploadData);
        const { status, msg } = JSON.parse(updResponse);
        if(status == 'success') {
            resultGenerator(fileName);
            continue;
        }
        resultGenerator(fileName, 'danger', '- ' + msg);
    }
    removeLoader();
}

dropArea.on('dragenter', function (e) {
    e.preventDefault();
});

dropArea.on('dragover', function (e) {
    e.preventDefault();
});

dropArea.on('drop', function (e) {
    e.preventDefault();
    const mediaFiles = e.originalEvent.dataTransfer.files;
    uploadMediaFiles(mediaFiles);
});

filesUploadInput.on('change', function(e) {
    uploadMediaFiles(e.target.files);
});