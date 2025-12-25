/**
 * 作者TG:https://t.me/aicode8
 * 路由模块参数说明:
 * 在该配置文件中，每个路由模块的对象包含以下参数：
 * - path: 路由路径
 * - name: 路由名称
 * - component: 路由组件，使用懒加载方式导入
 * - meta: 路由元信息，包含以下属性：
 *   - title: 页面标题
 *   - requireAuth: 是否需要登录权限，true表示需要登录，false表示不需要登录
 *   - keepAlive: 是否需要缓存，true表示需要缓存，false表示不需要缓存
 */

export default [
  // 首页
  {
    path: '/home',
    name: 'home',
    component: () => import('@/views/Home/index.vue'),
    meta: {
      title: 'home',
      lang: 'home',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 市场
  {
    path: '/market',
    name: 'market',
    component: () => import('@/views/market/index.vue'),
    meta: {
      title: 'market',
      lang: 'market',
      requireAuth: false,
      keepAlive: true
    }
  },
  {
    path: '/stockMarket',
    name: 'stockMarket',
    component: () => import('@/views/stockMarket/index.vue'),
    meta: {
      title: 'market',
      lang: 'market',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 新闻
  {
    path: '/new',
    name: 'new',
    component: () => import('@/views/new/index.vue'),
    meta: {
      title: 'new',
      lang: 'new',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 订单
  {
    path: '/trade',
    name: 'trade',
    component: () => import('@/views/trade/index.vue'),
    meta: {
      title: 'trade',
      lang: 'trade',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  账户
  {
    path: '/profile',
    name: 'profile',
    component: () => import('@/views/profile/index.vue'),
    meta: {
      title: 'profile',
      lang: 'profile',
      requireAuth: false,
      keepAlive: true
    }
  },
  //登录
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/login/index.vue'),
    meta: {
      title: 'login',
      requireAuth: false,
      keepAlive: true
    }
  },
  //忘记密码
  {
    path: '/resetpwd',
    name: 'resetpwd',
    component: () => import('@/views/resetpwd/index.vue'),
    meta: {
      title: 'resetpwd',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 注册
  {
    path: '/register',
    name: 'register',
    component: () => import('@/views/register/index.vue'),
    meta: {
      title: 'register',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 通知
  {
    path: '/notice',
    name: 'notice',
    component: () => import('@/views/notice/index.vue'),
    meta: {
      title: 'notice',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 新闻详情
  {
    path: '/new/detail',
    name: 'newdetail',
    component: () => import('@/views/new/detail.vue'),
    meta: {
      title: 'newdetail',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 公司介绍
  {
    path: '/cpIntroduction',
    name: 'cpIntroduction',
    component: () => import('@/views/cpIntroduction/index.vue'),
    meta: {
      title: 'cpIntroduction',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置
  {
    path: '/setting/index',
    name: 'setting',
    component: () => import('@/views/setting/index.vue'),
    meta: {
      title: 'setting',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置 身份证 验证
  {
    path: '/idcardverify',
    name: 'idcardverify',
    component: () => import('@/views/setting/idcardverify.vue'),
    meta: {
      title: 'idcardverify',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置 银行卡
  {
    path: '/bcard/index',
    name: 'bcard',
    component: () => import('@/views/Bcard/index.vue'),
    meta: {
      title: 'bcard',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置 添加银行卡
  {
    path: '/bcard/modify',
    name: 'bcardmodify',
    component: () => import('@/views/Bcard/modify.vue'),
    meta: {
      title: 'bcardmodify',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置 安全中心
  {
    path: '/setting/security',
    name: 'security',
    component: () => import('@/views/setting/security.vue'),
    meta: {
      title: 'security',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置 设置交易密码
  {
    path: '/setting/paypwd',
    name: 'paypwd',
    component: () => import('@/views/setting/paypwd.vue'),
    meta: {
      title: 'paypwd',
      requireAuth: false,
      keepAlive: true
    }
  },
  // 设置 修改登录密码
  {
    path: '/setting/loginpwd',
    name: 'loginpwd',
    component: () => import('@/views/setting/loginpwd.vue'),
    meta: {
      title: 'loginpwd',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  推荐二维码
  {
    path: '/profile/share',
    name: 'share',
    component: () => import('@/views/profile/share.vue'),
    meta: {
      title: 'share',
      lang: 'share',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  资金记录
  {
    path: '/profile/transaction',
    name: 'transaction',
    component: () => import('@/views/profile/transaction.vue'),
    meta: {
      title: 'transaction',
      lang: 'transaction',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  充值
  {
    path: '/deposit/index',
    name: 'deposit',
    component: () => import('@/views/Deposit/index.vue'),
    meta: {
      title: 'deposit',
      lang: 'deposit',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  充值方式
  {
    path: '/deposit/wallet',
    name: 'depositwallet',
    component: () => import('@/views/Deposit/wallet.vue'),
    meta: {
      title: 'depositwallet',
      lang: 'depositwallet',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  银行卡 充值
  {
    path: '/deposit/bcardTopup',
    name: 'bcardTopup',
    component: () => import('@/views/Deposit/bcardTopup.vue'),
    meta: {
      title: 'bcardTopup',
      lang: 'bcardTopup',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  充值历史
  {
    path: '/deposit/record',
    name: 'depositrecord',
    component: () => import('@/views/Deposit/record.vue'),
    meta: {
      title: 'depositrecord',
      lang: 'depositrecord',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  提现
  {
    path: '/withdraw',
    name: 'withdraw',
    component: () => import('@/views/Withdraw/index.vue'),
    meta: {
      title: 'withdraw',
      lang: 'withdraw',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  股票走势
  {
    path: '/stockTrend',
    name: 'StockTrend',
    component: () => import('@/views/stockTrend/index.vue'),
    meta: {
      title: 'stockTrend',
      lang: 'stockTrend',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  添加钱包
  {
    path: '/virtual/modify',
    name: 'modify',
    component: () => import('@/views/Virtual/modify.vue'),
    meta: {
      title: 'modify',
      lang: 'modify',
      requireAuth: false,
      keepAlive: true
    }
  },
  //提现记录
  {
    path: '/virtual/record',
    name: 'record',
    component: () => import('@/views/Virtual/record.vue'),
    meta: {
      title: 'record',
      lang: 'record',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  数字货币 钱包
  {
    path: '/virtual/index',
    name: 'virtual',
    component: () => import('@/views/Virtual/index.vue'),
    meta: {
      title: 'virtual',
      lang: 'virtual',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  帮助中心
  {
    path: '/help',
    name: 'help',
    component: () => import('@/views/Help/index.vue'),
    meta: {
      title: 'help',
      lang: 'help',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  隐私协议
  {
    path: '/privacyAgreement',
    name: 'privacyAgreement',
    component: () => import('@/views/PrivacyAgreement/index.vue'),
    meta: {
      title: 'privacyAgreement',
      lang: 'privacyAgreement',
      requireAuth: false,
      keepAlive: true
    }
  },
  //  公告
  {
    path: '/announcement',
    name: 'announcement',
    component: () => import('@/views/Announcement/index.vue'),
    meta: {
      title: 'announcement',
      lang: 'announcement',
      requireAuth: false,
      keepAlive: true
    }
  },
  {
    path: '/service',
    name: 'Service',
    component: () => import('@/views/Service/index.vue'),
    meta: {
      title: 'Service',
      requireAuth: false,
      keepAlive: true
    }
  },
]
