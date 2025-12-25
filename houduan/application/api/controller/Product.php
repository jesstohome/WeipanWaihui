<?php

namespace app\api\controller;

use app\admin\model\product\Cycle;
use app\admin\model\product\CycleCommon;
use app\common\controller\Api;
use app\admin\model\product\Product as ProductModel;
use fast\Http;
use think\cache\driver\Redis;

/**
 * 产品接口
 */
class Product extends Api
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    /**
     * 产品列表
     */
    public function list(){
        $search = $this->request->get('search');
        $category_id = $this->request->get('category_id');
        $page = $this->request->get('page');
        $limit = $this->request->get('limit');

        $where = ['status'=>1];
        if($category_id){
            $where['category_id'] = $category_id;
        }

        if($search){
            $where['name'] = ['like', '%'.$search.'%'];
        }

        $model = new ProductModel();
        $redis = new Redis();

        $count = $model->where($where)->count();
        $list = $model->where($where)->order("id DESC")->page($page, $limit)->select();
        $code = '';
        if($list){
            $codes = array_column($list, 'code');
            $code = implode(',', $codes);

            $lang = $this->request->langset();
            foreach ($list as &$v) {
                $product_name = $v['name'];
                $names = json_decode($product_name, true);
                if ($names) {
                    $v['name'] = $names[0]['name'];
                    foreach ($names as $n) {
                        if ($n['lang'] == $lang) {
                            $v['name'] = $n['name'];
                        }
                    }
                }
                
                $key2 = "market.".$v['code'].".ticker";
                $data2 = $redis->getList($key2);
                $v['percentage'] = 0;
                if($data2) {
                    $key = count($data2) - 1;
                    $result2 = $data2[$key];
                    if ($result2) {
                        $result2 = json_decode($result2, true);
                        $v['price'] = $result2['Tick']['lastPrice'];
                        //涨幅
                        $v['percentage'] = $result2['Tick']['percentage'];
                    }
                }
                
                //k线
                $key3 = "market.".$v['code'].".kline.1min";
                $data3 = $redis->getList($key3);
                // $result2 = json_decode($data2, true);
                $v['kline_open'] = [];
                $kline_open = [];
                foreach ($data3 as $v3){
                    $result3 = json_decode($v3, true);
                    $kline_open[] = $result3['Tick']['close'];
                }
                $v['kline_open'] = $kline_open;
            }
        }

        $this->success(__('请求成功'),['count'=>$count,'list'=>$list,'codes'=>$code]);
    }

    /**
     * 产品详情
     */
    public function detail(){
        $id = $this->request->get('id');
        $model = new ProductModel();
        $detail = $model->where(['id'=>$id])->find();
        if(!$detail){
            $this->error(__('产品不存在'));
        }
        if($detail['cycle'] == 1){
            $cycleModel = new CycleCommon();
            $cycles = $cycleModel->where(['product_id' => 0])->order('id ASC')->select();
            $detail['cycles'] = $cycles;
        }else{
            $cycleModel = new Cycle();
            $cycles = $cycleModel->where(['product_id' => $id])->order('id ASC')->select();
            $detail['cycles'] = $cycles;
        }

        $this->success(__('请求成功'),$detail);
    }


    /**
     * k线信息
     */
    public function kline()
    {
        $code = $this->request->get('code');
        $period = $this->request->get('period','1day');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>$period,'symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 1mink线信息
     */
    public function kline_1min()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'1min','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 5mink线信息
     */
    public function kline_5min()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'5min','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 15mink线信息
     */
    public function kline_15min()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'15min','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 30mink线信息
     */
    public function kline_30min()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'30min','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 60mink线信息
     */
    public function kline_60min()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'60min','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 4hour k线信息
     */
    public function kline_4hour()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'4hour','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 1day k线信息
     */
    public function kline_1day()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'1day','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 1week k线信息
     */
    public function kline_1week()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'1week','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 1mon k线信息
     */
    public function kline_1mon()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'1mon','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }

    /**
     * 1year k线信息
     */
    public function kline_1year()
    {
        $code = $this->request->get('code');

        $url = "https://api.huobi.pro/market/history/kline";

        $res = Http::get($url,['period'=>'1year','symbol'=>$code,'size'=>100]);

        $res = json_decode($res,true);
        $this->success(__('请求成功'),$res);
    }
}
