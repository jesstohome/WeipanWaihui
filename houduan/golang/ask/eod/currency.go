package eod

import (
	"awesomeProject1/models/eod"
	"awesomeProject1/myDb"
	"github.com/gin-gonic/gin"
	"net/http"
)

func CurrencyList(context *gin.Context) {

	var symbolList []eod.Symbols
	myDb.Db.Where("status=?", 1).Find(&symbolList)
	context.JSON(http.StatusOK, gin.H{
		"code":   200,
		"result": symbolList,
	})

}
