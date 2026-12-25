(() => {
  // Script can be loaded several times (once per param prefix), bind handler only once.
  if (window.wcpImageSelectInitialized) return;
  window.wcpImageSelectInitialized = true;

  // Delegated handler also covers params inside param_group and newly opened edit panels.
  jQuery(document).on('click', '.wcp-image-select .wcp-image-select-item', function () {
    const $item = jQuery(this);
    const $wrapper = $item.closest('.wcp-image-select');
    const $input = $wrapper.find('.wcp-image-select-input').first();

    // Click on the active option unselects it.
    if ($item.hasClass('wcp-active')) {
      $item.removeClass('wcp-active');
      $input.val('').trigger('change');
      return;
    }

    $item.addClass('wcp-active').siblings().removeClass('wcp-active');
    $input.val($item.data('value')).trigger('change');
  });

  // Image preview on hover, enabled per option by its 'preview' key: URL of image to show (data-preview, e.g. animated).
  // Option image is shown instead when preview image fails to load.
  // Preview box lives in body so the edit panel scroll container can't clip it.
  const OFFSET = 10;
  // Delay before showing preview, so it doesn't pop up while moving across tiles or selecting.
  const SHOW_DELAY = 600;
  let $preview = null;
  let showTimer = null;
  // Tile the preview is shown or about to be shown for.
  let $current = null;

  // Tile is still in the page and visible, e.g. edit panel wasn't closed meanwhile.
  const isOnPage = ($item) => $item[0].isConnected && $item[0].offsetParent !== null;

  const getPreview = () => {
    if (!$preview) {
      $preview = jQuery('<div id="wcp-image-select-preview"><img alt=""></div>').appendTo('body');
    }

    return $preview;
  };

  const positionPreview = ($item) => {
    if ($item !== $current || !isOnPage($item)) {
      hidePreview();
      return;
    }

    const $box = getPreview();
    const rect = $item[0].getBoundingClientRect();
    const boxWidth = $box.outerWidth();
    const boxHeight = $box.outerHeight();
    const viewportWidth = document.documentElement.clientWidth;

    // Above the tile when it fits, otherwise below.
    let top = rect.top - boxHeight - OFFSET;
    if (top < OFFSET) {
      top = rect.bottom + OFFSET;
    }

    let left = rect.left + (rect.width - boxWidth) / 2;
    left = Math.max(OFFSET, Math.min(left, viewportWidth - boxWidth - OFFSET));

    $box.css({ top, left }).addClass('wcp-visible');
  };

  const hidePreview = () => {
    clearTimeout(showTimer);
    showTimer = null;
    $current = null;
    if ($preview) {
      $preview.removeClass('wcp-visible').find('img').off('load error');
    }
  };

  const showPreview = ($item) => {
    const tileSrc = $item.find('img').attr('src');
    const src = $item.attr('data-preview');
    if (!src || $item !== $current || !isOnPage($item)) {
      hidePreview();
      return;
    }

    const $box = getPreview();
    const $img = $box.find('img');

    // Show and position once the image size is known.
    $img.off('load error').on('load', () => positionPreview($item));
    if (tileSrc && src !== tileSrc) {
      $img.one('error', () => $img.attr('src', tileSrc));
    }
    $img.attr('src', src);

    if ($img[0].complete) {
      positionPreview($item);
    }
  };

  jQuery(document).on('mouseenter', '.wcp-image-select .wcp-image-select-item[data-preview]', function () {
    const $item = jQuery(this);
    hidePreview();
    $current = $item;
    showTimer = setTimeout(() => showPreview($item), SHOW_DELAY);
  });

  jQuery(document).on('mouseleave click', '.wcp-image-select .wcp-image-select-item[data-preview]', hidePreview);

  // Tile can disappear under the mouse without mouseleave, e.g. when the edit panel is closed or re-rendered,
  // so preview box (it lives in body) would stay on screen and show up again with the next panel.
  // Hide it on any click or key press (closing the panel), on scroll (position gets stale)
  // and when mouse is no longer over the tile.
  const hideIfShown = () => {
    if ($current) {
      hidePreview();
    }
  };

  document.addEventListener('mousedown', hideIfShown, true);
  document.addEventListener('keydown', hideIfShown, true);
  document.addEventListener('scroll', hideIfShown, true);
  document.addEventListener('mousemove', (e) => {
    if ($current && !$current[0].contains(e.target)) {
      hidePreview();
    }
  }, true);
})();
