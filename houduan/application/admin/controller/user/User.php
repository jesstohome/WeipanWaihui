<?php

namespace app\admin\controller\user;

use app\common\controller\Backend;
use app\common\library\Auth;
use think\Db;
use think\Exception;
use think\exception\PDOException;
use think\exception\ValidateException;

/**
 * 会员管理
 *
 * @icon fa fa-user
 */
class User extends Backend
{
    protected $noNeedRight = ['change_loss','report'];

    protected $relationSearch = true;
    protected $searchFields = 'id,username,nickname';

    /**
     * @var \app\admin\model\User
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\User;
        $this->rechargeModel = new \app\admin\model\user\Recharge;
        $this->withdrawModel = new \app\admin\model\user\Withdraw;
        $this->billModel = new \app\admin\model\user\Bill;
        $this->orderModel = new \app\admin\model\Order;
    }

    /**
     * 查看
     */
    public function index()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if ($this->request->isAjax()) {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField')) {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $whereAgent = [];
            if(!$this->auth->isSuperAdmin()){
                $admin_id = $this->auth->id;
                $whereAgent['agent_id'] = $admin_id;
            }else{
                $agent_id = $this->request->get('agent_id');
                if($agent_id){
                    $whereAgent['agent_id'] = $agent_id;
                }
            }

            $list = $this->model
                ->with('group,agent')
                ->where($where)
                ->where($whereAgent)
                ->order($sort, $order)
                ->paginate($limit);
            foreach ($list as $k => $v) {
                $v->avatar = $v->avatar ? cdnurl($v->avatar, true) : letter_avatar($v->nickname);
                $v->hidden(['password', 'salt']);

                $v->getRelation('agent')->visible(['id','nickname']);
            }
            $result = array("total" => $list->total(), "rows" => $list->items());

            return json($result);
        }
        $this->assignconfig('isSuperAdmin', $this->auth->isSuperAdmin());
        $this->assignconfig('agent_id', $this->request->get('agent_id'));
        return $this->view->fetch();
    }

    /**
     * 添加
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $this->token();
        }
        return parent::add();
    }

    /**
     * 编辑
     */
    public function edit($ids = null)
    {
        if ($this->request->isPost()) {
            $this->token();
        }
        $row = $this->model->get($ids);
        $this->modelValidate = false;
        if (!$row) {
            $this->error(__('No Results were found'));
        }
        $this->view->assign('groupList', build_select('row[group_id]', \app\admin\model\UserGroup::column('id,name'), $row['group_id'], ['class' => 'form-control selectpicker']));
        return parent::edit($ids);
    }

    /**
     * 删除
     */
    public function del($ids = "")
    {
        if (!$this->request->isPost()) {
            $this->error(__("Invalid parameters"));
        }
        $ids = $ids ? $ids : $this->request->post("ids");
        $row = $this->model->get($ids);
        $this->modelValidate = true;
        if (!$row) {
            $this->error(__('No Results were found'));
        }
        Auth::instance()->delete($row['id']);
        $this->success();
    }

    /**
     * 调整余额
     */
    public function change_money($ids = null){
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

            if($params['change_type'] == 1){
                $after = $params['money'] + $params['change_money'];
                $params['money'] = $after >= 0 ? $after : 0.00;
            }else{
                $after = $params['money'] - $params['change_money'];
                $params['money'] = $after >= 0 ? $after : 0.00;
            }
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

    /**
     * 报表
     */
    public function report($ids = null)
    {
        // 统计充值 提现 利润
        $total_recharge = $this->rechargeModel->where(['user_id'=>$ids,'status'=>1])->sum('price');
        $total_recharge = number_format($total_recharge, 2);
        $total_withdraw = $this->withdrawModel->where(['user_id'=>$ids,'status'=>1])->sum('price');
        $total_withdraw = number_format($total_withdraw, 2);

        $total_income = $this->billModel->where(['user_id' => $ids, 'type' => 'order', 'pm'=> 1])->sum('money');
        $total_expend = $this->billModel->where(['user_id' => $ids, 'type' => 'order', 'pm'=> 0])->sum('money');
        $total_profit = $total_income - $total_expend;
        $total_profit = number_format($total_profit, 2);

        $data = [
            'recharge' => $total_recharge,
            'withdraw' => $total_withdraw,
            'profit' => $total_profit,
        ];
        $this->view->assign('data', $data);
        return $this->view->fetch();
    }
}
