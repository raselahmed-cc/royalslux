"use strict";
(function ($) {
  //Responsive Devices Variable
  var $devices = {
    "desktop": "(min-width: 1199px)",
    "tablet": "(min-width: 768px) and (max-width: 1199px)",
    "mobile": "(max-width: 767px)"
  };

  //Header
  wp.customize('mobile_menu_alignment', function (value) {
    value.bind(function (to) {
      $('.bwp-offcanvas-menu .bwp-dropdown ul li').css('text-align', to);
    });
  });
  wp.customize('mobile_menu_link_spacing', function (value) {
    value.bind(function (to) {
      $('.bwp-offcanvas-menu .bwp-dropdown a').css('padding-top', to / 2);
      $('.bwp-offcanvas-menu .bwp-dropdown a').css('padding-bottom', to / 2);
    });
  });
  wp.customize('mobile_menu_elements_spacing', function (value) {
    value.bind(function (to) {
      $('.bwp-offcanvas-menu .header-item + .header-item:not(.separator)').css('margin-top', to + 'px');
    });
  });
  wp.customize('mobile_header_padding', function (value) {
    value.bind(function (to) {
      $('.mobile-header').css({
        paddingTop: to + 'px',
        paddingBottom: to + 'px'
      });
    });
  });
  wp.customize('mobile_header_separator_width', function (value) {
    value.bind(function (to) {
      $('.bwp-offcanvas-menu .bwp-dropdown ul li').css('border-bottom-width', to + 'px');
    });
  });

  var $maxWidth = {
    "site_logo_size": ".bwp-header .bwp-builder-item.bwp-component-logo .wpbingoLogo img",
  };
  $.each($maxWidth, function (option, selector) {
    $.each($devices, function (device, mediaSize) {
      wp.customize(option + '_' + device, function (value) {
        value.bind(function (to) {
          $('head').find('#bwp-customizer-styles-' + option + '_' + device).remove();
          var output = '@media ' + mediaSize + ' {' + selector + ' { max-width:' + to + 'px; } }';
          $('head').append('<style id="bwp-customizer-styles-' + option + '_' + device + '">' + output + '</style>');
        });
      });
    });
  });

  //Placeholders
  wp.customize('color_forms_placeholder', function (value) {
    value.bind(function (to) {
      $('head').find('#bwp-customizer-styles-color_forms_placeholder').remove();
      var output = '::placeholder {color:' + to + ';opacity:1;} :-ms-input-placeholder {color:' + to + ';} ::-ms-input-placeholder {color:' + to + ';}';
      $('head').append('<style id="bwp-customizer-styles-color_forms_placeholder">' + output + '</style>');
    });
  });

  // Predefined palettes listener.
  wp.customize('color_palettes', function (value) {
    value.bind(function (to) {
      if (to === '') {
        return;
      }
      var palettes = $('#customize-control-color_palettes', window.parent.document).find('.radio-buttons').data('palettes');
      for (var i = 0; i < 8; i++) {
        $('.has-color-' + i + '-color').css('color', palettes[to][i]);
        $('.has-color-' + i + '-background-color').css('background-color', palettes[to][i]);
      }
    });
  });

  // Custom color palette listener.
  $.each([0, 1, 2, 3, 4, 5, 6, 7, 8], function (i) {
    wp.customize('custom_color' + (i + 1), function (value) {
      value.bind(function (to) {
        $('.has-color-' + i + '-color').css('color', to);
        $('.has-color-' + i + '-background-color').css('background-color', to);
      });
    });
  });

  // Theme options
  var $theme_options = louris_theme_options;
  $.each($theme_options, function (key, css) {
    wp.customize(css.option, function (value) {
      value.bind(function (to, prev) {
        var output = '';
        $.each($theme_options, function (key, css2) {
          if (css.option === css2.option) {
            var unit = typeof css2.unit !== 'undefined' ? css2.unit : '';
            if (typeof css2.condition !== 'undefined') {
              if (typeof window.parent.window.wp.customize(css2.condition) !== 'undefined') {
                if (window.parent.window.wp.customize.control(css2.condition).setting._value !== css2.cond_value) {
                  return;
                }
              }
            }
            if (!to) {
              return;
            }
            if (!unit && css2.type !== 'dimensions') {
              to = typeof css2.rgba !== 'undefined' ? hexToRGB(to, css2.rgba) : to;
            }

            // convert 'to' value to a dimensions format
            if (css2.type === 'dimensions') {
              if (!isJsonString(to)) {
                return;
              }
              to = JSON.parse(to);
              if (to.top === '' && to.right === '' && to.bottom === '' && to.left === '') {
                return;
              }
              to.top = to.top === '' ? 0 : to.top;
              to.right = to.right === '' ? 0 : to.right;
              to.bottom = to.bottom === '' ? 0 : to.bottom;
              to.left = to.left === '' ? 0 : to.left;
              to = to.top + to.unit + ' ' + to.right + to.unit + ' ' + to.bottom + to.unit + ' ' + to.left + to.unit;
            }

            // Check and convert value to be compatible with 'display' css property
            if (css2.type === 'display') {
              if (to === 'hidden') {
                to = 'none';
              } else {
                to = 'flex';
                css2.important = true;
              }
            }
			let headerLayout = $('.bwp-header').data('header_layout');
			let pattern = /\.bwp-header\.header_layout_\d+/g;
			let css2_selector = css2.selector;
			css2_selector = css2_selector.replace(pattern, '.bwp-header.'+headerLayout);
            if (typeof css2.pseudo === 'undefined') {
              if (typeof css2.prop === 'string') {
                $(css2_selector).css(css2.prop, to + unit);
              } else {
                $.each(css2.prop, function (propkey, propvalue) {
                  $(css2_selector).css(propvalue, to + unit);
                });
              }
            } else {
              if (css2.is_responsive) {
                if (typeof css2.prop === 'string') {
                  output += '@media ' + $devices[css2.device] + ' { ' + css2_selector + ' { ' + css2.prop + ': ' + to + unit + ' ' + (css2.important ? '!important' : '') + '; } }';
                } else {
                  $.each(css2.prop, function (propkey, propvalue) {
                    output += '@media ' + $devices[css2.device] + ' { ' + css2_selector + ' { ' + propvalue + ': ' + to + unit + ' ' + (css2.important ? '!important' : '') + '; } }';
                  });
                }
              } else {
                if (typeof css2.prop === 'string') {
                  output += css2_selector + '{ ' + css2.prop + ': ' + to + unit + ' ' + (css2.important ? '!important' : '') + '; }';
                } else {
                  $.each(css2.prop, function (propkey, propvalue) {
                    if (typeof propvalue === 'string') {
                      output += css2_selector + '{ ' + propvalue + ': ' + to + unit + ' ' + (css2.important ? '!important' : '') + '; }';
                    } else {
                      output += css2_selector + '{ ' + propvalue.prop + ': ' + to + (propvalue.unit ? propvalue.unit : unit) + ' ' + (css2.important ? '!important' : '') + '; }';
                    }
                  });
                }
              }
            }
          }
        });
        var $style = $('#louris-customizer-styles-misc-' + css.option);
        if (output) {
          if ($style.length) {
            $style.text(output);
          } else {
            $('head').append('<style id="louris-customizer-styles-misc-' + css.option + '">' + output + '</style>');
          }
        } else if (!output && $style.length) {
          $style.remove();
        }
      });
    });
  });

  // Theme options (css vars).
  var $theme_options_css_vars = louris_theme_options_css_vars;
  $.each($theme_options_css_vars, function (key, item) {
    $.each(item.variables, function (key, option) {
      var is_responsive = typeof option.defaults === 'string' ? false : true;
      var devices = {
        mobile: '(max-width: 767px)',
        tablet: '(min-width: 768px) and (max-width:  1199px)',
        desktop: '(min-width: 1199px)'
      };
      if (is_responsive) {
        $.each(devices, function (device, mediaSize) {
          var setting_name = option.setting + '_' + device;
          wp.customize(setting_name, function (setting_value) {
            setting_value.bind(function (to) {
              if (window.matchMedia(mediaSize).matches) {
                var output = '';
                output += '@media ' + mediaSize + ' { ' + item.selector + ' { ' + option.name + ': ' + to + option.unit + '; } }';
                var $style = $('#louris-customizer-styles-css-vars-' + setting_name);
                if (output) {
                  if ($style.length) {
                    $style.text(output);
                  } else {
                    $('head').append('<style id="louris-customizer-styles-css-vars-' + setting_name + '">' + output + '</style>');
                  }
                } else if (!output && $style.length) {
                  $style.remove();
                }
              }
            });
          });
        });
      } else {
        var setting_name = option.setting;
        wp.customize(setting_name, function (setting_value) {
          setting_value.bind(function (to) {
            var output = '';
            output += item.selector + ' { ' + option.name + ': ' + to + option.unit + '; }';
            var $style = $('#louris-customizer-styles-css-vars-' + setting_name);
            if (output) {
              if ($style.length) {
                $style.text(output);
              } else {
                $('head').append('<style id="louris-customizer-styles-css-vars-' + setting_name + '">' + output + '</style>');
              }
            } else if (!output && $style.length) {
              $style.remove();
            }
          });
        });
      }
    });
  });

  // Padded Color
  wp.customize('background_color', function (value) {
    value.bind(function (to) {
      $(':root').css('--louris_background_color', to);
    });
  });
})(jQuery);
function hideControls(options) {
  for (var i = 0; i < options.length; i++) {
    window.parent.window.wp.customize.control(options[i]).toggle(false);
    jQuery(window.parent.window.wp.customize.control(options[i]).container[0]).css('display', 'none');
  }
}
function showControls(options) {
  for (var i = 0; i < options.length; i++) {
    window.parent.window.wp.customize.control(options[i]).toggle(true);
  }
}
function hexToRGB(hex, alpha) {
  if (hex.indexOf('rgba') !== -1) {
    return hex;
  }
  var r = parseInt(hex.slice(1, 3), 16),
    g = parseInt(hex.slice(3, 5), 16),
    b = parseInt(hex.slice(5, 7), 16);
  if (alpha) {
    return "rgba(" + r + ", " + g + ", " + b + ", " + alpha + ")";
  } else {
    return "rgb(" + r + ", " + g + ", " + b + ")";
  }
}
function isJsonString(str) {
  try {
    JSON.parse(str);
  } catch (e) {
    return false;
  }
  return true;
}