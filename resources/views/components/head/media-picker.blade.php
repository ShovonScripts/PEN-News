{{-- Media picker modal: shared by the WYSIWYG editor image button and the featured-image field.
     Lazy-loads images over JSON only when opened. Included in the admin layout. --}}
<div id="mediaPickerModal" class="hidden fixed inset-0 z-[110] bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-[#1a1a1a] border border-[#e0e0e0] dark:border-[#333] w-full max-w-3xl max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between p-4 border-b border-[#e0e0e0] dark:border-[#333]">
            <h2 class="font-serif text-lg font-bold">মিডিয়া লাইব্রেরি</h2>
            <button type="button" id="mediaPickerClose" class="text-[#999] hover:text-[#0d0d0d] dark:hover:text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Tabs --}}
        <div class="flex gap-1 p-3 border-b border-[#e0e0e0] dark:border-[#333]">
            <button type="button" id="mpTabLibrary" class="px-4 py-1.5 text-sm font-medium border-b-2 border-[#0d0d0d] dark:border-white text-[#0d0d0d] dark:text-white">লাইব্রেরি</button>
            <button type="button" id="mpTabUpload" class="px-4 py-1.5 text-sm font-medium border-b-2 border-transparent text-[#666] dark:text-[#aaa] hover:text-[#0d0d0d] dark:hover:text-white">আপলোড</button>
        </div>

        {{-- Library pane --}}
        <div id="mpLibraryPane" class="flex-1 overflow-y-auto p-4">
            <input type="text" id="mpSearch" placeholder="খুঁজুন..." class="w-full mb-3 border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-3 py-2 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
            <div id="mpGrid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3"></div>
            <p id="mpEmpty" class="hidden text-center text-sm text-[#999] py-8">কোনো ছবি নেই। আপলোড ট্যাবে গিয়ে ছবি যোগ করুন।</p>
            <div class="text-center mt-4">
                <button type="button" id="mpLoadMore" class="btn-outline text-xs px-4 py-1.5 hidden">আরো দেখান</button>
            </div>
        </div>

        {{-- Upload pane --}}
        <div id="mpUploadPane" class="hidden flex-1 overflow-y-auto p-4">
            <form id="mpUploadForm" method="POST" action="{{ parse_url(route('admin.media.upload-from-editor'), PHP_URL_PATH) }}" enctype="multipart/form-data">
                @csrf
                <input type="file" id="mpFile" name="file" accept="image/*" required
                    class="block w-full text-sm text-[#666] dark:text-[#aaa] border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] p-2.5 file:mr-3 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-sm file:font-medium file:bg-[#0d0d0d] file:text-white hover:file:bg-[#E02020] transition cursor-pointer mb-3">
                <button type="submit" id="mpUploadBtn" class="btn-primary">আপলোড করুন</button>
                <p id="mpUploadError" class="hidden text-xs text-red-600 dark:text-red-400 mt-2"></p>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    let currentPage = 1, lastPage = 1, currentQuery = '';
    const modal = document.getElementById('mediaPickerModal');
    const grid = document.getElementById('mpGrid');
    const empty = document.getElementById('mpEmpty');
    const loadMore = document.getElementById('mpLoadMore');
    const search = document.getElementById('mpSearch');
    const libraryPane = document.getElementById('mpLibraryPane');
    const uploadPane = document.getElementById('mpUploadPane');
    const tabLibrary = document.getElementById('mpTabLibrary');
    const tabUpload = document.getElementById('mpTabUpload');
    let pickerCallback = null;

    function token() {
        return document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value
            || '';
    }

    function open(callback) {
        pickerCallback = callback || null;
        modal.classList.remove('hidden');
        showLibrary();
        load(1);
    }

    function close() {
        modal.classList.add('hidden');
        pickerCallback = null;
    }

    function showLibrary() {
        libraryPane.classList.remove('hidden');
        uploadPane.classList.add('hidden');
        tabLibrary.classList.add('border-[#0d0d0d]', 'dark:border-white', 'text-[#0d0d0d]', 'dark:text-white');
        tabLibrary.classList.remove('border-transparent', 'text-[#666]', 'dark:text-[#aaa]');
        tabUpload.classList.add('border-transparent', 'text-[#666]', 'dark:text-[#aaa]');
        tabUpload.classList.remove('border-[#0d0d0d]', 'dark:border-white', 'text-[#0d0d0d]', 'dark:text-white');
    }

    function showUpload() {
        uploadPane.classList.remove('hidden');
        libraryPane.classList.add('hidden');
        tabUpload.classList.add('border-[#0d0d0d]', 'dark:border-white', 'text-[#0d0d0d]', 'dark:text-white');
        tabUpload.classList.remove('border-transparent', 'text-[#666]', 'dark:text-[#aaa]');
        tabLibrary.classList.add('border-transparent', 'text-[#666]', 'dark:text-[#aaa]');
        tabLibrary.classList.remove('border-[#0d0d0d]', 'dark:border-white', 'text-[#0d0d0d]', 'dark:text-white');
    }

    async function load(page, append) {
        currentPage = page;
        const params = new URLSearchParams({ page: String(page) });
        if (currentQuery) params.set('search', currentQuery);
        try {
            const res = await fetch(`{{ parse_url(route('admin.media.json'), PHP_URL_PATH) }}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            lastPage = data.last_page;
            if (!append) grid.innerHTML = '';
            empty.classList.toggle('hidden', data.data.length > 0);
            data.data.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'aspect-square border border-[#e0e0e0] dark:border-[#333] overflow-hidden hover:border-[#E02020] hover:ring-1 hover:ring-[#E02020] transition';
                btn.title = item.name;
                const img = document.createElement('img');
                img.loading = 'lazy';
                img.src = item.url;
                img.alt = item.alt_text || '';
                img.className = 'w-full h-full object-cover';
                btn.appendChild(img);
                btn.addEventListener('click', () => {
                    if (pickerCallback) pickerCallback(item.url, item);
                    close();
                });
                grid.appendChild(btn);
            });
            loadMore.classList.toggle('hidden', currentPage >= lastPage);
        } catch (e) {
            empty.textContent = 'লোড ব্যর্থ হয়েছে।';
            empty.classList.remove('hidden');
        }
    }

    // Global entry points
    window.openMediaLibrary = open;
    window.mediaEditorCallback = null;

    // Featured-image field integration
    window.openMediaLibraryForField = function (inputId) {
        open(function (url) {
            const input = document.getElementById(inputId);
            if (input) input.value = url;
            const preview = document.getElementById('featuredImagePreview');
            const previewImg = document.getElementById('featuredPreviewImg');
            if (preview && previewImg) {
                previewImg.src = url;
                preview.classList.remove('hidden');
            }
        });
    };

    // Editor integration
    window.openMediaLibraryForEditor = function (insertFn) {
        open(function (url) { if (insertFn) insertFn(url); });
    };

    document.getElementById('mediaPickerClose').addEventListener('click', close);
    modal.addEventListener('click', e => { if (e.target === modal) close(); });
    tabLibrary.addEventListener('click', showLibrary);
    tabUpload.addEventListener('click', showUpload);
    loadMore.addEventListener('click', () => load(currentPage + 1, true));

    let searchTimer = null;
    search.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            currentQuery = search.value.trim();
            load(1);
        }, 300);
    });

    const uploadForm = document.getElementById('mpUploadForm');
    const uploadBtn = document.getElementById('mpUploadBtn');
    const uploadError = document.getElementById('mpUploadError');
    uploadForm.addEventListener('submit', async e => {
        e.preventDefault();
        uploadBtn.disabled = true;
        uploadBtn.textContent = 'আপলোড হচ্ছে...';
        uploadError.classList.add('hidden');
        try {
            const fd = new FormData(uploadForm);
            const res = await fetch(uploadForm.action, {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (data.url) {
                if (pickerCallback) pickerCallback(data.url, data);
                uploadForm.reset();
                close();
            } else if (data.errors || data.message) {
                uploadError.textContent = data.message || (data.errors && data.errors.file ? data.errors.file[0] : 'আপলোড ব্যর্থ হয়েছে।');
                uploadError.classList.remove('hidden');
            }
        } catch (err) {
            uploadError.textContent = 'আপলোড ব্যর্থ হয়েছে।';
            uploadError.classList.remove('hidden');
        } finally {
            uploadBtn.disabled = false;
            uploadBtn.textContent = 'আপলোড করুন';
        }
    });
})();
</script>
