package route

import (
	"awesomeProject1/ask"
	"awesomeProject1/ask/eod"
	"awesomeProject1/logic"
	"github.com/gin-gonic/gin"
	"net/http"
)

func Routers(app *gin.Engine) {
	//api分组路由
	app.GET("/test", func(context *gin.Context) {
		context.JSON(http.StatusOK, gin.H{
			"result": "nihao",
		})
	})

	app.GET("/ws", logic.WebSocketHandler)

	app.GET("/forex", ask.GetForexList)        //外汇列表
	app.GET("/forexReset", ask.ForexReset)     //admin 新增或修改或删除 forex后 重启协程
	app.GET("/shop", ask.GetShopList)          //商品列表
	app.GET("/forexKline", ask.GetKline)       //K线图
	app.GET("/GetCodePrice", ask.GetCodePrice) //code 实时价格

	app.GET("/HbAddCode", ask.HbAddCode) //后台自定义code后,自定创建协程

	app.GET("eod/dailyKline", eod.DailyKline)       //股票 外汇日内价格
	app.GET("eod/stockList", eod.StockList)         //越南股票列表
	app.GET("eod/realTimeKline", eod.RealTimeKline) //实时数据
	app.GET("eod/historyKline", eod.HistoryKline)   //历史日k图
	app.GET("eod/currencyList", eod.CurrencyList)   //历史日k图

}
