<?php

namespace app\api\controller;

use app\admin\model\Admin;
use app\admin\model\Currency;
use app\admin\model\Lang;
use app\admin\model\user\Card;
use app\admin\model\user\Notice;
use app\admin\model\user\Recharge;
use app\admin\model\user\Verified;
use app\admin\model\user\Wallet;
use app\admin\model\user\Withdraw;
use app\api\model\UserBill;
use app\common\controller\Api;
use app\common\library\Ems;
use app\common\library\Sms;
use DateTime;
use fast\Random;
use think\Config;
use think\Db;
use think\Validate;

/**
 * 会员接口
 */
class User extends Api
{
    protected $noNeedLogin = ['index', 'login', 'mobilelogin', 'register', 'resetpwd', 'changeemail', 'changemobile', 'third'];
    protected $noNeedRight = '*';

    public function _initialize()
    {
        parent::_initialize();

        // if (!Config::get('fastadmin.usercenter')) {
        //     $this->error(__('User center already closed'));
        // }

    }

    /**
     * 会员中心
     */
    public function index()
    {
        $register_switch = config('site.register_switch');
        $data = [
            'name' => config('site.name'),
            'logo' => cdnurl(config('site.logo')),
            'h5_url' => config('site.h5_url'),
            'kefu_url' => config('site.kefu_url'),
            'register_switch' => $register_switch
        ];

        $this->success('', $data);
    }

