package models

import "github.com/shopspring/decimal"

type SymbolsAll struct {
	Status string    `json:"status"`
	Data   []Symbols `json:"data"`
	Ts     string    `json:"ts"`
	Full   int       `json:"full"`
}
type P struct {
	ID     int    `json:"id"`
	Name   string `json:"name"`
	Weight int    `json:"weight"`
}
type Symbols struct {
	Tags  string          `json:"tags"`
	State string          `json:"state"`
	Wr    string          `json:"wr"`
	Sc    string          `json:"sc"`
	P     string          `json:"p"`
	Bcdn  string          `json:"bcdn"`
	Qcdn  string          `json:"qcdn"`
	Elr   string          `json:"elr"`
	Tpp   decimal.Decimal `json:"tpp"`
	Tap   decimal.Decimal `json:"tap"`
	Fp    decimal.Decimal `json:"fp"`
	Smlr  decimal.Decimal `json:"smlr"`
	Flr   string          `json:"flr"`
	Whe   bool            `json:"whe"`
	Cd    bool            `json:"cd"`
	Te    bool            `json:"te"`
	Sp    string          `json:"sp"`
	D     int             `json:"d"`
	Bc    string          `json:"bc"`
	Qc    string          `json:"qc"`
	Toa   int64           `json:"toa"`
	Ttp   int             `json:"ttp"`
	W     int             `json:"w"`
	Lr    int             `json:"lr"`
	Dn    string          `json:"dn"`
}

type JSONData struct {
	Msg  string `json:"msg"`
	Code int    `json:"code"`
	Data []Data `json:"data"`
}
type Data struct {
	Ticker string `json:"ticker"`
	Name   string `json:"name"`
}
