import service from '@/utils/request.js'

// 获取用户信息
export function getInfo() {
  return service({
    url: '/api/user/getUserInfo',
    method: 'get'
  })
}
// 平台信息
export function platformInfo(data) {
  return service({
    url: '/api/user/index',
    method: 'get',
    data
  })
}
// 登录
export function login(data) {
  return service({
    url: '/api/user/login',
    method: 'post',
    data
  })
}
// 发送邮箱验证码
export function emsSend(data) {
  return service({
    url: '/api/ems/send',
    method: 'post',
    data
  })
}
// 注册
export function register(data) {
  return service({
    url: '/api/user/register',
    method: 'post',
    data
  })
}
// 退出
export function logout(data) {
  return service({
    url: '/api/user/logout?lang=zh-cn',
    method: 'post',
    data
  })
}
// 重置密码
export function resetpwd(data) {
  return service({
    url: '/api/user/resetpwd',
    method: 'post',
    data
  })
}
// 修改密码
export function changepwd(data) {
  return service({
    url: '/api/user/changepwd',
    method: 'post',
    data
  })
}
// 设置支付密码
export function setpaypwd(data) {
  return service({
    url: '/api/user/setpaypwd',
    method: 'post',
    data
  })
}
// 修改支付密码
export function changepaypwd(data) {
  return service({
    url: '/api/user/changepaypwd',
    method: 'post',
    data
  })
}
// 实名信息
export function verified(data) {
  return service({
    url: '/api/user/verified',
    method: 'get',
    params: data
  })
}
// 提交 实名信息
export function postverified(data) {
  return service({
    url: '/api/user/verified',
    method: 'post',
    data
  })
}
// 我的银行卡
export function getmyBankCard(data) {
  return service({
    url: '/api/user/myBankCard',
    method: 'get',
    params: data
  })
}
// 添加银行卡
export function addBankCard(data) {
  return service({
    url: '/api/user/addBankCard',
    method: 'post',
    data
  })
}
// 银行卡信息
export function detailBankCard(data) {
  return service({
    url: '/api/user/editBankCard',
    method: 'get',
    params: data
  })
}
// 编辑 银行卡信息
export function editBankCard(data) {
  return service({
    url: '/api/user/editBankCard',
    method: 'post',
    data
  })
}
// 删除银行卡
export function delBankCard(data) {
  return service({
    url: '/api/user/delBankCard',
    method: 'get',
    params: data
  })
}
// 我的钱包
export function myWallet(data) {
  return service({
    url: '/api/user/myWallet',
    method: 'get',
    params: data
  })
}
// 数字货币
export function currency(data) {
  return service({
    url: '/api/user/currency',
    method: 'get',
    params: data
  })
}
// 添加钱包
export function addWallet(data) {
  return service({
    url: '/api/user/addWallet',
    method: 'post',
    data
  })
}
// 钱包 详情
export function detailWallet(data) {
  return service({
    url: '/api/user/editWallet',
    method: 'get',
    params: data
  })
}
// 编辑钱包
export function editWallet(data) {
  return service({
    url: '/api/user/editWallet',
    method: 'post',
    data
  })
}
// 删除钱包
export function delWallet(data) {
  return service({
    url: '/api/user/delWallet',
    method: 'get',
    params: data
  })
}
// 充值信息
export function rechargeInfo(data) {
  return service({
    url: '/api/user/rechargeInfo',
    method: 'get',
    params: data
  })
}
// 充值
export function recharge(data) {
  return service({
    url: '/api/user/recharge',
    method: 'post',
    data: data
  })
}
// 充值记录
export function rechargeLog(data) {
  return service({
    url: '/api/user/rechargeLog',
    method: 'get',
    params: data
  })
}
// 提现信息
export function withdrawInfo(data) {
  return service({
    url: '/api/user/withdrawInfo',
    method: 'get',
    params: data
  })
}
// 提现
export function withdraw(data) {
  return service({
    url: '/api/user/withdraw',
    method: 'post',
    data
  })
}
// 提现记录
export function withdrawLog(data) {
  return service({
    url: '/api/user/withdrawLog',
    method: 'get',
    params: data
  })
}
// 验证支付密码
export function verifyPay(data) {
  return service({
    url: '/api/user/verifyPay',
    method: 'post',
    data
  })
}
// 资金记录
export function billList(data) {
  return service({
    url: '/api/user/bill',
    method: 'get',
    params: data
  })
}
// 语言列表
export function languageList(data) {
  return service({
    url: '/api/index/languageList',
    method: 'get',
    params: data
  })
}
// 设置语言
export function changelanguage(data) {
  return service({
    url: '/api/index/setLanguage',
    method: 'get',
    params: data
  })
}

// ------------------------------

//  我的订单列表
export function orderList(data) {
  return service({
    url: '/api/user/order_list',
    method: 'get',
    params: data
  })
}

export function profile(data) {
  return service({
    url: '/api/user/profile',
    method: 'post',
    data: data
  })
}

export function resetPaypwd(data) {
  return service({
    url: '/api/user/resetPay',
    method: 'post',
    data: data
  })
}

export function followList(data) {
  return service({
    url: '/api/user/follow_list',
    method: 'get',
    params: data
  })
}

export function likeList(data) {
  return service({
    url: '/api/user/like_list',
    method: 'get',
    params: data
  })
}

export function blockChain() {
  return service({
    url: '/api/user/getBlockchain',
    method: 'get'
  })
}

export function deposit(data) {
  return service({
    url: '/api/user/extract',
    method: 'post',
    data: data
  })
}

export function depositInfo() {
  return service({
    url: '/api/user/extract',
    method: 'get'
  })
}

export function addressList(data) {
  return service({
    url: '/api/user/address_list',
    method: 'get',
    params: data
  })
}

export function addAddress(data) {
  return service({
    url: '/api/user/address_add',
    method: 'post',
    data: data
  })
}

export function getAddressInfo(data) {
  return service({
    url: '/api/user/address',
    method: 'get',
    params: data
  })
}

export function setDefaultAddress(data) {
  return service({
    url: '/api/user/address_set_default',
    method: 'post',
    data: data
  })
}

export function delAddress(data) {
  return service({
    url: '/api/user/address_del',
    method: 'get',
    params: data
  })
}

export function resetPwd(data) {
  return service({
    url: '/api/user/resetPay',
    method: 'post',
    data: data
  })
}

export function area(data) {
  return service({
    url: '/api/user/area',
    method: 'get',
    params: data
  })
}

export function helpSupport() {
  return service({
    url: '/api/user/help_support',
    method: 'get'
  })
}

export function law() {
  return service({
    url: '/api/user/law',
    method: 'get'
  })
}

// export function verifyPay(data) {
//   return service({
//     url: '/api/user/verify_pay',
//     method: 'post',
//     data: data
//   })
// }

/**
 * 查询用户充值记录
 *
 * @returns 返回一个Promise对象，表示请求的结果
 */
// export function rechargeRecord(data) {
//   return service({
//     url: '/api/user/recharge_log',
//     method: 'get',
//     params: data
//   })
// }

/**
 * 获取提现记录
 *
 * @returns 返回一个Promise对象，resolve时返回提现记录数据
 */
export function depositRecord(data) {
  return service({
    url: '/api/user/extract_log',
    method: 'get',
    params: data
  })
}

export function platformComplain(data) {
  return service({
    url: '/api/user/complain',
    method: 'post',
    data: data
  })
}
