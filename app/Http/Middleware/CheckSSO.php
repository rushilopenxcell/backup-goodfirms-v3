<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use RuntimeException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Auth\Authenticatable;

class CheckSSO
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $sessionName = $request->cookie('accountsso', '');
        if (!empty($sessionName)) {

            $sessionName = env('SESSION_CACHE_PREFIX', '') . $sessionName;
            $sessionContent = Cache::get($sessionName);

            try {
                $decodedSessionContent = self::decodeSessionContent($sessionContent);
            } catch (Exception) {
                $decodedSessionContent = [];
            }

            if (!empty($decodedSessionContent)) {

                if ((
                        array_key_exists('Auth', $decodedSessionContent) &&
                        is_array($decodedSessionContent['Auth']) &&
                        !empty($decodedSessionContent['Auth'])
                    ) &&
                    (
                        array_key_exists('User', $decodedSessionContent['Auth']) &&
                        is_array($decodedSessionContent['Auth']['User']) &&
                        !empty($decodedSessionContent['Auth']['User'])
                    )
                ) {

                    $user = $decodedSessionContent['Auth']['User'];

                    if(!array_key_exists('id', $user)) {

                        $parsedUrl = parse_url(url()->full());
                        $parsedUrl['scheme'] = 'http';
                        $parsedUrl['host'] = 'goodfirms.local';

                        Log::channel('slack')->debug('User Login Error', [
                            'request' => [
                                'dev-url' => http_build_url($parsedUrl),
                                'url' => url()->full(),
                                'referral-url' => request()?->header('referer', ''),
                                'method' => request()?->getMethod(),
                                'query' => request()?->query(),
                                'body' => request()?->input(),
                                'user-agent' => request()?->header('user-agent'),
                                'ip-address' => request()?->ip(),
                                'user' => $user
                            ]
                        ]);

                        $user['id'] = 0;
                    }

                    if (isset($user['is_admin']) && $user['is_admin'] === true) {
                        self::loginUsingSessionUserId('admin', (int)$user['id']);
                    }
                    elseif (isset($user['is_reviewer']) && $user['is_reviewer'] === true) {
                        self::loginUsingSessionUserId('reviewer', (int)$user['id']);
                    }
                    else {
                        self::loginUsingSessionUserId('web', (int)$user['id']);
                    }

                } else {
                    if (self::checkAnyGuardLogin()) {
                        self::logoutFromAllGuard();
                    }
                }
            } else {
                if (self::checkAnyGuardLogin()) {
                    self::logoutFromAllGuard();
                }
            }
        } else {
            if (self::checkAnyGuardLogin()) {
                self::logoutFromAllGuard();
            }
        }

        return $next($request);
    }

    /**
     * @param string $guard
     * @param int $userId
     */
    public static function loginUsingSessionUserId(string $guard, int $userId): void
    {
        if ($user = Auth::guard($guard)->user()) {

            if ($user->id !== $userId) {

                self::logoutFromAllGuard();
                Auth::guard($guard)->loginUsingId($userId);
            }
        } else {

            self::logoutFromAllGuard();
            Auth::guard($guard)->loginUsingId($userId);
        }
    }

    public static function logoutFromAllGuard(): void
    {
        collect(config('auth.guards'))->except(['sanctum'])->each(function ($guard, $index) {

            Auth::guard($index)->logout();
            request()?->session()->invalidate();
            request()?->session()->regenerateToken();
        });
    }

    /**
     * @return bool
     */
    public static function checkAnyGuardLogin(): bool
    {
        $isLoggedIn = collect(config('auth.guards'))->except(['sanctum'])->first(function ($guard, $index) {
            return auth()->guard($index)->check();
        });

        return !is_null($isLoggedIn);
    }

    /**
     * @return string|null
     */
    public static function activeGuard(): ?string
    {
        foreach (array_keys(config('auth.guards')) as $guard) {
            if (auth()->guard($guard)->check()) {
                return $guard;
            }
        }

        return null;
    }

    /**
     * @return Authenticatable|null
     */
    public static function user(): ?Authenticatable
    {
        return Auth::guard(static::activeGuard())->user() ?: null;
    }

    /**
     * @param string|null $session_data
     * @return array
     * @throws RuntimeException
     */
    public static function decodeSessionContent(?string $session_data): array
    {
        $method = ini_get("session.serialize_handler");
        try {
            return match ($method) {
                "php" => self::decodePhpSessionContent($session_data),
                "php_binary" => self::decodePhpBinarySessionContent($session_data),
                default => throw new RuntimeException("Unsupported session.serialize_handler: " . $method . ". Supported: php, php_binary"),
            };
        } catch (Exception) {
            return [];
        }
    }

    /**
     * @param string|null $session_data
     * @return array
     * @throws RuntimeException
     */
    private static function decodePhpSessionContent(?string $session_data): array
    {
        $return_data = [];
        $offset = 0;

        if (!empty($session_data)) {

            while ($offset < strlen($session_data)) {

                if (!str_contains(substr($session_data, $offset), "|")) {
                    throw new RuntimeException("invalid data, remaining: " . substr($session_data, $offset));
                }

                $pos = strpos($session_data, "|", $offset);
                $num = $pos - $offset;
                $varName = substr($session_data, $offset, $num);
                $offset += $num + 1;
                $serializedData = substr($session_data, $offset);
                $data = @unserialize($serializedData, ['allowed_classes' => true]);
                $return_data[$varName] = $data;
                $offset += strlen(serialize($data));
            }
        }

        return $return_data;
    }

    /**
     * @param string|null $session_data
     * @return array
     */
    private static function decodePhpBinarySessionContent(?string $session_data): array
    {
        $return_data = [];
        $offset = 0;

        if (!empty($session_data)) {

            while ($offset < strlen($session_data)) {

                $num = ord($session_data[$offset]);
                ++$offset;
                $varName = substr($session_data, $offset, $num);
                $offset += $num;
                $data = @unserialize(substr($session_data, $offset), ['allowed_classes' => true]);
                $return_data[$varName] = $data;
                $offset += strlen(serialize($data));
            }
        }

        return $return_data;
    }
}
