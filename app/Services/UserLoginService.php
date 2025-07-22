<?php

namespace App\Services;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserLoginService
{
    /**
     * Record a successful login for a user
     *
     * @param User $user
     * @param Request $request
     * @return LoginHistory
     */
    public function recordSuccessfulLogin(User $user, Request $request)
    {
        // Mark all previous sessions as not current
        LoginHistory::where('user_id', $user->id)
            ->where('is_current', true)
            ->update(['is_current' => false]);

        // Get user agent string
        $userAgent = $request->userAgent();
        
        // Analyze user agent using native methods
        $deviceInfo = $this->analyzeUserAgent($userAgent);
        
        // Get real IP address checking X-Forwarded-For and other proxy headers
        $ipAddress = $this->getRealIpAddress($request);
        
        // Get location using IP (optional, requires API)
        $location = $this->getLocationFromIp($ipAddress);

        // Create a new login history record
        return LoginHistory::create([
            'user_id' => $user->id,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'device_type' => $deviceInfo['device_type'],
            'browser' => $deviceInfo['browser'],
            'platform' => $deviceInfo['platform'],
            'location' => $location ?? null,
            'status' => 'success',
            'is_current' => true,
        ]);
    }
    
    /**
     * Record a logout event
     *
     * @param User $user
     * @param Request $request
     * @return void
     */
    public function recordLogout(User $user, Request $request)
    {
        LoginHistory::where('user_id', $user->id)
            ->where('is_current', true)
            ->update([
                'is_current' => false,
                'status' => 'logout',
                'updated_at' => now()
            ]);
    }
    
    /**
     * Record a failed login attempt
     *
     * @param string $email
     * @param Request $request
     * @return void
     */
    public function recordFailedLogin($email, Request $request)
    {
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return; // Don't record failed logins for non-existent users
        }
        
        // Get user agent string
        $userAgent = $request->userAgent();
        
        // Analyze user agent using native methods
        $deviceInfo = $this->analyzeUserAgent($userAgent);
        
        // Get real IP
        $ipAddress = $this->getRealIpAddress($request);
        
        LoginHistory::create([
            'user_id' => $user->id,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'device_type' => $deviceInfo['device_type'],
            'browser' => $deviceInfo['browser'],
            'platform' => $deviceInfo['platform'],
            'status' => 'failed',
            'is_current' => false,
        ]);
    }
    
    /**
     * Get the real IP address accounting for proxies
     *
     * @param Request $request
     * @return string
     */
    protected function getRealIpAddress(Request $request)
    {
        $ipAddress = $request->ip();
        
        // Check for proxy headers
        $forwardedFor = $request->header('X-Forwarded-For');
        if ($forwardedFor) {
            // X-Forwarded-For can contain multiple IPs - the first is the client
            $ips = explode(',', $forwardedFor);
            $ipAddress = trim($ips[0]);
        }
        
        // Check other common proxy headers
        $headers = [
            'HTTP_CLIENT_IP', 
            'HTTP_X_REAL_IP',
            'HTTP_X_FORWARDED',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED'
        ];
        
        foreach ($headers as $header) {
            if ($request->server($header)) {
                $ipAddress = $request->server($header);
                break;
            }
        }
        
        return $ipAddress;
    }
    
    /**
     * Get location information from IP address
     * This uses a free IP Geolocation API, but you might want to use a more robust solution
     * 
     * @param string $ipAddress
     * @return string|null
     */
    protected function getLocationFromIp($ipAddress)
    {
        // Skip for local/private IPs
        if (in_array($ipAddress, ['127.0.0.1', 'localhost', '::1']) || 
            filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return 'Local';
        }
        
        try {
            // Using ipinfo.io free tier (1,000 requests/day limit)
            $response = Http::get("https://ipinfo.io/{$ipAddress}/json");
            
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['city']) && isset($data['country'])) {
                    return $data['city'] . ', ' . $data['country'];
                }
            }
            
            return null;
        } catch (\Exception $e) {
            report($e);
            return null;
        }
    }
    
    /**
     * Analyze user agent string to determine device type, browser and platform
     * This is a simple implementation to replace jenssegers/agent dependency
     * 
     * @param string $userAgent
     * @return array
     */
    protected function analyzeUserAgent($userAgent)
    {
        $result = [
            'device_type' => 'desktop',
            'browser' => 'Unknown',
            'platform' => 'Unknown'
        ];
        
        $userAgent = strtolower($userAgent);
        
        // Detect device type
        $mobileKeywords = ['mobile', 'android', 'iphone', 'ipod', 'windows phone', 'blackberry', 'nokia'];
        $tabletKeywords = ['ipad', 'tablet', 'kindle', 'playbook'];
        
        foreach ($mobileKeywords as $keyword) {
            if (strpos($userAgent, $keyword) !== false) {
                $result['device_type'] = 'mobile';
                break;
            }
        }
        
        if ($result['device_type'] === 'desktop') {
            foreach ($tabletKeywords as $keyword) {
                if (strpos($userAgent, $keyword) !== false) {
                    $result['device_type'] = 'tablet';
                    break;
                }
            }
        }
        
        // Detect browser
        $browsers = [
            'edge' => 'Microsoft Edge',
            'edg' => 'Microsoft Edge',
            'chrome' => 'Chrome',
            'safari' => 'Safari',
            'firefox' => 'Firefox',
            'opera' => 'Opera',
            'msie' => 'Internet Explorer',
            'trident' => 'Internet Explorer',
        ];
        
        foreach ($browsers as $key => $name) {
            if (strpos($userAgent, $key) !== false) {
                $result['browser'] = $name;
                break;
            }
        }
        
        // Special case for Safari to avoid confusion with Chrome
        if (strpos($userAgent, 'safari') !== false && strpos($userAgent, 'chrome') === false) {
            $result['browser'] = 'Safari';
        }
        
        // Add mobile prefix to browser name if necessary
        if ($result['device_type'] === 'mobile' && $result['browser'] !== 'Unknown') {
            $result['browser'] .= ' Mobile';
        }
        
        // Detect platform
        $platforms = [
            'windows' => 'Windows',
            'macintosh' => 'macOS',
            'mac os' => 'macOS',
            'linux' => 'Linux',
            'ubuntu' => 'Ubuntu',
            'iphone' => 'iOS',
            'ipad' => 'iOS',
            'android' => 'Android',
            'blackberry' => 'BlackBerry',
            'webos' => 'webOS'
        ];
        
        foreach ($platforms as $key => $name) {
            if (strpos($userAgent, $key) !== false) {
                $result['platform'] = $name;
                break;
            }
        }
        
        return $result;
    }
}
