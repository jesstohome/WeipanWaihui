package message

var Done = make(chan string, 100) //用于监听挂掉的写成

var ForexMsg = make(chan []byte, 100) //外汇数据

var HbMsg = make(chan []byte, 100) //火币数据

var MegFlag = make(chan int, 100) //火币数据

var ForexReset = make(chan []byte)
var ForexTimeTick = make(chan []byte)

//kline
