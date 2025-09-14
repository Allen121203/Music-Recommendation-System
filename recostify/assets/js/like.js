// File: assets/js/rating.js
$(document).on('click', '.rating-heart', function (e) {
  e.preventDefault();
  e.stopPropagation();

  const heart    = $(this);
  const songId   = heart.data('song');
  const willLike = !heart.hasClass('active'); // toggle intention
  const $counter = heart.closest('.d-flex').find('.likes-counter'); // span.like counter

  function bump(n) {
    if (!$counter.length) return;
    const text = $counter.text().trim();
    const m = text.match(/^(\d+)/);
    let current = m ? parseInt(m[1],10) : 0;
    current = Math.max(0, current + n);
    $counter.text(`${current} like${current===1?'':'s'}`);
  }

  if (willLike) {
    // LIKE
    $.post('ajax/user_actions.php', {
      action: 'rate_song',
      song_id: songId,
      rating: 1
    }, function (res) {
      if (res && res.success) {
        heart.addClass('active').attr('aria-pressed', 'true');
        bump(+1);
      }
    }, 'json');

  } else {
    // UNLIKE (confirm)
    if (!confirm('Remove from liked songs?')) return;

    $.post('ajax/user_actions.php', {
      action: 'rate_song',
      song_id: songId,
      rating: 0
    }, function (res) {
      if (res && res.success) {
        heart.removeClass('active').attr('aria-pressed', 'false');
        bump(-1);
      }
    }, 'json');
  }
});
