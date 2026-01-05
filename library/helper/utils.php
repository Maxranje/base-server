<?php

// 工具类
class Zy_Helper_Utils {

    // 数组内数据做为整数
    public static function arrayInt ($arr, $key = "") {
        if (empty($arr) || !is_array($arr)) {
            return array();
        }
        $result = array();
        if (empty($key)) {
            foreach ($arr as $item) {
                $result[intval($item)] = intval($item);
            }
        } else {
            foreach ($arr as $item) {
                if (!isset($item[$key])) {
                    continue;
                }
                $result[intval($item[$key])] = intval($item[$key]);
            }
        }
        return array_values($result);
    }

    // 删除数组中0, 一维数组
    public static function arrayRmZore ($arr) {
        if (empty($arr) || !is_array($arr)) {
            return array();
        }
        foreach ($arr as $i => $item) {
            if ($item === 0) {
                unset($arr[$i]);
            }
        }
        return array_values($arr);
    }    

    /** 
     * 格式化时长
     * @param int $secondParam 传入秒数
     * @return string 返回时长，格式为 1小时3分20秒 
     */
    public static function formatDurationForTime($durationSec, $isCH = false) {
        $day = floor($durationSec / 86400);
        $durationSec = $durationSec - $day * 86400;
        $hour = floor($durationSec / 3600);
        $durationSec = $durationSec - $hour * 3600;
        $minute = floor($durationSec / 60);
        $durationSec = $durationSec - $minute * 60;
        $second = $durationSec;
        $duration = '';
        if ($day > 0) {
            $duration = $day . ($isCH ? '天' : 'd');
        }
        if ($hour > 0) {
            $duration .= $hour . ($isCH ? '小时' : 'h');
        }
        if ($minute > 0) {
            $duration .= $minute . ($isCH ? '分' : 'm');
        }
        if ($second > 0) {
            $duration .= $second . ($isCH ? '秒' : 's');
        }
        return $duration;
    }
    
    /**
     * 验证字符串：检查长度范围、检测SQL注入风险，同时支持中文字符
     * 
     * @param string $str 需要检测的字符串
     * @param int $minLength 最小长度限制
     * @param int $maxLength 最大长度限制
     * @return bool 验证通过返回true，否则返回false
     */
    public static function validateString($str, $minLength = 0, $maxLength = PHP_INT_MAX) {
        // 检查输入类型
        if (!is_string($str)) {
            return false;
        }
        // 检查字符串长度（中文字符按单个字符计算）
        $strLength = mb_strlen($str, 'UTF-8');
        if ($strLength < $minLength || $strLength > $maxLength) {
            return false;
        }
        
        // 检测潜在的SQL注入模式
        $sqlInjectionPatterns = [
            '/union\s+select/i',
            '/insert\s+into/i',
            '/update\s+.*set/i',
            '/delete\s+from/i',
            '/drop\s+(table|database)/i',
            '/alter\s+table/i',
            '/truncate\s+table/i',
            '/exec\s*\(/i',
            '/xp_cmdshell/i',
            '/declare\s+.*@/i',
            '/select\s+.*from/i',
            '/\b(or|and)\b\s+.*=.*--/i',
            '/\'.*--/'
        ];
        
        foreach ($sqlInjectionPatterns as $pattern) {
            if (preg_match($pattern, $str)) {
                return false;
            }
        }
        
        return true;
    }    

    public static function validateHttpURL ($url) {
        $pattern = "^(http?|https?)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,4}\/?([^\s<>\#%\"]{0,2000}?)$";
        return preg_match("/$pattern/", $url) === 1;
    }
}