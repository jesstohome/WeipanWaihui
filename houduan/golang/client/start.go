package client

import (
	"awesomeProject1/message"
	"log"
)

func RunAllExamples() {

	go kline()  //获取K线
	go ticker() //获取最新交易
	//go Depth() //获取深度

	//go foreignExchange() //获取商品
	//go EodAllForexPrice() //获取外汇数据
	//go resetGoroutines() //重启协程
}

func resetGoroutines() {
	for {
		select {
		case method := <-message.Done:
			log.Println("协程停止运行", method)
			if method == "foreignExchange" {
				go foreignExchange()
			}
		}
	}
}
