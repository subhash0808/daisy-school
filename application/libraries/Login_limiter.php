<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login_limiter
{
    private $directory;
    private $maximum_attempts = 5;
    private $window_seconds = 900;
    private $lock_seconds = 900;

    public function __construct()
    {
        $this->directory = APPPATH . 'cache' . DIRECTORY_SEPARATOR . 'login_attempts';
        if (!is_dir($this->directory)) {
            @mkdir($this->directory, 0700, true);
        }
    }

    public function canAttempt($username)
    {
        $state = $this->readState($username);

        return empty($state['blocked_until']) || (int) $state['blocked_until'] <= time();
    }

    public function recordFailure($username)
    {
        $now = time();
        $state = $this->readState($username);

        if (empty($state['first_attempt']) || ($now - (int) $state['first_attempt']) > $this->window_seconds) {
            $state = array('count' => 0, 'first_attempt' => $now, 'blocked_until' => 0);
        }

        $state['count'] = (int) $state['count'] + 1;
        if ($state['count'] >= $this->maximum_attempts) {
            $state['blocked_until'] = $now + $this->lock_seconds;
        }

        $this->writeState($username, $state);
    }

    public function clear($username)
    {
        $file = $this->stateFile($username);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private function readState($username)
    {
        $file = $this->stateFile($username);
        if (!is_file($file)) {
            return array('count' => 0, 'first_attempt' => 0, 'blocked_until' => 0);
        }

        $handle = @fopen($file, 'rb');
        if ($handle === false) {
            return array('count' => 0, 'first_attempt' => 0, 'blocked_until' => 0);
        }

        flock($handle, LOCK_SH);
        $contents = stream_get_contents($handle);
        flock($handle, LOCK_UN);
        fclose($handle);

        $state = json_decode($contents, true);
        return is_array($state) ? $state : array('count' => 0, 'first_attempt' => 0, 'blocked_until' => 0);
    }

    private function writeState($username, array $state)
    {
        if (!is_dir($this->directory) || !is_writable($this->directory)) {
            log_message('error', 'SECURITY login limiter cache is not writable');
            return;
        }

        $handle = @fopen($this->stateFile($username), 'cb');
        if ($handle === false) {
            return;
        }

        flock($handle, LOCK_EX);
        ftruncate($handle, 0);
        fwrite($handle, json_encode($state));
        fflush($handle);
        flock($handle, LOCK_UN);
        fclose($handle);
    }

    private function stateFile($username)
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
        $identity = strtolower(trim((string) $username));

        return $this->directory . DIRECTORY_SEPARATOR . hash('sha256', $ip . '|' . $identity) . '.json';
    }
}
