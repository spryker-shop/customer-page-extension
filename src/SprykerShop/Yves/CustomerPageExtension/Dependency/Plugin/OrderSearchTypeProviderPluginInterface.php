<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin;

/**
 * Provides the order search types offered in the order history search form, in addition to the ones of
 * `SprykerShop\Yves\CustomerPage\CustomerPageConfig::ORDER_SEARCH_TYPES`.
 *
 * Use this plugin interface to offer a search type that another module resolves in Zed through an
 * `Spryker\Zed\SalesExtension\Dependency\Plugin\SearchOrderQueryExpanderPluginInterface` plugin.
 */
interface OrderSearchTypeProviderPluginInterface
{
    /**
     * Specification:
     * - Returns the glossary key of the label of every order search type the module offers, indexed by search type.
     * - A returned search type is sent to Zed as the type of the search filter field.
     * - The module owns the returned glossary keys, so it can reuse a key it already ships.
     * - Ignores a search type that is already offered, and a label glossary key that is already in use.
     * - Offers the search types of `CustomerPageConfig::ORDER_SEARCH_TYPES` first, so a plugin cannot take the
     *   preselected first place of the form field.
     * - Returns an empty array when the module offers no search type.
     *
     * @api
     *
     * @return array<string, string> Label glossary keys indexed by order search type.
     */
    public function getSearchTypeGlossaryKeysIndexedBySearchType(): array;
}
