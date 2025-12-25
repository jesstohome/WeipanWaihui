define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            let isSuperAdmin = Config.isSuperAdmin;
            let agent_id = Config.agent_id;
            let params = '';
            if(agent_id){
                params = '?agent_id=' + agent_id;
            }
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'user/user/index' + params,
                    add_url: 'user/user/add',
                    edit_url: 'user/user/edit',
                    del_url: 'user/user/del',
                    multi_url: 'user/user/multi',
                    table: 'user',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'user.id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id'), sortable: true},
                        // {field: 'group.name', title: __('Group')},
                        // {field: 'username', title: __('Username'), operate: 'LIKE'},
                        {field: 'nickname', title: __('Nickname'), operate: 'LIKE'},
                        {field: 'email', title: __('Email'), operate: 'LIKE'},
                        {field: 'mobile', title: __('Mobile'), operate: 'LIKE'},
                        {field: 'avatar', title: __('Avatar'), events: Table.api.events.image, formatter: Table.api.formatter.image, operate: false},
                        // {field: 'level', title: __('Level'), operate: 'BETWEEN', sortable: true},
                        {field: 'gender', title: __('Gender'), visible: false, searchList: {1: __('Male'), 0: __('Female')}},
                        {field: 'money', title: __('Money'), operate: 'BETWEEN', sortable: true},
                        {field: 'credit_score', title: __('Credit_score'), operate: 'BETWEEN', sortable: true},
                        {field: 'code', title: __('Code')},
                        {field: 'is_loss', title: __('Is_loss'), searchList: {"0":__('Is_loss 0'),"1":__('Is_loss 1'),"2":__('Is_loss 2')}, formatter: Table.api.formatter.status},
                        // {field: 'successions', title: __('Successions'), visible: false, operate: 'BETWEEN', sortable: true},
                        // {field: 'maxsuccessions', title: __('Maxsuccessions'), visible: false, operate: 'BETWEEN', sortable: true},
                        // {field: 'logintime', title: __('Logintime'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        // {field: 'loginip', title: __('Loginip'), formatter: Table.api.formatter.search},
                        {field: 'jointime', title: __('Jointime'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        // {field: 'joinip', title: __('Joinip'), formatter: Table.api.formatter.search},
                        {field: 'status', title: __('Status'), formatter: Table.api.formatter.status, searchList: {normal: __('Normal'), hidden: __('Hidden')}},
                        {field: 'agent.nickname', title: __('Agent'), operate: 'LIKE', visible: isSuperAdmin},
                        // {field: 'recharge', title: __('充值总金额'), operate: false, sortable: true},
                        // {field: 'withdraw', title: __('提现总金额'), operate: false, sortable: true},
                        // {field: 'profit', title: __('总利润'), operate: false, sortable: true},
                        // {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                        {
                            field: 'operate',
                            title: __('Operate'),
                            table: table,
                            align: 'center',
                            events: Table.api.events.operate,
                            buttons: [
                                {
                                    name: '调整余额',
                                    text: __('调整余额'),
                                    classname: 'btn btn-xs btn-info btn-dialog',
                                    icon: '',
                                    hidden: function (row) {
                                        if(isSuperAdmin === true){
                                            return false;
                                        }else{
                                            return true;
                                        }

                                    },
                                    url: 'user/user/change_money',
                                },
                                {
                                    name: '设置',
                                    text: __('设置'),
                                    classname: 'btn btn-xs btn-danger btn-dialog',
                                    icon: '',
                                    hidden: function (row) {
                                        // if(isSuperAdmin === true){
                                        //     return false;
                                        // }else{
                                        //     return true;
                                        // }

                                    },
                                    url: 'user/user/change_loss',
                                },
                                {
                                    name: '报表',
                                    text: __('报表'),
                                    classname: 'btn btn-xs btn-warning btn-dialog',
                                    icon: '',
                                    hidden: function (row) {
                                        // if(isSuperAdmin === true){
                                        //     return false;
                                        // }else{
                                        //     return true;
                                        // }
                                    },
                                    url: 'user/user/report',
                                },
                            ],
                            formatter: Table.api.formatter.operate
                        },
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
        change_money: function () {
            Controller.api.bindevent();
        },
        change_loss: function () {
            Controller.api.bindevent();
        },
        report: function () {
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