<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1767450968AfterSaleProduct extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1767450968;
    }

    public function update(Connection $connection): void
    {
        $sql = <<<SQL
                CREATE TABLE IF NOT EXISTS `alpha_ceema_after_sale_product` (
                    `id` BINARY(16) NOT NULL,
                    `product_id` BINARY(16) NOT NULL,
                    `promoted_product_id` BINARY(16) NULL,
                    `active` TINYINT(1) NULL COLLATE utf8mb4_unicode_ci,
                    `auto_add_product_to_cart` TINYINT(1) NULL COLLATE utf8mb4_unicode_ci,
                    `auto_add_discount_to_cart` TINYINT(1) NULL COLLATE utf8mb4_unicode_ci,
                    `percentage_discount` INT NULL,
                    `discount_type` VARCHAR(255) NULL,
                    `discount_expiration` INT NULL,
                    `created_at` DATETIME(3) NOT NULL,
                    `updated_at` DATETIME(3),
                    PRIMARY KEY (`id`),
                    KEY `fk.alpha_ceema_after_sale_product.product_id` (`product_id`),
                    CONSTRAINT `fk.after_sale.promoted_product_id` FOREIGN KEY (`promoted_product_id`) REFERENCES `product` (`id`) ON DELETE SET NULL,
                    CONSTRAINT `uniq.alpha_ceema_after_sale_product.product_id` UNIQUE (`product_id`),
                    CONSTRAINT `fk.alpha_ceema_after_sale_product.product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
                )
                    ENGINE = InnoDB
                    DEFAULT CHARSET = utf8mb4
                    COLLATE = utf8mb4_unicode_ci;
                SQL;
        $connection->executeStatement($sql);
    }

    public function updateDestructive(Connection $connection): void
    {
        $connection->executeStatement('DROP TABLE IF EXISTS `alpha_ceema_after_sale_product`');
    }
}
