(function () {

    /* ── Helpers ── */
    function formatTime(s) {
        const m = Math.floor(s / 60);
        const sec = Math.floor(s % 60);
        return `${m}:${sec.toString().padStart(2, '0')}`;
    }

    /* ══ MAIN VIDEO PLAYER ══ */
    const mainVid = document.getElementById('mainVideo');
    const mainPlayBtn = document.getElementById('mainPlayBtn');
    const mainProgress = document.getElementById('mainProgress');
    const mainFill = document.getElementById('mainFill');
    const mainTime = document.getElementById('mainTime');
    const mainMuteBtn = document.getElementById('mainMuteBtn');
    const mainFullBtn = document.getElementById('mainFullBtn');

    /* ══ ZOOM POPUP (Desktop) ══ */
    const overlay = document.getElementById('zoomOverlay');
    const zoomVid = document.getElementById('zoomVideo');
    const zoomPlayBtn = document.getElementById('zoomPlayBtn');
    const zoomProgress = document.getElementById('zoomProgress');
    const zoomFill = document.getElementById('zoomFill');
    const zoomTime = document.getElementById('zoomTime');
    const zoomMuteBtn = document.getElementById('zoomMuteBtn');
    const zoomFullBtn = document.getElementById('zoomFullBtn');
    const zoomInBtn = document.getElementById('zoomInBtn');
    const zoomOutBtn = document.getElementById('zoomOutBtn');
    const zoomCloseBtn = document.getElementById('zoomCloseBtn');

    /* ══ MOBILE FULLSCREEN ELEMENTS ══ */
    const mobileOverlay = document.getElementById('mobileVideoOverlay');
    const mobileVid = document.getElementById('mobileFullscreenVideo');
    const mobileCenterPlay = document.getElementById('mobileCenterPlay');
    const mobilePauseBtn = document.getElementById('mobilePauseBtn');
    const mobileZoomOutBtn = document.getElementById('mobileZoomOutBtn');
    const mobileProgressBar = document.getElementById('mobileProgressBar');
    const mobileProgressFill = document.getElementById('mobileProgressFill');
    const mobileTimeEl = document.getElementById('mobileTime');

    /* ── Mobile detect ── */
    function isMobile() {
        return window.innerWidth <= 768;
    }

    /* ══════════════════════════════════════
       MOBILE FULLSCREEN — OPEN
    ══════════════════════════════════════ */
    function openMobileFullscreen(currentTime, wasPaused) {
        if (!mobileOverlay || !mobileVid) return;

        mobileOverlay.style.display = 'flex';
        setTimeout(() => {
            mobileOverlay.classList.add('active');
        }, 10);
        document.body.style.overflow = 'hidden';

        mobileVid.currentTime = currentTime;
        mobileVid.muted = false;

        // Center play button — paused tha toh dikhao, chal raha tha toh chhupao
        if (mobileCenterPlay) {
            mobileCenterPlay.style.display = wasPaused ? 'flex' : 'none';
        }
        syncMobilePlayIcon(!wasPaused);

        if (!wasPaused) {
            const p = mobileVid.play();
            if (p) p.catch(() => { });
        }

        // Smooth orientation (delay for animation)
        setTimeout(() => {

            // Android Chrome
            if (screen.orientation && screen.orientation.lock) {
                screen.orientation.lock('landscape').catch(() => { });
            }

            // iOS Safari fallback
            else if (mobileVid.webkitEnterFullscreen) {
                mobileVid.webkitEnterFullscreen();
                mobileVid.addEventListener('webkitendfullscreen', closeMobileFullscreen, { once: true });
            }

        }, 300);

        // Swipe-down to close (YouTube style)
        attachSwipeDown();
    }

    /* ══════════════════════════════════════
       MOBILE FULLSCREEN — CLOSE
    ══════════════════════════════════════ */
    function closeMobileFullscreen() {
        if (!mobileOverlay || !mobileVid) return;

        const currentTime = mobileVid.currentTime;
        const wasPaused = mobileVid.paused;

        mobileVid.pause();
        // mobileOverlay.style.display = 'none';
        mobileOverlay.classList.remove('active');

        setTimeout(() => {
            mobileOverlay.style.display = 'none';
        }, 300);
        document.body.style.overflow = '';

        if (screen.orientation && screen.orientation.unlock) {
            screen.orientation.unlock();
        }

        mainVid.currentTime = currentTime;
        if (!wasPaused) mainVid.play();
    }

    /* ══════════════════════════════════════
       SWIPE DOWN TO CLOSE
       Landscape me — upar se neeche scroll/swipe karo
    ══════════════════════════════════════ */
    let touchStartY = 0;
    let touchStartX = 0;

    function attachSwipeDown() {
        if (!mobileOverlay) return;
        mobileOverlay.addEventListener('touchstart', onTouchStart, { passive: true });
        mobileOverlay.addEventListener('touchend', onTouchEnd, { passive: true });
    }

    function detachSwipeDown() {
        if (!mobileOverlay) return;
        mobileOverlay.removeEventListener('touchstart', onTouchStart);
        mobileOverlay.removeEventListener('touchend', onTouchEnd);
    }

    function onTouchStart(e) {
        touchStartY = e.changedTouches[0].clientY;
        touchStartX = e.changedTouches[0].clientX;
    }

    function onTouchEnd(e) {
        const dy = e.changedTouches[0].clientY - touchStartY;
        const dx = Math.abs(e.changedTouches[0].clientX - touchStartX);
        // 60px se zyada neeche swipe + horizontal movement kam = close
        if (dy > 60 && dx < 80) {
            detachSwipeDown();
            closeMobileFullscreen();
        }
    }

    /* ══════════════════════════════════════
       ZOOM IN / ZOOM OUT
    ══════════════════════════════════════ */
    function openZoom() {
        const currentTime = mainVid.currentTime;
        const wasPaused = mainVid.paused;
        const videoPath = mainVid.currentSrc || mainVid.querySelector("source").src;
        

        
        mainVid.pause();

        if (isMobile()) {
                       
            openMobileFullscreen(currentTime, wasPaused);
            return;
        }

        // ✅ Set zoom video src dynamically
        const zoomSource = zoomVid.querySelector("source")
        
        
        
        zoomSource.src = videoPath;
        zoomVid.load();


        // Desktop popup
        zoomVid.currentTime = currentTime;
        zoomVid.muted = mainVid.muted;
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        if (!wasPaused) zoomVid.play();
        zoomMuteBtn.querySelector('.icon-mute-off').style.display = zoomVid.muted ? 'none' : 'block';
        zoomMuteBtn.querySelector('.icon-mute-on').style.display = zoomVid.muted ? 'block' : 'none';
        zoomVid.play();
    }

    function closeZoom() {
        const currentTime = zoomVid.currentTime;
        const wasPaused = zoomVid.paused;
        zoomVid.pause();
        mainVid.currentTime = currentTime;
        overlay.classList.remove('active');
        document.body.style.overflow = '';
        if (!wasPaused) mainVid.play();
    }

    zoomInBtn.addEventListener('click', openZoom);
    zoomOutBtn.addEventListener('click', closeZoom);
    zoomCloseBtn.addEventListener('click', closeZoom);

    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) closeZoom();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (overlay.classList.contains('active')) closeZoom();
            if (mobileOverlay && mobileOverlay.style.display === 'flex') {
                detachSwipeDown();
                closeMobileFullscreen();
            }
        }
    });

    /* ══ Desktop Zoom Controls ══ */
    zoomPlayBtn.addEventListener('click', () => {
        zoomVid.paused ? zoomVid.play() : zoomVid.pause();
    });
    zoomVid.addEventListener('play', () => {
        zoomPlayBtn.querySelector('.icon-play').style.display = 'none';
        zoomPlayBtn.querySelector('.icon-pause').style.display = 'block';
    });
    zoomVid.addEventListener('pause', () => {
        zoomPlayBtn.querySelector('.icon-play').style.display = 'block';
        zoomPlayBtn.querySelector('.icon-pause').style.display = 'none';
    });
    zoomVid.addEventListener('timeupdate', () => {
        if (!zoomVid.duration) return;
        const pct = (zoomVid.currentTime / zoomVid.duration) * 100;
        zoomProgress.value = pct;
        zoomFill.style.width = pct + '%';
        zoomTime.textContent = formatTime(zoomVid.currentTime);
    });
    zoomProgress.addEventListener('input', () => {
        zoomVid.currentTime = (zoomProgress.value / 100) * zoomVid.duration;
    });
    zoomMuteBtn.addEventListener('click', () => {
        zoomVid.muted = !zoomVid.muted;
        zoomMuteBtn.querySelector('.icon-mute-off').style.display = zoomVid.muted ? 'none' : 'block';
        zoomMuteBtn.querySelector('.icon-mute-on').style.display = zoomVid.muted ? 'block' : 'none';
    });
    zoomFullBtn.addEventListener('click', () => {
        zoomVid.requestFullscreen?.() || zoomVid.webkitRequestFullscreen?.();
    });

    /* ══ Mobile Controls ══ */
    function syncMobilePlayIcon(isPlaying) {
        if (!mobilePauseBtn) return;
        mobilePauseBtn.querySelector('.icon-play').style.display = isPlaying ? 'none' : 'block';
        mobilePauseBtn.querySelector('.icon-pause').style.display = isPlaying ? 'block' : 'none';
    }

    if (mobileVid) {

        // Center big play/pause button
        if (mobileCenterPlay) {
            mobileCenterPlay.addEventListener('click', (e) => {
                e.stopPropagation();
                if (mobileVid.paused) {
                    mobileVid.play();
                    mobileCenterPlay.style.display = 'none';
                } else {
                    mobileVid.pause();
                    // paused icon already shows via mobileVid 'pause' event
                }
            });
        }

        // Bottom bar play/pause button
        if (mobilePauseBtn) {
            mobilePauseBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (mobileVid.paused) {
                    mobileVid.play();
                } else {
                    mobileVid.pause();
                }
            });
        }

        // Video events — sync icons
        mobileVid.addEventListener('play', () => {
            syncMobilePlayIcon(true);
            if (mobileCenterPlay) mobileCenterPlay.style.display = 'none';
        });
        mobileVid.addEventListener('pause', () => {
            syncMobilePlayIcon(false);
            if (mobileCenterPlay) mobileCenterPlay.style.display = 'flex';
        });

        // Tap on video = play/pause toggle
        mobileVid.addEventListener('click', () => {
            mobileVid.paused ? mobileVid.play() : mobileVid.pause();
        });

        // Progress bar
        if (mobileProgressBar) {
            mobileVid.addEventListener('timeupdate', () => {
                if (!mobileVid.duration) return;
                const pct = (mobileVid.currentTime / mobileVid.duration) * 100;
                mobileProgressBar.value = pct;
                if (mobileProgressFill) mobileProgressFill.style.width = pct + '%';
                if (mobileTimeEl) mobileTimeEl.textContent = formatTime(mobileVid.currentTime);
            });
            mobileProgressBar.addEventListener('input', () => {
                mobileVid.currentTime = (mobileProgressBar.value / 100) * mobileVid.duration;
            });
        }

        // Zoom-out button (bottom right)
        if (mobileZoomOutBtn) {
            mobileZoomOutBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                detachSwipeDown();
                closeMobileFullscreen();
            });
        }
    }

})();