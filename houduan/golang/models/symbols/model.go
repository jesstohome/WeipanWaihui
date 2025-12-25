package symbols

import "time"

type Symbols struct {
	Id         int       `gorm:"primary_key" json:" - "` //
	Tags       string    `json:"tags"`                   //标签，多个标签以逗号分隔，如：st,hadax
	State      string    `json:"state"`                  //交易对状态。 unknown：未知，not-online：未上线，pre-online：预上线，online：已上线，suspend：暂停，offline：已下线，transfer-board：转版，fuse：熔断（风控系统控制）
	Wr         string    `json:"wr"`                     //提币风险率，如：3，如果交易对不支持全仓杠杆，则为null
	Sc         string    `json:"sc"`                     //交易对（外）
	P          string    `json:"p"`                      //
	Bcdn       string    `json:"bcdn"`                   //基础币种显示名称
	Qcdn       string    `json:"qcdn"`                   //计价币种显示名称
	Elr        string    `json:"elr"`                    //ETP交易对杠杆倍数
	Tpp        string    `json:"tpp"`                    //交易价格精度
	Tap        string    `json:"tap"`                    //交易数量精度
	Fp         string    `json:"fp"`                     //费用精度
	Smlr       string    `json:"smlr"`                   //全仓杠杆率，如：3，如果交易对不支持全仓杠杆，则为null
	Flr        string    `json:"flr"`                    //C2C杠杆率，如：
	Whe        string    `json:"whe"`                    //是否白名单
	Cd         string    `json:"cd"`                     //是否在国家黑名单
	Te         string    `json:"te"`                     //是否可交易
	Sp         string    `json:"sp"`                     //是否可交易
	D          string    `json:"d"`                      //多空方向：1多2空
	Bc         string    `json:"bc"`                     //多空方向：1多2空
	Qc         string    `json:"qc"`                     //计价币种
	Toa        string    `json:"toa"`                    //交易开始时间
	Ttp        string    `json:"ttp"`                    //交易总精度
	W          string    `json:"w"`                      //排序权重
	Lr         string    `json:"lr"`                     //杠杆率，如：3.5，如果交易对不支持杠杆，则为null
	Dn         string    `json:"dn"`                     //交易对显示名称
	Created_at time.Time `json:"created_at"`             //
	Updated_at time.Time `json:"updated_at"`             //
	Deleted_at time.Time `json:"deleted_at"`             //
}
