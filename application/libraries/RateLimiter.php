<?php

error_reporting(0);
class RateLimiter
{
    private $CI;
    private $max_requests;
    private $time_window;

    public function __construct($config = [])
    {
        $this->CI = &get_instance();
        $this->CI->load->driver('cache', ['adapter' => 'file']); // Use file cache
        $this->max_requests = isset($config['max_requests']) ? $config['max_requests'] : 100; // Default max requests
        $this->time_window = isset($config['time_window']) ? $config['time_window'] : 3600; // Default time window in seconds
    }

    public function check_rate_limit($key)
    {
        $requests = $this->CI->cache->get($key);
        if ($requests === FALSE) {
            $this->CI->cache->save($key, 1, $this->time_window);
            return TRUE;
        } elseif ($requests < $this->max_requests) {
            $this->CI->cache->save($key, $requests + 1, $this->time_window);
            return TRUE;
        } else {
            return FALSE;
        }
    }
}

?>