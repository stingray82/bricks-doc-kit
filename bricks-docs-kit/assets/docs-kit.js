(function () {
  function init(menu) {
    var input = menu.querySelector('[data-bd-docs-filter]');
    if (!input) return;

    input.addEventListener('input', function () {
      var query = input.value.trim().toLowerCase();
      var items = Array.prototype.slice.call(menu.querySelectorAll('.bd-docs-menu__item'));

      items.forEach(function (item) {
        item.classList.remove('bd-docs-hidden-by-filter');
      });

      if (!query) return;

      items.reverse().forEach(function (item) {
        var link = item.querySelector(':scope > .bd-docs-menu__link');
        var ownMatch = link && link.textContent.toLowerCase().indexOf(query) !== -1;
        var childMatch = !!item.querySelector('.bd-docs-menu__item:not(.bd-docs-hidden-by-filter)');
        if (!ownMatch && !childMatch) {
          item.classList.add('bd-docs-hidden-by-filter');
        }
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bd-docs-menu').forEach(init);
    document.querySelectorAll('.bd-docs-toc').forEach(initToc);
  });

  function slugify(text) {
    return text.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
  }

  function initToc(toc) {
    var selector = toc.getAttribute('data-content-selector') || 'main';
    var headingsSelector = toc.getAttribute('data-heading-selectors') || 'h2,h3,h4';
    var ignoreSelector = toc.getAttribute('data-ignore-selector') || '';
    var content = document.querySelector(selector);
    var list = toc.querySelector('.bd-docs-toc__list');
    if (!content || !list) return;

    var headings = Array.prototype.slice.call(content.querySelectorAll(headingsSelector)).filter(function (heading) {
      if (!heading.textContent.trim()) return false;
      if (!ignoreSelector) return true;
      try {
        return !heading.matches(ignoreSelector) && !heading.closest(ignoreSelector);
      } catch (error) {
        return true;
      }
    });
    var min = parseInt(toc.getAttribute('data-min-headings') || '2', 10);
    if (headings.length < min) {
      toc.hidden = true;
      return;
    }

    var used = {};
    var collapseDepth = parseInt(toc.getAttribute('data-collapse-depth') || '0', 10);
    var idMode = toc.getAttribute('data-auto-id-mode') || 'text';
    var idPrefix = toc.getAttribute('data-id-prefix') || 'doc-heading';
    var links = [];
    headings.forEach(function (heading, index) {
      if (toc.getAttribute('data-auto-id') === '1' && !heading.id) {
        var base = idMode === 'prefix' ? idPrefix + '-' + (index + 1) : (slugify(heading.textContent) || idPrefix);
        var id = base;
        var suffix = 2;
        while (used[id] || document.getElementById(id)) id = base + '-' + suffix++;
        heading.id = id;
        used[id] = true;
      }
      if (!heading.id) return;
      var headingDepth = parseInt(heading.tagName.replace('H', ''), 10);
      var item = document.createElement('li');
      item.className = 'bd-docs-toc__item bd-docs-toc__item--' + heading.tagName.toLowerCase();
      if (collapseDepth && headingDepth > collapseDepth) item.hidden = true;
      var link = document.createElement('a');
      link.className = 'bd-docs-toc__link';
      link.classList.add('bd-docs-toc__link--' + heading.tagName.toLowerCase());
      link.href = '#' + heading.id;
      link.textContent = heading.textContent.trim();
      if (toc.getAttribute('data-smooth-scroll') === '1') {
        link.addEventListener('click', function (event) {
          event.preventDefault();
          var offset = parseInt(toc.getAttribute('data-smooth-offset') || '0', 10);
          var top = heading.getBoundingClientRect().top + window.pageYOffset - offset;
          window.scrollTo({ top: top, behavior: 'smooth' });
          history.replaceState(null, '', '#' + heading.id);
        });
      }
      item.appendChild(link);
      list.appendChild(item);
      links.push({ heading: heading, link: link });
    });

    if ('IntersectionObserver' in window && links.length) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          links.forEach(function (pair) { pair.link.classList.remove('is-active'); });
          var active = links.find(function (pair) { return pair.heading === entry.target; });
          if (active) active.link.classList.add('is-active');
        });
      }, { rootMargin: '-20% 0px -70% 0px', threshold: 0 });
      links.forEach(function (pair) { observer.observe(pair.heading); });
    }
  }

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-bd-docs-copy]');
    if (!button) {
      var shareButton = event.target.closest('[data-bd-docs-native-share]');
      if (!shareButton) return;
      var shareUrl = shareButton.getAttribute('data-share-url') || window.location.href;
      var shareTitle = shareButton.getAttribute('data-share-title') || document.title;
      var shareText = shareButton.getAttribute('data-share-text') || shareTitle;
      if (navigator.share) {
        navigator.share({ title: shareTitle, text: shareText, url: shareUrl }).catch(function () {});
      } else {
        window.prompt('Copy link', shareUrl);
      }
      return;
    }
    var url = button.getAttribute('data-bd-docs-copy');
    var copiedText = button.getAttribute('data-copied-text') || 'Copied';
    var originalHtml = button.innerHTML;
    var originalLabel = button.getAttribute('aria-label');
    function done() {
      button.textContent = copiedText;
      button.setAttribute('aria-label', copiedText);
      window.setTimeout(function () {
        button.innerHTML = originalHtml;
        if (originalLabel) button.setAttribute('aria-label', originalLabel);
      }, 1600);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(done);
    } else {
      window.prompt('Copy link', url);
    }
  });
})();
