<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1767893732AfterSaleDiscount extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1767893732;
    }

    public function update(Connection $connection): void
    {
        $sql = <<<SQL
                CREATE TABLE IF NOT EXISTS `alpha_ceema_after_sale_discount` (
                    `id` BINARY(16) NOT NULL,
                    `order_id` BINARY(16) NOT NULL,
                    `discounted_order_id` BINARY(16) NULL,
                    `after_sale_product_id` BINARY(16) NOT NULL,
                    `customer_id` BINARY(16) NOT NULL,
                    `product_id` BINARY(16) NOT NULL,
                    `promoted_product_id` BINARY(16) NOT NULL,
                    `discount_code` VARCHAR(255) NOT NULL,
                    `discount_expiration` INT NOT NULL,
                    `discount_type` VARCHAR(255) NOT NULL,
                    `percentage_discount` INT NOT NULL,
                    `active` TINYINT(1) NOT NULL,
                    `created_at` DATETIME(3) NOT NULL,
                    `updated_at` DATETIME(3) NULL,
                    PRIMARY KEY (`id`),
                    KEY `fk.alpha_ceema_after_sale_discount.order_id` (`order_id`),
                    KEY `fk.alpha_ceema_after_sale_discount.discounted_order_id` (`discounted_order_id`),
                    CONSTRAINT `fk.alpha_ceema_after_sale_discount.order_id` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`),
                    CONSTRAINT `uniq.alpha_ceema_after_sale_discount.customer_id_discount_code` UNIQUE (`customer_id`, `discount_code`),
                    CONSTRAINT `uniq.alpha_ceema_after_sale_discount.order_id_product_id` UNIQUE (`order_id`, `product_id`)
                )
                    ENGINE = InnoDB
                    DEFAULT CHARSET = utf8mb4
                    COLLATE = utf8mb4_unicode_ci;
                SQL;
        $connection->executeStatement($sql);
    }

    public function updateDestructive(Connection $connection): void
    {
        // implement update destructive
    }
}
