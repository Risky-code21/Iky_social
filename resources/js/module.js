export function togglePassword (id, btn) {
    const input = document.getElementById(id);
    const eyeOpen = btn.querySelector('.eye-open');
    const eyeSlash = btn.querySelector('.eye-slash');

    if (input.type === "password") {
        input.type = "text";
        eyeOpen.classList.add('hidden');
        eyeSlash.classList.remove('hidden');
    } else {
        input.type = "password";
        eyeOpen.classList.remove('hidden');
        eyeSlash.classList.add('hidden');
    }
}

