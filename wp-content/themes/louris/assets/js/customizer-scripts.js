"use strict";

/* Customizer Back Button */
jQuery(document).ready(function ($) {
  // Store the previous section in a global variable to use later
  var previous_section = '';
  $('.bwp-to-widget-area-link').on('click', function () {
    // Sections
    if ($(this).closest('.control-section').length) {
      previous_section = $(this).closest('.control-section').attr('id').replace('sub-accordion-section-', '');
    }
  });

  // Flag when hidden section content is active
  var is_any_header_section = false,
    is_hidden_section_content = false,
    is_header_builder_section = false,
    is_header_builder_component_section = false;
  $(document).on('mouseover focus', '.customize-section-back', function (e) {
    if (!$('.control-section.open').length) {
      return false;
    }
    is_any_header_section = $('.control-section.open').attr('id').indexOf('_hb_') ? true : false;
    is_hidden_section_content = $('.control-section.open').hasClass('control-section-bwp-section-hidden') ? true : false;
    is_header_builder_section = $('.control-section.open').attr('id') === 'sub-accordion-section-louris_section_hb_wrapper' ? true : false;
    is_header_builder_component_section = $('.control-section.open').attr('id').indexOf('louris_section_hb_component_') !== -1 ? true : false;
  });

  // If hidden section content is active, focus on the previous section (from global variable)
  $(document).on('click keydown', '.customize-section-back', function (e) {
    if (e.keyCode && e.keyCode !== 13 && e.keyCode !== 27) {
      return false;
    }
    if (is_header_builder_section) {
      wp.customize.section('louris_section_hb_wrapper').collapse();
      setTimeout(function () {
        wp.customize.panel('louris_panel_header').collapse();
      }, 10);
    }
    if (!is_any_header_section && !is_header_builder_component_section && is_hidden_section_content && previous_section !== '') {
      if (typeof wp.customize.section(previous_section) !== 'undefined') {
        wp.customize.section(previous_section).focus();
      }
    }
    is_any_header_section = false;
    is_header_builder_section = false;
    is_header_builder_component_section = false;
    is_hidden_section_content = false;
  });
});

jQuery(document).ready(function ($) {
  "use strict";
  var clickFlag = false;
  $('.bwp-devices-preview').find('button').on('click', function (event) {
    if (clickFlag) {
      clickFlag = false;
      return false;
    }
    clickFlag = true;
    var device = '';
    if ($(this).hasClass('preview-desktop')) {
      $('.bwp-devices-preview').find('.preview-desktop').addClass('active');
      $('.bwp-devices-preview').find('.preview-tablet').removeClass('active');
      $('.bwp-devices-preview').find('.preview-mobile').removeClass('active');
      $('.responsive-control-desktop').addClass('active');
      $('.responsive-control-tablet').removeClass('active');
      $('.responsive-control-mobile').removeClass('active');
      $('.wp-full-overlay-footer .devices button[data-device="desktop"]').trigger('click');
      device = 'desktop';
    } else if ($(this).hasClass('preview-tablet')) {
      $('.bwp-devices-preview').find('.preview-tablet').addClass('active');
      $('.bwp-devices-preview').find('.preview-desktop').removeClass('active');
      $('.bwp-devices-preview').find('.preview-mobile').removeClass('active');
      $('.responsive-control-desktop').removeClass('active');
      $('.responsive-control-tablet').addClass('active');
      $('.responsive-control-mobile').removeClass('active');
      $('.wp-full-overlay-footer .devices button[data-device="tablet"]').trigger('click');
      device = 'tablet';
    } else {
      $('.bwp-devices-preview').find('.preview-mobile').addClass('active');
      $('.bwp-devices-preview').find('.preview-desktop').removeClass('active');
      $('.bwp-devices-preview').find('.preview-tablet').removeClass('active');
      $('.responsive-control-desktop').removeClass('active');
      $('.responsive-control-tablet').removeClass('active');
      $('.responsive-control-mobile').addClass('active');
      $('.wp-full-overlay-footer .devices button[data-device="mobile"]').trigger('click');

      // Force show on mobile.
      $('.responsive-control-tablet.show-mobile').addClass('active');
      device = 'mobile';
    }

    // Trigger custom event when switching device.
    var setting_id = $(this).closest('.customize-control').attr('id').replace('customize-control-', '');
    $(window).trigger('louris.resp.control.switched', [setting_id, device]);
  });
  $('.wp-full-overlay-footer .devices button').on('click', function () {
    if (clickFlag) {
      clickFlag = false;
      return false;
    }
    var device = $(this).attr('data-device');
    $('.control-section.open .bwp-devices-preview').find('.preview-' + device).trigger('click');
  });
});

/**
 * Repeater
 */
