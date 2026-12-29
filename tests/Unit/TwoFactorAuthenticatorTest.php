<?php

namespace Tests\Unit;

use App\Support\TwoFactorAuthenticator;
use PHPUnit\Framework\TestCase;

class TwoFactorAuthenticatorTest extends TestCase
{
    public function test_totp_matches_the_rfc_6238_sha1_vector(): void
    {
        $authenticator = new TwoFactorAuthenticator;
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

        $this->assertSame('287082', $authenticator->codeAt($secret, 59));
        $this->assertSame(1, $authenticator->matchingCounter($secret, '287082', 59));
        $this->assertNull($authenticator->matchingCounter($secret, '000000', 59));
    }

    public function test_recovery_codes_are_hashed_and_consumed_once(): void
    {
        $authenticator = new TwoFactorAuthenticator;
        $recoveryCode = $authenticator->generateRecoveryCodes(1)[0];
        $hashedCode = $authenticator->hashRecoveryCode($recoveryCode);

        $this->assertIsString($hashedCode);
        $remainingCodes = $authenticator->consumeRecoveryCode([$hashedCode], $recoveryCode);

        $this->assertSame([], $remainingCodes);
        $this->assertNull($authenticator->consumeRecoveryCode($remainingCodes, $recoveryCode));
    }

    public function test_matching_counter_accepts_the_previous_and_next_time_step(): void
    {
        $authenticator = new TwoFactorAuthenticator;
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

        $this->assertSame(2, $authenticator->matchingCounter($secret, $authenticator->codeAt($secret, 60), 89));
        $this->assertSame(3, $authenticator->matchingCounter($secret, $authenticator->codeAt($secret, 90), 89));
    }
}
