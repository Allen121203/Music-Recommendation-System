// File: assets/js/dashboard.js
$(function () {
  // -----------------------------
  // State & DOM
  // -----------------------------
  const state = {
    view: null,
    recoSongs: [],
    likedSongs: [],
    recoPlaylists: [],
    myPlaylists: [],
    playlistSongs: [],
    currentPlaylistId: null,
    _backView: null
  };
  const $content = $('#contentArea');
  const $sidebarLinks = $('.sidebar .nav-link');

  // -----------------------------
  // Sort options
  // -----------------------------
  const SORTS = {
    recoSongs: [
      { value: 'date_desc',   label: 'Date added ↓' },
      { value: 'date_asc',    label: 'Date added ↑' },
      { value: 'title_asc',   label: 'Title ↑' },
      { value: 'title_desc',  label: 'Title ↓' },
      { value: 'artist_asc',  label: 'Artist ↑' },
      { value: 'artist_desc', label: 'Artist ↓' }
    ],
    likedSongs: [
      { value: 'date_desc',   label: 'Recently liked ↓' },
      { value: 'date_asc',    label: 'Recently liked ↑' },
      { value: 'title_asc',   label: 'Title ↑' },
      { value: 'title_desc',  label: 'Title ↓' },
      { value: 'artist_asc',  label: 'Artist ↑' },
      { value: 'artist_desc', label: 'Artist ↓' }
    ],
    recoPlaylists: [
      { value: 'date_desc',   label: 'Date added ↓' },
      { value: 'date_asc',    label: 'Date added ↑' }
    ],
    myPlaylists: [
      { value: 'date_desc',   label: 'Date added ↓' },
      { value: 'date_asc',    label: 'Date added ↑' }
    ],
    playlistSongs: [
      { value: 'date_desc',   label: 'Date added ↓' },
      { value: 'date_asc',    label: 'Date added ↑' },
      { value: 'title_asc',   label: 'Title ↑' },
      { value: 'title_desc',  label: 'Title ↓' },
      { value: 'artist_asc',  label: 'Artist ↑' },
      { value: 'artist_desc', label: 'Artist ↓' }
    ]
  };

  // -----------------------------
  // Utils
  // -----------------------------
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const norm = s => (s || '').toString().toLowerCase();
  const dateVal = (obj, keys) => (keys.find(k => obj && obj[k]) ? new Date(obj[keys.find(k => obj && obj[k])]) : new Date(0));

  const sortByDate = (arr, keys, dir) =>
    arr.slice().sort((a, b) => (dateVal(a, keys) - dateVal(b, keys)) * (dir === 'date_asc' ? 1 : -1));

  function sortArray(arr, mode, { dateKeys } = {}) {
    const cp = arr.slice();
    switch (mode) {
      case 'title_asc':  return cp.sort((a,b)=> norm(a.title).localeCompare(norm(b.title)));
      case 'title_desc': return cp.sort((a,b)=> norm(b.title).localeCompare(norm(a.title)));
      case 'artist_asc': return cp.sort((a,b)=> norm(a.artist).localeCompare(norm(b.artist)));
      case 'artist_desc':return cp.sort((a,b)=> norm(b.artist).localeCompare(norm(a.artist)));
      case 'date_asc':   return sortByDate(cp, dateKeys, 'date_asc');
      case 'date_desc':
      default:           return sortByDate(cp, dateKeys, 'date_desc');
    }
  }

  const matchesSong = (s, q) => !q || ['title','artist','album','genre'].some(k => norm(s[k]).includes(q));
  const matchesPlaylist = (p, q) => !q || norm(p.name).includes(q);

  const optHtml = arr => (arr || []).map(o => `<option value="${o.value}">${o.label}</option>`).join('');

  // -----------------------------
  // UI renderers
  // -----------------------------
  function headerHtml({ title, view, extraRight = '' }) {
    return `
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0">${title}</h4>
        <div class="d-flex align-items-center" style="gap:.5rem;">
          <input type="text" id="dashSearch" class="form-control" placeholder="Search..." style="min-width:260px;">
          <select id="dashSort" class="form-select" style="width:auto;">${optHtml(SORTS[view])}</select>
          ${extraRight}
        </div>
      </div>
      <div id="listWrap"></div>`;
  }

  function playlistSongsHeaderHtml() {
    return `
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center">
          <button class="btn btn-sm btn-secondary me-2" id="backBtn">←</button>
          <h4 class="mb-0">Playlist Songs</h4>
        </div>
        <div class="d-flex align-items-center" style="gap:.5rem;">
          <input type="text" id="dashSearch" class="form-control" placeholder="Search..." style="min-width:260px;">
          <select id="dashSort" class="form-select" style="width:auto;">${optHtml(SORTS.playlistSongs)}</select>
        </div>
      </div>
      <div id="listWrap"></div>`;
  }

  function renderSongList(list, { showRemoveFromPl = false, playlistId = null } = {}) {
    if (!list?.length) return `<div class="text-muted">No songs found.</div>`;
    const items = list.map(s => {
      const liked = Number(s.liked);
      const likes = Number(s.likes || 0);
      const right = `
        <div class="d-flex align-items-center" style="gap:.5rem;">
          <span class="me-2 small likes-counter">${likes} like${likes === 1 ? '' : 's'}</span>
          <span class="rating-heart ${liked ? 'active' : ''}" data-song="${s.id}" aria-pressed="${liked ? 'true' : 'false'}">&#x2764;&#xFE0E;</span>
          ${showRemoveFromPl
            ? `<button class="btn btn-sm btn-danger removeFromPl" data-song="${s.id}" data-pl="${playlistId}">- Remove</button>`
            : `<button class="btn btn-sm btn-primary add-to-playlist" data-song="${s.id}">+ Playlist</button>`}
        </div>`;
      return `
        <div class="list-group-item d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <img src="uploads/albums/${esc(s.album_photo)}" alt="Album" class="rounded me-3" style="width:64px;height:64px;object-fit:cover;">
            <div>
              <div class="fw-semibold">${esc(s.title)}</div>
              <div class="text-muted small">${esc(s.artist)}${s.genre ? ` • ${esc(s.genre)}` : ''}</div>
            </div>
          </div>
          ${right}
        </div>`;
    }).join('');
    return `<div class="list-group">${items}</div>`;
  }

  function renderPlaylistCards(list, { recommended }) {
    if (!list?.length) return '<p class="text-muted">No playlists found.</p>';
    const cards = list.map(pl => `
      <div class="col-12 col-sm-6 col-md-4">
        <div class="card mb-3 p-2 h-100 d-flex flex-column ${recommended ? 'recPlaylistCard' : 'playlistCard'}" data-id="${pl.id}">
          <img src="uploads/albums/default_playlist.jpg" class="card-img-top" alt="Playlist">
          <div class="card-body flex-grow-1 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="mb-0">${esc(pl.name)}</h5>
              ${recommended
                ? `<button class="btn btn-sm btn-success savePlaylist" data-id="${pl.id}" title="Add to playlists">+</button>`
                : `<button class="btn btn-sm btn-danger delPlaylist" data-id="${pl.id}">-</button>`}
            </div>
            <p class="text-muted mb-0 mt-auto">${pl.song_count} song(s)</p>
          </div>
        </div>
      </div>`).join('');
    return `<div class="row g-3">${cards}</div>`;
  }

  // -----------------------------
  // View config
  // -----------------------------
  const VIEW_CFG = {
    recoSongs: {
      title: 'Recommended Songs',
      key: 'recoSongs',
      filter: matchesSong,
      sort: (arr, dir) => sortArray(arr, dir, { dateKeys: ['created_at'] }),
      defaultSort: 'date_desc',
      header: () => headerHtml({ title: 'Recommended Songs', view: 'recoSongs' })
    },
    likedSongs: {
      title: 'Liked Songs',
      key: 'likedSongs',
      filter: matchesSong,
      sort: (arr, dir) => sortArray(arr, dir, { dateKeys: ['liked_at'] }),
      defaultSort: 'date_desc',
      header: () => headerHtml({ title: 'Liked Songs', view: 'likedSongs' })
    },
    recoPlaylists: {
      title: 'Recommended Playlists',
      key: 'recoPlaylists',
      filter: matchesPlaylist,
      sort: (arr, dir) => sortByDate(arr, ['created_at'], dir),
      defaultSort: 'date_desc',
      header: () => headerHtml({ title: 'Recommended Playlists', view: 'recoPlaylists' })
    },
    myPlaylists: {
      title: 'My Playlists',
      key: 'myPlaylists',
      filter: matchesPlaylist,
      sort: (arr, dir) => sortByDate(arr, ['created_at'], dir),
      defaultSort: 'date_desc',
      header: () => headerHtml({
        title: 'My Playlists',
        view: 'myPlaylists',
        extraRight: '<button class="btn btn-primary" id="createPlBtn">+Create</button>'
      })
    },
    playlistSongs: {
      title: 'Playlist Songs',
      key: 'playlistSongs',
      filter: matchesSong,
      sort: (arr, dir) => sortArray(arr, dir, { dateKeys: ['added_at','created_at'] }),
      defaultSort: 'date_desc',
      header: () => playlistSongsHeaderHtml()
    }
  };

  // -----------------------------
  // Rendering (apply filters/sort)
  // -----------------------------
  function applyAndRender({ controls = false } = {}) {
    const cfg = VIEW_CFG[state.view];
    if (!cfg) return;

    // Build header (once per switch) & set control values if needed
    if (controls) $content.html(cfg.header());

    const q = ($('#dashSearch').val() || '').trim().toLowerCase();
    const dir = $('#dashSort').val() || cfg.defaultSort;

    const dataset = (state[cfg.key] || []).filter(x => cfg.filter(x, q));
    const sorted = cfg.sort(dataset, dir);

    if (state.view === 'recoPlaylists' || state.view === 'myPlaylists') {
      $('#listWrap').html(renderPlaylistCards(sorted, { recommended: state.view === 'recoPlaylists' }));
    } else {
      const canRemove = state.view === 'playlistSongs' && state._backView === 'myPlaylists';
      $('#listWrap').html(renderSongList(sorted, {
        showRemoveFromPl: canRemove,
        playlistId: canRemove ? state.currentPlaylistId : null
      }));
    }
  }

  // -----------------------------
  // API helpers
  // -----------------------------
  const post = (data, cb) =>
    $.post('ajax/user_actions.php', data, cb, 'json');

  function load(view, arg) {
    switch (view) {
      case 'recoSongs':
        post({ action: 'get_songs', query: '', sort: '' }, rows => {
          state.recoSongs = Array.isArray(rows) ? rows : [];
          state.view = 'recoSongs';
          applyAndRender({ controls: true });
        });
        break;

      case 'recoPlaylists':
        post({ action: 'recommendations' }, res => {
          state.recoPlaylists = Array.isArray(res?.playlists) ? res.playlists : [];
          state.view = 'recoPlaylists';
          applyAndRender({ controls: true });
        });
        break;

      case 'myPlaylists':
        post({ action: 'get_user_playlists' }, rows => {
          state.myPlaylists = Array.isArray(rows) ? rows : [];
          state.view = 'myPlaylists';
          applyAndRender({ controls: true });
        });
        break;

      case 'likedSongs':
        post({ action: 'get_liked_songs' }, rows => {
          state.likedSongs = Array.isArray(rows) ? rows : [];
          state.view = 'likedSongs';
          applyAndRender({ controls: true });
        });
        break;

      case 'playlistSongs':
        post({ action: 'get_playlist_songs', playlist_id: arg }, rows => {
          state.playlistSongs = Array.isArray(rows) ? rows : [];
          state.currentPlaylistId = arg;
          state.view = 'playlistSongs';
          applyAndRender({ controls: true });
        });
        break;
    }
  }

  // -----------------------------
  // Events
  // -----------------------------
  const setActive = $el => { $sidebarLinks.removeClass('active'); $el.addClass('active'); };

  // Default view: Recommended Songs
  $('#loadRecs').on('click', function () { setActive($(this)); load('recoSongs'); }).trigger('click');
  $('#loadPlaylists').on('click', function () { setActive($(this)); load('recoPlaylists'); });
  $('#loadMine').on('click', function () { setActive($(this)); load('myPlaylists'); });
  $('#loadLiked').on('click', function () { setActive($(this)); load('likedSongs'); });

  // Live search/sort (no header rebuild)
  $(document).on('input', '#dashSearch', () => applyAndRender({ controls: false }));
  $(document).on('change', '#dashSort', () => applyAndRender({ controls: false }));

  // Open playlist songs (recommended)
  $(document).on('click', '.recPlaylistCard', function () {
    state._backView = 'recoPlaylists';
    load('playlistSongs', $(this).data('id'));
  });

  // Open playlist songs (my playlists)
  $(document).on('click', '.playlistCard', function () {
    state._backView = 'myPlaylists';
    load('playlistSongs', $(this).data('id'));
  });

  // Back button in playlist songs
  $(document).on('click', '#backBtn', () =>
    (state._backView === 'recoPlaylists' ? $('#loadPlaylists') : $('#loadMine')).trigger('click')
  );

  // Create playlist
  $(document).on('click', '#createPlBtn', function () {
    const name = prompt('Enter playlist name:');
    if (!name) return;
    post({ action: 'create_playlist', name }, res => {
      if (res?.success) $('#loadMine').trigger('click');
    });
  });

  // Delete playlist
  $(document).on('click', '.delPlaylist', function (e) {
    e.stopPropagation();
    if (!confirm('Delete this playlist?')) return;
    post({ action: 'delete_playlist', id: $(this).data('id') }, res => {
      if (res?.success) $('#loadMine').trigger('click');
    });
  });

  // Save (clone) recommended playlist
  $(document).on('click', '.savePlaylist', function (e) {
    e.stopPropagation();
    post({ action: 'save_playlist', playlist_id: $(this).data('id') }, res => {
      alert(res && res.success ? 'Playlist saved to your account.' : 'Could not save playlist.');
    });
  });

  // Remove song from a playlist
  $(document).on('click', '.removeFromPl', function () {
    const sid = $(this).data('song');
    const pid = $(this).data('pl');
    post({ action: 'remove_from_playlist', playlist_id: pid, song_id: sid }, res => {
      if (res?.success) load('playlistSongs', state.currentPlaylistId);
    });
  });

  // Let like.js refresh liked view live after heart toggles
  window.renderLikedSongs = function (songs) {
    state.likedSongs = Array.isArray(songs) ? songs : [];
    if (state.view === 'likedSongs') applyAndRender({ controls: false });
  };
});
