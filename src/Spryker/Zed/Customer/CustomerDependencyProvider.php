<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Customer;

use Orm\Zed\Locale\Persistence\SpyLocaleQuery;
use Spryker\Service\Customer\CustomerServiceInterface;
use Spryker\Shared\Kernel\ContainerInterface;
use Spryker\Zed\Customer\Dependency\Client\CustomerToStorageRedisClientBridge;
use Spryker\Zed\Customer\Dependency\Facade\CustomerToCountryBridge;
use Spryker\Zed\Customer\Dependency\Facade\CustomerToLocaleBridge;
use Spryker\Zed\Customer\Dependency\Facade\CustomerToMailBridge;
use Spryker\Zed\Customer\Dependency\Facade\CustomerToRouterFacadeBridge;
use Spryker\Zed\Customer\Dependency\Facade\CustomerToSequenceNumberBridge;
use Spryker\Zed\Customer\Dependency\Facade\CustomerToStoreFacadeBridge;
use Spryker\Zed\Customer\Dependency\Service\CustomerToUtilDateTimeServiceBridge;
use Spryker\Zed\Customer\Dependency\Service\CustomerToUtilSanitizeServiceBridge;
use Spryker\Zed\Customer\Dependency\Service\CustomerToUtilValidateServiceBridge;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\Customer\CustomerConfig getConfig()
 */
class CustomerDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_SEQUENCE_NUMBER = 'FACADE_SEQUENCE_NUMBER';

    /**
     * @var string
     */
    public const FACADE_COUNTRY = 'FACADE_COUNTRY';

    /**
     * @var string
     */
    public const FACADE_LOCALE = 'FACADE_LOCALE';

    /**
     * @var string
     */
    public const FACADE_MAIL = 'FACADE_MAIL';

    /**
     * @var string
     */
    public const FACADE_ROUTER = 'FACADE_ROUTER';

    /**
     * @var string
     */
    public const FACADE_STORE = 'FACADE_STORE';

    /**
     * @deprecated Use SERVICE_UTIL_DATE_TIME instead.
     *
     * @var string
     */
    public const SERVICE_DATE_FORMATTER = 'SERVICE_DATE_FORMATTER';

    /**
     * @var string
     */
    public const SERVICE_UTIL_VALIDATE = 'SERVICE_UTIL_VALIDATE';

    /**
     * @var string
     */
    public const SERVICE_UTIL_SANITIZE = 'SERVICE_UTIL_SANITIZE';

    /**
     * @var string
     */
    public const SERVICE_UTIL_DATE_TIME = 'SERVICE_UTIL_DATE_TIME';

    /**
     * @var string
     */
    public const SERVICE_CUSTOMER = 'SERVICE_CUSTOMER';

    /**
     * @var string
     */
    public const CLIENT_STORAGE_REDIS = 'CLIENT_STORAGE_REDIS';

    public const string CLIENT_SECURITY_BLOCKER = 'CLIENT_SECURITY_BLOCKER';

    /**
     * @uses \Spryker\Zed\Http\Communication\Plugin\Application\HttpApplicationPlugin::SERVICE_SUB_REQUEST
     *
     * @var string
     */
    protected const SERVICE_SUB_REQUEST = 'sub_request';

    /**
     * @var string
     */
    public const PROPEL_QUERY_LOCALE = 'PROPEL_QUERY_LOCALE';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_ANONYMIZER = 'PLUGINS_CUSTOMER_ANONYMIZER';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_TRANSFER_EXPANDER = 'PLUGINS_CUSTOMER_TRANSFER_EXPANDER';

    /**
     * @var string
     */
    public const PLUGINS_POST_CUSTOMER_REGISTRATION = 'PLUGINS_POST_CUSTOMER_REGISTRATION';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_TABLE_ACTION_EXPANDER = 'PLUGINS_CUSTOMER_TABLE_ACTION_EXPANDER';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_POST_DELETE = 'PLUGINS_CUSTOMER_POST_DELETE';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_PRE_UPDATE = 'PLUGINS_CUSTOMER_PRE_UPDATE';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_VALIDATOR = 'PLUGINS_CUSTOMER_VALIDATOR';

    public const PLUGINS_ADDRESS_VALIDATOR = 'PLUGINS_ADDRESS_VALIDATOR';

    /**
     * @var string
     */
    public const SUB_REQUEST_HANDLER = 'SUB_REQUEST_HANDLER';

    public const string PLUGINS_OAUTH_CUSTOMER_AUTHENTICATION_STRATEGY = 'PLUGINS_OAUTH_CUSTOMER_AUTHENTICATION_STRATEGY';

    public const string PLUGINS_OAUTH_CUSTOMER_POST_RESOLVE = 'PLUGINS_OAUTH_CUSTOMER_POST_RESOLVE';

    public const string PLUGINS_OAUTH_CUSTOMER_RESTRICTION = 'PLUGINS_OAUTH_CUSTOMER_RESTRICTION';

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    public function provideBusinessLayerDependencies(Container $container)
    {
        $container = $this->addSequenceNumberFacade($container);
        $container = $this->addCountryFacade($container);
        $container = $this->addMailFacade($container);
        $container = $this->addPropelQueryLocale($container);
        $container = $this->addStoreFacade($container);
        $container = $this->addCustomerAnonymizerPlugins($container);
        $container = $this->addUtilValidateService($container);
        $container = $this->addLocaleFacade($container);
        $container = $this->addCustomerTransferExpanderPlugins($container);
        $container = $this->addPostCustomerRegistrationPlugins($container);
        $container = $this->addCustomerService($container);
        $container = $this->addCustomerPostDeletePlugins($container);
        $container = $this->addCustomerPreUpdatePlugins($container);
        $container = $this->addCustomerValidatorPlugins($container);
        $container = $this->addAddressValidatorPlugins($container);
        $container = $this->addStorageRedisClient($container);
        $container = $this->addSecurityBlockerClient($container);
        $container = $this->addOauthCustomerAuthenticationStrategyPlugins($container);
        $container = $this->addOauthCustomerPostResolvePlugins($container);
        $container = $this->addOauthCustomerRestrictionPlugins($container);

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    public function provideCommunicationLayerDependencies(Container $container)
    {
        $container = $this->addCountryFacade($container);
        $container = $this->addDateFormatterService($container);
        $container = $this->addStoreFacade($container);
        $container = $this->addUtilSanitizeService($container);
        $container = $this->addUtilDateTimeService($container);
        $container = $this->addLocaleFacade($container);
        $container = $this->addSubRequestHandler($container);
        $container = $this->provideCustomerTableActionPlugins($container);
        $container = $this->addRouterFacade($container);
        $container = $this->addSecurityBlockerClient($container);

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addCustomerAnonymizerPlugins(Container $container)
    {
        $container->set(static::PLUGINS_CUSTOMER_ANONYMIZER, function (Container $container) {
            return $this->getCustomerAnonymizerPlugins();
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addPostCustomerRegistrationPlugins($container)
    {
        $container->set(static::PLUGINS_POST_CUSTOMER_REGISTRATION, function () {
            return $this->getPostCustomerRegistrationPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\Customer\Dependency\Plugin\CustomerAnonymizerPluginInterface>
     */
    protected function getCustomerAnonymizerPlugins()
    {
        return [];
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addUtilValidateService(Container $container)
    {
        $container->set(static::SERVICE_UTIL_VALIDATE, function (Container $container) {
            return new CustomerToUtilValidateServiceBridge($container->getLocator()->utilValidate()->service());
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    public function addCustomerTransferExpanderPlugins(Container $container)
    {
        $container->set(static::PLUGINS_CUSTOMER_TRANSFER_EXPANDER, function (Container $container) {
            return $this->getCustomerTransferExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\Customer\Dependency\Plugin\CustomerTransferExpanderPluginInterface>
     */
    protected function getCustomerTransferExpanderPlugins()
    {
        return [];
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addUtilSanitizeService(Container $container)
    {
        $container->set(static::SERVICE_UTIL_SANITIZE, function (Container $container) {
            return new CustomerToUtilSanitizeServiceBridge($container->getLocator()->utilSanitize()->service());
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addLocaleFacade(Container $container)
    {
        $container->set(static::FACADE_LOCALE, function (Container $container) {
            return new CustomerToLocaleBridge($container->getLocator()->locale()->facade());
        });

        return $container;
    }

    protected function addSequenceNumberFacade(Container $container): Container
    {
        $container->set(static::FACADE_SEQUENCE_NUMBER, function (Container $container) {
            return new CustomerToSequenceNumberBridge($container->getLocator()->sequenceNumber()->facade());
        });

        return $container;
    }

    protected function addCountryFacade(Container $container): Container
    {
        $container->set(static::FACADE_COUNTRY, function (Container $container) {
            return new CustomerToCountryBridge($container->getLocator()->country()->facade());
        });

        return $container;
    }

    protected function addMailFacade(Container $container): Container
    {
        $container->set(static::FACADE_MAIL, function (Container $container) {
            return new CustomerToMailBridge($container->getLocator()->mail()->facade());
        });

        return $container;
    }

    protected function addPropelQueryLocale(Container $container): Container
    {
        $container->set(static::PROPEL_QUERY_LOCALE, $container->factory(function (Container $container) {
            return SpyLocaleQuery::create();
        }));

        return $container;
    }

    protected function addDateFormatterService(Container $container): Container
    {
        $container->set(static::SERVICE_DATE_FORMATTER, function (Container $container) {
            return $container->getLocator()->utilDateTime()->service();
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addUtilDateTimeService($container): Container
    {
        $container->set(static::SERVICE_UTIL_DATE_TIME, function (Container $container) {
            return new CustomerToUtilDateTimeServiceBridge($container->getLocator()->utilDateTime()->service());
        });

        return $container;
    }

    protected function addSubRequestHandler(Container $container): Container
    {
        $container->set(static::SUB_REQUEST_HANDLER, function (ContainerInterface $container) {
            return $container->getApplicationService(static::SERVICE_SUB_REQUEST);
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\CustomerExtension\Dependency\Plugin\PostCustomerRegistrationPluginInterface>
     */
    protected function getPostCustomerRegistrationPlugins(): array
    {
        return [];
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function provideCustomerTableActionPlugins($container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_TABLE_ACTION_EXPANDER, function () {
            return $this->getCustomerTableActionExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\CustomerTableActionExpanderPluginInterface>
     */
    protected function getCustomerTableActionExpanderPlugins(): array
    {
        return [];
    }

    protected function addCustomerPostDeletePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_POST_DELETE, function () {
            return $this->getCustomerPostDeletePlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\CustomerExtension\Dependency\Plugin\CustomerPostDeletePluginInterface>
     */
    protected function getCustomerPostDeletePlugins(): array
    {
        return [];
    }

    protected function addCustomerService(Container $container): Container
    {
        $container->set(static::SERVICE_CUSTOMER, function (Container $container): CustomerServiceInterface {
            return $container->getLocator()->customer()->service();
        });

        return $container;
    }

    protected function addRouterFacade(Container $container): Container
    {
        $container->set(static::FACADE_ROUTER, function (Container $container) {
            return new CustomerToRouterFacadeBridge(
                $container->getLocator()->router()->facade(),
            );
        });

        return $container;
    }

    protected function addStoreFacade(Container $container): Container
    {
        $container->set(static::FACADE_STORE, function (Container $container) {
            return new CustomerToStoreFacadeBridge($container->getLocator()->store()->facade());
        });

        return $container;
    }

    protected function addCustomerValidatorPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_VALIDATOR, function () {
            return $this->getCustomerValidatorPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\CustomerValidatorPluginInterface>
     */
    protected function getCustomerValidatorPlugins(): array
    {
        return [];
    }

    protected function addAddressValidatorPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_ADDRESS_VALIDATOR, function () {
            return $this->getAddressValidatorPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\AddressValidatorPluginInterface>
     */
    protected function getAddressValidatorPlugins(): array
    {
        return [];
    }

    protected function addCustomerPreUpdatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_PRE_UPDATE, function () {
            return $this->getCustomerPreUpdatePlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\CustomerPreUpdatePluginInterface>
     */
    protected function getCustomerPreUpdatePlugins(): array
    {
        return [];
    }

    protected function addStorageRedisClient(Container $container): Container
    {
        $container->set(static::CLIENT_STORAGE_REDIS, function (Container $container) {
            return new CustomerToStorageRedisClientBridge(
                $container->getLocator()->storageRedis()->client(),
            );
        });

        return $container;
    }

    protected function addSecurityBlockerClient(Container $container): Container
    {
        $container->set(static::CLIENT_SECURITY_BLOCKER, function (Container $container) {
            return $container->getLocator()->securityBlocker()->client();
        });

        return $container;
    }

    protected function addOauthCustomerAuthenticationStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_OAUTH_CUSTOMER_AUTHENTICATION_STRATEGY, function () {
            return $this->getOauthCustomerAuthenticationStrategyPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\OauthCustomerAuthenticationStrategyPluginInterface>
     */
    protected function getOauthCustomerAuthenticationStrategyPlugins(): array
    {
        return [];
    }

    protected function addOauthCustomerPostResolvePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_OAUTH_CUSTOMER_POST_RESOLVE, function () {
            return $this->getOauthCustomerPostResolvePlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\OauthCustomerPostResolvePluginInterface>
     */
    protected function getOauthCustomerPostResolvePlugins(): array
    {
        return [];
    }

    protected function addOauthCustomerRestrictionPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_OAUTH_CUSTOMER_RESTRICTION, function () {
            return $this->getOauthCustomerRestrictionPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CustomerExtension\Dependency\Plugin\OauthCustomerRestrictionPluginInterface>
     */
    protected function getOauthCustomerRestrictionPlugins(): array
    {
        return [];
    }
}
