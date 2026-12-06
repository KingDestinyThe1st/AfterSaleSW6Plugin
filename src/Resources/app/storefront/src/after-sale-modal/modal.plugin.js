import Plugin from 'src/plugin-system/plugin.class';

export default class ModalPlugin extends Plugin {
    init() {
        
        this._modalElement = document.getElementById('afterSaleModal');
        if (!this._modalElement) {
            return;
        }

        this._modal = new bootstrap.Modal(this._modalElement);
        this.openModal();
    }
    
    openModal() {
        if (this._modal) {
            this._modal.show();
        }
    }

    closeModal() {
        if (this._modal) {
            this._modal.hide();
        }
    }
}