/*!
 * Bagian Psikologi Biro SDM Polda Sumsel — Unified AdminLTE v4 + Bootstrap 5 Runtime Bridge
 * Ensures jQuery modal/tab/collapse/dropdown calls, dynamic AJAX attributes, Select2 BS5,
 * and image lightboxes work seamlessly across all Admin and Participant modules.
 */
(function (window, document) {
  'use strict';

  function upgradeLegacyBootstrapAttrs(root) {
    if (!root || !root.querySelectorAll) return;

    // data-toggle -> data-bs-toggle
    var toggles = root.querySelectorAll('[data-toggle]:not([data-bs-toggle])');
    for (var i = 0; i < toggles.length; i++) {
      var el = toggles[i];
      var val = el.getAttribute('data-toggle');
      if (val && val !== 'lightbox') {
        el.setAttribute('data-bs-toggle', val);
      }
    }

    // data-target -> data-bs-target
    var targets = root.querySelectorAll('[data-target]:not([data-bs-target])');
    for (var j = 0; j < targets.length; j++) {
      targets[j].setAttribute('data-bs-target', targets[j].getAttribute('data-target'));
    }

    // data-dismiss -> data-bs-dismiss
    var dismisses = root.querySelectorAll('[data-dismiss]:not([data-bs-dismiss])');
    for (var k = 0; k < dismisses.length; k++) {
      dismisses[k].setAttribute('data-bs-dismiss', dismisses[k].getAttribute('data-dismiss'));
    }

    // Legacy BS4 modal close button (<button class="close" data-dismiss="modal"><span>&times;</span></button>)
    var legacyCloses = root.querySelectorAll('button.close[data-bs-dismiss="modal"], button.close[data-dismiss="modal"]');
    for (var c = 0; c < legacyCloses.length; c++) {
      if (!legacyCloses[c].classList.contains('btn-close')) {
        legacyCloses[c].classList.add('btn-close');
        legacyCloses[c].innerHTML = '';
      }
    }
  }

  function installJQueryBridges($) {
    if (!$ || !window.bootstrap) return;

    // Guarantee $(el).modal('show'|'hide'|'toggle'|options) works consistently
    $.fn.modal = function (config) {
      return this.each(function () {
        var instance = window.bootstrap.Modal.getOrCreateInstance(this, typeof config === 'object' ? config : undefined);
        if (typeof config === 'string') {
          if (typeof instance[config] === 'function') {
            instance[config]();
          }
        } else {
          instance.show();
        }
      });
    };

    // Guarantee $(el).tab('show') works consistently
    $.fn.tab = function (config) {
      return this.each(function () {
        var instance = window.bootstrap.Tab.getOrCreateInstance(this);
        if (config === 'show' || config === undefined) {
          instance.show();
        }
      });
    };

    // No-op shim for legacy iCheck calls so old scripts never crash
    if (typeof $.fn.iCheck !== 'function') {
      $.fn.iCheck = function () {
        return this;
      };
    }
  }

  function installLightboxHandler() {
    document.addEventListener('click', function (e) {
      var trigger = e.target.closest('[data-toggle="lightbox"], [data-bs-toggle="lightbox"]');
      if (!trigger) return;
      var src = trigger.getAttribute('href') || trigger.getAttribute('data-remote') || (trigger.querySelector('img') && trigger.querySelector('img').src);
      if (!src) return;
      e.preventDefault();

      var modalEl = document.getElementById('psiLightboxModal');
      if (!modalEl) {
        modalEl = document.createElement('div');
        modalEl.id = 'psiLightboxModal';
        modalEl.className = 'modal fade';
        modalEl.tabIndex = -1;
        modalEl.innerHTML =
          '<div class="modal-dialog modal-dialog-centered modal-xl">' +
            '<div class="modal-content bg-dark text-white border-0 shadow-lg">' +
              '<div class="modal-header border-0 pb-0">' +
                '<h6 class="modal-title" id="psiLightboxTitle">Pratinjau Gambar</h6>' +
                '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>' +
              '</div>' +
              '<div class="modal-body text-center p-3">' +
                '<img id="psiLightboxImg" src="" alt="Preview" class="img-fluid rounded" style="max-height:82vh;">' +
              '</div>' +
            '</div>' +
          '</div>';
        document.body.appendChild(modalEl);
      }

      var title = trigger.getAttribute('data-title') || 'Pratinjau Gambar';
      document.getElementById('psiLightboxTitle').textContent = title;
      document.getElementById('psiLightboxImg').src = src;
      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    });
  }

  function initSelect2BS5($) {
    if ($ && $.fn && $.fn.select2) {
      $.fn.select2.defaults.set('theme', 'bootstrap-5');
      $('.select2').each(function () {
        var $el = $(this);
        var $modalParent = $el.closest('.modal');
        $el.select2({
          theme: 'bootstrap-5',
          dropdownParent: $modalParent.length ? $modalParent : undefined
        });
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    upgradeLegacyBootstrapAttrs(document.body);
    installJQueryBridges(window.jQuery);
    installLightboxHandler();
    initSelect2BS5(window.jQuery);

    // Watch AJAX-injected modals & tables for legacy data-dismiss / data-toggle attributes
    if (window.MutationObserver && document.body) {
      var observer = new MutationObserver(function (mutations) {
        for (var i = 0; i < mutations.length; i++) {
          var added = mutations[i].addedNodes;
          for (var j = 0; j < added.length; j++) {
            if (added[j].nodeType === 1) {
              upgradeLegacyBootstrapAttrs(added[j]);
            }
          }
        }
      });
      observer.observe(document.body, { childList: true, subtree: true });
    }
  });
})(window, document);
