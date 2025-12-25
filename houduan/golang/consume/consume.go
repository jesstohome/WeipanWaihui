package consume

import (
	"awesomeProject1/message"
	"awesomeProject1/myDb"
	"context"
	"encoding/json"
	"github.com/gorilla/websocket"
	"strings"
	"sync"
	"time"
)

type NewMsg struct {
	Ch string `json:"ch"`
}

func RunAllExamples() {
	go HandleMessages()
}

func HandleMessages() {
	var mutex sync.Mutex
	for {
		select {
		case msg := <-message.HbMsg:
			//解析消息体里的sub订阅
			result := NewMsg{}
			err1 := json.Unmarshal(msg, &result)
			if err1 != nil {
			}
			//解析客户端订阅
			for cli, val := range message.AllClient {
				if result.Ch != "" && strings.Contains(val, result.Ch) {
					mutex.Lock()
					err := cli.WriteMessage(websocket.TextMessage, msg)
					if err != nil {
						cli.Close()
						delete(message.AllClient, cli)
						mutex.Unlock()
					} else {
						mutex.Unlock()
						time.Sleep(60 * time.Millisecond)
					}

				}
			}
		default:

			message.AllClient2.Range(func(key, value interface{}) bool {

				cli := key.(*websocket.Conn)
				val := value.(string)

				splitSlice := strings.Split(val, ",")
				if len(splitSlice) > 0 {
					message.AllClient2.Delete(cli)
					for _, v := range splitSlice {
						if v != "" {
							go func() {
								vals, _ := myDb.RedisClient.LRange(context.Background(), v, -200, -1).Result()
								if len(vals) > 0 {
									for _, val := range vals {
										mutex.Lock()
										err := cli.WriteMessage(websocket.TextMessage, []byte(val))
										if err != nil {
											cli.Close()
											delete(message.AllClient, cli)
											mutex.Unlock()
										} else {
											mutex.Unlock()
											time.Sleep(200 * time.Millisecond)
										}

									}
								}
							}()
						}
					}
				}
				return true
			})
		}

	}

}
