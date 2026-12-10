<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Customer\Business\Plugin\MailManagement;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\MailTemplatePreviewEntityConditionsTransfer;
use Generated\Shared\Transfer\MailTemplatePreviewEntityCriteriaTransfer;
use Orm\Zed\Customer\Persistence\Map\SpyCustomerTableMap;
use Propel\Runtime\Propel;
use Spryker\Zed\Customer\Communication\Plugin\MailManagement\CustomerMailTemplatePreviewDataProviderPlugin;
use SprykerTest\Zed\Customer\CustomerBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Customer
 * @group Business
 * @group Plugin
 * @group MailManagement
 * @group CustomerMailTemplatePreviewDataProviderPluginTest
 * Add your own group annotations below this line
 */
class CustomerMailTemplatePreviewDataProviderPluginTest extends Unit
{
    protected const string ENTITY_NAME_CUSTOMER = 'Customer';

    protected const int OPTION_LIMIT = 1;

    protected const int OPTION_LIMIT_SEVERAL = 3;

    protected CustomerBusinessTester $tester;

    public function testGetEntityNameReturnsTheCustomerEntity(): void
    {
        // Arrange
        $customerMailTemplatePreviewDataProviderPlugin = new CustomerMailTemplatePreviewDataProviderPlugin();

        // Act
        $entityName = $customerMailTemplatePreviewDataProviderPlugin->getEntityName();

        // Assert
        $this->assertSame(static::ENTITY_NAME_CUSTOMER, $entityName);
    }

    public function testGetMailTemplatePreviewEntityCollectionOffersTheNewestCustomerWithinTheLimit(): void
    {
        // Arrange
        $customerTransfer = $this->tester->haveCustomer();
        $customerMailTemplatePreviewDataProviderPlugin = new CustomerMailTemplatePreviewDataProviderPlugin();

        // Act
        $mailTemplatePreviewEntityCollectionTransfer = $customerMailTemplatePreviewDataProviderPlugin
            ->getMailTemplatePreviewEntityCollection($this->createCriteria(static::OPTION_LIMIT));

        // Assert
        $mailTemplatePreviewEntityTransfers = $mailTemplatePreviewEntityCollectionTransfer
            ->getMailTemplatePreviewEntities()
            ->getArrayCopy();

        $this->assertCount(static::OPTION_LIMIT, $mailTemplatePreviewEntityTransfers);
        $this->assertSame(
            (string)$customerTransfer->getIdCustomer(),
            $mailTemplatePreviewEntityTransfers[0]->getIdentifier(),
        );
        $this->assertStringContainsString(
            (string)$customerTransfer->getEmail(),
            (string)$mailTemplatePreviewEntityTransfers[0]->getLabel(),
            'The label must identify the customer to a human picking it.',
        );
    }

    public function testGetMailTemplatePreviewEntityCollectionRunsTheSameQueriesForOneAndForSeveralCustomers(): void
    {
        // Arrange
        $this->tester->haveCustomer();
        $this->tester->haveCustomer();
        $this->tester->haveCustomer();

        // Act
        $queryCountForOneCustomer = $this->countListingQueries(static::OPTION_LIMIT);
        $queryCountForSeveralCustomers = $this->countListingQueries(static::OPTION_LIMIT_SEVERAL);

        // Assert
        $this->assertSame($queryCountForOneCustomer, $queryCountForSeveralCustomers);
    }

    public function testGetMailTemplatePreviewEntityCollectionReadsTheChosenCustomerByIdentifier(): void
    {
        // Arrange
        $customerTransfer = $this->tester->haveCustomer();
        $identifier = (string)$customerTransfer->getIdCustomer();

        // Act
        $mailTemplatePreviewEntityCollectionTransfer = (new CustomerMailTemplatePreviewDataProviderPlugin())
            ->getMailTemplatePreviewEntityCollection($this->createCriteria(static::OPTION_LIMIT, [$identifier]));

        // Assert
        $mailTemplatePreviewEntityTransfers = $mailTemplatePreviewEntityCollectionTransfer->getMailTemplatePreviewEntities();
        $this->assertCount(1, $mailTemplatePreviewEntityTransfers);
        $this->assertSame($identifier, $mailTemplatePreviewEntityTransfers->offsetGet(0)->getIdentifier());
        $this->assertSame($customerTransfer->getEmail(), $mailTemplatePreviewEntityTransfers->offsetGet(0)->getData()['email'] ?? null);
    }

    public function testGetMailTemplatePreviewEntityCollectionReturnsNoRecordForAnUnknownIdentifier(): void
    {
        // Act
        $mailTemplatePreviewEntityCollectionTransfer = (new CustomerMailTemplatePreviewDataProviderPlugin())
            ->getMailTemplatePreviewEntityCollection($this->createCriteria(static::OPTION_LIMIT, ['not-a-number']));

        // Assert
        $this->assertCount(0, $mailTemplatePreviewEntityCollectionTransfer->getMailTemplatePreviewEntities());
    }

    protected function countListingQueries(int $limit): int
    {
        /** @var \Propel\Runtime\Connection\ConnectionWrapper $connection */
        $connection = Propel::getWriteConnection(SpyCustomerTableMap::DATABASE_NAME);
        $connection->useDebug(true);
        $queryCountBefore = $connection->getQueryCount();

        $mailTemplatePreviewEntityCollectionTransfer = (new CustomerMailTemplatePreviewDataProviderPlugin())
            ->getMailTemplatePreviewEntityCollection($this->createCriteria($limit));

        $queryCount = $connection->getQueryCount() - $queryCountBefore;
        $connection->useDebug(false);
        $this->assertCount($limit, $mailTemplatePreviewEntityCollectionTransfer->getMailTemplatePreviewEntities());

        return $queryCount;
    }

    /**
     * @param array<string> $identifiers
     */
    protected function createCriteria(int $limit, array $identifiers = []): MailTemplatePreviewEntityCriteriaTransfer
    {
        return (new MailTemplatePreviewEntityCriteriaTransfer())->setMailTemplatePreviewEntityConditions(
            (new MailTemplatePreviewEntityConditionsTransfer())
                ->setLimit($limit)
                ->setIdentifiers($identifiers),
        );
    }
}
