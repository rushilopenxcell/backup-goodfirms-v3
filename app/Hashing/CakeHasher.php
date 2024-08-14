<?php

namespace App\Hashing;

use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Hashing\AbstractHasher;
use RuntimeException;

class CakeHasher extends AbstractHasher implements Hasher
{
    /**
     * The default security salt.
     *
     * @var string
     */
    protected string $securitySalt = '';

    /**
     * Indicates whether to perform an algorithm check.
     *
     * @var string
     */
    protected string $hashType = 'sha1';

    /**
     * Create a new hasher instance.
     *
     * @param  array  $options
     * @return void
     */
    public function __construct(array $options = [])
    {
        $this->securitySalt = $options['securitySalt'] ?? $this->securitySalt;
        $this->hashType = $options['hashType'] ?? $this->hashType;
    }

    /**
     * Hash the given value.
     *
     * @param  string  $value
     * @param  array  $options
     * @return string
     *
     * @throws RuntimeException
     */
    public function make($value, array $options = []): string
    {
        $hash = hash($this->getHashType($options), $this->getSalt($options) . $value);

        if (!$hash) {
            throw new RuntimeException('Cake hashing not supported.');
        }

        return $hash;
    }

    /**
     * Check the given plain value against a hash.
     *
     * @param  string  $value
     * @param  string  $hashedValue
     * @param  array  $options
     * @return bool
     */
    public function check($value, $hashedValue, array $options = []): bool
    {
        return $this->make($value) === $hashedValue;
    }

    /**
     * Check if the given hash has been hashed using the given options.
     *
     * @param  string  $hashedValue
     * @param  array  $options
     * @return bool
     */
    public function needsRehash($hashedValue, array $options = []): bool
    {
        return false;
    }

    /**
     * Extract the salt value from the options array.
     *
     * @param  array  $options
     * @return string
     */
    protected function getSalt(array $options = []): string
    {
        return $options['securitySalt'] ?? $this->securitySalt;
    }

    /**
     * Extract the hashType value from the options array.
     *
     * @param  array  $options
     * @return string
     */
    protected function getHashType(array $options = []): string
    {
        return $options['hashType'] ?? $this->hashType;
    }
}
