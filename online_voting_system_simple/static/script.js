// Toggle password visibility on login
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePassword');
    if (passwordInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            // eye open when visible, closed when hidden
            toggleBtn.textContent = isHidden ? '👁' : '🙈';
        });
    }
});

// Simple carousel for home page ads
document.addEventListener('DOMContentLoaded', function () {
    var carousels = document.querySelectorAll('[data-carousel="ads"]');
    carousels.forEach(function (carousel) {
        var slides = Array.prototype.slice.call(carousel.querySelectorAll('.gov-slide'));
        if (!slides.length) return;

        var dotsWrap = carousel.querySelector('.gov-carousel-dots');
        var dots = [];
        if (dotsWrap) {
            dotsWrap.innerHTML = '';
            slides.forEach(function (_, idx) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'gov-dot' + (idx === 0 ? ' is-active' : '');
                btn.setAttribute('aria-label', 'Go to slide ' + (idx + 1));
                btn.addEventListener('click', function () {
                    setActive(idx);
                    reset();
                });
                dotsWrap.appendChild(btn);
                dots.push(btn);
            });
        }

        var active = 0;
        function setActive(i) {
            slides[active].classList.remove('is-active');
            if (dots[active]) dots[active].classList.remove('is-active');
            active = i;
            slides[active].classList.add('is-active');
            if (dots[active]) dots[active].classList.add('is-active');
        }

        var timer = null;
        function reset() {
            if (timer) clearInterval(timer);
            timer = setInterval(function () {
                setActive((active + 1) % slides.length);
            }, 4500);
        }

        reset();
    });
});

// Form validation for OTP
function validateOTP() {
    const otpInput = document.getElementById('otp');
    const otp = otpInput ? otpInput.value : '';
    if (otp.length !== 6 || isNaN(otp)) {
        alert('Please enter a valid 6-digit OTP');
        return false;
    }
    return true;
}

// Wire up OTP forms: only "Verify" button runs validation, "Resend" bypasses it
document.addEventListener('DOMContentLoaded', function () {
    ['admin-otp-form', 'voter-otp-form'].forEach(function (formId) {
        var form = document.getElementById(formId);
        if (!form) return;

        var verifyBtn = form.querySelector('button[name="verify"]');
        var resendBtn = form.querySelector('button[name="resend"]');

        if (verifyBtn) {
            verifyBtn.addEventListener('click', function (e) {
                if (!validateOTP()) {
                    e.preventDefault();
                }
            });
        }

        // Resend button submits normally; no validation handler attached
        if (resendBtn) {
            resendBtn.addEventListener('click', function () {
                // nothing extra; HTML formnovalidate already skips built‑in checks
            });
        }
    });
});

// Prevent form resubmission on refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}

// Auto-focus on OTP input
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.focus();
    }
});

// Format OTP input to numbers only
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });
    }
});

// Confirmation for vote submission
document.addEventListener('DOMContentLoaded', function() {
    const voteForm = document.getElementById('vote-form');
    if (voteForm) {
        voteForm.addEventListener('submit', function(e) {
            const selectedCandidate = document.querySelector('input[name="candidate_id"]:checked');
            if (!selectedCandidate) {
                e.preventDefault();
                alert('Please select a candidate!');
                return false;
            }
            
            const candidateName = selectedCandidate.nextElementSibling.querySelector('.candidate-name').textContent;
            if (!confirm(`Are you sure you want to vote for ${candidateName}?\n\nNote: You can only vote once!`)) {
                e.preventDefault();
                return false;
            }
        });
    }
});

// Highlight selected candidate
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="candidate_id"]');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.candidate-option').forEach(opt => {
                opt.style.borderColor = '#e0e0e0';
                opt.style.background = 'white';
            });
            this.closest('.candidate-option').style.borderColor = '#667eea';
            this.closest('.candidate-option').style.background = '#f0f4ff';
        });
    });
});

// Logout confirmation
function confirmLogout() {
    return confirm('Are you sure you want to logout?');
}

// Show success message
window.addEventListener('load', function() {
    const successMessage = document.querySelector('.success-box');
    if (successMessage) {
        successMessage.style.animation = 'slideIn 0.5s ease-out';
    }
});

// CSS Animation
const style = document.createElement('style');
style.innerHTML = `
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
