'use strict';
$(window).on("load", function() {
    $('.preloader img').fadeOut();
    $('.preloader').fadeOut(1000);
});


$(document).ready(function() {
    new WOW().init();

    $('.company_validator').bootstrapValidator({
        fields: {
            name : {
                validators: {
                    notEmpty: {
                        message: 'The name is required'
                    }
                }
            },
            nossm : {
                validators: {
                    notEmpty: {
                        message: 'The SSM number is required'
                    }
                }
            },
            established : {
                validators: {
                    notEmpty: {
                        message: 'The established date is required'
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
            phoneNumber: {
                validators: {
                    notEmpty: {
                        message: 'The phone number is required'
                    },
                    regexp: {
                        regexp: /^\d{10,12}$/,
                        message: 'The input is not a valid phone number. Please put phone number without -'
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
            state_id: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one state'
                    }
                }
            },
            region_id: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one region'
                    }
                }
            },
            sector_id: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one service sector'
                    }
                }
            },
            postcode: {
                validators: {
                    notEmpty: {
                        message: 'The postcode is required'
                    },
                    regexp: {
                        regexp: /^\d{5}$/,
                        message: 'The input is not a valid postcode'
                    }
                }
            },

        }
    });




});