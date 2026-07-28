document.addEventListener("DOMContentLoaded", function() {
    var iconNavbarSidenav = document.getElementById('iconNavbarSidenav');
    var body = document.body;

    if (iconNavbarSidenav) {
        iconNavbarSidenav.addEventListener("click", function() {
            if (body.classList.contains('g-sidenav-pinned')) {
                body.classList.remove('g-sidenav-pinned');
            } else {
                body.classList.add('g-sidenav-pinned');
            }
        });
    }
});
