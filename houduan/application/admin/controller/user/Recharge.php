<?php

namespace app\admin\controller\user;

use app\admin\model\User;
use app\common\controller\Backend;

/**
 * 用户充值管理
 *
 * @icon fa fa-circle-o
 */
class Recharge extends Backend
{

    /**
     * Recharge模型对象
     * @var \app\admin\model\user\Recharge
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\user\Recharge;
        $this->view->assign("typeList", $this->model->getTypeList());
        $this->view->assign("statusList", $this->model->getStatusList());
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
                    ->with(['user'])
                    ->where($where)
                    ->where($whereAdmin)
                    ->order($sort, $order)
                    ->paginate($limit);

            foreach ($list as $row) {
                
                $row->getRelation('user')->visible(['id','nickname']);
            }

            //待审核金额
            $unaudit = $this->model->where(['status' => 0])->where($whereAdmin)->sum('price');
            $unaudit = number_format($unaudit, 2);
            //未通过金额
            $unpass = $this->model->where(['status' => -1])->where($whereAdmin)->sum('price');
            $unpass = number_format($unpass, 2);
            //已充值金额
            $recharge = $this->model->where(['status' => 1])->where($whereAdmin)->sum('price');
            $recharge = number_format($recharge, 2);

            $result = array("total" => $list->total(), "rows" => $list->items(), "extend" => ['unaudit' => $unaudit, 'unpass' => $unpass, 'recharge' => $recharge]);

            return json($result);
        }
        return $this->view->fetch();
    }

    public function verify($ids)
    {
        if ($this->request->isPost()) {
            $params = $this->request->post('row/a');
            $row = $this->model->get(['id' => $ids]);
            $row->status = $params['status'];
            $row->admin_msg = $params['admin_msg'];
            $row->admin_id = $this->auth->id;
            $row->save();

            //通过 增加余额
            if ($params['status'] == 1) {
                $userModel = new \app\common\model\User;
                $userModel->money($row['price'], $row['user_id'], $row['id'],1,'recharge',"充值成功增加余额");
            }

            //给用户发通知
            $notice = [
                'user_id' => $row['user_id'],
                'type' => 2,
                'sender' => '系统',
                'title' => '充值审核通知',
                'content' => '您的充值已审核，请注意查看结果',
            ];
            (new \app\admin\model\user\Notice())->create($notice);

            $this->success("审核成功");
        }
        return $this->view->fetch();
    }
}
