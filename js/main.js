const activationForm = document.querySelector('#activationForm');
const activationMessage = document.querySelector('#activationMessage');

if (activationForm && activationMessage) {
  activationForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    activationMessage.className = 'alert';
    activationMessage.textContent = 'Verification en cours...';

    try {
      const response = await fetch('verify_code.php', {
        method: 'POST',
        body: new FormData(activationForm),
      });
      const result = await response.json();

      activationMessage.textContent = result.message;
      activationMessage.className = `alert ${result.success ? 'success' : 'error'}`;

      if (result.success && result.redirect) {
        setTimeout(() => {
          window.location.href = result.redirect;
        }, 900);
      }
    } catch (error) {
      activationMessage.textContent = 'Erreur reseau. Reessayez.';
      activationMessage.className = 'alert error';
    }
  });
}
