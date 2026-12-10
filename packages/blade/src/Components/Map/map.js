(() => {
  const selector = '.jds-map[data-slot="map"]';
  const instances = new WeakMap();
  const assets = new Map();
  const cdn = 'https://cdn.jsdelivr.net/npm/maplibre-gl@5.24.1/dist/maplibre-gl';
  const systemDark = matchMedia('(prefers-color-scheme: dark)');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let popupId = 0;

  function asset(url, type, integrity) {
    const key = `${type}:${url}`;
    if (assets.has(key)) return assets.get(key);
    const node = document.createElement(type === 'css' ? 'link' : 'script');
    if (type === 'css') {
      node.rel = 'stylesheet';
      node.href = url;
    } else node.src = url;
    if (integrity) {
      node.integrity = integrity;
      node.crossOrigin = 'anonymous';
    }
    const promise = new Promise((resolve, reject) => {
      node.onload = resolve;
      node.onerror = () => { node.remove(); assets.delete(key); reject(new Error(`Map asset unavailable: ${url}`)); };
    });
    assets.set(key, promise);
    document.head.append(node);
    return promise;
  }

  function event(root, name, detail) {
    root.dispatchEvent(new CustomEvent(name, {bubbles: true, detail}));
  }

  function read(node) { return JSON.parse(node.textContent); }

  function dark(root) {
    const theme = root.closest('[data-jds-theme="light"],[data-jds-theme="dark"],[data-theme="light"],[data-theme="dark"],.dark,.light');
    const value = theme?.dataset.jdsTheme || theme?.dataset.theme;
    return theme ? (value ? value === 'dark' : theme.classList.contains('dark')) : systemDark.matches;
  }

  function prepare(root) {
    if (instances.has(root)) return;
    const controller = new AbortController();
    let complete;
    const ready = new Promise(resolve => { complete = resolve; });
    const state = {controller, complete, ready, map: null, cleanup: [], markers: new Map(), started: false, loaded: false};
    instances.set(root, state);
    Object.defineProperty(root, 'engine', {configurable: true, get: () => instances.get(root)?.map || null});
    root.whenReady = () => {
      if (!root.isConnected) return Promise.resolve(false);
      if (state.loaded) return Promise.resolve(true);
      if (!state.started) load(root);
      return ready;
    };
    const useMap = callback => state.loaded && root.isConnected ? callback(state.map) : root.whenReady().then(ok => ok && state.loaded && callback(state.map));
    const motion = options => reduced.matches || root.closest('[data-reduce-motion="true"]') ? {...options, duration: 0} : options;
    root.zoomIn = () => useMap(map => map.zoomIn(motion({})));
    root.zoomOut = () => useMap(map => map.zoomOut(motion({})));
    root.flyTo = (center, camera = {}) => useMap(map => map.flyTo(motion({...camera, center})));
    root.openMarker = async (id, camera = {}) => Boolean(await useMap(map => {
      const item = state.markers.get(String(id));
      if (!item) return false;
      const {pan = true, ...options} = camera;
      if (pan) map.easeTo(motion({...options, center: item.marker.getLngLat()}));
      item.open?.();
      return true;
    }));
    root.closePopup = () => state.closePopup?.();
    root.setMarkerPosition = (id, coordinates) => useMap(() => {
      const item = state.markers.get(String(id));
      if (!item || !Array.isArray(coordinates) || coordinates.length !== 2 || !coordinates.every(Number.isFinite) || Math.abs(coordinates[1]) > 90) return false;
      item.marker.setLngLat(coordinates);
      return true;
    });
    visible.observe(root);
  }

  async function load(root) {
    const state = instances.get(root);
    if (!state || state.started) return;
    visible.unobserve(root);
    state.started = true;
    const {controller} = state;
    const status = root.querySelector(':scope > [data-slot="map-status"]');
    let config;
    let deadline;
    try {
      config = read(root.querySelector(':scope > [data-jds-map-config]'));
      deadline = setTimeout(() => {
        if (state.loaded) return;
        status.textContent = config.error;
        state.complete(false);
        event(root, 'maperror', {error: new Error('Map initialization timed out.')});
      }, 25000);
      state.cleanup.push(() => clearTimeout(deadline));
      await Promise.all([
        asset(config.engineCss || `${cdn}.css`, 'css', config.engineCss ? '' : 'sha384-uTttxo/aOKbdE5RlD/SPzSDoDmNvGlUYPjONi2MN/b7c9HPSvW07OIuyP7uL6jxK'),
        globalThis.maplibregl ? Promise.resolve() : asset(config.engine || `${cdn}.js`, 'js', config.engine ? '' : 'sha384-nXMl9YiLoSG5KBPTFgvxVuIqQQcqIvo0bFrvoEaGJC6r7IibIzF1S36Zbf/sKBtL'),
      ]);
      if (controller.signal.aborted || !root.isConnected) return;
      const api = globalThis.maplibregl;
      const container = root.querySelector(':scope > .jds-map__viewport > [data-slot="map-canvas"]');
      const routes = Array.from(root.querySelectorAll(':scope > [data-jds-map-route]'), read);
      const layers = Array.from(root.querySelectorAll(':scope > [data-jds-map-layer]'), read);
      const getStyle = () => config.style || (dark(root) ? config.dark : config.light);
      let style = getStyle();
      const map = new api.Map({container, style, center: config.center, zoom: Number(config.zoom),
        pitch: Number(config.pitch || 0), bearing: Number(config.bearing || 0),
        minZoom: Number(config.minZoom), maxZoom: Number(config.maxZoom), scrollZoom: config.scrollZoom,
        attributionControl: {compact: true}});
      state.map = map;
      const options = {signal: controller.signal};
      const controls = root.querySelector(':scope > [data-slot="map-controls"]');
      const syncCompass = () => {
        const icon = controls?.querySelector('.jds-map__compass-icon');
        if (icon) icon.style.transform = `rotateX(${map.getPitch()}deg) rotateZ(${-map.getBearing()}deg)`;
      };
      const motion = (options = {}) => reduced.matches || !!root.closest('[data-reduce-motion="true"]') ? {...options, duration: 0} : options;
      let activePopup;
      state.closePopup = () => activePopup?.remove();
      const zoomIn = controls?.querySelector('[data-jds-map-action="zoom-in"]');
      const zoomOut = controls?.querySelector('[data-jds-map-action="zoom-out"]');
      function syncControls() {
        if (zoomIn) zoomIn.disabled = map.getZoom() >= map.getMaxZoom();
        if (zoomOut) zoomOut.disabled = map.getZoom() <= map.getMinZoom();
      }

      const addLayers = () => {
        for (const [index, route] of routes.entries()) {
          if (!Array.isArray(route.coordinates) || route.coordinates.length < 2) continue;
          const id = `frame-route-${index}`;
          map.addSource(id, {type: 'geojson', data: {type: 'LineString', coordinates: route.coordinates}});
          const line = {type: 'line', source: id, layout: {'line-join': 'round', 'line-cap': 'round'}};
          if (Number(route.outlineWidth) > 0) map.addLayer({...line, id: `${id}-outline`, paint: {
            'line-color': route.outlineColor, 'line-width': Number(route.width) + Number(route.outlineWidth) * 2,
          }});
          const paint = {'line-color': route.color, 'line-width': Number(route.width), 'line-opacity': Number(route.opacity ?? 1)};
          if (Array.isArray(route.dashArray)) paint['line-dasharray'] = route.dashArray;
          map.addLayer({...line, id, paint});
        }
        for (const [index, entry] of layers.entries()) {
          const id = entry.sourceId || `frame-layer-${index}`;
          map.addSource(id, entry.source);
          for (const layer of entry.layers) map.addLayer({...layer, id: `${id}-${layer.id}`, source: id});
        }
      };

      function addMarker(template) {
        const {longitude, latitude} = template.dataset;
        if (!longitude || !latitude || !Number.isFinite(+longitude) || !Number.isFinite(+latitude) || Math.abs(+latitude) > 90) return;
        const markerElement = template.content.firstElementChild.cloneNode(true);
        const popupTemplate = markerElement.querySelector('[data-jds-map-marker-popup]');
        const marker = new api.Marker({element: markerElement, draggable: template.hasAttribute('data-draggable')})
          .setLngLat([+longitude, +latitude]).addTo(map);
        const item = {marker};
        if (markerElement.id) state.markers.set(markerElement.id, item);
        marker.on('dragend', () => {
          const position = marker.getLngLat();
          event(markerElement, 'markerchange', {longitude: position.lng, latitude: position.lat});
        });
        if (!popupTemplate) return;

        const content = popupTemplate.content.cloneNode(true);
        const popupElement = content.querySelector('[data-slot="map-popup"]');
        popupTemplate.remove();
        let restoreFocus = false;
        const popup = new api.Popup({offset: Number(template.dataset.popupOffset || 18), anchor: template.dataset.popupPlacement, closeOnClick: false, closeButton: false, focusAfterOpen: false, maxWidth: '18rem'});
        marker.on('drag', () => {
          if (activePopup === popup) popup.setLngLat(marker.getLngLat());
        });
        if (popupElement) {
          popupElement.id ||= `jds-map-popup-${++popupId}`;
          popupElement.querySelector('[data-slot="map-popup-close"]')?.addEventListener('click', () => { restoreFocus = true; popup.remove(); }, options);
        }
        popup.setDOMContent(content);
        markerElement.tabIndex = 0;
        markerElement.setAttribute('role', 'button');
        markerElement.setAttribute('aria-expanded', 'false');
        if (!markerElement.hasAttribute('aria-label')) markerElement.setAttribute('aria-label', popupElement?.querySelector('strong')?.textContent || '지도 위치');
        const open = (focus = false) => {
          if (activePopup === popup) return;
          activePopup?.remove();
          popup.setLngLat(marker.getLngLat()).addTo(map);
          activePopup = popup;
          markerElement.setAttribute('aria-expanded', 'true');
          if (popupElement) markerElement.setAttribute('aria-controls', popupElement.id);
          if (focus) popupElement?.querySelector('a[href],button:not(:disabled),input:not(:disabled),[tabindex="0"]')?.focus({preventScroll: true});
        };
        item.open = open;
        const toggle = (focus = false) => activePopup === popup ? popup.remove() : open(focus);
        const onEscape = e => {
          if (e.key === 'Escape' && activePopup === popup) {
            e.stopPropagation();
            restoreFocus = true;
            popup.remove();
          }
        };
        markerElement.addEventListener('click', e => { e.stopPropagation(); toggle(); }, options);
        markerElement.addEventListener('keydown', e => {
          if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); e.stopPropagation(); toggle(true); }
          else onEscape(e);
        }, options);
        popupElement?.addEventListener('keydown', onEscape, options);
        popup.on('close', () => {
          if (activePopup === popup) activePopup = null;
          markerElement.setAttribute('aria-expanded', 'false');
          markerElement.removeAttribute('aria-controls');
          if (restoreFocus) (markerElement.inert ? map.getCanvas() : markerElement).focus({preventScroll: true});
          restoreFocus = false;
        });
        if (template.hasAttribute('data-open')) open();
      }

      map.on('style.load', () => {
        try {
          map.setProjection(typeof config.projection === 'string' ? {type: config.projection} : (config.projection || {type: 'mercator'}));
          addLayers();
        } catch (error) { event(root, 'maperror', {error}); }
      });
      map.on('error', ({error}) => {
        if (!state.loaded && !map.getStyle()?.layers?.length) { status.hidden = false; status.textContent = config.error; }
        event(root, 'maperror', {error});
      });
      map.once('load', () => {
        clearTimeout(deadline);
        status.hidden = true;
        if (controls) controls.hidden = false;
        for (const template of root.querySelectorAll(':scope > [data-jds-map-marker]')) addMarker(template);
        syncControls();
        syncCompass();
        state.loaded = true;
        state.complete(true);
        event(root, 'mapready', {map});
      });
      map.on('click', () => activePopup?.remove());
      map.on('moveend', () => {
        const {lng, lat} = map.getCenter();
        event(root, 'mapmove', {center: [lng, lat], zoom: map.getZoom()});
      });
      map.on('zoom', syncControls);
      const resize = new ResizeObserver(() => map.resize());
      resize.observe(root);
      state.cleanup.push(() => resize.disconnect());
      const themeChanged = () => {
        const next = getStyle();
        if (style !== next) { style = next; map.setStyle(style, {diff: false}); }
      };
      const observer = new MutationObserver(themeChanged);
      for (let ancestor = root; ancestor; ancestor = ancestor.parentElement) {
        observer.observe(ancestor, {attributes: true, attributeFilter: ['class', 'data-theme', 'data-jds-theme']});
      }
      state.cleanup.push(() => observer.disconnect());
      systemDark.addEventListener('change', themeChanged, options);
      map.on('rotate', syncCompass);
      map.on('pitch', syncCompass);

      controls?.addEventListener('click', async e => {
        const action = e.target.closest('[data-jds-map-action]')?.dataset.jdsMapAction;
        try {
          if (action === 'zoom-in') map.zoomIn(motion());
          if (action === 'zoom-out') map.zoomOut(motion());
          if (action === 'compass') map.resetNorthPitch(motion({duration: 300}));
          if (action === 'fullscreen') {
            if (document.fullscreenElement === root) await document.exitFullscreen();
            else await root.requestFullscreen();
          }
          if (action === 'locate') {
            if (!navigator.geolocation) throw new Error('Geolocation is unavailable.');
            navigator.geolocation.getCurrentPosition(({coords}) => {
              if (!controller.signal.aborted) root.flyTo([coords.longitude, coords.latitude], {zoom: 15});
            }, error => event(root, 'maperror', {error}));
          }
        } catch (error) { event(root, 'maperror', {error}); }
      }, options);
      document.addEventListener('fullscreenchange', () => controls?.querySelector('[data-jds-map-action="fullscreen"]')?.setAttribute('aria-pressed', String(document.fullscreenElement === root)), options);
    } catch (error) {
      clearTimeout(deadline);
      if (controller.signal.aborted) return;
      status.textContent = config?.error || '지도를 불러오지 못했습니다.';
      state.complete(false);
      event(root, 'maperror', {error});
    }
  }

  function visit(node, callback) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) callback(node);
    node.querySelectorAll(selector).forEach(callback);
  }

  const visible = new IntersectionObserver(entries => entries.forEach(({target, isIntersecting}) => {
    if (isIntersecting && target.isConnected) load(target);
  }), {rootMargin: '160px'});
  function start() {
    document.querySelectorAll(selector).forEach(prepare);
    new MutationObserver(records => {
      for (const record of records) {
        for (const node of record.addedNodes) visit(node, prepare);
        for (const node of record.removedNodes) visit(node, root => {
          if (root.isConnected) return;
          visible.unobserve(root);
          const state = instances.get(root);
          if (!state) return;
          state.controller.abort();
          state.loaded = false;
          state.complete(false);
          state.cleanup.forEach(callback => callback());
          state.map?.remove();
          instances.delete(root);
          const status = root.querySelector(':scope > [data-slot="map-status"]');
          if (status) status.hidden = false;
          const controls = root.querySelector(':scope > [data-slot="map-controls"]');
          if (controls) controls.hidden = true;
        });
      }
    }).observe(document.body, {childList: true, subtree: true});
  }
  if (!document.body) document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
