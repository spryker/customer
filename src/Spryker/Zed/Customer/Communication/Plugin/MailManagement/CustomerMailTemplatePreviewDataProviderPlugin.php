<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Customer\Communication\Plugin\MailManagement;

use Generated\Shared\Transfer\MailTemplatePreviewEntityCollectionTransfer;
use Generated\Shared\Transfer\MailTemplatePreviewEntityCriteriaTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\MailManagementExtension\Dependency\Plugin\MailTemplatePreviewDataProviderPluginInterface;

/**
 * @method \Spryker\Zed\Customer\Business\CustomerFacadeInterface getFacade()
 * @method \Spryker\Zed\Customer\Business\CustomerBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\Customer\Communication\CustomerCommunicationFactory getFactory()
 * @method \Spryker\Zed\Customer\CustomerConfig getConfig()
 * @method \Spryker\Zed\Customer\Persistence\CustomerQueryContainerInterface getQueryContainer()
 */
class CustomerMailTemplatePreviewDataProviderPlugin extends AbstractPlugin implements MailTemplatePreviewDataProviderPluginInterface
{
    protected const string ENTITY_NAME = 'Customer';

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getEntityName(): string
    {
        return static::ENTITY_NAME;
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getMailTemplatePreviewEntityCollection(
        MailTemplatePreviewEntityCriteriaTransfer $mailTemplatePreviewEntityCriteriaTransfer
    ): MailTemplatePreviewEntityCollectionTransfer {
        return $this->getBusinessFactory()
            ->createCustomerMailTemplatePreviewReader()
            ->getMailTemplatePreviewEntityCollection($mailTemplatePreviewEntityCriteriaTransfer);
    }
}
