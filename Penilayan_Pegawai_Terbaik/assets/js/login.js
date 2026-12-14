document.querySelector("form").addEventListener("submit", function (e) {
    let username = document.querySelector('input[name="username"]').value;
    let password = document.querySelector('input[name="password"]').value;
    if (username.trim() === "" || password.trim() === "") {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Username dan password wajib diisi!'
        });
    }
});
