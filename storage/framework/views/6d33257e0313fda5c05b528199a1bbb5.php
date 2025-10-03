<style>
    /* Navbar Gradient Background */
    .navbar-custom-gradient {
        background: linear-gradient(90deg, #3a8dde 0%, #8f5be8 100%);
        border: none;
        box-shadow: 0 2px 8px rgba(58, 141, 222, 0.1);
    }
    .navbar-custom-gradient .navbar-nav > li > a,
    .navbar-custom-gradient .navbar-brand {
        color: #fff !important;
    }
    .navbar-custom-gradient .navbar-nav > li > a:hover,
    .navbar-custom-gradient .navbar-brand:hover {
        color: #ffe082 !important;
        background: transparent !important;
    }
    .navbar-custom-gradient .navbar-toggle {
        border-color: #fff;
    }
    .navbar-custom-gradient .icon-bar {
        background-color: #fff;
    }
    /* Responsive Dropdown */
    @media (max-width: 767px) {
        .navbar-custom-gradient .navbar-collapse {
            background: linear-gradient(90deg, #3a8dde 0%, #8f5be8 100%);
        }
        .navbar-custom-gradient .nav > li > a {
            color: #fff !important;
        }
    }
    .dropdown>.dropdown-menu>.dropdown>.dropdown-menu {
        position: absolute;
        left: 100%;
        top: 10%;
    }

    .dropdown>.dropdown-menu>.dropdown>.dropdown-menu {
        display: none;
        background-color: #E64946;
        color: #FFF
    }
</style>

<nav class="navbar navbar-default navbar-custom-gradient" role="navigation">
    <div class="container-fluid">
        <div class="navbar-header">
            <div class="row visible-xs">
                <div class="col-xs-6 visible-xs">
                    <img src="<?php echo e(gambar_desa($desa['logo'])); ?>" class="cardz hidden-lg hidden-md" width="30" align="left" alt="<?php echo e($desa['nama_desa']); ?>" />
                </div>
                <div class="col-xs-6 visible-xs">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
            </div>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
            <ul class="nav navbar-nav custom_nav">
                <!-- <li class="dropdown"><a href="<?php echo e(site_url()); ?>">Beranda</a></li> -->
                <?php echo createDropdownMenu(menu_tema()); ?>

            </ul>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\OpenSID-2509.0.0\/storage/app/themes/natra/resources/views/partials/menu_head.blade.php ENDPATH**/ ?>