<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Customer\Communication\Limiter;

use Generated\Shared\Transfer\SecurityCheckAttemptContextTransfer;
use Spryker\Client\SecurityBlocker\SecurityBlockerClientInterface;
use Spryker\Zed\Customer\CustomerConfig;

class PasswordResetRequestLimiter implements PasswordResetRequestLimiterInterface
{
    protected const string SECURITY_CHECK_TYPE = 'customer:password_reset_request';

    protected const string IDENTIFIER_HASH_ALGORITHM = 'sha256';

    public function __construct(
        protected SecurityBlockerClientInterface $securityBlockerClient,
        protected CustomerConfig $customerConfig
    ) {
    }

    public function reserveRequest(string $email): bool
    {
        $limit = $this->customerConfig->getPasswordResetRequestAttemptLimit();

        if ($limit <= 0) {
            return true;
        }

        $securityCheckAttemptContextTransfer = (new SecurityCheckAttemptContextTransfer())
            ->setType(static::SECURITY_CHECK_TYPE)
            ->setIdentifier(hash(static::IDENTIFIER_HASH_ALGORITHM, mb_strtolower(trim($email))))
            ->setTtl($this->customerConfig->getPasswordResetRequestAttemptLimitTtl());

        return $this->securityBlockerClient
            ->incrementAttemptCount($securityCheckAttemptContextTransfer)
            ->getNumberOfAttemptsOrFail() <= $limit;
    }
}
