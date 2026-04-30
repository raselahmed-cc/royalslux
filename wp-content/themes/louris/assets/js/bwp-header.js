"use strict";
function _toConsumableArray(arr) { return _arrayWithoutHoles(arr) || _iterableToArray(arr) || _unsupportedIterableToArray(arr) || _nonIterableSpread(); }
function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _iterableToArray(iter) { if (typeof Symbol !== "undefined" && iter[Symbol.iterator] != null || iter["@@iterator"] != null) return Array.from(iter); }
function _arrayWithoutHoles(arr) { if (Array.isArray(arr)) return _arrayLikeToArray(arr); }
function _typeof(obj) { "@babel/helpers - typeof"; if (typeof Symbol === "function" && typeof Symbol.iterator === "symbol") { _typeof = function _typeof(obj) { return typeof obj; }; } else { _typeof = function _typeof(obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }; } return _typeof(obj); }
function _createForOfIteratorHelper(o, allowArrayLike) { var it = typeof Symbol !== "undefined" && o[Symbol.iterator] || o["@@iterator"]; if (!it) { if (Array.isArray(o) || (it = _unsupportedIterableToArray(o)) || allowArrayLike && o && typeof o.length === "number") { if (it) o = it; var i = 0; var F = function F() {}; return { s: F, n: function n() { if (i >= o.length) return { done: true }; return { done: false, value: o[i++] }; }, e: function e(_e) { throw _e; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var normalCompletion = true, didErr = false, err; return { s: function s() { it = it.call(o); }, n: function n() { var step = it.next(); normalCompletion = step.done; return step; }, e: function e(_e2) { didErr = true; err = _e2; }, f: function f() { try { if (!normalCompletion && it.return != null) it.return(); } finally { if (didErr) throw err; } } }; }
function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(o); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }
function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) { arr2[i] = arr[i]; } return arr2; }
(function ($) {
  'use strict';
  window.bwp_hb = {
    init: function init() {
      this.builderGridContentFlag = false;
      this.updateGridDelay = 200;
      this.currentDevice = 'desktop';
      this.currentArea = 'header';
      this.currentRowInput = '';
      this.currentRow = '';
      this.currentColumn = '';
      this.currentColumnPos = '';
      this.currentComponent = '';
      this.currentBuilder = '';
      this.currentBuilderType = '';
      this.componentsOrder = '';
      this.addBodyClass();
      this.preventEmptyRowValues();
      this.customizeNavigation();
      this.elementsPopup();
      this.elementsButton();
      this.storeGlobals();
      this.devicesSwitcher();
      this.elementsPopupContent();
      this.builderGridContent();
      this.elementsSortable();
      this.builderCustomColumns();
      this.builderColumnsLayout();
      this.headerPresets();
      this.extraNavigation();
      this.showHideBuilder();
      this.showHideBuilderTop();
    },
    jsonDecode: function jsonDecode(value) {
      return JSON.parse(value.replace(/'/g, '"').replace(';', ''));
    },
    // identify customizer with the builder.
    addBodyClass: function addBodyClass() {
      $('body').addClass('has-bwp-builder');
    },
    // In some rare cases, the row values are empty, so we need to prevent that
    // case it is empty, we set the default values
    preventEmptyRowValues: function preventEmptyRowValues() {
      var areas = ['header'],
        rows = ['above', 'main', 'below', 'toolbar'];
      for (var _i = 0, _areas = areas; _i < _areas.length; _i++) {
        var area = _areas[_i];
        var _iterator = _createForOfIteratorHelper(rows),
          _step;
        try {
          for (_iterator.s(); !(_step = _iterator.n()).done;) {
            var row = _step.value;
            var rowInputValue = $('#_customize-input-louris_' + area + '_row__' + row + '_' + area + '_row').val();
            if (rowInputValue == '') {
              $('#_customize-input-louris_' + area + '_row__' + row + '_' + area + '_row').val(louris_hb.rows.defaults[row + '_' + area + '_row']);
            }
          }
        } catch (err) {
          _iterator.e(err);
        } finally {
          _iterator.f();
        }
      }

      // Mobile offcanvas row
      var mobileOffcanvasRowInputValue = $('#_customize-input-louris_header_row__mobile_offcanvas').val();
      if (mobileOffcanvasRowInputValue == '') {
        $('#_customize-input-louris_header_row__mobile_offcanvas').val(louris_hb.rows.defaults['mobile_offcanvas']);
      }
    },
    customizeNavigation: function customizeNavigation() {
      $('#accordion-panel-louris_panel_header').on('click keyup', function (e) {
        if (e.keyCode && e.keyCode !== 13) {
          return false;
        }
        e.preventDefault();
        wp.customize.section('louris_section_hb_wrapper').focus();
      });
    
      var sections = [
        // Presets and rows
        'sub-accordion-section-louris_section_hb_presets',
        'sub-accordion-section-louris_section_hb_above_header_row', 
        'sub-accordion-section-louris_section_hb_main_header_row', 
        'sub-accordion-section-louris_section_hb_below_header_row',
        'sub-accordion-section-louris_section_hb_toolbar_header_row',
        'sub-accordion-section-louris_section_hb_mobile_offcanvas',
    
        // Components
        'sub-accordion-section-louris_section_hb_component__logo', 
        'sub-accordion-section-louris_section_hb_component__search_icon',
        'sub-accordion-section-louris_section_hb_component__search_icon_text',  
        'sub-accordion-section-louris_section_hb_component__social', 
        'sub-accordion-section-louris_section_hb_component__menu',
        'sub-accordion-section-louris_section_hb_component__contact_info', 
        'sub-accordion-section-louris_section_hb_component__button', 
        'sub-accordion-section-louris_section_hb_component__html', 
        'sub-accordion-section-louris_section_hb_component__account_icon', 
        'sub-accordion-section-louris_section_hb_component__account_icon_text', 
        'sub-accordion-section-louris_section_hb_component__wishlist_icon',
        'sub-accordion-section-louris_section_hb_component__wishlist_icon_text',
        'sub-accordion-section-louris_section_hb_component__cart_icon',
        'sub-accordion-section-louris_section_hb_component__cart_icon_text',
        'sub-accordion-section-louris_section_hb_component__mobile_offcanvas_menu', 
        'sub-accordion-section-louris_section_hb_component__mobile_hamburger',
        'sub-accordion-section-louris_section_hb_component__shortcode',
        'sub-accordion-section-louris_section_hb_component__shop_icon_text',
      ];
    

      // Append columns to the sections array.
      var rows = ['above', 'main', 'below', 'toolbar'];
      for (var _i2 = 0, _rows = rows; _i2 < _rows.length; _i2++) {
        var row = _rows[_i2];
        for (var i = 1; i <= 6; i++) {
          sections.push('sub-accordion-section-louris_header_row__' + row + '_header_row_column' + i);
        }
      }
      var current_section_id = '';
      $(document).on('mouseover focus', '.customize-section-back', function (e) {
        current_section_id = $('.control-section.open').attr('id');
      });
      $(document).on('click keydown', '.customize-section-back', function (e) {
        if (e.keyCode && e.keyCode !== 13 && e.keyCode !== 27) {
          return false;
        }
        if (sections.includes(current_section_id)) {
          // header columns.
          if (current_section_id.indexOf('above_header_row_column') !== -1) {
            wp.customize.section('louris_section_hb_above_header_row').focus();
            return false;
          }
          if (current_section_id.indexOf('main_header_row_column') !== -1) {
            wp.customize.section('louris_section_hb_main_header_row').focus();
            return false;
          }
          if (current_section_id.indexOf('below_header_row_column') !== -1) {
            wp.customize.section('louris_section_hb_below_header_row').focus();
            return false;
          }
          if (current_section_id.indexOf('toolbar_header_row_column') !== -1) {
            wp.customize.section('louris_section_hb_toolbar_header_row').focus();
            return false;
          }

          // header row and components.
          if (current_section_id.indexOf('_hb_') !== -1 || current_section_id.indexOf('_header_') !== -1) {
            wp.customize.section('louris_section_hb_wrapper').focus();
          }
        }
      });
    },
    storeGlobals: function storeGlobals() {
      var _this = this;

      // Current Device.      
      $('.wp-full-overlay-footer .devices button, .bwp-devices-preview button').on('click', function () {
        var device = $(this).attr('data-device');
        if (device === 'tablet') {
          device = 'mobile';
        }
        if (_this.currentBuilderType === 'footer') {
          device = 'desktop';
        }
        _this.currentDevice = device;
        _this.builderGridContent();
      });

      // Column Area.
      $(document).on('click mouseover', '.bwp-area:not(.bwp-available-components)', function (e) {
        if ($('#bwp-elements').hasClass('show')) {
          return false;
        }
        _this.currentRowInput = $('#_customize-input-louris_' + _this.currentBuilderType + '_row__' + $(this).data('bwp-row'));
        _this.currentRow = $(this).closest('.bwp-row');
        _this.currentColumnPos = $(this).index() - 1;
        _this.currentColumn = $(this);
        if (!_this.currentRow.length && $(this).hasClass('bwp-area-offcanvas')) {
          _this.currentRowInput = $('#_customize-input-louris_header_row__mobile_offcanvas');
          _this.currentRow = $('.bwp-area-offcanvas');
          _this.currentColumnPos = $(this).index();
        }
      });
      $(document).on('click mouseover', '.bwp-button', function (e) {
        _this.currentComponent = $(this).data('bwp-id');
      });
    },
    devicesSwitcher: function devicesSwitcher() {
      var _this = this;
      $(' .wp-full-overlay-footer .devices button, .bwp-devices-preview button').on('click', function () {
        var device = $(this).attr('data-device');
        if (device === 'mobile') {
          device = 'tablet';
        }
        $('.bwp-devices .bwp-device-link').removeClass('active');
        $('.bwp-devices .bwp-device-link[data-device="' + device + '"]').addClass('active');
      });
      $('.bwp-devices .bwp-device-link').on('click', function (e) {
        e.preventDefault();
        var device = $(this).attr('data-device');
        $(' .wp-full-overlay-footer .devices button[data-device="' + device + '"]').trigger('click');
      });
    },
    getElementsUnused: function getElementsUnused() {
      var elements = louris_hb.components.desktop,
        mb_elements = louris_hb.components.mobile;
      var fields = ['#_customize-input-louris_header_row__above_header_row', '#_customize-input-louris_header_row__main_header_row', '#_customize-input-louris_header_row__below_header_row', '#_customize-input-louris_header_row__toolbar_header_row', '#_customize-input-louris_header_row__mobile_offcanvas', '#_customize-input-louris_header_row__mobile_offcanvas'];
      for (var _i3 = 0, _fields = fields; _i3 < _fields.length; _i3++) {
        var field = _fields[_i3];
        // desktop
        var _iterator2 = _createForOfIteratorHelper(elements),
          _step2;
        try {
          for (_iterator2.s(); !(_step2 = _iterator2.n()).done;) {
            var el = _step2.value;
            var input_value = this.jsonDecode($(field).val());
            if (input_value.desktop.length) {
              var _iterator4 = _createForOfIteratorHelper(input_value.desktop),
                _step4;
              try {
                var _loop = function _loop() {
                  var column = _step4.value;
                  elements = elements.filter(function (item) {
                    return !column.includes(item.id);
                  });
                };
                for (_iterator4.s(); !(_step4 = _iterator4.n()).done;) {
                  _loop();
                }
              } catch (err) {
                _iterator4.e(err);
              } finally {
                _iterator4.f();
              }
            }
          }

          // mobile
        } catch (err) {
          _iterator2.e(err);
        } finally {
          _iterator2.f();
        }
        var _iterator3 = _createForOfIteratorHelper(mb_elements),
          _step3;
        try {
          for (_iterator3.s(); !(_step3 = _iterator3.n()).done;) {
            var el = _step3.value;
            var _input_value = this.jsonDecode($(field).val());
            if (_input_value.mobile.length) {
              var _iterator5 = _createForOfIteratorHelper(_input_value.mobile),
                _step5;
              try {
                var _loop2 = function _loop2() {
                  var column = _step5.value;
                  mb_elements = mb_elements.filter(function (item) {
                    return !column.includes(item.id);
                  });
                };
                for (_iterator5.s(); !(_step5 = _iterator5.n()).done;) {
                  _loop2();
                }
              } catch (err) {
                _iterator5.e(err);
              } finally {
                _iterator5.f();
              }
            }

            // off-canvas
            if (field.indexOf('row__mobile_offcanvas') !== -1 && _input_value.mobile_offcanvas.length) {
              var _iterator6 = _createForOfIteratorHelper(_input_value.mobile_offcanvas),
                _step6;
              try {
                var _loop3 = function _loop3() {
                  var column = _step6.value;
                  mb_elements = mb_elements.filter(function (item) {
                    return !column.includes(item.id);
                  });
                };
                for (_iterator6.s(); !(_step6 = _iterator6.n()).done;) {
                  _loop3();
                }
              } catch (err) {
                _iterator6.e(err);
              } finally {
                _iterator6.f();
              }
            }
          }
        } catch (err) {
          _iterator3.e(err);
        } finally {
          _iterator3.f();
        }
      }
      return {
        desktop: elements,
        mobile: mb_elements
      };
    },
    elementsPopup: function elementsPopup() {
      var _this = this;
      $(document).on('click', '.bwp-area:not(.bwp-available-components)', function (e) {
        var popup = _this.currentBuilder.find('#bwp-elements'),
          rect = $(this)[0].getBoundingClientRect(),
          row = $(this).data('bwp-row');
        setTimeout(function () {
          popup.css('top', 0);
          popup.css('left', rect.left);
          popup.css('top', rect.top - (popup.height() + 50));
          if (_this.isElementInViewport(popup)) {
            popup.css('left', rect.left);
            popup.css('right', 'auto');
          } else {
            popup.css('left', 'auto');
            popup.css('right', 25);
          }
          if (e.target.classList.contains('bwp-remove-element') || e.target.classList.contains('bwp-button')) {
            return false;
          }
          popup.addClass('show');
        }, 200);
        _this.elementsPopupContent(row);
        _this.builderGridContent();
      });
      $('#customize-preview iframe').on('mouseup', function (e) {
        if (!_this.currentBuilder) {
          return false;
        }
        _this.closeElementsPopup(e);
      });
      $(document).on('mouseup', function (e) {
        if (!_this.currentBuilder) {
          return false;
        }
        _this.closeElementsPopup(e);
      });
    },
    closeElementsPopup: function closeElementsPopup(e) {
      var _this = this,
        popup = _this.currentBuilder.find('#bwp-elements');
      if (e.target.closest('#bwp-elements') === null) {
        popup.removeClass('show');
      }
    },
    isElementInViewport: function isElementInViewport(el) {
      if (typeof jQuery === "function" && el instanceof jQuery) {
        el = el[0];
      }
      var rect = el.getBoundingClientRect();
      return rect.top >= 0 && rect.left >= 0 && rect.bottom <= (window.innerHeight || $(window).height()) && rect.right <= (window.innerWidth || $(window).width());
    },
    elementsPopupContent: function elementsPopupContent() {
      var row = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : '',
        elements = this.getElementsUnused(),
        elementsWrapper = $('.bwp-elements-desktop'),
        mobileElementsWrapper = $('.bwp-elements-mobile');
      elementsWrapper.html('');
      mobileElementsWrapper.html('');
      var cprefix = 'hb';
      if (elements.desktop.length) {
        var _iterator7 = _createForOfIteratorHelper(elements.desktop),
          _step7;
        try {
          for (_iterator7.s(); !(_step7 = _iterator7.n()).done;) {
            var element = _step7.value;
            elementsWrapper.append('<div class="bwp-element bwp-element-desktop">' + '<a href="#" class="bwp-button" data-bwp-id="' + element.id + '" data-bwp-focus-section="louris_section_' + cprefix + '_component__' + element.id + '">' + element.label + '</a>' + '</div>');
          }
        } catch (err) {
          _iterator7.e(err);
        } finally {
          _iterator7.f();
        }
      } else {
        elementsWrapper.append('<p class="bwp-elements-message">' + louris_hb.i18n.elementsMessage + '</p>');
      }

      // Remove off-canvas menu when the selected row 
      // isnt't the off-canvas area
      if (row !== 'mobile_offcanvas') {
        elements.mobile = elements.mobile.filter(function (item) {
          return item.id !== 'mobile_offcanvas_menu';
        });
      } else {
        // Remove some components from mobile
        elements.mobile = elements.mobile.filter(function (item) {
          return item.id !== 'mobile_hamburger';
        });
      }
      if (elements.mobile.length) {
        var _iterator8 = _createForOfIteratorHelper(elements.mobile),
          _step8;
        try {
          for (_iterator8.s(); !(_step8 = _iterator8.n()).done;) {
            var _element = _step8.value;
            mobileElementsWrapper.append('<div class="bwp-element bwp-element-mobile">' + '<a href="#" class="bwp-button" data-bwp-id="' + _element.id + '" data-bwp-focus-section="louris_section_' + cprefix + '_component__' + _element.id + '">' + _element.label + '</a>' + '</div>');
          }
        } catch (err) {
          _iterator8.e(err);
        } finally {
          _iterator8.f();
        }
      } else {
        mobileElementsWrapper.append('<p class="bwp-elements-message">' + louris_hb.i18n.elementsMessage + '</p>');
      }
    },
    updateAvailableComponents: function updateAvailableComponents() {
      var _this = this;
      if (_this.currentBuilderType === 'header') {
        // Header Desktop Components.
        $('.bwp-header-builder-available-components').html('');
        $('.bwp-header-builder-available-components').html($('.bwp-header .bwp-elements-desktop').html());

        // Header Mobile Components.
        $('.bwp-header-builder-available-mobile-components').html('');
        $('.bwp-header-builder-available-mobile-components').html($('.bwp-header .bwp-elements-mobile').html());
      }
    },
    elementsButton: function elementsButton() {
      var _this = this;
      $(document).on('click', '.bwp-element > a', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var id = $(this).data('bwp-id'),
          focusSection = $(this).data('bwp-focus-section');
        if ($(this).closest('#bwp-elements').length) {
          _this.elementsButtonAdd(id);

          // close elements popup.
          _this.currentBuilder.find('#bwp-elements').removeClass('show');
        } else {
          if (e.target.classList.contains('bwp-remove-element')) {
            _this.elementsButtonRemove(id);
            return false;
          }
        }
        setTimeout(function () {
          wp.customize.section(focusSection).focus();
        }, _this.updateGridDelay);
      });
    },
	elementsUpdateHeader: function elementsUpdateHeader() {
		let json1 = JSON.parse($('#_customize-input-louris_header_row__above_header_row').val());
		let json2 = JSON.parse($('#_customize-input-louris_header_row__main_header_row').val());
		let json3 = JSON.parse($('#_customize-input-louris_header_row__below_header_row').val());
		let result = {
			"above_header_row": {
				"ID": "above_header_row",
				"desktop": json1.desktop,
				"mobile": json1.mobile,
				"mobile_offcanvas": json1.mobile_offcanvas
			},
			"main_header_row": {
				"ID": "main_header_row",
				"desktop": json2.desktop,
				"mobile": json2.mobile,
				"mobile_offcanvas": json2.mobile_offcanvas
			},
			"below_header_row": {
				"ID": "below_header_row",
				"desktop": json3.desktop,
				"mobile": json3.mobile,
				"mobile_offcanvas": json3.mobile_offcanvas
			}
		};
		$('input[name="_customize-radio-louris_section_hb_presets__header_preset_layout"]').each(function () {
			if ($(this).is(':checked')) {
				var $header_layout = $(this).val();
				$('#_customize-input-louris_section_hb_presets__content_'+$header_layout).val(JSON.stringify(result));
				$('#_customize-input-louris_section_hb_presets__content_'+$header_layout).trigger('change');
			}
		});
	},
    elementsButtonAdd: function elementsButtonAdd(id) {
      var hasOrder = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : false;
      var _this = this;
      var current_value = _this.jsonDecode(_this.currentRowInput.val()),
        value_wrapper = _this.currentDevice;
      if (_this.currentDevice === 'mobile' && _this.currentRow.hasClass('bwp-area-offcanvas')) {
        value_wrapper = 'mobile_offcanvas';
      }

      // Change the value.
      if (!hasOrder) {
        current_value[value_wrapper][_this.currentColumnPos].push(id);
      } else {
        current_value[value_wrapper][_this.currentColumnPos] = _this.componentsOrder;
      }

      // Do not add specific components on specific areas. 
      // E.g: Don't add 'Mobile Offcanvas Menu' on areas that are not the 'offcanvas wrapper'
      if (_this.currentComponent === 'mobile_offcanvas_menu' && !_this.currentRow.hasClass('bwp-area-offcanvas')) {
        return false;
      }
      if (_this.currentComponent === 'mobile_hamburger' && _this.currentRow.hasClass('bwp-area-offcanvas')) {
        return false;
      }

      // Update the value in the customizer field.
      _this.currentRowInput.val(JSON.stringify(current_value));
      // Trigger change in the customizer field (desktop).
      _this.currentRowInput.trigger('change');
      // Trigger change in the customizer field (mobile).
      if (_this.currentBuilderType === 'header') {
        _this.currentRowInput.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
      }
      _this.elementsPopupContent();
      _this.builderGridContent();
	  _this.elementsUpdateHeader();
      $('#bwp-elements').removeClass('show');
    },
    elementsButtonRemove: function elementsButtonRemove(id) {
      var triggerChange = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : true;
      var _this = this;
      var current_value = _this.jsonDecode(_this.currentRowInput.val()),
        value_wrapper = _this.currentDevice;
      if (_this.currentDevice === 'mobile' && _this.currentRow.hasClass('bwp-area-offcanvas')) {
        value_wrapper = 'mobile_offcanvas';
      }

      // Change the value.
      if (!current_value[value_wrapper]) {
        current_value[value_wrapper] = {};
      }
      if (!Array.isArray(current_value[value_wrapper][_this.currentColumnPos])) {
        current_value[value_wrapper][_this.currentColumnPos] = [];
      }
      current_value[value_wrapper][_this.currentColumnPos] = current_value[value_wrapper][_this.currentColumnPos].filter(function (item) {
        return item !== id;
      });

      // Update the value in the customizer field.
      _this.currentRowInput.val(JSON.stringify(current_value));

      // Trigger change in the customizer field.
      if (triggerChange) {
        // Desktop.
        _this.currentRowInput.trigger('change');

        // Mobile.
        _this.currentRowInput.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
      }
      _this.elementsPopupContent();
      _this.builderGridContent();
	  _this.elementsUpdateHeader();
    },
    elementsSortable: function elementsSortable() {
      var _this = this;
      $('.bwp-area').each(function () {
        $(this).sortable({
          placeholder: "bwp-element bwp-ui-state-highlight",
          connectWith: '.bwp-area',
          scroll: false,
          cancel: '.bwp-edit-column',
          change: function change(e, ui) {
            _this.currentComponent = $(ui.item[0]).find('.bwp-button').data('bwp-id');
            _this.currentRow = !$(ui.placeholder[0]).closest('.bwp-row').length ? $(ui.placeholder[0]).closest('.bwp-area-offcanvas') : $(ui.placeholder[0]).closest('.bwp-row');
            _this.currentRowInput = $('#_customize-input-louris_' + _this.currentBuilderType + '_row__' + ui.placeholder.closest('.bwp-area').data('bwp-row'));
            var order = [];
            ui.placeholder.closest('.bwp-area').find('.ui-sortable-placeholder').attr('data-bwp-id', _this.currentComponent);
            ui.placeholder.closest('.bwp-area').find('.bwp-element').each(function () {
              var cid = typeof $(this).find('.bwp-button').data('bwp-id') !== 'undefined' ? $(this).find('.bwp-button').data('bwp-id') : $(this).data('bwp-id');
              if (!$(this).hasClass('ui-sortable-helper')) {
                order.push(cid);
              }
            });

            // Save components order (from respective row)
            _this.componentsOrder = order;
          },
          update: function update(e, ui) {
            // When we use "connectWith" param this condition is needed 
            // to prevent the code being running twice because the 'update' event runs twice
            if (this === ui.item.parent()[0]) {
              var component_id = ui.item.find('> .bwp-button').data('bwp-id'),
                row = ui.item.closest('.bwp-area').data('bwp-row'),
                column = ui.item.closest('.bwp-area').index() - 1,
                prevRow = ui.sender !== null ? ui.sender.data('bwp-row') : null,
                prevColumn = ui.sender !== null ? ui.sender.index() - 1 : null;
              if (ui.sender === null) {
                // Add component based on global order "_this.componentsOrder"
                _this.elementsButtonAdd('', true);
                return false;
              }
              if (!ui.sender.hasClass('bwp-available-components')) {
                _this.currentRowInput = $('#_customize-input-louris_' + _this.currentBuilderType + '_row__' + prevRow);
              }
              _this.currentColumnPos = prevColumn;
              _this.elementsButtonRemove(component_id, true);
              if (!ui.sender.hasClass('bwp-available-components')) {
                _this.currentRowInput = $('#_customize-input-louris_' + _this.currentBuilderType + '_row__' + row);
              }
              _this.currentColumnPos = column;
              _this.elementsButtonAdd(component_id, true);
			  _this.elementsUpdateHeader();
            }
          }
        });
        $(this).disableSelection();
      });
    },
    builderGridContent: function builderGridContent() {
      var _this = this,
        fields = ['#_customize-input-louris_header_row__above_header_row', '#_customize-input-louris_header_row__main_header_row', '#_customize-input-louris_header_row__below_header_row', '#_customize-input-louris_header_row__toolbar_header_row', '#_customize-input-louris_header_row__mobile_offcanvas'],
        cprefix = 'hb';
      if (_this.builderGridContentFlag) {
        return false;
      }
      _this.builderGridContentFlag = true;
      setTimeout(function () {
        for (var _i4 = 0, _fields2 = fields; _i4 < _fields2.length; _i4++) {
          var field = _fields2[_i4];
          var value = _this.jsonDecode($(field).val());
          var current_row = '';

          // Detect row.
          if (field.indexOf('above_' + _this.currentBuilderType + '_row') !== -1) {
            current_row = 'above';
          }
          if (field.indexOf('main_' + _this.currentBuilderType + '_row') !== -1) {
            current_row = 'main';
          }
          if (field.indexOf('below_' + _this.currentBuilderType + '_row') !== -1) {
            current_row = 'below';
          }
          if (field.indexOf('toolbar_' + _this.currentBuilderType + '_row') !== -1) {
            current_row = 'toolbar';
          }
          if (field.indexOf('row__mobile_offcanvas') !== -1) {
            current_row = 'mobile_offcanvas';
          }

          // Empty columns.
          $('.bwp-area[data-bwp-row="' + current_row + '_' + _this.currentBuilderType + '_row"]').each(function () {
            $(this).remove();
          });

          // Desktop. 
          if (_this.currentDevice === 'desktop') {
            var column_id = 1;
            var _iterator10 = _createForOfIteratorHelper(value.desktop),
              _step10;
            try {
              for (_iterator10.s(); !(_step10 = _iterator10.n()).done;) {
                var columns = _step10.value;
                $('.bwp-' + _this.currentBuilderType + ' .bwp-' + current_row + '-row').append('<div class="bwp-area" data-bwp-row="' + current_row + '_' + _this.currentBuilderType + '_row"><a class="bwp-edit-column" href="#" onClick="event.stopPropagation(); wp.customize.section(\'louris_' + _this.currentBuilderType + '_row__' + current_row + '_' + _this.currentBuilderType + '_row_column' + column_id + '\').focus();"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="2" height="15" fill="#FFF"/><rect x="7" width="2" height="15" fill="#FFF"/><rect y="3" width="3" height="16" transform="rotate(-90 0 3)" fill="#FFF"/><rect y="15" width="2" height="16" transform="rotate(-90 0 15)" fill="#FFF"/><rect x="14" width="2" height="15" fill="#FFF"/></svg></a>');
                var column = $('.bwp-' + current_row + '-row').find('.bwp-area:last-child');
                if (columns.length) {
                  var _iterator11 = _createForOfIteratorHelper(columns),
                    _step11;
                  try {
                    for (_iterator11.s(); !(_step11 = _iterator11.n()).done;) {
                      var _element2 = _step11.value;
                      _element2 = _this.getElementData(_element2);
                      if (_typeof(_element2) !== 'object') {
                        continue;
                      }
                      column.append('<div class="bwp-element">' + '<a href="#" class="bwp-button" data-bwp-id="' + _element2.id + '" data-bwp-focus-section="louris_section_' + cprefix + '_component__' + _element2.id + '">' + '<span class="bwp-title-element">' + _element2.label + '</span>' + '<i class="bwp-edit-element dashicons dashicons-admin-generic"></i>' + '<i class="bwp-remove-element dashicons dashicons-no-alt"></i>' + '</a>' + '</div>');
                    }
                  } catch (err) {
                    _iterator11.e(err);
                  } finally {
                    _iterator11.f();
                  }
                }
                column_id++;
              }
            } catch (err) {
              _iterator10.e(err);
            } finally {
              _iterator10.f();
            }
          }

          // Mobile.
          if (_this.currentDevice === 'mobile') {
            var _column_id = 1;
            var _iterator12 = _createForOfIteratorHelper(value.mobile),
              _step12;
            try {
              for (_iterator12.s(); !(_step12 = _iterator12.n()).done;) {
                var _columns = _step12.value;
                $('.bwp-' + current_row + '-row').append('<div class="bwp-area" data-bwp-row="' + current_row + '_' + _this.currentBuilderType + '_row"><a class="bwp-edit-column" href="#" onClick="event.stopPropagation(); wp.customize.section(\'louris_' + _this.currentBuilderType + '_row__' + current_row + '_' + _this.currentBuilderType + '_row_column' + _column_id + '\').focus();"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="2" height="15" fill="#FFF"/><rect x="7" width="2" height="15" fill="#FFF"/><rect y="3" width="3" height="16" transform="rotate(-90 0 3)" fill="#FFF"/><rect y="15" width="2" height="16" transform="rotate(-90 0 15)" fill="#FFF"/><rect x="14" width="2" height="15" fill="#FFF"/></svg></a>');
                var _column = $('.bwp-' + current_row + '-row').find('.bwp-area:last-child');
                if (_columns.length) {
                  var _iterator14 = _createForOfIteratorHelper(_columns),
                    _step14;
                  try {
                    for (_iterator14.s(); !(_step14 = _iterator14.n()).done;) {
                      var _element3 = _step14.value;
                      _element3 = _this.getElementData(_element3);
                      if (_typeof(_element3) !== 'object') {
                        continue;
                      }
                      _column.append('<div class="bwp-element">' + '<a href="#" class="bwp-button" data-bwp-id="' + _element3.id + '" data-bwp-focus-section="louris_section_' + cprefix + '_component__' + _element3.id + '">' + '<span class="bwp-title-element">' + _element3.label + '</span>' + '<i class="bwp-edit-element dashicons dashicons-admin-generic"></i>' + '<i class="bwp-remove-element dashicons dashicons-no-alt"></i>' + '</a>' + '</div>');
                    }
                  } catch (err) {
                    _iterator14.e(err);
                  } finally {
                    _iterator14.f();
                  }
                }
                _column_id++;
              }

              // Mobile Off-Canvas.
            } catch (err) {
              _iterator12.e(err);
            } finally {
              _iterator12.f();
            }
            if (field.indexOf('mobile_offcanvas') !== -1) {
              $('.bwp-area-offcanvas').html('');
              if (value.mobile_offcanvas.length) {
                var elements = value.mobile_offcanvas[0];
                var _iterator13 = _createForOfIteratorHelper(elements),
                  _step13;
                try {
                  for (_iterator13.s(); !(_step13 = _iterator13.n()).done;) {
                    var element = _step13.value;
                    element = _this.getElementData(element);
                    if (_typeof(element) !== 'object') {
                      continue;
                    }
                    $('.bwp-area-offcanvas').append('<div class="bwp-element">' + '<a href="#" class="bwp-button" data-bwp-id="' + element.id + '" data-bwp-focus-section="louris_section_hb_component__' + element.id + '">' + '<span class="bwp-title-element">' + element.label + '</span>' + '<i class="bwp-edit-element dashicons dashicons-admin-generic"></i>' + '<i class="bwp-remove-element dashicons dashicons-no-alt"></i>' + '</a>' + '</div>');
                  }
                } catch (err) {
                  _iterator13.e(err);
                } finally {
                  _iterator13.f();
                }
              }
            }
          }
        }
        if (!_this.currentBuilder) {
          _this.builderGridContentFlag = false;
          return false;
        }
        if (_this.currentBuilder.hasClass('show') && !_this.currentBuilder.hasClass('show-bottom')) {
          $('.bwp').css('height', 0);
          _this.currentBuilder.css('height', _this.currentBuilder.find('.bwp-top').outerHeight() + 47);
        } else {
          _this.currentBuilder.css('height', 0);
        }
        _this.updateAvailableComponents();
        _this.elementsSortable();
        $(window).trigger('bwp.grid.ready');
        _this.builderGridContentFlag = false;
      }, _this.updateGridDelay);
    },
    getElementData: function getElementData(element) {
      var elements = [].concat(_toConsumableArray(louris_hb.components.desktop), _toConsumableArray(louris_hb.components.mobile));
      var _iterator15 = _createForOfIteratorHelper(elements),
        _step15;
      try {
        for (_iterator15.s(); !(_step15 = _iterator15.n()).done;) {
          var el = _step15.value;
          if (el.id === element) {
            return el;
          }
        }
      } catch (err) {
        _iterator15.e(err);
      } finally {
        _iterator15.f();
      }
      return '';
    },
    showHideBuilder: function showHideBuilder() {
      var self = this;
      var sections = [
        // Header
        'louris_section_hb_wrapper', 'louris_section_hb_presets', 'louris_section_hb_above_header_row',
        'louris_section_hb_main_header_row', 'louris_section_hb_below_header_row',
        'louris_section_hb_mobile_offcanvas', 'louris_section_hb_toolbar_header_row',
    
        // Components
        'louris_section_hb_component__logo', 'louris_section_hb_component__search_icon', 
        'louris_section_hb_component__social', 'louris_section_hb_component__menu', 
        'louris_section_hb_component__account_icon', 'louris_section_hb_component__shop_icon_text',
        'louris_section_hb_component__contact_info', 'louris_section_hb_component__button', 
        'louris_section_hb_component__html','louris_section_hb_component__shortcode', 
        'louris_section_hb_component__wishlist_icon', 'louris_section_hb_component__wishlist_icon_text',
        'louris_section_hb_component__mobile_offcanvas_menu', 'louris_section_hb_component__account_icon_text',
        'louris_section_hb_component__mobile_hamburger','louris_section_hb_component__cart_icon',
        'louris_section_hb_component__cart_icon_text', 'louris_section_hb_component__search_icon_text',
      ];
    

      // Append columns to the sections array.
      var rows = ['above', 'main', 'below', 'toolbar'];
      for (var _i5 = 0, _rows2 = rows; _i5 < _rows2.length; _i5++) {
        var row = _rows2[_i5];
        for (var i = 1; i <= 6; i++) {
          sections.push('louris_header_row__' + row + '_header_row_column' + i);
        }
      }
      sections.forEach(function (section) {
        if (typeof wp.customize.section(section) !== 'undefined') {
          wp.customize.section(section).expanded.bind(function (is_active) {
            self.currentBuilder = self.getCurrentBuilderByComponent(section);
            if (self.currentBuilder.hasClass('bwp-header')) {
              self.currentBuilderType = 'header';
            } else {
                self.currentBuilderType = null;
            }
            if (is_active) {
              $('body').addClass('bwp-active');
              self.currentBuilder.addClass('show');
              self.scrollToRespectiveBuilderArea();
            } else {
              $('body').removeClass('bwp-active');
              self.currentBuilder.removeClass('show');
            }
            setTimeout(function () {
              self.builderGridContent();

              // Update available components.
              if (section === 'louris_section_hb_wrapper') {
                self.updateAvailableComponents();
                setTimeout(function () {
                  $('.bwp-elements').removeClass('show');
                }, 200);
              }
            }, 100);
          });
        }
      });
    },
    scrollToRespectiveBuilderArea: function scrollToRespectiveBuilderArea() {
      var _this = this,
        iframe = document.querySelector('#customize-preview > iframe'),
        iframeHTMLTag = iframe ? iframe.contentWindow.document.getElementsByTagName('html')[0] : null,
        scrollTo = _this.currentBuilderType === 'header' ? 0 : 99999;
      if (iframeHTMLTag === null) {
        return false;
      }
      $(iframeHTMLTag).animate({
        scrollTop: scrollTo
      }, 'fast');
    },
    getCurrentBuilderByComponent: function getCurrentBuilderByComponent(component) {
      if (component.indexOf('_hb_') !== -1 || component.indexOf('_header_') !== -1) {
        return $('.bwp-header');
      }
      return false;
    },
    showHideBuilderTop: function showHideBuilderTop() {
      var self = this;
      $('.bwp-bottom-display').on('click', function (e) {
        e.preventDefault();
        $('body').toggleClass('bwp-active-bottom');
        $(this).toggleClass('show');
        $('.bwp-top').toggleClass('show');
        $('.bwp').toggleClass('show-bottom');
        self.builderGridContent();
      });
    },
    builderCustomColumns: function builderCustomColumns() {
      var _this = this,
        options = ['louris_header_row__above_header_row_columns', 'louris_header_row__main_header_row_columns', 'louris_header_row__below_header_row_columns', 'louris_header_row__toolbar_header_row_columns'];
      options.forEach(function (optionID) {
        if (typeof wp.customize.control(optionID) !== 'undefined') {
          var devices = optionID.indexOf('header') !== -1 ? ['desktop', 'tablet'] : ['desktop'];
          var _loop4 = function _loop4() {
            var device = _devices[_i6];
            var deviceSelector = optionID.indexOf('header') !== -1 ? '_' + device : '';
            wp.customize(optionID + deviceSelector, function (option) {
              option.bind(function (to) {
                var rows = ['above', 'main', 'below', 'toolbar'],
                  rowSelector = '',
                  $rowInput = '';
                for (var _i7 = 0, _rows3 = rows; _i7 < _rows3.length; _i7++) {
                  var row = _rows3[_i7];
                  var rowOptionID = 'louris_' + _this.currentBuilderType + '_row__' + row + '_' + _this.currentBuilderType,
                    rowInputSelector = '#_customize-input-louris_' + _this.currentBuilderType + '_row__' + row + '_' + _this.currentBuilderType + '_row';
                  if (optionID.indexOf(rowOptionID) !== -1) {
                    rowSelector = 'bwp-' + row + '-row';
                    $rowInput = $(rowInputSelector);
                    _this.currentRow = row;
                  }
                }
                if (rowSelector === '' || $rowInput === '') {
                  return false;
                }

                // Update builder row columns class.
                _this.addBuilderRowColumnsClass(device, rowSelector, to);

                // Update row input value.
                var current_value = _this.jsonDecode($rowInput.val());

                // Add column.
                if (to < current_value[_this.currentDevice].length) {
                  while (current_value[_this.currentDevice].length > to) {
                    current_value[_this.currentDevice].pop();
                  }

                  // Remove column.
                } else if (to > current_value[_this.currentDevice].length) {
                  while (current_value[_this.currentDevice].length < to) {
                    current_value[_this.currentDevice].push([]);
                  }
                }

                // Update the value in the customizer field.
                $rowInput.val(JSON.stringify(current_value));

                // Update 'Available Columns' area.
                _this.updateAvailableColumnsArea(device, to);

                // Trigger change in the customizer field (desktop).
                $rowInput.trigger('change');

                // Trigger change in the customizer field (mobile).
                if (_this.currentBuilderType === 'header' && _this.currentDevice === 'mobile') {
                  $rowInput.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
                }

                // Update grid.
                _this.builderGridContent();
              });
            });
          };
          for (var _i6 = 0, _devices = devices; _i6 < _devices.length; _i6++) {
            _loop4();
          }
        }
      });

      // Main purpose of the below code is update 'Columns Layout' options on the first load.
      var areas = ['header'],
        rows = ['above', 'main', 'below', 'toolbar'];
      for (var _i8 = 0, _areas2 = areas; _i8 < _areas2.length; _i8++) {
        var area = _areas2[_i8];
        var prefix = area === 'header' ? 'hb' : 'fb';
        var _iterator16 = _createForOfIteratorHelper(rows),
          _step16;
        try {
          var _loop5 = function _loop5() {
            var row = _step16.value;
            var sectionID = 'louris_section_' + prefix + '_' + row + '_' + area + '_row';
            if (typeof wp.customize.section(sectionID) !== 'undefined') {
              wp.customize.section(sectionID).expanded.bind(function (is_active) {
                if (is_active) {
                  if (sectionID.indexOf('header') !== -1) {
                    _this.currentBuilderType = 'header';
                  }
                  var devices = _this.currentBuilderType === 'header' ? ['desktop', 'tablet'] : ['desktop'];
                  var _loop6 = function _loop6() {
                    var device = _devices2[_i9];
                    setTimeout(function () {
                      var rowSelector = 'bwp-' + row + '-row',
                        columnsOptionID = 'louris_' + _this.currentBuilderType + '_row__' + row + '_' + _this.currentBuilderType + '_row_columns_' + device;
                      _this.currentRow = row;
                      _this.currentRowInput = $('#_customize-input-louris_' + _this.currentBuilderType + '_row__' + row + '_' + _this.currentBuilderType + '_row');

                      // Update builder row columns class.
                      _this.addBuilderRowColumnsClass(device, rowSelector, wp.customize(columnsOptionID).get());

                      // Update 'Available Columns' area.
                      _this.updateAvailableColumnsArea(device, wp.customize(columnsOptionID).get());
                    }, 50);
                  };
                  for (var _i9 = 0, _devices2 = devices; _i9 < _devices2.length; _i9++) {
                    _loop6();
                  }
                }
              });
            }
          };
          for (_iterator16.s(); !(_step16 = _iterator16.n()).done;) {
            _loop5();
          }
        } catch (err) {
          _iterator16.e(err);
        } finally {
          _iterator16.f();
        }
      }
    },
    addBuilderRowColumnsClass: function addBuilderRowColumnsClass(device, rowSelector, to) {
      var _this = this;
      if (device === 'tablet') {
        device = 'mobile';
      }

      // Remove all possible columns class.
      for (var i = 1; i <= 6; i++) {
        $('.bwp-' + _this.currentBuilderType + ' .bwp-' + device + ' .bwp-row.' + rowSelector).removeClass('bwp-row-' + i + '-columns');
      }

      // Add new columns class.
      $('.bwp-' + _this.currentBuilderType + ' .bwp-' + device + ' .bwp-row.' + rowSelector).addClass('bwp-row-' + to + '-columns');
    },
    builderColumnsLayout: function builderColumnsLayout() {
      var _this = this,
        options = ['louris_header_row__above_header_row_columns_layout', 'louris_header_row__main_header_row_columns_layout', 'louris_header_row__below_header_row_columns_layout', 'louris_header_row__toolbar_header_row_columns_layout'];
      options.forEach(function (optionID) {
        if (typeof wp.customize.control(optionID) !== 'undefined') {
          var devices = optionID.indexOf('header') !== -1 ? ['desktop', 'tablet'] : ['desktop'];
          var _loop7 = function _loop7() {
            var device = _devices3[_i10];
            var deviceSelector = optionID.indexOf('header') !== -1 ? '_' + device : '';
            wp.customize(optionID + deviceSelector, function (option) {
              option.bind(function (to) {
                var current_row = 'above';
                if (optionID.indexOf('main') !== -1) {
                  current_row = 'main';
                } else if (optionID.indexOf('below') !== -1) {
                  current_row = 'below';
                } else if (optionID.indexOf('toolbar') !== -1) {
                  current_row = 'toolbar';
                }

                // Convert 'tablet' to 'mobile' because html selectors are 'mobile' and not 'tablet'.
                if (device === 'tablet') {
                  device = 'mobile';
                }
                _this.currentRowInput = $('#_customize-input-louris_' + _this.currentBuilderType + '_row__' + current_row + '_' + _this.currentBuilderType + '_row');

                // Trigger change in the customizer field to run the selective refresh on the respective row.
                var inputValue = _this.currentRowInput.val();
                _this.currentRowInput.val('').trigger('change');
                _this.currentRowInput.val(inputValue).trigger('change');

                // Trigger change on mobile row field.
                if (_this.currentBuilderType === 'header' && _this.currentDevice === 'mobile') {
                  _this.currentRowInput.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
                }
              });
            });
          };
          for (var _i10 = 0, _devices3 = devices; _i10 < _devices3.length; _i10++) {
            _loop7();
          }
        }
      });
    },
    updateAvailableColumnsArea: function updateAvailableColumnsArea(device, colsNumber) {
      var _this = this,
        rowSection = _this.currentRowInput.closest('.control-section'),
        avCompsItems = rowSection.find('.bwp-available-columns.bwp-available-columns-' + device + ' .bwp-available-columns-item');
      avCompsItems.addClass('hide');
      for (var i = 1; i <= colsNumber; i++) {
        avCompsItems.eq(i - 1).removeClass('hide');
      }
    },
    extraNavigation: function extraNavigation() {
      var _this = this;
      wp.customize.section('louris_section_hb_mobile_offcanvas').expanded.bind(function (is_active) {
        if (!is_active) {
          return false;
        }
      });
    },
    headerPresets: function headerPresets() {
      var _this = this;
      wp.customize('louris_section_hb_presets__header_preset_layout', function (option) {
        option.bind(function (to) {
			_this.updateHeaderPreset(to);
        });
      });
    },
    updateHeaderPreset: function updateHeaderPreset(preset) {
      var _this = this,
        $above_row = $('#_customize-input-louris_header_row__above_header_row'),
        $main_row = $('#_customize-input-louris_header_row__main_header_row'),
        $below_row = $('#_customize-input-louris_header_row__below_header_row'),
        $header_layout = $('#_customize-input-louris_section_hb_presets__content_'+preset),
        $header_json = JSON.parse($header_layout.val()),
        $above_row_json = $header_json.above_header_row,
        $main_row_json = $header_json.main_header_row,
        $below_row_json = $header_json.below_header_row;
        delete $above_row_json.ID;
        delete $main_row_json.ID;
        delete $below_row_json.ID;
        var $above_row_val = JSON.stringify($above_row_json),
            $main_row_val = JSON.stringify($main_row_json),
            $below_row_val = JSON.stringify($below_row_json);
		
      // Set row settings and trigger change.
      $above_row.val($above_row_val).trigger('change');
      $main_row.val($main_row_val).trigger('change');
      $below_row.val($below_row_val).trigger('change');
      // // Trigger change on mobile row field.
      $above_row.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
      $main_row.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
      $below_row.closest('.customize-control').next().find('input').val(Math.random()).trigger('change');
      _this.builderGridContent();
    }
  };
  $(document).ready(function () {
    bwp_hb.init();
  });
})(jQuery);