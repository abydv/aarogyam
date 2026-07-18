// Vintage site js
document.addEventListener('DOMContentLoaded', function () {
  // Fade-in reveal on scroll
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.style.transition = 'opacity .8s ease, transform .8s ease';
        e.target.style.opacity = 1;
        e.target.style.transform = 'translateY(0)';
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach((el) => {
    el.style.opacity = 0;
    el.style.transform = 'translateY(24px)';
    io.observe(el);
  });

  // Mobile nav toggle
  const t = document.getElementById('navToggle');
  const n = document.querySelector('.main-nav');
  if (t && n) t.addEventListener('click', () => n.classList.toggle('open'));
});

// Razorpay flow used on appointment success page
function launchRazorpay(appointmentId) {
  const form = new FormData();
  form.append('appointment_id', appointmentId);
  fetch(window.PAY_CREATE_URL, { method: 'POST', body: form })
    .then((r) => r.json())
    .then((data) => {
      if (data.error) { alert('Payment error: ' + data.error); return; }
      const options = {
        key: data.key,
        amount: data.amount,
        currency: data.currency,
        name: data.name,
        description: data.description,
        order_id: data.order_id,
        prefill: data.prefill,
        theme: { color: '#a25a08' },
        handler: function (response) {
          const f = new FormData();
          f.append('razorpay_order_id', response.razorpay_order_id);
          f.append('razorpay_payment_id', response.razorpay_payment_id);
          f.append('razorpay_signature', response.razorpay_signature);
          f.append('appointment_id', appointmentId);
          fetch(window.PAY_VERIFY_URL, { method: 'POST', body: f })
            .then((r) => r.json())
            .then((res) => {
              if (res.status === 'ok') {
                document.getElementById('payStatus').innerHTML =
                  '<div class="flash success">Payment successful! Your appointment is confirmed.</div>';
                setTimeout(() => { window.location.href = '/dashboard/appointments'; }, 1500);
              } else {
                alert('Verification failed: ' + (res.error || 'Unknown'));
              }
            });
        },
      };
      const rz = new Razorpay(options);
      rz.open();
    })
    .catch((e) => alert('Error: ' + e.message));
}
