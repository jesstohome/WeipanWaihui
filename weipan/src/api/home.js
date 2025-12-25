import service from '@/utils/request.js'

//  信息
export function index() {
  return service.request({
    url: '/api/index/index',
    method: 'get'
  })
}
//  公司介绍
export function company() {
  return service.request({
    url: '/api/index/company',
    method: 'get'
  })
}
//  首页轮播图
export function banner() {
  return service.request({
    url: '/api/index/banner',
    method: 'get'
  })
}
//  新闻
export function news() {
  return service.request({
    url: '/api/index/news',
    method: 'get'
  })
}
//  产品分类
export function productCategory() {
  return service.request({
    url: '/api/index/productCategory',
    method: 'get'
  })
}
//  应急
export function productCategorys() {
  return service.request({
    url: '/api/index/productCategorys',
    method: 'get'
  })
}

//  热门产品
export function hotProduct() {
  return service.request({
    url: '/api/index/hotProduct',
    method: 'get'
  })
}
//  公告列表
export function announcement() {
  return service.request({
    url: '/api/index/announcement',
    method: 'get'
  })
}
//  产品
export function productList(data) {
  return service.request({
    url: '/api/product/list',
    method: 'get',
    params: data
  })
}
//  我的订单列表
export function myOrderList(data) {
  return service.request({
    url: '/api/order/myOrderList',
    method: 'get',
    params: data
  })
}
//  帮助中心
export function help() {
  return service.request({
    url: '/api/index/help',
    method: 'get',
  })
}
//  关注
export function guanzhuapi(data) {
  return service.request({
    url: '/api/user/guanzhu',
    method: 'get',
	params: data
  })
}
//  隐私协议
export function pagreement() {
  return service.request({
    url: '/api/index/agreement',
    method: 'get',
  })
}
//  订单详情
export function orderDetail(data) {
  return service.request({
    url: '/api/order/orderDetail',
    method: 'get',
    params:data
  })
}

// ---------------------------
export function category() {
  return service.request({
    url: '/api/index/category',
    method: 'get'
  })
}

export function product(data) {
  return service.request({
    url: `/api/index/product`,
    method: 'get',
    params: data
  })
}

export function hotShop() {
  return service.request({
    url: `/api/index/hot_merchant?page=1&limit=8`,
    method: 'get'
  })
}

export function platformInfo() {
  return service.request({
    url: `/api/index/index`,
    method: 'get'
  })
}

///api/order/cycleDetail
export function cycleDetail(data) {
  return service.request({
    url: `/api/order/cycleDetail`,
    method: 'get',
    params: data
  })
}

///api/product/detail
export function productDetail(data) {
  return service.request({
    url: `/api/product/detail`,
    method: 'get',
    params: data
  })
}

///api/order/submit
export function submitOrder(data) {
  return service.request({
    url: `/api/order/submit`,
    method: 'post',
    data
  })
}
