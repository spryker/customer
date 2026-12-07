<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Customer\Communication;

use Codeception\Test\Unit;
use Spryker\Zed\Customer\CustomerConfig;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Customer
 * @group Communication
 * @group CustomerConfigTest
 * Add your own group annotations below this line
 */
class CustomerConfigTest extends Unit
{
    protected const string CONFIGURATION_KEY_NUMBER_OF_REQUESTS = 'security:password_reset:customer:number_of_requests';

    protected const string CONFIGURATION_KEY_COUNTING_WINDOW = 'security:password_reset:customer:counting_window';

    protected const string CONFIGURED_NUMBER_OF_REQUESTS = '5';

    protected const string CONFIGURED_COUNTING_WINDOW_MINUTES = '20';

    protected const int DEFAULT_NUMBER_OF_REQUESTS = 3;

    protected const int DEFAULT_COUNTING_WINDOW_SECONDS = 900;

    protected const int CONFIGURED_COUNTING_WINDOW_SECONDS = 1200;

    public function testGetPasswordResetRequestAttemptLimitReturnsBackOfficeSettingValue(): void
    {
        // Arrange
        $customerConfig = $this->createCustomerConfig([static::CONFIGURATION_KEY_NUMBER_OF_REQUESTS => static::CONFIGURED_NUMBER_OF_REQUESTS]);

        // Act
        $passwordResetRequestAttemptLimit = $customerConfig->getPasswordResetRequestAttemptLimit();

        // Assert
        $this->assertSame((int)static::CONFIGURED_NUMBER_OF_REQUESTS, $passwordResetRequestAttemptLimit);
    }

    public function testGetPasswordResetRequestAttemptLimitReturnsDefaultWhenBackOfficeSettingHasNoValue(): void
    {
        // Arrange
        $customerConfig = $this->createCustomerConfig([]);

        // Act
        $passwordResetRequestAttemptLimit = $customerConfig->getPasswordResetRequestAttemptLimit();

        // Assert
        $this->assertSame(static::DEFAULT_NUMBER_OF_REQUESTS, $passwordResetRequestAttemptLimit);
    }

    public function testGetPasswordResetRequestAttemptLimitTtlReturnsBackOfficeSettingValueInSeconds(): void
    {
        // Arrange
        $customerConfig = $this->createCustomerConfig([static::CONFIGURATION_KEY_COUNTING_WINDOW => static::CONFIGURED_COUNTING_WINDOW_MINUTES]);

        // Act
        $passwordResetRequestAttemptLimitTtl = $customerConfig->getPasswordResetRequestAttemptLimitTtl();

        // Assert
        $this->assertSame(static::CONFIGURED_COUNTING_WINDOW_SECONDS, $passwordResetRequestAttemptLimitTtl);
    }

    public function testGetPasswordResetRequestAttemptLimitTtlReturnsDefaultWhenBackOfficeSettingHasNoValue(): void
    {
        // Arrange
        $customerConfig = $this->createCustomerConfig([]);

        // Act
        $passwordResetRequestAttemptLimitTtl = $customerConfig->getPasswordResetRequestAttemptLimitTtl();

        // Assert
        $this->assertSame(static::DEFAULT_COUNTING_WINDOW_SECONDS, $passwordResetRequestAttemptLimitTtl);
    }

    /**
     * @param array<string, string> $settingValues
     */
    protected function createCustomerConfig(array $settingValues): CustomerConfig
    {
        return new class ($settingValues) extends CustomerConfig {
            /**
             * @param array<string, string> $settingValues
             */
            public function __construct(protected array $settingValues)
            {
            }

            /**
             * @param array<\Generated\Shared\Transfer\ConfigurationScopeTransfer> $configurationScopes
             */
            protected function getModuleConfig(string $key, mixed $default = null, array $configurationScopes = []): mixed
            {
                return $this->settingValues[$key] ?? $default;
            }
        };
    }
}
