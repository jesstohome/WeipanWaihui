package main

import (
	"awesomeProject1/huobi/cmd/accountclientexample"
	"awesomeProject1/huobi/cmd/accountwebsocketclientexample"
	"awesomeProject1/huobi/cmd/algoorderclientexample"
	"awesomeProject1/huobi/cmd/commonclientexample"
	"awesomeProject1/huobi/cmd/crossmarginclientexample"
	"awesomeProject1/huobi/cmd/etfclientexample"
	"awesomeProject1/huobi/cmd/isolatedmarginclientexample"
	"awesomeProject1/huobi/cmd/marketclientexample"
	"awesomeProject1/huobi/cmd/marketwebsocketclientexample"
	"awesomeProject1/huobi/cmd/orderclientexample"
	"awesomeProject1/huobi/cmd/orderwebsocketclientexample"
	"awesomeProject1/huobi/cmd/stablecoinclientexample"
	"awesomeProject1/huobi/cmd/subuserclientexample"
	"awesomeProject1/huobi/cmd/walletclientexample"
	"awesomeProject1/huobi/logging/perflogger"
)

func main() {
	runAll()
}

// Run all examples
func runAll() {
	commonclientexample.RunAllExamples()
	accountclientexample.RunAllExamples()
	orderclientexample.RunAllExamples()
	algoorderclientexample.RunAllExamples()
	marketclientexample.RunAllExamples()
	isolatedmarginclientexample.RunAllExamples()
	crossmarginclientexample.RunAllExamples()
	walletclientexample.RunAllExamples()
	subuserclientexample.RunAllExamples()
	stablecoinclientexample.RunAllExamples()
	etfclientexample.RunAllExamples()
	marketwebsocketclientexample.RunAllExamples()
	accountwebsocketclientexample.RunAllExamples()
	orderwebsocketclientexample.RunAllExamples()
}

// Run performance test
func runPerfTest() {
	perflogger.Enable(true)

	commonclientexample.RunAllExamples()
	accountclientexample.RunAllExamples()
	orderclientexample.RunAllExamples()
	marketclientexample.RunAllExamples()
	isolatedmarginclientexample.RunAllExamples()
	crossmarginclientexample.RunAllExamples()
	walletclientexample.RunAllExamples()
	etfclientexample.RunAllExamples()
}
