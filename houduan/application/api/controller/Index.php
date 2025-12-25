<?php

namespace app\api\controller;

use app\admin\model\Agreement;
use app\admin\model\Announcement;
use app\admin\model\Company;
use app\admin\model\Help;
use app\admin\model\Lang;
use app\admin\model\News;
use app\admin\model\product\Category as ProductCategory;
use app\admin\model\product\Product;
use app\admin\model\product\Product as ProductModel;
use app\common\controller\Api;
use fast\Http;
use think\cache\driver\Redis;

/**
 * 首页接口
 */
class Index extends Api
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    protected $redis;
    /**
     * 获取redis数据
     */
    public function getRedis()
    {
        $redis = new Redis(['select'=>12]);
        // $data = $redis->get($key);
        $key2 = "huobi:kline:ethusdt:1day";
        // $data2 = $redis->get($key2);
        $data2 = $redis->getZset($key2);
        
        foreach($data2 as $v){
            // var_dump($data2);
            $a = json_decode($v,true);
            print_r($a);
        }
        // $result2 = json_decode($data2, true);
        $this->success(__('请求成功'), $data2);
    }

    /**
     * 首页
     *
     */
    public function index()
    {
        $data = [
            'name' => config('site.name'),
            'logo' => cdnurl(config('site.logo')),
        ];
        $this->success(__('请求成功'),$data);
    }

    /**
     * 首页轮播
     *
     */
    public function banner()
    {
        $banner = config('site.banner');
        foreach ($banner as &$v){
            $v = cdnurl($v);
        }
        $this->success(__('请求成功'),$banner);
    }

    /**
     * 新闻列表
     */
    public function newsList()
    {
        $type = $this->request->get('type');
        $page = $this->request->get('page');
        $limit = $this->request->get('limit');

        $where = [];
        if($type){
            $where['type'] = $type;
        }

        $model = new News();

        $count = $model->where($where)->count();
        $list = $model->where($where)->order('id DESC')->page($page, $limit)->select();

        $this->success(__('请求成功'), ['count' => $count, 'list' => $list]);
    }

    /**
     * 新闻详情
     */
    public function newsDetail()
    {
        $id = $this->request->get('id');
        $model = new News();
        $info = $model->where('id', $id)->find();
        $this->success(__('请求成功'), $info);
    }


    /**
     * 新闻
     */
    public function news()
    {
        $page = $this->request->get('page',1);
        $lang = $this->request->get('lang','zh');

        $url = 'https://www.goldcfd.cc/?exchanges=CCY' . '&page=' . $page . '&language=' . $lang;

        $res = Http::get($url);

        print_r($res);
    }


    /**
     * 语言列表
     *
     * @ApiMethod (GET)
     */
    public function languageList()
    {
        $page = $this->request->get('page',1);
        $limit = $this->request->get('limit',20);

        $model = new Lang;

        $count = $model->where(['status'=>1])->count();
        $list = $model->where(['status'=>1])->order('is_default DESC,id ASC')->page($page,$limit)->select();

        $this->success(__('请求成功'),['count'=>$count,'list'=>$list]);
    }

    /**
     * 设置语言
     *
     * @ApiMethod (GET)
     */
    public function setLanguage()
    {
        $lang = $this->request->get('lang');
        $this->success(__('请求成功'),$lang);
    }

    /**
     * 公告
     */
    public function announcement()
    {
        $lang = $this->request->langset();
        $model = new Announcement();
        $data = $model->where(['status'=>1,'lang'=>$lang])->order('id ASC')->find();
        $this->success(__('请求成功'), $data);
    }

    /**
     * 公司介绍
     */
    public function company()
    {
        $lang = $this->request->langset();
        $model = new Company();
        $data = $model->where(['status'=>1,'lang'=>$lang])->find();
        $this->success(__('请求成功'), $data);
    }

    /**
     * 帮助中心
     */
    public function help()
    {
        $lang = $this->request->langset();
        $model = new Help();
        $list = $model->where(['status'=>1,'lang'=>$lang])->select();
        $this->success(__('请求成功'), $list);
    }

    /**
     * 隐私协议
     */
    public function agreement()
    {
        $lang = $this->request->langset();
        $model = new Agreement();
        $data = $model->where(['status'=>1,'lang'=>$lang])->find();
        $this->success(__('请求成功'), $data);
    }

    /**
     * 产品分类
     */
    public function productCategory()
    {
        $lang = $this->request->langset();
        $model = new ProductCategory();
        $list = $model->where(['status'=>1])->order('id ASC')->select();
        $category = [];
        if($list) {
            foreach ($list as &$v) {
                $product_category = $v['category'];
                $categorys = json_decode($product_category, true);
                if ($categorys) {
                    foreach ($categorys as $vv) {
                        if ($vv['lang'] == $lang) {
                            $vv['id'] = $v['id'];
                            $category[] = $vv;
                        }
                    }
                }
            }
        }
        $this->success(__('请求成功'), $category);
    }

    /**
     * 热门产品
     */
    public function hotProduct()
    {
        $where = ['status'=>1,'is_hot'=>1];

        $model = new ProductModel();
        $redis = new Redis();

        $list = $model->where($where)->order("id DESC")->select();
        $code = '';
        if($list){
            $codes = array_column($list, 'code');
            $code = implode(',', $codes);

            $lang = $this->request->langset();
            foreach ($list as &$v){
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
                $url = "https://api.huobi.pro/market/history/kline?period=1min&size=100&symbol=".$v['code'];
                $res = Http::get($url);
                $result = json_decode($res, true);

                $v['kline_open'] = [];
                if($result && $result['status'] == 'ok' && $result['data'])  {
                    $kline_open = [];
                    foreach ($result['data'] as $vv){
                        $kline_open[] = $vv['close'];
                    }
                    $v['kline_open'] = $kline_open;
                }
            }

        }

        $this->success(__('请求成功'),['list'=>$list,'codes'=>$code]);
    }

    /**
     * 同步产品
     */
    public function test()
    {
        $url = 'http://192.168.2.33:8081/eod/currencyList';
        $res = Http::get($url);
        $data = json_decode($res, true);
        // print_r($data);
        $add = [];
        if($data['code'] == 200) {
            $result = $data['result'];
            $model = new Product();
            foreach ($result as $v){
                $product = $model->where(['code'=>$v['code']])->find();
                if($product){
                    continue;
                }
                $add[] = [
                    'category_id' => 4,
                    'name' => $v['name'],
                    'code' => $v['code'],
                    'link_id' => $v['id'],
                ];
            }
            // $model->allowField(true)->saveAll($add);
        }
        $this->success(__('请求成功'), $data);
    }
}
