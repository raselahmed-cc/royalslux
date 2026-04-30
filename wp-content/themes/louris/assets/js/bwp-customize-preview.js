"use strict";

function _createForOfIteratorHelper(o, allowArrayLike) { var it = typeof Symbol !== "undefined" && o[Symbol.iterator] || o["@@iterator"]; if (!it) { if (Array.isArray(o) || (it = _unsupportedIterableToArray(o)) || allowArrayLike && o && typeof o.length === "number") { if (it) o = it; var i = 0; var F = function F() {}; return { s: F, n: function n() { if (i >= o.length) return { done: true }; return { done: false, value: o[i++] }; }, e: function e(_e) { throw _e; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var normalCompletion = true, didErr = false, err; return { s: function s() { it = it.call(o); }, n: function n() { var step = it.next(); normalCompletion = step.done; return step; }, e: function e(_e2) { didErr = true; err = _e2; }, f: function f() { try { if (!normalCompletion && it.return != null) it.return(); } finally { if (didErr) throw err; } } }; }
function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(o); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }
function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) { arr2[i] = arr[i]; } return arr2; }
(function ($) {
  'use strict';
  wp.customize.bind('preview-ready', function () {
	  var lourisUrl = $("#louris-custom-styles-css").attr("href");
	  var pattern = /\header_layout_\d+/g;
	  wp.customize('louris_section_hb_presets__header_preset_layout', function (option) {
        option.bind(function (to) {
          $('.bwp-header').removeClass(function(index, className) {
            return className
              .split(' ')
              .filter(function(c) { return c.startsWith('header_layout_'); })
              .join(' ');
          });
          $('.bwp-header').attr('data-header_layout', to);
          $('.bwp-header').data('header_layout', to);
          $('.bwp-header').addClass(to);
          if (lourisUrl && typeof lourisUrl === 'string') {
            var lourisUrl_css = lourisUrl.replace(pattern, to);
            $("#louris-custom-styles-css").attr("href", lourisUrl_css);
          } else {
            console.warn("lourisUrl is undefined or invalid. Please check the #louris-custom-styles-css element.");
          }
        });
      });
    $(document).on('click', '.bwp-item-customizer-focus', function (e) {
      e.preventDefault();
      e.stopPropagation();

      if ($(this).parent().data('section-id')) {
        window.parent.wp.customize.section($(this).parent().data('section-id')).focus();
        return false;
      }
      var id = $(this).closest('.bwp-builder-item').data('component-id');

      var currentBuilderSelector = '.bwp-header';

      if ($(this).closest('.bwp-header').length || $(this).closest('.bwp-mobile_offcanvas').length) {
        window.parent.wp.customize.section('louris_section_hb_component__' + id).focus();
      }

      $(window.parent.document).find(currentBuilderSelector).addClass('show');
    });

    $('html').on('mouseup', function () {
      $(window.parent.document).find('#bwp-elements').removeClass('show');
    });

    var flag = false;
    wp.customize.selectiveRefresh.bind('partial-content-rendered', function () {
      if (!flag) {
        setTimeout(function () {
          bwp_hide_empty_rows();
        }, 200);
        flag = true;
        setTimeout(function () {
          flag = false;
        }, 500);
      }
    });
    bwp_hide_empty_rows();
  });
  function bwp_hide_empty_rows() {
    $('.bwp-row').each(function () {
      if ($(this).hasClass('bwp-is-row-empty')) {
        $(this).parent().parent().addClass('bt-d-none');
      } else {
        $(this).parent().parent().removeClass('bt-d-none');
      }
    });
  }

  // CSS
  var css = {
    // Header Rows Border
    'louris_header_row__above_header_row_border_bottom_desktop': {
      'selector': '.bwp-above_header_row',
      'prop': 'border-bottom-width',
      'unit': 'px'
    },
    'louris_header_row__main_header_row_border_bottom_desktop': {
      'selector': '.bwp-main_header_row',
      'prop': 'border-bottom-width',
      'unit': 'px'
    },
    'louris_header_row__below_header_row_border_bottom_desktop': {
      'selector': '.bwp-below_header_row',
      'prop': 'border-bottom-width',
      'unit': 'px'
    },
    // Mobile Offcanvas Wrapper
    'bwp_mobile_offcanvas_padding': {
      'selector': '.bwp-mobile_offcanvas',
      'prop': 'padding',
      'unit': 'px'
    },
    'mobile_menu_elements_spacing': {
      'selector': '.bwp-mobile_offcanvas .bwp-builder-item + .bwp-builder-item',
      'prop': 'margin-top',
      'unit': 'px'
    },
    'bwp_mobile_offcanvas_close_offset': {
      'selector': '.bwp-mobile_offcanvas .mobile-menu-close',
      'prop': ['top', 'right'],
      'unit': 'px'
    },
    // Mobile Offcanvas Menu
    'link_separator_color': {
      'selector': '.bwp-offcanvas-menu .bwp-dropdown ul li',
      'prop': 'border-bottom-color'
    }
  };
  $.each(css, function (option, props) {
    wp.customize(option, function (value) {
      value.bind(function (to) {
        if (typeof props.cssvariable !== 'undefined') {
          document.querySelector(":root").style.setProperty('--' + option, to + 'px');
          return false;
        }
        if (typeof props.toggleClass !== 'undefined') {
          $(props.selector).toggleClass(props.toggleClass);
          return false;
        }
        if (typeof props.addClass !== 'undefined') {
          // Remove Class.
          if (typeof props.removeClass !== 'undefined') {
            if (typeof props.removeClass === 'string') {
              $(props.selector).removeClass(props.removeClass);
            } else {
              $.each(props.removeClass, function (index, value) {
                $(props.selector).removeClass(value);
              });
            }
          }

          // Add class.
          $(props.selector).addClass(props.addClass + to);
          return false;
        }
        $('head').find('#bwp-customizer-styles-' + option).remove();
        var output = '';
        if (typeof props.prop === 'string') {
          output += props.selector + ' { ' + props.prop + ':' + to + (props.unit ? props.unit : '') + '; }';
        } else {
          $.each(props.prop, function (key, cssProp) {
            output += props.selector + '{ ' + cssProp + ': ' + to + (props.unit ? props.unit : '') + '; }';
          });
        }
        $('head').append('<style id="bwp-customizer-styles-' + option + '">' + output + '</style>');
      });
    });
  });

  // Responsive CSS
  var $devices = {
      "desktop": "(min-width: 1199px)",
      "tablet": "(min-width: 768px) and (max-width: 1199px)",
      "mobile": "(max-width: 767px)"
    },
    resp_css = {
      // Header Rows.
      'louris_header_row__above_header_row_height': {
        'selector': '.bwp-above_header_row',
        'prop': 'min-height',
        'unit': 'px'
      },
      'louris_header_row__main_header_row_height': {
        'selector': '.bwp-main_header_row',
        'prop': 'min-height',
        'unit': 'px'
      },
      'louris_header_row__below_header_row_height': {
        'selector': '.bwp-below_header_row',
        'prop': 'min-height',
        'unit': 'px'
      },
      // Site Logo Size.
      'site_logo_size': {
        'selector': '.bwp-header .bwp-builder-item.bwp-component-logo .wpbingoLogo img',
        'prop': 'width',
        'unit': 'px'
      },
      // Site Logo Text Alignment.
      'louris_section_hb_component__logo_text_alignment': {
        'selector': '.bwp-header .bwp-component-logo',
        'prop': 'text-align'
      },
      // Header HTML Component Text Alignment.
      'louris_section_hb_component__html_text_align': {
        'selector': '.bwp-header .bwp-component-html',
        'prop': 'text-align'
      }
    };

  // Columns.
  var builders = ['header'],
    rows = ['above', 'main', 'below', 'toolbar'],
    opts = ['width_column','vertical_alignment', 'inner_layout', 'horizontal_alignment', 'elements_spacing'];
  for (var i = 1; i <= 6; i++) {
	
    var _iterator = _createForOfIteratorHelper(opts),
      _step;
    try {
      for (_iterator.s(); !(_step = _iterator.n()).done;) {
        var opt = _step.value;
        var _iterator2 = _createForOfIteratorHelper(builders),
          _step2;
        try {
          for (_iterator2.s(); !(_step2 = _iterator2.n()).done;) {
            var builder = _step2.value;
            var _iterator3 = _createForOfIteratorHelper(rows),
              _step3;
            try {
              for (_iterator3.s(); !(_step3 = _iterator3.n()).done;) {
                var row = _step3.value;
                var optionID = 'louris_' + builder + '_row__' + row + '_' + builder + '_row_column' + i + '_' + opt,
                  columnSelector = '.bwp-' + builder + ' .bwp-' + row + '_' + builder + '_row .bwp-column-' + i;
                if (opt.indexOf('elements_spacing') !== -1) {
                  columnSelector += ' .bwp-builder-item + .bwp-builder-item';
                }
                resp_css[optionID] = {
                  'selector': columnSelector,
                  'prop': getCSSProp(optionID),
                  'row':row
                };
                if (opt.indexOf('elements_spacing') !== -1) {
                  resp_css[optionID].unit = 'px';
                }
              }
            } catch (err) {
              _iterator3.e(err);
            } finally {
              _iterator3.f();
            }
          }
        } catch (err) {
          _iterator2.e(err);
        } finally {
          _iterator2.f();
        }
      }
    } catch (err) {
      _iterator.e(err);
    } finally {
      _iterator.f();
    }
  }
  $.each(resp_css, function (option, css_data) {
    $.each($devices, function (device, mediaSize) {
      wp.customize(option + '_' + device, function (value) {
        value.bind(function (to) {
          var columnElement = $(css_data.selector);
          if (['start', 'center', 'end'].includes(to)) {
              columnElement.removeClass('horizontal-start horizontal-center horizontal-end')
                            .addClass('horizontal-' + to);
          }
          var unit = typeof css_data.unit !== 'undefined' ? css_data.unit : '',
            css_prop = '',
            extra_css = '';

          switch (to) {
            case 'top':
            case 'start':
              to = 'flex-start';
              break;
            case 'middle':
              to = 'center';
              break;
            case 'bottom':
            case 'end':
              to = 'flex-end';
              break;
            case 'stack':
              to = 'column';
              break;
            case 'inline':
              to = 'row';
              break;
          }
		if (option.indexOf('width_column') !== -1) {
            css_prop = 'flex';
          }
          if (option.indexOf('vertical_alignment') !== -1 || option.indexOf('horizontal_alignment') !== -1) {
            var columnDirection = $(css_data.selector).css('flex-direction');
            css_prop = css_data.prop;
            if (columnDirection === 'column') {
              if (css_prop === 'align-items') {
                css_prop = 'justify-content';
              } else if (css_prop === 'justify-content') {
                css_prop = 'align-items';
              }
            }
          } 
 
          if (option.indexOf('inner_layout') !== -1) {
            var _opts = ['vertical_alignment', 'horizontal_alignment'];
            var _loop = function _loop() {
              var opt = _opts2[_i];
              var optName = option.replace('inner_layout', opt + '_' + device),
                current_value = wp.customize(optName).get();
              wp.customize(optName).set('');
              setTimeout(function () {
                wp.customize(optName).set(current_value);
              }, 1);
            };
            for (var _i = 0, _opts2 = _opts; _i < _opts2.length; _i++) {
              _loop();
            }
          }
          if (option.indexOf('elements_spacing') !== -1) {
            var _columnDirection = $(css_data.selector).parent().css('flex-direction');
            css_prop = css_data.prop;
            if (_columnDirection === 'column') {
              if (css_prop === 'margin-left') {
                css_prop = 'margin-top';
                extra_css = 'margin-left: 0;';
              }
            } else {
              extra_css = 'margin-top: 0;';
            }
          }
		  let headerLayout = $('.bwp-header').data('header_layout');
      if(css_data.row == 'toolbar'){
        var selector_css = css_data.selector.replace('.bwp-header', '.bwp-header.bwp-mobile_toolbar');
      }else{
        var selector_css = css_data.selector.replace('.bwp-header', '.bwp-header.'+headerLayout);
      }
          $('head').find('#bwp-customizer-styles-' + option + '_' + device).remove();
          var output = '@media ' + mediaSize + ' {' + selector_css + ' { ' + (css_prop !== '' ? css_prop : css_data.prop) + ':' + to + unit + ';' + extra_css + ' } }';
          $('head').append('<style id="bwp-customizer-styles-' + option + '_' + device + '">' + output + '</style>');
        });
      });
    });
  });

  function getCSSProp(optionID) {
    if (optionID.indexOf('vertical_alignment') !== -1) {
      return 'align-items';
    }
    if (optionID.indexOf('inner_layout') !== -1) {
      return 'flex-direction';
    }
    if (optionID.indexOf('horizontal_alignment') !== -1) {
      return 'justify-content';
    }
    if (optionID.indexOf('elements_spacing') !== -1) {
      return 'margin-left';
    }
  }
})(jQuery);