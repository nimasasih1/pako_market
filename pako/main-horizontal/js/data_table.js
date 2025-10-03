<script>
document.addEventListener("DOMContentLoaded", function() {
    const table = document.getElementById("tableBarang");
    const tbody = table.querySelector("tbody");
    const allRows = Array.from(tbody.querySelectorAll("tr"));
    const searchInput = document.getElementById("searchBarang");
    const limitSelect = document.getElementById("limitSelect");
    const pagination = document.getElementById("pagination");
    const info = document.getElementById("tableInfo");

    let currentPage = 1;
    let rowsPerPage = parseInt(limitSelect.value);

    function renderTable() {
        tbody.innerHTML = "";
        let filteredRows = allRows.filter(r => {
            return r.innerText.toLowerCase().includes(searchInput.value.toLowerCase());
        });

        let totalRows = filteredRows.length;
        let totalPages = Math.ceil(totalRows / rowsPerPage);
        if (currentPage > totalPages) currentPage = totalPages || 1;

        let start = (currentPage - 1) * rowsPerPage;
        let end = start + rowsPerPage;
        filteredRows.slice(start, end).forEach(r => tbody.appendChild(r));

        // Update info
        let showingStart = totalRows === 0 ? 0 : start + 1;
        let showingEnd = Math.min(end, totalRows);
        info.textContent = `Menampilkan ${showingStart} - ${showingEnd} dari ${totalRows} data`;

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        pagination.innerHTML = "";
        if (totalPages <= 1) return;

        let prevBtn = document.createElement("button");
        prevBtn.innerText = "Prev";
        prevBtn.className = "btn btn-sm btn-light me-1";
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => { currentPage--; renderTable(); };
        pagination.appendChild(prevBtn);

        for (let i = 1; i <= totalPages; i++) {
            let btn = document.createElement("button");
            btn.innerText = i;
            btn.className = "btn btn-sm " + (i === currentPage ? "btn-primary" : "btn-light");
            btn.onclick = () => { currentPage = i; renderTable(); };
            pagination.appendChild(btn);
        }

        let nextBtn = document.createElement("button");
        nextBtn.innerText = "Next";
        nextBtn.className = "btn btn-sm btn-light ms-1";
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.onclick = () => { currentPage++; renderTable(); };
        pagination.appendChild(nextBtn);
    }

    // Event listeners
    searchInput.addEventListener("keyup", () => { currentPage = 1; renderTable(); });
    limitSelect.addEventListener("change", function() { rowsPerPage = parseInt(this.value); currentPage = 1; renderTable(); });

    // Sorting
    window.sortTable = function(colIndex) {
        let asc = table.getAttribute("data-sort-dir") !== "asc";
        allRows.sort((a, b) => {
            let aText = a.cells[colIndex].innerText.trim();
            let bText = b.cells[colIndex].innerText.trim();
            if (!isNaN(parseFloat(aText.replace(/[^0-9]/g,'')))) {
                aText = parseFloat(aText.replace(/[^0-9]/g,''));
                bText = parseFloat(bText.replace(/[^0-9]/g,''));
            }
            return asc ? (aText > bText ? 1 : -1) : (aText < bText ? 1 : -1);
        });
        table.setAttribute("data-sort-dir", asc ? "asc" : "desc");
        currentPage = 1;
        renderTable();
    };

    // Render awal
    renderTable();
});
</script>
