package eod

import (
	"awesomeProject1/models/eod"
	"encoding/json"
	"github.com/gin-gonic/gin"
	"io/ioutil"
	"net/http"
	"strconv"
	"time"
)

const TokenId = "66799bdf60a0a7.06237153"

// 股票 外汇 日内k线数据
func DailyKline(context *gin.Context) {

	symbol_name := context.Query("symbol_name") //MCD  EURUSD
	exchange_id := context.Query("exchange_id") //US   FOREX
	interval := context.Query("interval")       //US

	now := time.Now()
	midnight := time.Date(now.Year(), now.Month(), now.Day(), 0, 0, 0, 0, now.Location())
	from := strconv.FormatInt(midnight.Unix(), 10) //今天开始时间戳

	tomorrow := time.Date(now.Year(), now.Month(), now.Day()+1, 0, 0, 0, 0, now.Location())
	to := strconv.FormatInt(tomorrow.Unix()-1, 10) //今天结束时间戳

	url := "https://eodhd.com/api/intraday/" + symbol_name + "." + exchange_id + "?api_token=" + TokenId + "&interval=" + interval + "&fmt=json&from=" + from + "&to=" + to

	resp, _ := http.Get(url)

	defer resp.Body.Close()

	body, _ := ioutil.ReadAll(resp.Body)

	result := eod.EodKlineData{}

	err := json.Unmarshal(body, &result)
	if err != nil {
	}

	for k, v := range result {
		result[k].Vol = v.Volume
		result[k].Id = v.Timestamp
		result[k].Increase = "0"
		result[k].Amount = "0"
		result[k].Count = "0"
	}

	context.JSON(http.StatusOK, gin.H{
		"code":   200,
		"result": result,
	})
}

// 实时k线数据
func RealTimeKline(context *gin.Context) {

	symbol_name := context.Query("symbol_name") //MCD  EURUSD
	exchange_id := context.Query("exchange_id") //US   FOREX
	url := "https://eodhd.com/api/real-time/" + symbol_name + "." + exchange_id + "?api_token=" + TokenId + "&fmt=json"

	resp, _ := http.Get(url)

	defer resp.Body.Close()

	body, _ := ioutil.ReadAll(resp.Body)

	result := eod.RealTimeData{}

	err := json.Unmarshal(body, &result)
	if err != nil {
	}

	context.JSON(http.StatusOK, gin.H{
		"code":   200,
		"result": result,
	})
}

// 历史日k线
func HistoryKline(context *gin.Context) {

	symbol_name := context.Query("symbol_name") //MCD  EURUSD
	exchange_id := context.Query("exchange_id") //US   FOREX
	from := context.Query("from")               //US
	to := context.Query("to")                   //US
	period := context.Query("period")           //US
	url := "https://eodhd.com/api/eod/" + symbol_name + "." + exchange_id + "?period=" + period + "&api_token=" + TokenId + "&fmt=json&from=" + from + "&to=" + to
	resp, _ := http.Get(url)

	defer resp.Body.Close()

	body, _ := ioutil.ReadAll(resp.Body)

	result := eod.EodHistoryKlineData{}

	err := json.Unmarshal(body, &result)
	if err != nil {
	}

	context.JSON(http.StatusOK, gin.H{
		"code":   200,
		"result": result,
	})
}
