package forex

// ws长连接发起的请求参数结构体
type Data struct {
	SymbolList []SymbolList `json:"symbol_list"`
}

type Request struct {
	CmdID int    `json:"cmd_id"`
	SeqID int    `json:"seq_id"`
	Trace string `json:"trace"`
	Data  Data   `json:"data"`
}

type SymbolList struct {
	Code       string `json:"code"` //
	DepthLevel int    `json:"depth_level"`
}

// http链接 获取 外汇商品的实时价格
type CodePriceData struct {
	SymbolList []CodePriceList `json:"symbol_list"`
}

type CodePriceRequest struct {
	Trace string        `json:"trace"`
	Data  CodePriceData `json:"data"`
}

type CodePriceList struct {
	Code string `json:"code"` //
}

type CodeKlineRequest struct {
	Trace string    `json:"trace"`
	Data  KLineData `json:"data"`
}

type KLineData struct {
	DataList []CodeKlineList `json:"data_list"`
}

type CodeKlineList struct {
	Code              string `json:"code"`
	KlineType         int    `json:"kline_type"`
	KlineTimestampEnd int64  `json:"kline_timestamp_end"`
	QueryKlineNum     int    `json:"query_kline_num"`
	AdjustType        int    `json:"adjust_type"`
}

// EODHD ws外汇请求实时价格数据
type EodData struct {
	Action  string `json:"action"`
	Symbols string `json:"symbols"`
}
