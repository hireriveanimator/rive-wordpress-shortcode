/* global rive */
// Starts every [rive] canvas on the page with the Rive web runtime.
(function () {
  const FITS = {
    contain: 'Contain',
    cover: 'Cover',
    fill: 'Fill',
    'fit-width': 'FitWidth',
    'fit-height': 'FitHeight',
    'scale-down': 'ScaleDown',
    layout: 'Layout',
    none: 'None',
  };
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const canvases = document.querySelectorAll('canvas.rive-embed');
  const several = canvases.length > 1;

  function start(canvas) {
    const fit = rive.Fit[FITS[canvas.dataset.fit] || 'Contain'];
    const r = new rive.Rive({
      src: canvas.dataset.src,
      canvas: canvas,
      artboard: canvas.dataset.artboard || undefined,
      stateMachine: canvas.dataset.stateMachine,
      layout: new rive.Layout({ fit: fit, alignment: rive.Alignment.Center }),
      autoplay: !reduceMotion, // no autoplay for people who ask for less motion
      autoBind: true, // binds the default View Model instance, if the file has one
      useOffscreenRenderer: several, // share one WebGL2 context between instances
      onLoad: function () {
        r.resizeDrawingSurfaceToCanvas(); // sharp on high-DPI screens
        canvas.dispatchEvent(new CustomEvent('rive:load', { detail: r }));
      },
      onLoadError: function () {
        console.warn('Rive: could not load', canvas.dataset.src);
      },
    });
    canvas.riveInstance = r;
  }

  // Create each instance when it gets close to the viewport,
  // and stop drawing it while it is off screen.
  const io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      const canvas = entry.target;
      if (entry.isIntersecting) {
        if (!canvas.riveInstance) start(canvas);
        else canvas.riveInstance.startRendering();
      } else if (canvas.riveInstance) {
        canvas.riveInstance.stopRendering();
      }
    });
  }, { rootMargin: '200px' });

  canvases.forEach(function (canvas) {
    io.observe(canvas);
  });

  window.addEventListener('resize', function () {
    canvases.forEach(function (canvas) {
      if (canvas.riveInstance) canvas.riveInstance.resizeDrawingSurfaceToCanvas();
    });
  });
})();
