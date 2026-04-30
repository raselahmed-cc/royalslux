( function( $ ) {
    "use strict";
    // HEADER CAMPBAR
    wp.customize('background_color_campbar', function(value) {
        value.bind(function(value) {
            $('.bwp-header .header-campbar').css('background',value);
        });
    });
    wp.customize('color_campbar', function(value) {
        value.bind(function(value) {
            $('.bwp-header .header-campbar a').css('color',value);
        });
    });
	wp.customize('campbar_size', function(value) {
        value.bind(function(value) {
            $('.bwp-header .header-campbar a').css('font-size',value +'px');
        });
    });
    wp.customize('padding_top_campbar', function(value) {
        value.bind(function(value) {
			$('.bwp-header .header-campbar').css('padding-top',value + 'px');
        });
    });
	wp.customize('padding_right_campbar', function(value) {
        value.bind(function(value) {
			$('.bwp-header .header-campbar').css('padding-right',value + 'px');
        });
    });
	wp.customize('padding_bottom_campbar', function(value) {
        value.bind(function(value) {
			$('.bwp-header .header-campbar').css('padding-bottom',value + 'px');
        });
    });
	wp.customize('padding_left_campbar', function(value) {
        value.bind(function(value) {
			$('.bwp-header .header-campbar').css('padding-left',value + 'px');
        });
    });
	
} )( jQuery );