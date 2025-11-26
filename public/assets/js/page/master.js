document.addEventListener('DOMContentLoaded', function () {
  alert('test');

  if (typeof DataTable === 'undefined' || typeof $ === 'undefined') {
    console.warn('Master Table: jQuery atau DataTables belum ter-load.');
    return;
  }

  const tableSelector = '#datatable-master';
  const searchSelector = '#customSearchInput';

  if (document.querySelector(tableSelector)) {
    const tableInstance = new DataTable(tableSelector, {
      dom: 't',
      searching: false,
      paging: false,
      info: false,
      ordering: false,
      autoWidth: false
    });

    const customSearch = document.querySelector(searchSelector);
    if (customSearch) {
      customSearch.addEventListener('keyup', function () {
        tableInstance.search(this.value).draw();
      });
    }
  }
});
