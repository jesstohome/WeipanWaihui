package client

import (
	"awesomeProject1/huobi/config"
	"awesomeProject1/huobi/logging/applogger"
	"awesomeProject1/huobi/pkg/client/marketwebsocketclient"
	"awesomeProject1/huobi/pkg/model/market"
	"awesomeProject1/message"
	"awesomeProject1/models/eod"
	"awesomeProject1/myDb"
	"encoding/json"
)

func Depth() {

	period := []string{"step0", "step1", "step2", "step3", "step4", "step5"}

	var symbols []eod.Symbols
	myDb.Db.Where("status = ?", 1).Find(&symbols)

	for _, sym := range symbols {
		for _, per := range period {
			go depthClient(sym.Sc, per)
		}
	}
}

func depthClient(symbol string, period string) {
	client := new(marketwebsocketclient.DepthWebSocketClient).Init(config.Host)

	// Set the callback handlers
	client.SetHandler(
		// Connected handler
		func() {
			//client.Request(symbol, period, "1608")

			client.Subscribe(symbol, period, "1608")
		},
		// Response handler
		func(resp interface{}) {
			candlestickResponse, ok := resp.(market.SubscribeDepthResponse)
			if ok {
				if &candlestickResponse != nil {
					if candlestickResponse.Tick != nil {
						t := candlestickResponse.Tick
						ch := candlestickResponse.Channel
						t.Ch = ch
						jsonBytes, _ := json.Marshal(t)
						message.HbMsg <- jsonBytes
					}

					if candlestickResponse.Data != nil {
						t := candlestickResponse.Data
						ch := candlestickResponse.Channel
						t.Ch = ch
						jsonBytes, _ := json.Marshal(candlestickResponse)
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
