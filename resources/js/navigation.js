$(document).ready(function () {
    const $toggleButton = $("#toggle-btn");
    const $sidebar = $("#sidebar");
    const $topnav = $("#topnav");

    // Toggle sidebar and topnav visibility
    function toggleSidebar() {
        $sidebar.toggleClass("side-close");
        $topnav.toggleClass("side-close");
        $toggleButton.toggleClass("rotate");

        closeAllSubMenus();
    }

    // Make sure toggleSubMenu is accessible globally
    function toggleSubMenu($button) {
        const $nextSibling = $($button).next();

        if (!$nextSibling.hasClass("show")) {
            closeAllSubMenus();
        }

        $nextSibling.toggleClass("show");
        $($button).toggleClass("rotate");

        if ($sidebar.hasClass("side-close")) {
            $sidebar.toggleClass("side-close");
            $topnav.toggleClass("side-close");
            $toggleButton.toggleClass("rotate");
            $("body").toggleClass("enlarge-menu");
        }
    }

    // Close all open submenus
    function closeAllSubMenus() {
        $(".show", $sidebar).each(function () {
            const $submenu = $(this);
            $submenu.removeClass("show");
            $submenu.prev().removeClass("rotate");
        });
    }

    // Event listeners
    $toggleButton.on("click", toggleSidebar);
    $("#sidebar").on("click", ".dropdown-btn", function () {
        toggleSubMenu(this);
    });
});
