package eod

// eod 股票列表
type StockListData []struct {
	Code     string `json:"Code"`
	Name     string `json:"Name"`
	Country  string `json:"Country"`
	Exchange string `json:"Exchange"`
	Currency string `json:"Currency"`
	Type     string `json:"Type"`
	Isin     string `json:"Isin"`
}

// eod 实时k线数据
type RealTimeData struct {
	Code          string  `json:"code"`
	Timestamp     int     `json:"timestamp"`
	Gmtoffset     int     `json:"gmtoffset"`
	Open          float64 `json:"open"`
	High          float64 `json:"high"`
	Low           float64 `json:"low"`
	Close         float64 `json:"close"`
	Volume        int     `json:"volume"`
	PreviousClose float64 `json:"previousClose"`
	Change        float64 `json:"change"`
	ChangeP       float64 `json:"change_p"`
}

// eod 日内k线数据
type EodKlineData []struct {
	Timestamp string  `json:"timestamp"`
	Gmtoffset int     `json:"gmtoffset"`
	Datetime  string  `json:"datetime"`
	Open      float64 `json:"open"`
	High      float64 `json:"high"`
	Low       float64 `json:"low"`
	Close     float64 `json:"close"`
	Volume    string  `json:"volume"`
	Id        string  `json:"id"`
	Vol       string  `json:"vol"`
	Amount    string  `json:"amount"`
	Count     string  `json:"count"`
	Increase  string  `json:"increase"`
}

// 历史k线数据
type EodHistoryKlineData []struct {
	Date          string  `json:"date"`
	Open          float64 `json:"open"`
	High          float64 `json:"high"`
	Low           float64 `json:"low"`
	Close         float64 `json:"close"`
	AdjustedClose float64 `json:"adjusted_close"`
	Volume        int     `json:"volume"`
}