jQuery(document).ready(function ($) {
  "use strict";

  // Update the values for all our input fields and initialise the sortable repeater
  $('.bwp-sortable_repeater_control').each(function () {
    // If there is an existing customizer value, populate our rows
    var defaultValuesArray = $(this).find('.customize-control-sortable-repeater').val().split(',');
    var numRepeaterItems = defaultValuesArray.length;
    if (numRepeaterItems > 0) {
      // Add the first item to our existing input field
      $(this).find('.repeater-input').val(defaultValuesArray[0]);
      // Create a new row for each new value
      if (numRepeaterItems > 1) {
        var i;
        for (i = 1; i < numRepeaterItems; ++i) {
          lourisAppendRow($(this), defaultValuesArray[i]);
        }
      }
    }
  });

  // Make our Repeater fields sortable
  $(this).find('.bwp-sortable_repeater.sortable').sortable({
    update: function update(event, ui) {
      lourisGetAllInputs($(this).parent());
    }
  });

  // Remove item starting from it's parent element
  $('.bwp-sortable_repeater.sortable').on('click', '.customize-control-sortable-repeater-delete', function (event) {
    event.preventDefault();
    var numItems = $(this).parent().parent().find('.repeater').length;
    if (numItems > 1) {
      $(this).parent().slideUp('fast', function () {
        var parentContainer = $(this).parent().parent();
        $(this).remove();
        lourisGetAllInputs(parentContainer);
      });
    } else {
      $(this).parent().find('.repeater-input').val('');
      lourisGetAllInputs($(this).parent().parent().parent());
    }
  });

  // Add new item
  $('.customize-control-sortable-repeater-add').click(function (event) {
    event.preventDefault();
    lourisAppendRow($(this).parent());
    lourisGetAllInputs($(this).parent());
  });

  // Refresh our hidden field if any fields change
  $('.bwp-sortable_repeater.sortable').change(function () {
    lourisGetAllInputs($(this).parent());
  });

  // Add https:// to the start of the URL if it doesn't have it
  $('.bwp-sortable_repeater.sortable:not(.regular-field)').on('blur', '.repeater-input', function () {
    var url = $(this);
    var val = url.val();
    if (val && !val.match(/^.+:\/\/.*/)) {
      url.val('https://' + val).trigger('change');
    }
  });

  // Append a new row to our list of elements
  function lourisAppendRow($element) {
    var defaultValue = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : '';
    var is_regular = $element.find('.bwp-sortable_repeater.sortable').hasClass('regular-field') ? true : false,
      placeholder = is_regular ? '' : 'https://';
    var newRow = '<div class="repeater" style="display:none"><input type="text" value="' + defaultValue + '" class="repeater-input" placeholder="' + placeholder + '" /><span class="dashicons dashicons-menu"></span><a class="customize-control-sortable-repeater-delete" href="#"><span class="dashicons dashicons-no-alt"></span></a></div>';
    $element.find('.sortable').append(newRow);
    $element.find('.sortable').find('.repeater:last').slideDown('slow', function () {
      $(this).find('input').focus();
    });
  }

  // Get the values from the repeater input fields and add to our hidden field
  function lourisGetAllInputs($element) {
    var inputValues = $element.find('.repeater-input').map(function () {
      return $(this).val();
    }).toArray();
    $element.find('.customize-control-sortable-repeater').val(inputValues);
    $element.find('.customize-control-sortable-repeater').trigger('change');
  }
});

/**
 * Tab control
 */
jQuery(document).ready(function ($) {
  "use strict";

  $('.customize-control-bwp-tab-control').each(function () {
    // Hide designs options at first
    var designs = $(this).find('.control-tab-design').data('connected');
    var general = $(this).find('.control-tab-general').data('connected');
    $.each(general, function (i, v) {
      if (i === 0) {
        $(this).addClass('bwp-tab-control-item-first');
      }
      if (i === general.length - 1) {
        $(this).addClass('bwp-tab-control-item-last');
      }
    });
    $.each(designs, function (i, v) {
      $(this).addClass('bwp-hide-control');
    });
    $(this).find('.control-tab').on('click', function () {
      var $tab = $(this);
      var $siblings = $tab.siblings();
      var visibles = $tab.data('connected');
      $tab.addClass('active');
      $siblings.removeClass('active');
      $.each(visibles, function (i, v) {
        if (i === 0) {
          $(this).addClass('bwp-tab-control-item-first');
        }
        if (i === visibles.length - 1) {
          $(this).addClass('bwp-tab-control-item-last');
        }
        $(this).removeClass('bwp-hide-control');
      });
      $siblings.each(function () {
        var $sibling = $(this);
        var hiddens = $sibling.data('connected');
        $.each(hiddens, function (i, v) {
          if (i === 0) {
            $(this).removeClass('bwp-tab-control-item-first');
          }
          if (i === hiddens.length - 1) {
            $(this).removeClass('bwp-tab-control-item-last');
          }
          $(this).addClass('bwp-hide-control');
        });
      });
    });
  });
});


