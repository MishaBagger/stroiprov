document.addEventListener('DOMContentLoaded', function() {
    const cookieNotice = document.getElementById('cookie-notice');
    const cookieAccept = document.getElementById('cookie-accept');


    function loadMetrika() {
        if (window.metrikaLoaded) return;
        window.metrikaLoaded = true;

        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=112284470', 'ym');

        ym(112284470, 'init', {
            ssr:true,
            webvisor:true,
            clickmap:true,
            ecommerce:"dataLayer",
            referrer: document.referrer,
            url: location.href,
            accurateTrackBounce:true,
            trackLinks:true
        });

        const noscript = document.createElement('noscript');
        noscript.innerHTML = '<div><img src="https://mc.yandex.ru/watch/112284470" style="position:absolute; left:-9999px;" alt="" /></div>';
        document.body.appendChild(noscript);
    }


    if (localStorage.getItem('cookie_accept') === 'true') {
        loadMetrika();
    } else {

        cookieNotice.classList.remove('pointer-events-none', 'hidden', 'translate-y-10', 'opacity-0');
        cookieNotice.classList.add('translate-y-0', 'opacity-100');
    }

    cookieAccept.addEventListener('click', function() {
        localStorage.setItem('cookie_accept', 'true');
        cookieNotice.classList.add('hidden', 'translate-y-10', 'opacity-0', 'pointer-events-none');
        loadMetrika();
    });
});