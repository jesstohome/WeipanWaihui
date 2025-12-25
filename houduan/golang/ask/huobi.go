package ask

import (
	client2 "awesomeProject1/client"
	"github.com/gin-gonic/gin"
	"net/http"
)

func HbAddCode(c *gin.Context) {

	code := c.Query("code")

	//启动k线
	period := []string{"1min", "5min", "15min", "1day", "1week"}
	for _, per := range period {
		go client2.KlineClient(code, per)
	}

	//启动ticker
	go client2.TickerLine(code)

	c.JSON(http.StatusOK, gin.H{"code": 200, "msg": "操作成功"})

}
