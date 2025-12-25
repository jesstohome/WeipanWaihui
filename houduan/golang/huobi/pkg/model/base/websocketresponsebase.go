package base

type WebSocketResponseBase struct {
	Status    string `json:"status"`
	Channel   string `json:"ch"`
	Method    string `json:"method"`
	Timestamp int64  `json:"ts"`
}
