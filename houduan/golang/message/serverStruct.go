package message

import (
	"github.com/gorilla/websocket"
	"github.com/shopspring/decimal"
	"sync"
)

type Msg struct {
	Sub string `json:"sub"`
	Id  string `json:"id"`
}

type Pong struct {
	Pon int64 `json:"pong"`
}

type PingV2Message struct {
	Action string `json:"action"`
	Data   *struct {
		Timestamp int64 `json:"ts"`
	}
}

type Client struct {
	conn     *websocket.Conn
	send     chan []byte
	channels map[string]bool
	mutex    sync.Mutex
}

type Data struct {
	Sub string `json:"sub"`
}

type Symbols struct {
	Status int64    `json:"status"`
	Data   []Symbol `json:"data"`
}

type Symbol struct {
	Si                  string          `json:"si"`
	Scr                 string          `json:"scr"`
	Sc                  string          `json:"sc"`
	Dn                  string          `json:"dn"`
	Bc                  string          `json:"bc"`
	Bcdn                string          `json:"bcdn"`
	Qc                  string          `json:"qc"`
	Qcdn                string          `json:"qcdn"`
	State               string          `json:"state"`
	Whe                 bool            `json:"whe"`
	Cd                  bool            `json:"cd"`
	Te                  bool            `json:"te"`
	Toa                 string          `json:"toa"`
	Sp                  string          `json:"sp"`
	W                   int             `json:"w"`
	Ttp                 decimal.Decimal `json:"ttp"`
	Tap                 decimal.Decimal `json:"tap"`
	Tpp                 decimal.Decimal `json:"tpp"`
	Fp                  decimal.Decimal `json:"fp"`
	Suspend_desc        string          `json:"suspend_desc"`
	Transfer_board_desc string          `json:"transfer_board_desc"`
	Tags                string          `json:"tags"`
	Lr                  decimal.Decimal `json:"lr"`
	Smlr                decimal.Decimal `json:"smlr"`
	Flr                 string          `json:"flr"`
	Wr                  string          `json:"wr"`
	D                   int             `json:"d"`
	Elr                 string          `json:"elr"`
}

// 外汇盘口数据
type Forex struct {
	CmdID int       `json:"cmd_id"`
	Ch    string    `json:"ch"`
	Data  ForexData `json:"data"`
}
type Bids struct {
	Price  string `json:"price"`
	Volume string `json:"volume"`
}
type Asks struct {
	Price  string `json:"price"`
	Volume string `json:"volume"`
}
type ForexData struct {
	Code     string `json:"code"`
	Seq      string `json:"seq"`
	TickTime string `json:"tick_time"`
	Bids     []Bids `json:"bids"`
	Asks     []Asks `json:"asks"`
}
