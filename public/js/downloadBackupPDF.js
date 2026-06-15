 if (performance.navigation.type === performance.navigation.TYPE_RELOAD) {
            if (window.location.search.length > 0) {
                window.location.href = window.location.origin + window.location.pathname;
            }
        }

 function validateFilterForm() {
            var fromDate = document.getElementById('from_date').value;
            var toDate = document.getElementById('to_date').value;

            if ((fromDate !== "" && toDate === "") || (fromDate === "" && toDate !== "")) {
                alert("Please fill both dates!");
                return false; 
            }   
            return true; 
        }

        function downloadBackupPDF() {
            var fromDate = document.getElementById('from_date').value;
            var toDate = document.getElementById('to_date').value;

            if ((fromDate !== "" && toDate === "") || (fromDate === "" && toDate !== "")) {
                alert("Please fill both dates!");
                return false;
            }

            if (fromDate === "" && toDate === "") {
                alert("Please select both a From Date and To Date to generate a PDF report!");
                return false;
            }
            
            var exportUrl = "/backups/export-pdf?from_date=" + fromDate + "&to_date=" + toDate;
            window.location.href = exportUrl;
        }

        function toggleViewVisibility(shouldShowAll) {
            var perPageElement = document.getElementById('per_page_dropdown');
            var perPageValue = perPageElement ? perPageElement.value : 10;
            
            // Re-routed URLs to toggle visibility by default
            if (shouldShowAll) {
                window.location.href = "/backups?per_page=" + perPageValue;
            } else {
                window.location.href = "/backups?hide_all=1&per_page=" + perPageValue;
            }
        }