/**
 * Transform palettes radio into dropdown
 */
jQuery(document).ready(function ($) {
  var saved = $('.saved-palette');
  $('.saved-palette').on('click', function () {
    $('.palette-radio-buttons').toggleClass('open');
  });
  $('.palette-radio-buttons').find('.palette').on('click', function () {
    saved.empty();
    $('.palette-radio-buttons').removeClass('open');
    var clone = $(this).parent().clone();
    clone.unwrap().appendTo(saved).find('input').remove();
  });
});

/**
 * Go to (links to navigate between sections and panels)
 */
jQuery(document).ready(function ($) {
  $(document).on('click', 'a[data-goto]', function (e) {
    e.preventDefault();
    var type = $(this).data('type'),
      goto = $(this).data('goto');
    if ('section' === type) {
      wp.customize.section(goto).focus();
    } else if ('panel' === type) {
      wp.customize.panel(goto).focus();
    }
  });
});

/**
 * Customizer Back Button
 */
jQuery(document).ready(function ($) {
  var current_section_id = '';
  $(document).on('mouseover focus', '.customize-section-back', function (e) {
    current_section_id = $('.control-section.open').attr('id');
  });
  $(document).on('click keydown', '.customize-section-back', function (e) {
    // Floating Mini Cart Icon
    if (current_section_id.indexOf('side_mini_cart_floating_icon_section') !== -1) {
      if (typeof wp.customize.section('louris_section_shop_cart') !== 'undefined') {
        wp.customize.section('louris_section_shop_cart').focus();
        return false;
      }
    }
  });
});

/**
 * HTML5 Input Range (Track Color Support)
 */
jQuery(document).ready(function ($) {
  "use strict";

  $('.range-slider__range').on('change input louris.range', function () {
    var $range = $(this);
    var value = $range.val() || 0;
    var min = $range.attr('min') || 0;
    var max = $range.attr('max') || 1;
    var percentage = (value - min) / (max - min) * 100;
    $range.css({
      'background': 'linear-gradient(to right, #317CB5 0%, #317CB5 ' + percentage + '%, #ddd ' + percentage + '%, #ddd 100%)'
    });
  }).trigger('louris.range');
  $('.range-slider__value').on('change input', function () {
    var $slider = $(this).prev();
    if ($slider.hasClass('range-slider__range')) {
      $slider.trigger('louris.range');
    }
  });
});

/* Color Control */
jQuery(document).ready(function ($) {
  var $colorControls = $('.bwp-color-control');
  if ($colorControls.length && Pickr) {
    Pickr.prototype.setSwatches = function (swatches) {
      var _this = this;
      if (!swatches.length) {
        return;
      }
      for (var i = this._swatchColors.length - 1; i > -1; i--) {
        this.removeSwatch(i);
      }
      swatches.forEach(function (swatch) {
        return _this.addSwatch(swatch);
      });
    };
    $colorControls.each(function () {
      var $colorControl = $(this);
      var $colorPicker = $colorControl.find('.bwp-color-picker');
      var inited;
      $colorPicker.on('click', function () {
        if (!inited) {
          var $colorInput = $colorControl.find('.bwp-color-input');
          var customizeControl = wp.customize($colorInput.data('customize-setting-link'));
          var pickr = new Pickr({
            el: $colorPicker.get(0),
            container: 'body',
            theme: 'louris',
            default: $colorInput.val() || '#212121',
            swatches: [],
            position: 'bottom-end',
            appClass: 'louris-pcr-app',
            sliders: 'h',
            useAsButton: true,
            components: {
              hue: true,
              preview: true,
              opacity: true,
              interaction: {
                input: true,
                clear: true
              }
            },
            i18n: {
              'btn:clear': 'Default'
            }
          });
          pickr.on('change', function (color) {
            var colorCode;
            if (color.a === 1) {
              pickr.setColorRepresentation('HEX');
              colorCode = color.toHEXA().toString(0);
            } else {
              pickr.setColorRepresentation('RGBA');
              colorCode = color.toRGBA().toString(0);
            }
            $colorPicker.css({
              'background-color': colorCode
            });
            $colorInput.val(colorCode);
            customizeControl.set(colorCode);
          });
          pickr.on('clear', function () {
            var defaultColor = $colorPicker.data('default-color');
            if (defaultColor) {
              pickr.setColor(defaultColor);
            } else {
              $colorPicker.css({
                'background-color': 'white'
              });
              $colorInput.val('');
              customizeControl.set('');
            }
          });
          $colorPicker.data('pickr', pickr);
          setTimeout(function () {
            pickr.show();
          });
          inited = true;
        }
      });
    });
  }
});

