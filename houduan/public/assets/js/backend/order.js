define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'order/index' + location.search,
                    add_url: 'order/add',
                    edit_url: 'order/edit',
                    del_url: 'order/del',
                    multi_url: 'order/multi',
                    import_url: 'order/import',
                    table: 'order',
                }
            });

            let isSuperAdmin = Config.isSuperAdmin;

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'id',
                fixedColumns: true,
                fixedRightNumber: 1,
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'order_no', title: __('Order_no'), operate: 'LIKE', table: table, class: 'autocontent', formatter: Table.api.formatter.content},
                        // {field: 'user_id', title: __('User_id')},
                        {field: 'user.nickname', title: __('User.nickname'), operate: 'LIKE'},
                        // {field: 'product_id', title: __('Product_id')},
                        {field: 'product.name', title: __('Product.name'), operate: 'LIKE'},
                        // {field: 'cycle_id', title: __('Cycle_id')},
                        {field: 'period', title: __('Period')},
                        {field: 'odds', title: __('Odds'), operate:'BETWEEN'},
                        {field: 'type', title: __('Type'), searchList: {"1":__('Type 1'),"2":__('Type 2')},custom: {"1":'success',"2":'danger'}, formatter: Table.api.formatter.normal},
                        {field: 'cycle_type', title: __('Cycle_type'), searchList: {"1":__('Cycle_type 1'),"2":__('Cycle_type 2')},custom: {"2":'warning'}, formatter: Table.api.formatter.normal},
                        {field: 'status', title: __('Status'), searchList: {"-1":__('Status -1'),"0":__('Status 0'),"1":__('Status 1'),"2":__('Status 2')}, formatter: Table.api.formatter.status},
                        {field: 'open_result', title: __('Open_result'), searchList: {"0":__('Open_result 0'),"1":__('Open_result 1'),"2":__('Open_result 2')}, formatter: Table.api.formatter.status},
                        {field: 'bet_amount', title: __('Bet_amount'), operate:'BETWEEN'},
                        {field: 'reward_amount', title: __('Reward_amount'), operate:'BETWEEN'},
                        {field: 'compensate_amount', title: __('Compensate_amount'), operate:'BETWEEN'},
                        {field: 'open_price', title: __('Open_price'), operate:'BETWEEN'},
                        {field: 'close_price', title: __('Close_price'), operate:'BETWEEN'},
                        {field: 'open_time', title: __('Open_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'close_time', title: __('Close_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'is_loss', title: __('Is_loss'), searchList: {"0":__('Is_loss 0'),"1":__('Is_loss 1'),"2":__('Is_loss 2')}, formatter: Table.api.formatter.status},
                        // {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        // {field: 'updatetime', title: __('Updatetime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        // {field: 'user.id', title: __('User.id')},
                        // {field: 'user.nickname', title: __('User.nickname'), operate: 'LIKE'},
                        // {field: 'product.id', title: __('Product.id')},
                        // {field: 'product.name', title: __('Product.name'), operate: 'LIKE'},
                        // {field: 'cycle.id', title: __('Cycle.id')},
                        // {field: 'cycle.period', title: __('Cycle.period')},
                        // {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                        {
                            field: 'operate',
                            title: __('Operate'),
                            table: table,
                            align: 'center',
                            events: Table.api.events.operate,
                            buttons: [
                                {
                                    name: '设置',
                                    text: __('设置'),
                                    classname: 'btn btn-xs btn-danger btn-dialog',
                                    icon: '',
                                    hidden: function (row) {
                                        if(isSuperAdmin === true){
                                            return false;
                                        }else{
                                            return true;
                                        }

                                    },
                                    url: 'order/change_loss',
                                },
                            ],
                            formatter: Table.api.formatter.operate
                        },
                    ]
                ]
            });

            //当表格数据加载完成时
            table.on('load-success.bs.table', function (e, data) {
                //这里可以获取从服务端获取的JSON数据
                //console.log(data);
                //这里我们手动设置底部的值
                $("#bet_amount").text(data.extend.bet_amount);
                $("#profit").text(data.extend.profit);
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
        change_loss: function () {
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
