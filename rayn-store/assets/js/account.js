if (document.body.hasAttribute('data-open-dashboard') && window.frameElement) {
  window.top.location.assign(new URL('account.php', location.href).href);
}

document.querySelectorAll('[data-password-toggle]').forEach(button => {
  button.addEventListener('click', () => {
    const field = document.getElementById(button.dataset.passwordToggle);
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(show));
    button.setAttribute('aria-label', button.getAttribute('aria-label').replace(show ? 'Показать' : 'Скрыть', show ? 'Скрыть' : 'Показать'));
  });
});

document.querySelectorAll('[data-account-message]').forEach(button => {
  button.addEventListener('click', () => {
    const message = document.querySelector('.account-message');
    message.hidden = false;
    message.textContent = button.dataset.accountMessage;
  });
});

document.addEventListener('keydown', event => {
  if (event.key === 'Escape') window.frameElement?.closest('dialog')?.close();
});
