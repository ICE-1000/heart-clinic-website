<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Lets users imported from WordPress sign in with their existing password.
 * On a successful match the WordPress hash is discarded and the password is
 * stored as a normal Laravel hash.
 *
 * Users can sign in with their username or their email address.
 */
class LegacyAwareUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(array $credentials)
    {
        if (isset($credentials['email']) && ! str_contains((string) $credentials['email'], '@')) {
            $credentials['name'] = $credentials['email'];
            unset($credentials['email']);
        }

        return parent::retrieveByCredentials($credentials);
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        $plain = (string) ($credentials['password'] ?? '');
        $legacy = $user->legacy_password ?? null;

        if ($legacy && self::checkWordPressHash($plain, $legacy)) {
            $user->forceFill(['password' => $plain, 'legacy_password' => null])->save();

            return true;
        }

        return parent::validateCredentials($user, $credentials);
    }

    public static function checkWordPressHash(string $password, string $hash): bool
    {
        // WordPress 6.8+: "$wp" + bcrypt( base64( HMAC-SHA384(password, "wp-sha384") ) )
        if (str_starts_with($hash, '$wp')) {
            $prehash = base64_encode(hash_hmac('sha384', trim($password), 'wp-sha384', true));

            return password_verify($prehash, substr($hash, 3));
        }

        // Plain bcrypt
        if (str_starts_with($hash, '$2y$')) {
            return password_verify($password, $hash);
        }

        // Older WordPress (portable phpass, "$P$" / "$H$")
        if (str_starts_with($hash, '$P$') || str_starts_with($hash, '$H$')) {
            return hash_equals($hash, self::phpass($password, $hash));
        }

        // Very old WordPress: MD5
        if (strlen($hash) === 32 && ctype_xdigit($hash)) {
            return hash_equals($hash, md5($password));
        }

        return false;
    }

    private static function phpass(string $password, string $setting): string
    {
        $itoa64 = './0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $countLog2 = strpos($itoa64, $setting[3]);
        if ($countLog2 < 7 || $countLog2 > 30) {
            return '*';
        }
        $count = 1 << $countLog2;
        $salt = substr($setting, 4, 8);
        if (strlen($salt) !== 8) {
            return '*';
        }
        $hash = md5($salt.$password, true);
        do {
            $hash = md5($hash.$password, true);
        } while (--$count);

        $output = substr($setting, 0, 12);
        $i = 0;
        $len = 16;
        do {
            $value = ord($hash[$i++]);
            $output .= $itoa64[$value & 0x3F];
            if ($i < $len) {
                $value |= ord($hash[$i]) << 8;
            }
            $output .= $itoa64[($value >> 6) & 0x3F];
            if ($i++ >= $len) {
                break;
            }
            if ($i < $len) {
                $value |= ord($hash[$i]) << 16;
            }
            $output .= $itoa64[($value >> 12) & 0x3F];
            if ($i++ >= $len) {
                break;
            }
            $output .= $itoa64[($value >> 18) & 0x3F];
        } while ($i < $len);

        return $output;
    }
}
