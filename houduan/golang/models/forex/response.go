package forex

// http链接 获取 外汇商品的实时价格 返回的数据
type CodePriceJSONData struct {
	Ret   int      `json:"ret"`
	Msg   string   `json:"msg"`
	Trace string   `json:"trace"`
	Data  JSONData `json:"data"`
}
type TickList struct {
	Code           string `json:"code"`
	Seq            string `json:"seq"`
	TickTime       string `json:"tick_time"`
	Price          string `json:"price"`
	YesPrice       string `json:"yes_Price"`
	Volume         string `json:"volume"`
	Turnover       string `json:"turnover"`
	TradeDirection int    `json:"trade_direction"`
	Percentage     string `json:"percentage"`
}
type JSONData struct {
	TickList []TickList `json:"tick_list"`
}

// http链接 K线 返回的数据
type ForexKline struct {
	Ret   int    `json:"ret"`
	Msg   string `json:"msg"`
	Trace string `json:"trace"`
	Data  Kline  `json:"data"`
}
type KlineData struct {
	Timestamp  string `json:"timestamp"`
	OpenPrice  string `json:"open_price"`
	ClosePrice string `json:"close_price"`
	HighPrice  string `json:"high_price"`
	LowPrice   string `json:"low_price"`
	Open       string `json:"open"`
	Close      string `json:"close"`
	High       string `json:"high"`
	Low        string `json:"low"`
	Volume     string `json:"volume"`
	Turnover   string `json:"turnover"`
	Id         string `json:"id"`
	Vol        string `json:"vol"`
	Amount     string `json:"amount"`
	Count      string `json:"count"`
	Increase   string `json:"increase"`
}
type KlineList struct {
	Code      string      `json:"code"`
	KlineType int         `json:"kline_type"`
	KlineData []KlineData `json:"kline_data"`
}
type Kline struct {
	KlineList []KlineList `json:"kline_list"`
}

// ws 外汇商品返回的数据 外汇成交报价数据
type ForexTurnover struct {
	CmdID  int          `json:"cmd_id"`
	Ch     string       `json:"ch"`
	Method string       `json:"method"`
	Data   TurnoverData `json:"data"`
}
type TurnoverData struct {
	Code           string `json:"code"`
	Seq            string `json:"seq"`
	TickTime       string `json:"tick_time"`
	Timestamp      string `json:"timestamp"`
	Price          string `json:"price"`
	High           string `json:"high"`
	Low            string `json:"low"`
	Open           string `json:"open"`
	Close          string `json:"close"`
	Volume         string `json:"volume"`
	Turnover       string `json:"turnover"`
	TradeDirection int    `json:"trade_direction"`
	Percentage     string `json:"percentage"`
	YesClosePrice  string `json:"yesClosePrice"`
}

// EOD ws接受数据
type EForexData struct {
	S    string  `json:"s"`
	A    float64 `json:"a"`
	B    float64 `json:"b"`
	Dc   string  `json:"dc"`
	Dd   string  `json:"dd"`
	Ppms bool    `json:"ppms"`
	T    int64   `json:"t"`
}

type CurrencyData struct {
	Ch     string         `json:"ch"`
	Status string         `json:"status"`
	Ts     int64          `json:"ts"`
	Data   []CurrencyList `json:"data"`
}
type CurrencyList struct {
	ID     int     `json:"id"`
	Open   float64 `json:"open"`
	Close  float64 `json:"close"`
	Low    float64 `json:"low"`
	High   float64 `json:"high"`
	Amount float64 `json:"amount"`
	Vol    float64 `json:"vol"`
	Count  int     `json:"count"`
}
