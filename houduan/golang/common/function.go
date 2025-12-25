package common

import (
	"bytes"
	"reflect"
)

// note :函数用给定的值填充map，返回的数组有 num 个元素，值为 value。返回的数组使用数字索引，从 startIndex 位置开始并递增。

func ArrayFill(startIndex int, num int, value interface{}) map[int]interface{} {

	newMap := make(map[int]interface{})
	for i := 0; i < num; i++ {
		newMap[startIndex] = value
		startIndex++
	}
	return newMap
}

// note :函数用于反转/交换map中的键名和对应关联的键值

func ArrayFlip(oldMap map[interface{}]interface{}) map[interface{}]interface{} {

	newMap := make(map[interface{}]interface{})

	for key, value := range oldMap {
		newMap[value] = key
	}
	return newMap
}

//note :函数返回包含数组中所有键名的一个新数组

func ArrayKeys(oldMap map[interface{}]interface{}) []interface{} {

	i := 0
	newSlice := make([]interface{}, len(oldMap))

	for k, _ := range oldMap {
		newSlice[i] = k
		i++
	}
	return newSlice
}

//note :函数返回包含数组中所有键值的一个新数组

func ArrayValues(oldMap map[interface{}]interface{}) []interface{} {
	i := 0
	newSlice := make([]interface{}, len(oldMap))

	for _, v := range oldMap {
		newSlice[i] = v
		i++
	}
	return newSlice
}

//note :把一个或多个切片合并为一个切片

func ArrayMerge(ss ...[]interface{}) []interface{} {
	n := 0
	for _, v := range ss {
		n += len(v)
	}
	newSlice := make([]interface{}, 0, n)
	for _, v := range ss {
		newSlice = append(newSlice, v...)
	}
	return newSlice
}

//note  haystack supported types: slice, array or map

func InArray(needle interface{}, haystack interface{}) bool {

	val := reflect.ValueOf(haystack)
	switch val.Kind() {
	case reflect.Slice, reflect.Array:
		for i := 0; i < val.Len(); i++ {
			if reflect.DeepEqual(needle, val.Index(i).Interface()) {
				return true
			}
		}
	case reflect.Map:
		for _, k := range val.MapKeys() {
			if reflect.DeepEqual(needle, val.MapIndex(k).Interface()) {
				return true
			}
		}
	default:
		panic("haystack: haystack type muset be slice, array or map")
	}

	return false
}

//note 把切片元素组合为字符串

func Implode(glue string, pieces []string) string {

	var buf bytes.Buffer
	l := len(pieces)
	for _, v := range pieces {
		buf.WriteString(v)
		if l--; l > 0 {
			buf.WriteString(glue)
		}
	}
	return buf.String()
}

//note 把数组元素组合反转顺序

func ArrayReverse(s []interface{}) []interface{} {

	for i, j := 0, len(s)-1; i < j; i, j = i+1, j-1 {
		s[i], s[j] = s[j], s[i]
	}
	return s
}
