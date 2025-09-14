// File: assets/js/admin.js
(function ($, window) {
  'use strict';

  // Utils
  const esc = s => String(s ?? '').replace(/[&<>\"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','\"':'&quot;',"'":'&#39;'}[c]));
  const norm = s => String(s ?? '').toLowerCase();
  const dval = d => (d ? new Date(d) : new Date(0));
  const cmp = (a,b) => a.localeCompare(b);

  const SONG_SORTS = [
    { value: 'date_desc',   label: 'Date added ↓' },
    { value: 'date_asc',    label: 'Date added ↑' },
    { value: 'title_asc',   label: 'Title ↑' },
    { value: 'title_desc',  label: 'Title ↓' },
    { value: 'artist_asc',  label: 'Artist ↑' },
    { value: 'artist_desc', label: 'Artist ↓' }
  ];
  const PL_GRID_SORTS = [
    { value: 'date_desc', label: 'Date added ↓' },
    { value: 'date_asc',  label: 'Date added ↑' }
  ];
  const createOptions = arr => (arr||[]).map(o=>`<option value="${o.value}">${o.label}</option>`).join('');

  const sortSongs = (list, mode, dateKey='created_at') => {
    const a = list.slice();
    switch (mode) {
      case 'title_asc':  return a.sort((x,y)=> cmp(norm(x.title),  norm(y.title)));
      case 'title_desc': return a.sort((x,y)=> cmp(norm(y.title),  norm(x.title)));
      case 'artist_asc': return a.sort((x,y)=> cmp(norm(x.artist), norm(y.artist)));
      case 'artist_desc':return a.sort((x,y)=> cmp(norm(y.artist), norm(x.artist)));
      case 'date_asc':   return a.sort((x,y)=> dval(x[dateKey]) - dval(y[dateKey]));
      case 'date_desc':
      default:           return a.sort((x,y)=> dval(y[dateKey]) - dval(x[dateKey]));
    }
  };
  const sortPlaylists = (list, mode, dateKey='created_at') =>
    list.slice().sort((x,y)=> (mode==='date_asc' ? 1 : -1) * (dval(x[dateKey]) - dval(y[dateKey])));

  const matchesSong = (s,q) => {
    if (!q) return true; const needle = norm(q);
    return ['title','artist','album','genre'].some(k => norm(s[k]).includes(needle));
  };
  const matchesPlaylist = (p,q) => !q || norm(p.name).includes(norm(q));

  // Render helpers
  const songRow = (s, rightHtml) => `
    <div class="list-group-item d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <img src="uploads/albums/${esc(s.album_photo)}" alt="Album" class="rounded me-3" style="width:64px;height:64px;object-fit:cover;">
        <div>
          <div class="fw-semibold">${esc(s.title)}</div>
          <div class="text-muted small">${esc(s.artist)}</div>
        </div>
      </div>
      ${rightHtml || ''}
    </div>`;

  const songsList = (arr, rightHtmlFn) =>
    (!arr?.length) ? '<div class="text-muted">No songs found.</div>' :
    `<div class="list-group">${arr.map(s => songRow(s, rightHtmlFn?.(s) || '')).join('')}</div>`;

  const playlistCard = (pl, rightBtnHtml) => `
    <div class="col-12 col-sm-6 col-md-4">
      <div class="card mb-3 p-2 h-100 d-flex flex-column adminPlaylistCard" data-id="${pl.id}" role="button" tabindex="0">
        <img src="uploads/albums/default_playlist.jpg" class="card-img-top" alt="Playlist">
        <div class="card-body flex-grow-1 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">${esc(pl.name)}</h5>
            ${rightBtnHtml || ''}
          </div>
          <p class="text-muted mb-0 mt-auto">${pl.song_count} song(s)</p>
        </div>
      </div>
    </div>`;

  const playlistsGrid = (arr, rightBtnFn) => (!arr?.length)
    ? '<p class="text-muted">No playlists found.</p>'
    : arr.map(pl => playlistCard(pl, rightBtnFn?.(pl) || '')).join('');

  // Base View
  class View {
    constructor(app, key) {
      this.app = app; this.stateKey = key; this.$root = $('#contentArea');
      this.searchSel = '#adminSearch'; this.sortSel = '#adminSort';
    }
    get ctrl() { return this.app.controls[this.stateKey]; }
    setSearch(v='') { $(this.searchSel).val(v); }
    setSort(v='')   { if (v) $(this.sortSel).val(v); }
    getSearch()     { return $(this.searchSel).val() || ''; }
    getSort()       { return $(this.sortSel).val() || ''; }

    bindControls() {
      $(document).off(`input.${this.stateKey}`, this.searchSel)
                 .on(`input.${this.stateKey}`, this.searchSel, () => this.update());
      $(document).off(`change.${this.stateKey}`, this.sortSel)
                 .on(`change.${this.stateKey}`, this.sortSel, () => this.update());
    }
    mount() {}
    update() {}
  }

  class SongsView extends View {
    constructor(app){ super(app,'songs'); }
    headerHtml(){
      return `
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="mb-0">Manage Songs</h4>
          <div class="d-flex align-items-center" style="gap:.5rem;">
            <input type="text" id="adminSearch" class="form-control" placeholder="Search title, artist, album, genre..." style="min-width:260px;">
            <select id="adminSort" class="form-select" style="width:auto;">${createOptions(SONG_SORTS)}</select>
            <button class="btn btn-primary" id="addSongBtn">+Add</button>
          </div>
        </div>
        <div id="songsListWrap"></div>`;
    }
    mount(){
      this.$root.html(this.headerHtml());
      this.setSearch(this.ctrl.q || ''); this.setSort(this.ctrl.sort || 'date_desc'); this.bindControls();

      $(document).off('click.addToPl', '.addToPl')
        .on('click.addToPl', '.addToPl', (e) => {
          e.preventDefault();
          const sid = $(e.currentTarget).data('id');
          this.app.openAddToPlaylistModal(sid);
        });

      $(document).off('click.addSong', '#addSongBtn')
        .on('click.addSong',  '#addSongBtn', () => this.app.openSongModal('add', {}));

      $(document).off('click.editSong', '.editSong')
        .on('click.editSong',  '.editSong', (e) => { e.preventDefault(); this.app.fetchSongAndEdit($(e.currentTarget).data('id')); });

      $(document).off('click.deleteSong', '.deleteSong')
        .on('click.deleteSong', '.deleteSong', (e) => {
          e.preventDefault(); const id = $(e.currentTarget).data('id');
          if (confirm('Delete this song?')) this.app.deleteSong(id);
        });

      this.update();
    }
    update(){
      this.ctrl.q = this.getSearch();
      this.ctrl.sort = this.getSort() || 'date_desc';
      const filtered = this.app.state.songs.filter(s => matchesSong(s, this.ctrl.q));
      const sorted   = sortSongs(filtered, this.ctrl.sort, 'created_at');

      const right = s => `
        <div class="d-flex align-items-center">
          <span class="me-3 small">${Number(s.likes || 0)} like${Number(s.likes)===1?'':'s'}</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false">⋯</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item addToPl" href="#" data-id="${s.id}">Add to Playlist</a></li>
              <li><a class="dropdown-item editSong" href="#" data-id="${s.id}">Edit</a></li>
              <li><a class="dropdown-item text-danger deleteSong" href="#" data-id="${s.id}">Delete</a></li>
            </ul>
          </div>
        </div>`;

      $('#songsListWrap').html(songsList(sorted, right));
    }
  }

  class PlaylistsGridView extends View {
    constructor(app){ super(app,'plGrid'); }
    headerHtml(){
      return `
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="mb-0">Manage Playlists</h4>
          <div class="d-flex align-items-center" style="gap:.5rem;">
            <input type="text" id="adminSearch" class="form-control" placeholder="Search playlists..." style="min-width:260px;">
            <select id="adminSort" class="form-select" style="width:auto;">${createOptions(PL_GRID_SORTS)}</select>
            <button class="btn btn-primary" id="addPlBtn">+Add</button>
          </div>
        </div>
        <div id="plGridWrap" class="row g-3"></div>`;
    }
    mount(){
      this.$root.html(this.headerHtml());
      this.setSearch(this.ctrl.q || ''); this.setSort(this.ctrl.sort || 'date_desc'); this.bindControls();

      $(document).off('click.addPl', '#addPlBtn').on('click.addPl',  '#addPlBtn', () => {
        const name = prompt('Playlist name:'); if (name) this.app.addPlaylist(name);
      });
      $(document).off('click.delPl', '.delPl').on('click.delPl',  '.delPl', (e) => {
        e.stopPropagation(); if (confirm('Delete this playlist?')) this.app.removePlaylist($(e.currentTarget).data('id'));
      });
      $(document).off('click.openPl', '.adminPlaylistCard').on('click.openPl',  '.adminPlaylistCard', (e) => {
        if ($(e.target).closest('.delPl').length) return;
        this.app.openPlaylistSongs($(e.currentTarget).data('id'));
      });
      $(document).off('keydown.openPl', '.adminPlaylistCard').on('keydown.openPl',  '.adminPlaylistCard', (e) => {
        if (e.key === 'Enter') this.app.openPlaylistSongs($(e.currentTarget).data('id'));
      });

      this.update();
    }
    update(){
      this.ctrl.q = this.getSearch();
      this.ctrl.sort = this.getSort() || 'date_desc';
      const filtered = this.app.state.playlists.filter(p => matchesPlaylist(p, this.ctrl.q));
      const sorted   = sortPlaylists(filtered, this.ctrl.sort, 'created_at');
      const rightBtn = pl => `<button class="btn btn-sm btn-danger delPl" data-id="${pl.id}" type="button">-</button>`;
      $('#plGridWrap').html(playlistsGrid(sorted, rightBtn));
    }
  }

  class PlaylistSongsView extends View {
    constructor(app){ super(app,'plSongs'); }
    headerHtml(name){
      return `
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center">
            <button class="btn btn-sm btn-secondary me-2" id="adminBackToPlaylists">←</button>
            <h4 class="mb-0" id="plSongsTitle">${esc(name || 'Playlist Songs')}</h4>
          </div>
          <div class="d-flex align-items-center" style="gap:.5rem;">
            <input type="text" id="adminSearch" class="form-control" placeholder="Search title, artist, album, genre..." style="min-width:260px;">
            <select id="adminSort" class="form-select" style="width:auto;">${createOptions(SONG_SORTS)}</select>
          </div>
        </div>
        <div id="plSongsListWrap"></div>`;
    }
    listHtml(songs){
      if (!songs?.length) return `<div class="text-muted">No songs in this playlist.</div>`;
      const pid = this.app.state.currentPlId;
      return `<div class="list-group">${songs.map(s => `
        <div class="list-group-item d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <img src="uploads/albums/${esc(s.album_photo)}" alt="Album" class="rounded me-3" style="width:64px;height:64px;object-fit:cover;">
            <div>
              <div class="fw-semibold">${esc(s.title)}</div>
              <div class="text-muted small">${esc(s.artist)}</div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-danger adminRemoveFromPl" data-song="${s.id}" data-pl="${pid}">- Remove</button>
        </div>`).join('')}</div>`;
    }
    mount(){
      const meta = this.app.state.playlists.find(p => Number(p.id)===Number(this.app.state.currentPlId));
      this.$root.html(this.headerHtml(meta?.name));
      this.setSearch(this.ctrl.q || ''); this.setSort(this.ctrl.sort || 'date_desc'); this.bindControls();

      $(document).off('click.backPl', '#adminBackToPlaylists').on('click.backPl',  '#adminBackToPlaylists', () => this.app.openPlaylistsGrid());
      $(document).off('click.plRemove', '#plSongsListWrap .adminRemoveFromPl')
                 .on('click.plRemove',  '#plSongsListWrap .adminRemoveFromPl', (e) => {
                   e.preventDefault();
                   const sid = $(e.currentTarget).data('song');
                   const pid = this.app.state.currentPlId;
                   this.app.removeSongFromPlaylist(pid, sid);
                 });
      this.update();
    }
    update(){
      this.ctrl.q = this.getSearch();
      this.ctrl.sort = this.getSort() || 'date_desc';
      const filtered = this.app.state.playlistSongs.filter(s => matchesSong(s, this.ctrl.q));
      const sorted   = sortSongs(filtered, this.ctrl.sort, 'created_at');
      $('#plSongsListWrap').html(this.listHtml(sorted));
      const meta = this.app.state.playlists.find(p => Number(p.id)===Number(this.app.state.currentPlId));
      $('#plSongsTitle').text(meta?.name || 'Playlist Songs');
    }
  }

  class AdminApp {
    constructor(){
      this.state = { songs: [], playlists: [], playlistSongs: [], currentPlId: null };
      this.controls = { songs:{q:'',sort:'date_desc'}, plGrid:{q:'',sort:'date_desc'}, plSongs:{q:'',sort:'date_desc'} };
      this.views = { songs:new SongsView(this), plGrid:new PlaylistsGridView(this), plSongs:new PlaylistSongsView(this) };
      const adminModalEl = document.getElementById('adminModal');
      this.modal = adminModalEl ? new bootstrap.Modal(adminModalEl) : null;
      this.$modalContent = $('#adminModal .modal-content');
    }

    // Navigation
    openSongs(){ this.fetchSongs().then(() => this.views.songs.mount()); }
    openPlaylistsGrid(){ this.fetchPlaylists().then(() => this.views.plGrid.mount()); }
    openPlaylistSongs(pid){ this.state.currentPlId = Number(pid); this.fetchPlaylistSongs(pid).then(() => this.views.plSongs.mount()); }

    // Data fetch
    fetchSongs(){ return $.post('ajax/admin_actions.php', { action:'list_songs' }, rows => { this.state.songs = Array.isArray(rows)?rows:[]; }, 'json'); }
    fetchPlaylists(){ return $.post('ajax/admin_actions.php', { action:'list_playlists' }, rows => { this.state.playlists = Array.isArray(rows)?rows:[]; }, 'json'); }
    fetchPlaylistSongs(pid){ return $.post('ajax/admin_actions.php', { action:'get_playlist_songs', playlist_id: pid }, rows => { this.state.playlistSongs = Array.isArray(rows)?rows:[]; }, 'json'); }

    // Song add/edit/delete
    openSongModal(mode, data){
      if (!this.modal) return;
      const isEdit = mode==='edit';
      this.$modalContent.html(`
        <div class="modal-header">
          <h5 class="modal-title">${isEdit?'Edit Song':'Add Song'}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="songForm" enctype="multipart/form-data">
            ${isEdit ? `<input type="hidden" name="id" value="${esc(data.id)}">` : ''}
            <div class="mb-2">
              <label class="form-label">Title</label>
              <input type="text" name="title" class="form-control" value="${esc(data?.title)}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Artist</label>
              <input type="text" name="artist" class="form-control" value="${esc(data?.artist)}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Album</label>
              <input type="text" name="album" class="form-control" value="${esc(data?.album)}">
            </div>
            <div class="mb-2">
              <label class="form-label">Genre</label>
              <input type="text" name="genre" class="form-control" value="${esc(data?.genre)}" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Photo</label>
              <input type="file" name="album_photo" class="form-control">
              ${isEdit && data?.album_photo ? `
                <div class="form-text">Current: ${esc(data.album_photo)}</div>
                <img src="uploads/albums/${esc(data.album_photo)}" class="mt-2 rounded" style="width:80px;height:80px;object-fit:cover;" alt="">` : ''}
            </div>
            <div class="d-grid"><button class="btn btn-primary">${isEdit?'Save Changes':'Save'}</button></div>
          </form>
        </div>`);
      this.modal.show();

      $(document).off('submit.songForm').on('submit.songForm', '#songForm', (e) => {
        e.preventDefault();
        const fd = new FormData(e.currentTarget);
        fd.append('action', isEdit ? 'update_song' : 'add_song');
        $.ajax({ url:'ajax/admin_actions.php', type:'POST', data:fd, processData:false, contentType:false, dataType:'json',
          success: (res) => { if (res?.success) { this.modal.hide(); this.openSongs(); } }
        });
      });
    }

    openAddToPlaylistModal(songId) {
      $.post('ajax/admin_actions.php', { action: 'list_playlists' }, playlists => {
        if (!Array.isArray(playlists) || !playlists.length) {
          alert('No playlists available.');
          return;
        }

        const checkboxes = playlists.map(pl => `
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="playlist_ids[]" value="${pl.id}" id="pl_${pl.id}">
            <label class="form-check-label" for="pl_${pl.id}">
              ${esc(pl.name)} <span class="text-muted small">(${pl.song_count} songs)</span>
            </label>
          </div>
        `).join('');

        this.$modalContent.html(`
          <div class="modal-header">
            <h5 class="modal-title">Add Song to Playlists</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="addToPlForm">
              <input type="hidden" name="song_id" value="${songId}">
              <div class="mb-3">
                ${checkboxes}
              </div>
              <div class="d-grid">
                <button class="btn btn-primary">Save</button>
              </div>
            </form>
          </div>
        `);

        this.modal.show();

        $(document).off('submit.addToPlForm').on('submit.addToPlForm', '#addToPlForm', (e) => {
          e.preventDefault();
          const fd = $(e.currentTarget).serializeArray();
          const data = { action: 'add_to_playlists', song_id: songId, playlist_ids: [] };
          fd.forEach(f => { if (f.name === 'playlist_ids[]') data.playlist_ids.push(f.value); });

          $.post('ajax/admin_actions.php', data, res => {
            if (res?.success) {
              this.modal.hide();
              alert('Song added to selected playlist(s)!');
            } else {
              alert('Could not add song.');
            }
          }, 'json');
        });
      }, 'json');
    }

    fetchSongAndEdit(id){ $.post('ajax/admin_actions.php', { action:'get_song', id }, s => { if (s?.id) this.openSongModal('edit', s); }, 'json'); }
    deleteSong(id){ $.post('ajax/admin_actions.php', { action:'delete_song', id }, res => { if (res?.success) this.openSongs(); }, 'json'); }

    addPlaylist(name){ $.post('ajax/admin_actions.php', { action:'add_playlist', name }, res => { if (res?.success) this.openPlaylistsGrid(); }, 'json'); }
    removePlaylist(id){ $.post('ajax/admin_actions.php', { action:'remove_playlist', id }, res => { if (res?.success) this.openPlaylistsGrid(); }, 'json'); }
    removeSongFromPlaylist(pid, sid){
      const keepQ = this.controls.plSongs.q; const keepSort = this.controls.plSongs.sort;
      $.post('ajax/admin_actions.php', { action:'remove_from_playlist', playlist_id: pid, song_id: sid }, res => {
        if (res?.success) { this.controls.plSongs.q = keepQ; this.controls.plSongs.sort = keepSort; this.openPlaylistSongs(pid); }
        else { alert('Could not remove song from playlist.'); }
      }, 'json');
    }

    init(){
      $('.sidebar .nav-link').on('click', function(){ $('.sidebar .nav-link').removeClass('active'); $(this).addClass('active'); });
      $('#tabSongs').on('click', () => this.openSongs()).trigger('click');
      $('#tabPlaylists').on('click', () => this.openPlaylistsGrid());
    }
  }

  $(function(){ new AdminApp().init(); });

})(jQuery, window);
