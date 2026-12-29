<?php

namespace App\Support;

use InvalidArgumentException;

class TwoFactorAuthenticator
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generateSecret(): string
    {
        return $this->encodeBase32(random_bytes(20));
    }

    public function codeAt(string $secret, int $timestamp): string
    {
        $counter = intdiv($timestamp, 30);
        $counterBytes = pack('N2', ($counter >> 32) & 0xFFFFFFFF, $counter & 0xFFFFFFFF);
        $digest = hash_hmac('sha1', $counterBytes, $this->decodeBase32($secret), true);
        $offset = ord($digest[19]) & 0x0F;
        $binaryCode = unpack('N', substr($digest, $offset, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($binaryCode % 1_000_000), 6, '0', STR_PAD_LEFT);
    }

    public function matchingCounter(string $secret, string $code, ?int $timestamp = null): ?int
    {
        if (preg_match('/^\d{6}$/D', $code) !== 1) {
            return null;
        }

        $currentCounter = intdiv($timestamp ?? time(), 30);

        foreach ([0, -1, 1] as $offset) {
            $counter = $currentCounter + $offset;

            if ($counter >= 0 && hash_equals($this->codeAt($secret, $counter * 30), $code)) {
                return $counter;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function generateRecoveryCodes(int $count = 10): array
    {
        $codes = [];

        for ($index = 0; $index < $count; $index++) {
            $random = strtoupper(bin2hex(random_bytes(12)));
            $codes[] = implode('-', str_split($random, 8));
        }

        return $codes;
    }

    public function hashRecoveryCode(string $code): string
    {
        $normalizedCode = $this->normalizeRecoveryCode($code);

        if ($normalizedCode === null) {
            throw new InvalidArgumentException('The recovery code is not valid.');
        }

        return hash('sha256', $normalizedCode);
    }

    /**
     * @param  list<string>  $hashedCodes
     * @return list<string>|null
     */
    public function consumeRecoveryCode(array $hashedCodes, string $code): ?array
    {
        $normalizedCode = $this->normalizeRecoveryCode($code);

        if ($normalizedCode === null) {
            return null;
        }

        $candidateHash = hash('sha256', $normalizedCode);

        foreach ($hashedCodes as $index => $hashedCode) {
            if (hash_equals($hashedCode, $candidateHash)) {
                unset($hashedCodes[$index]);

                return array_values($hashedCodes);
            }
        }

        return null;
    }

    private function normalizeRecoveryCode(string $code): ?string
    {
        $normalizedCode = strtoupper(str_replace(['-', ' '], '', trim($code)));

        return preg_match('/^[A-F0-9]{24}$/D', $normalizedCode) === 1
            ? $normalizedCode
            : null;
    }

    private function encodeBase32(string $bytes): string
    {
        $encoded = '';
        $buffer = 0;
        $bits = 0;

        foreach (unpack('C*', $bytes) as $byte) {
            $buffer = ($buffer << 8) | $byte;
            $bits += 8;

            while ($bits >= 5) {
                $bits -= 5;
                $encoded .= self::BASE32_ALPHABET[($buffer >> $bits) & 0x1F];
                $buffer &= (1 << $bits) - 1;
            }
        }

        if ($bits > 0) {
            $encoded .= self::BASE32_ALPHABET[($buffer << (5 - $bits)) & 0x1F];
        }

        return $encoded;
    }

    private function decodeBase32(string $encoded): string
    {
        $encoded = strtoupper(rtrim(str_replace(' ', '', $encoded), '='));

        if ($encoded === '') {
            throw new InvalidArgumentException('The authenticator secret cannot be empty.');
        }

        $decoded = '';
        $buffer = 0;
        $bits = 0;

        foreach (str_split($encoded) as $character) {
            $value = strpos(self::BASE32_ALPHABET, $character);

            if ($value === false) {
                throw new InvalidArgumentException('The authenticator secret is not valid Base32.');
            }

            $buffer = ($buffer << 5) | $value;
            $bits += 5;

            if ($bits >= 8) {
                $bits -= 8;
                $decoded .= chr(($buffer >> $bits) & 0xFF);
                $buffer &= (1 << $bits) - 1;
            }
        }

        return $decoded;
    }
}
