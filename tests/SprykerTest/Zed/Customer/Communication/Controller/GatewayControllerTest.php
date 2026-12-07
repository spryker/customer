<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Customer\Communication\Controller;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CustomerErrorTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\SecurityCheckAttemptResponseTransfer;
use Spryker\Client\SecurityBlocker\SecurityBlockerClientInterface;
use Spryker\Shared\Customer\Code\Messages;
use Spryker\Zed\Customer\Communication\Controller\GatewayController;
use Spryker\Zed\Customer\Communication\CustomerCommunicationFactory;
use Spryker\Zed\Customer\CustomerDependencyProvider;
use SprykerTest\Zed\Customer\CustomerCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Customer
 * @group Communication
 * @group Controller
 * @group GatewayControllerTest
 * Add your own group annotations below this line
 */
class GatewayControllerTest extends Unit
{
    protected const string EMAIL_WITHOUT_ACCOUNT = 'gateway-controller-test-no-account@example.com';

    protected const int NUMBER_OF_ATTEMPTS_ABOVE_DEFAULT_LIMIT = 4;

    protected const int NUMBER_OF_ATTEMPTS_WITHIN_DEFAULT_LIMIT = 1;

    protected CustomerCommunicationTester $tester;

    public function testSendPasswordRestoreMailActionReturnsLimitReachedErrorForEmailWithAccountWhenLimitIsExceeded(): void
    {
        // Arrange
        $customerTransfer = $this->tester->haveCustomer();
        $gatewayController = $this->createGatewayController(static::NUMBER_OF_ATTEMPTS_ABOVE_DEFAULT_LIMIT);

        // Act
        $customerResponseTransfer = $gatewayController->sendPasswordRestoreMailAction(
            (new CustomerTransfer())->setEmail($customerTransfer->getEmailOrFail()),
        );

        // Assert
        $this->assertFalse($customerResponseTransfer->getIsSuccess());
        $this->assertSame([Messages::CUSTOMER_PASSWORD_RECOVERY_LIMIT_REACHED], $this->getErrorMessages($customerResponseTransfer->getErrors()->getArrayCopy()));
    }

    public function testSendPasswordRestoreMailActionReturnsLimitReachedErrorForEmailWithoutAccountWhenLimitIsExceeded(): void
    {
        // Arrange
        $gatewayController = $this->createGatewayController(static::NUMBER_OF_ATTEMPTS_ABOVE_DEFAULT_LIMIT);

        // Act
        $customerResponseTransfer = $gatewayController->sendPasswordRestoreMailAction(
            (new CustomerTransfer())->setEmail(static::EMAIL_WITHOUT_ACCOUNT),
        );

        // Assert
        $this->assertFalse($customerResponseTransfer->getIsSuccess());
        $this->assertSame([Messages::CUSTOMER_PASSWORD_RECOVERY_LIMIT_REACHED], $this->getErrorMessages($customerResponseTransfer->getErrors()->getArrayCopy()));
    }

    public function testSendPasswordRestoreMailActionDelegatesToFacadeWhenLimitIsNotExceeded(): void
    {
        // Arrange
        $gatewayController = $this->createGatewayController(static::NUMBER_OF_ATTEMPTS_WITHIN_DEFAULT_LIMIT);

        // Act
        $customerResponseTransfer = $gatewayController->sendPasswordRestoreMailAction(
            (new CustomerTransfer())->setEmail(static::EMAIL_WITHOUT_ACCOUNT),
        );

        // Assert
        $this->assertTrue($customerResponseTransfer->getIsSuccess());
        $this->assertCount(0, $customerResponseTransfer->getErrors());
    }

    protected function createGatewayController(int $numberOfAttempts): GatewayController
    {
        $securityBlockerClientMock = $this->createMock(SecurityBlockerClientInterface::class);
        $securityBlockerClientMock->method('incrementAttemptCount')
            ->willReturn((new SecurityCheckAttemptResponseTransfer())->setNumberOfAttempts($numberOfAttempts));
        $this->tester->setDependency(CustomerDependencyProvider::CLIENT_SECURITY_BLOCKER, $securityBlockerClientMock);

        /** @var \Spryker\Zed\Customer\Communication\CustomerCommunicationFactory $customerCommunicationFactory */
        $customerCommunicationFactory = $this->tester->getFactory();

        return new class ($customerCommunicationFactory) extends GatewayController {
            public function __construct(CustomerCommunicationFactory $customerCommunicationFactory)
            {
                $this->factory = $customerCommunicationFactory;
            }
        };
    }

    /**
     * @param array<\Generated\Shared\Transfer\CustomerErrorTransfer> $customerErrorTransfers
     *
     * @return list<string|null>
     */
    protected function getErrorMessages(array $customerErrorTransfers): array
    {
        return array_map(fn (CustomerErrorTransfer $customerErrorTransfer): ?string => $customerErrorTransfer->getMessage(), array_values($customerErrorTransfers));
    }
}