    /**
     * 会员登录
     *
     * @ApiMethod (POST)
     * @param string $account  账号
     * @param string $password 密码
     */
    public function login()
    {
        $account = $this->request->post('account');
        $password = $this->request->post('password');
        if (!$account || !$password) {
            $this->error(__('Invalid parameters'));
        }
        $ret = $this->auth->login($account, $password);
        if ($ret) {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('登录成功'), $data);
        } else {
            $this->error(__($this->auth->getError()));
        }
    }

    /**
     * 手机验证码登录
     *
     * @ApiMethod (POST)
     * @param string $mobile  手机号
     * @param string $captcha 验证码
     */
    public function mobilelogin()
    {
        $mobile = $this->request->post('mobile');
        $captcha = $this->request->post('captcha');
        if (!$mobile || !$captcha) {
            $this->error(__('Invalid parameters'));
        }
        if (!Validate::regex($mobile, "^1\d{10}$")) {
            $this->error(__('Mobile is incorrect'));
        }
        if (!Sms::check($mobile, $captcha, 'mobilelogin')) {
            $this->error(__('Captcha is incorrect'));
        }
        $user = \app\common\model\User::getByMobile($mobile);
        if ($user) {
            if ($user->status != 'normal') {
                $this->error(__('Account is locked'));
            }
            //如果已经有账号则直接登录
            $ret = $this->auth->direct($user->id);
        } else {
            $ret = $this->auth->register($mobile, Random::alnum(), '', $mobile, []);
        }
        if ($ret) {
            Sms::flush($mobile, 'mobilelogin');
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Logged in successful'), $data);
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 注册用户
     *
     * @ApiMethod (POST)
     * @param string $username 用户名
     * @param string $password 密码
     * @param string $email    邮箱
     * @param string $mobile   手机号
     * @param string $code     验证码
     */
    public function register()
    {
        $type = $this->request->post('type','email');
        $password = $this->request->post('password');
        $code = $this->request->post('code','');

        $mobile = '';
        $email = '';
        // $username = '';

        if (!$password) {
            $this->error(__('参数错误'));
        }
        if($type == 'mobile'){
            $mobile = $this->request->post('mobile');
            if (!$mobile) {
                $this->error(__('参数错误'));
            }
            $username = $mobile;
        }elseif($type == 'account'){
            $username = $this->request->post('account');
            if (!$username) {
                $this->error(__('参数错误'));
            }
        }else{
            $email = $this->request->post('email');
            $captcha = $this->request->post('captcha');
            if ($email && !Validate::is($email, "email")) {
                $this->error(__('邮箱不正确'));
            }
            // $ret = Ems::check($email, $captcha, 'register');
            // if (!$ret) {
            //     $this->error(__('验证码不正确'));
            // }
            // Ems::flush($email, 'register');
            $username = $email;
        }
        // if (!$username || !$password) {
        //     $this->error(__('Invalid parameters'));
        // }
        // if ($mobile && !Validate::regex($mobile, "^1\d{10}$")) {
        //     $this->error(__('Mobile is incorrect'));
        // }
        // $ret = Sms::check($mobile, $code, 'register');
        // if (!$ret) {
        //     $this->error(__('Captcha is incorrect'));
        // }


        $extend = [];
        if($code){
            $agent = (new Admin())->where(['code'=>$code])->find();
            if(!$agent){
                $this->error(__('无效邀请码'));
            }
            $extend = ['agent_id'=>$agent->id];
        }

        $ret = $this->auth->register($username, $password, $email, $mobile, $extend);
        if ($ret) {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('注册成功'), $data);
        } else {
            $this->error(__($this->auth->getError()));
        }
    }

    /**
     * 退出登录
     * @ApiMethod (POST)
     */
    public function logout()
    {
        if (!$this->request->isPost()) {
            $this->error(__('参数错误'));
        }
        $this->auth->logout();
        $this->success(__('登出成功'));
    }

    /**
     * 修改会员个人信息
     *
     * @ApiMethod (POST)
     * @param string $avatar   头像地址
     * @param string $username 用户名
     * @param string $nickname 昵称
     * @param string $bio      个人简介
     */
    public function profile()
    {
        $user = $this->auth->getUser();
        $username = $this->request->post('username');
        $nickname = $this->request->post('nickname');
        $bio = $this->request->post('bio');
        $avatar = $this->request->post('avatar', '', 'trim,strip_tags,htmlspecialchars');
        if ($username) {
            $exists = \app\common\model\User::where('username', $username)->where('id', '<>', $this->auth->id)->find();
            if ($exists) {
                $this->error(__('Username already exists'));
            }
            $user->username = $username;
        }
        if ($nickname) {
            $exists = \app\common\model\User::where('nickname', $nickname)->where('id', '<>', $this->auth->id)->find();
            if ($exists) {
                $this->error(__('Nickname already exists'));
            }
            $user->nickname = $nickname;
        }
        $user->bio = $bio;
        $user->avatar = $avatar;
        $user->save();
        $this->success();
    }

    /**
     * 修改邮箱
     *
     * @ApiMethod (POST)
     * @param string $email   邮箱
     * @param string $captcha 验证码
     */
    public function changeemail()
    {
        $user = $this->auth->getUser();
        $email = $this->request->post('email');
        $captcha = $this->request->post('captcha');
        if (!$email || !$captcha) {
            $this->error(__('参数错误'));
        }
        if (!Validate::is($email, "email")) {
            $this->error(__('邮箱不正确'));
        }
        if (\app\common\model\User::where('email', $email)->where('id', '<>', $user->id)->find()) {
            $this->error(__('邮箱已存在'));
        }
        $result = Ems::check($email, $captcha, 'changeemail');
        if (!$result) {
            $this->error(__('验证码不正确'));
        }
        $verification = $user->verification;
        $verification->email = 1;
        $user->verification = $verification;
        $user->email = $email;
        $user->save();

        Ems::flush($email, 'changeemail');
        $this->success();
    }

    /**
     * 修改手机号
     *
     * @ApiMethod (POST)
     * @param string $mobile  手机号
     * @param string $captcha 验证码
     */
    public function changemobile()
    {
        $user = $this->auth->getUser();
        $mobile = $this->request->post('mobile');
        $captcha = $this->request->post('captcha');
        if (!$mobile || !$captcha) {
            $this->error(__('Invalid parameters'));
        }
        if (!Validate::regex($mobile, "^1\d{10}$")) {
            $this->error(__('Mobile is incorrect'));
        }
        if (\app\common\model\User::where('mobile', $mobile)->where('id', '<>', $user->id)->find()) {
            $this->error(__('Mobile already exists'));
        }
        $result = Sms::check($mobile, $captcha, 'changemobile');
        if (!$result) {
            $this->error(__('Captcha is incorrect'));
        }
        $verification = $user->verification;
        $verification->mobile = 1;
        $user->verification = $verification;
        $user->mobile = $mobile;
        $user->save();

        Sms::flush($mobile, 'changemobile');
        $this->success();
    }

    /**
     * 第三方登录
     *
     * @ApiMethod (POST)
     * @param string $platform 平台名称
     * @param string $code     Code码
     */
    public function third()
    {
        $url = url('user/index');
        $platform = $this->request->post("platform");
        $code = $this->request->post("code");
        $config = get_addon_config('third');
        if (!$config || !isset($config[$platform])) {
            $this->error(__('Invalid parameters'));
        }
        $app = new \addons\third\library\Application($config);
        //通过code换access_token和绑定会员
        $result = $app->{$platform}->getUserInfo(['code' => $code]);
        if ($result) {
            $loginret = \addons\third\library\Service::connect($platform, $result);
            if ($loginret) {
                $data = [
                    'userinfo'  => $this->auth->getUserinfo(),
                    'thirdinfo' => $result
                ];
                $this->success(__('Logged in successful'), $data);
            }
        }
        $this->error(__('Operation failed'), $url);
    }

    /**
     * 重置密码
     *
     * @ApiMethod (POST)
     * @param string $mobile      手机号
     * @param string $newpassword 新密码
     * @param string $captcha     验证码
     */
    public function resetpwd()
    {
        $type = $this->request->post("type", "email");
        $mobile = $this->request->post("mobile");
        $email = $this->request->post("email");
        $newpassword = $this->request->post("newpassword");
        $captcha = $this->request->post("captcha");
        if (!$newpassword || !$captcha) {
            $this->error(__('参数错误'));
        }
        //验证Token
        if (!Validate::make()->check(['newpassword' => $newpassword], ['newpassword' => 'require|regex:\S{6,30}'])) {
            $this->error(__('密码长度必须在6-30位之间，不能包含空格'));
        }
        if ($type == 'mobile') {
            if (!Validate::regex($mobile, "^1\d{10}$")) {
                $this->error(__('手机号不正确'));
            }
            $user = \app\common\model\User::getByMobile($mobile);
            if (!$user) {
                $this->error(__('用户不存在'));
            }
            $ret = Sms::check($mobile, $captcha, 'resetpwd');
            if (!$ret) {
                $this->error(__('验证码不正确'));
            }
            Sms::flush($mobile, 'resetpwd');
        } else {
            if (!Validate::is($email, "email")) {
                $this->error(__('邮箱不正确'));
            }
            $user = \app\common\model\User::getByEmail($email);
            if (!$user) {
                $this->error(__('用户不存在'));
            }
            $ret = Ems::check($email, $captcha, 'resetpwd');
            if (!$ret) {
                $this->error(__('验证码不正确'));
            }
            Ems::flush($email, 'resetpwd');
        }
        //模拟一次登录
        $this->auth->direct($user->id);
        $ret = $this->auth->changepwd($newpassword, '', true);
        if ($ret) {
            $this->success(__('重置密码成功'));
        } else {
            $this->error(__($this->auth->getError()));
        }
    }

    /**
     * 修改密码
     * @ApiMethod (POST)
     *
     * @param string $oldpassword 旧密码
     * @param string $newpassword 新密码
     */
    public function changepwd()
    {
        $oldpassword = $this->request->post("oldpassword");
        $newpassword = $this->request->post("newpassword");

        if(!$newpassword || !$oldpassword){
            $this->error(__('参数错误'));
        }

        $ret = $this->auth->changepwd($newpassword, $oldpassword);
        if ($ret) {
            $this->success(__('修改密码成功'));
        } else {
            $this->error(__($this->auth->getError()));
        }
    }

    /**
     * 设置支付密码
     */
    public function setpaypwd()
    {
        $pay_password = $this->request->post("pay_password");
        // $email = $this->request->post("email");
        // $captcha = $this->request->post("captcha");

        if (!$pay_password) {
            $this->error(__('参数错误'));
        }
        //验证Token
        if (!Validate::make()->check(['pay_password' => $pay_password], ['pay_password' => 'require|regex:\S{6}'])) {
            $this->error(__('支付密码必须是6位数字'));
        }

        // if (!Validate::is($email, "email")) {
        //     $this->error(__('邮箱不正确'));
        // }
        // $user = \app\common\model\User::getByEmail($email);
        // if (!$user) {
        //     $this->error(__('用户不存在'));
        // }
        // $ret = Ems::check($email, $captcha, 'resetpad');
        // if (!$ret) {
        //     $this->error(__('验证码不正确'));
        // }
        // Ems::flush($email, 'resetpad');
        $user = $this->auth->getUser();
        $user->pay_password = md5($pay_password);
        $user->save();
        $this->success(__('设置支付密码成功'));
    }

    /**
     * 修改支付密码
     */
    public function changepaypwd()
    {
        $old_pay_password = $this->request->post("old_pay_password");
        $new_pay_password = $this->request->post("pay_password");

        if(!$old_pay_password || !$new_pay_password){
            $this->error(__('参数错误'));
        }

        if($old_pay_password == $new_pay_password){
            $this->error(__('新旧密码不能相同'));
        }

        //验证Token
        if (!Validate::make()->check(['pay_password' => $new_pay_password], ['pay_password' => 'require|regex:\S{6}'])) {
            $this->error(__('支付密码必须是6位数字'));
        }

        $user = $this->auth->getUser();
        if($user->pay_password != md5($old_pay_password)){
            $this->error(__('旧支付密码错误'));
        }

        $user->pay_password = md5($new_pay_password);
        $ret = $user->save();
        if ($ret) {
            $this->success(__('修改支付密码成功'));
        } else {
            $this->error(__('修改支付密码失败'));
        }
    }

    /**
     * 实名信息
     */
    public function verified()
    {
        $user_id = $this->auth->id;
        $verifiedModel = new Verified();
        $verified = $verifiedModel->where('user_id', $user_id)->find();
        if ($this->request->isPost()) {
            $data = $this->request->post();
            $data['user_id'] = $user_id;
            Db::startTrans();
            try {
                if($verified){
                    $verified->allowField(true)->save($data);
                }else{
                    $verifiedModel->allowField(true)->save($data);
                }

                Db::commit();
            } catch (\Exception $e) {
                Db::rollback();
                $this->error($e->getMessage());
            }

            $this->success(__('提交成功'), $verified);
        }

        $this->success(__('请求成功'), $verified);
    }


    /**
     * 我的银行卡
     */
    public function myBankCard(): void
    {
        $page = $this->request->get('page', 1);
        $limit = $this->request->get('limit', 10);

        $user_id = $this->auth->id;
        $cardModel = new Card();
        $where = ['user_id' => $user_id];

        $count = $cardModel->where($where)->count();
        $list = $cardModel->where($where)->page($page,$limit)->select();
        $data = [
            'count' => $count,
            'list' => $list,
        ];
        $this->success(__('请求成功'), $data);
    }

    /**
     * 添加银行卡
     */
    public function addBankCard(): void
    {
        //判断银行卡数量不能超过上限
        $cardModel = new Card();
        $count = $cardModel->where('user_id', $this->auth->id)->count();
        if($count > config('site.max_card')){
            $this->error(__('绑定的银行卡数量不能超过 %s', config('site.max_card')));
        }
        if ($this->request->isPost()) {
            $data = $this->request->post();
            $data['user_id'] = $this->auth->id;
            Db::startTrans();
            try {
                $cardModel->save($data);

                Db::commit();
            }catch (\Exception $e) {
                Db::rollback();
                $this->error($e->getMessage());
            }

            $this->success(__('提交成功'));
        }else{
            $this->error(__('请求错误'));
        }
    }

    /**
     * 修改银行卡
     */
    public function editBankCard(): void
    {
        $id = $this->request->param('id');
        $cardModel = new Card();
        $card = $cardModel->where('id', $id)->find();
        if (!$card) {
            $this->error(__('参数错误'));
        }
        if ($this->request->isPost()) {
            $data = $this->request->post();
            $data['user_id'] = $this->auth->id;
            Db::startTrans();
            try {
                $card->save($data);
                Db::commit();
            } catch (\Exception $e) {
                Db::rollback();
                $this->error($e->getMessage());
            }

            $this->success(__('提交成功'));
        }
        $this->success(__('请求成功'), $card);
    }

    /**
     * 删除银行卡
     */
    public function delBankCard(): void
    {
        $id = $this->request->get('id');
        $cardModel = new Card();
        $card = $cardModel->where('id', $id)->find();
        if ($card) {
            $card->delete();
            $this->success(__('删除成功'));
        } else {
            $this->error(__('参数错误'));
        }
    }

    /**
     * 我的钱包
     */
    public function myWallet(): void
    {
        $page = $this->request->get('page', 1);
        $limit = $this->request->get('limit', 10);

        $user_id = $this->auth->id;
        $walletModel = new Wallet();
        $currencyModel = new Currency();
        $where = ['user_id' => $user_id,'status' => 1];

        $count = $walletModel->where($where)->count();
        $list = $walletModel->where($where)->order('id DESC')->page($page,$limit)->select();

        foreach ($list as $row){
            $currency = $currencyModel->where(['id'=>$row['currency_id'],'status'=>1])->find();
            $row['currency'] = $currency ? $currency['currency'] : '';
        }

        $data = [
            'count' => $count,
            'list' => $list,
        ];

        $this->success('', $data);
    }

    /**
     * 数字货币
     */
    public function currency(): void
    {
        $digitalCurrency = (new Currency)->field('id,currency')->where(['status'=>1])->order('id DESC')->select();
        $this->success('', $digitalCurrency);
    }

    /**
     * 添加钱包
     */
    public function addWallet(): void
    {
        $walletModel = new Wallet();
        if ($this->request->isPost()) {
            $data = $this->request->post();
            $data['user_id'] = $this->auth->id;
            Db::startTrans();
            try {
                $walletModel->save($data);

                Db::commit();
            } catch (\Exception $e) {
                Db::rollback();
                $this->error($e->getMessage());
            }

            $this->success(__('提交成功'));
        }else{
            $this->error(__('请求错误'));
        }
    }

    /**
     * 修改钱包
     */
    public function editWallet(): void
    {
        $id = $this->request->param('id');
        $walletModel = new Wallet();
        $wallet = $walletModel->where('id', $id)->find();
        if (!$wallet) {
            $this->error(__('参数错误'));
        }
        if ($this->request->isPost()) {
            $data = $this->request->post();
            $data['user_id'] = $this->auth->id;
            Db::startTrans();
            try {
                $wallet->save($data);
                Db::commit();
            } catch (\Exception $e) {
                Db::rollback();
                $this->error($e->getMessage());
            }

            $this->success(__('提交成功'));
        }
        $this->success(__('请求成功'), $wallet);
    }

    /**
     * 删除钱包
     */
    public function delWallet(): void
    {
        $id = $this->request->get('id');
        $walletModel = new Wallet();
        $wallet = $walletModel->where('id', $id)->find();
        if ($wallet) {
            $wallet->delete();
            $this->success(__('删除成功'));
        } else {
            $this->error(__('参数错误'));
        }
    }

    /**
     * 判断是否在可充值时间
     */
    public function isRecharge()
    {
        $user_id = $this->auth->id;
        //判断今天是否可充值
        $ban_rw_days = config('site.ban_rw_day');  //禁止充值时间
        // print_r($ban_rw_day);
        // $ban_rw_days = explode(',', $ban_rw_day);
        if($ban_rw_days){
            if(in_array('weekday',$ban_rw_days)){
                //工作日不可充值
                $this->error(__('充值通道暂时关闭'));
            }
            if(in_array('weekend',$ban_rw_days)){
                //周六或周日不可充值
                $today = date('N');
                // 判断是否是周六或周日
                if ($today == 6 || $today == 7) {
                    $this->error(__('周六周日不可充值'));
                }
            }
            if(in_array('holiday',$ban_rw_days)){
                //节假日不可充值
                $holiday = config('site.holiday');
                $holidays = explode(',', $holiday);
                $today = date('m-d');
                if(in_array($today,$holidays)){
                    $this->error(__('节假日不可充值'));
                }
            }
        }

        //判断是否可充值时间区间
        $recharge_time_range = config('site.recharge_time_range'); //可充值时间区间
        $recharge_time_ranges = explode('-', $recharge_time_range);
        if($recharge_time_ranges){
            $now = date('H:i');
            if(strtotime($now) < strtotime($recharge_time_ranges[0]) || strtotime($now) > strtotime($recharge_time_ranges[1])){
                $this->error(__('可充值时间段：'.$recharge_time_range));
            }
        }

        //判断是否超过可充值次数
        $rw_every_day = config('site.rw_every_day'); //每天可充值次数
        //今天已充值次数
        $recharge_count = (new Recharge())->where('user_id', $user_id)->whereTime('createtime', 'today')->count();
        if($recharge_count >= $rw_every_day){
            $this->error(__('今天已超过可充值次数，请明天再试'));
        }
    }

    /**
     * 充值信息
     */
    public function rechargeInfo()
    {
        //货币列表
        $currency = (new Currency)->where(['status'=>1])->order('id DESC')->select();
        //充值银行卡信息
        $card['bank_name'] = config('site.bank_name');
        $card['bank_account'] = config('site.bank_account');
        $card['bank_card'] = config('site.bank_card');

        $data = [
            'currency' => $currency,
            'card' => $card,
        ];
        $this->success('', $data);
    }

    /**
     * 充值
     *
     * @ApiMethod (POST)
     */
    public function recharge(){
        $this->isRecharge();
        $type = $this->request->post('type',1);
        $price = $this->request->post('price',0.00);
        $image = $this->request->post('image','');
        $user_id = $this->auth->id;

        $model = new Recharge;

        $data = [
            'order_sn'=>$model->getOrderSn(),
            'user_id'=>$user_id,
            'type'=>$type,
            'price'=>$price,
            'image' => $image,
        ];
        if($type == 1){
            // $network = $this->request->post('network');
            $currency = $this->request->post('currency');
            $blockchain = $this->request->post('blockchain');
            // $data['network'] = $network;
            $data['currency'] = $currency;
            $data['blockchain'] = $blockchain;
        }else{
            $bank_account = $this->request->post('bank_account');
            $bank_card = $this->request->post('bank_card');
            $bank_name = $this->request->post('bank_name');
            $data['bank_account'] = $bank_account;
            $data['bank_card'] = $bank_card;
            $data['bank_name'] = $bank_name;
        }
        $model->allowField(true)->save($data);

        $this->success(__('充值请求已发送，请等待审核'));
    }

    /**
     * 充值记录
     *
     * @ApiMethod (GET)
     *
     * @param int $page 页码
     * @param int $limit 每页数量
     */
    public function rechargeLog(){
        $status = $this->request->get('status','all');
        $page = $this->request->get('page',1);
        $limit = $this->request->get('limit',20);

        $where = ['user_id' => $this->auth->id];

        if($status != 'all'){
            $where['status'] = $status;
        }

        $rechargeModel = new Recharge;

        $count = $rechargeModel->where($where)->count();
        $list = $rechargeModel->where($where)->order('id DESC')->page($page,$limit)->select();

        $data = [
            'total' => $count,
            'list' => $list
        ];

        $this->success(__('请求成功'), $data);
    }

    /**
     * 判断是否在可提现时间
     */
    public function isWithdraw()
    {
        $user_id = $this->auth->id;
        //判断今天是否可提现
        $ban_rw_days = config('site.ban_rw_day');  //禁止提现时间
        // $ban_rw_days = explode(',', $ban_rw_day);
        if($ban_rw_days){
            if(in_array('weekday',$ban_rw_days)){
                //工作日不可充值
                $this->error(__('提现通道暂时关闭'));
            }
            if(in_array('weekend',$ban_rw_days)){
                //周六或周日不可充值
                $today = date('N');
                // 判断是否是周六或周日
                if ($today == 6 || $today == 7) {
                    $this->error(__('周六周日不可提现'));
                }
            }
            if(in_array('holiday',$ban_rw_days)){
                //节假日不可充值
                $holiday = config('site.holiday');
                $holidays = explode(',', $holiday);
                $today = date('m-d');
                if(in_array($today,$holidays)){
                    $this->error(__('节假日不可提现'));
                }
            }
        }

        //判断是否可提现时间区间
        $withdraw_time_range = config('site.withdraw_time_range'); //可提现时间区间
        $withdraw_time_ranges = explode('-', $withdraw_time_range);
        if($withdraw_time_ranges){
            $now = date('H:i');
            if(strtotime($now) < strtotime($withdraw_time_ranges[0]) || strtotime($now) > strtotime($withdraw_time_ranges[1])){
                $this->error(__('可提现时间段：'.$withdraw_time_range));
            }
        }

        //判断是否超过可提现次数
        $rw_every_day = config('site.rw_every_day'); //每天可提现次数
        //今天已提现次数
        $withdraw_count = (new Withdraw())->where('user_id', $user_id)->whereTime('createtime', 'today')->count();
        if($withdraw_count >= $rw_every_day){
            $this->error(__('今天已超过可提现次数，请明天再试'));
        }
    }

    /**
     * 提现信息
     */
    public function withdrawInfo()
    {
        $data = [
            'wfee' => config('site.wfee'),
            'balance' => $this->auth->money,
        ];
        $this->success('', $data);
    }

    /**
     * 提现
     */
    public function withdraw(){
        $this->isWithdraw();
        if($this->request->isPost()){
            $type = $this->request->post('type',1);
            $price = $this->request->post('price',0.00); //提现金额
            $user_id = $this->auth->id;

            //判断余额是否足够
            $money = $this->auth->money;
            if($money < $price){
                $this->error(__('余额不足'));
            }

            $wfee = config('site.wfee');
            $fee_price = bcmul($price,$wfee,2);
            //扣除手续费
            $real_price = bcsub($price,$fee_price,2);

            $model = new Withdraw();
            $data = [
                'order_sn'=>$model->getOrderSn(),
                'user_id'=>$user_id,
                'type'=>$type,
                'price'=>$price,
                'fee' => $fee_price,
                'real_price' => $real_price,
                'mark' => __('提现金额')." $price,".__('手续费')." $fee_price,".__('实际到账金额')." $real_price"
            ];
            if($type == 1){
                // $network = $this->request->post('network');
                $currency = $this->request->post('currency');
                $blockchain = $this->request->post('blockchain');
                // $data['network'] = $network;
                $data['currency'] = $currency;
                $data['blockchain'] = $blockchain;
            }else{
                $bank_account = $this->request->post('bank_account');
                $bank_card = $this->request->post('bank_card');
                $bank_name = $this->request->post('bank_name');
                $data['bank_account'] = $bank_account;
                $data['bank_card'] = $bank_card;
                $data['bank_name'] = $bank_name;
            }

            $res = $model->allowField(true)->save($data);
            if($res) {
                //减少余额
                $userModel = new \app\common\model\User;
                $userModel->money($price, $user_id, $model->id,0,'withdraw', "提现扣除余额");
            }
            $this->success(__('提现请求已发送，请等待审核'));
        }
    }

    /**
     * 提现记录
     */
    public function withdrawLog(){
        $status = $this->request->get('status','all');
        $page = $this->request->get('page',1);
        $limit = $this->request->get('limit',20);

        $where = ['user_id' => $this->auth->id];
        if($status != 'all'){
            $where['status'] = $status;
        }

        $withdrawModel = new Withdraw();

        $count = $withdrawModel->where($where)->count();
        $list = $withdrawModel->where($where)->order('id DESC')->page($page,$limit)->select();

        $data = [
            'total' => $count,
            'list' => $list
        ];

        $this->success(__('请求成功'), $data);
    }

    /**
     * 验证支付密码
     */
    public function verifyPay()
    {
        $pay_password = $this->request->post('pay_password');
        $user = $this->auth->getUser();

        if (!$user['pay_password']) {
            $this->error(__('请先设置支付密码'));
        }
        if (md5($pay_password) != $user['pay_password']) {
            $this->error(__('支付密码错误'));
        }

        $this->success(__('支付密码正确'));
    }

    /**
     * 消息通知
     *
     * @ApiMethod (GET)
     * @param int $is_see 查看状态
     * @param int $page 页码
     * @param int $limit 每页数量
     */
    public function notice()
    {
        $is_see = $this->request->get('is_see', 'all'); //查看状态
        $page = $this->request->get('page', 1); //页码
        $limit = $this->request->get('limit', 20); //每页数量

        $where = ['user_id' => $this->auth->id];
        if($is_see != 'all'){
            $where['is_see'] = $is_see;
        }

        $noticeModel = new Notice();

        $count = $noticeModel->where($where)->count();
        $list = $noticeModel->where($where)->page($page, $limit)->order('id DESC')->select();

        foreach ($list as $v){
            $v['sender'] = __($v['sender']);
            $v['title'] = __($v['title']);
        }

        $data = [
            'total' => $count,
            'list' => $list
        ];
        $this->success(__('请求成功'),$data);
    }

    /**
     * 消息通知详情
     *
     * @ApiMethod (GET)
     * @param int $id
     */
    public function noticeDetail(){
        $id = $this->request->get('id'); //id
        $noticeModel = new Notice();
        $where = ['id' => $id];
        $info = $noticeModel->where($where)->find();
        $info['sender'] = __($info['sender']);
        $info['title'] = __($info['title']);
        $info['content'] = __($info['content']);
        if(!$info){
            $this->error(__('通知不存在'));
        }

        //已读
        $info->is_see = 1;
        $info->see_time = time();
        $info->save();

        $this->success(__('请求成功'),$info);
    }

    /**
     * 查看消息
     *
     * @ApiMethod (POST)
     * @param string $ids 通知消息id(多个用逗号隔开,all表示全部已读)
     */
    public function seeNotice()
    {
        $ids = $this->request->post('ids'); //通知消息id
        if(empty($ids)){
            $this->error(__('参数错误'));
        }
        // if($ids == 'all'){ //全部已读
        //     $where['mer_id'] = $this->auth->mer_id;
        //
        // }else{
        //     $where['id'] = ['IN',$ids];
        // }
        $noticeModel = new Notice();
        $where = ['id' => $ids];
        $info = $noticeModel->where($where)->find();
        if(!$info){
            $this->error(__('通知不存在'));
        }

        $info->is_see = 1;
        $info->see_time = time();
        $info->save();

        $info['user'] = __($info['user']);
        $info['title'] = __($info['title']);
        $info['content'] = __($info['content']);

        $this->success(__('请求成功'),$info);
    }

    /**
     * 获取用户信息
     *
     */
    public function getUserInfo()
    {
        $user_id = $this->auth->id;
        $userModel = new \app\common\model\User;
        //用户信息
        $userInfo = $userModel->field('id,username,nickname,avatar,email,mobile,gender,money,credit_score,code,pay_password')->where(['id' => $user_id])->find();
        $userInfo['have_pay'] = $userInfo['pay_password'] ? 1 : 0;
        unset($userInfo['pay_password']);

        $billModel = new UserBill();
        //今日收入-今日支出
        $today_income = $billModel->where(['user_id' => $user_id, 'type' => 'order', 'pm'=> 1])->whereTime('createtime', 'today')->sum('money');
        $today_expend = $billModel->where(['user_id' => $user_id, 'type' => 'order', 'pm'=> 0])->whereTime('createtime', 'today')->sum('money');
        $today_profit = bcsub($today_income,$today_expend,2);
        $userInfo['today_profit'] = $today_profit; //今日盈利

        //总收入-总支出
        $total_income = $billModel->where(['user_id' => $user_id, 'type' => 'order', 'pm'=> 1])->sum('money');
        $total_expend = $billModel->where(['user_id' => $user_id, 'type' => 'order', 'pm'=> 0])->sum('money');
        $total_profit = bcsub($total_income,$total_expend,2);
        $userInfo['total_profit'] = $total_profit; //总盈利
        
        //汇率转换
        $lang = $this->request->langset();
        $langInfo = (new Lang)->where(['file_name' => $lang])->find();
        $rate = $langInfo['rate'];
        $userInfo['rate_money'] = bcmul($userInfo['money'],$rate,2);
        $userInfo['money_name'] = $langInfo['money_name'];

        $userInfo['time'] = date('Y-m-d H:i:s');
        $this->success(__('用户信息'), $userInfo);
    }


    /**
     * 资金记录
     */
    public function bill()
    {
        $date = $this->request->get('date'); //日期
        $page = $this->request->get('page', 1);
        $limit = $this->request->get('limit', 20);

        $user_id = $this->auth->id;

        $billModel = new UserBill();
        $where = ['user_id' => $user_id,'type' => 'order'];
        if($date){
            //条件在日期内
            $start_time = strtotime($date);
            $end_time = strtotime($date.' +1 day')-1;
            $where['createtime'] = ['between',[$start_time,$end_time]];
        }

        $count = $billModel->where($where)->count();
        $list = $billModel->where($where)->page($page, $limit)->order('id DESC')->select();

        foreach ($list as &$v){
            $v['memo'] = __($v['memo']);
        }

        $this->success(__('请求成功'),['count' => $count, 'list' => $list]);
    }
}
