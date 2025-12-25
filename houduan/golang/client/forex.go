package client

import (
	"awesomeProject1/message"
	"awesomeProject1/models/forex"
	"awesomeProject1/myDb"
	"encoding/json"
	"fmt"
	"github.com/google/uuid"
	"github.com/gorilla/websocket"
	"log"
	"strconv"
	"sync"
	"time"
	"unicode/utf8"
)

const (
	url = "wss://quote.tradeswitcher.com/quote-b-ws-api?token=9b2f4ea795a911838c3964e6dba044cf-c-app"
)

func foreignExchange() {

	defer func() {
		log.Println("协程运行结束")
		message.Done <- "foreignExchange"
	}()

	c, _, err := websocket.DefaultDialer.Dial(url, nil)
	if err != nil {
		log.Fatal("dial:", err)
	}
	defer c.Close()

	//// Send heartbeat every 10 seconds
	go func() {
		for range time.NewTicker(10 * time.Second).C {

			select {
			case <-message.ForexTimeTick:
				return
			default:
				req := forex.Request{
					CmdID: 22000,
					SeqID: 123,
					Trace: "3380a7a-3e1f-c3a5-5ee3-9e5be0ec8c241692805462",
					Data:  forex.Data{},
				}
				messageBytes, err := json.Marshal(req)
				if err != nil {
					log.Println("json.Marshal error:", err)
					return
				}
				log.Println("req data:", string(messageBytes))
				mutex := &sync.Mutex{}
				mutex.Lock()
				err = c.WriteMessage(websocket.TextMessage, messageBytes)
				mutex.Unlock()
				if err != nil {
					log.Println("write:", err)
				}
			}
		}
	}()

	var symbol []forex.CodeList
	myDb.Db.Find(&symbol)

	symbolList := make([]forex.SymbolList, len(symbol))
	for k, v := range symbol {
		symbolList[k].Code = v.Code
		symbolList[k].DepthLevel = 5
	}

	req := forex.Request{
		CmdID: 22004,
		SeqID: 123,
		Trace: uuid.New().String(),
		Data:  forex.Data{SymbolList: symbolList},
		//Data: Data{SymbolList: []CodeList{
		//	{"GOLD", 5},
		//}},
	}

	messageBytes, err := json.Marshal(req)
	if err != nil {
		log.Println("json.Marshal error:", err)
		return
	}

	mutex := &sync.Mutex{}
	mutex.Lock()
	err = c.WriteMessage(websocket.TextMessage, messageBytes)
	mutex.Unlock()

	if err != nil {
		log.Println("write:", err)
	}

	for {
		select {
		case <-message.ForexReset:
			log.Println("通道pop：", len(message.ForexReset))
			return
		default:
			_, msg, err := c.ReadMessage()

			if !utf8.Valid(msg) {
				log.Println("Received invalid UTF-8 message", msg)
				continue
			} else if err != nil {
				if websocket.IsCloseError(err, websocket.CloseGoingAway, websocket.CloseAbnormalClosure) {
					log.Printf("connection closed: %v", err)
				} else {
					log.Printf("error reading message: %v", err)
				}
				break
			} else {

				result := forex.ForexTurnover{}
				err := json.Unmarshal(msg, &result)
				if err != nil {
				}

				for k, v := range message.YesterdayKline {
					if k != "" && k == result.Data.Code {
						result.Data.YesClosePrice = v
					}
				}
				to, err := strconv.ParseFloat(result.Data.Price, 64)
				yes, err := strconv.ParseFloat(result.Data.YesClosePrice, 64)

				Percentage := ((to - yes) / yes) * 100
				//percentageStr := fmt.Sprintf("%.2f%%", Percentage) // 将小数转换为百分比，并保留整数部分，%%用于输出百分号
				percentageStr := fmt.Sprintf("%.2f", Percentage) // 默认格式

				result.Ch = result.Data.Code
				result.Method = "UpdateCodePrice"
				result.Data.Percentage = percentageStr

				result.Data.Open = result.Data.Price
				result.Data.Close = result.Data.Price
				result.Data.High = result.Data.Price
				result.Data.Low = result.Data.Price
				result.Data.Timestamp = result.Data.TickTime

				jsonBytes, _ := json.Marshal(result)
				//log.Println("resp data:", string(jsonBytes))
				message.HbMsg <- jsonBytes
			}
		}
	}

	return
}

func EodAllForexPrice() {

	defer func() {
		log.Println("协程运行结束")
		message.Done <- "foreignExchange"
	}()

	var urls = "wss://ws.eodhistoricaldata.com/ws/forex?api_token=66799bdf60a0a7.06237153"
	c, _, err := websocket.DefaultDialer.Dial(urls, nil)
	if err != nil {
		log.Fatal("dial:", err)
	}
	defer c.Close()

	var symbol []forex.CodeList
	myDb.Db.Where("type=?", 1).Find(&symbol)

	var eodData forex.EodData
	eodData.Action = "subscribe"

	var symbols string
	for _, v := range symbol {
		symbols += "," + v.Code
	}

	//var stockList []eod.StockList
	//myDb.Db.Where("status=?", 1).Find(&stockList)
	//for _, v := range stockList {
	//	symbols += "," + v.Code
	//}

	eodData.Symbols = symbols

	messageBytes, err := json.Marshal(eodData)
	if err != nil {
		log.Println("json.Marshal error:", err)
		return
	}
	log.Println("json.Marshal error:", string(messageBytes))
	mutex := &sync.Mutex{}
	mutex.Lock()
	err = c.WriteMessage(websocket.TextMessage, messageBytes)
	mutex.Unlock()
	if err != nil {
		log.Println("write:", err)
	}

	for {
		select {
		case <-message.ForexReset:
			log.Println("通道pop：", len(message.ForexReset))
			return
		default:
			_, msg, err := c.ReadMessage()

			if !utf8.Valid(msg) {
				log.Println("Received invalid UTF-8 message", msg)
				continue
			} else if err != nil {
				if websocket.IsCloseError(err, websocket.CloseGoingAway, websocket.CloseAbnormalClosure) {
					log.Printf("connection closed: %v", err)
				} else {
					log.Printf("error reading message: %v", err)
				}
				break
			} else {

				result := forex.EForexData{}
				err := json.Unmarshal(msg, &result)
				if err != nil {
				}
				price := fmt.Sprintf("%f", result.B)

				f, err := strconv.ParseFloat(result.Dc, 64)
				if err != nil {
					fmt.Println("Error:", err)
				}
				percentageStr := fmt.Sprintf("%.2f", f) // 默认格式

				result2 := forex.ForexTurnover{}
				result2.Ch = result.S
				result2.Method = "GetCodePrice"
				result2.Data.Code = result.S
				result2.Data.Price = price
				result2.Data.Percentage = percentageStr

				jsonBytes, _ := json.Marshal(result2)
				//log.Println("resp data:", string(jsonBytes))
				message.HbMsg <- jsonBytes
				//fmt.Println(string(jsonBytes))
				//fmt.Println("Length of HbMsg:", len(message.HbMsg))

			}
		}
	}

	return
}
