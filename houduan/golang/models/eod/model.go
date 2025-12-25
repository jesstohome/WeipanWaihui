package eod

type StockList struct {
	Id       int    `gorm:"primary_key" json:"id"` //
	Code     string `json:"code"`                  //代码
	Name     string `json:"name"`                  //上市公司名称
	Country  string `json:"country"`               //国家
	Exchange string `json:"exchange"`              //交易所
	Currency string `json:"currency"`              //币种
	Type     string `json:"type"`                  //
	Isin     string `json:"isin"`                  //
}

type Symbols struct {
	Id int    `gorm:"primary_key" json:"id"` //
	Sc string `json:"code"`
	Dn string `json:"name"`
}
