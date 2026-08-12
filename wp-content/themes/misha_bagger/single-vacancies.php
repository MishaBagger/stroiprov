<?php
get_header();
?>

<?php
$company = get_field('vacancy_company');
$file = get_field('vacancy_file');
$file_url = $file ? wp_get_attachment_url($file) : '';
$file_name = $file ? basename($file_url) : '';
?>


<div class="container mx-auto mt-5 px-4 relative z-10 text-center">
    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-primary-900 font-arimo"><?php the_title(); ?></h1>
    <?php if ($company) : ?>
        <p class="text-primary-300 font-golos text-lg mt-2"><?php echo esc_html($company); ?></p>
    <?php endif; ?>
    <div class="w-20 h-1 bg-primary-500 mx-auto mt-4 rounded-full"></div>
    <div class="flex items-center justify-center gap-4 text-primary-700 my-4 font-golos">
        <span>Опубликовано: <?php echo get_the_date('d.m.Y'); ?></span>
    </div>
</div>

<section class="py-16 bg-primary-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12 border border-gray-100">

            <?php if (has_post_thumbnail()) : ?>
                <div class="mb-8 rounded-xl overflow-hidden">
                    <img src="<?php the_post_thumbnail_url('large'); ?>"
                        alt="<?php the_title(); ?>"
                        class="w-full h-auto object-cover">
                </div>
            <?php endif; ?>

            <div class="prose prose-lg max-w-none font-golos text-gray-700 leading-relaxed">
                <?php the_content(); ?>
            </div>

            <div class="mt-8 pt-8 border-t border-gray-200 flex flex-wrap items-center justify-between gap-4">
                <a href="<?php echo home_url('/vacancies/'); ?>"
                    class="inline-flex items-center text-primary-500 hover:text-primary-400 font-semibold transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Все вакансии
                </a>

                <?php if ($file_url) : ?>
                    <a href="<?php echo esc_url($file_url); ?>" download class="inline-flex items-center gap-2 bg-primary-500 hover:bg-primary-400 text-white font-semibold py-2.5 px-6 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Скачать файл вакансии
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>