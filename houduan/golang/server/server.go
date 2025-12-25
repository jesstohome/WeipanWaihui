package server

import (
	"awesomeProject1/client"
	"awesomeProject1/consume"
	"awesomeProject1/myDb"
	"awesomeProject1/route"
	"github.com/gin-contrib/cors"
	"github.com/gin-gonic/gin"
	"time"
)

func StartServer() {

	app := gin.Default() // 创建Gin应用

	app.Use(cors.New(cors.Config{
		AllowOrigins:     []string{"*"}, // 允许所有来源
		AllowMethods:     []string{"GET", "POST", "PUT", "PATCH", "DELETE", "OPTIONS"},
		AllowHeaders:     []string{"Origin", "Content-Type", "Content-Length", "Accept-Encoding", "Authorization"},
		ExposeHeaders:    []string{"Content-Length"},
		AllowCredentials: true,
		MaxAge:           12 * time.Hour,
	}))

	route.Routers(app)    // 注册WebSocket路由
	myDb.RunAllExamples() //链接数据库
	//cronTask.RunAllExamples() //开启定时任务
	client.RunAllExamples()  //开启获取所有消息 websocket
	consume.RunAllExamples() //开启消费所有消息websocket

	err := app.Run(":8081") // 启动应用
	if err != nil {
		panic(err)
	}
}
