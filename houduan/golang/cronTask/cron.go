package cronTask

import (
	"awesomeProject1/message"
	"awesomeProject1/models/forex"
	"awesomeProject1/myDb"
	"context"
	"encoding/json"
	"fmt"
	"github.com/google/uuid"
	"github.com/robfig/cron/v3"
	"io/ioutil"
	"log"
	"net/http"
	"strconv"
	"strings"
	"time"
)

const url = "https://quote.tradeswitcher.com/quote-b-api/batch-kline?token=9b2f4ea795a911838c3964e6dba044cf-c-app"

func RunAllExamples() {
	go Task1() //一分钟
	go Task2() //5分钟
	go Task3() //15分钟
	go Task4() // 1天
	go Task5() //1周
	go Task6() //code 价格

	go MyDailyJob()     //定时任务
	go YesterdayPrice() //获取昨日收盘价格
}

func MyDailyJob() {

	c := cron.New()
	// 使用Cron表达式设置每天凌晨0点0分执行
	_, err := c.AddFunc("1 0 * * *", func() {
		YesterdayPrice()
	})
	if err != nil {
		log.Fatal(err)
	}
	c.Start()
}

func YesterdayPrice() {
	now := time.Now()
	// 设置时间为当天的0点0分0秒
	zeroTime := time.Date(now.Year(), now.Month(), now.Day(), 0, 0, 0, 0, now.Location())
	// 转换为时间戳（以秒为单位）
	zeroTimestamp := zeroTime.Unix()

	var codeList []forex.CodeList
	myDb.Db.Find(&codeList)

	codeKlineList := make([]forex.CodeKlineList, len(codeList))

	for k, v := range codeList {
		codeKlineList[k].Code = v.Code
		codeKlineList[k].KlineTimestampEnd = zeroTimestamp
		codeKlineList[k].QueryKlineNum = 1
		codeKlineList[k].AdjustType = 0
		codeKlineList[k].KlineType = 8
	}

	reqs := forex.CodeKlineRequest{
		Trace: uuid.New().String(),
		Data:  forex.KLineData{DataList: codeKlineList},
	}

	messageBytes, err := json.Marshal(reqs)

	body := strings.NewReader(string(messageBytes))

	client := &http.Client{}

	req, err := http.NewRequest("GET", url, body)
	if err != nil {
		fmt.Println("Error creating request:", err)
		return
	}
	// 发送请求

	resp, err := client.Do(req)
	if err != nil {
		fmt.Println("Error sending request:", err)
		return
	}
	defer resp.Body.Close()

	body2, err := ioutil.ReadAll(resp.Body)

	if err != nil {
		log.Println("读取响应失败：", err)
		return
	}

	var forexKline forex.ForexKline
	err1 := json.Unmarshal(body2, &forexKline)
	if err1 != nil {
		log.Println("读取响应失败：", err)
		return
	}
	if len(forexKline.Data.KlineList) > 0 {
		for _, v := range forexKline.Data.KlineList {
			message.YesterdayKline[v.Code] = v.KlineData[0].ClosePrice //保存客户端
		}
	} else {
		YesterdayPrice()
	}
}

// 1分钟定时任务
func Task1() {
	ticker := time.NewTicker(10 * time.Second)
	defer ticker.Stop()
	expire := time.Duration(1)*time.Minute + 50 //一分钟
	for {
		select {
		case <-ticker.C:
			// 执行每1分钟的任务
			Kline("1", expire)
		}
	}
}

func Task2() {
	ticker := time.NewTicker(20 * time.Second)
	defer ticker.Stop()
	expire := time.Duration(5)*time.Minute + 50 //一分钟
	for {
		select {
		case <-ticker.C:
			// 执行每1分钟的任务
			Kline("2", expire)
		}
	}
}

func Task3() {
	ticker := time.NewTicker(30 * time.Second)
	defer ticker.Stop()
	expire := time.Duration(7)*time.Minute + 50 //一分钟
	for {
		select {
		case <-ticker.C:
			// 执行每1分钟的任务
			Kline("3", expire)
		}
	}
}

func Task4() {
	ticker := time.NewTicker(40 * time.Second)
	defer ticker.Stop()
	expire := time.Duration(9)*time.Minute + 50 //一分钟

	for {
		select {
		case <-ticker.C:
			// 执行每1分钟的任务
			Kline("8", expire)
		}
	}
}

func Task5() {
	ticker := time.NewTicker(50 * time.Second)
	defer ticker.Stop()
	expire := time.Duration(11)*time.Minute + 50 //一分钟

	for {
		select {
		case <-ticker.C:
			// 执行每1分钟的任务
			Kline("9", expire)
		}
	}
}

func Task6() {
	ticker := time.NewTicker(5 * time.Second)
	defer ticker.Stop()
	expire := time.Minute + 50 //一分钟

	for {
		select {
		case <-ticker.C:
			// 执行每1分钟的任务
			getCodePrice(expire)
		}
	}
}
func Kline(KlineType string, expireTime time.Duration) {

	var codeList []forex.CodeList
	myDb.Db.Find(&codeList)

	codeKlineList := make([]forex.CodeKlineList, len(codeList))

	klineType, err := strconv.Atoi(KlineType)
	if err != nil {
		// 处理错误
	}

	for k, v := range codeList {
		codeKlineList[k].Code = v.Code
		codeKlineList[k].KlineTimestampEnd = 0
		codeKlineList[k].QueryKlineNum = 100
		codeKlineList[k].AdjustType = 0
		codeKlineList[k].KlineType = klineType
	}

	reqs := forex.CodeKlineRequest{
		Trace: uuid.New().String(),
		Data:  forex.KLineData{DataList: codeKlineList},
	}

	messageBytes, err := json.Marshal(reqs)
	body := strings.NewReader(string(messageBytes))

	//fmt.Println("Error creating request:", string(messageBytes))
	req, err := http.NewRequest("GET", url, body)
	if err != nil {
		fmt.Println("Error creating request:", err)
		return
	}
	// 发送请求
	client := &http.Client{}
	resp, err := client.Do(req)
	if err != nil {
		fmt.Println("Error sending request:", err)
		return
	}
	defer resp.Body.Close()

	body2, err := ioutil.ReadAll(resp.Body)

	if err != nil {
		log.Println("读取响应失败：", err)
		return
	}
	var forexKline forex.ForexKline
	err1 := json.Unmarshal(body2, &forexKline)
	if err1 != nil {
		log.Println("读取响应失败：", err)
		return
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
		jsonValue, err := json.Marshal(forexKline.Data.KlineList)
		redisKey := "GetAllKline" + KlineType

		err2 := myDb.RedisClient.Set(context.Background(), redisKey, jsonValue, expireTime).Err()
		if err2 != nil {
			log.Fatalf("Set error: %v", err)
		}
	} else {
		time.Sleep(10 * time.Second)
		Kline(KlineType, expireTime)
	}

}

func getCodePrice(expireTime time.Duration) {

	var symbol []forex.CodeList
	myDb.Db.Find(&symbol)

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

			//percentageStr := fmt.Sprintf("%.2f%%", Percentage) // 将小数转换
			result.Data.TickList[k].Percentage = percentageStr
		}
	}

	if len(result.Data.TickList) > 0 {
		jsonValue, err := json.Marshal(result.Data.TickList)

		err1 := myDb.RedisClient.Set(context.Background(), "GetAllCodePrice", jsonValue, expireTime).Err()
		if err1 != nil {
			log.Fatalf("Set error: %v", err)
		}
	} else {
		time.Sleep(10 * time.Second)
		getCodePrice(expireTime)
	}

}
