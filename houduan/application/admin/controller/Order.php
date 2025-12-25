<?php

namespace app\admin\controller;

use app\admin\model\User;
use app\common\controller\Backend;
use think\Db;
use think\Exception;
use think\exception\PDOException;
use think\exception\ValidateException;

/**
 * 订单管理
 *
 * @icon fa fa-circle-o
 */
class Order extends Backend
{

    /**
     * Order模型对象
     * @var \app\admin\model\Order
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\Order;
        $this->billModel = new \app\admin\model\user\Bill;
        $this->view->assign("typeList", $this->model->getTypeList());
        $this->view->assign("statusList", $this->model->getStatusList());
        $this->view->assign("openResultList", $this->model->getOpenResultList());
    }



    /**
     * 默认生成的控制器所继承的父类中有index/add/edit/del/multi五个基础方法、destroy/restore/recyclebin三个回收站方法
     * 因此在当前控制器中可不用编写增删改查的代码,除非需要自己控制这部分逻辑
     * 需要将application/admin/library/traits/Backend.php中对应的方法复制到当前控制器,然后进行修改
     */


    /**
     * 查看
     */
    public function index()
    {
        //当前是否为关联查询
        $this->relationSearch = true;
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if ($this->request->isAjax()) {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField')) {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();

            $isSuperAdmin = $this->auth->isSuperAdmin();
            $whereAdmin = [];
            if(!$isSuperAdmin){
                $admin_id = $this->auth->id;
                $user_ids = User::where(['agent_id' => $admin_id])->column('id');
                $whereAdmin['user_id'] = ['IN',$user_ids];
            }

            $list = $this->model
                    ->with(['user','product','cycle'])
                    ->where($where)
                    ->where($whereAdmin)
                    ->order($sort, $order)
                    ->paginate($limit);

            foreach ($list as $row) {
                $row->getRelation('user')->visible(['id','nickname']);
				$row->getRelation('product')->visible(['id','name']);
				$row->getRelation('cycle')->visible(['id','period']);

                $product_name = $row->product->name;
                $names = json_decode($product_name, true);
                if ($names) {
                    $row->product->name = $names[0]['name'];
                }
            }

            $bet_amount = $this->model->where($whereAdmin)->sum('bet_amount');
            $bet_amount = number_format($bet_amount, 2);

            $total_income = $this->billModel->where($whereAdmin)->where(['type' => 'order', 'pm'=> 1])->sum('money');
            $total_expend = $this->billModel->where($whereAdmin)->where(['type' => 'order', 'pm'=> 0])->sum('money');
            $total_profit = $total_income - $total_expend;
            $total_profit = number_format($total_profit, 2);

            $result = array("total" => $list->total(), "rows" => $list->items(), 'extend'=>['bet_amount'=>$bet_amount,'profit'=>$total_profit]);

            return json($result);
        }
        $this->assignconfig('isSuperAdmin', $this->auth->isSuperAdmin());
        return $this->view->fetch();
    }

    /**
     * 切换
     */
    public function change_loss($ids = null){
        $row = $this->model->get($ids);
        if (false === $this->request->isPost()) {
            $this->view->assign("row", $row);
            return $this->view->fetch();
        }
        $params = $this->request->post('row/a');
        if (empty($params)) {
            $this->error(__('Parameter %s can not be empty', ''));
        }
        $params = $this->preExcludeFields($params);

        $result = false;
        Db::startTrans();
        try {
            $result = $row->allowField(true)->save($params);
            Db::commit();
        } catch (ValidateException|PDOException|Exception $e) {
            Db::rollback();
            $this->error($e->getMessage());
        }
        if ($result === false) {
            $this->error(__('No rows were updated'));
        }
        $this->success();
    }
}
