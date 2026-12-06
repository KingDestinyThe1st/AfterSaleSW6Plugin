<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin;

use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountDefinition;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductDefinition;
use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;

class AfterSaleSW6Plugin extends Plugin
{
    const CONFIG_PREFIX = 'AfterSaleSW6Plugin.config.';

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        /** @var Connection $connection */
        $connection = $this->container->get(Connection::class);
        
        $this->dropTables($connection);
        $this->deleteConfiguration($connection);
    }

    private function dropTables(Connection $connection): void
    {
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS = 0;');
        
        $connection->executeStatement(sprintf('DROP TABLE IF EXISTS `%s`', AfterSaleDiscountDefinition::ENTITY_NAME));
        $connection->executeStatement(sprintf('DROP TABLE IF EXISTS `%s`', AfterSaleProductDefinition::ENTITY_NAME));
        
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS = 1;');
    }

    private function deleteConfiguration(Connection $connection): void
    {
        $connection->executeStatement(
            'DELETE FROM `system_config` WHERE `configuration_key` LIKE :prefix',
            ['prefix' => self::CONFIG_PREFIX . '%']
        );
    }
}