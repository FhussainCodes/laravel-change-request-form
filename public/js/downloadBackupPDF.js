function downloadBackupPDF() {
    // 1. Grab your date inputs by their ID tags
    var fromDate = document.getElementById('from_date').value;
    var toDate = document.getElementById('to_date').value;

    // 2. Alert check
    if (!fromDate || !toDate) {
        alert("Please fill the date first!");
        return false;
    }

    // 3. Fix: Use a clean, direct web path (No Blade curly braces!)
    var exportUrl = "/backups/export-pdf?from_date=" + fromDate + "&to_date=" + toDate;
    window.location.href = exportUrl;
}