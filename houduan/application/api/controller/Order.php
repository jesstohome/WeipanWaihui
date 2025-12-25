<?php

namespace app\api\controller;

use app\admin\model\product\Cycle;
use app\admin\model\product\CycleCommon;
use app\common\controller\Api;
use app\admin\model\product\Product;
use app\admin\model\Order as OrderModel;
use fast\Http;
use think\cache\driver\Redis;
use think\Db;
use think\Queue;

/**
 * 产品接口
 */
class Order extends Api
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];

    /**
     * 是否可下单
     */
    public function isOrder(){
        //判断今天是否可下单
        $ban_rw_days = config('site.ban_rw_day');  //禁止下单时间
        if($ban_rw_days){
            if(in_array('weekday',$ban_rw_days)){
                //工作日不可充值
                $this->error(__('下单通道暂时关闭'));
            }
            if(in_array('weekend',$ban_rw_days)){
                //周六或周日不可充值
                $today = date('N');
                // 判断是否是周六或周日
                if ($today == 6 || $today == 7) {
                    $this->error(__('周六周日不可下单'));
                }
            }
            if(in_array('holiday',$ban_rw_days)){
                //节假日不可充值
                $holiday = config('site.holiday');
                $holidays = explode(',', $holiday);
                $today = date('m-d');
                if(in_array($today,$holidays)){
                    $this->error(__('节假日不可下单'));
                }
            }
        }
        //判断是否可下单时间区间
        $order_time_range = config('site.order_time_range'); //可下单时间区间
        $order_time_ranges = explode('-', $order_time_range);
        if($order_time_ranges){
            $now = date('H:i');
            if(strtotime($now) < strtotime($order_time_ranges[0]) || strtotime($now) > strtotime($order_time_ranges[1])){
                $this->error(__('可下单时间段：'.$order_time_range));
            }
        }
    }

    /**
     * 创建订单
     */
    public function create(){
        $this->isOrder();
        $product_id = $this->request->post('product_id');

        $productModel = new Product();

        $product = $productModel->where(['id' => $product_id])->find();
        if(!$product){
            $this->error(__('产品不存在'));
        }
        if($product['cycle'] == 1){
            $cycleModel = new CycleCommon();
            $cycles = $cycleModel->where(['product_id' => 0])->order('id ASC')->select();
            $product['cycles'] = $cycles;
        }else{
            $cycleModel = new Cycle();
            $cycles = $cycleModel->where(['product_id' => $product_id])->order('id ASC')->select();
            $product['cycles'] = $cycles;
        }

        $this->success('', $product);
    }

    /**
     * 周期详情
     */
    public function cycleDetail(){
        $cycle_id = $this->request->post('cycle_id');
        $cycle = $this->request->post('cycle');
        if($cycle == 1){
            $cycleModel = new CycleCommon();
        }else{
            $cycleModel = new Cycle();
        }
        $cycle = $cycleModel->where(['id' => $cycle_id])->find();
        $this->success('', $cycle);
    }

    /**
     * 提交订单
     */
    public function submit(){
        $this->isOrder();
        $product_id = $this->request->post('product_id');
        $cycle_id = $this->request->post('cycle_id');
        $type = $this->request->post('type');
        // $number = $this->request->post('number');
        $bet_amount = $this->request->post('bet_amount');
        // $open_price = $this->request->post('open_price');

        $user_id = $this->auth->id;

        if($bet_amount > $this->auth->money){
            $this->error(__('余额不足，请先充值'));
        }

        $productModel = new Product();

        $product = $productModel->where(['id' => $product_id])->find();
        if(!$product){
            $this->error(__('产品不存在'));
        }
        if($product['cycle'] == 1){
            $cycleModel = new CycleCommon();
        }else{
            $cycleModel = new Cycle();
        }
        $cycle = $cycleModel->where(['id' => $cycle_id])->find();
        if(!$cycle){
            $this->error(__('周期不存在'));
        }
        if($bet_amount > $cycle['max_amount']){
            $this->error(__('当前投注最大金额为%s',$cycle['max_amount']));
        }
        if($bet_amount < $cycle['min_amount']){
            $this->error(__('当前投注最小金额为%s',$cycle['min_amount']));
        }
        if($cycle['type'] == 1){
            $reward_amount = bcmul($bet_amount, $cycle['wdds'], 2);
            $compensate_amount = bcmul($bet_amount, $cycle['odds'], 2);
        }else{
            $reward_amount = $bet_amount;
            $compensate_amount = $bet_amount;
        }

        $url = "https://api.huobi.pro/market/detail/merged?symbol=".$product['code'];
        $res = Http::get($url);
        $result = json_decode($res, true);
        $open_price = 0;
        if($result && $result['tick']){
            $open_price = $result['tick']['close'];
        }
        // $redis = new Redis(['select'=>12]);
        // $key = "huobi:ticker:".$product['code'];
        // $data = $redis->get($key);
        // $result = json_decode($data, true);
        // $open_price = 0;
        // if($result){
        //     $open_price = $result['lastPrice'];
        // }

        $open_time = time();
        // $close_time = $open_time+$cycle['period'];

        $orderModel = new OrderModel();
        $data = [
            'order_no' => $orderModel->getOrderSn(),
            'user_id' => $user_id,
            'product_id' => $product_id,
            'cycle_id' => $cycle_id,
            'cycle_type' => $cycle['type'],
            'period' => $cycle['period'],
            'odds' => $cycle['odds'],
            'wdds' => $cycle['wdds'],
            'type' => $type,
            'number' => 0,
            'bet_amount' => $bet_amount,
            'reward_amount' => $reward_amount,
            'compensate_amount' => $compensate_amount,
            'open_price' => $open_price,
            'open_time' => $open_time,
            // 'close_time' => $close_time,
        ];

        $res = false;
        Db::startTrans();
        try {
            $res = $orderModel->allowField(true)->save($data);
            if($res) {
                $order = $orderModel->where(['id' => $orderModel->id])->find();
                // 扣除余额
                $userModel = new \app\common\model\User;
                $res1 = $userModel->money($order['bet_amount'], $user_id, $order['id'], 0, 'order', "下单支付扣除余额");
                if (!$res1) {
                    $this->error(__('扣除余额失败'));
                }

                // 更新订单状态
                $order->status = 1;
                $order->pay_time = time();
                $order->close_time = $order->open_time + $order->period;
                $order->save();

                // 添加队列
                
                $later = $order->period;
                Queue::later($later, '\app\admin\job\OrderAutoClose', $order, 'OrderAutoCloseQueue');
            }
            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            $this->error($e->getMessage());
        }

        if($res){
            $this->success(__('购买成功'),$order);
        }else{
            $this->error(__('购买失败'));
        }
    }

    /**
     * 支付
     */
    public function pay()
    {
        $order_id = $this->request->post('order_id');
        $orderModel = new OrderModel();
        $user_id = $this->auth->id;
        $order = $orderModel->where(['id' => $order_id])->find();
        if(!$order){
            $this->error(__('订单不存在'));
        }

        // 扣除余额
        $userModel = new \app\common\model\User;
        $res = $userModel->money($order['bet_amount'], $user_id, $order_id,0,'order',"下单支付扣除余额");
        if(!$res){
            $this->error(__('扣除余额失败'));
        }

        // 更新订单状态
        $order->status = 1;
        $order->pay_time = time();
        $order->close_time = $order->open_time+$order->period;
        $order->save();

        // 添加队列
        $later = $order->period;
        Queue::later($later,'\app\admin\job\OrderAutoClose',$order,'OrderAutoClose');

        $this->success(__('支付成功'),$order);
    }

    /**
     * 我的订单列表
     */
    public function myOrderList()
    {
        $status = $this->request->get('status','all');
        $product_id = $this->request->get('product_id');
        $date = $this->request->get('date'); //日期
        $page = $this->request->get('page', 1);
        $limit = $this->request->get('limit', 20);
        $lang = $this->request->langset();
        $user_id = $this->auth->id;

        $orderModel = new OrderModel();
        $where = ['user_id' => $user_id];

        if($status != 'all'){
            $where['status'] = $status;
        }

        if($date){
            //条件在日期内
            $start_time = strtotime($date);
            $end_time = strtotime($date.' +1 day')-1;
            $where['createtime'] = ['between',[$start_time,$end_time]];
        }

        if($product_id){
            // $where['product_id'] = $product_id;
        }

        $count = $orderModel->where($where)->count();
        $list = $orderModel->where($where)->order('id DESC')->page($page, $limit)->select();
        foreach ($list as &$row){
            $row->hidden(['is_loss']);
            $product = (new Product())->field('id,name')->where('id',$row->product_id)->find();
            $product_name = $product['name'];
            $names = json_decode($product_name, true);
            if ($names) {
                $product['name'] = $names[0]['name'];
                foreach ($names as $n) {
                    if ($n['lang'] == $lang) {
                        $product['name'] = $n['name'];
                    }
                }
            }
            $row->product = $product;
        }

        $data = [
            'count' => $count,
            'list' => $list
        ];

        $this->success(__('请求成功'),$data);
    }



    /**
     * 订单详情
     */
    public function orderDetail()
    {
        $order_id = $this->request->get('order_id');

        $orderModel = new OrderModel();

        $order = $orderModel->where(['id' => $order_id])->find();

        if(!$order){
            $this->error(__('订单不存在'));
        }
        $order->hidden(['is_loss']);
        // if($order['open_result'] == 0){
        //     $this->error(__('订单未结算'));
        // }

        $this->success(__('请求成功'),$order);
    }
}
