<?php

/**
 * Redis连接工具类
 *
 */
class Zy_Cache_Redis  {

    // redis的实体
    private $redis = null;

    // 当前类实体
    private static $instance = null;

    /**
     * 单例模式获取实例
     * @param array $config Redis连接配置
     * @return RedisClient
     */
    private static function getRedis()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        if (self::$instance->redis === null) {
            self::$instance->connect();
        }
        return self::$instance->redis;
    }

    /**
     * 连接Redis服务器
     * @throws Exception
     */
    private function connect()
    {
        try {
            $config = Zy_Helper_Config::getConfig("redisv1");
            if (empty($config)) {
                throw new Exception("redis config empty");
            }

            $this->redis = new Redis();
            
            // 判断是否使用持久连接
            if ($config['persistent']) {
                $this->redis->pconnect(
                    $config['host'],
                    $config['port'],
                    $config['timeout']
                );
            } else {
                $this->redis->connect(
                    $config['host'],
                    $config['port'],
                    $config['timeout']
                );
            }

            // 认证
            if (!empty($config['password'])) {
                $this->redis->auth($config['password']);
            }

            // 选择数据库
            if (isset($config['database'])) {
                $this->redis->select($config['database']);
            }

            // 设置键前缀
            if (!empty($config['prefix'])) {
                $this->redis->setOption(Redis::OPT_PREFIX, $config['prefix']);
            }

            // 设置序列化方式
            $this->redis->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP);

        } catch (Exception $e) {
            throw new Exception("redis connect failed: " . $e->getMessage());
        }
    }

    /**
     * 设置字符串值
     * @param string $key 键名
     * @param mixed $value 值
     * @param int $ttl 过期时间(秒)
     * @return bool
     */
    public static function set($key, $value, $ttl = null)
    {
        $redis = self::getRedis();
        if ($ttl !== null) {
            return $redis->setex($key, $ttl, $value);
        }
        return $redis->set($key, $value);
    }

    /**
     * 获取字符串值
     * @param string $key 键名
     * @return mixed
     */
    public static function get($key)
    {
        return self::getRedis()->get($key);
    }

    /**
     * 删除键
     * @param string|array $keys 键名或键名数组
     * @return int 删除的键数量
     */
    public static function delete($keys)
    {
        return self::getRedis()->redis->del((array)$keys);
    }

    /**
     * 设置哈希表字段值
     * @param string $key 键名
     * @param string $field 字段名
     * @param mixed $value 值
     * @return bool
     */
    public static function hSet($key, $field, $value)
    {
        return self::$redis->hSet($key, $field, $value);
    }

    /**
     * 获取哈希表字段值
     * @param string $key 键名
     * @param string $field 字段名
     * @return mixed
     */
    public static function hGet($key, $field)
    {
        return self::$redis->hGet($key, $field);
    }

    /**
     * 设置过期时间
     * @param string $key 键名
     * @param int $ttl 过期时间(秒)
     * @return bool
     */
    public static function expire($key, $ttl)
    {
        return self::$redis->expire($key, $ttl);
    }

    /**
     * 检查键是否存在
     * @param string $key 键名
     * @return bool
     */
    public static function exists($key)
    {
        return self::$redis->exists($key);
    }

    /**
     * 关闭连接
     */
    public function close()
    {
        if ($this->redis) {
            $this->redis->close();
            $this->redis = null;
        }
    }

    /**
     * 析构函数
     */
    public function __destruct()
    {
        $this->close();
    }

    /**
     * 魔术方法，直接调用Redis原生命令
     * @param string $name 方法名
     * @param array $args 参数
     * @return mixed
     */
    public function __call($name, $args)
    {
        $redis = self::getRedis();
        if (method_exists($redis, $name)) {
            return call_user_func_array([$redis, $name], $args);
        }
        throw new Exception("redis method not exist: {$name}");
    }
}
