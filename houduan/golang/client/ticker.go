package client

import (
	"awesomeProject1/huobi/config"
	"awesomeProject1/huobi/logging/applogger"
	"awesomeProject1/huobi/pkg/client/marketwebsocketclient"
	"awesomeProject1/huobi/pkg/model/market"
	"awesomeProject1/message"
	"awesomeProject1/myDb"
	"context"
	"encoding/json"
	"fmt"
	"log"
)

// 创建kLine数据
func ticker() {

	var product []Product
	myDb.Db.Where("status = ?", "1").Find(&product)

	for _, sym := range product {

		go TickerLine(sym.Code)
	}
}

func TickerLine(symbol string) {
	client := new(marketwebsocketclient.TickerWebSocketClient).Init(config.Host)
	// Set the callback handlers
	client.SetHandler(
		// Connected handler
		func() {
			//client.Request(symbol, period, "1608")

			client.Subscribe(symbol, "1608")
		},
		// Response handler
		func(resp interface{}) {
			candlestickResponse, ok := resp.(market.SubscribeTickerResponse)
			if ok {
				if &candlestickResponse != nil {
					if candlestickResponse.Tick != nil {
						candlestickResponse.Method = "ticker"
						candlestickResponse.Tick.Ch = symbol

						percentage := ((candlestickResponse.Tick.LastPrice - candlestickResponse.Tick.Open) / candlestickResponse.Tick.Open) * 100

						candlestickResponse.Tick.Percentage = fmt.Sprintf("%.2f", percentage)

						jsonBytes, _ := json.Marshal(candlestickResponse)

						redisKey := "market." + symbol + ".ticker"

						redisLen := myDb.RedisClient.LLen(context.Background(), redisKey)
						length, err := redisLen.Result()
						if err != nil {
							// 处理错误
							fmt.Println("Error getting length:", err)
						}
						if length > 200 {
							myDb.RedisClient.LPop(context.Background(), redisKey)
						}

						err2 := myDb.RedisClient.RPush(context.Background(), redisKey, jsonBytes).Err()
						if err2 != nil {
							log.Fatalf("Redis Set error: %v", err2)
						}
						message.HbMsg <- jsonBytes
					}

					if candlestickResponse.Data != nil {
						candlestickResponse.Method = "ticker"
						candlestickResponse.Tick.Ch = symbol

						percentage := ((candlestickResponse.Tick.LastPrice - candlestickResponse.Tick.Open) / candlestickResponse.Tick.Open) * 100

						candlestickResponse.Tick.Percentage = fmt.Sprintf("%.2f", percentage)

						jsonBytes, _ := json.Marshal(candlestickResponse)
						redisKey := "market." + symbol + ".ticker"

						redisLen := myDb.RedisClient.LLen(context.Background(), redisKey)
						length, err := redisLen.Result()
						if err != nil {
							// 处理错误
							fmt.Println("Error getting length:", err)
						}
						if length > 200 {
							myDb.RedisClient.LPop(context.Background(), redisKey)
						}

						err2 := myDb.RedisClient.RPush(context.Background(), redisKey, jsonBytes).Err()
						if err2 != nil {
							log.Fatalf("Redis Set error: %v", err2)
						}

						message.HbMsg <- jsonBytes
					}
				}
			} else {
				applogger.Warn("Unknown response: %v", resp)
			}
		})

	// Connect to the server and wait for the handler to handle the response
	client.Connect(true)
}
