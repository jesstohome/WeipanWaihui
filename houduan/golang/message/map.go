package message

import (
	"github.com/gorilla/websocket"
	"sync"
)

var AllClient = make(map[*websocket.Conn]string) //所有的客户端1:用于火币时消费
// var AllClient2 = make(map[*websocket.Conn]string) //所有的客户端2:用于创建链接时消费
var AllClient2 sync.Map

//var AllClient = new(sync.Map) //所有的客户端

var YesterdayKline = make(map[string]string) //外汇和商品的昨日K线收盘价
