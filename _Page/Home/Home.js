// Menjalankan interaksi yang hanya dibutuhkan oleh halaman beranda.
$(document).ready(function () {
  // Memuat komentar testimoni ketika modal dibuka dan membersihkan isinya saat ditutup.
  $('#ModalDetailTestimoni').on('show.bs.modal', function (event) {
    const testimonialId = $(event.relatedTarget).data('id');
    $('#FormDetailTestimoni').html('<div class="text-center py-4" role="status"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden">Memuat komentar...</span></div>');

    $.ajax({
      type: 'POST',
      url: '_Page/Home/FormDetailTestimoni.php',
      data: { id_web_testimoni: testimonialId }
    }).done(function (response) {
      $('#FormDetailTestimoni').html(response);
    }).fail(function () {
      $('#FormDetailTestimoni').text('Komentar tidak dapat dimuat. Silakan coba kembali.');
    });
  });

  $('#ModalDetailTestimoni').on('hidden.bs.modal', function () {
    $('#FormDetailTestimoni').empty();
  });

  // Menampilkan pesan yang jelas saat poster tidak tersedia dari respons backend.
  function showPosterFallback($poster) {
    $poster.html('<span class="home-poster-fallback"><i class="bi bi-image" aria-hidden="true"></i><span>Poster tidak tersedia</span></span>');
    $poster.attr('data-poster-state', 'unavailable');
  }

  // Mengambil poster hanya untuk event yang terlihat agar request dan pemuatan awal tetap ringan.
  function loadVisibleEventPosters(swiper) {
    const firstVisibleIndex = swiper.activeIndex;
    const visibleSlideCount = Math.ceil(swiper.params.slidesPerView);

    $(swiper.slides).slice(firstVisibleIndex, firstVisibleIndex + visibleSlideCount).each(function () {
      const $poster = $(this).find('.home-event-poster');
      const eventId = $poster.data('event-id');

      if (!eventId || $poster.attr('data-poster-state')) {
        return;
      }

      $poster.attr('data-poster-state', 'loading');
      $.ajax({
        type: 'POST',
        url: '_Page/Home/EventPoster.php',
        timeout: 20000,
        dataType: 'json',
        data: { id_event: eventId }
      }).done(function (response) {
        if (!response.success || !response.poster) {
          showPosterFallback($poster);
          return;
        }

        const eventName = $poster.closest('.home-event-card').find('.home-card-details > strong').text();
        const $posterImage = $('<img>', { alt: 'Poster ' + eventName });
        $posterImage.on('load', function () {
          $poster.empty().append($posterImage).attr('data-poster-state', 'loaded');
        });
        $posterImage.on('error', function () {
          showPosterFallback($poster);
        });
        $posterImage.attr('src', response.poster);
      }).fail(function () {
        showPosterFallback($poster);
      });
    });
  }

  // Menyambungkan pemuatan poster dengan Swiper yang diinisialisasi oleh skrip utama.
  function initializeEventPosters() {
    const eventSwiperElement = document.querySelector('.home-event-swiper');
    const eventSwiper = eventSwiperElement ? eventSwiperElement.swiper : null;

    if (!eventSwiper) {
      return;
    }

    loadVisibleEventPosters(eventSwiper);
    eventSwiper.on('slideChangeTransitionEnd', function () {
      loadVisibleEventPosters(eventSwiper);
    });
    eventSwiper.on('breakpoint', function () {
      loadVisibleEventPosters(eventSwiper);
    });
  }

  // Tetap menjalankan pemuatan poster bila skrip masuk setelah event load selesai.
  if (document.readyState === 'complete') {
    initializeEventPosters();
  } else {
    $(window).one('load', initializeEventPosters);
  }
});
