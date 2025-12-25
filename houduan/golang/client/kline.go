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
func kline() {

	period := []string{"1min", "5min", "15min", "1day", "1week"}

	var product []Product
	myDb.Db.Where("status = ?", "1").Find(&product)

	for _, sym := range product {
		for _, per := range period {
			go KlineClient(sym.Code, per)
		}
	}
}

func KlineClient(symbol string, period string) {
	client := new(marketwebsocketclient.Last24hCandlestickWebSocketClient).Init(config.Host)
	// Set the callback handlers
	client.SetHandler(
		// Connected handler
		func() {
			//client.Request(symbol, period, "1608")

			client.Subscribe(symbol, period, "1608")
		},
		// Response handler
		func(resp interface{}) {
			candlestickResponse, ok := resp.(market.SubscribeLast24hCandlestickResponse)
			if ok {
				if &candlestickResponse != nil {
					if candlestickResponse.Tick != nil {
						candlestickResponse.Method = "kline"
						candlestickResponse.Tick.Ch = symbol

						jsonBytes, _ := json.Marshal(candlestickResponse)

						redisKey := fmt.Sprintf("market.%s.kline.%s", symbol, period)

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
						candlestickResponse.Method = "kline"
						candlestickResponse.Tick.Ch = symbol

						jsonBytes, _ := json.Marshal(candlestickResponse)

						redisKey := fmt.Sprintf("market.%s.kline.%s", symbol, period)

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
