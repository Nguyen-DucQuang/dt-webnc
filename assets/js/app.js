document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.nav-links');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            toggle.classList.toggle('is-active', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
            document.body.classList.toggle('nav-open', isOpen);
        });

        nav.querySelectorAll('a').forEach((link) => {
            const current = new URL(window.location.href);
            const target = new URL(link.href, window.location.href);

            if (current.pathname === target.pathname && current.search === target.search) {
                link.classList.add('is-current');
            }

            link.addEventListener('click', () => {
                nav.classList.remove('is-open');
                toggle.classList.remove('is-active');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('nav-open');
            });
        });
    }

    const revealItems = document.querySelectorAll('.reveal, .product-card, .category-card, .detail-panel, .auth-panel, .cart-row, .empty-state');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => {
            item.classList.add('reveal');
            observer.observe(item);
        });
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.querySelector('[data-image-preview]');
    const fileName = document.querySelector('[data-file-name]');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files && imageInput.files[0];
            if (!file) {
                return;
            }

            imagePreview.src = URL.createObjectURL(file);

            if (fileName) {
                fileName.textContent = file.name;
            }
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const field = button.closest('.password-field');
        const input = field ? field.querySelector('input') : null;

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            button.classList.toggle('is-visible', isHidden);
            button.setAttribute('aria-label', isHidden ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            button.setAttribute('title', isHidden ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            input.focus();
        });
    });

    const registerForm = document.querySelector('[data-register-form]');

    if (registerForm) {
        const password = registerForm.querySelector('[data-password-rules]');
        const confirmPassword = registerForm.querySelector('[data-password-confirm]');
        const passwordHint = registerForm.querySelector('[data-password-hint]');
        const passwordMessage = 'Mật khẩu phải dài 8 - 15 ký tự, có chữ thường, chữ hoa, số và ký tự đặc biệt.';
        const confirmMessage = 'Xác nhận mật khẩu không khớp.';

        const validatePassword = () => {
            if (!password) {
                return;
            }

            const isInvalid = Boolean(password.value) && !password.validity.valid;

            password.setCustomValidity(isInvalid ? passwordMessage : '');
            passwordHint?.classList.toggle('is-visible', isInvalid);
        };

        const validateConfirm = () => {
            if (!password || !confirmPassword) {
                return;
            }

            confirmPassword.setCustomValidity(confirmPassword.value && confirmPassword.value !== password.value ? confirmMessage : '');
        };

        password?.addEventListener('input', () => {
            validatePassword();
            validateConfirm();
        });

        confirmPassword?.addEventListener('input', validateConfirm);

        registerForm.addEventListener('submit', () => {
            validatePassword();
            validateConfirm();
        });
    }
});
