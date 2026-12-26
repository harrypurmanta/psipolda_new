/**
 * Unified Bootstrap 5.3 + AdminLTE v4 UI & Legacy Plugin Compatibility Bridge
 * Bagian Psikologi Biro SDM Polda Sumatera Selatan
 */
(function (window, document, $) {
  'use strict';

  function initSelect2(root) {
    if ($ && $.fn && $.fn.select2) {
      var origSelect2 = $.fn.select2;
      if (!origSelect2._psiPatched) {
        var wrapped = function (opts) {
          if (opts && typeof opts === 'object' && opts.theme === 'bootstrap4') {
            opts.theme = 'bootstrap-5';
          }
          return origSelect2.apply(this, arguments);
        };
        $.extend(wrapped, origSelect2);
        wrapped._psiPatched = true;
        $.fn.select2 = wrapped;
      }
      $(root || document).find('.select2, .select2bs4').each(function () {
        var $el = $(this);
        if (!$el.hasClass('select2-hidden-accessible')) {
          var $modalParent = $el.closest('.modal');
          $el.select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: $modalParent.length ? $modalParent : $(document.body)
          });
        }
      });
    }
  }

  // Ensure jQuery $(el).modal('show'|'hide'|'toggle') always delegates cleanly to Bootstrap 5 Modal
  if ($ && window.bootstrap && window.bootstrap.Modal) {
    $.fn.modal = function (action) {
      return this.each(function () {
        var instance = window.bootstrap.Modal.getOrCreateInstance(this);
        if (action === 'show') {
          instance.show();
        } else if (action === 'hide') {
          instance.hide();
        } else if (action === 'toggle') {
          instance.toggle();
        } else if (typeof action === 'object' || action === undefined) {
          instance.show();
        }
      });
    };
  }

  // Safe no-op shim for legacy iCheck calls so inline scripts never crash
  if ($ && $.fn && !$.fn.iCheck) {
    $.fn.iCheck = function () {
      return this;
    };
  }

  function openLightboxForElement(el) {
    if (!window.bootstrap || !el) return;
    var imgUrl = el.getAttribute('href') || el.getAttribute('data-remote');
    if (!imgUrl) return;
    var lbModal = document.getElementById('psiLightboxModal');
    if (!lbModal) {
      lbModal = document.createElement('div');
      lbModal.id = 'psiLightboxModal';
      lbModal.className = 'modal fade';
      lbModal.tabIndex = -1;
      lbModal.innerHTML =
        '<div class="modal-dialog modal-dialog-centered modal-lg">' +
          '<div class="modal-content bg-dark text-white border-0 shadow-lg">' +
            '<div class="modal-header border-secondary py-2">' +
              '<h6 class="modal-title" id="psiLightboxTitle">Pratinjau Gambar</h6>' +
              '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>' +
            '</div>' +
            '<div class="modal-body text-center p-3">' +
              '<img id="psiLightboxImg" src="" alt="Preview" class="img-fluid rounded" style="max-height:80vh;">' +
            '</div>' +
          '</div>' +
        '</div>';
      document.body.appendChild(lbModal);
    }
    var title = el.getAttribute('data-title') || 'Pratinjau Gambar';
    document.getElementById('psiLightboxTitle').textContent = title;
    document.getElementById('psiLightboxImg').src = imgUrl;
    window.bootstrap.Modal.getOrCreateInstance(lbModal).show();
  }

  if ($ && $.fn) {
    $.fn.ekkoLightbox = function () {
      return this.each(function () {
        openLightboxForElement(this);
      });
    };
  }

  // Delegated handlers for dynamically injected HTML using Bootstrap 3/4 data-* attributes or [data-toggle="lightbox"]
  document.addEventListener('click', function (e) {
    if (!window.bootstrap) return;

    // 1. Dynamic [data-dismiss="modal"] support
    var dismissBtn = e.target.closest('[data-dismiss="modal"]');
    if (dismissBtn && !dismissBtn.hasAttribute('data-bs-dismiss')) {
      var parentModal = dismissBtn.closest('.modal');
      if (parentModal) {
        e.preventDefault();
        window.bootstrap.Modal.getOrCreateInstance(parentModal).hide();
        return;
      }
    }

    // 2. Dynamic [data-toggle="modal"] support
    var modalTrigger = e.target.closest('[data-toggle="modal"]');
    if (modalTrigger && !modalTrigger.hasAttribute('data-bs-toggle')) {
      var targetSel = modalTrigger.getAttribute('data-target') || modalTrigger.getAttribute('href');
      if (targetSel && targetSel.charAt(0) === '#') {
        var modalEl = document.querySelector(targetSel);
        if (modalEl) {
          e.preventDefault();
          window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
          return;
        }
      }
    }

    // 3. Dynamic [data-toggle="tab"] / [data-toggle="pill"] support
    var tabTrigger = e.target.closest('[data-toggle="tab"], [data-toggle="pill"]');
    if (tabTrigger && !tabTrigger.hasAttribute('data-bs-toggle')) {
      var tabHref = tabTrigger.getAttribute('href') || tabTrigger.getAttribute('data-target');
      if (tabHref && tabHref.charAt(0) === '#') {
        e.preventDefault();
        if (!tabTrigger.hasAttribute('data-bs-target')) {
          tabTrigger.setAttribute('data-bs-target', tabHref);
        }
        window.bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
        return;
      }
    }

    // 4. Built-in Bootstrap 5 Lightbox replacing BS4 ekko-lightbox for exam images ([data-toggle="lightbox"] / [data-bs-toggle="lightbox"])
    var lbTrigger = e.target.closest('[data-toggle="lightbox"], [data-bs-toggle="lightbox"]');
    if (lbTrigger) {
      var imgUrl = lbTrigger.getAttribute('href') || lbTrigger.getAttribute('data-remote');
      if (imgUrl) {
        e.preventDefault();
        var lbModal = document.getElementById('psiLightboxModal');
        if (!lbModal) {
          lbModal = document.createElement('div');
          lbModal.id = 'psiLightboxModal';
          lbModal.className = 'modal fade';
          lbModal.tabIndex = -1;
          lbModal.innerHTML =
            '<div class="modal-dialog modal-dialog-centered modal-lg">' +
              '<div class="modal-content bg-dark text-white border-0 shadow-lg">' +
                '<div class="modal-header border-secondary py-2">' +
                  '<h6 class="modal-title" id="psiLightboxTitle">Pratinjau Gambar</h6>' +
                  '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>' +
                '</div>' +
                '<div class="modal-body text-center p-3">' +
                  '<img id="psiLightboxImg" src="" alt="Preview" class="img-fluid rounded" style="max-height:80vh;">' +
                '</div>' +
              '</div>' +
            '</div>';
          document.body.appendChild(lbModal);
        }
        var title = lbTrigger.getAttribute('data-title') || 'Pratinjau Gambar';
        document.getElementById('psiLightboxTitle').textContent = title;
        document.getElementById('psiLightboxImg').src = imgUrl;
        window.bootstrap.Modal.getOrCreateInstance(lbModal).show();
      }
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    initSelect2(document);
  });

  // Re-init Select2 inside Bootstrap 5 modals after AJAX content loads
  document.addEventListener('shown.bs.modal', function (e) {
    initSelect2(e.target);
  });
})(window, document, window.jQuery);
