package client

import (
	"awesomeProject1/gzip"
	"awesomeProject1/huobi/config"
	"awesomeProject1/huobi/logging/applogger"
	"awesomeProject1/huobi/pkg/client/marketwebsocketclient"
	"awesomeProject1/huobi/pkg/model/market"
	"awesomeProject1/message"
	"awesomeProject1/models"
	"encoding/json"
	"fmt"
	"github.com/gorilla/websocket"
	"log"
	"net/http"
	myUrl "net/url"
	"strings"
	"sync"
	"time"
)

var upgrader = websocket.Upgrader{
	CheckOrigin: func(r *http.Request) bool {
		return true
	},
}

func Connect() (*websocket.Conn, error) {

	u := myUrl.URL{Scheme: "wss", Host: "api-aws.huobi.pro", Path: "/ws"} //链接
	conn, _, err := websocket.DefaultDialer.Dial(u.String(), nil)
	if err != nil {
		return nil, err
	}
	return conn, nil
}

// 创建协程客户端
func client(sub string) {
	client := new(marketwebsocketclient.Last24hCandlestickWebSocketClient).Init(config.Host)

	// Set the callback handlers
	client.SetHandler(
		// Connected handler
		func() {
			//client.Request("btcusdt", "1608")

			client.Subscribe("btcusdt", "1min", "1608")
		},
		// Response handler
		func(resp interface{}) {
			candlestickResponse, ok := resp.(market.SubscribeLast24hCandlestickResponse)
			if ok {
				if &candlestickResponse != nil {
					if candlestickResponse.Tick != nil {
						t := candlestickResponse.Tick

						applogger.Info("Candlestick update, id: %d, count: %v, volume: %v [%v-%v-%v-%v]",
							t.Id, t.Count, t.Vol, t.Open, t.Close, t.Low, t.High)

						jsonBytes, _ := json.Marshal(t)
						message.HbMsg <- jsonBytes
					}

					if candlestickResponse.Data != nil {
						t := candlestickResponse.Data
						applogger.Info("Candlestick data, id: %d, count: %v, volume: %v [%v-%v-%v-%v]",
							t.Id, t.Count, t.Vol, t.Open, t.Close, t.Low, t.High)

						jsonBytes, _ := json.Marshal(t)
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

func aa(sub string) {
	for {
		c, err := Connect()
		if err != nil {
			fmt.Println("火币连接错误:", err)
			time.Sleep(5 * time.Second) // 等待5秒后重试
			continue
		}
		msg := message.Msg{Sub: sub, Id: "31414515"}
		data, _ := json.Marshal(msg)

		err1 := c.WriteMessage(websocket.TextMessage, data)
		if err1 != nil {
			log.Println("client write:", err)
			return
		}
		for {
			mutex := &sync.Mutex{}
			_, buf, err := c.ReadMessage()
			if err != nil {
				fmt.Println("client read err:", err)
				c.Close()
				break
			}

			newData, err := gzip.GZipDecompress(buf)
			if err != nil {
				fmt.Println("UnGZip data error", err)
				continue
			}
			pingMsg := models.ParsePingMessage(newData)

			if pingMsg != nil && pingMsg.Ping != 0 {
				pongMsg := fmt.Sprintf("{\"pong\": %d}", pingMsg.Ping)
				mutex.Lock()
				c.WriteMessage(websocket.TextMessage, []byte(pongMsg))
				mutex.Unlock()
				continue
			} else if strings.Contains(newData, "tick") || strings.Contains(newData, "data") {
				message.HbMsg <- []byte(newData)
				continue
			}
		}
		time.Sleep(5 * time.Second) // 等待5秒后重试
	}
}
