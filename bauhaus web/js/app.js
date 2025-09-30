document.addEventListener("DOMContentLoaded", () => {
  // --- Lógica para mostrar/ocultar descripciones en tarjetas ---
  const toggles = document.querySelectorAll(".toggle-description");
  toggles.forEach(toggle => {
    toggle.addEventListener("click", () => {
      const parent = toggle.closest(".rounded-2xl");
      const description = parent.querySelector(".description");
      description?.classList.toggle("hidden");
    });
  });

  // --- Lógica para cargar componentes y corregir rutas ---
  const loadComponent = (elementId, url) => {
    const element = document.getElementById(elementId);
    if (!element) return;

    // --- Lógica de rutas infalible ---
    // 1. Encuentra la URL del script app.js
    const scriptTag = document.querySelector('script[src$="app.js"]');
    if (!scriptTag) return;
    const scriptURL = scriptTag.src;
    // 2. A partir de ahí, calcula la URL raíz del proyecto (ej: http://localhost/bauhaus%20web/)
    const baseURL = new URL('..', scriptURL).href;

    fetch(`${baseURL}${url}`)
      .then(response => response.ok ? response.text() : Promise.reject(response.statusText))
      .then(data => {
        const tempContainer = document.createElement('div');
        tempContainer.innerHTML = data;

        // 3. Corrige las rutas de todos los enlaces e imágenes dentro del componente.
        tempContainer.querySelectorAll('a[href], img[src]').forEach(el => {
          const attr = el.hasAttribute('href') ? 'href' : 'src';
          const originalPath = el.getAttribute(attr);

          // No tocar enlaces externos (http), anclas (#) o rutas ya absolutas (/).
          if (originalPath && !originalPath.startsWith('http') && !originalPath.startsWith('#') && !originalPath.startsWith('/')) {
            // Construye la ruta final y correcta.
            el.setAttribute(attr, `${baseURL}${originalPath}`);
          }
        });

        element.innerHTML = tempContainer.innerHTML;

        if (elementId === 'footer') {
          const yearEl = document.getElementById('year');
          if (yearEl) yearEl.textContent = new Date().getFullYear();
        }
      })
      .catch(error => console.error(`Error al cargar ${elementId}:`, error));
  };

  loadComponent('navbar', 'components/navbar.html');
  loadComponent('footer', 'components/footer.html');
});