/**
 * Adminator Utilities Index
 * Re-exports all utility modules for convenient importing
 *
 * @module utils
 */

// Re-export all utilities
export { default as DOM } from './dom.js';
export { default as Theme } from './theme.js';
export { default as DateUtils } from './date.js';
export { default as Logger } from './logger.js';
export { default as Events } from './events.js';
export { default as Performance } from './performance.js';
export { default as Storage } from './storage.js';
export { default as Sanitize } from './sanitize.js';

// Legacy initialization code
export default (function () {
  // ------------------------------------------------------
  // @Window Resize
  // ------------------------------------------------------

  /**
   * NOTE: Register resize event for Masonry layout
   */
  const EVENT = document.createEvent('UIEvents');
  window.EVENT = EVENT;
  EVENT.initUIEvent('resize', true, false, window, 0);


  window.addEventListener('load', () => {
    /**
     * Trigger window resize event after page load
     * for recalculation of masonry layout.
     */
    window.dispatchEvent(EVENT);
  });

  // ------------------------------------------------------
  // @External Links
  // ------------------------------------------------------

  // Open external links in new window
  const externalLinks = document.querySelectorAll('a[href^="http"], a[href^="//"]');

  externalLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href && !href.includes(window.location.host)) {
      link.setAttribute('rel', 'noopener noreferrer');
      link.setAttribute('target', '_blank');
    }
  });

  // ------------------------------------------------------
  // @Resize Trigger
  // ------------------------------------------------------

  // Trigger resize on any element click
  document.addEventListener('click', () => {
    window.dispatchEvent(window.EVENT);
  });
}());
