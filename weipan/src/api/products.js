import service from '@/utils/request.js'

//  信息
export function klineData(params) {
  return service.request({
    url: '/api/product/kline',
    method: 'get',
    params
  })
}