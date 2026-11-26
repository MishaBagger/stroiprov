<?php
/*
Template Name: Контакты
*/
get_header();

// Получаем ID главной страницы, чтобы взять оттуда контакты (если не хочешь дублировать ACF поля)
$home_page = get_page_by_path('main');
$page_id = $home_page ? $home_page->ID : get_the_ID();
?>

<main class="pt-10">
    <!-- Контакты центра (скопировано 1 в 1) -->
    <section class="bg-primary-50 py-16">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-900 py-5 mb-12 text-center font-arimo">
            <?php the_field('section_4', $page_id); ?>
        </h2>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 md:p-10 transition-all duration-300 container mx-auto">

            <div class="text-center border-b border-gray-200 pb-6 mb-6">
                <?php the_field('content_section_4', $page_id); ?>
            </div>

            <?php
            $contacts = get_field('contacts', $page_id);

            if ($contacts) :
                $address = $contacts['address'] ?? [];
                $phones = $contacts['phones'] ?? [];
                $emails = $contacts['emails'] ?? [];
                $socials = $contacts['socials'] ?? [];

                $address_json = $address['description'] ?? [];
                $address_items = json_decode($address_json, true);

                $phones_json = $phones['description'] ?? [];
                $phones_items = json_decode($phones_json, true);

                $emails_json = $emails['description'] ?? [];
                $emails_items = json_decode($emails_json, true);
            ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="flex items-start space-x-4 p-4 bg-primary-50 rounded-xl hover:bg-primary-100 transition duration-300">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary-800 text-sm uppercase tracking-wider font-sans">
                                <?php echo esc_html($address['title'] ?? 'Адрес'); ?></h4>
                            <ul>
                                <?php if ($address_items && is_array($address_items)) :
                                    foreach ($address_items as $item) :
                                        $address_text = !empty($item['address']) ? $item['address'] : 'Адрес';
                                ?>
                                        <li class="text-primary-700 font-golos my-2"><?php echo esc_html($address_text); ?></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-primary-50 rounded-xl hover:bg-primary-100 transition duration-300">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary-800 text-sm uppercase tracking-wider font-sans"><?php echo esc_html($phones['title'] ?? 'Телефоны'); ?></h4>
                            <ul>
                                <?php if ($phones_items && is_array($phones_items)) :
                                    foreach ($phones_items as $item) :
                                        $phone = !empty($item['phone']) ? $item['phone'] : '(8172) 27-93-18';
                                        $link = !empty($item['link']) ? $item['link'] : '8172279318';
                                ?>
                                        <li class="my-2 text-primary-700 font-golos hover:text-primary-500 hover:pl-2 transition-all duration-300 flex items-center"><span class="w-1.5 h-1.5 bg-primary-400 rounded-full block shrink-0 mr-2"></span><a href="tel:<?php echo esc_attr($link); ?>"><?php echo esc_html($phone); ?></a></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-primary-50 rounded-xl hover:bg-primary-100 transition duration-300">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary-800 text-sm uppercase tracking-wider font-sans"><?php echo esc_html($emails['title'] ?? 'Email'); ?></h4>
                            <ul>
                                <?php if ($emails_items && is_array($emails_items)) :
                                    foreach ($emails_items as $item) :
                                        $email_text = !empty($item['email']) ? $item['email'] : 'stroiprov@mail.ru';
                                ?>
                                        <li class="my-2 text-primary-700 font-golos hover:text-primary-500 hover:pl-2 transition-all duration-300 flex items-center"><span class="w-1.5 h-1.5 bg-primary-400 rounded-full block shrink-0 mr-2"></span><a href="mailto:<?php echo esc_attr($email_text); ?>"><?php echo esc_html($email_text); ?></a></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-primary-50 rounded-xl hover:bg-primary-100 transition duration-300">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-primary-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.477 2 2 6.477 2 12c0 4.237 2.636 7.855 6.356 9.312-.087-.791-.167-2.005.035-2.868.182-.78 1.172-4.971 1.172-4.971s-.299-.599-.299-1.484c0-1.391.806-2.428 1.809-2.428.853 0 1.265.64 1.265 1.408 0 .858-.546 2.14-.828 3.328-.236.995.499 1.807 1.481 1.807 1.777 0 3.143-1.874 3.143-4.579 0-2.394-1.72-4.068-4.177-4.068-2.845 0-4.515 2.134-4.515 4.34 0 .859.331 1.781.744 2.282.082.099.094.186.068.286-.076.315-.244.994-.278 1.135-.043.183-.145.222-.334.133-1.249-.581-2.03-2.407-2.03-3.874 0-3.154 2.292-6.052 6.608-6.052 3.469 0 6.165 2.472 6.165 5.776 0 3.447-2.173 6.22-5.19 6.22-1.013 0-1.965-.526-2.29-1.148 0 0-.501 1.908-.623 2.378-.226.868-.835 1.958-1.244 2.623.937.288 1.931.443 2.963.443 5.523 0 10-4.477 10-10S17.523 2 12 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary-800 text-sm uppercase tracking-wider font-sans"><?php echo esc_html($socials['title'] ?? 'Соцсети'); ?></h4>
                            <ul class="space-y-2 my-2">
                                <?php for ($i = 1; $i <= 3; $i++) : 
                                    $social = $socials["social_$i"] ?? null;
                                    if (!empty($social['url'])) : ?>
                                        <li class="my-2 text-primary-500 font-golos hover:text-secondary hover:pl-2 transition-all duration-300 flex items-center">
                                            <span class="w-1.5 h-1.5 bg-primary-400 rounded-full block shrink-0 mr-2"></span>
                                            <a href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener noreferrer">
                                                <?php echo !empty($social['title']) ? esc_html($social['title']) : 'Соцсеть'; ?>
                                            </a>
                                        </li>
                                    <?php endif; 
                                endfor; ?>
                            </ul>
                        </div>
                    </div>

                </div>
            <?php endif; ?>

            <div class="mt-8 p-6 bg-primary-50 rounded-xl border border-primary-100">
                <h4 class="text-lg font-bold text-primary-800 font-arimo">✉️ Как отправить заявку</h4>
                <p class="text-primary-700 mt-1 font-golos">
                    Вы можете отправить заявку нам на электронный адрес <strong class="text-primary-600"><?php echo esc_html($email_text ?? 'stroiprov@mail.ru'); ?></strong>,
                    через форму обратной связи или позвонить по указанным телефонам.
                </p>
            </div>

            <div class="mt-6 p-4 bg-gray-100 rounded-xl text-center">
                <p class="text-gray-600 text-sm font-golos">
                    🗺️ На карте отмечены все ключевые объекты: учебный центр, полигон, хостел,
                    медицинский кабинет и технический надзор — для вашего удобства.
                </p>
                <?php $map_link = get_field('map_link', $page_id); ?>
                <a href="<?php echo $map_link ? esc_url($map_link) : '#'; ?>" target="_blank" class="inline-block mt-3 text-primary-500 hover:text-primary-400 font-semibold font-golos transition">
                    Смотреть на Яндекс.Картах →
                </a>
            </div>
            <div class="container mx-auto flex justify-center my-5">
                <?php
                $map_url = get_field('map_url', $page_id);
                if ($map_url) :
                ?>
                    <iframe
                        src="<?php echo esc_url($map_url); ?>"
                        frameborder="0"
                        allowfullscreen="true"
                        allow="geolocation"
                        style="display: block; width: 100%; max-width: 800px; height: 400px"
                        class="md:height: 500px; lg:height: 600px;">
                    </iframe>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>