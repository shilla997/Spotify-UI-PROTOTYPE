<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spotify - Music Discovery</title>
   @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body>
    <aside class="sidebar" aria-label="Main navigation">
        <a class="brand" href="#home-section" aria-label="Spotify home">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="11" fill="currentColor"/>
                <path d="M5.5 9c4.3-1.3 9.4-.8 13 1.3M6.5 12.2c3.5-1 7.7-.6 10.8 1.1M7.3 15.2c2.8-.8 5.7-.4 8.2.9" fill="none" stroke="#000" stroke-linecap="round" stroke-width="1.5"/>
            </svg>
            <span>Spotify</span><sup>®</sup>
        </a>

        <nav class="primary-nav" aria-label="Primary">
            <a class="nav-link is-active" href="#home-section">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
                <span>Home</span>
            </a>
            <a class="nav-link" href="#search-section">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                <span>Search</span>
            </a>
            <a class="nav-link" href="#library-section">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4v16M9 4v16M14 5l5 14"/></svg>
                <span>Your Library</span>
            </a>
            <a class="nav-link" href="#ai-assistant">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8zM19 15l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/></svg>
                <span>AI Music Assistant</span>
            </a>
        </nav>

        <div class="sidebar-library">
            <a class="sidebar-action" href="#library-section"><span class="action-icon">+</span><span>Create Playlist</span></a>
            <a class="sidebar-action" href="#library-section"><span class="action-icon liked-icon">♥</span><span>Liked Songs</span></a>
            <a class="sidebar-action" href="#library-section"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>Recently Played</span></a>

            <p class="sidebar-label">Your Playlists</p>
            <a class="playlist-link" href="#library-section">On repeat</a>
            <a class="playlist-link" href="#library-section">Late night drives</a>
            <a class="playlist-link" href="#library-section">Sunday kind of love</a>
            <a class="playlist-link" href="#library-section">Deep focus</a>
            <a class="playlist-link" href="#library-section">A little indie</a>
            <a class="playlist-link" href="#library-section">Running on good vibes</a>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-promo">
                <span class="sparkle-icon" aria-hidden="true">✦</span>
                <span>New music. More you.</span>
            </div>
            <a class="accessibility-link" href="#home-section"><span class="accessibility-icon" aria-hidden="true">⚝</span><span>Accessibility</span></a>
        </div>
    </aside>

    <main class="main-content" id="home-section">
        <div class="top-bar">
            <div class="top-bar-left">
                <div class="navigation-buttons" aria-label="Page navigation">
                    <button type="button" aria-label="Go back">&#10094;</button>
                    <button type="button" aria-label="Go forward">&#10095;</button>
                </div>
                <div class="content-tabs" aria-label="Content type">
                    <a class="content-tab is-current" href="#recommendations">Music</a>
                    <a class="content-tab" href="#library-section">Podcasts</a>
                </div>
            </div>
            <div class="top-bar-actions">
                <button class="icon-button" type="button" aria-label="Notifications">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg>
                    <span class="notification-dot"></span>
                </button>
                <button class="icon-button" type="button" id="settings-btn" aria-label="Settings">⚙</button>
                <div id="settings-section">
                    <h3>Appearance Settings</h3>
                    <button type="button" id="theme-toggle">Switch to Light Mode</button>
                    <select id="font-size" aria-label="Text size">
                        <option value="16px">Normal Text</option>
                        <option value="18px">Large Text</option>
                        <option value="20px">Extra Large Text</option>
                    </select>
                </div>
                <button class="profile-button" type="button">
                    <span class="profile-avatar" aria-hidden="true">AM</span>
                    <span>Alex Morgan</span>
                    <span aria-hidden="true">⌄</span>
                </button>
            </div>
        </div>

        <section class="welcome-section" aria-labelledby="welcome-title">
            <div>
                <p class="eyebrow">Your daily dose of discovery</p>
                <h1 id="welcome-title">Good afternoon.</h1>
                <p>Discover music that matches your mood, taste and moment.</p>
            </div>
            <a class="explore-ai" href="#ai-assistant">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8zM19 15l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/></svg>
                Explore Music with AI
            </a>
        </section>

        <section class="mood-section" aria-labelledby="mood-title">
            <div class="section-heading">
                <div>
                    <h2 id="mood-title">What's your mood today?</h2>
                    <p>Choose how you're feeling and discover music that fits the moment.</p>
                </div>
            </div>
            <div class="mood-cards">
                <div class="mood-card" data-mood="Happy">
                    <svg class="mood-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <strong>Happy</strong><span>Feel-good favourites</span>
                </div>
                <div class="mood-card" data-mood="Relaxed">
                    <svg class="mood-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4c-9 0-15 3-15 10a6 6 0 0 0 6 6c7 0 9-7 9-16Z"/><path d="M5 19c3-4 6-7 11-10"/></svg>
                    <strong>Relaxed</strong><span>Breathe. Unwind.</span>
                </div>
                <div class="mood-card" data-mood="Focused">
                    <svg class="mood-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M3 13h4v7H5a2 2 0 0 1-2-2zm18 0h-4v7h2a2 2 0 0 0 2-2z"/></svg>
                    <strong>Focused</strong><span>Find your flow.</span>
                </div>
                <div class="mood-card" data-mood="Energetic">
                    <svg class="mood-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 10-13h-7z"/></svg>
                    <strong>Energetic</strong><span>Turn it up.</span>
                </div>
                <div class="mood-card" data-mood="Romantic">
                    <svg class="mood-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/></svg>
                    <strong>Romantic</strong><span>For the feels.</span>
                </div>
                <div class="mood-card" data-mood="Melancholic">
                    <svg class="mood-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 16.5a4.5 4.5 0 0 0-.8-8.9A7 7 0 0 0 5.5 9a4 4 0 0 0 .5 8h14Z"/><path d="m8 19-1 2m6-2-1 2m6-2-1 2"/></svg>
                    <strong>Melancholic</strong><span>A little blue.</span>
                </div>
            </div>
        </section>

        <section class="ai-assistant" id="ai-assistant">
            <div class="assistant-heading">
                <span class="assistant-mark" aria-hidden="true">✦</span>
                <div>
                    <h2>Your personal music assistant</h2>
                    <p>Tell us what you're in the mood for, and let AI help you discover your next favourite songs.</p>
                </div>
                <span class="beta-label">Beta</span>
            </div>
            <div class="ai-input">
                <span class="input-sparkle" aria-hidden="true">✧</span>
                <input type="text" id="music-request" placeholder="Describe the music you're looking for...">
                <button type="button" id="voice-btn" aria-label="Use voice input">🎤</button>
                <button type="button" id="send-request" aria-label="Send request">↑</button>
            </div>
            <div class="prompt-row">
                <span class="try-asking">Try asking</span>
                <div class="suggested-prompts">
                    <button class="prompt-btn" type="button">Music for studying</button>
                    <button class="prompt-btn" type="button">Relaxing evening music</button>
                    <button class="prompt-btn" type="button">Upbeat workout music</button>
                </div>
            </div>
            <p class="assistant-note">Your taste. Your pace. Always in your control.</p>
            <div id="ai-response" aria-live="polite"></div>
        </section>

        <section class="recommendations" id="recommendations">
            <div class="section-heading recommendation-heading">
                <div>
                    <h2>Made for your afternoon</h2>
                    <p>A fresh mix of familiar favourites and new finds.</p>
                </div>
                <a href="#recommendations">Show all</a>
            </div>
            <div class="music-cards">
                <div class="music-card" data-song="Afternoon flow" data-artist="Your Personal Mix">
                    <img src="{{ asset('Images/daily-mix.jpeg') }}" class="album-art" alt="Daily Mix 1">
                    <h3>Afternoon flow</h3>
                    <p>Easy listening, golden-hour energy.</p>
                    <span class="made-for-you">Made for you</span>
                    <span class="card-play-button" aria-hidden="true">▶</span>
                </div>

                <div class="music-card" data-song="Indie discoveries" data-artist="Your Personal Mix">
                    <img src="{{ asset('Images/focus.jpeg') }}" class="album-art" alt="Focus & Concentration">
                    <h3>Indie discoveries</h3>
                    <p>New sounds, a little off the beaten path.</p>
                    <span class="made-for-you">Made for you</span>
                    <span class="card-play-button" aria-hidden="true">▶</span>
                </div>

                <div class="music-card" data-song="Deep focus" data-artist="Your Personal Mix">
                    <img src="{{ asset('Images/chill.jpeg') }}" class="album-art" alt="Chill Vibes">
                    <h3>Deep focus</h3>
                    <p>Less distraction. More in the zone.</p>
                    <span class="made-for-you">Made for you</span>
                    <span class="card-play-button" aria-hidden="true">▶</span>
                </div>

                <div class="music-card" data-song="Today's Top Hits" data-artist="Various Artists">
                    <img src="{{ asset('Images/top-hits.jpeg') }}" class="album-art" alt="Today's Top Hits">
                    <h3>Today's Top Hits</h3>
                    <p>Popular music you might enjoy.</p>
                    <span class="made-for-you">Made for you</span>
                    <span class="card-play-button" aria-hidden="true">▶</span>
                </div>

                <div class="music-card" data-song="Discover Weekly" data-artist="Your Personal Mix">
                    <img src="{{ asset('Images/discover-weekly.jpeg') }}" class="album-art" alt="Discover Weekly">
                    <h3>Discover Weekly</h3>
                    <p>Explore music you haven't heard before.</p>
                    <span class="made-for-you">Made for you</span>
                    <span class="card-play-button" aria-hidden="true">▶</span>
                </div>
            </div>
        </section>

        <section class="recently-played" id="library-section">
            <h2>Recently Played</h2>
            <div class="recent-cards">
                <div class="recent-card">
                    <div class="album-art">Music 1</div>
                    <h3>Blinding Lights</h3>
                    <p>The Weeknd</p>
                </div>

                <div class="recent-card">
                    <div class="album-art">Music 2</div>
                    <h3>Essence</h3>
                    <p>Wizkid ft. Tems</p>
                </div>

                <div class="recent-card">
                    <div class="album-art">Music 3</div>
                    <h3>Calm Down</h3>
                    <p>Rema</p>
                </div>
            </div>
        </section>

        <section class="search-section" id="search-section" aria-labelledby="search-title">
            <h2 id="search-title">Search Music</h2>
            <div class="search-container">
                <input type="text" id="music-search" placeholder="Search for songs or artists...">
                <button type="button" id="search-btn">Search</button>
            </div>
            <div id="search-results" aria-live="polite"></div>
        </section>
    </main>

    <div class="music-player">
        <div class="now-playing">
            <div class="album-art" id="player-art">Album</div>
            <div>
                <h4 id="song-title">No song playing</h4>
                <p id="song-artist">Select a song to start listening</p>
            </div>
        </div>

        <div class="player-controls">
            <div class="controls">
    <button type="button" id="shuffle-btn" aria-label="Shuffle">⤨</button>
    <button type="button" id="previous-btn" aria-label="Previous track">|◀</button>
    <button type="button" id="play-pause-btn" aria-label="Play">▶</button>
    <button type="button" id="next-btn" aria-label="Next track">▶|</button>
    <button type="button" id="repeat-btn" aria-label="Repeat">↻</button>
</div>
            <div class="progress">
    <span id="current-time">0:00</span>
    <input type="range" id="progress-bar" min="0" max="100" value="0">
    <span id="duration">0:00</span>
</div>
        </div>

        <div class="volume-control">
            <span class="volume-icon" aria-hidden="true">◖))</span>
            <label class="visually-hidden" for="volume">Volume</label>
            <input type="range" id="volume" min="0" max="100" value="70">
        </div>
    </div>
</body>
</html>
