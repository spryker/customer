<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Customer\Business\Reader;

use Generated\Shared\Transfer\CustomerCollectionTransfer;
use Generated\Shared\Transfer\CustomerCriteriaFilterTransfer;
use Generated\Shared\Transfer\CustomerCriteriaSearchTermsTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\FilterTransfer;
use Generated\Shared\Transfer\MailTemplatePreviewEntityCollectionTransfer;
use Generated\Shared\Transfer\MailTemplatePreviewEntityConditionsTransfer;
use Generated\Shared\Transfer\MailTemplatePreviewEntityCriteriaTransfer;
use Generated\Shared\Transfer\MailTemplatePreviewEntityTransfer;
use Orm\Zed\Customer\Persistence\Map\SpyCustomerTableMap;
use Spryker\Zed\Customer\Business\Customer\CustomerInterface;
use Spryker\Zed\Customer\Persistence\CustomerRepositoryInterface;

class CustomerMailTemplatePreviewReader implements CustomerMailTemplatePreviewReaderInterface
{
    protected const string ORDER_DIRECTION_DESC = 'DESC';

    protected const string LABEL_PATTERN = '%s %s <%s>';

    public function __construct(
        protected CustomerInterface $customer,
        protected CustomerRepositoryInterface $customerRepository
    ) {
    }

    public function getMailTemplatePreviewEntityCollection(
        MailTemplatePreviewEntityCriteriaTransfer $mailTemplatePreviewEntityCriteriaTransfer
    ): MailTemplatePreviewEntityCollectionTransfer {
        $mailTemplatePreviewEntityConditionsTransfer = $mailTemplatePreviewEntityCriteriaTransfer
            ->getMailTemplatePreviewEntityConditions() ?? new MailTemplatePreviewEntityConditionsTransfer();
        $identifiers = $mailTemplatePreviewEntityConditionsTransfer->getIdentifiers();

        if ($identifiers !== []) {
            return $this->getMailTemplatePreviewEntityCollectionByIdentifiers(
                $identifiers,
                $mailTemplatePreviewEntityConditionsTransfer->getLimit(),
            );
        }

        $searchTerm = trim((string)$mailTemplatePreviewEntityConditionsTransfer->getSearchTerm());

        if ($searchTerm !== '') {
            return $this->mapCustomerCollectionToMailTemplatePreviewEntityCollection(
                $this->customerRepository->getCustomerCollectionByCriteria(
                    (new CustomerCriteriaFilterTransfer())
                        ->setLimit($mailTemplatePreviewEntityConditionsTransfer->getLimit())
                        ->setSearchTerms(
                            (new CustomerCriteriaSearchTermsTransfer())
                                ->setEmail($searchTerm)
                                ->setFirstName($searchTerm)
                                ->setLastName($searchTerm),
                        ),
                ),
            );
        }

        $customerCollectionTransfer = $this->customerRepository->getCustomerCollection(
            (new CustomerCollectionTransfer())->setFilter(
                (new FilterTransfer())
                    ->setLimit($mailTemplatePreviewEntityConditionsTransfer->getLimit())
                    ->setOrderBy(SpyCustomerTableMap::COL_ID_CUSTOMER)
                    ->setOrderDirection(static::ORDER_DIRECTION_DESC),
            ),
        );

        return $this->mapCustomerCollectionToMailTemplatePreviewEntityCollection($customerCollectionTransfer);
    }

    /**
     * @param array<string> $identifiers
     */
    protected function getMailTemplatePreviewEntityCollectionByIdentifiers(
        array $identifiers,
        ?int $limit
    ): MailTemplatePreviewEntityCollectionTransfer {
        $mailTemplatePreviewEntityCollectionTransfer = new MailTemplatePreviewEntityCollectionTransfer();

        foreach (array_slice($identifiers, 0, $limit) as $identifier) {
            $customerTransfer = $this->findCustomerTransfer($identifier);

            if ($customerTransfer === null) {
                continue;
            }

            $mailTemplatePreviewEntityCollectionTransfer->addMailTemplatePreviewEntity(
                $this->createMailTemplatePreviewEntityTransfer($customerTransfer)
                    ->setData($customerTransfer->toArray(true, true)),
            );
        }

        return $mailTemplatePreviewEntityCollectionTransfer;
    }

    protected function findCustomerTransfer(string $identifier): ?CustomerTransfer
    {
        $idCustomer = (int)$identifier;

        if ($idCustomer <= 0) {
            return null;
        }

        return $this->customer->findById(
            (new CustomerTransfer())->setIdCustomer($idCustomer),
        );
    }

    protected function mapCustomerCollectionToMailTemplatePreviewEntityCollection(
        CustomerCollectionTransfer $customerCollectionTransfer
    ): MailTemplatePreviewEntityCollectionTransfer {
        $mailTemplatePreviewEntityCollectionTransfer = new MailTemplatePreviewEntityCollectionTransfer();

        foreach ($customerCollectionTransfer->getCustomers() as $customerTransfer) {
            if ($customerTransfer->getIdCustomer() === null) {
                continue;
            }

            $mailTemplatePreviewEntityCollectionTransfer->addMailTemplatePreviewEntity(
                $this->createMailTemplatePreviewEntityTransfer($customerTransfer),
            );
        }

        return $mailTemplatePreviewEntityCollectionTransfer;
    }

    protected function createMailTemplatePreviewEntityTransfer(CustomerTransfer $customerTransfer): MailTemplatePreviewEntityTransfer
    {
        return (new MailTemplatePreviewEntityTransfer())
            ->setIdentifier((string)$customerTransfer->getIdCustomer())
            ->setLabel($this->buildLabel($customerTransfer));
    }

    protected function buildLabel(CustomerTransfer $customerTransfer): string
    {
        return trim(sprintf(
            static::LABEL_PATTERN,
            (string)$customerTransfer->getFirstName(),
            (string)$customerTransfer->getLastName(),
            (string)$customerTransfer->getEmail(),
        ));
    }
}
