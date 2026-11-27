(function (window, document) {
  'use strict';

  if (window.tthtcdInitImageCrop) return;

  var modalHtml =
    '<div class="modal fade" id="tthtcdCropModal" tabindex="-1" role="dialog" aria-hidden="true">' +
    '  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">' +
    '    <div class="modal-content">' +
    '      <div class="modal-header">' +
    '        <h5 class="modal-title">Cắt ảnh đúng tỷ lệ</h5>' +
    '        <button type="button" class="close" data-dismiss="modal" aria-label="Đóng"><span aria-hidden="true">&times;</span></button>' +
    '      </div>' +
    '      <div class="modal-body">' +
    '        <p class="small text-muted mb-2" id="tthtcdCropHint"></p>' +
    '        <div class="tthtcd-crop-stage"><img id="tthtcdCropImage" alt="Crop"></div>' +
    '      </div>' +
    '      <div class="modal-footer">' +
    '        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Hủy</button>' +
    '        <button type="button" class="btn btn-primary" id="tthtcdCropApply">Dùng ảnh đã cắt</button>' +
    '      </div>' +
    '    </div>' +
    '  </div>' +
    '</div>';

  var cropper = null;
  var activeField = null;
  var objectUrl = null;
  var applied = false;
  var modalReady = false;

  function ensureModal() {
    if (!document.getElementById('tthtcdCropModal')) {
      document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
    return window.jQuery('#tthtcdCropModal');
  }

  function parseAspect(raw) {
    if (!raw) return NaN;
    if (String(raw).indexOf('/') >= 0) {
      var parts = String(raw).split('/');
      var a = parseFloat(parts[0]);
      var b = parseFloat(parts[1]);
      return a > 0 && b > 0 ? a / b : NaN;
    }
    return parseFloat(raw);
  }

  function destroyCropper() {
    if (cropper) {
      cropper.destroy();
      cropper = null;
    }
    if (objectUrl) {
      URL.revokeObjectURL(objectUrl);
      objectUrl = null;
    }
  }

  function bindField(field) {
    var input = field.querySelector('.image-crop-field__input');
    if (!input || input.dataset.cropBound === '1') return;
    input.dataset.cropBound = '1';

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) return;
      if (!file.type || file.type.indexOf('image/') !== 0) return;

      activeField = field;
      applied = false;
      destroyCropper();
      objectUrl = URL.createObjectURL(file);

      var $modal = ensureModal();
      var img = document.getElementById('tthtcdCropImage');
      var hint = document.getElementById('tthtcdCropHint');
      var w = parseInt(field.getAttribute('data-width') || '800', 10);
      var h = parseInt(field.getAttribute('data-height') || '450', 10);
      var aspect = parseAspect(field.getAttribute('data-aspect'));
      if (!aspect || isNaN(aspect)) aspect = w / h;

      hint.textContent = 'Kéo khung cắt · xuất ra ' + w + '×' + h + ' px (tỷ lệ ' + (field.getAttribute('data-aspect') || w + '/' + h) + ')';
      img.onload = function () {
        if (typeof window.Cropper === 'undefined') {
          alert('Không tải được thư viện cắt ảnh.');
          return;
        }
        cropper = new window.Cropper(img, {
          aspectRatio: aspect,
          viewMode: 1,
          autoCropArea: 1,
          movable: true,
          zoomable: true,
          scalable: false,
          rotatable: false,
          responsive: true,
          background: false,
        });
      };
      img.src = objectUrl;
      $modal.modal('show');
    });
  }

  function applyCrop() {
    if (!cropper || !activeField) return;
    var input = activeField.querySelector('.image-crop-field__input');
    var previewWrap = activeField.querySelector('.image-crop-field__preview-wrap');
    var preview = activeField.querySelector('.image-crop-field__preview');
    var meta = activeField.querySelector('.image-crop-field__meta');
    var w = parseInt(activeField.getAttribute('data-width') || '800', 10);
    var h = parseInt(activeField.getAttribute('data-height') || '450', 10);
    var canvas = cropper.getCroppedCanvas({
      width: w,
      height: h,
      imageSmoothingEnabled: true,
      imageSmoothingQuality: 'high',
    });
    if (!canvas) return;

    canvas.toBlob(function (blob) {
      if (!blob) return;
      var base = (input.files[0] && input.files[0].name) || 'image.jpg';
      var name = base.replace(/\.[^.]+$/, '') + '-crop.jpg';
      var file = new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() });
      var dt = new DataTransfer();
      dt.items.add(file);
      input.files = dt.files;
      applied = true;

      if (preview) {
        preview.src = URL.createObjectURL(blob);
      }
      if (previewWrap) previewWrap.classList.remove('d-none');
      if (meta) meta.textContent = 'Đã cắt ' + w + '×' + h + ' · ' + name;

      window.jQuery('#tthtcdCropModal').modal('hide');
    }, 'image/jpeg', 0.9);
  }

  window.tthtcdInitImageCrop = function (root) {
    var scope = root || document;
    scope.querySelectorAll('[data-image-crop]').forEach(bindField);
  };

  document.addEventListener('DOMContentLoaded', function () {
    window.tthtcdInitImageCrop();
    if (modalReady) return;
    modalReady = true;

    var $modal = ensureModal();
    $modal.on('hidden.bs.modal', function () {
      var field = activeField;
      var wasApplied = applied;
      destroyCropper();
      var img = document.getElementById('tthtcdCropImage');
      if (img) {
        img.onload = null;
        img.removeAttribute('src');
      }
      if (field && !wasApplied) {
        var input = field.querySelector('.image-crop-field__input');
        if (input) input.value = '';
      }
      activeField = null;
      applied = false;
    });

    document.addEventListener('click', function (e) {
      if (e.target && e.target.id === 'tthtcdCropApply') {
        e.preventDefault();
        applyCrop();
      }
    });
  });
})(window, document);
