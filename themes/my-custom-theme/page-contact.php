<style>
.form {
    background-color: white;
}

/* Contact form layout */
.wp-form {
    width: 100%;
    gap: 14px !important;
}

.wp-form p {
    margin-bottom: 0 !important;
    width: 100%;
}

.wp-form .form-group-wrapper {
    display: flex;
    gap: 12px;
    width: 100%;
}

.wp-form .form-group-wrapper>p {
    flex: 1;
    min-width: 0;
}

/* Input styling */
.wp-form input:not([type="submit"]),
.wp-form textarea {
    width: 100%;
    min-width: 0;
    padding: 12px 14px;
    border: 1px solid #dedede;
    border-radius: var(--rounded-border);
    background-color: #fff;
    font-family: "Titillium Web";
    font-size: 0.9rem;
    box-sizing: border-box;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.wp-form input:not([type="submit"]) {
    height: 48px;
}

.wp-form textarea {
    min-height: 110px;
    resize: vertical;
}

.wp-form input::placeholder,
.wp-form textarea::placeholder {
    color: rgb(143, 143, 143);
    font-size: 0.9rem;
    opacity: 1;
}

/* Focus state */
.wp-form input:focus,
.wp-form textarea:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.06);
}

/* Company name full width */
.wp-form .company-name-wrapper,
.wp-form .company-name-wrapper>p {
    width: 100%;
    flex: 1 1 100%;
}

/* Submit button */
.submit-btn-wrapper {
    height: 50px;
    width: fit-content;
    margin-top: 4px;
}

.submit-btn-wrapper input {
    font-size: 0.9rem;
    font-family: "Titillium Web";
    font-weight: 600;
    min-width: 10rem !important;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    white-space: nowrap;
    padding: 13px 32px;
    text-align: center;
    text-decoration: none;
    transition: background-color 0.3s, color 0.3s;
    border-radius: var(--rounded-border);
    background-color: var(--color-primary);
    color: white;
    border: none !important;
    cursor: pointer;
}

.submit-btn-wrapper input:hover {
    opacity: 0.9;
}

/* Contact page buttons */
.contact-page-btn-container,
.contact-us-btn-container {
    width: fit-content;
}

/* Validation messages */
.wp-form .wpcf7-not-valid-tip {
    font-size: 0.8rem;
    margin-top: 4px;
}

.wp-form .wpcf7-response-output {
    margin: 12px 0 0;
    padding: 10px 12px;
    font-size: 0.9rem;
}

/* Tablet */
@media (max-width: 991px) {
    .submit-btn-wrapper {
        width: 100%;
    }

    .submit-btn-wrapper input {
        width: 100%;
    }

    .contact-page-btn-container,
    .contact-us-btn-container {
        width: 100%;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .wp-form .form-group-wrapper {
        flex-direction: column !important;
        gap: 14px;
    }

    .wp-form .form-group-wrapper>p {
        width: 100%;
        flex: 1 1 100%;
    }

    .wp-form input:not([type="submit"]) {
        height: 48px;
    }

    .submit-btn-wrapper {
        width: 100%;
    }

    .submit-btn-wrapper input {
        width: 100%;
    }
}
</style>


<div class="">
    <div class="site-main-content">
        <?php the_content(); ?>
    </div>
    <div class="container pb-5">
        <div class="row gx-5">
            <div class="col-12 col-lg-6">
                <div class="row">
                    <div class="d-flex flex-column gap-3">
                        <h2 class="fw-semibold">
                            <?php echo esc_html(get_field('contact_page_header')); ?>
                        </h2>
                        <p class="mb-0 w-md-75">
                            <?php echo esc_html(get_field('contact_page_paragraph')); ?>
                        </p>

                        <span class="mt-4"><?php get_template_part('partials/call-us-btn'); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 mt-5 mt-lg-0">
                <div class="form shadow custom-rounded p-3 p-md-4 d-flex flex-column">
                    <h3 class="fw-semibold">
                        <?php echo esc_html(get_field('contact_page_form_header')); ?>
                    </h3>
                    <span class=""><?php echo esc_html(get_field('contact_page_form_text')); ?></span>
                    <?php echo do_shortcode('[contact-form-7 id="d715a6d" title="Untitled"]'); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="light-grey-container pt-5 pb-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-md-12 col-lg-5">
                    <h2>
                        <?php echo esc_html(get_field('contact_page_company_bio_header')); ?>
                    </h2>
                    <p class="mt-4">
                        <?php echo esc_html(get_field('contact_page_company_bio_text')); ?>
                    </p>
                    <div class="mt-4 pt-3 contact-page-btn-container">
                        <?php
$btn_text = esc_html(get_field('get_directions_btn_text'));
$btn_url  = esc_url(get_field('get_directions_btn_link_url'));

echo do_shortcode('[button variant="primary" link="' . $btn_url . '"]' . $btn_text . '[/button]');
?>
                    </div>
                </div>

                <div class="col-md-12 col-lg-7 mt-5 mt-lg-0">
                    <img class="custom-rounded w-100 img-fluid"
                        src="<?php echo esc_url(get_field('contact_page_company_photo')); ?>" />
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="container w-100 pt-5 pb-5">
    <?php
get_template_part('partials/map');
?>
</div>