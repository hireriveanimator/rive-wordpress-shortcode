// Example: set a Data Binding property from your theme's JavaScript.
// Load this file after rive-embed.js. "title" is a String property
// in the View Model bound to the artboard. Use your own property names.
document.querySelectorAll('canvas.rive-embed').forEach(function (canvas) {
  canvas.addEventListener('rive:load', function (event) {
    const vmi = event.detail.viewModelInstance;
    if (!vmi) return; // no View Model is bound to this artboard

    const title = vmi.string('title');
    if (title) title.value = document.title;
  });
});
