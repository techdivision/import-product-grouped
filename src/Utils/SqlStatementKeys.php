<?php
/**
 * Copyright (c) 2024 TechDivision GmbH <info@techdivision.com> - TechDivision GmbH
 *
 * This source file is subject to the MIT License that is available at
 * https://opensource.org/licenses/MIT
 */
declare(strict_types=1);

namespace TechDivision\Import\Product\Grouped\Utils;

/**
 * @copyright Copyright (c) 2024 TechDivision GmbH <info@techdivision.com> - TechDivision GmbH
 * @link http://www.techdivision.com
 * @author MET <met@techdivision.com>
 */
class SqlStatementKeys extends \TechDivision\Import\Product\Utils\SqlStatementKeys
{
    /**
     * The SQL statement to delete a product relation.
     *
     * @var string
     */
    public const DELETE_PRODUCT_RELATION = 'delete.product_relation';
}
