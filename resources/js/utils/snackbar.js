export default function showSnackbar(message, type = 'error') {
  if (!message) return;
  
  const snackbar = document.getElementById('snackbar');
  snackbar.textContent = message;
  snackbar.classList.remove('hidden', 'opacity-0');
  snackbar.classList.add('opacity-100');

  if (type === 'success') {
    snackbar.classList.add('bg-green-500', 'text-white');
  } else if (type === 'error') {
    snackbar.classList.add('bg-red-500', 'text-white');
  } else {
    snackbar.classList.add('bg-gray-800', 'text-white');
  }

  setTimeout(() => {
      snackbar.classList.add('opacity-0');
      setTimeout(() => {
          snackbar.classList.add('hidden');
      }, 300);
  }, 5000);
}