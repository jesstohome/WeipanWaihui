package logic

import (
	"awesomeProject1/message"
	"encoding/json"
	"fmt"
	"github.com/gin-gonic/gin"
	"github.com/gorilla/websocket"
	"net/http"
	"sync"
	"time"
)

var upgrader = websocket.Upgrader{
	CheckOrigin: func(r *http.Request) bool {
		return true
	},
}

func sendHeartbeat(ws *websocket.Conn) {
	var mutex sync.Mutex
	heartbeatMessage := fmt.Sprintf("{\"ping\": %d}", time.Now().Unix())
	for {
		err := ws.WriteMessage(websocket.TextMessage, []byte(heartbeatMessage))
		if err != nil {
			ws.Close()
			mutex.Lock()
			delete(message.AllClient, ws)
			mutex.Unlock()
			return
		}
		time.Sleep(5 * time.Second)
	}
}

// bbo消息
func WebSocketHandler(c *gin.Context) {

	// 获取WebSocket连接
	ws, err := websocket.Upgrade(c.Writer, c.Request, nil, 1024*1024, 1024*1024)
	if err != nil {
		panic(err)
	}

	//go sendHeartbeat(ws)
	// 处理WebSocket消息
	mutex := &sync.Mutex{}
	for {
		mutex.Lock()
		_, p, err := ws.ReadMessage() //读取信息
		if err != nil {
			_, ok := message.AllClient[ws]
			if ok {
				delete(message.AllClient, ws)
			}
			mutex.Unlock()
			break
		}
		result := message.Data{}
		err1 := json.Unmarshal(p, &result)
		if err1 != nil {
		}
		message.AllClient[ws] = result.Sub
		message.AllClient2.Store(ws, result.Sub)
		//ws.WriteMessage(websocket.TextMessage, p) // 将消息广播到所有客户端
		mutex.Unlock()

	}
}