/* Color Control */
jQuery(document).ready(function ($) {
  $('#customize-control-reset_colors').on('click', function () {
    var $label = $('.palette-radio-buttons').find('label').first();
    var control = wp.customize('color_palettes');
    $label.trigger('click');
    $label.find('.palette').trigger('click');
    control.set('');
    control.set('palette1');
  });
});

/* Dimensions Control */
(function ($) {
  var Louris_Dimensions_Control = {
    init: function init() {
      this.events();
    },
    // Events
    events: function events() {
      $('.bwp-dimensions-control').find('.bwp-dimensions-input').on('input', this.setDimensionValue.bind(this));
      $('.bwp-dimensions-control').find('.bwp-dimensions-unit').on('change', this.unitSelectHandler.bind(this));
      $('.bwp-dimensions-control').find('.bwp-dimensions-link-btn').on('click', this.toggleLinkValues.bind(this));
    },
    // Change dimension
    setDimensionValue: function setDimensionValue(e) {
      var $inputToSave = $(e.target).closest('.bwp-dimensions-inputs').find('.bwp-dimensions-value'),
        value = this.getDimensionValue(e.target);
      $inputToSave.val(value).trigger('change');
    },
    // Mount value
    getDimensionValue: function getDimensionValue(input) {
      var deviceType = $(input).closest('.bwp-dimensions-inputs').data('device-type'),
        inputs = $(input).closest('.bwp-dimensions-inputs').find('.bwp-dimensions-input');
      var value = {
        unit: 'px',
        linked: false,
        top: '',
        right: '',
        bottom: '',
        left: ''
      };

      // Unit value
      value['unit'] = $(input).closest('.bwp-dimensions-control').find('.bwp-dimensions-units[data-device-type="' + deviceType + '"] .bwp-dimensions-unit').val();

      // Linked toggle
      value['linked'] = $(input).closest('.bwp-dimensions-control').find('.bwp-dimensions-link-values[data-device-type="' + deviceType + '"]').hasClass('linked');

      // Values
      if (!value['linked']) {
        inputs.each(function () {
          var side = $(this).data('side'),
            val = $(this).val();
          value[side] = val;
        });
      } else {
        var val = $(input).val();
        value['top'] = val;
        value['right'] = val;
        value['bottom'] = val;
        value['left'] = val;
        inputs.each(function () {
          $(this).val(val);
        });
      }
      return JSON.stringify(value);
    },
    unitSelectHandler: function unitSelectHandler(e) {
      var $this = $(e.target),
        deviceType = $(e.target).closest('.bwp-dimensions-units').data('device-type');

      // Trigger change in the first input to update the value
      $this.closest('.bwp-dimensions-control').find('.bwp-dimensions-inputs[data-device-type="' + deviceType + '"] .bwp-dimensions-input-wrapper:first-child .bwp-dimensions-input').trigger('change');
    },
    toggleLinkValues: function toggleLinkValues(e) {
      e.preventDefault();
      var $this = $(e.target),
        deviceType = $(e.target).closest('.bwp-dimensions-link-values').data('device-type');
      $this.closest('.bwp-dimensions-link-values').toggleClass('linked');

      // Trigger change in the first input to update the value
      $this.closest('.bwp-dimensions-control').find('.bwp-dimensions-inputs[data-device-type="' + deviceType + '"] .bwp-dimensions-input-wrapper:first-child .bwp-dimensions-input').trigger('change');
    }
  };
  $(document).ready(function () {
    Louris_Dimensions_Control.init();
  });
})(jQuery);

/* Typography Control Tooltip*/
(function($) {
  wp.customize.controlConstructor['bwp-typography-control'] = wp.customize.Control.extend({
    ready: function() {
      var control = this;
      var trigger = control.container.find('.typography-tooltip-trigger');
      var tooltipWrapper = control.container.find('.typography-tooltip-wrapper');
 
      trigger.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
       
        tooltipWrapper.toggleClass('active');
 
        // Toggle icon
        $(this).toggleClass('dashicons-edit dashicons-no');
      });
 
      $(document).on('click', function(e) {
        var isInsideTooltip = $(e.target).closest('.typography-tooltip-wrapper, .typography-tooltip-trigger').length;
        var isHeaderAction = $(e.target).closest('#customize-header-actions').length;
 
        if (!isInsideTooltip && !isHeaderAction) {
          tooltipWrapper.removeClass('active');
          trigger.removeClass('dashicons-no').addClass('dashicons-edit');
        }
      });
    }
  });
})(jQuery);