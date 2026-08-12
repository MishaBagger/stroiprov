<?php
get_header();
?>

<?php
$page_id = get_the_ID();
$bg_image = get_field('background_image', $page_id);
$bg_url = $bg_image ? wp_get_attachment_image_url($bg_image, 'full') : '';
?>


<div class="container mx-auto mt-5 px-4 relative z-10 text-center">
    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-primary-900 font-arimo">Вакансии работодателей</h1>
    <div class="w-20 h-1 bg-primary-500 mx-auto mt-4 rounded-full"></div>
    <p class="text-base sm:text-lg md:text-xl text-primary-700 my-4 font-golos max-w-3xl mx-auto">
        Актуальные вакансии от наших партнёров
    </p>
</div>

<section class="py-16 bg-primary-50">
    <div class="container mx-auto px-4">

        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;

        $vacancies = new WP_Query([
            'post_type'      => 'vacancies',
            'posts_per_page' => 9,
            'paged'          => $paged,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        ?>

        <?php if ($vacancies->have_posts()) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($vacancies->have_posts()) : $vacancies->the_post();
                    $company = get_field('vacancy_company');
                    $file = get_field('vacancy_file');
                    $file_url = $file ? wp_get_attachment_url($file) : '';
                    $file_name = $file ? basename($file_url) : '';
                ?>
                    <article class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-shadow duration-300 overflow-hidden border border-gray-100 group flex flex-col">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="relative h-48 overflow-hidden">
                                <img src="<?php the_post_thumbnail_url('medium'); ?>"
                                    alt="<?php the_title(); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        <?php else : ?>
                            <div class="h-48 bg-primary-100 flex items-center justify-center">
                                <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        <?php endif; ?>

                        <div class="p-6 flex flex-col flex-1">
                            <?php if ($company) : ?>
                                <p class="text-sm text-primary-500 font-semibold font-golos"><?php echo esc_html($company); ?></p>
                            <?php endif; ?>
                            <h3 class="text-xl font-bold text-primary-800 font-arimo mt-1">
                                <a href="<?php the_permalink(); ?>" class="hover:text-primary-500 transition">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <p class="text-gray-600 font-golos mt-2 text-sm line-clamp-3 flex-1">
                                <?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 25, '...'); ?>
                            </p>
                            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between flex-wrap gap-2">
                                <a href="<?php the_permalink(); ?>" class="text-primary-500 hover:text-primary-400 font-semibold transition">
                                    Подробнее →
                                </a>
                                <?php if ($file_url) : ?>
                                    <a href="<?php echo esc_url($file_url); ?>" download class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-primary-500 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <?php echo esc_html($file_name); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php if ($vacancies->max_num_pages > 1) : ?>
                <div class="mt-12 flex justify-center">
                    <nav class="flex items-center gap-2">
                        <?php
                        echo paginate_links([
                            'total'     => $vacancies->max_num_pages,
                            'current'   => $paged,
                            'prev_text' => '<span class="px-4 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 transition">←</span>',
                            'next_text' => '<span class="px-4 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 transition">→</span>',
                            'mid_size'  => 2,
                        ]);
                        ?>
                    </nav>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <div class="text-center py-12 bg-white rounded-2xl shadow-lg border border-gray-100">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <p class="text-gray-500 font-golos text-lg">Вакансий пока нет</p>
                <p class="text-gray-400 font-golos text-sm mt-1">Следите за обновлениями</p>
            </div>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>

<?php get_footer(); ?>