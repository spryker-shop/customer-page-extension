<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin;

use Symfony\Component\Form\FormBuilderInterface;

/**
 * Use this plugin interface for expanding the customer forgotten password form with additional fields.
 */
interface CustomerForgottenPasswordFormExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands the customer forgotten password form with additional fields (e.g. a CAPTCHA challenge field).
     * - Returns the form builder with the existing fields unchanged.
     * - Executed by `ForgottenPasswordForm::buildForm()` after the email field is added.
     *
     * @api
     *
     * @param array<string, mixed> $options
     */
    public function expand(FormBuilderInterface $builder, array $options): FormBuilderInterface;
}
