let games = [];
fetch('data.json')
    .then(response => response.json())
    .then(data => {
        games = data;
        showGames();
    });

function showGames() {
    let search = document.getElementById('search').value.toLowerCase();
    let list = document.getElementById('games');
    list.innerHTML = '';
    for (let i = 0; i < games.length; i++) {
        if (games[i].name.toLowerCase().includes(search)) {
            list.innerHTML += '<div class="game"><h3>' + games[i].name +
                '</h3><p>Genre: ' + games[i].genre +
                '</p><p>Platform: ' + games[i].platform + '</p></div>';
        }
    }
    if (list.innerHTML == '') {
        list.textContent = 'No games found.';
    }
}
function clearSearch() {
    document.getElementById('search').value = '';
    showGames();
}
