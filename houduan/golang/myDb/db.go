package myDb

import (
	"fmt"
	"github.com/go-redis/redis/v8"
	"gorm.io/driver/mysql"
	"gorm.io/gorm"
	"gorm.io/gorm/schema"
)

var Db *gorm.DB
var RedisClient *redis.Client

func RunAllExamples() {
	InitDb()
	InitRedis()
}

func InitDb() {
	//dsn := "root:123456@tcp(127.0.0.1:3306)/golang?charset=utf8mb4&parseTime=True&loc=Local"
	//dsn := "root:D2ZHtNzfz7stkCWf@tcp(127.0.0.1:3306)/golang?charset=utf8mb4&parseTime=True&loc=Local"
	//dsn := "currency:currency@tcp(127.0.0.1:3306)/currency?charset=utf8mb4&parseTime=True&loc=Local"
	dsn := "root:D2ZHtNzfz7stkCWf@tcp(8.219.83.159:3306)/currency?charset=utf8mb4&parseTime=True&loc=Local"
	db, err := gorm.Open(mysql.Open(dsn), &gorm.Config{
		NamingStrategy: schema.NamingStrategy{
			TablePrefix:   "fa_", // 表前缀
			SingularTable: true,  // 禁用表名复数
		}})

	if err != nil {
		fmt.Printf("连接数据库出错: %v\n", err)
		panic(err) // 如果连接出错，就直接抛出异常!
	}
	Db = db
	fmt.Printf("数据库连接成功: %v\n", db)

}

func InitRedis() {
	rdb := redis.NewClient(&redis.Options{
		Addr:     "127.0.0.1:6379", // Redis服务器地址和端口
		Password: "",               // 密码，如果没有设置则留空
		DB:       0,                // 数据库索引，默认为0
	})
	RedisClient = rdb
	// 关闭客户端连接

}
