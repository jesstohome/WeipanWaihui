define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            let product_id = Config.product_id;
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'product/cycle/index' + location.search + '&product_id=' + product_id,
                    add_url: 'product/cycle/add' + '?product_id=' + product_id,
                    edit_url: 'product/cycle/edit',
                    del_url: 'product/cycle/del',
                    multi_url: 'product/cycle/multi',
                    import_url: 'product/cycle/import',
                    table: 'product_cycle',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url ,
                pk: 'id',
                sortName: 'id',
                fixedColumns: true,
                fixedRightNumber: 1,
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        // {field: 'product_id', title: __('Product_id')},
                        {field: 'type', title: __('Type'), searchList: {"1":__('Type 1'),"2":__('Type 2')}, formatter: Table.api.formatter.normal},
                        {field: 'period', title: __('Period')},
                        {field: 'max_amount', title: __('Max_amount')},
                        {field: 'min_amount', title: __('Min_amount')},
                        {field: 'wdds', title: __('Wdds'), operate:'BETWEEN'},
                        {field: 'odds', title: __('Odds'), operate:'BETWEEN'},
                        // {field: 'remark', title: __('Remark'), operate: 'LIKE', table: table, class: 'autocontent', formatter: Table.api.formatter.content},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        // {field: 'updatetime', title: __('Updatetime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        // {field: 'product.id', title: __('Product.id')},
                        // {field: 'product.name', title: __('Product.name'), operate: 'LIKE', table: table, class: 'autocontent', formatter: Table.api.formatter.content},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});
