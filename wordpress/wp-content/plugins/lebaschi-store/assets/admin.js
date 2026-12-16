/* Native WordPress media library for each WooCommerce color gallery. */
(function ($) {
  'use strict';
  function field(editor) { return document.getElementById(editor.dataset.field); }
  function ids(input) { return (input.value || '').split(',').map(Number).filter(id => Number.isInteger(id) && id > 0); }
  function preview(editor) {
    const input = field(editor);
    if (!input) return;
    const target = editor.querySelector('.lc-gallery-preview');
    target.replaceChildren();
    ids(input).forEach(id => {
      const image = document.createElement('img');
      image.width = 64;
      image.height = 80;
      image.style.objectFit = 'cover';
      image.alt = 'عکس انتخاب‌شده با شناسهٔ ' + id;
      target.append(image);
      const attachment = wp.media.attachment(id);
      function render() {
        const sizes = attachment.get('sizes') || {};
        image.src = sizes.thumbnail ? sizes.thumbnail.url : attachment.get('url');
      }
      if (attachment.get('url')) render();
      else attachment.fetch().done(render).fail(() => image.remove());
    });
  }
  function initialize() {
    document.querySelectorAll('.lc-gallery-editor').forEach(preview);
  }
  $(document).on('click', '.lc-gallery-pick', function () {
    const editor = this.closest('.lc-gallery-editor');
    const input = field(editor);
    if (!input) return;
    const frame = wp.media({title: 'عکس‌های همین رنگ را انتخاب کنید', button: {text: 'استفاده در گالری این رنگ'}, library: {type: 'image'}, multiple: 'add'});
    frame.on('open', function () {
      const selection = frame.state().get('selection');
      ids(input).forEach(id => selection.add(wp.media.attachment(id)));
    });
    frame.on('select', function () {
      input.value = frame.state().get('selection').map(attachment => attachment.id).join(',');
      $(input).trigger('change');
      preview(editor);
    });
    frame.open();
  });
  $(document).on('click', '.lc-gallery-clear', function () {
    const editor = this.closest('.lc-gallery-editor');
    const input = field(editor);
    if (!input) return;
    input.value = '';
    $(input).trigger('change');
    preview(editor);
  });
  $(document).on('change', 'input[name^="_lc_gallery_ids["]', function () {
    const input = this;
    document.querySelectorAll('.lc-gallery-editor').forEach(editor => {
      if (editor.dataset.field === input.id) preview(editor);
    });
  });
  $(document).on('woocommerce_variations_loaded woocommerce_variations_added', initialize);
  $(initialize);
})(jQuery);
