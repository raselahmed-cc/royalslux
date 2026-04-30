( function( $ ) {
    "use strict";

    // CARD 1
    wp.customize('color_button_1', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product1 .products-thumb .product-button .product-quickview > a:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product1 .products-thumb .product-button .woosw-btn:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product1 .products-thumb .product-button .woosc-btn:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('background_button_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product1 .products-thumb .product-button .woosw-btn').css('background-color',value);
            $('.products-list.grid .content-product1 .products-thumb .product-button .woosc-btn').css('background-color',value);
            $('.products-list.grid .content-product1 .products-thumb .product-button .product-quickview a').css('background-color',value);
        });
    });
    wp.customize('color_categories_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content .cat-products a').css('color',value);
        });
    });
	wp.customize('size_categories_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content .cat-products a').css('font-size',value +'px');
        });
    });
	wp.customize('color_title_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content h3.product-title a').css('color',value);
        });
    });
	wp.customize('size_title_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content h3.product-title').css('font-size',value +'px');
        });
    });
	wp.customize('color_price_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content .price').css('color',value);
			$('.products-list.grid .product-wapper.content-product1 .products-content .price ins').css('color',value);
        });
    });
	wp.customize('color_price_sale_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content .price del').css('color',value);
        });
    });
	wp.customize('size_price_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product1 .products-content .price').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product1 .products-content .price ins').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product1 .products-content .price del').css('font-size',(value - 2) +'px');
        });
    });
    wp.customize('color_review_count_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product1 .rating .review-count').css('color',value);
        });
    });
    wp.customize('color_unrated_1', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product1 .star-rating:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('color_rated_1', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product1 .star-rating span:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
	wp.customize('color_sale_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product1 .product-lable .onsale').css('color',value);
        });
    });
	wp.customize('background_sale_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product1 .product-lable .onsale').css('background',value);
        });
    });
	wp.customize('color_hot_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product1 .product-lable .hot').css('color',value);
        });
    });
	wp.customize('background_hot_1', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product1 .product-lable .hot').css('background',value);
        });
    });
	
	// CARD 2
    wp.customize('color_button_2', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product2 .products-thumb .product-button .product-quickview > a:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product2 .products-thumb .product-button .woosw-btn:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product2 .products-thumb .product-button .woosc-btn:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('background_button_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .products-thumb .product-button .woosw-btn').css('background-color',value);
            $('.products-list.grid .content-product2 .products-thumb .product-button .woosc-btn').css('background-color',value);
            $('.products-list.grid .content-product2 .products-thumb .product-button .product-quickview a').css('background-color',value);
        });
    });
    wp.customize('color_categories_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content .cat-products a').css('color',value);
        });
    });
	wp.customize('size_categories_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content .cat-products a').css('font-size',value +'px');
        });
    });
	wp.customize('color_qv_button_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .products-thumb .btn-quickview .product-quickview > a').css('color',value);
        });
    });
	wp.customize('background_qv_button_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .products-thumb .btn-quickview .product-quickview > a').css('background',value);
        });
    });
	wp.customize('color_title_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content h3.product-title a').css('color',value);
        });
    });
	wp.customize('size_title_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content h3.product-title').css('font-size',value +'px');
        });
    });
	wp.customize('color_price_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content .price').css('color',value);
			$('.products-list.grid .product-wapper.content-product2 .products-content .price ins').css('color',value);
        });
    });
	wp.customize('color_price_sale_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content .price del').css('color',value);
        });
    });
	wp.customize('size_price_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product2 .products-content .price').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product2 .products-content .price ins').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product2 .products-content .price del').css('font-size',(value - 2) +'px');
        });
    });
    wp.customize('color_review_count_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .rating .review-count').css('color',value);
        });
    });
    wp.customize('color_unrated_2', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product2 .star-rating:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('color_rated_2', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product2 .star-rating span:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
	wp.customize('color_sale_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .product-lable .onsale').css('color',value);
        });
    });
	wp.customize('background_sale_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .product-lable .onsale').css('background',value);
        });
    });
	wp.customize('color_hot_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .product-lable .hot').css('color',value);
        });
    });
	wp.customize('background_hot_2', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product2 .product-lable .hot').css('background',value);
        });
    });
	
	// CARD 3
    wp.customize('color_button_3', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product3 .products-thumb .product-button .product-quickview > a:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product3 .products-thumb .product-button .woosw-btn:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product3 .products-thumb .product-button .woosc-btn:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('background_button_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3 .products-thumb .product-button .woosw-btn').css('background-color',value);
            $('.products-list.grid .content-product3 .products-thumb .product-button .woosc-btn').css('background-color',value);
            $('.products-list.grid .content-product3 .products-thumb .product-button .product-quickview a').css('background-color',value);
        });
    });
    wp.customize('color_categories_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content .cat-products a').css('color',value);
        });
    });
	wp.customize('size_categories_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content .cat-products a').css('font-size',value +'px');
        });
    });
    wp.customize('color_atc_button_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3.product-wapper .products-thumb .btn-atc > div > a').css('color',value);
        });
    });
	wp.customize('background_atc_button_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3.product-wapper .products-thumb .btn-atc > div > a').css('background',value);
        });
    });
	wp.customize('color_title_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content h3.product-title a').css('color',value);
        });
    });
	wp.customize('size_title_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content h3.product-title').css('font-size',value +'px');
        });
    });
	wp.customize('color_price_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content .price').css('color',value);
			$('.products-list.grid .product-wapper.content-product3 .products-content .price ins').css('color',value);
        });
    });
	wp.customize('color_price_sale_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content .price del').css('color',value);
        });
    });
	wp.customize('size_price_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product3 .products-content .price').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product3 .products-content .price ins').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product3 .products-content .price del').css('font-size',(value - 2) +'px');
        });
    });
    wp.customize('color_review_count_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3 .rating .review-count').css('color',value);
        });
    });
    wp.customize('color_unrated_3', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product3 .star-rating:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('color_rated_3', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product3 .star-rating span:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
	wp.customize('color_sale_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3 .product-lable .onsale').css('color',value);
        });
    });
	wp.customize('background_sale_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3 .product-lable .onsale').css('background',value);
        });
    });
	wp.customize('color_hot_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3 .product-lable .hot').css('color',value);
        });
    });
	wp.customize('background_hot_3', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product3 .product-lable .hot').css('background',value);
        });
    });
	
	// CARD 4
    wp.customize('color_button_4', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product4 .products-thumb .product-button .product-quickview > a:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product4 .products-thumb .product-button .woosw-btn:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product4 .products-thumb .product-button .woosc-btn:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('background_button_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product4 .products-thumb .product-button .woosw-btn').css('background-color',value);
            $('.products-list.grid .content-product4 .products-thumb .product-button .woosc-btn').css('background-color',value);
            $('.products-list.grid .content-product4 .products-thumb .product-button .product-quickview a').css('background-color',value);
        });
    });
    wp.customize('color_categories_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content .cat-products a').css('color',value);
        });
    });
	wp.customize('size_categories_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content .cat-products a').css('font-size',value +'px');
        });
    });
    wp.customize('color_icon_wishlist_4', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .product-wapper.content-product4 .products-content .woosw-btn:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
	wp.customize('color_title_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content h3.product-title a').css('color',value);
        });
    });
	wp.customize('size_title_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content h3.product-title').css('font-size',value +'px');
        });
    });
	wp.customize('color_price_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content .price').css('color',value);
			$('.products-list.grid .product-wapper.content-product4 .products-content .price ins').css('color',value);
        });
    });
	wp.customize('color_price_sale_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content .price del').css('color',value);
        });
    });
	wp.customize('color_price_sale_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content .price del').css('color',value);
        });
    });
	wp.customize('size_price_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product4 .products-content .price').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product4 .products-content .price ins').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product4 .products-content .price del').css('font-size',(value - 2) +'px');
        });
    });
    wp.customize('color_review_count_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product4 .rating .review-count').css('color',value);
        });
    });
    wp.customize('color_unrated_4', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product4 .star-rating:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('color_rated_4', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product4 .star-rating span:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
	wp.customize('color_sale_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product4 .product-lable .onsale').css('color',value);
        });
    });
	wp.customize('background_sale_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product4 .product-lable .onsale').css('background',value);
        });
    });
	wp.customize('color_hot_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product4 .product-lable .hot').css('color',value);
        });
    });
	wp.customize('background_hot_4', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product4 .product-lable .hot').css('background',value);
        });
    });
	
	// CARD 5
    wp.customize('color_button_5', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product5 .products-thumb .product-button .product-quickview > a:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product5 .products-thumb .product-button .woosw-btn:before { color: ' + value + '; }</style>').appendTo('head');
            $('<style>.products-list.grid .content-product5 .products-thumb .product-button .woosc-btn:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('background_button_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product5 .products-thumb .product-button .woosw-btn').css('background-color',value);
            $('.products-list.grid .content-product5 .products-thumb .product-button .woosc-btn').css('background-color',value);
            $('.products-list.grid .content-product5 .products-thumb .product-button .product-quickview a').css('background-color',value);
        });
    });
    wp.customize('color_categories_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content .cat-products a').css('color',value);
        });
    });
	wp.customize('size_categories_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content .cat-products a').css('font-size',value +'px');
        });
    });
	wp.customize('color_title_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content h3.product-title a').css('color',value);
        });
    });
	wp.customize('size_title_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content h3.product-title').css('font-size',value +'px');
        });
    });
	wp.customize('color_price_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content .price').css('color',value);
			$('.products-list.grid .product-wapper.content-product5 .products-content .price ins').css('color',value);
        });
    });
	wp.customize('color_price_sale_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content .price del').css('color',value);
        });
    });
	wp.customize('color_price_sale_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content .price del').css('color',value);
        });
    });
	wp.customize('size_price_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .product-wapper.content-product5 .products-content .price').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product5 .products-content .price ins').css('font-size',value +'px');
			$('.products-list.grid .product-wapper.content-product5 .products-content .price del').css('font-size',(value - 2) +'px');
        });
    });
    wp.customize('color_review_count_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product5 .rating .review-count').css('color',value);
        });
    });
    wp.customize('color_unrated_5', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product5 .star-rating:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
    wp.customize('color_rated_5', function(value) {
        value.bind(function(value) {
            $('<style>.products-list.grid .content-product5 .star-rating span:before { color: ' + value + '; }</style>').appendTo('head');
        });
    });
	wp.customize('color_sale_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product5 .products-content .discount-price .discount .onsale').css('color',value);
        });
    });
	wp.customize('background_sale_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product5 .products-content .discount-price .discount .onsale').css('background',value);
        });
    });
	wp.customize('color_hot_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product5 .product-lable .hot').css('color',value);
        });
    });
	wp.customize('background_hot_5', function(value) {
        value.bind(function(value) {
            $('.products-list.grid .content-product5 .product-lable .hot').css('background',value);
        });
    });

} )( jQuery );