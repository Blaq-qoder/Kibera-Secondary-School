const navToggle = document.querySelector('.nav-toggle');
const siteNav = document.querySelector('.site-nav');

if (navToggle && siteNav) {
  navToggle.addEventListener('click', () => {
    siteNav.classList.toggle('open');
  });
}

const forms = document.querySelectorAll('form');
forms.forEach(form => {
  if (form.action) {
    return;
  }

  form.addEventListener('submit', event => {
    event.preventDefault();
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) {
      submitButton.textContent = 'Submitted!';
      submitButton.disabled = true;
      setTimeout(() => {
        submitButton.textContent = 'Submit application';
        submitButton.disabled = false;
      }, 2000);
    }
  });
});

const printAdmissionsButton = document.getElementById('printAdmissions');
if (printAdmissionsButton) {
  printAdmissionsButton.addEventListener('click', () => {
    window.print();
  });
}
