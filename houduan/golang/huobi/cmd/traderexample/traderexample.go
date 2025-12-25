package traderexample

import (
	"awesomeProject1/huobi/config"
	"awesomeProject1/huobi/logging/applogger"
	"awesomeProject1/huobi/pkg/client/marketwebsocketclient"
	"awesomeProject1/huobi/pkg/model/market"
	"fmt"
)

func RunAllExamples() {
	subMultipleBBO()
}

func subMultipleBBO() {
	client := new(marketwebsocketclient.BestBidOfferWebSocketClient).Init(config.Host)

	client.SetHandler(
		func() {
			go client.Subscribe("btcusdt", "")
			go client.Subscribe("etcusdt", "")
			go client.Subscribe("bchusdt", "")
			go client.Subscribe("bsvusdt", "")
			go client.Subscribe("dashusdt", "")
			go client.Subscribe("zecusdt", "")
		},
		func(resp interface{}) {
			bboResponse, ok := resp.(market.SubscribeBestBidOfferResponse)
			if ok {
				if bboResponse.Tick != nil {
					t := bboResponse.Tick
					applogger.Info("Received update, symbol: %s, ask: [%v, %v], bid: [%v, %v]", t.Symbol, t.Ask, t.AskSize, t.Bid, t.BidSize)
				}
			}

		})

	client.Connect(true)

	fmt.Println("Press ENTER to stop...")
	fmt.Scanln()

	client.Close()
	applogger.Info("Connection closed")
}
