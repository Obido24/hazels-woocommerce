/* global hazelsContact */
(() => {
  const form = document.querySelector('[data-whatsapp-form]');
  if (!form || typeof hazelsContact === 'undefined') return;

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!form.reportValidity()) return;

    const data = new FormData(form);
    const name = [data.get('first_name'), data.get('last_name')].filter(Boolean).join(' ');
    const lines = [
      hazelsContact.intro,
      `Name: ${name}`,
      `Email: ${data.get('email')}`,
      `Enquiry: ${data.get('enquiry_type')}`,
      `Message: ${data.get('message')}`,
    ];
    window.location.href = `${hazelsContact.whatsappUrl}?text=${encodeURIComponent(lines.join('\n'))}`;
  });
})();
