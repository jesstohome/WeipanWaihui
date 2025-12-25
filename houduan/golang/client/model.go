package client

type Product struct {
	Id   int    `gorm:"primary_key" json:"id"` //
	Code string `json:"code"`
}
