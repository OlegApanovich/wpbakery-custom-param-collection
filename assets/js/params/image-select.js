(() => {
  // Script can be loaded several times (once per param prefix), bind handler only once.
  if (window.wcpImageSelectInitialized) return;
  window.wcpImageSelectInitialized = true;

  // Delegated handler also covers params inside param_group and newly opened edit panels.
  jQuery(document).on('click', '.wcp-image-select .wcp-image-select-item', function () {
    const $item = jQuery(this);
    const $wrapper = $item.closest('.wcp-image-select');
    const $input = $wrapper.find('.wcp-image-select-input').first();
    const allowedUnselect = '1' === String($wrapper.data('allowed-unselect'));

    if ($item.hasClass('wcp-active')) {
      if (!allowedUnselect) return;

      $item.removeClass('wcp-active');
      $input.val('').trigger('change');
      return;
    }

    $item.addClass('wcp-active').siblings().removeClass('wcp-active');
    $input.val($item.data('value')).trigger('change');
  });
})();
