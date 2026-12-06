 import DiscountTimerPlugin from './after-sale-discount-timer/discount-timer.plugin';
 import ModalPlugin from './after-sale-modal/modal.plugin';

 const PluginManager = window.PluginManager;
 PluginManager.register('ModalPlugin', ModalPlugin, '[alpha-ceema-after-sale-modal-plugin]');
 PluginManager.register('DiscountTimerPlugin', DiscountTimerPlugin, '[alpha-ceema-after-sale-modal-plugin]');