const REPORT_EXTENSIONS = ['.xlsx', '.xls', '.csv'];

function exportAsCSV(headers, allData, sheetName, fileName) {
    return new Promise((resolve) => {
        const workBook = new ExcelJS.Workbook();
        const sheet = workBook.addWorksheet(sheetName);
        sheet.properties.defaultRowWidth = 80;
        sheet.columns = headers;

        const returnExcel = Promise.all(
            allData.map(data => {
                sheet.addRow(data);
            })
        );

        returnExcel.then(() => {
            workBook.xlsx.writeBuffer().then((data) => {
                const blob = new Blob([data], {
                    type: "application/www.openxmlformats-officedocument.spreadsheet.sheet",
                });
                const url = URL.createObjectURL(blob);
                const anchor = document.createElement("a");
                anchor.href = url;
                anchor.download = `${fileName}.xlsx`;
                anchor.click();
                window.URL.revokeObjectURL(url);
                anchor.remove();
                resolve('success');
            });
        });
    });
}

function convertExcelToJson(excelFile) {
    return new Promise((resolve) => {
        const { name: updFileName } = excelFile;
        const fileExt = updFileName.slice(updFileName.lastIndexOf('.')).toLowerCase();
        if (REPORT_EXTENSIONS.indexOf(fileExt) < 0) {
            resolve({ stats: 'error', message: 'Please provide a valid file - [ .xlsx | .xls | .csv ]' });
            return;
        }
        showLoader();
        const fileReader = new FileReader();
        fileReader.onload = function (readerEvent) {
            const { result } = readerEvent.target;
            const workbook = XLSX.read(new Uint8Array(result), {
                type: 'array',
            });
            const firstSheetName = workbook.SheetNames[0];
            /* Get worksheet */
            const worksheet = workbook.Sheets[firstSheetName]
            const jsonResponse = XLSX.utils.sheet_to_json(worksheet, { raw: true });
            resolve({ jsonResponse, status: 'success' });
        }

        fileReader.readAsArrayBuffer(excelFile);
    });
}