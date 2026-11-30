const menuBtn = document.querySelector('#menu-btn');
const navbar = document.querySelector('.navbar');
const icon = menuBtn.querySelector('i');

menuBtn.addEventListener('click', () => {
    navbar.classList.toggle('active');
    icon.classList.toggle('fa-bars');
    icon.classList.toggle('fa-times');
});

// يقفل القايمة 
navbar.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
        navbar.classList.remove('active');
        icon.classList.add('fa-bars');
        icon.classList.remove('fa-times');
    });
});



//           ai
new Swiper('.review-slider', {
    loop: true,
    grabCursor: true,
    spaceBetween: 20,
    slidesPerView: 1,
    autoplay: {
        delay: 3500,
        disableOnInteraction: false
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true
    },
    breakpoints: {
        768: { slidesPerView: 2 }
    }
});
// بيعرض رسالة لما الحجز يتم 
const params = new URLSearchParams(window.location.search);

if (params.get("success") === "1") {
    alert("Thank you! Your booking has been received.");

    // نشيل ?success=1 من الرابط عشان الرسالة متتكررش مع الـ refresh
    history.replaceState(null, "", window.location.pathname + window.location.hash);
}