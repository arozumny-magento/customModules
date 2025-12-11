define(['uiComponent'], function (Component) {
    'use strict';
    var pricingDisclaimer = window.checkoutConfig.pricingDisclaimer;
    return Component.extend({
        defaults: {
            template: 'Trellis_PricingDisclaimer/checkout/message'
        },
        displayArea: 'before-place-order',
        pricingDisclaimer: pricingDisclaimer,
        /**
         * @param {Object} item
         * @return {null}
         */
        getDisclaimer: function (item) {
            if (typeof this.pricingDisclaimer !== 'undefined') {
                return this.pricingDisclaimer;
            }
            return null;
        }
    });
});
