export default function clearInputErrorsOnChange() {
  document.querySelectorAll('input, select, textarea').forEach(input => {
      input.addEventListener('input', () => {
          const errorEl = document.getElementById('error-' + input.name);
          if (errorEl) {
              errorEl.innerHTML = '';
          }
      });
  });
}