<?php
/**
 * 文件路径： \application\admin\job\OrderAutoFinish.php
 */
namespace app\admin\job;

use app\admin\model\Order;
use app\admin\model\product\Product;
use app\common\model\User;
use fast\Http;
use think\cache\driver\Redis;
use think\Db;
use think\Exception;
use think\Log;
use think\queue\Job;

class OrderAutoClose {

    /**
     * fire方法是消息队列默认调用的方法
     * @param Job            $job      当前的任务对象
     * @param array|mixed    $data     发布任务时自定义的数据
     */
    public function fire(Job $job,$data)
    {
        // 有些消息在到达消费者时,可能已经不再需要执行了
        $isJobStillNeedToBeDone = $this->checkDatabaseToSeeIfJobNeedToBeDone($data);
        if(!$isJobStillNeedToBeDone){
            $job->delete();
            return;
        }
        $isJobDone = $this->autoFinish($data);

        if ($isJobDone) {
            // 如果任务执行成功， 记得删除任务
            $job->delete();
            //print("<info>Hello Job has been done and deleted"."</info>\n");
        }else{
            if ($job->attempts() > 3) {
                //通过这个方法可以检查这个任务已经重试了几次了
                //print("<warn>Hello Job has been retried more than 3 times!"."</warn>\n");

                $job->delete();

                // 也可以重新发布这个任务
                //print("<info>Hello Job will be availabe again after 2s."."</info>\n");
                //$job->release(2); //$delay为延迟时间，表示该任务延迟2秒后再执行
            }
        }
    }

    /**
     * 有些消息在到达消费者时,可能已经不再需要执行了
     * @param array|mixed    $data     发布任务时自定义的数据
     * @return boolean                 任务执行的结果
     */
    private function checkDatabaseToSeeIfJobNeedToBeDone($data){
        $order = Order::where(['id' => $data['id']])->lock(true)->find();
        if(!$order || $order->status != 1){ //状态错误，删除任务
            return false;
        }
        return true;
    }

    /**
     * 根据消息中的数据进行实际的业务处理...
     * 订单自动收货
     */
    private function autoFinish($data)
    {
        // $data['id']=$data['order_no'];
        Log::info('【自动归档】执行begin，订单号【' . $data['order_no'] . '】');
        # 查询订单信息
        $order = Order::where(['id' => $data['id']])->lock(true)->find();
        Db::startTrans();
        try {
            if (!$order) {
                throw new Exception('【自动归档】未查询到该订单,订单号【' . $data['order_no'] . '】');
            }
            if ($order['status'] == 2) {
                throw new Exception('【自动归档】订单已完结,订单号【' . $data['order_no'] . '】');
            }
            if ($order['status'] == 0) {
                throw new Exception('【自动归档】订单未支付,订单号【' . $data['order_no'] . '】');
            }
            if ($order['status'] == -1) {
                throw new Exception('【自动归档】订单已取消,订单号【' . $data['order_no'] . '】');
            }

            //产品code
            $product = (new Product)->where(['id' => $order->product_id])->find();
            if (!$product) {
                throw new Exception('【自动归档】产品不存在,订单号【' . $data['order_no'] . '】');
            }
            //结算
            //是否开启了强制亏损
            $is_loss = config('site.is_loss');
            $user = (new User)->where(['id' => $order->user_id])->find();
            if ($is_loss == 1  || $order->is_loss == 1 || $user->is_loss == 1) {
        
                $change_price = rand(1,10)/10;
                if($order->type == 1){ //买涨
                    $order->close_price = $order->open_price + $change_price;
                }else{//买跌
                    $order->close_price = $order->open_price - $change_price;
                }

                $order->open_result = 1; // 直接赢
                $order->close_time = time();
                $order->status = 2;
                $order->save();
            }elseif($is_loss == 2  || $order->is_loss == 2 || $user->is_loss == 2){
        
                $change_price = rand(1,10)/10;
                if($order->type == 1){ //买涨
                    $order->close_price = $order->open_price - $change_price;
                }else{//买跌
                    $order->close_price = $order->open_price + $change_price;
                }

                $order->open_result = 2; // 直接输
                $order->close_time = time();
                $order->status = 2;
                $order->save();
            } else {
                // 根据规则判断输赢
                //获取最新价格 火币取最新价格
                $url = "https://api.huobi.pro/market/detail/merged?symbol=".$product['code'];
                $res = Http::get($url);
                $result = json_decode($res, true);
                $close_price = 0;
                if($result && $result['tick']){
                    $close_price = $result['tick']['close'];
                }else{
                    $change_price = rand(1,10)/10;
                    $close_price = $order->open_price + $change_price;
                }
          
                //判断输赢
                $diff_price = $close_price - $order->open_price;
                if($order->type == 1){ //买涨
                    if($diff_price > 0){ //涨
                        $order->open_result = 1; //赢
                    }else{ //跌
                        $order->open_result = 2; //输
                    }
                }else{ //买跌
                    if($diff_price < 0){ //跌
                        $order->open_result = 1; //赢
                    }else{ //涨
                        $order->open_result = 2; //输
                    }
                }
             
                $order->close_price = $close_price;
                $order->close_time = time();
                $order->status = 2;
                $order->save();
            }

            $userModel = new \app\common\model\User;
            //返还本金
            // $userModel->money($order->bet_amount, $order->user_id, $data['id'],1,'order',"订单结算亏返还本金");
            if($order->open_result == 2){ //输
                $remaining = bcsub($order->bet_amount,$order->compensate_amount,2);  //本金 - 亏损
                //扣除余额
                // $userModel->money($order->compensate_amount, $order->user_id, $data['id'],1,'order',"订单亏损扣除余额");
                $userModel->money($remaining, $order->user_id, $data['id'],1,'order',"订单亏损返还剩余本金");
            }else{ //赢
            
                $remaining = bcadd($order->bet_amount,$order->reward_amount,2); //本金 + 盈利
                //增加余额
                // $userModel->money($order->reward_amount, $order->user_id, $data['id'],1,'order', "订单盈利增加余额");
                $userModel->money($remaining, $order->user_id, $data['id'],1,'order', "订单盈利返还本金和盈利");
            }
            
            //给用户发通知
            $notice = [
                'user_id' => $order->user_id,
                'type' => 2,
                'sender' => '系统',
                'title' => '订单结算通知',
                'content' => '您的订单已结算，请注意查看结果',
            ];
            
            (new \app\admin\model\user\Notice())->create($notice);
            Db::commit();
        } catch (Exception $exception) {
            Db::rollback();
            Log::write('【自动归档】归档失败,'.$exception->getMessage());
            return false;
        }
        Log::info('【自动归档】执行end，订单号【' . $data['order_no'] . '】');
        return true;
    }
    /**
     * 该方法用于接收任务执行失败的通知，你可以发送邮件给相应的负责人员
     * @param $jobData  string|array|...      //发布任务时传递的 jobData 数据
     */
    public function failed($jobData){
        //send_mail_to_somebody() ;

        print("Warning: Job failed after max retries. job data is :".var_export($jobData,true)."\n");
    }
}