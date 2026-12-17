const container = document.getElementById('lottie-404');

if (container) {
  lottie.loadAnimation({
    container: container,
    renderer: 'svg',
    loop: false,
    autoplay: true,
    path: container.dataset.animation,
  });
}
