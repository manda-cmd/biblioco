document.addEventListener('DOMContentLoaded', function() {
  const text = "Bienvenue sur Biblioco";
  const element = document.getElementById('typewriter');
  let i = 0;

  function typeWriter() {
    if (i < text.length) {
      element.innerHTML += text.charAt(i);
      i++;
      setTimeout(typeWriter, 100);
    } else {
      element.innerHTML += '<span class="cursor">|</span>';
    }
  }

  typeWriter();

  // Animation on scroll for cards
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      } else {
        entry.target.classList.remove('visible');
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
  });
});