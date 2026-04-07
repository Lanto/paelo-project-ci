/****************************************
 *         Table Responsive             *
 ****************************************/
$(function () {
  if ($("#config-table").length) $("#config-table").DataTable({
    responsive: true,
  });
});

/****************************************
 *       Basic Table                   *
 ****************************************/
if ($("#zero_config").length) $("#zero_config").DataTable();

/****************************************
 *       Default Order Table           *
 ****************************************/
if ($("#default_order").length) {
    if ($.fn.DataTable.isDataTable("#default_order")) {
        $("#default_order").DataTable().destroy();
    }

    $("#default_order").DataTable({
        order: [[3, "desc"]],
        searching: false,
        language: window.datatablesTranslations || {}
    });
}


if ($("#default_order_with_search").length) $("#default_order_with_search").DataTable({
  order: [[3, "desc"]],
  searching: true
});

/****************************************
 *       Multi-column Order Table      *
 ****************************************/
if ($("#multi_col_order").length) $("#multi_col_order").DataTable({
  columnDefs: [
    {
      targets: [0],
      orderData: [0, 1],
    },
    {
      targets: [1],
      orderData: [1, 0],
    },
    {
      targets: [4],
      orderData: [4, 0],
    },
  ],
});

/****************************************
 *       Complex header Table          *
 ****************************************/
if ($("#complex_header").length) $("#complex_header").DataTable();

/****************************************
 *       DOM positioning Table         *
 ****************************************/
if ($("#DOM_pos").length) $("#DOM_pos").DataTable({
  dom: '<"top"i>rt<"bottom"flp><"clear">',
});

/****************************************
 *     alternative pagination Table    *
 ****************************************/
if ($("#alt_pagination").length) $("#alt_pagination").DataTable({
  pagingType: "full_numbers",
});

/****************************************
 *     vertical scroll Table    *
 ****************************************/
if ($("#scroll_ver").length) $("#scroll_ver").DataTable({
  scrollY: "300px",
  scrollCollapse: true,
  paging: false,
});

/****************************************
 * vertical scroll,dynamic height Table *
 ****************************************/
if ($("#scroll_ver_dynamic_hei").length) $("#scroll_ver_dynamic_hei").DataTable({
  scrollY: "50vh",
  scrollCollapse: true,
  paging: false,
});

/****************************************
 *     horizontal scroll Table    *
 ****************************************/
if ($("#scroll_hor").length) $("#scroll_hor").DataTable({
  scrollX: true,
});

/****************************************
 * vertical & horizontal scroll Table  *
 ****************************************/
if ($("#scroll_ver_hor").length) $("#scroll_ver_hor").DataTable({
  scrollY: 300,
  scrollX: true,
});

/****************************************
 * Language - Comma decimal place Table  *
 ****************************************/
if ($("#lang_comma_deci").length) $("#lang_comma_deci").DataTable({
  language: {
    decimal: ",",
    thousands: ".",
  },
});

/****************************************
 *         Language options Table      *
 ****************************************/
if ($("#lang_opt").length) $("#lang_opt").DataTable({
  language: {
    lengthMenu: "Display _MENU_ records per page",
    zeroRecords: "Nothing found - sorry",
    info: "Showing page _PAGE_ of _PAGES_",
    infoEmpty: "No records available",
    infoFiltered: "(filtered from _MAX_ total records)",
  },
});
