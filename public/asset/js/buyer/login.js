function setRole(role) {
    const btnUser = document.getElementById('btnUser');
    const btnAdmin = document.getElementById('btnAdmin');
    const roleInput = document.getElementById('role_type');
    const submitBtn = document.getElementById('submitBtn');
    const registerSection = document.getElementById('registerSection');

    if (role === 'admin') {
        btnAdmin.classList.add('active');
        btnUser.classList.remove('active');
        roleInput.value = 'admin';
        submitBtn.innerText = 'Sign In as Admin';
        if (registerSection) {
            registerSection.style.display = 'none'; // Admin portal doesn't show public registration
        }
    } else {
        btnUser.classList.add('active');
        btnAdmin.classList.remove('active');
        roleInput.value = 'user';
        submitBtn.innerText = 'Sign In as User';
        if (registerSection) {
            registerSection.style.display = 'block';
        }
    }
}