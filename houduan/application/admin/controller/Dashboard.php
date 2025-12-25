<?php

namespace app\admin\controller;

use app\admin\model\Admin;
use app\admin\model\Order;
use app\admin\model\User;
use app\admin\model\user\Bill;
use app\admin\model\user\Recharge;
use app\admin\model\user\Withdraw;
use app\common\controller\Backend;
use app\common\model\Attachment;
use fast\Date;
use think\Db;

/**
 * 控制台
 *
 * @icon   fa fa-dashboard
 * @remark 用于展示当前系统中的统计数据、统计报表及重要实时数据
 */
class Dashboard extends Backend
{

    /**
     * 查看
     */
    public function index()
    {
        try {
            \think\Db::execute("SET @@sql_mode='';");
        } catch (\Exception $e) {

        }
        $column = [];
        $starttime = Date::unixtime('day', -6);
        $endtime = Date::unixtime('day', 0, 'end');
        $joinlist = Db("user")->where('jointime', 'between time', [$starttime, $endtime])
            ->field('jointime, status, COUNT(*) AS nums, DATE_FORMAT(FROM_UNIXTIME(jointime), "%Y-%m-%d") AS join_date')
            ->group('join_date')
            ->select();
        for ($time = $starttime; $time <= $endtime;) {
            $column[] = date("Y-m-d", $time);
            $time += 86400;
        }
        $userlist = array_fill_keys($column, 0);
        foreach ($joinlist as $k => $v) {
            $userlist[$v['join_date']] = $v['nums'];
        }

        $dbTableList = Db::query("SHOW TABLE STATUS");
        $addonList = get_addon_list();
        $totalworkingaddon = 0;
        $totaladdon = count($addonList);
        foreach ($addonList as $index => $item) {
            if ($item['state']) {
                $totalworkingaddon += 1;
            }
        }

        $isSuperAdmin = $this->auth->isSuperAdmin();
        $whereAdmin = [];
        if(!$isSuperAdmin){
            $admin_id = $this->auth->id;
            $user_ids = User::where(['agent_id' => $admin_id])->column('id');
            $whereAdmin['user_id'] = ['IN',$user_ids];
        }

        $billModel = new Bill();
        //总收入-总支出
        $total_income = $billModel->where(['type' => 'order', 'pm'=> 1])->where($whereAdmin)->sum('money');
        $total_expend = $billModel->where(['type' => 'order', 'pm'=> 0])->where($whereAdmin)->sum('money');
        $total_profit = $total_income - $total_expend;
        $totalProfit = number_format($total_profit, 2);
        //今日收入-今日支出
        $today_income = $billModel->where(['type' => 'order', 'pm'=> 1])->where($whereAdmin)->whereTime('createtime', 'today')->sum('money');
        $today_expend = $billModel->where(['type' => 'order', 'pm'=> 0])->where($whereAdmin)->whereTime('createtime', 'today')->sum('money');
        $today_profit = $today_income - $today_expend;
        $todayProfit = number_format($today_profit, 2);

        //总订单数
        $totalOrderCount = Order::where($whereAdmin)->count();
        // 今日订单数
        $todayOrderCount = Order::where($whereAdmin)->whereTime('createtime','today')->count();

        // 总充值
        $totalRecharge = Recharge::where(['status'=> 1])->where($whereAdmin)->sum('price');
        $totalRecharge = number_format($totalRecharge, 2);
        // 今日充值
        $todayRecharge = Recharge::where(['status'=> 1])->where($whereAdmin)->whereTime('createtime','today')->sum('price');
        $todayRecharge = number_format($todayRecharge, 2);

        // 总提现
        $totalWithdraw = Withdraw::where(['status'=> 1])->where($whereAdmin)->sum('price');
        $totalWithdraw = number_format($totalWithdraw, 2);
        // 今日提现
        $todayWithdraw = Withdraw::where(['status'=> 1])->where($whereAdmin)->whereTime('createtime','today')->sum('price');
        $todayWithdraw = number_format($todayWithdraw, 2);

        $this->view->assign([
            'totaluser'         => User::count(),
            'totaladdon'        => $totaladdon,
            'totaladmin'        => Admin::count(),
            'totalcategory'     => \app\common\model\Category::count(),
            'todayusersignup'   => User::whereTime('jointime', 'today')->count(),
            'todayuserlogin'    => User::whereTime('logintime', 'today')->count(),
            'sevendau'          => User::whereTime('jointime|logintime|prevtime', '-7 days')->count(),
            'thirtydau'         => User::whereTime('jointime|logintime|prevtime', '-30 days')->count(),
            'threednu'          => User::whereTime('jointime', '-3 days')->count(),
            'sevendnu'          => User::whereTime('jointime', '-7 days')->count(),
            'dbtablenums'       => count($dbTableList),
            'dbsize'            => array_sum(array_map(function ($item) {
                return $item['Data_length'] + $item['Index_length'];
            }, $dbTableList)),
            'totalworkingaddon' => $totalworkingaddon,
            'attachmentnums'    => Attachment::count(),
            'attachmentsize'    => Attachment::sum('filesize'),
            'picturenums'       => Attachment::where('mimetype', 'like', 'image/%')->count(),
            'picturesize'       => Attachment::where('mimetype', 'like', 'image/%')->sum('filesize'),

            'totalProfit' => $totalProfit,
            'todayProfit' => $todayProfit,
            'totalOrderCount' => $totalOrderCount,
            'todayOrderCount' => $todayOrderCount,
            'totalRecharge' => $totalRecharge,
            'todayRecharge' => $todayRecharge,
            'totalWithdraw' => $totalWithdraw,
            'todayWithdraw' => $todayWithdraw,
        ]);

        $this->assignconfig('column', array_keys($userlist));
        $this->assignconfig('userdata', array_values($userlist));

        return $this->view->fetch();
    }

}
