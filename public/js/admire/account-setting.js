'use strict';
$(window).on("load", function() {
    $('.preloader img').fadeOut();
    $('.preloader').fadeOut(1000);
});
$(document).ready(function() {
    new WOW().init();
    $('#account_setting_validator').bootstrapValidator({
        fields: {
            name : {
                validators: {
                    notEmpty: {
                        message: 'The name is required'
                    }
                }
            },
            email: {
                validators: {
                    notEmpty: {
                        message: 'The email address is required'
                    },
                    regexp: {
                        regexp: /^\S+@\S{1,}\.\S{1,}$/,
                        message: 'The input is not a valid email address'
                    }
                }
            },
            nric: {
                validators: {
                    notEmpty: {
                        message: 'The ic number is required'
                    },
                    regexp: {
                        regexp: /^\d{0,12}$/,
                        message: 'The input is not a valid ic number. Please put ic number without -'
                    }
                }
            },
            phoneNumber: {
                validators: {
                    notEmpty: {
                        message: 'The phone number is required'
                    },
                    regexp: {
                        regexp: /^\d{0,12}$/,
                        message: 'The input is not a valid ic number. Please put ic number without -'
                    }
                }
            },
            address: {
                validators: {
                    notEmpty: {
                        message: 'The addresss is required'
                    }
                }
            },
            state: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one state'
                    }
                }
            },
            region: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one region'
                    }
                }
            },
            postcode: {
                validators: {
                    notEmpty: {
                        message: 'The postcode is required'
                    }
                }
            },

            uploadNRIC: {
                validators: {
                    notEmpty: {
                        message: 'The nric file is required'
                    }
                }
            }
        }
    });

});