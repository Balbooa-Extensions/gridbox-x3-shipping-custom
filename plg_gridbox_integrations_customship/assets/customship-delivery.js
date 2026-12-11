class CustomShipDelivery {
    constructor() {
        this.addressField = document.getElementById('customship-address');
        this.applyBtn = document.getElementById('apply-customship-address');
        this.setEvents();
    }

    setEvents() {
        this.applyBtn.addEventListener('click', () => this.apply());
    }

    async getValidator() {
        if (!this.validator) {
            const modalBody = document.querySelector('.ba-carrier-customship .ba-modal-body');
            this.validator = await CheckoutOrderForm.createValidator(modalBody, '.ba-carrier-form-field');
        }

        return this.validator;
    }

    async apply() {
        const validator = await this.getValidator();
        if (!validator.checkValidity()) {
            return;
        }

        ShippingCarriers.setAddress(this.addressField.value.trim());
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new CustomShipDelivery();
});