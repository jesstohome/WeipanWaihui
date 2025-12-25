<?php

namespace app\api\controller;

use app\admin\model\product\Category as ProductCategory;
use app\admin\model\product\Product;
use app\admin\model\product\Product as ProductModel;
use app\common\controller\Api;
use fast\Http;
use Workerman\Worker;

/**
 * 首页接口
 */
class Worker extends Api
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    
    public function index()
    {
        
    }
}