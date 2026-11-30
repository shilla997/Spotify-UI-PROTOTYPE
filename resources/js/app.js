import './bootstrap';
// Select music cards
const musicCards = document.querySelectorAll('.music-card');
const tracks = Array.from(musicCards);
let currentTrackIndex = 0;

// Music player elements
const songTitle = document.getElementById('song-title');
const songArtist = document.getElementById('song-artist');
const playerArt = document.getElementById('player-art');

function updatePlayer(track) {
    songTitle.textContent = track.dataset.song;
    songArtist.textContent = track.dataset.artist;

    const cover = track.querySelector('.album-art');

    if (cover) {
        playerArt.style.backgroundImage = `url("${cover.src}")`;
        playerArt.textContent = '';
    }
}

// Update player when a music card is clicked
musicCards.forEach(card => {
    card.addEventListener('click', function () {
        currentTrackIndex = tracks.indexOf(this);
        updatePlayer(this);
    });
});
// Play and Pause functionality
const playPauseBtn = document.getElementById('play-pause-btn');

let isPlaying = false;

playPauseBtn.addEventListener('click', function () {
    if (isPlaying) {
        playPauseBtn.textContent = '▶';
        playPauseBtn.setAttribute('aria-label', 'Play');
        isPlaying = false;
    } else {
        playPauseBtn.textContent = 'Ⅱ';
        playPauseBtn.setAttribute('aria-label', 'Pause');
        isPlaying = true;
    }
});
// Mood selection functionality
const moodCards = document.querySelectorAll('.mood-card');

moodCards.forEach(card => {
    card.addEventListener('click', function () {

        // Remove previous selection
        moodCards.forEach(mood => {
            mood.classList.remove('selected-mood');
        });

        // Highlight selected mood
        this.classList.add('selected-mood');

        // Display selected mood
        alert('You selected ' + (this.dataset.mood || this.textContent.trim()) + '! We will recommend music for this mood.');
    });
});


// AI Music Assistant functionality
const musicRequest = document.getElementById('music-request');
const sendRequest = document.getElementById('send-request');
const aiResponse = document.getElementById('ai-response');
const promptButtons = document.querySelectorAll('.prompt-btn');

// Generate simulated music recommendations
function recommendMusic() {
    const request = musicRequest.value.trim().toLowerCase();

    if (request === '') {
        aiResponse.textContent = 'Please describe the music you would like to hear.';
        return;
    }

    if (request.includes('study') || request.includes('focus')) {
        aiResponse.textContent = 'Recommendation: Focus & Concentration – Instrumental music to help you concentrate.';
    } 
    else if (request.includes('relax') || request.includes('calm')) {
        aiResponse.textContent = 'Recommendation: Chill Vibes – Gentle music for a relaxing moment.';
    } 
    else if (request.includes('workout') || request.includes('energetic')) {
        aiResponse.textContent = 'Recommendation: Todays Top Hits – Upbeat music to keep you motivated.';
    } 
    else {
        aiResponse.textContent = 'Recommendation: Daily Mix 1 – A selection of music you might enjoy.';
    }
}

// Send button
sendRequest.addEventListener('click', recommendMusic);

// Allow Enter key to send a request
musicRequest.addEventListener('keypress', function(event) {
    if (event.key === 'Enter') {
        recommendMusic();
    }
});

// Suggested prompts
promptButtons.forEach(button => {
    button.addEventListener('click', function() {
        musicRequest.value = this.textContent;
        recommendMusic();
    });
});

// Voice input functionality
const voiceBtn = document.getElementById('voice-btn');

const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

if (SpeechRecognition) {
    const recognition = new SpeechRecognition();

    recognition.lang = 'en-US';
    recognition.continuous = false;
    recognition.interimResults = false;

    voiceBtn.addEventListener('click', function() {
        recognition.start();
        voiceBtn.textContent = 'Listening...';
    });

    recognition.onresult = function(event) {
        musicRequest.value = event.results[0][0].transcript;
        voiceBtn.textContent = '🎤';
        recommendMusic();
    };

    recognition.onerror = function() {
        voiceBtn.textContent = '🎤';
        aiResponse.textContent = 'Voice input could not be completed. Please try again.';
    };

    recognition.onend = function() {
        voiceBtn.textContent = '🎤';
    };

} else {
    voiceBtn.addEventListener('click', function() {
        aiResponse.textContent = 'Voice input is not supported by this browser. Please type your request instead.';
    });
}

