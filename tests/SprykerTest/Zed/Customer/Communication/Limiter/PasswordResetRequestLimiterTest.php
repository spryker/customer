<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Customer\Communication\Limiter;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\SecurityCheckAttemptContextTransfer;
use Generated\Shared\Transfer\SecurityCheckAttemptResponseTransfer;
use Spryker\Client\SecurityBlocker\SecurityBlockerClientInterface;
use Spryker\Zed\Customer\Communication\Limiter\PasswordResetRequestLimiter;
use Spryker\Zed\Customer\CustomerConfig;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Customer
 * @group Communication
 * @group Limiter
 * @group PasswordResetRequestLimiterTest
 * Add your own group annotations below this line
 */
class PasswordResetRequestLimiterTest extends Unit
{
    protected const string EMAIL = 'john.doe@example.com';

    protected const string OTHER_EMAIL = 'jane.doe@example.com';

    protected const string EMAIL_WITH_UPPER_CASE_AND_SPACES = ' John.Doe@Example.com ';

    protected const int TTL = 900;

    protected const string SECURITY_CHECK_TYPE = 'customer:password_reset_request';

    public function testReserveRequestReturnsFalseWhenAttemptLimitIsExceeded(): void
    {
        // Arrange
        $passwordResetRequestLimiter = $this->createPasswordResetRequestLimiter(2, $this->createCountingSecurityBlockerClient());

        // Act
        $areRequestsReserved = [
            $passwordResetRequestLimiter->reserveRequest(static::EMAIL),
            $passwordResetRequestLimiter->reserveRequest(static::EMAIL),
            $passwordResetRequestLimiter->reserveRequest(static::EMAIL),
        ];

        // Assert
        $this->assertSame([true, true, false], $areRequestsReserved);
    }

    public function testReserveRequestReturnsTrueForOtherEmailWhenAttemptLimitIsExceededForEmail(): void
    {
        // Arrange
        $passwordResetRequestLimiter = $this->createPasswordResetRequestLimiter(1, $this->createCountingSecurityBlockerClient());
        $passwordResetRequestLimiter->reserveRequest(static::EMAIL);
        $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::OTHER_EMAIL);

        // Assert
        $this->assertTrue($isRequestReserved);
    }

    public function testReserveRequestCountsEmailCaseAndSurroundingSpacesAsSameEmail(): void
    {
        // Arrange
        $passwordResetRequestLimiter = $this->createPasswordResetRequestLimiter(1, $this->createCountingSecurityBlockerClient());
        $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::EMAIL_WITH_UPPER_CASE_AND_SPACES);

        // Assert
        $this->assertFalse($isRequestReserved);
    }

    public function testReserveRequestPassesTypeHashedEmailAndTtlToSecurityBlockerClient(): void
    {
        // Arrange
        $securityBlockerClientMock = $this->createMock(SecurityBlockerClientInterface::class);
        $passwordResetRequestLimiter = $this->createPasswordResetRequestLimiter(1, $securityBlockerClientMock);

        // Expect
        $securityBlockerClientMock->expects($this->once())
            ->method('incrementAttemptCount')
            ->with($this->callback(function (SecurityCheckAttemptContextTransfer $securityCheckAttemptContextTransfer): bool {
                return $securityCheckAttemptContextTransfer->getType() === static::SECURITY_CHECK_TYPE
                    && $securityCheckAttemptContextTransfer->getIdentifier() === hash('sha256', static::EMAIL)
                    && $securityCheckAttemptContextTransfer->getTtl() === static::TTL;
            }))
            ->willReturn((new SecurityCheckAttemptResponseTransfer())->setNumberOfAttempts(1));

        // Act
        $passwordResetRequestLimiter->reserveRequest(static::EMAIL);
    }

    /**
     * @dataProvider getDisabledPasswordResetRequestAttemptLimitDataProvider
     */
    public function testReserveRequestReturnsTrueAndDoesNotCountRequestWhenAttemptLimitIsDisabled(int $passwordResetRequestAttemptLimit): void
    {
        // Arrange
        $securityBlockerClientMock = $this->createMock(SecurityBlockerClientInterface::class);
        $securityBlockerClientMock->expects($this->never())->method('incrementAttemptCount');
        $passwordResetRequestLimiter = $this->createPasswordResetRequestLimiter($passwordResetRequestAttemptLimit, $securityBlockerClientMock);

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Assert
        $this->assertTrue($isRequestReserved);
    }

    /**
     * @return array<string, array<int>>
     */
    public function getDisabledPasswordResetRequestAttemptLimitDataProvider(): array
    {
        return [
            'zero limit' => [0],
            'negative limit' => [-1],
        ];
    }

    protected function createPasswordResetRequestLimiter(
        int $passwordResetRequestAttemptLimit,
        SecurityBlockerClientInterface $securityBlockerClient
    ): PasswordResetRequestLimiter {
        $customerConfigMock = $this->createMock(CustomerConfig::class);
        $customerConfigMock->method('getPasswordResetRequestAttemptLimit')->willReturn($passwordResetRequestAttemptLimit);
        $customerConfigMock->method('getPasswordResetRequestAttemptLimitTtl')->willReturn(static::TTL);

        return new PasswordResetRequestLimiter($securityBlockerClient, $customerConfigMock);
    }

    protected function createCountingSecurityBlockerClient(): SecurityBlockerClientInterface
    {
        $numberOfAttemptsByIdentifier = [];
        $securityBlockerClientMock = $this->createMock(SecurityBlockerClientInterface::class);
        $securityBlockerClientMock->method('incrementAttemptCount')->willReturnCallback(
            function (SecurityCheckAttemptContextTransfer $securityCheckAttemptContextTransfer) use (&$numberOfAttemptsByIdentifier): SecurityCheckAttemptResponseTransfer {
                $identifier = $securityCheckAttemptContextTransfer->getIdentifierOrFail();
                $numberOfAttemptsByIdentifier[$identifier] = ($numberOfAttemptsByIdentifier[$identifier] ?? 0) + 1;

                return (new SecurityCheckAttemptResponseTransfer())->setNumberOfAttempts($numberOfAttemptsByIdentifier[$identifier]);
            },
        );

        return $securityBlockerClientMock;
    }
}
