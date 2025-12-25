package etfclientexample

import (
	"awesomeProject1/huobi/config"
	"awesomeProject1/huobi/logging/applogger"
	"awesomeProject1/huobi/pkg/client"
	"awesomeProject1/huobi/pkg/model/etf"
)

func RunAllExamples() {
	getSwapConfig()
	getSwapList()
	swapIn()
	swapOut()
}

// Get the basic information of ETF creation and redemption
func getSwapConfig() {
	client := new(client.ETFClient).Init(config.AccessKey, config.SecretKey, config.Host)
	currency := "hb10"
	resp, err := client.GetSwapConfig(currency)
	if err != nil {
		applogger.Error(err.Error())
	} else {
		applogger.Info("EtfStatus: %d, PurchaseFeeRate: %f", resp.EtfStatus, resp.PurchaseFeeRate)
	}
}

// Get past creation and redemption.(up to 100 records)
func getSwapList() {
	client := new(client.ETFClient).Init(config.AccessKey, config.SecretKey, config.Host)
	currency := "hb10"
	resp, err := client.GetSwapList(currency, 0, 10)
	if err != nil {
		applogger.Error(err.Error())
	} else {
		for _, result := range resp {
			applogger.Info("SwapList: %+v", result)
		}
	}
}

// Allow clients to order creation of ETF.
func swapIn() {
	client := new(client.ETFClient).Init(config.AccessKey, config.SecretKey, config.Host)
	currency := "hb10"
	swapRequest := etf.SwapRequest{
		EtfName: currency,
		Amount:  10,
	}
	resp, err := client.SwapIn(swapRequest)
	if err != nil {
		applogger.Error(err.Error())
	} else {
		applogger.Info("isSucceed: %b", resp)
	}
}

// Allow clients to order redemption of ETF.
func swapOut() {
	client := new(client.ETFClient).Init(config.AccessKey, config.SecretKey, config.Host)
	currency := "hb10"
	swapRequest := etf.SwapRequest{
		EtfName: currency,
		Amount:  10,
	}
	resp, err := client.SwapOut(swapRequest)
	if err != nil {
		applogger.Error(err.Error())
	} else {
		applogger.Info("isSucceed: %b", resp)
	}
}
