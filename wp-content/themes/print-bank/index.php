
<?php get_header(); ?>

<main>
    <section class="hero">
        <picture>
            <source
                media="(max-width: 600px)"
                srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/Header Image Mobile.jpg'); ?>"
            >
            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/Header Image.jpg'); ?>"
                alt="The Print Bank"
            >
        </picture>

        <nav class="hero-nav">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="#contact">Contact Us</a>
        </nav>

        <img
            class="hero-logo"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/Print Bank Logo.svg'); ?>"
            alt="The Print Bank"
        >
    </section>

    <section class="about">
        <div class="about-content">
            <h1><?php echo esc_html(get_field('about_heading') ?: 'About The Print Bank'); ?></h1>
            <div>
                <?php echo wp_kses_post(get_field('about_text')); ?>
            </div>
        </div>
    </section>

    <section class="services">
        <p>
            Business Cards // Flyers // Posters // Postcards // Gift Tags //
            Stickers // Letterheads // Notebooks // Planners // Greeting Cards //
            Banners // Bookmarks // Signs // Compliment Slips // Vouchers //
            Menus // Roller Banners // Folders // Exhibition Stands
        </p>
    </section>

    <section class="gallery">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/Image 1.jpg'); ?>" alt="Print Bank example 1">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/Image 2.jpg'); ?>" alt="Print Bank example 2">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/Image 3.jpg'); ?>" alt="Print Bank example 3">
    </section>
</main>

<?php get_footer(); ?>
