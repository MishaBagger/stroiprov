<?php

/**
 * Шаблон одиночной записи программы дополнительного образования
 */

get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();
?>

        <main class="bg-primary-50 min-h-screen py-12 md:py-16">

            <div class="container mx-auto px-4">

                <!-- Хлебные крошки -->
                <nav class="text-sm text-primary-700 mb-6">
                    <a href="<?php echo esc_url(home_url('/')); ?>"
                        class="hover:text-primary-500">
                        Главная
                    </a>
                    <span class="mx-2">/</span>
                    <a href="<?php echo esc_url(home_url('/additional-education/')); ?>"
                        class="hover:text-primary-500">
                        Программы дополнительного образования
                    </a>
                    <span class="mx-2">/</span>
                    <span class="font-semibold">
                        <?php the_title(); ?>
                    </span>
                </nav>

                <!-- Заголовок -->
                <section class="bg-white rounded-2xl shadow-xl p-6 md:p-10 mb-8 border border-gray-100">

                    <hr class="w-full h-1 bg-linear-to-r from-primary-500 to-secondary rounded-full mb-6 border-0">

                    <h1 class="text-3xl sm:text-4xl font-bold text-primary-900 font-arimo mb-5">
                        <?php the_title(); ?>
                    </h1>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="mb-6">
                            <?php the_post_thumbnail('large', [
                                'class' => 'w-100 max-h-100 object-cover rounded-xl shadow-lg mt-10'
                            ]); ?>
                        </div>
                    <?php endif; ?>

                </section>


                <?php
                $hours = get_field('program_hours');
                $price = get_field('program_price');
                $file = get_field('program_file');

                // Получаем URL и название документа
                $file_url = '';
                $file_name = '';

                if ($file) {
                    if (is_array($file)) {
                        $file_url = $file['url'];
                        $file_name = $file['filename'] ?: $file['title'];
                    } else {
                        $file_url = wp_get_attachment_url($file);
                        $file_name = basename($file_url);
                    }
                }
                ?>


                <!-- Информация о программе -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">

                    <!-- Продолжительность -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-center gap-4">

                        <div class="w-12 h-12 shrink-0 rounded-xl bg-primary-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm text-gray-500 font-golos mb-1">
                                Продолжительность обучения
                            </p>

                            <p class="text-base sm:text-lg font-bold text-primary-900 font-arimo">
                                <?php echo esc_html($hours ?: 'Не указано'); ?>
                                <?php if ($hours) : ?>
                                    <span class="text-sm font-medium text-primary-600">часов</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Стоимость -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-center gap-4">

                        <div class="w-12 h-12 shrink-0 rounded-xl bg-primary-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm text-gray-500 font-golos mb-1">
                                Стоимость обучения
                            </p>

                            <p class="text-base sm:text-lg font-bold text-primary-600 font-arimo">
                                <?php echo esc_html($price ?: 'Уточняйте'); ?>
                                <?php if ($price && is_numeric($price)) : ?>
                                    <span class="text-sm font-medium">₽</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Документ -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-center gap-4">

                        <div class="w-12 h-12 shrink-0 rounded-xl bg-primary-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M14 3v6h6M9 14h6m-6 4h6" />
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-gray-500 font-golos mb-1">
                                Документ программы
                            </p>

                            <?php if ($file_url) : ?>
                                <a href="<?php echo esc_url($file_url); ?>"
                                    download
                                    target="_blank"
                                    class="text-base sm:text-lg font-bold text-primary-600 font-arimo hover:text-secondary hover:underline underline-offset-4 transition-colors duration-300 break-words">
                                    Скачать документ
                                </a>
                            <?php else : ?>
                                <p class="text-base sm:text-lg font-bold text-gray-400 font-arimo">
                                    Не прикреплён
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>



                <!-- Основной контент -->
                <section class="bg-white rounded-2xl shadow-xl p-6 md:p-10 border border-gray-100">

                    <hr class="w-full h-1 bg-linear-to-r from-primary-500 to-secondary rounded-full mb-6 border-0">

                    <h2 class="text-2xl sm:text-3xl font-bold text-primary-900 font-arimo mb-6">
                        О программе дополнительного образования
                    </h2>

                    <div class="text-base sm:text-lg font-golos text-primary-700 leading-relaxed
                        prose prose-lg max-w-none">

                        <?php the_content(); ?>

                    </div>

                </section>

            </div>

        </main>

<?php
    endwhile;
endif;

get_footer();
