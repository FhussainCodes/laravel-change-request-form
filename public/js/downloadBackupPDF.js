// 1. Your Existing PDF Validation Function (Keeps working perfectly!)
function downloadBackupPDF() {
    var fromDate = document.getElementById('from_date').value;
    var toDate = document.getElementById('to_date').value;

    if (!fromDate || !toDate) {
        alert("Please fill the date first!");
        return false;
    }

    var exportUrl = "/backups/export-pdf?from_date=" + fromDate + "&to_date=" + toDate;
    window.location.href = exportUrl;
}

// 2. Your New Entries Dropdown Fix Function (Safe to add here!)
function toggleViewVisibility(shouldShowAll) {
    var perPageElement = document.getElementById('per_page_dropdown');
    var perPageValue = perPageElement ? perPageElement.value : 10;
    
    if (shouldShowAll) {
        window.location.href = "/backups?show_all=1&per_page=" + perPageValue;
    } else {
        window.location.href = "/backups?per_page=" + perPageValue;
    }
}