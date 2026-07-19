$(document).ready(function () {

    const $body = $('body');
    const $toggle = $('#sidebarToggle');
    const $icon = $toggle.find('i');
    $('[data-bs-toggle="popover"]').popover();
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Restore state on load
    if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        $body.addClass('sb-sidenav-toggled');
        $icon.removeClass('fa-bars').addClass('fa-bars-staggered');
    }

    $toggle.on('click', function (e) {
        e.preventDefault();
        $body.toggleClass('sb-sidenav-toggled');
        const isOpen = $body.hasClass('sb-sidenav-toggled');
        localStorage.setItem('sb|sidebar-toggle', isOpen);
        if (isOpen) {
            $icon.removeClass('fa-bars').addClass('fa-bars-staggered');
        } else {
            $icon.removeClass('fa-bars-staggered').addClass('fa-bars');
        }
    });

});