// Music search functionality
const musicSearch = document.getElementById('music-search');
const searchBtn = document.getElementById('search-btn');
const searchResults = document.getElementById('search-results');

function searchMusic() {
    const query = musicSearch.value.trim().toLowerCase();

    searchResults.innerHTML = '';

    if (query === '') {
        searchResults.textContent = 'Please enter a song or artist name.';
        return;
    }

    const matches = Array.from(musicCards).filter(card => {
        const song = card.dataset.song.toLowerCase();
        const artist = card.dataset.artist.toLowerCase();

        return song.includes(query) || artist.includes(query);
    });

    if (matches.length === 0) {
        searchResults.textContent = 'No matching music found.';
        return;
    }

    matches.forEach(card => {
        const result = document.createElement('p');

        result.textContent = card.dataset.song + ' - ' + card.dataset.artist;

        result.style.cursor = 'pointer';

        result.addEventListener('click', function() {
            card.click();
        });

        searchResults.appendChild(result);
    });
}

searchBtn.addEventListener('click', searchMusic);

musicSearch.addEventListener('keypress', function(event) {
    if (event.key === 'Enter') {
        searchMusic();
    }
});

// Theme switching functionality
const themeToggle = document.getElementById('theme-toggle');

themeToggle.addEventListener('click', function() {
    document.body.classList.toggle('light-mode');

    if (document.body.classList.contains('light-mode')) {
        themeToggle.textContent = 'Switch to Dark Mode';
    } else {
        themeToggle.textContent = 'Switch to Light Mode';
    }
});

// Font-size customisation
const fontSizeSelect = document.getElementById('font-size');

fontSizeSelect.addEventListener('change', function() {
    document.documentElement.style.fontSize = this.value;
});

// Settings button functionality
const settingsBtn = document.getElementById('settings-btn');
const settingsSection = document.getElementById('settings-section');

// Hide settings initially
settingsSection.style.display = 'none';

settingsBtn.addEventListener('click', function() {
    if (settingsSection.style.display === 'none') {
        settingsSection.style.display = 'block';
    } else {
        settingsSection.style.display = 'none';
    }
});

// Music player track navigation
function playTrack(index) {
    currentTrackIndex = index;

    const track = tracks[currentTrackIndex];

    updatePlayer(track);
}

document.getElementById('next-btn').addEventListener('click', function() {
    currentTrackIndex = (currentTrackIndex + 1) % tracks.length;
    playTrack(currentTrackIndex);
});

document.getElementById('previous-btn').addEventListener('click', function() {
    currentTrackIndex = (currentTrackIndex - 1 + tracks.length) % tracks.length;
    playTrack(currentTrackIndex);
});

// Shuffle functionality
const shuffleBtn = document.getElementById('shuffle-btn');

shuffleBtn.addEventListener('click', function() {
    let randomIndex;

    do {
        randomIndex = Math.floor(Math.random() * tracks.length);
    } while (randomIndex === currentTrackIndex && tracks.length > 1);

    playTrack(randomIndex);
});

// Repeat functionality
const repeatBtn = document.getElementById('repeat-btn');
let isRepeating = false;

repeatBtn.addEventListener('click', function() {
    isRepeating = !isRepeating;

    if (isRepeating) {
        repeatBtn.textContent = '↻¹';
        repeatBtn.setAttribute('aria-label', 'Repeat on');
    } else {
        repeatBtn.textContent = '↻';
        repeatBtn.setAttribute('aria-label', 'Repeat');
    }
});
const currentTime = document.getElementById('current-time');

// Progress bar interaction
const progressBar = document.getElementById('progress-bar');

progressBar.addEventListener('input', function() {
    currentTime.textContent = this.value + '%';
});
// Volume slider interaction
const volumeSlider = document.getElementById('volume');

volumeSlider.addEventListener('input', function() {
    console.log('Volume set to: ' + this.value + '%');
});