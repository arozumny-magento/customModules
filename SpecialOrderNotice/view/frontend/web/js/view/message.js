define(['uiComponent'], function (Component) {
    'use strict';

    var orderNotices = window.checkoutConfig.orderNotices;

    return Component.extend({
        defaults: {
            template: 'Trellis_SpecialOrderNotice/summary/item/message'
        },
        displayArea: 'special_order_notice_message',
        orderNotices: orderNotices,

        /**
         * @param {Object} item
         * @return {null}
         */
        getOrderNotice: function (item) {
            if (typeof this.orderNotices !== 'undefined') {
                if (this.orderNotices[item['item_id']]) {
                    return this.orderNotices[item['item_id']];
                }
            }

            return null;
        }
    });
});
