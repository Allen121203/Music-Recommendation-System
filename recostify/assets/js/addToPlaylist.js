// File: assets/js/playlist.js
$(document).on('click','.add-to-playlist',function(){
    let songId = $(this).data('song');
    $.post('ajax/user_actions.php',{action:'get_user_playlists'},function(playlists){
        let html = '<form id="addSongPlaylist">';
        playlists.forEach(pl=>{
            html+=`<div class="form-check">
                <input type="checkbox" class="form-check-input" name="playlist_ids[]" value="${pl.id}">
                <label class="form-check-label">${pl.name}</label>
            </div>`;
        });
        html+=`<input type="hidden" name="song_id" value="${songId}">
        <button class="btn btn-primary mt-3">Add to Playlist</button></form>`;
        $('#userPlaylists').html(html);
        $('#playlistModal').modal('show');
    },'json');
});

// Submit form
$(document).on('submit','#addSongPlaylist',function(e){
    e.preventDefault();
    $.post('ajax/user_actions.php', $(this).serialize()+'&action=add_to_playlist', function(res){
        if(res.success){
            alert('Song added to playlist(s)!');
            $('#playlistModal').modal('hide');
        }
    },'json');
});
