package models_test

import (
	"testing"

	"awesomeProject1/polygon/rest/models"
)

func TestGetExchangesParams(t *testing.T) {
	assetClass := models.AssetStocks
	locale := models.US
	expect := models.GetExchangesParams{
		AssetClass: &assetClass,
		Locale:     &locale,
	}
	actual := models.GetExchangesParams{}.
		WithAssetClass(assetClass).
		WithLocale(locale)
	checkParams(t, expect, *actual)
}
