// -------------------------------
// TableManager Module
// -------------------------------
const TableManager = (function () {
  const raw = {}; // original data per tab
  const filtered = {}; // filtered/search results per tab
  const page = {}; // current page per tab
  const pageSize = 8; // rows per page

  function set(tab, data) {
    raw[tab] = data;
    filtered[tab] = data;
    page[tab] = 1;
  }

  function search(tab, text) {
    text = text.toLowerCase();
    filtered[tab] = raw[tab].filter((row) =>
      Object.values(row).some((val) =>
        String(val).toLowerCase().includes(text),
      ),
    );
    page[tab] = 1;
    render(tab);
  }

  function render(tab) {
    let tbody = $("#tbl" + tab.replace(" ", ""));
    let paginationDiv = $(
      "#tab" + tab.replace(" ", "") + " .paginationControls",
    );

    tbody.empty();

    let list = filtered[tab] || [];
    let total = list.length;
    let pages = Math.ceil(total / pageSize);
    let current = page[tab];

    let start = (current - 1) * pageSize;
    let rows = list.slice(start, start + pageSize);

    rows.forEach((row) => {
      let tr = `<tr>`;
      Object.values(row).forEach((val) => (tr += `<td>${val}</td>`));
      tr += `<td><button class="btn btn-primary btn-sm btnChoose">Choose</button></td>`;
      tr += `</tr>`;
      tbody.append(tr);
    });

    // Build pagination buttons
    let html = `<button class="btn btn-sm btn-secondary me-1 pagPrev" ${
      current === 1 ? "disabled" : ""
    }>Prev</button>`;
    for (let i = 1; i <= pages; i++) {
      html += `<button class="btn btn-sm ${
        i === current ? "btn-primary" : "btn-outline-primary"
      } me-1 pagPage" data-page="${i}">${i}</button>`;
    }
    html += `<button class="btn btn-sm btn-secondary pagNext" ${
      current === pages ? "disabled" : ""
    }>Next</button>`;
    paginationDiv.html(html);
  }

  function goToPage(tab, pageNum) {
    page[tab] = pageNum;
    render(tab);
  }

  function nextPage(tab) {
    page[tab]++;
    render(tab);
  }

  function prevPage(tab) {
    page[tab]--;
    render(tab);
  }

  return {
    set,
    search,
    render,
    goToPage,
    nextPage,
    prevPage,
  };
})();
