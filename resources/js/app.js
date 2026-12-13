import './bootstrap';
import './custom-editor';

// Re-apply dark mode class immediately on Livewire SPA navigation
document.addEventListener('livewire:navigated', function() {
    var m = localStorage.getItem('darkMode');
    var shouldDark = m === 'true' || (!m && window.matchMedia('(prefers-color-scheme:dark)').matches);
    document.documentElement.classList.toggle('dark', shouldDark);
});

// Scroll reveal
function initScrollReveal() {
    if (!window.IntersectionObserver) return;
    var revealEls = document.querySelectorAll('.reveal:not(.visible)');
    if (!revealEls.length) return;
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    revealEls.forEach(function(el) { observer.observe(el); });
}

// Scroll-to-top FAB
function initScrollTop() {
    var btn = document.getElementById('scrollTop');
    if (!btn || btn.dataset.bound === '1') return;
    btn.dataset.bound = '1';
    if (!window.__scrollTopListenerBound) {
        window.__scrollTopListenerBound = true;
        window.addEventListener('scroll', function() {
            var b = document.getElementById('scrollTop');
            if (!b) return;
            b.classList.toggle('opacity-0', window.scrollY < 400);
            b.classList.toggle('pointer-events-none', window.scrollY < 400);
        }, { passive: true });
    }
    btn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Article save (bookmark) toggle
function initSaveButtons() {
    var saveBtns = document.querySelectorAll('.btn-save[data-save]');
    if (!saveBtns.length) return;

    saveBtns.forEach(function(btn) {
        if (btn.dataset.saveBound === '1') return;
        btn.dataset.saveBound = '1';
        if (btn.dataset.saved === '1') {
            btn.classList.add('is-saved');
            btn.innerHTML = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>';
        }
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (btn.classList.contains('is-busy')) return;
            btn.classList.add('is-busy');

            window.axios.post('/profile/save/' + btn.dataset.save)
                .then(function(res) {
                    var saved = res.data.saved;
                    btn.dataset.saved = saved ? '1' : '0';
                    btn.classList.toggle('is-saved', saved);
                    btn.innerHTML = saved
                        ? '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>'
                        : '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>';
                    btn.setAttribute('aria-pressed', saved ? 'true' : 'false');
                    showToast(saved ? 'সংরক্ষণ করা হয়েছে' : 'সংরক্ষণ থেকে সরানো হয়েছে');
                })
                .catch(function(err) {
                    if (err.response && err.response.status === 401) {
                        showToast('সংরক্ষণ করতে লগইন করুন');
                    } else {
                        showToast('সমস্যা হয়েছে, আবার চেষ্টা করুন');
                    }
                })
                .finally(function() { btn.classList.remove('is-busy'); });
        });
    });
}

// Double-submit guard: disable submit buttons once a write form is sent
function initDoubleSubmitGuard() {
    document.querySelectorAll('form[method="POST" i]').forEach(function(form) {
        if (form.dataset.guardBound === '1') return;
        form.dataset.guardBound = '1';
        form.addEventListener('submit', function() {
            // Skip Livewire-handled forms
            if (form.hasAttribute('wire:submit') || form.hasAttribute('wire:submit.prevent')) return;
            // Skip forms that failed client-side validation
            if (form.checkValidity && !form.checkValidity()) return;
            var btns = form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])');
            var guarded = false;
            btns.forEach(function(btn) {
                // Skip buttons wired to open modals / non-submit actions
                if (btn.hasAttribute('data-no-guard')) return;
                if (btn.dataset.submitGuarded === '1') return;
                btn.dataset.submitGuarded = '1';
                btn.dataset.submitHtml = btn.innerHTML;
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-wait');
                guarded = true;
            });
            if (!guarded) return;
            // Restore if the browser returns via back/forward cache
            window.addEventListener('pageshow', function(e) {
                if (!e.persisted) return;
                btns.forEach(function(btn) {
                    if (btn.dataset.submitGuarded !== '1') return;
                    btn.disabled = false;
                    btn.classList.remove('opacity-60', 'cursor-wait');
                    if (btn.dataset.submitHtml) btn.innerHTML = btn.dataset.submitHtml;
                    delete btn.dataset.submitGuarded;
                    delete btn.dataset.submitHtml;
                });
            });
        });
    });
}

function initPenApp() {
    initScrollReveal();
    initScrollTop();
    initSaveButtons();
    initDoubleSubmitGuard();
}

document.addEventListener('DOMContentLoaded', initPenApp);
document.addEventListener('livewire:navigated', initPenApp);

// Lightweight toast
function showToast(message) {
    var toast = document.createElement('div');
    toast.textContent = message;
    toast.className = 'fixed bottom-20 left-1/2 -translate-x-1/2 z-[100001] bg-[#0d0d0d] dark:bg-white text-white dark:text-[#121212] text-sm px-4 py-2 rounded shadow-lg transition-opacity duration-300';
    document.body.appendChild(toast);
    setTimeout(function() { toast.style.opacity = '0'; }, 1800);
    setTimeout(function() { toast.remove(); }, 2200);
}
window.showToast = showToast;
window.addEventListener('pen:toast', function(e) {
    if (e.detail && e.detail.message) {
        showToast(e.detail.message);
    }
});
