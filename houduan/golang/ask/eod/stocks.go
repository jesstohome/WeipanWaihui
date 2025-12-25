package eod

import (
	"awesomeProject1/models/eod"
	"awesomeProject1/myDb"
	"github.com/gin-gonic/gin"
	"net/http"
)

func StockList(context *gin.Context) {

	//url := "https://eodhd.com/api/exchange-symbol-list/VN?api_token=" + TokenId + "&fmt=json"
	//resp, _ := http.Get(url)
	//defer resp.Body.Close()
	//body, _ := ioutil.ReadAll(resp.Body)
	//var stockList []eod.StockList
	//err := json.Unmarshal(body, &stockList)
	//myDb.Db.Create(&stockList)
	//if err != nil {
	//}
	var stockList []eod.StockList
	myDb.Db.Where("status=?", 1).Find(&stockList)
	context.JSON(http.StatusOK, gin.H{
		"code":   200,
		"result": stockList,
	})

}
