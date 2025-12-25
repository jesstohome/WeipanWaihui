package forex

import "time"

// 数据库模型
type CodeList struct {
	//gorm.Model
	Id         int       `gorm:"primary_key" json:"id"` //
	Code       string    `json:"code"`                  //
	Name       string    `json:"name"`                  //
	Type       int       `json:"type"`                  //
	CreateTime time.Time `json:"create_time"`           //
}
