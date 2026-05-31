var table = null;

var Datatable = function (arg) {
    var currentdate = new Date();
    var datetime =
        currentdate.getFullYear() +
        "/" +
        (currentdate.getMonth() + 1) +
        "/" +
        currentdate.getDate() +
        " " +
        currentdate.getHours() +
        ":" +
        currentdate.getMinutes() +
        ":" +
        currentdate.getSeconds();

    initDatatable();

    function initDatatable() {
        table = $("#datatable").DataTable({
            stateSave: true,
            processing: true,
            serverSide: true,
            paging: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "Show All"],
            ],
            columns: arg.columns,
            columnDefs: arg.columnDefs ? arg.columnDefs : false,
            select: arg.select ? arg.select : false,
            responsive: true, // true untuk expanded column, false untuk scrollable column
            ajax: {
                url: arg.url,
                type: "POST",
                data: function (d) {
                    d._token = arg.csrf;
                    if (arg.filters) {
                        var filterValue = [];
                        var filterColumn = [];
                        var filterOperator = [];
                        var filterFunction = [];
                        var filters = arg.filters;
                        filters.forEach((filter) => {
                            filterColumn.push(filter.column);
                            filterValue.push($("#" + filter.column).val());
                            filterOperator.push(filter.operator);
                            filterFunction.push(filter.func);
                        });
                        d.filterValue = filterValue;
                        d.filterColumn = filterColumn;
                        d.filterOperator = filterOperator;
                        d.filterFunction = filterFunction;
                    }
                },
                error: function (e) {
                    console.log(e);
                },
            },
            dom: arg.dom
                ? arg.dom
                : "<'row mb-3'B>" +
                  "<'row mb-3'<'col-sm-6'l><'col-sm-6 text-right'f>>" +
                  "<'row'<'col-sm-12'tr>>" +
                  "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            buttons:
                arg.buttons == "default"
                    ? [
                          {
                              extend: "colvis",
                              text: '<i class="fa fa-fw fa-columns"></i> Column Visibility',
                              titleAttr: "Col visibility",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                          },
                          {
                              extend: "csvHtml5",
                              text: '<i class="fa fa-fw fa-file-csv"></i> Export to CSV',
                              titleAttr: "Generate CSV",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              exportOptions: {
                                  columns: ":visible",
                              },
                          },
                          {
                              extend: "copyHtml5",
                              text: '<i class="fa fa-fw fa-copy"></i> Copy',
                              titleAttr: "Copy to clipboard",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              exportOptions: {
                                  columns: ":visible",
                              },
                          },
                          {
                              extend: "print",
                              text: '<i class="fa fa-fw fa-print"></i> Print',
                              titleAttr: "Print Table",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              exportOptions: {
                                  columns: ":visible",
                              },
                              title: function () {
                                  var title =
                                      "<h1 class='font-weight-bold text-center'>Data " +
                                      arg.title +
                                      "</h1>";
                                  var date =
                                      "<h4 class='font-weight-bold text-center mb-4'>Dicetak pada " +
                                      formatDateTime(datetime) +
                                      "</h4>";

                                  var html = title + date;
                                  return html;
                              },
                          },
                      ]
                    : [
                          {
                              extend: "colvis",
                              text: '<i class="fa fa-fw fa-columns"></i> Column Visibility',
                              titleAttr: "Col visibility",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                          },
                          {
                              extend: "csvHtml5",
                              text: '<i class="fa fa-fw fa-file-csv"></i> Export to CSV',
                              titleAttr: "Generate CSV",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              exportOptions: {
                                  columns: ":visible",
                              },
                          },
                          {
                              extend: "copyHtml5",
                              text: '<i class="fa fa-fw fa-copy"></i> Copy',
                              titleAttr: "Copy to clipboard",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              exportOptions: {
                                  columns: ":visible",
                              },
                          },
                          {
                              extend: "print",
                              text: '<i class="fa fa-fw fa-print"></i> Print',
                              titleAttr: "Print Table",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              exportOptions: {
                                  columns: ":visible",
                              },
                              title: function () {
                                  var title =
                                      "<h1 class='font-weight-bold text-center'>Data " +
                                      arg.title +
                                      "</h1>";
                                  var date =
                                      "<h4 class='font-weight-bold text-center mb-4'>" +
                                      formatDateTime(datetime) +
                                      "</h4>";

                                  var html = title + date;
                                  return html;
                              },
                          },
                          {
                              text: '<i class="fa fa-fw fa-filter"></i> Filter',
                              titleAttr: "Filter Data",
                              className: "btn btn-sm btn-primary my-1 mr-1",
                              action: function (e, dt, node, config) {
                                  filter();
                              },
                          },
                      ],
            stateSaveParams: function (settings, data) {
                if (arg.filters) {
                    var filters = arg.filters;
                    filters.forEach((filter) => {
                        data[filter.column] = $("#" + filter.column).val();
                    });
                }
            },
            stateLoadParams: function (settings, data) {
                if (arg.filters) {
                    var filters = arg.filters;
                    filters.forEach((filter) => {
                        $("#" + filter.column).val(data[filter.column]);
                    });
                    $(".select2").select2("");
                }
            },
        });
    }

    function filter() {
        $("#modal-form-filter").modal("show");
    }
};

function submitFilter() {
    table.ajax.reload();
}

function resetFilter(filters) {
    filters.forEach((filter) => {
        $("#" + filter.column).val("");
    });
    $(".select2").select2("");
    table.ajax.reload();
}
