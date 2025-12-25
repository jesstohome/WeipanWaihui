package ask

import (
	client2 "awesomeProject1/client"
	"awesomeProject1/huobi/config"
	"awesomeProject1/huobi/pkg/client"
	"awesomeProject1/huobi/pkg/model/market"
	"awesomeProject1/message"
	"awesomeProject1/models/forex"
	"awesomeProject1/myDb"
	"context"
	"encoding/json"
	"fmt"
	"github.com/gin-gonic/gin"
	"github.com/go-redis/redis/v8"
	"github.com/google/uuid"
	"io/ioutil"
	"log"
	"net/http"
	"strconv"
	"strings"
	"time"
)

type Flag struct {
	Id int64
}

const url = "https://quote.tradeswitcher.com/quote-b-api/batch-kline?token=9b2f4ea795a911838c3964e6dba044cf-c-app"

// 外汇列表
func GetForexList(c *gin.Context) {

	var product []client2.Product
	myDb.Db.Where("is_hot = ?", 1).Find(&product)

	//var codes []forex.CodeList
	//myDb.Db.Where("type = ?", 1).Find(&codes)
	c.JSON(http.StatusOK, gin.H{"code": 200, "result": product})
}

// 商品列表
func GetShopList(context *gin.Context) {
	var codes []forex.CodeList
	myDb.Db.Where("type = ?", 2).Find(&codes)
	context.JSON(http.StatusOK, gin.H{"code": 200, "result": codes})

}

// allTick获取code的实时价格
func GetCodePrice(c *gin.Context) {

	val, err := myDb.RedisClient.Get(context.Background(), "GetAllCodePrice").Bytes()
	code := c.Query("code")
	splitSlice := strings.Split(code, ",")
	if err == redis.Nil || err != nil {
		// 获取键对应的值
		var symbol []forex.CodeList
		myDb.Db.Where("code IN  ?", splitSlice).Find(&symbol)
		//myDb.Db.Find(&symbol)

		codePriceList := make([]forex.CodePriceList, len(symbol))
		for k, v := range symbol {
			codePriceList[k].Code = v.Code
		}

		reqs := forex.CodePriceRequest{
			Trace: uuid.New().String(),
			Data:  forex.CodePriceData{SymbolList: codePriceList},
		}

		messageBytes, err := json.Marshal(reqs)
		client := &http.Client{}
		url1 := "https://quote.tradeswitcher.com/quote-b-api/trade-tick?token=9b2f4ea795a911838c3964e6dba044cf-c-app"
		req, err := http.NewRequest("GET", url1, nil)
		if err != nil {
			fmt.Println("Error creating request:", err)
			return
		}
		q := req.URL.Query()
		q.Add("query", string(messageBytes))
		req.URL.RawQuery = q.Encode()
		// 发送请求
		resp, err := client.Do(req)
		if err != nil {
			fmt.Println("Error sending request:", err)
			return
		}
		defer resp.Body.Close()
		body2, err := ioutil.ReadAll(resp.Body)

		result := forex.CodePriceJSONData{}
		err2 := json.Unmarshal(body2, &result)
		if err2 != nil {
		}

		for k, v := range result.Data.TickList {

			to, err3 := strconv.ParseFloat(v.Price, 64)
			yes, err3 := strconv.ParseFloat(message.YesterdayKline[v.Code], 64)

			result.Data.TickList[k].YesPrice = message.YesterdayKline[v.Code]

			if err3 != nil {
				result.Data.TickList[k].Percentage = "0"
			} else {
				Percentage := ((to - yes) / yes) * 100
				percentageStr := fmt.Sprintf("%.2f", Percentage) // 默认格式
				result.Data.TickList[k].Percentage = percentageStr
			}
		}

		c.JSON(http.StatusOK, gin.H{
			"code":   200,
			"result": result.Data.TickList,
		})

	} else {

		var result1 []forex.TurnoverData
		json.Unmarshal(val, &result1)

		columns := make([]interface{}, 0, len(result1))
		for _, val := range result1 {

			val.Close = val.Price
			val.High = val.Price
			val.Low = val.Price
			val.Open = val.Price
			val.Timestamp = val.TickTime
			if strings.Contains(code, val.Code) {
				columns = append(columns, val)
			}
		}
		c.JSON(http.StatusOK, gin.H{
			"code":   200,
			"result": columns,
		})
	}
	return
}

func GetKline(c *gin.Context) {
	code := c.Query("code")
	klineType := c.Query("kline_type") //k线类型
	category := c.Query("category")    //1:外汇和商品

	if category == "1" {
		res := categoryOne(code, klineType)
		c.JSON(http.StatusOK, gin.H{"code": 200, "result": res})
	} else if category == "2" {
		res := categoryTwo(code, klineType)
		c.JSON(http.StatusOK, gin.H{"code": 200, "result": res})
	} else {
		res := []forex.KlineList{}
		c.JSON(http.StatusOK, gin.H{"code": 400, "msg": "类别错误", "result": res})
	}

}

