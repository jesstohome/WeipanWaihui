import service from '@/utils/request.js'

export function uploadFile(data) {
    return service({
      url: '/api/common/upload',
      method: 'post',
      data
    })
}


//  实名认证
export function realAuthentication(data) {
    return service({
      url: '/api/user/authentication',
      method: 'post',
      data
    })
}