// 外汇商品 K线图
func categoryOne(code string, klineType string) []forex.KlineList {

	redisKey := "GetAllKline" + klineType
	val, err := myDb.RedisClient.Get(context.Background(), redisKey).Bytes()
	if err == redis.Nil || err != nil {

		splitSlice := strings.Split(code, ",")
		klineType1, err := strconv.Atoi(klineType)

		var codeList []forex.CodeList
		myDb.Db.Where("code IN  ?", splitSlice).Find(&codeList)

		codeKlineList := make([]forex.CodeKlineList, len(codeList))

		for k, v := range codeList {
			codeKlineList[k].Code = v.Code
			codeKlineList[k].KlineTimestampEnd = 0
			codeKlineList[k].QueryKlineNum = 100
			codeKlineList[k].AdjustType = 0
			codeKlineList[k].KlineType = klineType1
		}

		reqs := forex.CodeKlineRequest{
			Trace: uuid.New().String(),
			Data:  forex.KLineData{DataList: codeKlineList},
		}

		messageBytes, err := json.Marshal(reqs)
		body := strings.NewReader(string(messageBytes))

		fmt.Println("Error creating request:", string(messageBytes))
		req, err := http.NewRequest("GET", url, body)
		if err != nil {
			fmt.Println("Error creating request:", err)

		}
		// 发送请求
		client := &http.Client{}
		resp, err := client.Do(req)
		if err != nil {
			fmt.Println("Error sending request:", err)

		}
		defer resp.Body.Close()

		body2, err := ioutil.ReadAll(resp.Body)

		if err != nil {
			log.Println("读取响应失败：", err)

		}
		var forexKline forex.ForexKline
		err1 := json.Unmarshal(body2, &forexKline)
		if err1 != nil {
			log.Println("读取响应失败：", err)
		}

		for _, v := range forexKline.Data.KlineList {
			for kk, _ := range v.KlineData {
				v.KlineData[kk].Open = v.KlineData[kk].OpenPrice
				v.KlineData[kk].Close = v.KlineData[kk].ClosePrice
				v.KlineData[kk].High = v.KlineData[kk].HighPrice
				v.KlineData[kk].Low = v.KlineData[kk].LowPrice
				v.KlineData[kk].Vol = v.KlineData[kk].Volume
				v.KlineData[kk].Id = v.KlineData[kk].Timestamp
				v.KlineData[kk].Increase = "0"
				v.KlineData[kk].Amount = "0"
				v.KlineData[kk].Count = "0"
			}
		}
		if len(forexKline.Data.KlineList) > 0 {
			return forexKline.Data.KlineList
		} else {
			categoryOne(code, klineType)
		}
	} else {
		var result1 []forex.KlineList
		json.Unmarshal(val, &result1)
		for _, vv := range result1 {
			if strings.Contains(code, vv.Code) {

				return result1
				//c.JSON(http.StatusOK, gin.H{
				//	"code":   200,
				//	"result": vv,
				//})
			}
		}
	}
	return []forex.KlineList{}
}

func categoryTwo(code string, klineType string) []forex.KlineList {

	var m = make(map[string]string)
	m["1"] = "1min"
	m["2"] = "5min"
	m["3"] = "15min"
	m["4"] = "1day"
	m["5"] = "1week"

	client := new(client.MarketClient).Init(config.Host)
	optionalRequest := market.GetCandlestickOptionalRequest{Period: m[klineType], Size: 10}
	resp, err := client.GetCandlestick(code, optionalRequest)
	if err != nil {
		fmt.Println("Error sending request:", err)
	}
	forexList := make([]forex.KlineList, 1)
	klineData := make([]forex.KlineData, len(resp))

	KlineType, err := strconv.Atoi(klineType)
	if err != nil {
		fmt.Println("Error:", err)
		//return
	}

	for k, v := range resp {

		high := fmt.Sprintf("%.2f", v.High)
		open := fmt.Sprintf("%.2f", v.Open)
		close1 := fmt.Sprintf("%.2f", v.Close)
		low := fmt.Sprintf("%.2f", v.Low)
		timestamp := strconv.Itoa(int(v.Id))
		klineData[k].High = high
		klineData[k].Low = low
		klineData[k].Open = open
		klineData[k].Close = close1
		klineData[k].Timestamp = timestamp
	}
	forexList[0].Code = "market." + code + ".kline." + m[klineType]
	forexList[0].KlineType = KlineType
	forexList[0].KlineData = klineData

	return forexList

}

// admin请求 修改了code数据,终止并重启协程
func ForexReset(context *gin.Context) {

	flag := Flag{Id: time.Now().Unix()}
	jsonBytes, _ := json.Marshal(flag)
	log.Println("响应数据：", flag)
	message.ForexReset <- jsonBytes
	message.ForexTimeTick <- jsonBytes
	log.Println("通道push：", len(message.ForexReset))
}
